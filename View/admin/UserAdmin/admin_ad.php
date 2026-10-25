<?php
/**
 * View/admin/UserAdmin/admin_ad.php
 * Daftar akun (admin & customer).
 *
 * Data dari AdminController@adminIndex:
 *   $admin => array baris tabel user
 *   $total => jumlah akun
 */
$title      = 'Admin';
$activePage = 'admin';

$admin = $admin ?? [];
$total = $total ?? count($admin);

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Admin</h1>
        <p class="page-sub">Kelola akun admin dan customer yang dapat mengakses website.</p>
    </div>
    <a class="btn btn-primary" href="<?= url('/admin/admin/tambah') ?>">
        <i class="fa-solid fa-plus" aria-hidden="true"></i>
        Tambah Akun
    </a>
</div>

<div class="admin-card">
    <div class="card-head">
        <div>
            <h2 class="card-title">Daftar Akun</h2>
            <p class="card-sub"><?= (int) $total ?> akun terdaftar</p>
        </div>
        <span class="price-tag">Total <?= (int) $total ?> akun</span>
    </div>

    <?php if (empty($admin)): ?>
        <div class="empty-state">
            <i class="fa-regular fa-user" aria-hidden="true"></i>
            <h3>Belum ada akun</h3>
            <p>Tambahkan akun admin atau customer untuk mulai mengelola akses website.</p>
            <a class="btn btn-primary" href="<?= url('/admin/admin/tambah') ?>">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Tambah Akun
            </a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admin as $i => $a): ?>
                        <?php
                        $role      = (string) ($a['role'] ?? 'Customer');
                        $terverif  = (int) ($a['is_verified'] ?? 0) === 1;
                        $inisial   = mb_strtoupper(mb_substr((string) $a['username'], 0, 1));
                        $tanggal   = !empty($a['timestamp'])
                            ? date('d-m-Y', strtotime((string) $a['timestamp']))
                            : '-';
                        ?>
                        <tr>
                            <td class="col-no"><?= $i + 1 ?></td>
                            <td>
                                <div class="user-cell">
                                    <span class="user-thumb"><?= e($inisial) ?></span>
                                    <div class="product-name">
                                        <?= e($a['username']) ?>
                                        <small>ID #<?= (int) $a['id'] ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><div class="desc-cell"><?= e($a['email']) ?></div></td>
                            <td>
                                <span class="price-tag"><?= e($role) ?></span>
                            </td>
                            <td>
                                <?php if ($terverif): ?>
                                    <span class="status-pill is-ok">
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        Terverifikasi
                                    </span>
                                <?php else: ?>
                                    <span class="status-pill is-warn">
                                        <i class="fa-solid fa-clock" aria-hidden="true"></i>
                                        Belum verifikasi
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($tanggal) ?></td>
                            <td>
                                <div class="action-group">
                                    <a class="icon-btn icon-btn-edit"
                                       href="<?= url('/admin/admin/edit?id=' . (int) $a['id']) ?>">
                                        <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                        Edit
                                    </a>
                                    <?php if ((int) $a['id'] === (int) ($_SESSION['user_id'] ?? 0)): ?>
                                        <span class="status-pill is-self" title="Akun yang sedang dipakai">
                                            <i class="fa-solid fa-lock" aria-hidden="true"></i>
                                            Akun Anda
                                        </span>
                                    <?php else: ?>
                                        <a class="icon-btn icon-btn-delete"
                                           href="<?= url('/admin/admin/hapus?id=' . (int) $a['id']) ?>">
                                            <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                            Hapus
                                        </a>
                                    <?php endif; ?>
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
