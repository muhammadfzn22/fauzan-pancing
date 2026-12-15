CREATE DATABASE IF NOT EXISTS fauzan_pancing CHARACTER SET utf8mb4;
USE fauzan_pancing;
CREATE TABLE IF NOT EXISTS admin(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL);
CREATE TABLE IF NOT EXISTS produk(id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, kategori VARCHAR(30) NOT NULL, harga INT NOT NULL, stok INT NOT NULL DEFAULT 0, deskripsi TEXT, gambar VARCHAR(80), dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO admin(username,password) VALUES('admin','$2b$10$M1BYUM6IeVtO4IZuzPgR5.OoTTzp6bP7My3UekCxAORX5JADaOzm6');
INSERT INTO produk(nama,kategori,harga,stok,deskripsi) VALUES
('Joran Carbon 2.1m','Joran',185000,10,'Joran carbon ringan, cocok untuk mancing galatama dan harian.'),
('Reel Spinning 3000','Reel',220000,7,'Reel spinning 5+1 bearing, drag halus.'),
('Kail Premium Isi 20','Kail & Senar',15000,50,'Kail tajam anti karat.');
