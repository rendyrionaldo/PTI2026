<?php
/**
 * Config/mailer.php
 * Pembuatan dan pengiriman kode OTP.
 *
 * Catatan:
 * - Di XAMPP, fungsi mail() biasanya belum dikonfigurasi, sehingga kode OTP
 *   ditulis ke storage/otp.log dan (saat mode pengembangan) ditampilkan
 *   di halaman verifikasi.
 * - Untuk produksi, integrasikan kirim_otp() dengan SMTP (PHPMailer) atau
 *   gateway WhatsApp, lalu set OTP_TAMPILKAN_KODE = false.
 */

if (!defined('OTP_PANJANG')) {
    define('OTP_PANJANG', 6);
}
if (!defined('OTP_MASA_BERLAKU_MENIT')) {
    define('OTP_MASA_BERLAKU_MENIT', 10);
}
if (!defined('OTP_MAKS_PERCOBAAN')) {
    define('OTP_MAKS_PERCOBAAN', 5);
}
if (!defined('OTP_TAMPILKAN_KODE')) {
    // Mode pengembangan: tampilkan OTP di halaman verifikasi.
    define('OTP_TAMPILKAN_KODE', true);
}
if (!defined('OTP_KIRIM_EMAIL')) {
    // Set true setelah mail server / SMTP tersedia.
    define('OTP_KIRIM_EMAIL', false);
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
    $folderLog = dirname(__DIR__) . '/storage';
    $fileLog   = $folderLog . '/otp.log';

    if (!is_dir($folderLog)) {
        @mkdir($folderLog, 0775, true);
    }

    $baris = sprintf(
        "[%s] %s | %s | OTP: %s%s",
        date('Y-m-d H:i:s'),
        $email,
        $konteks,
        $kode,
        PHP_EOL
    );
    @file_put_contents($fileLog, $baris, FILE_APPEND | LOCK_EX);

    if (!OTP_KIRIM_EMAIL) {
        return true;
    }

    $subjek = '[Air_Advinterior] ' . $konteks;
    $pesan  = "Kode OTP Anda adalah: {$kode}\r\n\r\n"
            . 'Kode berlaku ' . OTP_MASA_BERLAKU_MENIT . " menit.\r\n"
            . "Jangan berikan kode ini kepada siapa pun.\r\n";

    $headers = implode("\r\n", [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: Air_Advinterior <no-reply@air-advinterior.local>',
    ]);

    return @mail($email, $subjek, $pesan, $headers);
}
