<?php
/**
 * View/auth/login.php
 * Data dari AuthController (opsional):
 *   $error => pesan kesalahan (string)
 *   $old   => ['username' => '...'] untuk mengisi ulang form
 */
$title      = 'Login';
$activePage = '';
// Pesan dari wajib_login() (mis. "Login dulu ...") dibaca sekali lalu dihapus
$error      = $error ?? ($_SESSION['flash_error'] ?? null);
$sukses     = $sukses ?? ($_SESSION['flash_ok'] ?? null);
unset($_SESSION['flash_error'], $_SESSION['flash_ok']);
$old        = $old ?? [];

require __DIR__ . '/../layout/header.php';
?>

<section class="auth-wrap">
    <div class="panel auth-kartu">
        <h1 class="auth-judul">Login</h1>
        <p class="auth-sub">Masuk untuk memesan dan memantau pesananmu.</p>

        <?php if ($sukses): ?>
            <div class="pesan pesan-ok" role="status"><?= e($sukses) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="pesan pesan-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('/login') ?>">
            <div class="field">
                <label for="username">Username</label>
                <input class="input" type="text" id="username" name="username"
                       value="<?= e($old['username'] ?? '') ?>"
                       autocomplete="username" required autofocus>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-sandi">
                    <input class="input" type="password" id="password" name="password"
                           autocomplete="current-password" required>
                    <button type="button" data-toggle-sandi aria-label="Tampilkan password">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="tombol tombol-utama tombol-penuh">Login</button>
        </form>

        <p class="auth-tautan">
            Belum punya akun? <a href="<?= url('/register') ?>">Daftar</a><br>
            Lupa password? <a href="<?= url('/ubah-password') ?>">Ubah password</a>
        </p>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>