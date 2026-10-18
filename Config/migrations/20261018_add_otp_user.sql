-- =========================================================
-- Migrasi: kolom OTP untuk tabel `user`
-- Database: air_adv (MariaDB 10.4+)
-- Jalankan: mysql -u root air_adv < Config/migrations/20261018_add_otp_user.sql
-- =========================================================

ALTER TABLE `user`
    ADD COLUMN IF NOT EXISTS `otp` VARCHAR(6) NULL DEFAULT NULL AFTER `role`,
    ADD COLUMN IF NOT EXISTS `otp_expires_at` DATETIME NULL DEFAULT NULL AFTER `otp`,
    ADD COLUMN IF NOT EXISTS `otp_purpose` VARCHAR(20) NULL DEFAULT NULL AFTER `otp_expires_at`,
    ADD COLUMN IF NOT EXISTS `otp_attempts` TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER `otp_purpose`,
    ADD COLUMN IF NOT EXISTS `is_verified` TINYINT(1) NOT NULL DEFAULT 0 AFTER `otp_attempts`;

-- Akun yang sudah ada dianggap terverifikasi.
UPDATE `user` SET `is_verified` = 1 WHERE `is_verified` = 0 AND `otp` IS NULL;
