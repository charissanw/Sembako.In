-- Migrasi untuk database db_gudang_sembako yang SUDAH ADA
-- 1) Hubungkan akun pembeli (users) dengan data pelanggan
-- 2) Tambah akun admin & pemilik jika belum ada
USE db_gudang_sembako;

ALTER TABLE pelanggan
  ADD COLUMN id_user INT NULL AFTER id_pelanggan,
  ADD UNIQUE KEY uq_pelanggan_user (id_user),
  ADD CONSTRAINT fk_pelanggan_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE;

-- admin / admin12345  dan  pemilik / pemilik12345  (GANTI setelah login pertama)
INSERT IGNORE INTO users (nama, username, email, password, no_telepon, role) VALUES
('Administrator', 'admin',   'admin@gudang.local',   '$2b$12$WQf8KIzVON1xAuLVej2Bu.VmZIb/2BBfzHevd7hxGTn1tIniYPbzC', '', 'admin'),
('Pemilik Gudang','pemilik', 'pemilik@gudang.local', '$2b$12$alvUNmQ9LnsuBQlP/AACVOibq.TN/t.Tz/jIc/E5x0kriloiGLsK2', '', 'pemilik');
