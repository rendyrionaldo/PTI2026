<?php
/**
 * View/admin/UserAdmin/admin_tambah.php
 * Form tambah akun.
 *
 * Data dari AdminController@create / @store:
 *   $error => pesan validasi
 *   $old   => nilai form yang sudah dikirim
 */
$title      = 'Tambah Akun';
$activePage = 'admin';

$error = $error ?? null;
$old   = $old ?? ['username' => '', 'email' => '', 'role' => 'Admin'];

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Tambah Akun</h1>
        <p class="page-sub">Buat akun baru untuk admin atau customer.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/admin') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card form-card">
    <form method="post" action="<?= url('/admin/admin/simpan') ?>">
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

                <div class="form-field">
                    <label class="form-label" for="password">Password <span>(min. 8 karakter)</span></label>
                    <input class="admin-input" type="password" id="password" name="password"
                           minlength="8" autocomplete="new-password" required>
                </div>

                <div class="form-field">
                    <label class="form-label" for="role">Role</label>
                    <select class="admin-input" id="role" name="role" required>
                        <option value="Admin" <?= ($old['role'] ?? '') === 'Admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="Customer" <?= ($old['role'] ?? '') === 'Customer' ? 'selected' : '' ?>>Customer</option>
                    </select>
                    <span class="form-hint">Admin dapat membuka halaman backend.</span>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= url('/admin/admin') ?>">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                Simpan Akun
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
