<?php
/**
 * Controllers/AuthController.php
 * Login, pendaftaran, ubah password, dan verifikasi OTP.
 */

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Config/mailer.php';

class AuthController
{
    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    /* =====================================================
     * LOGIN
     * ===================================================== */
    public function login(): void
    {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $user = $this->users->cariUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            $error = 'Username atau password salah.';
            $old   = ['username' => $user ? $username : ''];
            require VIEW_PATH . 'auth/login.php';
            return;
        }

        // Akun hasil daftar yang belum diverifikasi harus OTP dulu.
        if ((int) $user['is_verified'] !== 1) {
            $this->mulaiOtp($user, 'daftar', 'Verifikasi pendaftaran');
            header('Location: ' . BASE_URL . '/register/verifikasi');
            exit;
        }

        $this->masuk($user);
    }

    /* =====================================================
     * DAFTAR
     * ===================================================== */
    public function register(): void
    {
        $username    = trim((string) ($_POST['username'] ?? ''));
        $email       = trim((string) ($_POST['email'] ?? ''));
        $password    = (string) ($_POST['password'] ?? '');
        $konfirmasi  = (string) ($_POST['password_konfirmasi'] ?? '');

        $old   = ['username' => $username, 'email' => $email];
        $error = null;

        if (mb_strlen($username) < 3 || mb_strlen($username) > 100) {
            $error = 'Username harus 3 sampai 100 karakter.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Alamat email tidak valid.';
        } elseif (strlen($password) < 8) {
            $error = 'Password minimal 8 karakter.';
        } elseif ($password !== $konfirmasi) {
            $error = 'Konfirmasi password tidak sama.';
        } elseif ($this->users->cariUsername($username)) {
            $error = 'Username sudah digunakan.';
        } elseif ($this->users->cariEmail($email)) {
            $error = 'Email sudah terdaftar.';
        }

        if ($error !== null) {
            require VIEW_PATH . 'auth/daftar.php';
            return;
        }

        $id = $this->users->tambah(
            $username,
            $email,
            password_hash($password, PASSWORD_DEFAULT)
        );

        $user = $this->users->cariId($id);
        if (!$user) {
            $error = 'Pendaftaran gagal. Silakan coba lagi.';
            require VIEW_PATH . 'auth/daftar.php';
            return;
        }

        $this->mulaiOtp($user, 'daftar', 'Verifikasi pendaftaran');
        header('Location: ' . BASE_URL . '/register/verifikasi');
        exit;
    }

    /* =====================================================
     * UBAH PASSWORD (langkah 1: minta OTP)
     * ===================================================== */
    public function ubahPassword(): void
    {
        $username   = trim((string) ($_POST['username'] ?? ''));
        $password   = (string) ($_POST['password_baru'] ?? '');
        $konfirmasi = (string) ($_POST['password_konfirmasi'] ?? '');

        $old   = ['username' => $username];
        $error = null;
        $user  = null;

        if ($username === '') {
            $error = 'Username wajib diisi.';
        } elseif (strlen($password) < 6) {
            $error = 'Password baru minimal 6 karakter.';
        } elseif ($password !== $konfirmasi) {
            $error = 'Konfirmasi password tidak sama.';
        } else {
            $user = $this->users->cariUsername($username);
            if (!$user) {
                $error = 'Username tidak ditemukan.';
            }
        }

        if ($error !== null || !$user) {
            require VIEW_PATH . 'auth/ubahpassword.php';
            return;
        }

        // Password baru ditahan di sesi sampai OTP berhasil diverifikasi.
        $_SESSION['otp_pending_password'] = [
            'user_id'    => (int) $user['id'],
            'hash'       => password_hash($password, PASSWORD_DEFAULT),
            'expires_at' => time() + (OTP_MASA_BERLAKU_MENIT * 60),
        ];

        $this->mulaiOtp($user, 'ubah_password', 'Ubah password');
        header('Location: ' . BASE_URL . '/ubah-password/verifikasi');
        exit;
    }

    /* =====================================================
     * VERIFIKASI OTP
     * ===================================================== */
    public function verifikasiOtp(): void
    {
        $id      = (int) ($_SESSION['otp_user_id'] ?? 0);
        $purpose = (string) ($_SESSION['otp_purpose'] ?? '');
        $kode    = preg_replace('/\D/', '', (string) ($_POST['kode'] ?? ''));

        if ($id <= 0 || !in_array($purpose, ['daftar', 'ubah_password'], true)) {
            $_SESSION['flash_error'] = 'Tidak ada proses verifikasi yang aktif. Silakan ulangi.';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $halaman = $purpose === 'daftar'
            ? '/register/verifikasi'
            : '/ubah-password/verifikasi';

        if (strlen((string) $kode) !== OTP_PANJANG) {
            $_SESSION['flash_error'] = 'Kode OTP harus ' . OTP_PANJANG . ' angka.';
            header('Location: ' . BASE_URL . $halaman);
            exit;
        }

        $user = $this->users->cekOtp($id, (string) $kode, $purpose);

        if (!$user) {
            $percobaan = $this->users->tambahPercobaan($id);

            if ($percobaan >= OTP_MAKS_PERCOBAAN) {
                $this->users->hapusOtp($id);
                $this->bersihkanSesiOtp();
                unset($_SESSION['otp_pending_password']);
                $_SESSION['flash_error'] = 'Terlalu banyak percobaan. Silakan mulai lagi.';
                header('Location: ' . BASE_URL . '/login');
                exit;
            }

            $sisa = OTP_MAKS_PERCOBAAN - $percobaan;
            $_SESSION['flash_error'] = 'Kode OTP salah atau sudah kedaluwarsa. Sisa percobaan: ' . $sisa . '.';
            header('Location: ' . BASE_URL . $halaman);
            exit;
        }

        $this->users->hapusOtp($id);

        if ($purpose === 'daftar') {
            $this->users->tandaiTerverifikasi($id);
            $this->bersihkanSesiOtp();

            $user = $this->users->cariId($id);
            if (!$user) {
                $_SESSION['flash_error'] = 'Akun tidak ditemukan.';
                header('Location: ' . BASE_URL . '/login');
                exit;
            }

            $this->masuk($user);
            return;
        }

        // purpose === 'ubah_password'
        $pending = $_SESSION['otp_pending_password'] ?? null;

        if (
            !is_array($pending)
            || (int) ($pending['user_id'] ?? 0) !== $id
            || (int) ($pending['expires_at'] ?? 0) < time()
        ) {
            $this->bersihkanSesiOtp();
            unset($_SESSION['otp_pending_password']);
            $_SESSION['flash_error'] = 'Sesi ubah password kedaluwarsa. Silakan ulangi.';
            header('Location: ' . BASE_URL . '/ubah-password');
            exit;
        }

        $this->users->ubahPassword($id, (string) $pending['hash']);
        $this->bersihkanSesiOtp();
        unset($_SESSION['otp_pending_password']);

        $_SESSION['flash_ok'] = 'Password berhasil diubah. Silakan login dengan password baru.';
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    /* =====================================================
     * KIRIM ULANG OTP
     * ===================================================== */
    public function kirimUlangOtp(): void
    {
        $id      = (int) ($_SESSION['otp_user_id'] ?? 0);
        $purpose = (string) ($_SESSION['otp_purpose'] ?? '');

        if ($id <= 0 || !in_array($purpose, ['daftar', 'ubah_password'], true)) {
            $_SESSION['flash_error'] = 'Tidak ada proses verifikasi yang aktif.';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $user = $this->users->cariId($id);
        if (!$user) {
            $this->bersihkanSesiOtp();
            $_SESSION['flash_error'] = 'Akun tidak ditemukan.';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $konteks = $purpose === 'daftar' ? 'Verifikasi pendaftaran' : 'Ubah password';
        $this->mulaiOtp($user, $purpose, $konteks);
        $_SESSION['flash_ok'] = 'Kode OTP baru sudah dibuat.';

        $halaman = $purpose === 'daftar'
            ? '/register/verifikasi'
            : '/ubah-password/verifikasi';
        header('Location: ' . BASE_URL . $halaman);
        exit;
    }

    /* =====================================================
     * HELPER INTERNAL
     * ===================================================== */

    /** Membuat OTP, menyimpannya, lalu menyiapkan sesi verifikasi. */
    private function mulaiOtp(array $user, string $purpose, string $konteks): void
    {
        $kode = buat_kode_otp();
        $this->users->simpanOtp(
            (int) $user['id'],
            $kode,
            $purpose,
            OTP_MASA_BERLAKU_MENIT
        );

        $terkirim = kirim_otp((string) $user['email'], $kode, $konteks);

        $_SESSION['otp_user_id'] = (int) $user['id'];
        $_SESSION['otp_purpose'] = $purpose;
        $_SESSION['otp_email']   = (string) $user['email'];

        if ($terkirim) {
            unset($_SESSION['flash_error']);
        } else {
            $_SESSION['flash_error'] = 'Kode OTP gagal dikirim ke email. Periksa konfigurasi SMTP di Config/mail.local.php.';
        }

        if (OTP_TAMPILKAN_KODE) {
            $_SESSION['otp_debug_kode'] = $kode;
        } else {
            unset($_SESSION['otp_debug_kode']);
        }
    }

    /** Login-kan user lalu arahkan ke halaman awal / halaman yang tadi diminta. */
    private function masuk(array $user): void
    {
        session_regenerate_id(true);

        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];
        $_SESSION['role']     = (string) $user['role'];
        unset($_SESSION['flash_error']);
        $_SESSION['flash_ok'] = 'Login berhasil. Selamat datang, ' . (string) $user['username'] . '!';

        // Admin selalu masuk backend; customer dapat kembali ke halaman yang diminta.
        $isAdmin = strtolower((string) $user['role']) === 'admin';
        $bawaan = $isAdmin ? BASE_URL . '/admin/dashboard' : BASE_URL . '/';
        $tujuan = $isAdmin ? $bawaan : ($_SESSION['kembali_ke'] ?? $bawaan);
        unset($_SESSION['kembali_ke']);

        header('Location: ' . $tujuan);
        exit;
    }

    /** Hapus data verifikasi dari sesi. */
    private function bersihkanSesiOtp(): void
    {
        unset(
            $_SESSION['otp_user_id'],
            $_SESSION['otp_purpose'],
            $_SESSION['otp_email'],
            $_SESSION['otp_debug_kode']
        );
    }
}
