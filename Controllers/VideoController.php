<?php
/**
 * Halaman video customer dan pengelolaan video untuk admin.
 */

require_once __DIR__ . '/../models/Video.php';

class VideoController
{
    private Video $videos;

    public function __construct()
    {
        $this->videos = new Video();
    }

    public function adminIndex(): void
    {
        wajib_admin();
        $products = $this->videos->semua();
        $total = count($products);
        require VIEW_PATH . 'admin/Vidio/video_ad.php';
    }

    public function create(): void
    {
        wajib_admin();
        $old = ['judul' => '', 'file_video' => ''];
        $error = null;
        require VIEW_PATH . 'admin/Vidio/vidio_tambah.php';
    }

    public function store(): void
    {
        wajib_admin();
        $data = $this->input();
        $error = $this->validasi($data);

        if ($error === null) {
            $this->videos->tambah($data['judul'], $data['file_video']);
            $_SESSION['flash_ok'] = 'Video "' . $data['judul'] . '" berhasil ditambahkan.';
            $this->kembali('/admin/vidio');
        }

        $old = $data;
        require VIEW_PATH . 'admin/Vidio/vidio_tambah.php';
    }

    public function edit(): void
    {
        wajib_admin();
        $product = $this->videos->cari((int) ($_GET['id'] ?? 0));

        if (!$product) {
            $_SESSION['flash_error'] = 'Video tidak ditemukan.';
            $this->kembali('/admin/vidio');
        }

        $error = null;
        require VIEW_PATH . 'admin/Vidio/vidio_edit.php';
    }

    public function update(): void
    {
        wajib_admin();
        $id = (int) ($_POST['id_video'] ?? 0);
        $product = $this->videos->cari($id);

        if (!$product) {
            $_SESSION['flash_error'] = 'Video tidak ditemukan.';
            $this->kembali('/admin/vidio');
        }

        $data = $this->input();
        $error = $this->validasi($data);
        if ($error !== null) {
            $product = array_merge($product, $data);
            require VIEW_PATH . 'admin/Vidio/vidio_edit.php';
            return;
        }

        $this->videos->ubah($id, $data['judul'], $data['file_video']);
        $_SESSION['flash_ok'] = 'Video "' . $data['judul'] . '" berhasil diperbarui.';
        $this->kembali('/admin/vidio');
    }

    public function ubahStatus(): void
    {
        wajib_admin();
        $id = (int) ($_POST['id_video'] ?? 0);
        $product = $this->videos->cari($id);

        if (!$product) {
            $_SESSION['flash_error'] = 'Video tidak ditemukan.';
            $this->kembali('/admin/vidio');
        }

        $aktif = (string) ($_POST['status'] ?? '') === '1';
        $this->videos->ubahStatus($id, $aktif);
        $_SESSION['flash_ok'] = $aktif
            ? 'Video berhasil diaktifkan dan akan tampil di beranda.'
            : 'Video berhasil dinonaktifkan dan disembunyikan dari beranda.';
        $this->kembali('/admin/vidio');
    }

    public function hapus(): void
    {
        wajib_admin();
        $product = $this->videos->cari((int) ($_GET['id'] ?? 0));

        if (!$product) {
            $_SESSION['flash_error'] = 'Video tidak ditemukan.';
            $this->kembali('/admin/vidio');
        }

        $error = null;
        require VIEW_PATH . 'admin/Vidio/vidio_hapus.php';
    }

    public function destroy(): void
    {
        wajib_admin();
        $id = (int) ($_POST['id_video'] ?? 0);
        $product = $this->videos->cari($id);

        if (!$product) {
            $_SESSION['flash_error'] = 'Video tidak ditemukan.';
            $this->kembali('/admin/vidio');
        }

        $this->videos->hapus($id);
        $_SESSION['flash_ok'] = 'Video "' . $product['judul'] . '" berhasil dihapus.';
        $this->kembali('/admin/vidio');
    }

    private function input(): array
    {
        return [
            'judul' => trim((string) ($_POST['judul'] ?? '')),
            'file_video' => trim((string) ($_POST['file_video'] ?? '')),
        ];
    }

    private function validasi(array $data): ?string
    {
        if ($data['judul'] === '') {
            return 'Judul video wajib diisi.';
        }
        if (mb_strlen($data['judul']) > 255) {
            return 'Judul video maksimal 255 karakter.';
        }
        if (!filter_var($data['file_video'], FILTER_VALIDATE_URL)) {
            return 'Link video harus berupa URL yang valid.';
        }

        $skema = strtolower((string) parse_url($data['file_video'], PHP_URL_SCHEME));
        if (!in_array($skema, ['http', 'https'], true)) {
            return 'Link video harus menggunakan HTTP atau HTTPS.';
        }

        return null;
    }

    private function kembali(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
