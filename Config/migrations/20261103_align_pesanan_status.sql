-- =========================================================
-- Migrasi: selaraskan enum `pesanan.status` dengan konstanta
-- pada Models/Order.php
--   STATUS_REVISI     = 'revisi'
--   STATUS_DIPROSES   = 'diproses'
--   STATUS_DICETAK    = 'dicetak'
--   STATUS_SELESAI    = 'selesai'
--   STATUS_DIBATALKAN = 'dibatalkan'
--
-- Jalankan: mysql -u root air_adv < Config/migrations/20261103_align_pesanan_status.sql
-- =========================================================

ALTER TABLE `pesanan`
    MODIFY `status` ENUM('revisi', 'diproses', 'dicetak', 'selesai', 'dibatalkan')
    NOT NULL DEFAULT 'diproses';
