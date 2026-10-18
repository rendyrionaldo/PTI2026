<?php
/**
 * View/auth/daftar.php
 * Data dari AuthController (opsional):
 *   $error => pesan kesalahan (string)
 *   $old   => ['username' => '...'] untuk mengisi ulang form
 */
$title      = 'Daftar';
$activePage = '';
$error      = $error ?? null;
$old        = $old ?? [];

require __DIR__ . '/../layout/header.php';
?>

<section class="auth-wrap">
    <div class="panel auth-kartu">
        <h1 class="auth-judul">Daftar</h1>
        <p class="auth-sub">Buat akun, lalu verifikasi kode OTP yang dikirim ke emailmu.</p>

        <?php if ($error): ?>
            <div class="pesan pesan-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('/register') ?>">
            <div class="field">
                <label for="username">Username</label>
                <input class="input" type="text" id="username" name="username"
                       value="<?= e($old['username'] ?? '') ?>"
                       minlength="3" maxlength="100"
                       autocomplete="username" required autofocus>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input class="input" type="email" id="email" name="email"
                       value="<?= e($old['email'] ?? '') ?>"
                       maxlength="100" autocomplete="email" required>
            </div>

            <div class="field">
                <label for="password">Password <span class="hint">Minimal 6 karakter</span></label>
                <div class="input-sandi">
                    <input class="input" type="password" id="password" name="password"
                           minlength="6" autocomplete="new-password" required>
                    <button type="button" data-toggle-sandi aria-label="Tampilkan password">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="field">
                <label for="password_konfirmasi">Ulangi password</label>
                <input class="input" type="password" id="password_konfirmasi" name="password_konfirmasi"
                       minlength="6" autocomplete="new-password" required>
            </div>

            <button type="submit" class="tombol tombol-utama tombol-penuh">Daftar</button>
        </form>

        <p class="auth-tautan">
            Sudah punya akun? <a href="<?= url('/login') ?>">Login</a>
        </p>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>