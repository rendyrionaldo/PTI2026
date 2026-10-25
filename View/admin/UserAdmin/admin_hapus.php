<?php
/**
 * View/admin/UserAdmin/admin_hapus.php
 * Konfirmasi hapus akun admin.
 *
 * Data dari AdminController@hapus:
 *   $admin => baris akun admin yang akan dihapus
 */
$title      = 'Hapus Admin';
$activePage = 'admin';

$error    = $error ?? null;
$admin    = $admin ?? ['id' => 0, 'username' => '', 'email' => '', 'role' => ''];
$inisial  = mb_strtoupper(mb_substr((string) ($admin['username'] ?? '?'), 0, 1));

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Hapus Admin</h1>
        <p class="page-sub">Akun admin yang dihapus tidak dapat mengakses backend lagi.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/admin') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card confirm-card">
    <div class="confirm-visual">
        <div class="user-thumb user-thumb-lg"><?= e($inisial) ?></div>
        <div>
            <h3><?= e($admin['username']) ?></h3>
            <p>ID #<?= (int) $admin['id'] ?> &middot; <?= e($admin['email']) ?> &middot; <?= e($admin['role']) ?></p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="admin-alert admin-alert-error" style="margin:0 22px 18px" role="alert">
            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
            <span><?= e($error) ?></span>
        </div>
    <?php endif; ?>

    <div class="confirm-note">
        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
        <span>Semua akses akun ini akan dicabut. Pastikan akun ini memang sudah tidak diperlukan.</span>
    </div>

    <form method="post" action="<?= url('/admin/admin/destroy') ?>"
          onsubmit="return confirm('Hapus akun ini secara permanen?');">
        <input type="hidden" name="id" value="<?= (int) $admin['id'] ?>">

        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= url('/admin/admin') ?>">Batal</a>
            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-trash" aria-hidden="true"></i>
                Ya, Hapus Admin
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
