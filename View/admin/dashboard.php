<?php
/**
 * View/admin/dashboard.php
 * Ringkasan produk, pesanan, dan admin.
 */
$title      = 'Dashboard';
$activePage = 'dashboard';

require __DIR__ . '/layout/header.php';

$produkTermahal = $dashboard['produk_termahal'];
$produkTerbaru  = $dashboard['produk_terbaru'];
$hargaTertinggi = max(1, (int) $dashboard['harga_tertinggi']);
$statusPesanan = $dashboard['pesanan_status'];
$totalRevisi = (int) ($statusPesanan['revisi'] ?? 0);
$maxPenjualan = max(1, (int) $omzetTertinggiHarian);
?>

<div class="page-head dashboard-page-head">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-sub">Pantau penjualan, pesanan, produk, dan akun admin dalam satu tempat.</p>
    </div>
    <div class="dashboard-head-actions">
        <a class="btn btn-ghost" href="<?= url('/admin/pesanan') ?>">
            <i class="fa-solid fa-receipt" aria-hidden="true"></i>
            Kelola Pesanan
        </a>
        <a class="btn btn-primary" href="<?= url('/admin/produk') ?>">
            <i class="fa-solid fa-box-open" aria-hidden="true"></i>
            Kelola Produk
        </a>
    </div>
</div>

<section class="dashboard-stats" aria-label="Ringkasan toko">
    <article class="dashboard-stat">
        <span class="dashboard-stat-icon dashboard-stat-icon-teal">
            <i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i>
        </span>
        <div>
            <p class="dashboard-stat-label">Total Produk</p>
            <p class="dashboard-stat-value"><?= number_format((int) $dashboard['total'], 0, ',', '.') ?></p>
            <a class="dashboard-stat-note dashboard-stat-link" href="<?= url('/admin/produk') ?>">Lihat katalog <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </article>

    <article class="dashboard-stat">
        <span class="dashboard-stat-icon dashboard-stat-icon-green">
            <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i>
        </span>
        <div>
            <p class="dashboard-stat-label">Rata-rata Harga</p>
            <p class="dashboard-stat-value dashboard-stat-value-price"><?= rupiah($dashboard['harga_rata_rata']) ?></p>
            <p class="dashboard-stat-note">Dihitung dari seluruh produk</p>
        </div>
    </article>

    <article class="dashboard-stat">
        <span class="dashboard-stat-icon dashboard-stat-icon-blue">
            <i class="fa-solid fa-arrow-trend-up" aria-hidden="true"></i>
        </span>
        <div>
            <p class="dashboard-stat-label">Harga Tertinggi</p>
            <p class="dashboard-stat-value dashboard-stat-value-price"><?= rupiah($dashboard['harga_tertinggi']) ?></p>
            <p class="dashboard-stat-note">Harga produk paling tinggi</p>
        </div>
    </article>

    <article class="dashboard-stat">
        <span class="dashboard-stat-icon dashboard-stat-icon-blue">
            <i class="fa-solid fa-receipt" aria-hidden="true"></i>
        </span>
        <div>
            <p class="dashboard-stat-label">Total Pesanan</p>
            <p class="dashboard-stat-value"><?= number_format((int) $dashboard['total_pesanan'], 0, ',', '.') ?></p>
            <a class="dashboard-stat-note dashboard-stat-link" href="<?= url('/admin/pesanan') ?>"><?= $totalRevisi ?> perlu revisi <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </article>

    <article class="dashboard-stat">
        <span class="dashboard-stat-icon dashboard-stat-icon-purple">
            <i class="fa-solid fa-user-shield" aria-hidden="true"></i>
        </span>
        <div>
            <p class="dashboard-stat-label">Admin</p>
            <p class="dashboard-stat-value"><?= number_format((int) $dashboard['total_admin'], 0, ',', '.') ?></p>
            <a class="dashboard-stat-note dashboard-stat-link" href="<?= url('/admin/admin') ?>">Kelola akun <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </article>

    <article class="dashboard-stat">
        <span class="dashboard-stat-icon dashboard-stat-icon-green">
            <i class="fa-solid fa-wallet" aria-hidden="true"></i>
        </span>
        <div>
            <p class="dashboard-stat-label">Omzet Terverifikasi</p>
            <p class="dashboard-stat-value dashboard-stat-value-price"><?= rupiah($rekapPesanan['omzet_terverifikasi']) ?></p>
            <p class="dashboard-stat-note">Dari pembayaran yang sudah diverifikasi</p>
        </div>
    </article>
</section>

<section class="dashboard-panels dashboard-sales-panels">
    <article class="admin-card dashboard-panel dashboard-sales-panel">
        <div class="card-head">
            <div>
                <h2 class="card-title">Rekap Penjualan</h2>
                <p class="card-sub">Pembayaran terverifikasi selama 7 hari terakhir.</p>
            </div>
            <span class="dashboard-panel-icon dashboard-sales-icon" aria-hidden="true">
                <i class="fa-solid fa-chart-line"></i>
            </span>
        </div>

        <?php if ((int) $rekapPesanan['omzet_terverifikasi'] === 0 && array_sum(array_column($penjualanHarian, 'transaksi')) === 0): ?>
            <div class="empty-state dashboard-empty-state">
                <i class="fa-solid fa-chart-column" aria-hidden="true"></i>
                <h3>Belum ada penjualan terverifikasi</h3>
                <p>Grafik akan terisi setelah pembayaran customer diverifikasi.</p>
            </div>
        <?php else: ?>
            <div class="dashboard-sales-summary">
                <div>
                    <span>Omzet 7 hari</span>
                    <strong><?= rupiah(array_sum(array_column($penjualanHarian, 'omzet'))) ?></strong>
                </div>
                <div class="dashboard-sales-summary-count">
                    <span>Transaksi</span>
                    <strong><?= number_format(array_sum(array_column($penjualanHarian, 'transaksi')), 0, ',', '.') ?></strong>
                </div>
            </div>
            <ol class="dashboard-sales-chart" aria-label="Grafik omzet harian 7 hari terakhir">
                <?php foreach ($penjualanHarian as $hari): ?>
                    <?php $tinggi = $hari['omzet'] > 0 ? max(5, (int) round(($hari['omzet'] / $maxPenjualan) * 100)) : 0; ?>
                    <li class="dashboard-sales-day">
                        <span class="dashboard-sales-value"><?= $hari['omzet'] > 0 ? rupiah($hari['omzet']) : '—' ?></span>
                        <div class="dashboard-sales-track"
                             role="img"
                             aria-label="<?= e($hari['label']) ?>: <?= rupiah($hari['omzet']) ?>, <?= (int) $hari['transaksi'] ?> transaksi">
                            <span class="dashboard-sales-fill" style="height: <?= $tinggi ?>%"></span>
                        </div>
                        <span class="dashboard-sales-label"><?= e($hari['label']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
        <div class="dashboard-sales-footer">
            <span><i class="fa-solid fa-circle" aria-hidden="true"></i> Pembayaran diverifikasi</span>
            <a href="<?= url('/admin/pembayaran') ?>">Buka pembayaran <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </article>

    <article class="admin-card dashboard-panel dashboard-orders-panel">
        <div class="card-head">
            <div>
                <h2 class="card-title">Pesanan Terbaru</h2>
                <p class="card-sub">Lima pesanan terakhir yang masuk.</p>
            </div>
            <a class="dashboard-view-all" href="<?= url('/admin/pesanan') ?>" aria-label="Lihat semua pesanan" title="Lihat semua pesanan">
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
        <?php if (empty($pesananTerbaru)): ?>
            <div class="empty-state dashboard-empty-state">
                <i class="fa-regular fa-rectangle-list" aria-hidden="true"></i>
                <h3>Belum ada pesanan</h3>
                <p>Pesanan terbaru akan tampil di sini.</p>
            </div>
        <?php else: ?>
            <ul class="dashboard-order-list">
                <?php foreach ($pesananTerbaru as $pesanan): ?>
                    <?php
                    $status = (string) $pesanan['status'];
                    $labelStatus = [
                        'revisi' => 'Revisi',
                        'diproses' => 'Diproses',
                        'dicetak' => 'Dicetak',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ][$status] ?? $status;
                    ?>
                    <li class="dashboard-order-item">
                        <span class="dashboard-order-icon" aria-hidden="true"><i class="fa-solid fa-receipt"></i></span>
                        <span class="dashboard-order-meta">
                            <strong>#<?= (int) $pesanan['id_pesanan'] ?> &middot; <?= e($pesanan['nama_pembeli']) ?></strong>
                            <small><?= e($pesanan['nama_produk']) ?> &middot; <?= (int) $pesanan['jumlah'] ?> pcs</small>
                        </span>
                        <span class="dashboard-order-end">
                            <strong><?= rupiah($pesanan['total_penjualan']) ?></strong>
                            <span class="order-badge is-<?= e($status) ?>"><?= e($labelStatus) ?></span>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
</section>

<section class="dashboard-panels">
    <article class="admin-card dashboard-panel">
        <div class="card-head">
            <div>
                <h2 class="card-title">Perbandingan Harga Produk</h2>
                <p class="card-sub">Maksimal lima produk dengan harga tertinggi.</p>
            </div>
            <span class="dashboard-panel-icon" aria-hidden="true">
                <i class="fa-solid fa-chart-column"></i>
            </span>
        </div>

        <?php if (empty($produkTermahal)): ?>
            <div class="empty-state dashboard-empty-state">
                <i class="fa-solid fa-chart-column" aria-hidden="true"></i>
                <h3>Belum ada data produk</h3>
                <p>Grafik akan tampil setelah produk ditambahkan.</p>
            </div>
        <?php else: ?>
            <ol class="dashboard-chart">
                <?php foreach ($produkTermahal as $product): ?>
                    <?php $persentase = min(100, (int) round(((int) $product['harga'] / $hargaTertinggi) * 100)); ?>
                    <li class="dashboard-chart-item">
                        <div class="dashboard-chart-meta">
                            <span class="dashboard-chart-name"><?= e($product['nama_produk']) ?></span>
                            <strong><?= rupiah($product['harga']) ?></strong>
                        </div>
                        <div class="dashboard-bar-track"
                             role="meter"
                             aria-label="Harga <?= e($product['nama_produk']) ?>"
                             aria-valuemin="0"
                             aria-valuemax="100"
                             aria-valuenow="<?= $persentase ?>">
                            <span class="dashboard-bar-fill" style="width: <?= $persentase ?>%"></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </article>

    <article class="admin-card dashboard-panel">
        <div class="card-head">
            <div>
                <h2 class="card-title">Produk Terbaru</h2>
                <p class="card-sub">Lima produk terakhir yang ditambahkan.</p>
            </div>
            <a class="dashboard-view-all"
               href="<?= url('/admin/produk') ?>"
               aria-label="Lihat semua produk"
               title="Lihat semua produk">
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <?php if (empty($produkTerbaru)): ?>
            <div class="empty-state dashboard-empty-state">
                <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
                <h3>Belum ada produk</h3>
                <p>Produk yang ditambahkan akan tampil di sini.</p>
            </div>
        <?php else: ?>
            <ul class="dashboard-recent-list">
                <?php foreach ($produkTerbaru as $index => $product): ?>
                    <li class="dashboard-recent-item">
                        <span class="dashboard-recent-number" aria-hidden="true">
                            <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?>
                        </span>
                        <span class="dashboard-recent-meta">
                            <strong><?= e($product['nama_produk']) ?></strong>
                            <small>ID #<?= (int) $product['id_produk'] ?></small>
                        </span>
                        <span class="dashboard-recent-price"><?= rupiah($product['harga']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
</section>

<?php require __DIR__ . '/layout/footer.php'; ?>
