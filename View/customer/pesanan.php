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
            [$labelStatus, $kelasStatus] = lencana_status($o['status']);
            $ikonStatus = match ($o['status']) {
                'revisi' => 'fa-rotate-left',
                'diproses', 'dikerjakan' => 'fa-gear',
                'dicetak' => 'fa-print',
                'menunggu_verifikasi' => 'fa-hourglass-half',
                'selesai' => 'fa-circle-check',
                'dibatalkan' => 'fa-ban',
                default => 'fa-clock',
            };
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
            $bisaBayar = in_array($o['status'], ['diproses', 'desain selesai'], true)
                && (empty($statusBayar) || $statusBayar === 'ditolak');
            $menungguBayarDesain = $o['status'] === 'desain selesai'
                && (empty($statusBayar) || $statusBayar === 'ditolak');
            $bisaEdit  = boleh('edit', $o['status']);
            $bisaRevisi = boleh('revisi', $o['status']);
            $bisaBatal = boleh('batalkan', $o['status']); ?>
            <article class="pesanan-kartu">
                <div class="pesanan-atas">
                    <div class="pesanan-thumb"><?= tampil_gambar($o['gambar'], $o['produk']) ?></div>

                    <div>
                        <h2 class="pesanan-nama"><?= e($o['produk']) ?></h2>
                        <p class="pesanan-nomor">Pesanan #<?= (int) $o['id_pesanan'] ?> &middot; <?= e($o['jumlah']) ?> pcs</p>
                        <p class="pesanan-status">
                            <span class="pesanan-label-status">Status pembayaran:</span>
                            <span class="status-pembayaran <?= $kelasPembayaran ?>" role="status">
                                <i class="fa-solid <?= $ikonPembayaran ?>" aria-hidden="true"></i>
                                <?= e($labelPembayaran) ?>
                            </span>
                            <span class="pesanan-label-status">Status pesanan:</span>
                            <span class="status-pesanan <?= e($kelasStatus) ?>" role="status">
                                <i class="fa-solid <?= $ikonStatus ?>" aria-hidden="true"></i>
                                <?= e($labelStatus) ?>
                            </span>
                        </p>

                        <?php if (!empty($o['catatan'])): ?>
                            <p class="pesanan-catatan"><?= e($o['catatan']) ?></p>
                        <?php endif; ?>

                        <?php if ($menungguBayarDesain): ?>
                            <p class="pesanan-note-desain">
                                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                                Silakan lakukan pembayaran jika desain telah sesuai untuk dicetak.
                            </p>
                        <?php endif; ?>

                        <div class="pesanan-berkas">
                            <span>File contoh:
                                <?php if ($o['file_contoh']): ?>
                                    <a href="<?= upload_url($o['file_contoh']) ?>" target="_blank" rel="noopener">Lihat</a>
                                <?php else: ?>tidak ada<?php endif; ?>
                            </span>
                        </div>

                        <div class="pesanan-berkas">
                            <span>File Desain:
                                <?php if ($o['file_desain']): ?>
                                    <a href="<?= upload_url($o['file_desain']) ?>" target="_blank" rel="noopener">Lihat</a>
                                <?php else: ?>tidak ada<?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <div class="pesanan-harga">
                        <small>Total</small>
                        <?= rupiah($o['total']) ?>
                    </div>
                </div>

                <?php if ($bisaBayar || $bisaEdit || $bisaRevisi || $bisaBatal): ?>
                    <div class="pesanan-bawah">
                        <div class="pesanan-aksi">
                            <?php if ($bisaBatal): ?>
                                <form method="post" action="<?= url('/pesanan/batal') ?>"
                                      data-konfirmasi="Batalkan pesanan #<?= (int) $o['id_pesanan'] ?>? Tindakan ini tidak bisa diurungkan.">
                                    <input type="hidden" name="id" value="<?= (int) $o['id_pesanan'] ?>">
                                    <button type="submit" class="tombol tombol-bahaya tombol-kecil">Batalkan</button>
                                </form>
                            <?php endif; ?>

                            <?php if ($bisaEdit): ?>
                                <a class="tombol tombol-garis tombol-kecil"
                                   href="<?= url('/pesanan/edit?id=' . (int) $o['id_pesanan']) ?>">Edit</a>
                            <?php endif; ?>

                            <?php if ($bisaRevisi): ?>
                                <details class="revisi-box">
                                    <summary class="tombol tombol-garis tombol-kecil">
                                        <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                                        Minta Revisi
                                    </summary>
                                    <form class="revisi-form" method="post" action="<?= url('/pesanan/revisi') ?>">
                                        <input type="hidden" name="id" value="<?= (int) $o['id_pesanan'] ?>">
                                        <label class="revisi-label" for="catatan-revisi-<?= (int) $o['id_pesanan'] ?>">
                                            Catatan revisi <span class="hint">Wajib diisi, maksimal 200 karakter</span>
                                        </label>
                                        <textarea class="textarea" id="catatan-revisi-<?= (int) $o['id_pesanan'] ?>"
                                                  name="catatan_revisi" maxlength="200" rows="3" required
                                                  placeholder="Jelaskan bagian yang ingin direvisi, misalnya warna, teks, atau ukuran."></textarea>
                                        <div class="revisi-aksi">
                                            <button type="submit" class="tombol tombol-utama tombol-kecil">Kirim permintaan revisi</button>
                                        </div>
                                    </form>
                                </details>
                            <?php endif; ?>

                            <?php if ($bisaBayar): ?>
                                <a class="tombol tombol-utama tombol-kecil"
                                   href="<?= url('/pembayaran?id=' . (int) $o['id_pesanan']) ?>">Bayar</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>