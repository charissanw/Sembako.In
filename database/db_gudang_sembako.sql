-- DATA DUMMY: tidak berisi data pribadi pengguna asli.
-- Buat database kosong terlebih dahulu (nama bebas, sesuaikan dengan DB_NAME di .env), lalu import file ini.
-- Akun dummy: lihat README.md
--
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 08:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_gudang_sembako`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `satuan` varchar(30) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `harga_beli` decimal(14,2) NOT NULL DEFAULT 0.00,
  `harga_jual` decimal(14,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `id_kategori`, `id_supplier`, `nama_barang`, `foto`, `satuan`, `stok`, `harga_beli`, `harga_jual`) VALUES
(1, 2, 1, 'Beras Pandan Wangi Premium 5kg', '4625cc124beccf03.jpg', 'Karung', 60, 68000.00, 75000.00),
(2, 2, 1, 'Beras Ramos Setra IR 64 5kg', 'b04132e7d7797b5b.jpg', 'Karung', 80, 60000.00, 66000.00),
(3, 2, 1, 'Beras Merah Organik Tropicana Slim 2kg', 'd6371c438085c912.jpg', 'Bungkus', 40, 34000.00, 39000.00),
(4, 3, 1, 'Minyak Goreng Bimoli Pouch 2L', '178e78e0b5ff5fa1.jpg', 'Pouch', 120, 32000.00, 36000.00),
(5, 3, 1, 'Minyak Goreng SunCo Refill 2L', '0202e4bc847f02b4.jpg', 'Pouch', 95, 33000.00, 37000.00),
(6, 3, 1, 'Margarin Blue Band Sachet 200g', '82652a76d0ecc183.jpg', 'Sachet', 60, 8500.00, 10500.00),
(7, 4, 1, 'Gula Pasir Gulaku Putih 1kg', '39c2d24c11578607.jpg', 'Bungkus', 150, 15500.00, 17500.00),
(8, 4, 1, 'Gula Merah Aren Asli 500g', '3208d157c723c2ad.jpg', 'Bungkus', 40, 12000.00, 15000.00),
(9, 5, 1, 'Tepung Terigu Segitiga Biru 1kg', 'f7178455499fdb07.jpg', 'Bungkus', 100, 11000.00, 13000.00),
(10, 5, 1, 'Tepung Tapioka Rose Brand 500g', 'cfb227d482015f4a.jpg', 'Bungkus', 85, 7000.00, 9000.00),
(11, 5, 1, 'Tepung Beras Rose Brand 500g', 'd70ab5577cb7b993.jpg', 'Bungkus', 90, 7500.00, 9500.00),
(12, 6, 1, 'Telur Ayam Negeri Segar 1kg', 'aab8f69b2578bfd1.jpg', 'Kg', 75, 25000.00, 28500.00),
(13, 6, 1, 'Susu Kental Manis Frisian Flag Putih 545g', '7c6b2b77a2576b91.jpg', 'Pouch', 85, 14500.00, 17000.00),
(14, 6, 1, 'Susu UHT Full Cream Ultra Milk 1L', '8db549e672801ef8.jpg', 'Kotak', 65, 17500.00, 20500.00),
(15, 7, 1, 'Sabun Mandi Lifebuoy Batang 110g', '9712d8f113325577.jpg', 'Pcs', 140, 3800.00, 5000.00),
(16, 7, 1, 'Sabun Mandi Nuvo Family Cair Pouch 450ml', '3482422ccaf193c9.jpg', 'Pouch', 75, 16500.00, 19500.00),
(17, 7, 1, 'Sabun Cuci Piring Sunlight Jeruk Nipis 650ml', 'fb6069aacda33072.jpg', 'Pouch', 110, 12500.00, 15000.00),
(18, 7, 1, 'Sabun Cuci Piring Mama Lemon 680ml', 'a371f776cc1d4734.jpg', 'Pouch', 95, 10500.00, 13000.00),
(19, 7, 1, 'Deterjen Bubuk Rinso Anti Noda 770g', '48e603a6be739920.png', 'Bungkus', 85, 18000.00, 21500.00),
(20, 7, 1, 'Deterjen Bubuk Daia Putih 800ml', '7f5d8d5efdbb457c.webp', 'Pouch', 80, 14500.00, 17500.00),
(21, 7, 1, 'Pewangi Pakaian Molto All-in-1 720ml', '71b4366b1e79d6a5.jpg', 'Pouch', 70, 15000.00, 18000.00),
(22, 7, 1, 'Sampo Sunsilk Black Shine 170ml', '0eb3b79577bdea0d.jpg', 'Botol', 60, 17500.00, 21000.00),
(23, 7, 1, 'Pasta Gigi Pepsodent White 190g', 'ee3a1f68a4a68a6f.jpg', 'Pcs', 90, 11000.00, 13500.00),
(24, 7, 1, 'Pembersih Lantai Wipol Karbol 750ml', 'd11431e20a918827.jpg', 'Pouch', 65, 13500.00, 16500.00),
(25, 8, 1, 'Kecap Manis Bango Refill 520ml', 'da9eea2f184eb44a.jpg', 'Pouch', 85, 20000.00, 23500.00),
(26, 8, 1, 'Saus Sambal ABC Asli Botol 335ml', '22958634c9b40b8a.jpg', 'Botol', 75, 13500.00, 16500.00),
(27, 8, 1, 'Garam Dapur Beryodium Refina 500g', '8e5f59a7fe09e874.jpg', 'Bungkus', 130, 4500.00, 6000.00),
(28, 8, 1, 'Penyedap Rasa Royco Ayam 230g', '93d451a22d492444.jpg', 'Bungkus', 100, 8500.00, 10500.00),
(29, 8, 1, 'Santan Kara Siap Pakai 65ml', 'ef799b18f576390a.jpg', 'Pcs', 150, 3000.00, 4000.00),
(30, 9, 1, 'Indomie Goreng Original (1 Dus Isi 40)', 'ca61b12008103327.jpg', 'Dus', 45, 108000.00, 118000.00),
(31, 9, 1, 'Indomie Kuah Soto Mie (1 Dus Isi 40)', '0d9b2ac518e0db58.jpg', 'Dus', 40, 105000.00, 115000.00),
(32, 9, 1, 'Mie Sedaap Goreng (1 Dus Isi 40)', '6aaa218a929c4b59.jpg', 'Dus', 35, 106000.00, 116000.00),
(33, 9, 1, 'Kopi Kapal Api Special Mix (10 Sachet)', '188191af3906ceef.jpg', 'Renceng', 90, 12500.00, 15000.00),
(34, 9, 1, 'Teh Celup SariWangi Isi 25', 'fffbf08829dbc676.jpg', 'Kotak', 100, 5500.00, 7000.00),
(35, 9, 1, 'Air Mineral Aqua Galon 19L (Isi Ulang)', '1d01fa79337d8591.jpg', 'Galon', 50, 17000.00, 21000.00),
(36, 2, 1, 'Beras Rojolele Super 10kg', '39089c2e34429787.jpg', 'Karung', 35, 128000.00, 140000.00),
(37, 2, 1, 'Kacang Hijau Kupas 500g', 'dd4cafd64bdd8d2c.jpg', 'Bungkus', 55, 11500.00, 14000.00),
(38, 3, 1, 'Minyak Goreng Tropical Botol 2L', 'aa4cd568073ed014.jpg', 'Botol', 70, 34500.00, 38500.00),
(39, 6, 1, 'Sarden ABC Saus Tomat Kaleng 425g', '5e2c2b8786780c91.jpg', 'Kaleng', 60, 21000.00, 24500.00),
(40, 2, 1, 'Beras Bulog SPHP 5kg', '2cea684c82bf1d3b.jpg', 'Karung', 100, 56000.00, 62000.00),
(41, 2, 1, 'Beras Kepala Super Cap Bunga 25kg', '3d96e4b80d05122e.jpg', 'Karung', 25, 325000.00, 345000.00),
(42, 2, 1, 'Kacang Tanah Kupas Super 1kg', '298fa5797203a736.jpg', 'Bungkus', 45, 28000.00, 32000.00),
(43, 2, 1, 'Kacang Kedelai Impor 1kg', 'e67c767d0c562da7.jpg', 'Bungkus', 50, 14000.00, 16500.00),
(44, 3, 1, 'Minyak Goreng Kita (Minyakita) 1L (1 Dus Isi 12)', 'e1a2183163317430.webp', 'Dus', 60, 178000.00, 192000.00),
(45, 3, 1, 'Minyak Goreng Bimoli Jerigen 5L', '404c59619ea12322.jpg', 'Jerigen', 40, 84000.00, 91000.00),
(46, 3, 1, 'Minyak Goreng Filma Pouch 2L (1 Dus Isi 6)', '64b9c49bd243f308.jpg', 'Dus', 35, 198000.00, 212000.00),
(47, 3, 1, 'Mentega Putih Baker Fat 500g', '84ecf121b15b98d4.jpg', 'Bungkus', 45, 13000.00, 15500.00),
(48, 4, 1, 'Gula Pasir Kristal Putih GMM 50kg', '65719fb9b2a40059.webp', 'Karung', 15, 760000.00, 795000.00),
(49, 4, 1, 'Gula Pasir Rose Brand Kuning 1kg', 'fb2d2cc39702b165.jpg', 'Bungkus', 120, 15500.00, 17500.00),
(50, 4, 1, 'Gula Batu Cap Gajah 500g', 'eb522d6a4232d1bb.jpg', 'Bungkus', 50, 11000.00, 13500.00),
(51, 5, 1, 'Tepung Terigu Cakra Kembar 1kg', 'e72ebc731cc76f9f.jpg', 'Bungkus', 80, 12500.00, 14500.00),
(52, 5, 1, 'Tepung Terigu Kunci Biru 1kg', '0c06687c5e154f42.jpg', 'Bungkus', 70, 12000.00, 14000.00),
(53, 5, 1, 'Tepung Terigu Segitiga Biru 25kg', 'a915232bb873013b.jpg', 'Karung', 20, 255000.00, 275000.00),
(54, 5, 1, 'Tepung Maizena Maizenaku 300g', 'f238b216c67f7ebd.jpg', 'Kotak', 65, 7500.00, 9500.00),
(55, 5, 1, 'Ragi Instan Fermipan (1 Kotak Isi 4 Sachet)', '7d295c08e0923b52.jpg', 'Kotak', 55, 16000.00, 19000.00),
(56, 6, 1, 'Telur Ayam Negeri 1 Peti (15kg)', 'a46d4a568a51ba14.jpg', 'Peti', 20, 365000.00, 390000.00),
(57, 6, 1, 'Telur Bebek Asin Matang (1 Tray Isi 30)', 'c7b24978d4d563c8.jpg', 'Tray', 25, 82000.00, 92000.00),
(58, 6, 1, 'Susu Kental Manis Carnation Kaleng 370g', '60038fe2140b06f1.jpg', 'Kaleng', 90, 11500.00, 13500.00),
(59, 6, 1, 'Susu Bubuk Dancow Fortigro Cokelat 400g', '96de787c0a3acdb6.jpg', 'Kotak', 45, 39000.00, 44000.00),
(60, 6, 1, 'Kornet Sapi Pronas Kaleng 198g', '7c70facbfe362456.jpg', 'Kaleng', 50, 21500.00, 25000.00),
(61, 7, 1, 'Sabun Colek Ekonomi Krim 500g', '38d9c82618f61c0d.jpg', 'Pcs', 95, 6500.00, 8000.00),
(62, 7, 1, 'Deterjen Bubuk Attack Jaz1 1.6kg', 'bc81e406eeaf87bf.jpg', 'Bungkus', 55, 26000.00, 30000.00),
(63, 7, 1, 'Sabun Mandi Giv Batang (1 Pak Isi 4)', '024b2e3dfc600b5c.jpg', 'Pak', 70, 11500.00, 14000.00),
(64, 7, 1, 'Tisu Paseo Smart 250 Sheets', '3351c82be724d69e.jpg', 'Pak', 85, 9500.00, 12000.00),
(65, 7, 1, 'Obat Nyamuk Bakar Baygon Jumbo (1 Box Isi 5 Pasang)', 'af7bf1cc6b2c0075.jpg', 'Kotak', 80, 4500.00, 6000.00),
(66, 8, 1, 'Penyedap Rasa Masako Sapi 250g', 'c8bfa7251e92818d.jpg', 'Bungkus', 90, 8500.00, 10500.00),
(67, 8, 1, 'Micin Sasa Penyedap Rasa 250g', '9acfeddda941d689.jpg', 'Bungkus', 100, 10000.00, 12000.00),
(68, 8, 1, 'Saus Tomat Indofood Botol 335ml', '58da4226acf42094.jpg', 'Botol', 65, 11000.00, 13500.00),
(69, 8, 1, 'Bumbu Racik Nasi Goreng Indofood (1 Renceng Isi 10)', '30fb8a7f8226f174.jpg', 'Renceng', 75, 15000.00, 18000.00),
(70, 8, 1, 'Terasi Udang ABC (1 Kotak Isi 20 Sachet)', '02d6079c99592eb8.jpg', 'Kotak', 60, 11000.00, 13500.00),
(71, 9, 1, 'Air Mineral Le Minerale 600ml (1 Dus Isi 24)', '77a565a8339439f5.jpg', 'Dus', 55, 46000.00, 52000.00),
(72, 9, 1, 'Teh Pucuk Harum 350ml (1 Dus Isi 24)', '16c86790ab868b11.jpg', 'Dus', 45, 58000.00, 65000.00),
(73, 9, 1, 'Kopi Good Day Cappuccino (1 Renceng Isi 10)', 'b3c2fb8f2e828e3f.jpg', 'Renceng', 80, 17500.00, 21000.00),
(75, 3, 1, 'Mentega Simas Palmia Sachet 200g', '23dc72f4d0ba7a8d.jpg', 'Sachet', 90, 5500.00, 7000.00),
(76, 4, 1, 'Gula Pasir Gulaku Kuning 1kg', 'f468a9adde8d3904.jpg', 'Bungkus', 110, 15500.00, 17500.00),
(77, 4, 1, 'Gula Pasir GMP Putih 1kg', 'a0dfbb9e64a83093.jpg', 'Bungkus', 120, 15500.00, 17500.00),
(78, 4, 1, 'Sirup Marjan Boudoin Melon 460ml', '8fb579b17c93db17.png', 'Botol', 50, 19500.00, 23000.00),
(79, 5, 1, 'Tepung Bumbu Bakwan Sajiku 220g', 'f55aa029349e1e4d.jpg', 'Bungkus', 85, 5500.00, 7000.00),
(80, 5, 1, 'Tepung Bumbu Ayam Goreng Kobe 210g', '2ca01c2a5827916d.jpg', 'Bungkus', 80, 5500.00, 7000.00),
(81, 5, 1, 'Susu Bubuk Dancow Vanila, Madu, Cokelat 400g', 'bb77051841b51e61.jpg', 'Kotak', 45, 39000.00, 44000.00),
(82, 5, 1, 'Meses Cokelat Ceres Classic 90g', 'a045cd5359f9b306.jpg', 'Bungkus', 60, 11500.00, 14000.00),
(83, 6, 1, 'Susu Kental Manis Indomilk Putih 545g', 'b21f05e66613106f.jpg', 'Pouch', 80, 14000.00, 16500.00),
(84, 6, 1, 'Susu Kental Manis Omela Kaleng 370g', '4611ee2045c6e12b.jpg', 'Kaleng', 95, 10500.00, 12500.00),
(85, 6, 1, 'Susu Ultra Milk Cokelat 250ml (1 Dus Isi 24)', '286b5a543bbf657c.jpg', 'Dus', 30, 142000.00, 156000.00),
(86, 6, 1, 'Susu Ultra Milk Full Cream 250ml (1 Dus Isi 24)', '7619aee8eb0507b5.jpg', 'Dus', 30, 142000.00, 156000.00),
(87, 6, 1, 'Susu Frisian Flag UHT Cokelat 946ml', '873df65aff89b8f4.jpg', 'Kotak', 55, 16500.00, 19500.00),
(88, 6, 1, 'Sarden Maya Saus Tomat Kaleng 155g', 'def01a13b9af7d12.webp', 'Kaleng', 75, 9500.00, 11500.00),
(89, 6, 1, 'Sarden ABC Saus Ekstra Pedas Kaleng 155g', 'f4ec38b119419461.jpg', 'Kaleng', 70, 10500.00, 12500.00),
(90, 7, 1, 'Sabun Mandi Shinzui Batang 85g', 'dda8a93f9116689e.jpg', 'Pcs', 85, 4200.00, 5500.00),
(91, 7, 1, 'Sabun Mandi Biore Guard Cair 450ml', 'b9121863902d0585.jpg', 'Pouch', 60, 19500.00, 23000.00),
(92, 7, 1, 'Sabun Cuci Piring Ekonomi Liquid Jeruk Nipis 650ml', '6314c16621f7177c.jpg', 'Pouch', 95, 8500.00, 11000.00),
(94, 7, 1, 'Deterjen Bubuk SoKlin Softergent 770g', '86cbfa648126d683.jpg', 'Bungkus', 80, 16500.00, 19500.00),
(95, 7, 1, 'Deterjen Cair SoKlin Liquid 750ml', '90e0d3656e64c6ce.jpg', 'Pouch', 85, 13500.00, 16500.00),
(96, 7, 1, 'Pewangi Pakaian Downy Sunrise Fresh 650ml', '80343c071076fdc9.jpg', 'Pouch', 65, 18000.00, 21500.00),
(97, 7, 1, 'Pewangi Pakaian Royale By SoKlin 720ml', 'fc7d594a3e2e80a4.jpg', 'Pouch', 70, 13500.00, 16500.00),
(98, 7, 1, 'Sampo Pantene Anti Ketombe 160ml', 'f758d07a537dbb0f.jpg', 'Botol', 60, 19000.00, 22500.00),
(99, 7, 1, 'Sampo Lifebuoy Kuat & Berkilau 170ml', '6c4eea8518e69634.jpg', 'Botol', 75, 14500.00, 17500.00),
(100, 7, 1, 'Pasta Gigi Ciptadent Maxi White 190g', '7db99058049542c7.webp', 'Pcs', 95, 8500.00, 10500.00),
(101, 7, 1, 'Tisu Gulung Tessa Toilet Roll (1 Pak Isi 4)', 'e0ec18f7a18ef7bd.jpg', 'Pak', 70, 12000.00, 15000.00),
(102, 7, 1, 'Sabun Colek Wings Biru 450g', '77bc06d530c4bdfe.jpg', 'Pcs', 85, 6000.00, 7500.00),
(103, 8, 1, 'Kecap Manis ABC Refill 520ml', 'ec6c67bb37bcdca7.jpg', 'Pouch', 80, 18000.00, 21000.00),
(104, 8, 1, 'Saus Sambal Extra Pedas ABC 335ml', '882d5d9b27f4b1fa.webp', 'Botol', 75, 14000.00, 17000.00),
(105, 8, 1, 'Garam Dapur Kapal Beryodium 500g', 'a085f3345787688f.jpg', 'Bungkus', 120, 4000.00, 5500.00),
(106, 8, 1, 'Bumbu Racik Tempe Goreng Indofood (1 Renceng Isi 10)', '310b7530b9bf18d1.jpg', 'Renceng', 80, 15000.00, 18000.00),
(107, 8, 1, 'Bumbu Racik Sayur Asem Indofood (1 Renceng Isi 10)', 'cffe48f4d4db1806.webp', 'Renceng', 75, 15000.00, 18000.00),
(108, 8, 1, 'Saus Pedas Manis Del Monte 330ml', 'dae775d30c22f61e.jpg', 'Botol', 60, 12500.00, 15500.00),
(109, 8, 1, 'Kaldu Jamur Totole 200g', '02d9469255f5b0fe.jpg', 'Bungkus', 55, 16000.00, 19500.00),
(110, 9, 1, 'Indomie Kuah Ayam Bawang (1 Dus Isi 40)', 'bf956d77e18c3ac8.jpg', 'Dus', 45, 105000.00, 115000.00),
(111, 9, 1, 'Indomie Goreng Rendang (1 Dus Isi 40)', 'f30c7c3b935a2b65.jpg', 'Dus', 40, 110000.00, 120000.00),
(112, 9, 1, 'Mie Sedaap Kuah Kari Spesial (1 Dus Isi 40)', '17204d63b718155b.jpg', 'Dus', 35, 106000.00, 116000.00),
(113, 9, 1, 'Sarimi Isi 2 Goreng Kecap (1 Dus Isi 24)', 'cc7c62a5324e4158.webp', 'Dus', 30, 84000.00, 94000.00),
(114, 9, 1, 'Kopi ABC Susu (1 Renceng Isi 10)', '493b4dfee0ab456f.jpg', 'Renceng', 95, 13500.00, 16500.00),
(115, 9, 1, 'Kopi Torabika Gilus Mix (1 Renceng Isi 10)', '173c7fd40f5d34a4.webp', 'Renceng', 90, 11500.00, 14500.00),
(116, 9, 1, 'Kopi Nescafe Classic (1 Renceng Isi 10)', '3e2a14dc5753c0af.jpg', 'Renceng', 80, 14500.00, 17500.00),
(117, 9, 1, 'Teh Tubruk Cap Botol Hijau 40g (1 Pak Isi 10)', 'd913db94906fa05a.jpg', 'Pak', 60, 24000.00, 28000.00),
(118, 9, 1, 'Teh Gelas Cup 160ml (1 Dus Isi 24)', '63a885db3e17b70d.jpg', 'Dus', 50, 22000.00, 26000.00),
(119, 9, 1, 'Air Mineral Aqua Gelas 220ml (1 Dus Isi 48)', '93e910063729d750.jpg', 'Dus', 55, 32000.00, 38000.00),
(120, 9, 1, 'Minuman Isotonik Pocari Sweat 500ml (1 Dus Isi 24)', 'ba3e06f4037a2f09.jpg', 'Dus', 25, 148000.00, 16500.00),
(121, 9, 1, 'Wafer Tango Cokelat 110g', '39d9394b553efc5f.jpg', 'Bungkus', 75, 6500.00, 8500.00),
(122, 9, 1, 'Biskuit Malkist Roma Abon 135g', 'a5c87d71bfa98784.jpg', 'Bungkus', 80, 7000.00, 9000.00),
(123, 9, 1, 'Beng-Beng Wafer Cokelat (1 Box Isi 20)', '3acaa6d710481d3f.jpg', 'Kotak', 65, 33000.00, 38000.00),
(124, 7, 1, 'T-Shirt KDM', '2be480816878b8a1.jpg', '1pcs', 1, 10000.00, 20000.00);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(2, 'Beras & Biji-bijian'),
(3, 'Minyak Goreng & Mentega'),
(4, 'Gula & Pemanis'),
(5, 'Tepung & Bahan Kue'),
(6, 'Telur & Produk Susu'),
(7, 'Sabun & Kebersihan'),
(8, 'Bumbu Dapur & Saus'),
(9, 'Minuman & Mie Instan');

-- --------------------------------------------------------

--
-- Table structure for table `kurir`
--

CREATE TABLE `kurir` (
  `id_kurir` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `nama_kurir` varchar(100) NOT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kurir`
--

INSERT INTO `kurir` (`id_kurir`, `id_user`, `nama_kurir`, `no_telp`, `status`) VALUES
(1, 7, 'Kurir Demo', '081234567890', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `id_user`, `nama_pelanggan`, `no_telp`, `alamat`) VALUES
(6, 10, 'Pembeli Demo', '081200000000', 'Jl. Contoh No. 1, Karawang');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `kode_pesanan` varchar(30) DEFAULT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_kurir` int(11) DEFAULT NULL,
  `nama_penerima` varchar(100) DEFAULT NULL,
  `no_telp_penerima` varchar(20) DEFAULT NULL,
  `alamat_pengiriman` text DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` decimal(14,2) NOT NULL DEFAULT 0.00,
  `tanggal_pesanan` date NOT NULL,
  `status` enum('Pending','Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Pending',
  `status_kirim` enum('Menunggu','Diproses','Diantar','Selesai') NOT NULL DEFAULT 'Menunggu',
  `notifikasi_pengantaran` varchar(255) DEFAULT NULL,
  `no_resi` varchar(100) DEFAULT NULL,
  `kurir` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `kode_pesanan`, `id_pelanggan`, `id_barang`, `id_kurir`, `nama_penerima`, `no_telp_penerima`, `alamat_pengiriman`, `jumlah`, `total_harga`, `tanggal_pesanan`, `status`, `status_kirim`, `notifikasi_pengantaran`, `no_resi`, `kurir`) VALUES
(11, 'PSN-261210-A1B2C3D4', 6, 1, NULL, 'Pembeli Demo', '081200000000', 'Jl. Contoh No. 1, Karawang', 1, 75000.00, '2026-12-10', 'Pending', 'Menunggu', NULL, NULL, NULL),
(12, 'PSN-261210-E5F6A7B8', 6, 7, 1, 'Pembeli Demo', '081200000000', 'Jl. Contoh No. 1, Karawang', 2, 35000.00, '2026-12-10', 'Diproses', 'Diantar', 'Pesanan sedang diantar kurir.', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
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
  `metode` enum('transfer') NOT NULL DEFAULT 'transfer',
  `foto_bukti` varchar(255) DEFAULT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `status` enum('Menunggu','Diverifikasi','Ditolak') NOT NULL DEFAULT 'Menunggu',
  `catatan_admin` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `uq_pembayaran_pesanan` (`id_pesanan`),
  UNIQUE KEY `uq_pembayaran_kode` (`kode_pesanan`),
  KEY `fk_pembayaran_pesanan` (`id_pesanan`),
  KEY `fk_pembayaran_pelanggan` (`id_pelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `kode_pesanan`, `id_pelanggan`, `nama_pelanggan`, `no_telp`, `alamat`, `total_transfer`, `nama_bank`, `no_rekening`, `atas_nama`, `metode`, `foto_bukti`, `tanggal_bayar`, `status`, `catatan_admin`, `dibuat_pada`) VALUES
(1, 11, 'PSN-261210-A1B2C3D4', 6, 'Pembeli Demo', '081200000000', 'Jl. Contoh No. 1, Karawang', 75000.00, 'BRI', '123456789012345', 'CV Gudang Sembako', 'transfer', NULL, NULL, 'Menunggu', NULL, '2026-12-10 08:00:00'),
(2, 12, 'PSN-261210-E5F6A7B8', 6, 'Pembeli Demo', '081200000000', 'Jl. Contoh No. 1, Karawang', 35000.00, 'Mandiri', '9876543210', 'CV Gudang Sembako', 'transfer', NULL, NULL, 'Diverifikasi', NULL, '2026-12-10 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `no_telp`, `alamat`) VALUES
(1, 'Supplier Sembako Jaya', '081200000001', 'Karawang');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_keluar`
--

CREATE TABLE `transaksi_keluar` (
  `id_keluar` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal_keluar` date NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_masuk`
--

CREATE TABLE `transaksi_masuk` (
  `id_masuk` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi_masuk`
--

INSERT INTO `transaksi_masuk` (`id_masuk`, `id_barang`, `id_supplier`, `jumlah`, `tanggal_masuk`, `keterangan`) VALUES
(1, 1, 1, 10, '2026-12-08', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `role` enum('admin','pemilik','pembeli','kurir') NOT NULL DEFAULT 'pembeli',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `email`, `password`, `no_telepon`, `role`, `created_at`) VALUES
(1, 'Administrator', 'admin', 'admin@gudang.local', '$2b$12$WQf8KIzVON1xAuLVej2Bu.VmZIb/2BBfzHevd7hxGTn1tIniYPbzC', '', 'admin', '2026-11-28 04:07:23'),
(2, 'Pemilik Gudang', 'pemilik', 'pemilik@gudang.local', '$2b$12$alvUNmQ9LnsuBQlP/AACVOibq.TN/t.Tz/jIc/E5x0kriloiGLsK2', '', 'pemilik', '2026-11-28 04:07:23'),
(7, 'Kurir Demo', 'kurir', 'kurir@gudang.local', '$2y$10$0325HYLrT5DAPnd3qS7gmuXSgOCM.ofj3G0WB30Xb3L/cKfLYvSwu', '081234567890', 'kurir', '2026-12-09 08:56:58'),
(10, 'Pembeli Demo', 'pembeli', 'pembeli@gudang.local', '$2y$10$oLweOEgKZC5iTngukibJBO9W.XMfb6K6PIXSG75AzTnNgtdqUZ2gm', '081200000000', 'pembeli', '2026-12-10 08:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `fk_barang_kategori` (`id_kategori`),
  ADD KEY `fk_barang_supplier` (`id_supplier`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `kurir`
--
ALTER TABLE `kurir`
  ADD PRIMARY KEY (`id_kurir`),
  ADD UNIQUE KEY `uq_kurir_user` (`id_user`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `uq_pelanggan_user` (`id_user`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `idx_pesanan_kode` (`kode_pesanan`),
  ADD KEY `fk_pesanan_pelanggan` (`id_pelanggan`),
  ADD KEY `fk_pesanan_barang` (`id_barang`),
  ADD KEY `fk_pesanan_kurir` (`id_kurir`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Indexes for table `transaksi_keluar`
--
ALTER TABLE `transaksi_keluar`
  ADD PRIMARY KEY (`id_keluar`),
  ADD KEY `fk_keluar_barang` (`id_barang`),
  ADD KEY `fk_keluar_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `transaksi_masuk`
--
ALTER TABLE `transaksi_masuk`
  ADD PRIMARY KEY (`id_masuk`),
  ADD KEY `fk_masuk_barang` (`id_barang`),
  ADD KEY `fk_masuk_supplier` (`id_supplier`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `kurir`
--
ALTER TABLE `kurir`
  MODIFY `id_kurir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transaksi_keluar`
--
ALTER TABLE `transaksi_keluar`
  MODIFY `id_keluar` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaksi_masuk`
--
ALTER TABLE `transaksi_masuk`
  MODIFY `id_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`),
  ADD CONSTRAINT `fk_barang_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`);

--
-- Constraints for table `kurir`
--
ALTER TABLE `kurir`
  ADD CONSTRAINT `fk_kurir_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `fk_pelanggan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`),
  ADD CONSTRAINT `fk_pesanan_kurir` FOREIGN KEY (`id_kurir`) REFERENCES `kurir` (`id_kurir`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_pesanan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi_keluar`
--
ALTER TABLE `transaksi_keluar`
  ADD CONSTRAINT `fk_keluar_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`),
  ADD CONSTRAINT `fk_keluar_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE SET NULL;

--
-- Constraints for table `transaksi_masuk`
--
ALTER TABLE `transaksi_masuk`
  ADD CONSTRAINT `fk_masuk_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`),
  ADD CONSTRAINT `fk_masuk_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
