-- Menambah kolom foto produk. Jalankan sekali di database yang sudah ada (phpMyAdmin > SQL).
ALTER TABLE `barang`
  ADD COLUMN `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `nama_barang`;
