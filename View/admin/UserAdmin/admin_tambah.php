<?php
/**
 * View/admin/UserAdmin/admin_tambah.php
 * Form tambah akun admin.
 *
 * Data dari AdminController@create / @store:
 *   $error => pesan validasi
 *   $old   => nilai form yang sudah dikirim
 */
$title      = 'Tambah Admin';
$activePage = 'admin';

$error = $error ?? null;
$old   = $old ?? ['username' => '', 'email' => ''];

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Tambah Admin</h1>
        <p class="page-sub">Buat akun baru dengan akses ke halaman backend.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/admin') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card form-card">
    <form method="post" action="<?= url('/admin/admin/simpan') ?>">
        <input type="hidden" name="role" value="Admin">

        <div class="form-body">
            <?php if ($error): ?>
                <div class="admin-alert admin-alert-error" role="alert">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-field">
                    <label class="form-label" for="username">Username</label>
                    <input class="admin-input" type="text" id="username" name="username"
                           value="<?= e($old['username'] ?? '') ?>"
                           minlength="3" maxlength="100" required autofocus>
                </div>

                <div class="form-field">
                    <label class="form-label" for="email">Email</label>
                    <input class="admin-input" type="email" id="email" name="email"
                           value="<?= e($old['email'] ?? '') ?>"
                           maxlength="100" required>
                </div>

                <div class="form-field full">
                    <label class="form-label" for="password">Password <span>(min. 8 karakter)</span></label>
                    <input class="admin-input" type="password" id="password" name="password"
                           minlength="8" autocomplete="new-password" required>
                    <span class="form-hint">Akun ini otomatis berstatus terverifikasi dan dapat langsung login.</span>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= url('/admin/admin') ?>">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                Simpan Admin
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
