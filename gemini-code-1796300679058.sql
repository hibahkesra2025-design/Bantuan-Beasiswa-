CREATE DATABASE IF NOT EXISTS db_beasiswa;
USE db_beasiswa;

CREATE TABLE pendaftar_beasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_registrasi VARCHAR(25) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    nim VARCHAR(30) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    semester VARCHAR(10) NOT NULL,
    ipk DECIMAL(3,2) NOT NULL,
    no_telepon VARCHAR(20) NOT NULL,
    nama_bank VARCHAR(50) NOT NULL,
    no_rekening VARCHAR(30) NOT NULL,
    file_khs VARCHAR(255) NOT NULL,
    file_aktif_kuliah VARCHAR(255) NOT NULL,
    file_ktp VARCHAR(255) NOT NULL,
    file_kk VARCHAR(255) NOT NULL,
    file_rekening VARCHAR(255) NOT NULL,
    file_ktm VARCHAR(255) NOT NULL,
    file_surat_beasiswa VARCHAR(255) NOT NULL,
    status_verifikasi ENUM('Menunggu Verifikasi', 'Diterima', 'Ditolak') DEFAULT 'Menunggu Verifikasi',
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);