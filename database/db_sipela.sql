-- =====================================================================
-- database/db_sipela.sql
-- Skrip basis data SIPELA (Sistem Informasi Pendaftaran Pelatihan)
-- Modul Pelatihan Junior Web Programmer - Bab 5 (J.620100.004.02)
-- Jalankan melalui phpMyAdmin (tab SQL atau Import) atau:
--   mysql -u root < database/db_sipela.sql
-- Catatan: skrip menghapus basis data lama agar dapat dijalankan berulang.
-- =====================================================================

DROP DATABASE IF EXISTS db_sipela;
CREATE DATABASE IF NOT EXISTS db_sipela
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_sipela;

CREATE TABLE pelatihan (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama      VARCHAR(100) NOT NULL,
  kategori  VARCHAR(50)  NOT NULL,
  durasi    TINYINT UNSIGNED NOT NULL,
  biaya     DECIMAL(12,2) NOT NULL DEFAULT 0
);

CREATE TABLE pendaftar (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode          CHAR(12)     NOT NULL UNIQUE,
  nama          VARCHAR(100) NOT NULL,
  email         VARCHAR(100) NOT NULL,
  wa            VARCHAR(15)  NOT NULL,
  id_pelatihan  INT UNSIGNED NOT NULL,
  status        ENUM('Menunggu','Lunas','Batal') NOT NULL DEFAULT 'Menunggu',
  dibuat_pada   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pendaftar_pelatihan
    FOREIGN KEY (id_pelatihan) REFERENCES pelatihan(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE admin (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username  VARCHAR(50)  NOT NULL UNIQUE,
  password  VARCHAR(255) NOT NULL
);

-- Data awal pelatihan (sesuai modul subbab 5.8)
INSERT INTO pelatihan (nama, kategori, durasi, biaya) VALUES
('Junior Web Programmer', 'Pemrograman', 2, 2500000),
('Junior Network Administrator', 'Jaringan', 3, 3000000),
('Desainer Grafis Muda', 'Desain', 2, 2000000);

-- Tambahan data pelatihan (Praktik Terbimbing 5.9: minimal enam pelatihan)
INSERT INTO pelatihan (nama, kategori, durasi, biaya) VALUES
('Programmer Basis Data', 'Pemrograman', 3, 3500000),
('Teknisi Jaringan Nirkabel', 'Jaringan', 2, 2750000),
('Desainer UI/UX Muda', 'Desain', 3, 3250000);

-- Akun admin uji (Praktik Terbimbing 5.9 nomor 4)
-- username: admin | password: admin123
-- Hash dibuat dengan: echo password_hash('admin123', PASSWORD_DEFAULT);
INSERT INTO admin (username, password) VALUES
('admin', '$2y$10$g4dbYAX8aFFrIwP4dscT2On6s5UZVBLB2OZWIRVlZtND.d2pX.cCu');

-- Contoh data pendaftar agar dasbor admin tidak kosong saat uji coba
INSERT INTO pendaftar (kode, nama, email, wa, id_pelatihan, status) VALUES
('SPL-1A2B3C4D', 'Siti Aminah', 'siti.aminah@contoh.com', '081234567801', 1, 'Lunas'),
('SPL-5E6F7A8B', 'Budi Santoso', 'budi.santoso@contoh.com', '081234567802', 2, 'Menunggu'),
('SPL-9C0D1E2F', 'Rina Wulandari', 'rina.w@contoh.com', '081234567803', 1, 'Menunggu'),
('SPL-3A4B5C6D', 'Andi Pratama', 'andi.pratama@contoh.com', '081234567804', 3, 'Batal');
