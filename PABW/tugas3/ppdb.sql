CREATE DATABASE IF NOT EXISTS ppdb_online CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ppdb_online;

CREATE TABLE IF NOT EXISTS calon_siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(64) NOT NULL,
  alamat VARCHAR(255) NOT NULL,
  jenis_kelamin VARCHAR(16) NOT NULL,
  agama VARCHAR(16) NOT NULL,
  sekolah_asal VARCHAR(64) NOT NULL,
  no_hp VARCHAR(14) NOT NULL,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data contoh (fiktif)
INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal, no_hp) VALUES
('Andi Pratama', 'Majalengka', 'Laki-laki', 'Islam', 'SMP Negeri 1', '081234567890'),
('Sinta Dewi', 'Cirebon', 'Perempuan', 'Katolik', 'SMP Negeri 2', '081298765432');