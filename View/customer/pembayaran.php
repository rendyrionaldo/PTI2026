<?php
/**
 * View/customer/pembayaran.php
 * Data dari PaymentController:
 *   $order    => data pesanan customer, termasuk status pembayaran terakhir
 *   $rekening => ['bank', 'nomor', 'atas_nama']
 */
$title      = 'Pembayaran';
$activePage = 'pesanan';
$error      = $error ?? null;
$statusPembayaran = match ($order['status_bayar']) {
    'menunggu verifikasi' => 'Menunggu verifikasi',
    'diverifikasi' => 'Diverifikasi',
    'ditolak' => 'Ditolak',
    default => $order['status'] === 'dibatalkan' ? 'Pesanan dibatalkan' : 'Belum dibayar',
};

require __DIR__ . '/../layout/header.php';
?>

<div class="halaman">
<?php if (!$order['bisa_bayar']): ?>
    <div class="panel kosong-besar" style="max-width:560px;margin-inline:auto">
        <h1 class="judul-halaman">Pesanan ini belum dapat dibayar</h1>
        <p class="sub">
            Status pembayaran:
            <strong><?= e($statusPembayaran) ?></strong>.
            Silakan lihat pembaruan status di riwayat pesanan.
        </p>
        <?php if ($error): ?>
            <p class="pesan pesan-error" role="alert"><?= e($error) ?></p>
        <?php endif; ?>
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

            <?php if (!empty($order['status_bayar']) && $order['status_bayar'] === 'ditolak'): ?>
                <p class="pesan pesan-error" role="status">
                    Bukti sebelumnya ditolak. Silakan unggah bukti pembayaran yang benar.
                </p>
            <?php endif; ?>

            <div class="aksi-form">
                <a class="tombol tombol-garis" href="<?= url('/pesanan') ?>">Kembali</a>
                <button type="submit" class="tombol tombol-utama">Kirim bukti</button>
            </div>
        </form>
    </div>
<?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>