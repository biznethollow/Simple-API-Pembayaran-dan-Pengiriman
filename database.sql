CREATE DATABASE IF NOT EXISTS toko_online;

USE toko_online;

CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(100) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    produk VARCHAR(150) NOT NULL,
    harga_produk INT NOT NULL,
    berat INT NOT NULL,
    tujuan_id VARCHAR(30) NOT NULL,
    tujuan_nama VARCHAR(255) NOT NULL,
    kurir VARCHAR(50) NOT NULL,
    layanan VARCHAR(100) NOT NULL,
    ongkir INT NOT NULL,
    total INT NOT NULL,
    snap_token TEXT,
    status_pembayaran VARCHAR(30) NOT NULL DEFAULT 'pending',
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
