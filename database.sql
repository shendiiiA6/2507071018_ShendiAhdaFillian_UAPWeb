-- SIM-EVENT : Sistem Manajemen Event & Pendaftaran Peserta
-- Import lewat phpMyAdmin atau: mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS db_uap_simevent
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE db_uap_simevent;

DROP TABLE IF EXISTS peserta_event;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT,
  nama VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE peserta_event (
  id INT NOT NULL AUTO_INCREMENT,
  kode_tiket VARCHAR(20) NOT NULL,
  nama_peserta VARCHAR(100) NOT NULL,
  instansi VARCHAR(100) NOT NULL,
  jumlah_tiket INT NOT NULL DEFAULT 1,
  jenis_peserta VARCHAR(30) NOT NULL,
  fasilitas VARCHAR(150) NOT NULL DEFAULT '',
  tanggal_daftar DATE NOT NULL,
  jam_sesi TIME NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun panitia contoh -> nama: admin | password: admin123
INSERT INTO users (nama, email, password) VALUES
('admin', 'admin@himakom.test', '$2y$10$UM4p7bzU/pTQ0S0MsL9QVeYHZ0QKUa.C5028bY0INOCXAy1rxIAnG');

INSERT INTO peserta_event
  (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi) VALUES
('EVT-REG-02', 'Aulia Rahmawati',  'Universitas Lampung',              1, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop',               '2026-11-24', '08:30:00'),
('EVT-VIP-01', 'Bagas Pramudya',   'Institut Teknologi Sumatera',      2, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop, Makan Siang',  '2026-11-25', '08:30:00'),
('EVT-REG-05', 'Citra Maharani',   'Universitas Teknokrat Indonesia',  1, 'Mahasiswa', 'Makan Siang',                                    '2026-11-25', '13:00:00'),
('EVT-REG-07', 'Dimas Anggoro',    'Umum / Instansi Lain',             3, 'Umum',      'Sertifikat Cetak, Makan Siang',                      '2026-11-26', '13:00:00'),
('EVT-VIP-03', 'Eka Putri Lestari','UIN Raden Intan Lampung',          1, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop, Makan Siang',  '2026-11-27', '08:30:00'),
('EVT-REG-11', 'Fajar Nugroho',    'Umum / Instansi Lain',             2, 'Umum',      '',                                               '2026-11-28', '13:00:00');
