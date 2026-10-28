<?php
/**
 * View/customer/pesanan.php
 * Data dari PaymentController:
 *   $orders => array of [
 *       data pesanan, termasuk status pembayaran terakhir
 *   ]
 */
$title      = 'Pesanan Saya';
$activePage = 'pesanan';
$orders     = $orders ?? [];

require __DIR__ . '/../layout/header.php';
?>

<div class="halaman">
    <div class="kepala-halaman">
        <h1 class="judul-halaman">Pesanan saya</h1>
        <p class="sub">Pantau tahap pesanan dan status pembayaran.</p>
    </div>

    <?php if (empty($orders)): ?>
        <div class="panel kosong-besar">
            <h2 class="judul-halaman">Belum ada pesanan</h2>
            <p class="sub">Pilih produk untuk membuat pesanan pertamamu.</p>
            <a class="tombol tombol-utama" href="<?= url('/produk') ?>">Lihat produk</a>
        </div>
    <?php else: ?>
    <div class="daftar-pesanan">
        <?php foreach ($orders as $o):
            [$labelStatus] = lencana_status($o['status']);
            $statusBayar = $o['status_bayar'];
            $labelPembayaran = match ($statusBayar) {
                'menunggu verifikasi' => 'Menunggu verifikasi',
                'diverifikasi' => 'Diverifikasi',
                'ditolak' => 'Ditolak',
                default => $o['status'] === 'dibatalkan' ? 'Pesanan dibatalkan' : 'Belum dibayar',
            };
            $kelasPembayaran = match ($statusBayar) {
                'diverifikasi' => 'status-lunas',
                'ditolak' => 'status-batal',
                default => $o['status'] === 'dibatalkan' ? 'status-batal' : 'status-belum',
            };
            $ikonPembayaran = match ($statusBayar) {
                'diverifikasi' => 'fa-circle-check',
                'ditolak' => 'fa-circle-xmark',
                default => $o['status'] === 'dibatalkan' ? 'fa-ban' : 'fa-clock',
            };
            $bisaBayar = $o['status'] === 'diproses'
                && (empty($statusBayar) || $statusBayar === 'ditolak'); ?>
            <article class="pesanan-kartu">
                <div class="pesanan-atas">
                    <div class="pesanan-thumb"><?= tampil_gambar($o['gambar'], $o['produk']) ?></div>

                    <div>
                        <h2 class="pesanan-nama"><?= e($o['produk']) ?></h2>
                        <p class="pesanan-nomor">Pesanan #<?= (int) $o['id_pesanan'] ?> &middot; <?= e($o['jumlah']) ?> pcs</p>
                        <p class="pesanan-status">
                            <span class="status-pembayaran <?= $kelasPembayaran ?>" role="status">
                                <i class="fa-solid <?= $ikonPembayaran ?>" aria-hidden="true"></i>
                                <?= e($labelPembayaran) ?>
                            </span>
                            <span class="pesanan-tahap">Status pesanan: <?= e($labelStatus) ?></span>
                        </p>

                        <?php if (!empty($o['catatan'])): ?>
                            <p class="pesanan-catatan"><?= e($o['catatan']) ?></p>
                        <?php endif; ?>

                        <div class="pesanan-berkas">
                            <span>File contoh:
                                <?php if ($o['file_contoh']): ?>
                                    <a href="<?= upload_url($o['file_contoh']) ?>" target="_blank" rel="noopener">Lihat</a>
                                <?php else: ?>tidak ada<?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <div class="pesanan-harga">
                        <small>Total</small>
                        <?= rupiah($o['total']) ?>
                    </div>
                </div>

                <?php if ($bisaBayar): ?>
                    <div class="pesanan-bawah">
                        <a class="tombol tombol-utama tombol-kecil" href="<?= url('/pembayaran?id=' . (int) $o['id_pesanan']) ?>">Bayar</a>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>