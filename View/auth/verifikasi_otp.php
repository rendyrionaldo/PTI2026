<?php
/**
 * View/auth/verifikasi_otp.php
 * Dipakai untuk verifikasi pendaftaran dan ubah password.
 * Data sesi yang dibaca:
 *   $_SESSION['otp_user_id'], ['otp_purpose'], ['otp_email'], ['otp_debug_kode']
 */
$title      = 'Verifikasi OTP';
$activePage = '';

require_once __DIR__ . '/../../Config/mailer.php';

$purpose    = (string) ($_SESSION['otp_purpose'] ?? '');
$email      = (string) ($_SESSION['otp_email'] ?? '');
$debugKode  = $_SESSION['otp_debug_kode'] ?? null;
$error      = $_SESSION['flash_error'] ?? null;
$sukses     = $_SESSION['flash_ok'] ?? null;
$aktif      = in_array($purpose, ['daftar', 'ubah_password'], true);
$judul      = otp_purpose_label($purpose);

unset($_SESSION['flash_error'], $_SESSION['flash_ok']);

require __DIR__ . '/../layout/header.php';
?>

<section class="auth-wrap">
    <div class="panel auth-kartu">
<?php if (!$aktif): ?>
        <h1 class="auth-judul">Tidak ada verifikasi aktif</h1>
        <p class="auth-sub">Mulai dari halaman daftar atau ubah password untuk mendapatkan kode OTP.</p>
        <p class="auth-tautan">
            <a class="tombol tombol-utama tombol-penuh" href="<?= url('/login') ?>">Kembali ke login</a>
        </p>
<?php else: ?>
        <h1 class="auth-judul"><?= e($judul) ?></h1>
        <p class="auth-sub">
            Masukkan <?= OTP_PANJANG ?> digit kode yang dikirim ke
            <strong><?= e(samarkan_email($email)) ?></strong>.
            Kode berlaku <?= OTP_MASA_BERLAKU_MENIT ?> menit.
        </p>

        <?php if ($debugKode): ?>
            <div class="pesan pesan-ok" role="status">
                Mode pengembangan: kode OTP kamu <strong><?= e($debugKode) ?></strong>.
                <br><small>Matikan <code>OTP_TAMPILKAN_KODE</code> di <code>Config/mailer.php</code> setelah pengiriman email aktif.</small>
            </div>
        <?php endif; ?>

        <?php if ($sukses): ?>
            <div class="pesan pesan-ok" role="status"><?= e($sukses) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="pesan pesan-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('/verifikasi-otp') ?>">
            <div class="field">
                <label for="kode">Kode OTP</label>
                <input class="input" type="text" id="kode" name="kode"
                       inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                       autocomplete="one-time-code" required autofocus>
            </div>

            <button type="submit" class="tombol tombol-utama tombol-penuh">Verifikasi</button>
        </form>

        <form method="post" action="<?= url('/kirim-ulang-otp') ?>" style="margin-top:12px">
            <button type="submit" class="tombol tombol-garis tombol-penuh">Kirim ulang kode</button>
        </form>

        <p class="auth-tautan">
            Salah halaman? <a href="<?= url('/login') ?>">Kembali ke login</a>
        </p>
<?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
