<?php
$title      = 'Video';
$activePage = 'vidio';

$products = $products ?? [];
$total    = $total ?? count($products);

require __DIR__ . '/../layout/header.php';
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Video</h1>
        <p class="page-sub">Kelola link video yang ditampilkan di halaman beranda.</p>
    </div>
    <a class="btn btn-primary" href="<?= url('/admin/vidio/tambah') ?>">
        <i class="fa-solid fa-plus" aria-hidden="true"></i>
        Tambah Video
    </a>
</div>

<div class="admin-card">
    <div class="card-head">
        <div>
            <h2 class="card-title">Daftar Video</h2>
            <p class="card-sub"><?= (int) $total ?> video terdaftar</p>
        </div>
        <span class="price-tag">Total <?= (int) $total ?> item</span>
    </div>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
            <h3>Belum ada video</h3>
            <p>Tambahkan link video agar video dapat ditampilkan di halaman beranda.</p>
            <a class="btn btn-primary" href="<?= url('/admin/vidio/tambah') ?>">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Tambah Video
            </a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th>Judul</th>
                        <th>Link Video</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $i => $p): ?>
                        <tr>
                            <td class="col-no"><?= $i + 1 ?></td>
                            <td><div class="desc-cell"><?= e($p['judul']) ?></div></td>
                            <td>
                                <a href="<?= e($p['file_video']) ?>" target="_blank" rel="noopener noreferrer">
                                    <?= e($p['file_video']) ?>
                                </a>
                            </td>
                            <td><?= e(date('d-m-Y', strtotime((string) $p['tanggal']))) ?></td>
                            <td>
                                <div class="action-group">
                                    <a class="icon-btn icon-btn-edit"
                                       href="<?= url('/admin/vidio/edit?id=' . (int) $p['id_video']) ?>">
                                        <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                        Edit
                                    </a>
                                    <a class="icon-btn icon-btn-delete"
                                       href="<?= url('/admin/vidio/hapus?id=' . (int) $p['id_video']) ?>">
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
