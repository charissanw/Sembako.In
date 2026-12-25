ALTER TABLE `pembayaran`
  ADD COLUMN `metode` enum('transfer','qris') NOT NULL DEFAULT 'transfer' AFTER `atas_nama`,
  ADD COLUMN `qris_gambar` varchar(255) DEFAULT NULL AFTER `metode`;
