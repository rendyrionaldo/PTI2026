<?php
/**
 * View/admin/Pemesanan/pesanan_ad.php
 * Daftar pesanan untuk admin, termasuk filter status revisi.
 *
 * Data dari OrderController@adminIndex:
 *   $orders       => array baris pesanan
 *   $total        => jumlah baris yang sedang ditampilkan
 *   $filter       => status yang sedang difilter ('' = semua)
 *   $jumlahStatus => array [status => jumlah]
 *   $jumlahSemua  => jumlah seluruh pesanan
 */
$title      = 'Pesanan';
$activePage = 'pesanan';

$orders       = $orders ?? [];
$total        = $total ?? count($orders);
$filter       = $filter ?? '';
$jumlahStatus = $jumlahStatus ?? [];
$jumlahSemua  = $jumlahSemua ?? array_sum($jumlahStatus);

$tabs = [
    ''               => ['Semua',          $jumlahSemua, 'fa-layer-group'],
    'revisi'         => ['Revisi',         (int) ($jumlahStatus['revisi'] ?? 0), 'fa-rotate-left'],
    'diproses'       => ['Diproses',       (int) ($jumlahStatus['diproses'] ?? 0), 'fa-hourglass-half'],
    'desain selesai' => ['Desain selesai', (int) ($jumlahStatus['desain selesai'] ?? 0), 'fa-palette'],
    'dicetak'        => ['Dicetak',        (int) ($jumlahStatus['dicetak'] ?? 0), 'fa-print'],
    'selesai'        => ['Selesai',        (int) ($jumlahStatus['selesai'] ?? 0), 'fa-circle-check'],
    'dibatalkan'     => ['Dibatalkan',     (int) ($jumlahStatus['dibatalkan'] ?? 0), 'fa-ban'],
];

$labelStatus = [
    'revisi'         => 'Revisi',
    'diproses'       => 'Diproses',
    'desain selesai' => 'Desain selesai',
    'dicetak'        => 'Dicetak',
    'selesai'        => 'Selesai',
    'dibatalkan'     => 'Dibatalkan',
];

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Pesanan</h1>
        <p class="page-sub">Pantau pesanan customer dan tangani permintaan revisi.</p>
    </div>
</div>

<?php if (!empty($jumlahStatus['revisi'])): ?>
    <div class="admin-alert admin-alert-revisi" role="status">
        <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
        <span>
            Ada <strong><?= (int) $jumlahStatus['revisi'] ?></strong> pesanan yang meminta revisi.
            <a href="<?= url('/admin/pesanan?status=revisi') ?>">Lihat sekarang</a>.
        </span>
    </div>
<?php endif; ?>

<div class="admin-card orders-card">
    <div class="card-head orders-card-head">
        <div>
            <h2 class="card-title">Daftar Pesanan</h2>
            <p class="card-sub">
                Menampilkan <?= (int) $total ?> pesanan
                <?= $filter !== '' ? 'dengan status "' . e($labelStatus[$filter] ?? $filter) . '"' : 'dari semua status' ?>.
            </p>
        </div>
        <span class="orders-total-chip"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i> <?= (int) $jumlahSemua ?> pesanan</span>
    </div>

    <nav class="filter-tabs order-filter-tabs" aria-label="Filter status pesanan">
        <?php foreach ($tabs as $kunci => [$label, $jumlah, $ikon]): ?>
            <?php
            $tautan = $kunci === ''
                ? url('/admin/pesanan')
                : url('/admin/pesanan?status=' . rawurlencode($kunci));
            ?>
            <a class="filter-tab order-filter-tab <?= $filter === $kunci ? 'is-active' : '' ?>"
               href="<?= $tautan ?>"
               <?= $filter === $kunci ? 'aria-current="page"' : '' ?>>
                <i class="fa-solid <?= e($ikon) ?>" aria-hidden="true"></i>
                <span><?= e($label) ?></span>
                <span class="filter-count"><?= (int) $jumlah ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <i class="fa-regular fa-rectangle-list" aria-hidden="true"></i>
            <h3>
                <?= $filter === 'revisi' ? 'Tidak ada permintaan revisi' : 'Belum ada pesanan' ?>
            </h3>
            <p>
                <?= $filter === 'revisi'
                    ? 'Semua permintaan revisi sudah ditangani.'
                    : 'Pesanan customer akan tampil di sini.' ?>
            </p>
            <?php if ($filter !== ''): ?>
                <a class="btn btn-ghost" href="<?= url('/admin/pesanan') ?>">Lihat semua pesanan</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap orders-table-wrap">
            <table class="admin-table orders-table">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th>Pesanan</th>
                        <th>Produk</th>
                        <th>Jumlah / Ukuran</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $i => $o): ?>
                        <?php
                        $status   = (string) $o['status'];
                        $kelas    = 'order-badge is-' . str_replace(' ', '-', $status);
                        $waktu    = !empty($o['waktu'])
                            ? date('d-m-Y', strtotime((string) $o['waktu']))
                            : '-';
                        ?>
                        <tr>
                            <td class="col-no"><?= $i + 1 ?></td>
                            <td>
                                <div class="product-name">
                                    #<?= (int) $o['id_pesanan'] ?>
                                    <small><?= e($o['nama_pembeli']) ?> &middot; <?= e($o['no_hp'] ?: '-') ?></small>
                                </div>
                            </td>
                            <td>
                                <div class="desc-cell"><?= e($o['nama_produk']) ?></div>
                            </td>
                            <td>
                                <div class="product-name">
                                    <?= (int) $o['jumlah'] ?> pcs
                                    <small><?= $o['ukuran'] !== '' ? e($o['ukuran']) : 'Tanpa ukuran' ?></small>
                                </div>
                            </td>
                            <td><span class="price-tag"><?= rupiah($o['total_penjualan']) ?></span></td>
                            <td>
                                <span class="<?= e($kelas) ?>">
                                    <?= e($labelStatus[$status] ?? $status) ?>
                                </span>
                            </td>
                            <td><?= e($waktu) ?></td>
                            <td>
                                <div class="order-actions">
                                    <?php if (!empty($o['catatan'])): ?>
                                        <details class="order-note">
                                            <summary class="icon-btn icon-btn-note" title="Lihat catatan">
                                                <i class="fa-regular fa-message" aria-hidden="true"></i>
                                                Catatan
                                            </summary>
                                            <p><?= nl2br(e($o['catatan'])) ?></p>
                                        </details>
                                    <?php endif; ?>

                                    <details class="order-note order-design">
                                        <summary class="icon-btn icon-btn-design" title="Kelola file desain">
                                            <i class="fa-solid fa-palette" aria-hidden="true"></i>
                                            Desain
                                            <?php if (!empty($o['file_desain'])): ?>
                                                <span class="design-dot" aria-label="Sudah ada file desain"></span>
                                            <?php endif; ?>
                                        </summary>

                                        <?php if (!empty($o['file_desain'])): ?>
                                            <div class="design-current">
                                                <a href="<?= upload_url($o['file_desain']) ?>" target="_blank" rel="noopener">
                                                    <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>
                                                    <?= e($o['file_desain']) ?>
                                                </a>
                                                <form method="post" action="<?= url('/admin/pesanan/desain/hapus') ?>"
                                                      onsubmit="return confirm('Hapus file desain pesanan ini?');">
                                                    <input type="hidden" name="id_pesanan" value="<?= (int) $o['id_pesanan'] ?>">
                                                    <input type="hidden" name="filter" value="<?= e($filter) ?>">
                                                    <button type="submit" class="design-remove" title="Hapus file desain">
                                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <p class="design-empty">Belum ada file desain.</p>
                                        <?php endif; ?>

                                        <?php if ($status !== 'dibatalkan'): ?>
                                            <form class="design-form" method="post"
                                                  action="<?= url('/admin/pesanan/desain') ?>"
                                                  enctype="multipart/form-data">
                                                <input type="hidden" name="id_pesanan" value="<?= (int) $o['id_pesanan'] ?>">
                                                <input type="hidden" name="filter" value="<?= e($filter) ?>">
                                                <label class="design-file">
                                                    <input type="file" name="file_desain"
                                                           accept=".jpg,.jpeg,.png,.pdf" required
                                                           data-design-input>
                                                    <span class="design-file-txt" data-design-label>Pilih file desain</span>
                                                </label>
                                                <button type="submit" class="icon-btn icon-btn-edit">
                                                    <i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
                                                    Unggah
                                                </button>
                                                <small class="design-hint">JPG, PNG, atau PDF. Maks. 5 MB.</small>
                                            </form>
                                        <?php endif; ?>
                                    </details>

                                    <form method="post" action="<?= url('/admin/pesanan/status') ?>" class="order-status-form">
                                        <input type="hidden" name="id_pesanan" value="<?= (int) $o['id_pesanan'] ?>">
                                        <input type="hidden" name="filter" value="<?= e($filter) ?>">
                                        <select class="admin-input admin-select-sm" name="status" aria-label="Ubah status pesanan">
                                            <?php foreach ($labelStatus as $nilai => $teks): ?>
                                                <option value="<?= e($nilai) ?>" <?= $status === $nilai ? 'selected' : '' ?>>
                                                    <?= e($teks) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="icon-btn icon-btn-edit">
                                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                                            Simpan
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>

<script>
document.querySelectorAll('[data-design-input]').forEach(function (input) {
    input.addEventListener('change', function () {
        const label = input.closest('.design-file')?.querySelector('[data-design-label]');
        if (!label) return;
        label.textContent = input.files.length ? input.files[0].name : 'Pilih file desain';
    });
});
</script>

