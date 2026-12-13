CREATE DATABASE IF NOT EXISTS db_bank_sampah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_bank_sampah;

CREATE TABLE IF NOT EXISTS nasabah (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_nasabah VARCHAR(30) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  alamat TEXT,
  no_hp VARCHAR(30),
  saldo DECIMAL(14,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS jenis_sampah (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_sampah VARCHAR(100) NOT NULL,
  kategori ENUM('Organik','Anorganik') NOT NULL,
  harga_per_kg DECIMAL(12,2) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_transaksi VARCHAR(40) NOT NULL UNIQUE,
  nasabah_id INT NOT NULL,
  jenis_sampah_id INT NOT NULL,
  berat_kg DECIMAL(10,2) NOT NULL,
  total DECIMAL(14,2) NOT NULL,
  jenis_transaksi ENUM('Setoran','Penarikan') NOT NULL DEFAULT 'Setoran',
  tanggal DATE NOT NULL,
  keterangan TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_trans_nasabah FOREIGN KEY (nasabah_id) REFERENCES nasabah(id),
  CONSTRAINT fk_trans_sampah FOREIGN KEY (jenis_sampah_id) REFERENCES jenis_sampah(id)
);

INSERT INTO jenis_sampah (nama_sampah,kategori,harga_per_kg) VALUES
('Botol Plastik','Anorganik',2500),('Kardus','Anorganik',1800),
('Kertas','Anorganik',1200),('Sisa Sayuran','Organik',500);
