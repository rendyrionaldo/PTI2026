<?php
/**
 * Controllers/BannerController.php
 * Halaman banner untuk customer dan CRUD banner untuk admin.
 */

require_once __DIR__ . '/../Models/Banner.php';
require_once __DIR__ . '/../Models/Video.php';

class BannerController
{
    private Banner $banners;

    public function __construct()
    {
        $this->banners = new Banner();
    }

    /** Beranda customer dengan seluruh gambar banner yang tersedia. */
    public function beranda(): void
    {
        $banners = array_values(array_filter(
            $this->banners->semua(),
            static function (array $banner): bool {
                return !empty($banner['file_banner']);
            }
        ));
        $banners = array_map(static function (array $banner): array {
            return [
                'gambar' => (string) $banner['file_banner'],
                'judul'  => (string) $banner['judul_banner'],
            ];
        }, $banners);

        $arsip = array_map(static function (array $video): array {
            $url = (string) $video['file_video'];
            return [
                'judul'        => (string) $video['judul'],
                'url'          => Video::urlSematan($url),
                'url_langsung' => Video::urlBerkasLangsung($url),
                'tanggal'      => $video['tanggal'],
            ];
        }, (new Video())->semua(true));

        require VIEW_PATH . 'customer/beranda.php';
    }

    /* =====================================================
     * ADMIN - DAFTAR BANNER
     * ===================================================== */
    public function adminIndex(): void
    {
        wajib_admin();

        $products = $this->banners->semua();
        $total    = count($products);

        require VIEW_PATH . 'admin/Banner/banner_ad.php';
    }

    /* =====================================================
     * ADMIN - FORM TAMBAH
     * ===================================================== */
    public function create(): void
    {
        wajib_admin();

        $old   = ['judul_banner' => ''];
        $error = null;

        require VIEW_PATH . 'admin/Banner/banner_tambah.php';
    }

    /* =====================================================
     * ADMIN - SIMPAN BANNER BARU
     * ===================================================== */
    public function store(): void
    {
        wajib_admin();

        $data  = $this->input();
        $error = $this->validasi($data);

        if ($error === null) {
            [$gambar, $errorUpload] = $this->unggahGambar($_FILES['gambar'] ?? null);

            if ($errorUpload !== null) {
                $error = $errorUpload;
            } else {
                if ($gambar === null) {
                    $error = 'Gambar banner wajib dipilih.';
                } else {
                    $this->banners->tambah($data['judul_banner'], $gambar);

                    $_SESSION['flash_ok'] = 'Banner "' . $data['judul_banner'] . '" berhasil ditambahkan.';
                    $this->kembali('/admin/banner');
                }
            }
        }

        $old = $data;
        require VIEW_PATH . 'admin/Banner/banner_tambah.php';
    }

    /* =====================================================
     * ADMIN - FORM EDIT
     * ===================================================== */
    public function edit(): void
    {
        wajib_admin();

        $product = $this->banners->cari((int) ($_GET['id'] ?? 0));

        if (!$product) {
            $_SESSION['flash_error'] = 'Banner tidak ditemukan.';
            $this->kembali('/admin/banner');
        }

        $error = null;
        require VIEW_PATH . 'admin/Banner/banner_edit.php';
    }

    /* =====================================================
     * ADMIN - SIMPAN PERUBAHAN
     * ===================================================== */
    public function update(): void
    {
        wajib_admin();

        $id      = (int) ($_POST['id_banner'] ?? 0);
        $product = $this->banners->cari($id);

        if (!$product) {
            $_SESSION['flash_error'] = 'Banner tidak ditemukan.';
            $this->kembali('/admin/banner');
        }

        $data    = $this->input();
        $error   = $this->validasi($data);
        $gambarBaru = null;

        if ($error === null) {
            [$gambarBaru, $errorUpload] = $this->unggahGambar($_FILES['gambar'] ?? null);

            if ($errorUpload !== null) {
                $error = $errorUpload;
            }
        }

        if ($error !== null) {
            // Tampilkan kembali isi form yang baru dikirim.
            $product = array_merge($product, $data);
            require VIEW_PATH . 'admin/Banner/banner_edit.php';
            return;
        }

        $gambarFinal = $gambarBaru ?? $product['file_banner'];

        $this->banners->ubah($id, $data['judul_banner'], $gambarFinal);

        if ($gambarBaru !== null) {
            $this->hapusBerkas($product['file_banner']);
        }

        $_SESSION['flash_ok'] = 'Banner "' . $data['judul_banner'] . '" berhasil diperbarui.';
        $this->kembali('/admin/banner');
    }

    /* =====================================================
     * ADMIN - KONFIRMASI HAPUS
     * ===================================================== */
    public function hapus(): void
    {
        wajib_admin();

        $product = $this->banners->cari((int) ($_GET['id'] ?? 0));

        if (!$product) {
            $_SESSION['flash_error'] = 'Banner tidak ditemukan.';
            $this->kembali('/admin/banner');
        }

        $error = null;
        require VIEW_PATH . 'admin/Banner/banner_hapus.php';
    }

    /* =====================================================
     * ADMIN - PROSES HAPUS
     * ===================================================== */
    public function destroy(): void
    {
        wajib_admin();

        $id      = (int) ($_POST['id_banner'] ?? 0);
        $product = $this->banners->cari($id);

        if (!$product) {
            $_SESSION['flash_error'] = 'Banner tidak ditemukan.';
            $this->kembali('/admin/banner');
        }

        $this->banners->hapus($id);
        $this->hapusBerkas($product['file_banner']);

        $_SESSION['flash_ok'] = 'Banner "' . $product['judul_banner'] . '" berhasil dihapus.';
        $this->kembali('/admin/banner');
    }

    /* =====================================================
     * HELPER
     * ===================================================== */

    /** Ambil input form banner. */
    private function input(): array
    {
        return [
            'judul_banner' => trim((string) ($_POST['judul_banner'] ?? '')),
        ];
    }

    /** Validasi input banner; mengembalikan pesan error atau null. */
    private function validasi(array $data): ?string
    {
        if ($data['judul_banner'] === '') {
            return 'Tema banner wajib diisi.';
        }
        if (mb_strlen($data['judul_banner']) > 255) {
            return 'Tema banner maksimal 255 karakter.';
        }

        return null;
    }

    /**
     * Unggah gambar banner ke Public/Asset/Gambar.
     * @return array{0: ?string, 1: ?string} [nama file, pesan error]
     */
    private function unggahGambar(?array $file): array
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return [null, 'Gambar gagal diunggah. Coba lagi.'];
        }

        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            return [null, 'Ukuran gambar maksimal 5 MB.'];
        }

        $info = @getimagesize($file['tmp_name']);
        $mime = $info['mime'] ?? '';
        $izin = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($izin[$mime])) {
            return [null, 'Format gambar harus JPG, PNG, atau WEBP.'];
        }

        $folder = dirname(__DIR__) . '/Public/Asset/Gambar';
        if (!is_dir($folder) && !@mkdir($folder, 0775, true)) {
            return [null, 'Folder gambar tidak bisa dibuat.'];
        }

        $nama = 'banner_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $izin[$mime];
        $path = $folder . '/' . $nama;

        if (!@move_uploaded_file($file['tmp_name'], $path)) {
            return [null, 'Gambar gagal disimpan. Periksa izin folder Asset/Gambar.'];
        }

        return [$nama, null];
    }

    /** Hapus file gambar lama dari folder Asset/Gambar. */
    private function hapusBerkas(?string $nama): void
    {
        if (!$nama) {
            return;
        }

        $path = dirname(__DIR__) . '/Public/Asset/Gambar/' . basename($nama);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    /** Redirect lalu hentikan eksekusi. */
    private function kembali(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
