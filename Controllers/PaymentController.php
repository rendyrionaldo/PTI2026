<?php
/**
 * Controllers/PaymentController.php
 * Pembayaran customer dan verifikasi pembayaran oleh admin.
 */

require_once __DIR__ . '/../Models/Payment.php';

class PaymentController
{
    private const MAX_UPLOAD_SIZE = 5242880;

    private Payment $payments;

    public function __construct()
    {
        $this->payments = new Payment();
    }

    public function riwayat(): void
    {
        wajib_customer();

        $orders = $this->payments->pesananCustomer((int) $_SESSION['user_id']);
        require VIEW_PATH . 'customer/pesanan.php';
    }

    public function form(): void
    {
        wajib_customer();

        $order = $this->payments->pesananCustomerById(
            (int) ($_GET['id'] ?? 0),
            (int) $_SESSION['user_id']
        );

        if ($order === null) {
            $_SESSION['flash_error'] = 'Pesanan tidak ditemukan.';
            $this->redirect('/pesanan');
        }

        $order['bisa_bayar'] = $this->bisaBayar($order);
        $rekening = ['bank' => 'BCA', 'nomor' => '56783452608', 'atas_nama' => 'Toko Air Advintor'];
        $error = null;
        require VIEW_PATH . 'customer/pembayaran.php';
    }

    public function kirim(): void
    {
        wajib_customer();

        $idPesanan = (int) ($_POST['id'] ?? 0);
        $idUser = (int) $_SESSION['user_id'];
        $order = $this->payments->pesananCustomerById($idPesanan, $idUser);

        if ($order === null) {
            $_SESSION['flash_error'] = 'Pesanan tidak ditemukan.';
            $this->redirect('/pesanan');
        }

        $order['bisa_bayar'] = $this->bisaBayar($order);
        $rekening = ['bank' => 'BCA', 'nomor' => '56783452608', 'atas_nama' => 'Toko Air Advintor'];
        $error = null;

        if (!$order['bisa_bayar']) {
            $error = 'Bukti pembayaran belum dapat dikirim untuk pesanan ini.';
            require VIEW_PATH . 'customer/pembayaran.php';
            return;
        }

        [$namaFile, $error] = $this->unggahBukti($_FILES['bukti'] ?? null);
        if ($error !== null || $namaFile === null) {
            if ($error === null) {
                $error = 'Bukti pembayaran tidak dapat diproses.';
            }
            require VIEW_PATH . 'customer/pembayaran.php';
            return;
        }

        if (!$this->payments->simpanBukti($idPesanan, $idUser, $namaFile)) {
            $path = __DIR__ . '/../storage/pembayaran/' . $namaFile;
            if (is_file($path)) {
                unlink($path);
            }

            $order = $this->payments->pesananCustomerById($idPesanan, $idUser);
            if ($order === null) {
                $_SESSION['flash_error'] = 'Pesanan tidak ditemukan.';
                $this->redirect('/pesanan');
            }
            $order['bisa_bayar'] = $this->bisaBayar($order);
            $error = 'Status pesanan berubah. Muat ulang halaman sebelum mengirim pembayaran.';
            require VIEW_PATH . 'customer/pembayaran.php';
            return;
        }

        $_SESSION['flash_ok'] = 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.';
        $this->redirect('/pesanan');
    }

    public function adminIndex(): void
    {
        wajib_admin();

        $payments = $this->payments->semua();
        $total = count($payments);
        require VIEW_PATH . 'admin/Pemesanan/pembayaran.php';
    }

    public function updateStatus(): void
    {
        wajib_admin();

        $idPembayaran = (int) ($_POST['id_pembayaran'] ?? 0);
        $status = trim((string) ($_POST['status_bayar'] ?? ''));
        $statusValid = ['menunggu verifikasi', 'diverifikasi', 'ditolak'];

        if ($idPembayaran < 1 || !in_array($status, $statusValid, true)) {
            $_SESSION['flash_error'] = 'Status pembayaran tidak valid.';
            $this->redirect('/admin/pembayaran');
        }

        if (!$this->payments->ubahStatus($idPembayaran, $status)) {
            $_SESSION['flash_error'] = 'Data pembayaran tidak ditemukan.';
            $this->redirect('/admin/pembayaran');
        }

        if ($status === 'diverifikasi') {
            // Pembayaran diterima: pesanan otomatis masuk tahap cetak.
            $this->payments->verifikasi($idPembayaran);
            $_SESSION['flash_ok'] = 'Pembayaran diverifikasi. Status pesanan otomatis menjadi "dicetak".';
        } else {
            $_SESSION['flash_ok'] = 'Status pembayaran berhasil diperbarui.';
        }

        $this->redirect('/admin/pembayaran');
    }

    public function lihatBukti(): void
    {
        wajib_admin();

        $namaFile = $this->payments->namaBukti((int) ($_GET['id'] ?? 0));
        if ($namaFile === null) {
            http_response_code(404);
            exit('Bukti pembayaran tidak ditemukan.');
        }

        $path = __DIR__ . '/../storage/pembayaran/' . basename($namaFile);
        if (!is_file($path) || !is_readable($path)) {
            http_response_code(404);
            exit('File bukti pembayaran tidak ditemukan.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($path);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'application/pdf'], true)) {
            http_response_code(415);
            exit('Format file bukti pembayaran tidak didukung.');
        }

        header('Content-Type: ' . $mime);
        header('Content-Disposition: ' . ($mime === 'application/pdf' ? 'attachment' : 'inline')
            . '; filename="' . basename($namaFile) . '"');
        header('Content-Length: ' . (string) filesize($path));
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    private function bisaBayar(array $order): bool
    {
        return in_array($order['status'], ['diproses', 'desain selesai'], true)
            && (empty($order['status_bayar']) || $order['status_bayar'] === 'ditolak');
    }

    /** @return array{0: ?string, 1: ?string} */
    private function unggahBukti(?array $file): array
    {
        if ($file === null || !isset($file['error'])) {
            return [null, 'Pilih file bukti pembayaran terlebih dahulu.'];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $pesan = match ($file['error']) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran file melebihi batas upload server.',
                UPLOAD_ERR_NO_FILE => 'Pilih file bukti pembayaran terlebih dahulu.',
                default => 'File bukti pembayaran gagal diunggah.',
            };
            return [null, $pesan];
        }

        if ($file['size'] < 1 || $file['size'] > self::MAX_UPLOAD_SIZE) {
            return [null, 'Ukuran bukti pembayaran maksimal 5 MB.'];
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            return [null, 'File yang dikirim tidak valid.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $ekstensi = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf',
        ][$mime] ?? null;

        if ($ekstensi === null) {
            return [null, 'Format bukti harus JPG, PNG, atau PDF.'];
        }

        $direktori = __DIR__ . '/../storage/pembayaran';
        if (!is_dir($direktori) && !mkdir($direktori, 0755, true) && !is_dir($direktori)) {
            return [null, 'Folder penyimpanan bukti pembayaran tidak dapat dibuat.'];
        }

        $namaFile = bin2hex(random_bytes(16)) . '.' . $ekstensi;
        if (!move_uploaded_file($file['tmp_name'], $direktori . '/' . $namaFile)) {
            return [null, 'Bukti pembayaran gagal disimpan.'];
        }

        return [$namaFile, null];
    }

    private function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }
}
