<?php
/**
 * Controllers/ProductController.php
 * Halaman produk untuk customer dan CRUD produk untuk admin.
 */

require_once __DIR__ . '/../Models/Product.php';

class ProductController
{
    private Product $products;

    public function __construct()
    {
        $this->products = new Product();
    }

    /* =====================================================
     * CUSTOMER - KATALOG PRODUK
     * ===================================================== */
    public function index(): void
    {
        $rows = $this->products->semua();

        // Sesuaikan nama kolom database dengan kontrak view customer.
        $products = array_map(static function (array $p): array {
            return [
                'id'        => (int) $p['id_produk'],
                'nama'      => (string) $p['nama_produk'],
                'harga'     => (int) $p['harga'],
                'gambar'    => $p['gambar'] !== null ? (string) $p['gambar'] : '',
                'deskripsi' => (string) ($p['deskripsi'] ?? ''),
            ];
        }, $rows);

        require VIEW_PATH . 'customer/produk.php';
    }

    /* =====================================================
     * CUSTOMER - DETAIL PRODUK
     * ===================================================== */
    public function detail(): void
    {
        $row = $this->products->cari((int) ($_GET['id'] ?? 0));

        $product = null;
        if ($row) {
            $product = [
                'id'        => (int) $row['id_produk'],
                'nama'      => (string) $row['nama_produk'],
                'harga'     => (int) $row['harga'],
                'gambar'    => $row['gambar'] !== null ? (string) $row['gambar'] : '',
                'deskripsi' => (string) ($row['deskripsi'] ?? ''),
            ];
        }

        require VIEW_PATH . 'customer/detailproduk.php';
    }

    /* =====================================================
     * ADMIN - DAFTAR PRODUK
     * ===================================================== */
    public function adminIndex(): void
    {
        wajib_admin();

        $products = $this->products->semua();
        $total    = count($products);

        require VIEW_PATH . 'admin/Produk/produk_ad.php';
    }

    /* =====================================================
     * ADMIN - FORM TAMBAH
     * ===================================================== */
    public function create(): void
    {
        wajib_admin();

        $old   = ['nama_produk' => '', 'deskripsi' => '', 'harga' => ''];
        $error = null;

        require VIEW_PATH . 'admin/Produk/produk_tambah.php';
    }

    /* =====================================================
     * ADMIN - SIMPAN PRODUK BARU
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
                $this->products->tambah(
                    $data['nama_produk'],
                    $data['deskripsi'] !== '' ? $data['deskripsi'] : null,
                    $data['harga'],
                    $gambar
                );

                $_SESSION['flash_ok'] = 'Produk "' . $data['nama_produk'] . '" berhasil ditambahkan.';
                $this->kembali('/admin/produk');
            }
        }

        $old = $data;
        require VIEW_PATH . 'admin/Produk/produk_tambah.php';
    }

    /* =====================================================
     * ADMIN - FORM EDIT
     * ===================================================== */
    public function edit(): void
    {
        wajib_admin();

        $product = $this->products->cari((int) ($_GET['id'] ?? 0));

        if (!$product) {
            $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
            $this->kembali('/admin/produk');
        }

        $error = null;
        require VIEW_PATH . 'admin/Produk/produk_edit.php';
    }

    /* =====================================================
     * ADMIN - SIMPAN PERUBAHAN
     * ===================================================== */
    public function update(): void
    {
        wajib_admin();

        $id      = (int) ($_POST['id_produk'] ?? 0);
        $product = $this->products->cari($id);

        if (!$product) {
            $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
            $this->kembali('/admin/produk');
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
            require VIEW_PATH . 'admin/Produk/produk_edit.php';
            return;
        }

        $gambarFinal = $gambarBaru ?? $product['gambar'];

        $this->products->ubah(
            $id,
            $data['nama_produk'],
            $data['deskripsi'] !== '' ? $data['deskripsi'] : null,
            $data['harga'],
            $gambarFinal
        );

        if ($gambarBaru !== null) {
            $this->hapusBerkas($product['gambar']);
        }

        $_SESSION['flash_ok'] = 'Produk "' . $data['nama_produk'] . '" berhasil diperbarui.';
        $this->kembali('/admin/produk');
    }

    /* =====================================================
     * ADMIN - KONFIRMASI HAPUS
     * ===================================================== */
    public function hapus(): void
    {
        wajib_admin();

        $product = $this->products->cari((int) ($_GET['id'] ?? 0));

        if (!$product) {
            $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
            $this->kembali('/admin/produk');
        }

        $error = null;
        require VIEW_PATH . 'admin/Produk/produk_hapus.php';
    }

    /* =====================================================
     * ADMIN - PROSES HAPUS
     * ===================================================== */
    public function destroy(): void
    {
        wajib_admin();

        $id      = (int) ($_POST['id_produk'] ?? 0);
        $product = $this->products->cari($id);

        if (!$product) {
            $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
            $this->kembali('/admin/produk');
        }

        $this->products->hapus($id);
        $this->hapusBerkas($product['gambar']);

        $_SESSION['flash_ok'] = 'Produk "' . $product['nama_produk'] . '" berhasil dihapus.';
        $this->kembali('/admin/produk');
    }

    /* =====================================================
     * HELPER
     * ===================================================== */

    /** Ambil input form produk. */
    private function input(): array
    {
        return [
            'nama_produk' => trim((string) ($_POST['nama_produk'] ?? '')),
            'deskripsi'   => trim((string) ($_POST['deskripsi'] ?? '')),
            'harga'       => (int) ($_POST['harga'] ?? 0),
        ];
    }

    /** Validasi input produk; mengembalikan pesan error atau null. */
    private function validasi(array $data): ?string
    {
        if ($data['nama_produk'] === '') {
            return 'Nama produk wajib diisi.';
        }
        if (mb_strlen($data['nama_produk']) > 150) {
            return 'Nama produk maksimal 150 karakter.';
        }
        if (mb_strlen($data['deskripsi']) > 500) {
            return 'Deskripsi maksimal 500 karakter.';
        }
        if ($data['harga'] <= 0) {
            return 'Harga produk harus lebih dari 0.';
        }

        return null;
    }

    /**
     * Unggah gambar produk ke Public/Asset/Gambar.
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

        $nama = 'produk_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $izin[$mime];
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
