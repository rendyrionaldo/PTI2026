<?php
$title      = 'Banner';
$activePage = 'banner';

require __DIR__ . '/../layout/header.php';
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Banner</h1>
        <p class="page-sub">Kelola daftar banner yang tampil di halaman customer.</p>
    </div>
    <a class="btn btn-primary" href="<?= url('/admin/banner/tambah') ?>">
        <i class="fa-solid fa-plus" aria-hidden="true"></i>
        Tambah Banner
    </a>
</div>

<div class="admin-card">
    <div class="card-head">
        <div>
            <h2 class="card-title">Daftar Banner</h2>
            <p class="card-sub"><?= (int) $total ?> banner terdaftar</p>
        </div>
        <span class="price-tag">Total <?= (int) $total ?> item</span>
    </div>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
            <h3>Belum ada banner</h3>
            <p>Tambahkan banner pertama agar bisa ditampilkan di halaman customer.</p>
            <a class="btn btn-primary" href="<?= url('/admin/banner/tambah') ?>">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Tambah Banner
            </a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th>Tema</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $i => $p): ?>
                        <tr>
                            <td class="col-no"><?= $i + 1 ?></td>
                            <td>
                                <div class="desc-cell">
                                    <?= $p['judul_banner'] !== null && $p['judul_banner'] !== ''
                                        ? e($p['judul_banner'])
                                        : 'Belum ada tema' ?>
                                </div>
                            </td>
                            <td>
                                <div class="product-thumb">
                                    <?php if (!empty($p['file_banner'])): ?>
                                        <img src="<?= BASE_URL ?>/Asset/Gambar/<?= rawurlencode(basename($p['file_banner'])) ?>"
                                             alt="<?= e($p['judul_banner']) ?>"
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
                                       href="<?= url('/admin/banner/edit?id=' . (int) $p['id_banner']) ?>">
                                        <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                        Edit
                                    </a>
                                    <a class="icon-btn icon-btn-delete"
                                       href="<?= url('/admin/banner/hapus?id=' . (int) $p['id_banner']) ?>">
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