-- Migrasi pembayaran transfer + bukti bayar
-- Jalankan sekali lewat phpMyAdmin pada database yang sudah ada.
-- Instalasi baru: import database/db_gudang_sembako.sql (sudah termasuk perubahan ini).

ALTER TABLE `pesanan`
  ADD COLUMN `kode_pesanan` varchar(30) DEFAULT NULL AFTER `id_pesanan`,
  ADD COLUMN `nama_penerima` varchar(100) DEFAULT NULL AFTER `id_kurir`,
  ADD COLUMN `no_telp_penerima` varchar(20) DEFAULT NULL AFTER `nama_penerima`,
  ADD COLUMN `alamat_pengiriman` text DEFAULT NULL AFTER `no_telp_penerima`,
  ADD COLUMN `notifikasi_pengantaran` varchar(255) DEFAULT NULL AFTER `status_kirim`;

UPDATE `pesanan` SET `kode_pesanan` = CONCAT('PSN-', LPAD(`id_pesanan`, 10, '0')) WHERE `kode_pesanan` IS NULL;

ALTER TABLE `pesanan`
  ADD KEY `idx_pesanan_kode` (`kode_pesanan`);

CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `kode_pesanan` varchar(30) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `total_transfer` decimal(14,2) NOT NULL DEFAULT 0.00,
  `nama_bank` varchar(50) NOT NULL,
  `no_rekening` varchar(50) NOT NULL,
  `atas_nama` varchar(100) NOT NULL,
  `metode` enum('transfer','qris') NOT NULL DEFAULT 'transfer',
  `qris_gambar` varchar(255) DEFAULT NULL,
  `foto_bukti` varchar(255) DEFAULT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `status` enum('Menunggu','Diverifikasi','Ditolak') NOT NULL DEFAULT 'Menunggu',
  `catatan_admin` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `uq_pembayaran_pesanan` (`id_pesanan`),
  UNIQUE KEY `uq_pembayaran_kode` (`kode_pesanan`),
  KEY `fk_pembayaran_pesanan` (`id_pesanan`),
  KEY `fk_pembayaran_pelanggan` (`id_pelanggan`),
  CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE,
  CONSTRAINT `fk_pembayaran_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
