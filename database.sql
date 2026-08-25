-- ==========================================================
-- SKEMA DATABASE SISTEM INFORMASI AKADEMIK (SIAKAD) SEDERHANA
-- ==========================================================

CREATE DATABASE IF NOT EXISTS siakad CHARACTER SET utf8mb4;
USE siakad;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','dosen','mahasiswa') NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE dosen (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  nidn VARCHAR(30) UNIQUE NOT NULL,
  prodi VARCHAR(100),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE mahasiswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  nim VARCHAR(30) UNIQUE NOT NULL,
  prodi VARCHAR(100),
  angkatan VARCHAR(10),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE mata_kuliah (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_mk VARCHAR(20) UNIQUE NOT NULL,
  nama_mk VARCHAR(150) NOT NULL,
  sks INT NOT NULL,
  semester INT NOT NULL,
  dosen_id INT,
  FOREIGN KEY (dosen_id) REFERENCES dosen(id) ON DELETE SET NULL
);

CREATE TABLE krs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  mahasiswa_id INT NOT NULL,
  mata_kuliah_id INT NOT NULL,
  tahun_akademik VARCHAR(10) NOT NULL,
  semester_ganjil_genap ENUM('Ganjil','Genap') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id) ON DELETE CASCADE,
  FOREIGN KEY (mata_kuliah_id) REFERENCES mata_kuliah(id) ON DELETE CASCADE,
  UNIQUE KEY unik_krs (mahasiswa_id, mata_kuliah_id, tahun_akademik, semester_ganjil_genap)
);

CREATE TABLE nilai (
  id INT AUTO_INCREMENT PRIMARY KEY,
  krs_id INT NOT NULL UNIQUE,
  nilai_angka DECIMAL(5,2),
  nilai_huruf CHAR(2),
  bobot DECIMAL(3,2),
  FOREIGN KEY (krs_id) REFERENCES krs(id) ON DELETE CASCADE
);
