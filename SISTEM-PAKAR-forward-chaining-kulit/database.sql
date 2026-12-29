CREATE DATABASE IF NOT EXISTS db_pakar_kulit
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_pakar_kulit;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS aturan;
DROP TABLE IF EXISTS gejala;
DROP TABLE IF EXISTS penyakit;
DROP TABLE IF EXISTS admin_users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin: username = admin, password = admin123
INSERT INTO admin_users (username, password_hash, nama_lengkap) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Poliklinik Kulit');

CREATE TABLE penyakit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(120) NOT NULL,
  deskripsi TEXT NOT NULL,
  solusi TEXT NOT NULL
);

CREATE TABLE gejala (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(200) NOT NULL
);

CREATE TABLE aturan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  penyakit_id INT NOT NULL,
  gejala_id INT NOT NULL,
  UNIQUE KEY uq_rule (penyakit_id, gejala_id),
  FOREIGN KEY (penyakit_id) REFERENCES penyakit(id) ON DELETE CASCADE,
  FOREIGN KEY (gejala_id) REFERENCES gejala(id) ON DELETE CASCADE
);

INSERT INTO penyakit (kode, nama, deskripsi, solusi) VALUES
('P01', 'Tinea Corporis (Kurap)', 'Infeksi jamur superfisial pada kulit yang membentuk bercak melingkar bersisik.', 'Jaga area tetap kering, gunakan antijamur topikal sesuai anjuran dokter, hindari berbagi handuk.'),
('P02', 'Dermatitis Kontak', 'Peradangan kulit akibat paparan zat iritan atau alergen.', 'Hentikan kontak dengan pemicu, kompres dingin, konsultasi untuk kortikosteroid topikal.'),
('P03', 'Skabies (Kudis)', 'Infestasi tungau Sarcoptes scabiei yang memicu gatal hebat terutama malam hari.', 'Obati seluruh anggota keluarga serentak dengan skabisida sesuai resep dokter, cuci sprei air panas.');

INSERT INTO gejala (kode, nama) VALUES
('G01', 'Bercak kemerahan berbentuk cincin/lingkaran'),
('G02', 'Tepi bercak lebih menonjol dan bersisik'),
('G03', 'Gatal bertambah saat berkeringat'),
('G04', 'Kemerahan muncul setelah menyentuh bahan/zat tertentu'),
('G05', 'Kulit melepuh kecil atau kering mengelupas'),
('G06', 'Gatal sangat hebat terutama pada malam hari'),
('G07', 'Terdapat terowongan halus di sela jari atau pergelangan'),
('G08', 'Luka garukan menular ke anggota keluarga serumah');

INSERT INTO aturan (penyakit_id, gejala_id)
SELECT p.id, g.id
FROM penyakit p
JOIN gejala g ON (p.kode, g.kode) IN (
  ('P01', 'G01'), ('P01', 'G02'), ('P01', 'G03'),
  ('P02', 'G04'), ('P02', 'G05'),
  ('P03', 'G06'), ('P03', 'G07'), ('P03', 'G08')
);