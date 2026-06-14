-- ==========================================================
-- Skema Database WMS TikTok Shop - Area Sukabumi
-- ==========================================================
-- Dibuat untuk MySQL / MariaDB (XAMPP)
-- Gunakan Engine InnoDB untuk mendukung Relasi (Foreign Key)

CREATE DATABASE IF NOT EXISTS wms_sukabumi;
USE wms_sukabumi;

-- 1. Tabel Users (Untuk Login Admin/Staf Gudang)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Akan menyimpan hash password bcrypt
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default admin (Password: admin123)
-- Hash di bawah ini adalah hasil password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO users (username, password, role) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');


-- 2. Tabel Locations (Manajemen Lokasi Rak / Bin Location)
CREATE TABLE locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rack_code VARCHAR(20) NOT NULL UNIQUE, -- Contoh: RAK-A1, RAK-B2
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO locations (rack_code, description) VALUES 
('RAK-A1', 'Rak Kosmetik Viral Depan'),
('RAK-B1', 'Rak Pakaian Promo'),
('RAK-C1', 'Rak Aksesoris HP');


-- 3. Tabel Products (Manajemen Produk TikTok)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    location_id INT, -- Relasi ke tabel locations
    is_viral BOOLEAN DEFAULT FALSE, -- Flag untuk menampilkan di dashboard "Produk Paling Viral"
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO products (sku, name, price, stock, location_id, is_viral) VALUES 
('TK-KSM-01', 'Skincare Glowing Set Sukabumi', 150000.00, 150, 1, TRUE),
('TK-FSH-01', 'Kaos Oversize Estetik', 75000.00, 50, 2, TRUE),
('TK-ACC-01', 'Tripod Ringlight HP', 45000.00, 80, 3, FALSE);


-- 4. Tabel Orders (Manifest Pesanan)
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(100) NOT NULL UNIQUE, -- Nomor Pesanan TikTok
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20),
    customer_address TEXT NOT NULL,
    shipping_provider ENUM('J&T', 'JNE', 'Sicepat', 'Kurir Lokal Sukabumi', 'COD Sukabumi') NOT NULL,
    status ENUM('Pending', 'Dipacking', 'Dikirim', 'Selesai') DEFAULT 'Pending',
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- 5. Tabel Order Items (Detail Barang dalam 1 Pesanan)
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL, -- Menyimpan harga saat dibeli
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Catatan Logika Picking & Packing:
-- Saat staf mengubah status order dari 'Pending' ke 'Dipacking' di UI, 
-- sistem (melalui action PHP) akan melakukan UPDATE stock pada tabel products:
-- UPDATE products SET stock = stock - {quantity} WHERE id = {product_id}