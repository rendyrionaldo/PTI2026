<?php
/**
 * View/admin/Produk/produk_ad.php
 * Daftar produk untuk admin.
 *
 * Data dari ProductController@adminIndex:
 *   $products => array baris tabel produk
 *   $total    => jumlah produk
 */
$title      = 'Produk';
$activePage = 'produk';

$products = $products ?? [];
$total    = $total ?? count($products);

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Produk</h1>
        <p class="page-sub">Kelola daftar produk percetakan yang tampil di halaman customer.</p>
    </div>
    <a class="btn btn-primary" href="<?= url('/admin/produk/tambah') ?>">
        <i class="fa-solid fa-plus" aria-hidden="true"></i>
        Tambah Produk
    </a>
</div>

<div class="admin-card">
    <div class="card-head">
        <div>
            <h2 class="card-title">Daftar Produk</h2>
            <p class="card-sub"><?= (int) $total ?> produk terdaftar</p>
        </div>
        <span class="price-tag">Total <?= (int) $total ?> item</span>
    </div>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
            <h3>Belum ada produk</h3>
            <p>Tambahkan produk pertama agar bisa dipesan oleh customer.</p>
            <a class="btn btn-primary" href="<?= url('/admin/produk/tambah') ?>">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Tambah Produk
            </a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $i => $p): ?>
                        <tr>
                            <td class="col-no"><?= $i + 1 ?></td>
                            <td>
                                <div class="product-name">
                                    <?= e($p['nama_produk']) ?>
                                    <small>ID #<?= (int) $p['id_produk'] ?></small>
                                </div>
                            </td>
                            <td>
                                <div class="desc-cell">
                                    <?= $p['deskripsi'] !== null && $p['deskripsi'] !== ''
                                        ? e($p['deskripsi'])
                                        : 'Belum ada deskripsi' ?>
                                </div>
                            </td>
                            <td><span class="price-tag"><?= rupiah($p['harga']) ?></span></td>
                            <td>
                                <div class="product-thumb">
                                    <?php if (!empty($p['gambar'])): ?>
                                        <img src="<?= BASE_URL ?>/Asset/Gambar/<?= rawurlencode(basename($p['gambar'])) ?>"
                                             alt="<?= e($p['nama_produk']) ?>"
                                             onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
                                        <span class="thumb-empty" style="display:none">
                                            <i class="fa-regular fa-image" aria-hidden="true"></i>
                                        </span>
                                    <?php else: ?>
                                        <span class="thumb-empty">
                                            <i class="fa-regular fa-image" aria-hidden="true"></i>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a class="icon-btn icon-btn-edit"
                                       href="<?= url('/admin/produk/edit?id=' . (int) $p['id_produk']) ?>">
                                        <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                        Edit
                                    </a>
                                    <a class="icon-btn icon-btn-delete"
                                       href="<?= url('/admin/produk/hapus?id=' . (int) $p['id_produk']) ?>">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                        Hapus
                                    </a>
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
