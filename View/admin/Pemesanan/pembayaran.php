<?php
/**
 * View/admin/Pemesanan/pembayaran.php
 * Daftar bukti pembayaran untuk diperiksa dan diperbarui statusnya oleh admin.
 */
$title      = 'Pembayaran';
$activePage = 'pembayaran';
$payments   = $payments ?? [];
$total      = $total ?? count($payments);
$statusPembayaran = ['diverifikasi', 'ditolak'];

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Pembayaran</h1>
        <p class="page-sub">Periksa bukti transfer customer dan perbarui status verifikasinya.</p>
    </div>
</div>

<div class="admin-card">
    <div class="card-head">
        <div>
            <h2 class="card-title">Daftar Pembayaran</h2>
            <p class="card-sub"><?= (int) $total ?> pembayaran tercatat</p>
        </div>
        <span class="price-tag">Total <?= (int) $total ?> item</span>
    </div>

    <?php if (empty($payments)): ?>
        <div class="empty-state">
            <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
            <h3>Belum ada pembayaran</h3>
            <p>Bukti pembayaran yang dikirim customer akan tampil di sini.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="admin-table payment-table">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th>Pesanan</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Tanggal bayar</th>
                        <th>Bukti bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $i => $payment): ?>
                        <tr>
                            <td class="col-no"><?= $i + 1 ?></td>
                            <td>
                                <div class="product-name">
                                    <?= e($payment['nama_produk']) ?>
                                    <small>
                                        Pesanan #<?= (int) $payment['id_pemesanan'] ?>
                                        &middot; <?= e($payment['jumlah']) ?> pcs
                                        &middot; <?= e($payment['ukuran']) ?>
                                    </small>
                                </div>
                            </td>
                            <td><?= e($payment['username']) ?></td>
                            <td><span class="price-tag"><?= rupiah($payment['total_pembayaran']) ?></span></td>
                            <td><?= e($payment['tanggal_bayar']) ?></td>
                            <td>
                                <a class="icon-btn icon-btn-edit"
                                   href="<?= url('/admin/pembayaran/bukti?id=' . (int) $payment['id_pembayaran']) ?>"
                                   target="_blank" rel="noopener">
                                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    Lihat bukti
                                </a>
                            </td>
                            <td><?= e($payment['status_bayar']) ?></td>
                            <td>
                                <?php if ($payment['status_bayar'] === 'menunggu verifikasi'): ?>
                                    <form class="payment-status-form" method="post"
                                          action="<?= url('/admin/pembayaran/status') ?>">
                                        <input type="hidden" name="id_pembayaran"
                                               value="<?= (int) $payment['id_pembayaran'] ?>">
                                        <label class="sr-only"
                                               for="status-pembayaran-<?= (int) $payment['id_pembayaran'] ?>">
                                            Status pembayaran pesanan #<?= (int) $payment['id_pemesanan'] ?>
                                        </label>
                                        <select class="admin-input"
                                                id="status-pembayaran-<?= (int) $payment['id_pembayaran'] ?>"
                                                name="status_bayar" required>
                                            <option value="" selected disabled>Pilih status</option>
                                            <?php foreach ($statusPembayaran as $status): ?>
                                                <option value="<?= e($status) ?>"><?= e(ucfirst($status)) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </form>
                                <?php else: ?>
                                    <span class="payment-status-locked">Status final</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>