<?php
/**
 * Controllers/OrderController.php
 * Pembuatan, edit, dan pembatalan pesanan oleh customer.
 */

require_once __DIR__ . '/../Models/Order.php';
require_once __DIR__ . '/../Models/Product.php';

class OrderController
{
    private const MAX_UPLOAD_SIZE = 5242880; // 5 MB

    private Pesanan $orders;
    private Product $products;

    public function __construct()
    {
        $this->orders   = new Pesanan();
        $this->products = new Product();
    }

    /* =====================================================
     * CUSTOMER - DAFTAR PESANAN
     * ===================================================== */
    public function index(): void
    {
        wajib_customer();

        $rows   = $this->orders->getPesananByUser((int) $_SESSION['user_id']);
        $orders = array_map(fn(array $p): array => $this->petakan($p), $rows);

        require VIEW_PATH . 'customer/pesanan.php';
    }

    /* =====================================================
     * CUSTOMER - BUAT PESANAN
     * ===================================================== */
    public function store(): void
    {
        wajib_customer();

        $idProduk = (int) ($_POST['id_produk'] ?? 0);
        $jumlah   = (int) ($_POST['jumlah'] ?? 0);
        $ukuran   = trim((string) ($_POST['ukuran'] ?? ''));
        $catatan  = trim((string) ($_POST['catatan'] ?? ''));
        $noHp     = trim((string) ($_POST['no_hp'] ?? ''));

        $kembali = '/produk/detail?id=' . $idProduk;
        $error   = $this->validasi($idProduk, $jumlah, $ukuran, $catatan, $noHp);

        if ($error !== null) {
            $_SESSION['flash_error'] = $error;
            $this->redirect($idProduk > 0 ? $kembali : '/produk');
        }

        $produk = $this->products->cari($idProduk);
        if (!$produk) {
            $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
            $this->redirect('/produk');
        }

        [$fileContoh, $errorUpload] = $this->unggahFileContoh($_FILES['file_contoh'] ?? null);
        if ($errorUpload !== null) {
            $_SESSION['flash_error'] = $errorUpload;
            $this->redirect($kembali);
        }

        $total = (int) $produk['harga'] * $jumlah;

        $this->orders->tambah(
            $idProduk,
            (int) $_SESSION['user_id'],
            $jumlah,
            $ukuran,
            $catatan !== '' ? $catatan : null,
            $noHp,
            $fileContoh,
            $total
        );

        $_SESSION['flash_ok'] = 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.';
        $this->redirect('/pesanan');
    }

    /* =====================================================
     * CUSTOMER - FORM EDIT
     * ===================================================== */
    public function edit(): void
    {
        wajib_customer();

        $order = $this->ambilPesananMilik((int) ($_GET['id'] ?? 0));

        if (!boleh('edit', $order['status'])) {
            $_SESSION['flash_error'] = 'Pesanan yang sudah diproses tidak dapat diubah.';
            $this->redirect('/pesanan');
        }

        $error = null;
        require VIEW_PATH . 'customer/editpesanan.php';
    }

    /* =====================================================
     * CUSTOMER - SIMPAN PERUBAHAN
     * ===================================================== */
    public function update(): void
    {
        wajib_customer();

        $order = $this->ambilPesananMilik((int) ($_POST['id'] ?? 0));

        if (!boleh('edit', $order['status'])) {
            $_SESSION['flash_error'] = 'Pesanan yang sudah diproses tidak dapat diubah.';
            $this->redirect('/pesanan');
        }

        $jumlah  = (int) ($_POST['jumlah'] ?? 0);
        $ukuran  = trim((string) ($_POST['ukuran'] ?? ''));
        $catatan = trim((string) ($_POST['catatan'] ?? ''));
        $noHp    = trim((string) ($_POST['no_hp'] ?? ''));

        $error = $this->validasi((int) $order['id_produk'], $jumlah, $ukuran, $catatan, $noHp);

        if ($error !== null) {
            $error = $error;
            require VIEW_PATH . 'customer/editpesanan.php';
            return;
        }

        [$fileBaru, $errorUpload] = $this->unggahFileContoh($_FILES['file_contoh'] ?? null);
        if ($errorUpload !== null) {
            $error = $errorUpload;
            require VIEW_PATH . 'customer/editpesanan.php';
            return;
        }

        $fileFinal = $fileBaru ?? $order['file_contoh'];
        $total     = (int) $order['harga'] * $jumlah;

        $this->orders->ubah(
            (int) $order['id'],
            $jumlah,
            $ukuran,
            $catatan !== '' ? $catatan : null,
            $noHp,
            $fileFinal,
            $total
        );

        if ($fileBaru !== null && !empty($order['file_contoh'])) {
            $this->hapusFileContoh($order['file_contoh']);
        }

        $_SESSION['flash_ok'] = 'Pesanan berhasil diperbarui.';
        $this->redirect('/pesanan');
    }

    /* =====================================================
     * CUSTOMER - BATALKAN PESANAN
     * ===================================================== */
    public function batal(): void
    {
        wajib_customer();

        $order = $this->ambilPesananMilik((int) ($_POST['id'] ?? 0));

        if (!boleh('batalkan', $order['status'])) {
            $_SESSION['flash_error'] = 'Pesanan ini sudah tidak dapat dibatalkan.';
            $this->redirect('/pesanan');
        }

        $this->orders->batal((int) $order['id']);

        $_SESSION['flash_ok'] = 'Pesanan berhasil dibatalkan.';
        $this->redirect('/pesanan');
    }

    /* =====================================================
     * CUSTOMER - REVISI PESANAN
     * ===================================================== */
    public function revisi(): void
    {
        wajib_customer();

        $order = $this->ambilPesananMilik((int) ($_POST['id'] ?? 0));

        if (!boleh('revisi', $order['status'])) {
            $_SESSION['flash_error'] = 'Pesanan ini tidak dapat diminta revisi.';
            $this->redirect('/pesanan');
        }

        $catatan = trim((string) ($_POST['catatan_revisi'] ?? ''));

        if ($catatan === '') {
            $_SESSION['flash_error'] = 'Catatan revisi wajib diisi.';
            $this->redirect('/pesanan');
        }
        if (mb_strlen($catatan) > 200) {
            $_SESSION['flash_error'] = 'Catatan revisi maksimal 200 karakter.';
            $this->redirect('/pesanan');
        }

        $this->orders->revisi((int) $order['id'], $catatan);

        $_SESSION['flash_ok'] = 'Permintaan revisi berhasil dikirim ke admin.';
        $this->redirect('/pesanan');
    }

    /* =====================================================
     * ADMIN - DAFTAR PESANAN
     * ===================================================== */
    public function adminIndex(): void
    {
        wajib_admin();

        $daftarStatus = [
            Pesanan::STATUS_REVISI,
            Pesanan::STATUS_DIPROSES,
            Pesanan::STATUS_DESAIN_SELESAI,
            Pesanan::STATUS_DICETAK,
            Pesanan::STATUS_SELESAI,
            Pesanan::STATUS_DIBATALKAN,
        ];

        $filter = strtolower(trim((string) ($_GET['status'] ?? '')));

        if (in_array($filter, $daftarStatus, true)) {
            $orders = $this->orders->filterByStatus($filter);
        } else {
            $filter = '';
            $orders = $this->orders->semua();
        }

        $total        = count($orders);
        $jumlahStatus = $this->orders->jumlahPerStatus();
        $jumlahSemua  = array_sum($jumlahStatus);

        require VIEW_PATH . 'admin/Pemesanan/pesanan_ad.php';
    }

    /* =====================================================
     * ADMIN - UBAH STATUS PESANAN
     * ===================================================== */
    public function adminUpdateStatus(): void
    {
        wajib_admin();

        $id      = (int) ($_POST['id_pesanan'] ?? 0);
        $status  = trim((string) ($_POST['status'] ?? ''));
        $kembali = trim((string) ($_POST['filter'] ?? ''));

        $valid = [
            Pesanan::STATUS_REVISI,
            Pesanan::STATUS_DIPROSES,
            Pesanan::STATUS_DESAIN_SELESAI,
            Pesanan::STATUS_DICETAK,
            Pesanan::STATUS_SELESAI,
            Pesanan::STATUS_DIBATALKAN,
        ];

        if ($id <= 0 || !in_array($status, $valid, true)) {
            $_SESSION['flash_error'] = 'Status pesanan tidak valid.';
            $this->redirect('/admin/pesanan');
        }

        if (!$this->orders->cari($id)) {
            $_SESSION['flash_error'] = 'Pesanan tidak ditemukan.';
            $this->redirect('/admin/pesanan');
        }

        $this->orders->ubahStatus($id, $status);

        $_SESSION['flash_ok'] = 'Status pesanan #' . $id . ' berhasil diperbarui.';
        $tujuan = '/admin/pesanan';
        if (in_array($kembali, $valid, true)) {
            $tujuan .= '?status=' . rawurlencode($kembali);
        }

        $this->redirect($tujuan);
    }

    /* =====================================================
     * ADMIN - UNGGAH FILE DESAIN
     * ===================================================== */
    public function adminUploadDesain(): void
    {
        wajib_admin();

        $id      = (int) ($_POST['id_pesanan'] ?? 0);
        $kembali = trim((string) ($_POST['filter'] ?? ''));
        $order   = $this->orders->cari($id);

        if (!$order) {
            $_SESSION['flash_error'] = 'Pesanan tidak ditemukan.';
            $this->redirect('/admin/pesanan');
        }

        if ($order['status'] === Pesanan::STATUS_DIBATALKAN) {
            $_SESSION['flash_error'] = 'Pesanan yang dibatalkan tidak dapat diberi file desain.';
            $this->redirect($this->tautanAdmin($kembali));
        }

        [$namaFile, $error] = $this->unggahBerkas($_FILES['file_desain'] ?? null, 'desain');

        if ($error !== null) {
            $_SESSION['flash_error'] = $error;
            $this->redirect($this->tautanAdmin($kembali));
        }

        $lama = $this->orders->namaDesain($id);
        $this->orders->simpanDesain($id, $namaFile, Pesanan::STATUS_DESAIN_SELESAI);

        if ($lama !== null) {
            $this->hapusBerkasUpload($lama);
        }

        $_SESSION['flash_ok'] = 'File desain pesanan #' . $id
            . ' berhasil diunggah. Status otomatis menjadi "desain selesai".';
        $this->redirect($this->tautanAdmin($kembali));
    }

    /** Hapus file desain pada sebuah pesanan. */
    public function adminHapusDesain(): void
    {
        wajib_admin();

        $id      = (int) ($_POST['id_pesanan'] ?? 0);
        $kembali = trim((string) ($_POST['filter'] ?? ''));
        $order   = $this->orders->cari($id);

        if (!$order) {
            $_SESSION['flash_error'] = 'Pesanan tidak ditemukan.';
            $this->redirect('/admin/pesanan');
        }

        $lama = $this->orders->namaDesain($id);

        if ($lama === null) {
            $_SESSION['flash_error'] = 'Pesanan ini belum memiliki file desain.';
            $this->redirect($this->tautanAdmin($kembali));
        }

        $this->orders->simpanDesain($id, '');
        $this->hapusBerkasUpload($lama);

        $_SESSION['flash_ok'] = 'File desain pesanan #' . $id . ' berhasil dihapus.';
        $this->redirect($this->tautanAdmin($kembali));
    }

    /* =====================================================
     * HELPER
     * ===================================================== */

    /** Ambil pesanan milik user aktif atau hentikan eksekusi. */
    private function ambilPesananMilik(int $id): array
    {
        $row = $this->orders->cariMilik($id, (int) $_SESSION['user_id']);

        if (!$row) {
            $_SESSION['flash_error'] = 'Pesanan tidak ditemukan.';
            $this->redirect('/pesanan');
        }

        return $this->petakan($row);
    }

    /** Samakan bentuk data model dengan yang dipakai view. */
    private function petakan(array $p): array
    {
        $harga  = (int) $p['harga'];
        $jumlah = (int) $p['jumlah'];

        return [
            'id'          => (int) $p['id_pesanan'],
            'id_produk'   => (int) $p['id_produk'],
            'produk'      => (string) $p['nama_produk'],
            'gambar'      => (string) ($p['gambar'] ?? ''),
            'harga'       => $harga,
            'jumlah'      => $jumlah,
            'total'       => (int) $p['total_penjualan'],
            'ukuran'      => (string) ($p['ukuran'] ?? ''),
            'catatan'     => (string) ($p['catatan'] ?? ''),
            'no_hp'       => (string) ($p['no_hp'] ?? ''),
            'file_contoh' => $p['file_contoh'] !== null ? (string) $p['file_contoh'] : '',
            'file_desain' => $p['file_desain'] !== null ? (string) $p['file_desain'] : '',
            'status'      => (string) $p['status'],
            'status_bayar' => null,
        ];
    }

    /** Validasi input pesanan; mengembalikan pesan error atau null. */
    private function validasi(int $idProduk, int $jumlah, string $ukuran, string $catatan, string $noHp): ?string
    {
        if ($idProduk <= 0) {
            return 'Produk tidak valid.';
        }
        if ($jumlah <= 0) {
            return 'Jumlah pesanan minimal 1.';
        }
        if (mb_strlen($ukuran) > 50) {
            return 'Ukuran maksimal 50 karakter.';
        }
        if (mb_strlen($catatan) > 255) {
            return 'Catatan maksimal 255 karakter.';
        }
        if ($noHp === '') {
            return 'Nomor handphone wajib diisi.';
        }
        if (!preg_match('/^[0-9]{9,13}$/', $noHp)) {
            return 'Nomor handphone harus 9 sampai 13 angka.';
        }

        return null;
    }

    /**
     * Unggah file contoh pesanan (opsional) ke Public/Upload.
     * @return array{0: ?string, 1: ?string} [nama file, pesan error]
     */
    private function unggahFileContoh(?array $file): array
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }

        return $this->unggahBerkas($file, 'pesanan');
    }

    /**
     * Unggah berkas pesanan (contoh/desain) ke Public/Upload.
     * @return array{0: ?string, 1: ?string} [nama file, pesan error]
     */
    private function unggahBerkas(?array $file, string $awalan): array
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [null, 'Pilih file terlebih dahulu.'];
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return [null, 'File gagal diunggah. Coba lagi.'];
        }

        if (($file['size'] ?? 0) < 1 || ($file['size'] ?? 0) > self::MAX_UPLOAD_SIZE) {
            return [null, 'Ukuran file maksimal 5 MB.'];
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            return [null, 'File yang dikirim tidak valid.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        $izin  = [
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'application/pdf' => 'pdf',
        ];

        if (!isset($izin[$mime])) {
            return [null, 'Format file harus JPG, PNG, atau PDF.'];
        }

        $folder = dirname(__DIR__) . '/Public/Upload';
        if (!is_dir($folder) && !mkdir($folder, 0775, true) && !is_dir($folder)) {
            return [null, 'Folder upload tidak dapat dibuat.'];
        }

        $nama = $awalan . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $izin[$mime];
        if (!move_uploaded_file($file['tmp_name'], $folder . '/' . $nama)) {
            return [null, 'File gagal disimpan.'];
        }

        return [$nama, null];
    }

    /** Hapus berkas dari Public/Upload. */
    private function hapusBerkasUpload(string $nama): void
    {
        $path = dirname(__DIR__) . '/Public/Upload/' . basename($nama);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    /** Tautan kembali ke daftar pesanan admin sambil mempertahankan filter. */
    private function tautanAdmin(string $filter): string
    {
        $valid = [
            Pesanan::STATUS_REVISI,
            Pesanan::STATUS_DIPROSES,
            Pesanan::STATUS_DESAIN_SELESAI,
            Pesanan::STATUS_DICETAK,
            Pesanan::STATUS_SELESAI,
            Pesanan::STATUS_DIBATALKAN,
        ];

        return in_array($filter, $valid, true)
            ? '/admin/pesanan?status=' . rawurlencode($filter)
            : '/admin/pesanan';
    }

    /** Hapus file contoh lama dari Public/Upload. */
    private function hapusFileContoh(string $nama): void
    {
        $path = dirname(__DIR__) . '/Public/Upload/' . basename($nama);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    /** Redirect lalu hentikan eksekusi. */
    private function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
