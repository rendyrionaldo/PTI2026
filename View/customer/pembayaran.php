<?php
/**
 * View/customer/pembayaran.php
 * Data dari PaymentController:
 *   $order    => ['id', 'produk', 'gambar', 'total', 'status']
 *   $rekening => ['bank', 'nomor', 'atas_nama']  (dari tabel store_info)
 * Jika belum dikirim controller, dipakai data contoh (hapus setelah controller siap).
 */
$title      = 'Pembayaran';
$activePage = 'pesanan';
$error      = $error ?? null;

if (!isset($order)) {
    $order = [
        'id' => (int) ($_GET['id'] ?? 1012), 'produk' => 'Kartu Nama', 'gambar' => '',
        'total' => 90000, 'status' => 'menunggu_pembayaran',
    ];
}
$rekening = $rekening ?? ['bank' => 'BCA', 'nomor' => '56783452608', 'atas_nama' => 'Toko Air Advintor'];

require __DIR__ . '/../layout/header.php';
?>

<div class="halaman">
<?php if (!boleh('bayar', $order['status'])): ?>
    <div class="panel kosong-besar" style="max-width:560px;margin-inline:auto">
        <h1 class="judul-halaman">Pesanan ini tidak perlu dibayar</h1>
        <p class="sub">Pembayaran sudah dikirim atau pesanan sudah dibatalkan.</p>
        <a class="tombol tombol-utama" href="<?= url('/pesanan') ?>">Kembali ke pesanan</a>
    </div>
<?php else: ?>
    <div class="kepala-halaman">
        <h1 class="judul-halaman">Pembayaran pesanan #<?= (int) $order['id'] ?></h1>
        <p class="sub">Transfer sesuai total, lalu unggah bukti pembayarannya.</p>
    </div>

    <div class="bayar-grid">
        <section class="panel">
            <h2>Transfer ke rekening</h2>

            <div class="rekening">
                <p class="rekening-bank">Bank <?= e($rekening['bank']) ?></p>
                <div class="rekening-nomor">
                    <strong><?= e($rekening['nomor']) ?></strong>
                    <button type="button" class="tombol tombol-garis tombol-kecil"
                            data-salin="<?= e($rekening['nomor']) ?>">
                        <i class="fa-regular fa-copy" aria-hidden="true"></i><span>Salin</span>
                    </button>
                </div>
                <p class="rekening-nama">a.n. <?= e($rekening['atas_nama']) ?></p>
            </div>

            <ol class="langkah-bayar">
                <li>Transfer sebesar <strong><?= rupiah($order['total']) ?></strong> sesuai total pesanan.</li>
                <li>Simpan bukti transfer dalam bentuk jpg, png, atau pdf.</li>
                <li>Unggah bukti di formulir ini. Admin akan memverifikasinya.</li>
            </ol>
        </section>

        <form class="panel" method="post" enctype="multipart/form-data" action="<?= url('/pembayaran/kirim') ?>">
            <h2>Unggah bukti pembayaran</h2>
            <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">

            <?php if ($error): ?>
                <div class="pesan pesan-error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <div class="field">
                <label for="total">Total harga</label>
                <input class="input" type="text" id="total" value="<?= rupiah($order['total']) ?>" readonly>
            </div>

            <div class="field">
                <span class="field-label">Bukti bayar <span class="hint">jpg, png, atau pdf</span></span>
                <label class="dropzone">
                    <span class="dropzone-ikon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                    <span class="dropzone-teks">
                        <strong data-nama-berkas>Pilih atau seret file ke sini</strong>
                        <small>Maksimal 5 MB</small>
                    </span>
                    <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" required>
                </label>
            </div>

            <div class="aksi-form">
                <a class="tombol tombol-bahaya" href="<?= url('/pesanan') ?>">Batalkan</a>
                <button type="submit" class="tombol tombol-utama">Kirim bukti</button>
            </div>
        </form>
    </div>
<?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>