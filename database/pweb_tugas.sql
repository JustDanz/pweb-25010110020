-- database pweb_tugas
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL,
    user_email VARCHAR(100) NOT NULL UNIQUE,
    user_password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori (
    kategori_id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_name VARCHAR(50) NOT NULL UNIQUE,
    kategori_keterangan VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE produk (
    produk_id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT NOT NULL,
    produk_kode VARCHAR(10) NOT NULL UNIQUE,
    produk_name VARCHAR(100) NOT NULL,
    produk_harga INT UNSIGNED NOT NULL,
    produk_stok INT UNSIGNED NOT NULL DEFAULT 0,
    produk_kondisi ENUM('baru','bekas') NOT NULL DEFAULT 'baru',
    produk_deskripsi TEXT NULL,
    produk_gambar VARCHAR(100) NULL,
    produk_status TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori (kategori_id)
);

INSERT INTO users (user_name, user_email, user_password) VALUES
('Admin PWEB', 'admin@pweb.test', '$2y$10$Kx.7cTxfyKPZeCvrI/X.lerTOE2Ik/3JDuO3NW12UvZYdY3c3NoOm');

INSERT INTO kategori (kategori_name, kategori_keterangan) VALUES
('Smartphone', 'Ponsel pintar berbagai merek'),
('Laptop', 'Komputer jinjing untuk kerja dan belajar'),
('Aksesoris', 'Aksesori pelengkap perangkat'),
('Audio', 'Perangkat audio dan speaker');

INSERT INTO produk (kategori_id, produk_kode, produk_name, produk_harga, produk_stok, produk_kondisi, produk_deskripsi, produk_gambar, produk_status) VALUES
(1, 'PRD001', 'Samsung Galaxy A55', 4500000, 12, 'baru', '<p><b>Spesifikasi:</b></p><ul><li>RAM 8GB</li><li>Penyimpanan 256GB</li><li>Baterai 5000mAh</li></ul>', 'prod1.jpg', 1),
(1, 'PRD002', 'iPhone 13 Bekas', 8500000, 5, 'bekas', '<p><b>Kondisi:</b> mulus, minus lecet kecil.</p><ul><li>RAM 4GB</li><li>Penyimpanan 128GB</li></ul>', 'prod2.jpg', 1),
(1, 'PRD003', 'Xiaomi Redmi Note 13', 2800000, 20, 'baru', '<p>Smartphone entry-level dengan kamera 108MP.</p>', 'prod8.jpg', 0),
(2, 'PRD004', 'ASUS VivoBook 14', 7200000, 8, 'baru', '<p><b>Spesifikasi:</b></p><ul><li>Intel Core i5</li><li>RAM 8GB</li><li>SSD 512GB</li></ul>', 'prod3.jpg', 1),
(2, 'PRD005', 'Lenovo IdeaPad Slim 3', 6500000, 6, 'bekas', '<p>Laptop bekas, kondisi baik.</p>', 'prod9.jpg', 1),
(3, 'PRD006', 'Charger USB-C 65W', 250000, 50, 'baru', '<p>Charger cepat untuk laptop dan ponsel.</p>', 'prod4.jpg', 1),
(3, 'PRD007', 'Casing HP Universal', 45000, 100, 'baru', '<p>Casing silikon untuk berbagai ukuran ponsel.</p>', 'prod5.jpg', 1),
(3, 'PRD008', 'Mouse Wireless', 120000, 30, 'baru', '<p>Mouse nirkabel 2.4GHz.</p>', 'prod10.jpg', 0),
(4, 'PRD009', 'Speaker Bluetooth JBL', 950000, 15, 'baru', '<p><b>Fitur:</b></p><ul><li>Bass kuat</li><li>Baterai 12 jam</li></ul>', 'prod6.jpg', 1),
(4, 'PRD010', 'Earbuds TWS', 350000, 25, 'bekas', '<p>Earbuds nirkabel, kondisi baik.</p>', 'prod7.jpg', 1);

SET FOREIGN_KEY_CHECKS=1;
