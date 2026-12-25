-- Migrasi fitur pengantaran kurir (tanpa API peta/GPS)
-- Jalankan sekali pada database yang sudah berjalan.

-- 1. Tambah role 'kurir' pada tabel users
ALTER TABLE users
  MODIFY role ENUM('admin','pemilik','pembeli','kurir') NOT NULL DEFAULT 'pembeli';

-- 2. Tabel master kurir
CREATE TABLE IF NOT EXISTS kurir (
  id_kurir INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NULL,
  nama_kurir VARCHAR(100) NOT NULL,
  no_telp VARCHAR(20) DEFAULT NULL,
  status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  UNIQUE KEY uq_kurir_user (id_user),
  CONSTRAINT fk_kurir_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 3. Kolom kurir + status pengiriman pada pesanan
ALTER TABLE pesanan
  ADD COLUMN id_kurir INT NULL AFTER id_barang,
  ADD COLUMN status_kirim ENUM('Menunggu','Diproses','Diantar','Selesai') NOT NULL DEFAULT 'Menunggu' AFTER status,
  ADD CONSTRAINT fk_pesanan_kurir FOREIGN KEY (id_kurir) REFERENCES kurir(id_kurir) ON DELETE SET NULL;

-- 4. Akun contoh kurir (username: kurir, password: kurir12345)
INSERT IGNORE INTO users (nama, username, email, password, no_telepon, role) VALUES
('Kurir Demo', 'kurir', 'kurir@gudang.local', '$2y$10$0325HYLrT5DAPnd3qS7gmuXSgOCM.ofj3G0WB30Xb3L/cKfLYvSwu', '081234567890', 'kurir');

INSERT INTO kurir (id_user, nama_kurir, no_telp)
SELECT u.id_user, 'Kurir Demo', '081234567890'
FROM users u
WHERE u.username = 'kurir'
  AND NOT EXISTS (SELECT 1 FROM kurir k WHERE k.id_user = u.id_user);
