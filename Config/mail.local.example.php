<?php
/**
 * Salin file ini menjadi mail.local.php, lalu isi kredensial SMTP.
 * Gmail memerlukan App Password, bukan password akun biasa.
 */

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_USER', 'alamat-email-anda@gmail.com');
define('SMTP_PASS', 'isi-app-password-di-sini');
define('SMTP_FROM', SMTP_USER);
define('SMTP_FROM_NAME', 'Air_Advinterior');

// OTP_KIRIM_EMAIL dan OTP_TAMPILKAN_KODE dihitung otomatis di Config/mailer.php
// berdasarkan terisi atau tidaknya SMTP_USER dan SMTP_PASS.
