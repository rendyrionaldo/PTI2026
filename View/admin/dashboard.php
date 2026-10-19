<?php
/**
 * View/admin/dashboard.php
 * Ringkasan katalog produk untuk admin.
 */
$title      = 'Dashboard';
$activePage = 'dashboard';

require __DIR__ . '/layout/header.php';

$produkTermahal = $dashboard['produk_termahal'];
$produkTerbaru  = $dashboard['produk_terbaru'];
$hargaTertinggi = max(1, (int) $dashboard['harga_tertinggi']);
?>

<div class="page-head dashboard-page-head">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-sub">Ringkasan katalog produk Air_Advinterior.</p>
    </div>
    <a class="btn btn-primary" href="<?= url('/admin/produk') ?>">
        <i class="fa-solid fa-box-open" aria-hidden="true"></i>
        Kelola Produk
    </a>
</div>

<section class="dashboard-stats" aria-label="Statistik produk">
    <article class="dashboard-stat">
        <span class="dashboard-stat-icon dashboard-stat-icon-teal">
            <i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i>
        </span>
        <div>
            <p class="dashboard-stat-label">Total Produk</p>
            <p class="dashboard-stat-value"><?= number_format((int) $dashboard['total'], 0, ',', '.') ?></p>
            <p class="dashboard-stat-note">Produk terdaftar</p>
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
