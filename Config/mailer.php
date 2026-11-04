<?php
/**
 * Config/mailer.php
 * Pembuatan dan pengiriman kode OTP.
 *
 * Konfigurasi SMTP disimpan di Config/mail.local.php dan tidak masuk Git.
 */

$konfigurasiLokal = __DIR__ . '/mail.local.php';
if (is_file($konfigurasiLokal)) {
    require_once $konfigurasiLokal;
}

$phpMailerSrc = dirname(__DIR__) . '/Email/src/';
foreach (['Exception.php', 'SMTP.php', 'PHPMailer.php'] as $file) {
    $path = $phpMailerSrc . $file;
    if (is_file($path)) {
        require_once $path;
    }
}

if (!defined('OTP_PANJANG')) {
    define('OTP_PANJANG', 6);
}
if (!defined('OTP_MASA_BERLAKU_MENIT')) {
    define('OTP_MASA_BERLAKU_MENIT', 10);
}
if (!defined('OTP_MAKS_PERCOBAAN')) {
    define('OTP_MAKS_PERCOBAAN', 5);
}
if (!defined('SMTP_HOST')) {
    define('SMTP_HOST', 'smtp.gmail.com');
}
if (!defined('SMTP_PORT')) {
    define('SMTP_PORT', 587);
}
if (!defined('SMTP_SECURE')) {
    define('SMTP_SECURE', 'tls');
}
if (!defined('SMTP_USER')) {
    define('SMTP_USER', '');
}
if (!defined('SMTP_PASS')) {
    define('SMTP_PASS', '');
}
if (!defined('SMTP_FROM')) {
    define('SMTP_FROM', SMTP_USER);
}
if (!defined('SMTP_FROM_NAME')) {
    define('SMTP_FROM_NAME', 'AirAdvinterior');
}
if (!defined('SMTP_TIMEOUT')) {
    // Di Windows, stream_select() milik PHPMailer menggantung bila nilainya >= 10 detik,
    // jadi batas baca/connect dijaga di bawah ambang tersebut.
    define('SMTP_TIMEOUT', 8);
}
if (!defined('OTP_KIRIM_EMAIL')) {
    define('OTP_KIRIM_EMAIL', trim((string) SMTP_USER) !== '' && trim((string) SMTP_PASS) !== '');
}
if (!defined('OTP_TAMPILKAN_KODE')) {
    define('OTP_TAMPILKAN_KODE', !OTP_KIRIM_EMAIL);
}

/** Membuat kode OTP numerik 6 digit. */
function buat_kode_otp(): string
{
    $min = (int) ('1' . str_repeat('0', OTP_PANJANG - 1));
    $max = (int) str_repeat('9', OTP_PANJANG);

    return (string) random_int($min, $max);
}

/** Label tujuan OTP untuk ditampilkan. */
function otp_purpose_label(string $purpose): string
{
    return $purpose === 'ubah_password'
        ? 'Ubah password'
        : 'Verifikasi pendaftaran';
}

/** Menyamarkan alamat email, mis. rendy@mail.com -> re***@mail.com */
function samarkan_email(string $email): string
{
    $email = trim($email);
    $pos = strpos($email, '@');

    if ($pos === false || $pos === 0) {
        return $email === '' ? 'email terdaftar' : $email;
    }

    $nama  = substr($email, 0, $pos);
    $domain = substr($email, $pos);
    $awal  = substr($nama, 0, min(2, strlen($nama)));
    $bintang = str_repeat('*', max(3, strlen($nama) - strlen($awal)));

    return $awal . $bintang . $domain;
}

/**
 * Mengirim OTP ke email. Selalu menulis ke log agar bisa dicek saat
 * pengembangan. Mengembalikan true jika proses dianggap berhasil.
 */
function kirim_otp(string $email, string $kode, string $konteks = 'Verifikasi akun'): bool
{
    if (!OTP_KIRIM_EMAIL) {
        $folderLog = dirname(__DIR__) . '/storage';
        if (!is_dir($folderLog) && !mkdir($folderLog, 0775, true) && !is_dir($folderLog)) {
            error_log('Folder storage tidak dapat dibuat untuk log OTP.');
            return false;
        }

        $baris = sprintf(
            "[%s] %s | %s | OTP: %s%s",
            date('Y-m-d H:i:s'),
            $email,
            $konteks,
            $kode,
            PHP_EOL
        );
        if (file_put_contents($folderLog . '/otp.log', $baris, FILE_APPEND | LOCK_EX) === false) {
            error_log('OTP mode pengembangan tidak dapat ditulis ke storage/otp.log.');
            return false;
        }

        return true;
    }

    if (!class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
        error_log('Pengiriman OTP diaktifkan, tetapi PHPMailer tidak ditemukan di Email/src/.');
        return false;
    }

    $subjek = '[Air_Advinterior] ' . $konteks;
    $pesan  = "Kode OTP Anda adalah: {$kode}\r\n\r\n"
            . 'Kode berlaku ' . OTP_MASA_BERLAKU_MENIT . " menit.\r\n"
            . "Jangan berikan kode ini kepada siapa pun.\r\n";

    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->Timeout = (int) SMTP_TIMEOUT;
        // Batas baca balasan server; PHPMailer memakai SMTP::Timelimit di stream_select().
        $mail->getSMTPInstance()->Timelimit = (int) SMTP_TIMEOUT;
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->Port       = (int) SMTP_PORT;
        $mail->SMTPAuth   = true;
        $mail->Username   = trim((string) SMTP_USER);
        $mail->Password   = trim((string) SMTP_PASS);
        $mail->SMTPSecure = SMTP_SECURE === 'ssl'
            ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
            : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($email);
        $mail->Subject = $subjek;
        $mail->Body    = $pesan;
        $mail->isHTML(false);

        return $mail->send();
    } catch (\Throwable $e) {
        error_log('Gagal mengirim OTP: ' . $e->getMessage());
        return false;
    }
}
