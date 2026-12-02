-- database/migration_backend.sql
-- Jalankan SEKALI di phpMyAdmin (tab SQL) setelah voltara.sql diimpor.

USE `voltara`;

-- Form profil punya opsi "quiet ride", tapi belum ada kolomnya.
ALTER TABLE `users`
  ADD COLUMN `quiet_ride` TINYINT(1) NOT NULL DEFAULT 0 AFTER `foto`;

-- Satu driver hanya boleh punya satu tawaran per pesanan (kode driverSubmitOffer mengandalkan ini).
ALTER TABLE `penawaran`
  ADD UNIQUE KEY `uq_penawaran_driver` (`id_pesanan`, `id_drivers`);

-- Indeks untuk query yang sering dipanggil saat polling.
ALTER TABLE `pesanan`
  ADD KEY `idx_pesanan_status` (`status`),
  ADD KEY `idx_pesanan_jemput` (`jemput_lat`, `jemput_lng`);

ALTER TABLE `otp_codes`
  ADD KEY `idx_otp_terbaru` (`id_users`, `id_otp_codes`);
