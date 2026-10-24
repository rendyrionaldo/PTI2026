<?php
/**
 * Controllers/AdminController.php
 * Halaman Admin untuk customer dan CRUD produk untuk admin.
 */

require_once __DIR__ . '/../Models/Admin.php';

class AdminController
{
    private Admin $admin;

    public function __construct()
    {
        $this->admin = new Admin();
    }

    /* =====================================================
     * ADMIN - DAFTAR Admin
     * ===================================================== */
    public function adminIndex(): void
    {
        wajib_admin();

        $admin = $this->admin->semua();
        $total  = count($admin);

        require VIEW_PATH . 'admin/UserAdmin/admin_ad.php';
    }

    /* =====================================================
     * ADMIN - FORM TAMBAH
     * ===================================================== */
    public function create(): void
    {
        wajib_admin();

        $old   = ['username' => '', 'email' => '', 'password' => '', 'role' => 'Admin'];
        $error = null;

        require VIEW_PATH . 'admin/UserAdmin/admin_tambah.php';
    }

    /* =====================================================
     * ADMIN - SIMPAN Admin BARU
     * ===================================================== */
    public function store(): void
    {
        wajib_admin();

        $data  = $this->input();
        $error = $this->validasi($data);

        if ($error === null) {
                $this->admin->tambah(
                    $data['username'],
                    $data['email'],
                    $data['password'],
                    $data['role']
                );

                $_SESSION['flash_ok'] = 'Admin "' . $data['username'] . '" berhasil ditambahkan.';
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
            $_SESSION['flash_error'] = 'Admin tidak ditemukan.';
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

        $id      = (int) ($_POST['id'] ?? 0);
        $admin = $this->admin->cari($id);

        if (!$admin) {
            $_SESSION['flash_error'] = 'Admin tidak ditemukan.';
            $this->kembali('/admin/admin');
        }

        $data    = $this->input();
        $error   = $this->validasi($data);


        if ($error !== null) {
            // Tampilkan kembali isi form yang baru dikirim.
            $admin = array_merge($admin, $data);
            require VIEW_PATH . 'admin/UserAdmin/admin_edit.php';
            return;
        }

        $this->admin->ubah(
            $id,
            $data['username'],
            $data['email'],
            $data['password']
        );

        $_SESSION['flash_ok'] = 'Admin "' . $data['username'] . '" berhasil diperbarui.';
        $this->kembali('/admin/admin');
    }

    /** Ambil input form produk. */
    private function input(): array
    {
        return [
            'username' => trim((string) ($_POST['username'] ?? '')),
            'email'    => trim((string) ($_POST['email'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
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
            $_SESSION['flash_error'] = 'Admin tidak ditemukan.';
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

        $id      = (int) ($_POST['id_admin'] ?? 0);
        $admin = $this->admin->cari($id);

        if (!$admin) {
            $_SESSION['flash_error'] = 'Admin tidak ditemukan.';
            $this->kembali('/admin/admin');
        }

        $this->admin->hapus($id);

        $_SESSION['flash_ok'] = 'Admin "' . $admin['username'] . '" berhasil dihapus.';
        $this->kembali('/admin/admin');
    }

    /** Validasi input admin; mengembalikan pesan error atau null. */
    private function validasi(array $data): ?string
    {
        if ($data['username'] === '') {
            return 'Username wajib diisi.';
        }
        if ($data['email'] === '') {
            return 'Email wajib diisi.';
        }
        if (mb_strlen($data['password']) < 8) {
            return 'Password minimal 8 karakter.';
        }
        if ($data['role'] === '') {
            return 'Role admin tidak valid.';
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
