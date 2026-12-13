CREATE DATABASE IF NOT EXISTS db_uap_simlab;
USE db_uap_simlab;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_alat VARCHAR(20) NOT NULL,
    nama_alat VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    jumlah INT NOT NULL,
    kondisi VARCHAR(30) NOT NULL,
    perlengkapan VARCHAR(150) DEFAULT '-',
    tanggal_pinjam DATE NOT NULL,
    jam_pinjam TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);