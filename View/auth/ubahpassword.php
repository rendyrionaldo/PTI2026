<?php
/**
 * View/auth/ubahpassword.php
 * Data dari AuthController (opsional):
 *   $error  => pesan kesalahan (string)
 *   $sukses => pesan berhasil (string)
 *   $old    => ['username' => '...'] untuk mengisi ulang form
 *
 * CATATAN KEAMANAN untuk controller: jangan izinkan ganti password hanya dengan
 * mengetahui username. Verifikasi dulu pemiliknya (mis. nomor WhatsApp yang
 * didaftarkan, kode verifikasi, atau reset oleh admin) sebelum password diubah.
 */
$title      = 'Ubah Password';
$activePage = '';
$error      = $error ?? null;
$sukses     = $sukses ?? null;
$old        = $old ?? [];

require __DIR__ . '/../layout/header.php';
?>

<section class="auth-wrap">
    <div class="panel auth-kartu">
        <h1 class="auth-judul">Ubah password</h1>
        <p class="auth-sub">Masukkan username dan password baru. Kode OTP akan dikirim ke email terdaftar sebelum password diubah.</p>

        <?php if ($error): ?>
            <div class="pesan pesan-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($sukses): ?>
            <div class="pesan pesan-ok" role="status"><?= e($sukses) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('/ubah-password') ?>">
            <div class="field">
                <label for="username">Username</label>
                <input class="input" type="text" id="username" name="username"
                       value="<?= e($old['username'] ?? '') ?>"
                       autocomplete="username" required autofocus>
            </div>

            <div class="field">
                <label for="password_baru">Password baru <span class="hint">Minimal 6 karakter</span></label>
                <div class="input-sandi">
                    <input class="input" type="password" id="password_baru" name="password_baru"
                           minlength="6" autocomplete="new-password" required>
                    <button type="button" data-toggle-sandi aria-label="Tampilkan password">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="field">
                <label for="password_konfirmasi">Ulangi password baru</label>
                <input class="input" type="password" id="password_konfirmasi" name="password_konfirmasi"
                       minlength="6" autocomplete="new-password" required>
            </div>

            <button type="submit" class="tombol tombol-utama tombol-penuh">Kirim kode OTP</button>
        </form>

        <p class="auth-tautan">
            Ingat password? <a href="<?= url('/login') ?>">Login</a>
        </p>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>