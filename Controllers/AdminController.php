<?php
/**
 * Controllers/AdminController.php
 * Pengelolaan akun admin & customer di backend.
 */

require_once __DIR__ . '/../Models/Admin.php';

class AdminController
{
    /** Role yang boleh dipilih dari form. */
    private const ROLE_VALID = ['Admin', 'Customer'];

    private Admin $admin;

    public function __construct()
    {
        $this->admin = new Admin();
    }

    /* =====================================================
     * ADMIN - DAFTAR AKUN
     * ===================================================== */
    public function adminIndex(): void
    {
        wajib_admin();

        $admin = $this->admin->semua();
        $total = count($admin);

        require VIEW_PATH . 'admin/UserAdmin/admin_ad.php';
    }

    /* =====================================================
     * ADMIN - FORM TAMBAH
     * ===================================================== */
    public function create(): void
    {
        wajib_admin();

        $old   = ['username' => '', 'email' => '', 'role' => 'Admin'];
        $error = null;

        require VIEW_PATH . 'admin/UserAdmin/admin_tambah.php';
    }

    /* =====================================================
     * ADMIN - SIMPAN AKUN BARU
     * ===================================================== */
    public function store(): void
    {
        wajib_admin();

        $data  = $this->input();
        $error = $this->validasi($data, true);

        if ($error === null) {
            $this->admin->tambah(
                $data['username'],
                $data['email'],
                $data['password'],
                $data['role']
            );

            $_SESSION['flash_ok'] = 'Akun "' . $data['username'] . '" berhasil ditambahkan.';
            $this->kembali('/admin/admin');
        }

        $old = $data;
        require VIEW_PATH . 'admin/UserAdmin/admin_tambah.php';
    }

    /* =====================================================
     * ADMIN - FORM EDIT
     * ===================================================== */
    public function edit(): void
    {
        wajib_admin();

        $admin = $this->admin->cari((int) ($_GET['id'] ?? 0));

        if (!$admin) {
            $_SESSION['flash_error'] = 'Akun tidak ditemukan.';
            $this->kembali('/admin/admin');
        }

        $error = null;
        require VIEW_PATH . 'admin/UserAdmin/admin_edit.php';
    }

    /* =====================================================
     * ADMIN - SIMPAN PERUBAHAN
     * ===================================================== */
    public function update(): void
    {
        wajib_admin();

        $id    = (int) ($_POST['id'] ?? 0);
        $admin = $this->admin->cari($id);

        if (!$admin) {
            $_SESSION['flash_error'] = 'Akun tidak ditemukan.';
            $this->kembali('/admin/admin');
        }

        $data  = $this->input();
        $error = $this->validasi($data, false);

        // Jangan sampai admin menurunkan role akunnya sendiri.
        if ($error === null && $id === (int) ($_SESSION['user_id'] ?? 0) && $data['role'] !== 'Admin') {
            $error = 'Anda tidak dapat mengubah role akun Anda sendiri menjadi Customer.';
        }

        if ($error !== null) {
            // Tampilkan kembali isi form yang baru dikirim.
            $admin = array_merge($admin, $data);
            unset($admin['password']);
            require VIEW_PATH . 'admin/UserAdmin/admin_edit.php';
            return;
        }

        $hash = $data['password'] === ''
            ? null
            : password_hash($data['password'], PASSWORD_DEFAULT);

        $this->admin->ubah($id, $data['username'], $data['email'], $data['role'], $hash);

        $_SESSION['flash_ok'] = 'Akun "' . $data['username'] . '" berhasil diperbarui.';
        $this->kembali('/admin/admin');
    }

    /** Ambil input form akun. */
    private function input(): array
    {
        return [
            'username' => trim((string) ($_POST['username'] ?? '')),
            'email'    => trim((string) ($_POST['email'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
            'role'     => trim((string) ($_POST['role'] ?? '')),
        ];
    }

    /* =====================================================
     * ADMIN - KONFIRMASI HAPUS
     * ===================================================== */
    public function hapus(): void
    {
        wajib_admin();

        $admin = $this->admin->cari((int) ($_GET['id'] ?? 0));

        if (!$admin) {
            $_SESSION['flash_error'] = 'Akun tidak ditemukan.';
            $this->kembali('/admin/admin');
        }

        $error = null;
        require VIEW_PATH . 'admin/UserAdmin/admin_hapus.php';
    }

    /* =====================================================
     * ADMIN - PROSES HAPUS
     * ===================================================== */
    public function destroy(): void
    {
        wajib_admin();

        $id    = (int) ($_POST['id'] ?? $_POST['id_admin'] ?? 0);
        $admin = $this->admin->cari($id);

        if (!$admin) {
            $_SESSION['flash_error'] = 'Akun tidak ditemukan.';
            $this->kembali('/admin/admin');
        }

        if ($id === (int) ($_SESSION['user_id'] ?? 0)) {
            $_SESSION['flash_error'] = 'Anda tidak dapat menghapus akun yang sedang digunakan.';
            $this->kembali('/admin/admin');
        }

        $this->admin->hapus($id);

        $_SESSION['flash_ok'] = 'Akun "' . $admin['username'] . '" berhasil dihapus.';
        $this->kembali('/admin/admin');
    }

    /** Validasi input akun; mengembalikan pesan error atau null. */
    private function validasi(array $data, bool $wajibPassword = true): ?string
    {
        if ($data['username'] === '') {
            return 'Username wajib diisi.';
        }
        if (mb_strlen($data['username']) < 3 || mb_strlen($data['username']) > 100) {
            return 'Username harus 3 sampai 100 karakter.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Alamat email tidak valid.';
        }
        if (!in_array($data['role'], self::ROLE_VALID, true)) {
            return 'Role akun tidak valid.';
        }
        if ($wajibPassword || $data['password'] !== '') {
            if (mb_strlen($data['password']) < 8) {
                return 'Password minimal 8 karakter.';
            }
        }

        return null;
    }

    /** Redirect lalu hentikan eksekusi. */
    private function kembali(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
