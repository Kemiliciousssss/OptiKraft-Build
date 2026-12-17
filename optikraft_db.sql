CREATE DATABASE IF NOT EXISTS optikraft_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE optikraft_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Users Table (Customers & Admins)
CREATE TABLE users (
    user_id INT NOT NULL AUTO_INCREMENT,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    postcode VARCHAR(10) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    country VARCHAR(60) NOT NULL DEFAULT 'Malaysia',
    Date_of_Birth DATE DEFAULT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'customer',
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Products & Repair Services Table (stock_qty = available capacity)
CREATE TABLE products (
    product_id INT NOT NULL AUTO_INCREMENT,
    sku VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock_qty INT NOT NULL DEFAULT 10,
    image_url VARCHAR(255) DEFAULT 'OptiKraft-Logo.jpeg',
    PRIMARY KEY (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Customer Orders Table
CREATE TABLE orders (
    order_id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    phone VARCHAR(25) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    postcode VARCHAR(10) NOT NULL,
    state VARCHAR(60) NOT NULL,
    payment_method VARCHAR(60) NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    order_status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (order_id),
    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Order Line Items Table (Junction table for Orders <-> Products)
CREATE TABLE order_items (
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    PRIMARY KEY (order_id, product_id),
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id) REFERENCES products(product_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Pre-seeded Accounts (bcrypt hashes compatible with PHP password_verify)
-- Admin:    admin@optikraft.my    / Admin@1234
-- Customer: customer@optikraft.my / Customer@1234
INSERT INTO users (firstname, lastname, email, postcode, password, country, Date_of_Birth, role) VALUES
('Ikmil', 'Admin', 'admin@gmail.com', '57000', '$2y$10$o8wQt0JC.eJcAzIqgCUjouToOqL9bsarVVl/mH9IrzEv6fYe8mp8O', 'Malaysia', '2006-12-12', 'admin'),
('Ikmil', 'Harraz', 'Kemil123@gmail.com', '57000', '$2y$10$CaoS1mhyPnhttCl2v.HbTOj.gf1HkkIJ30bp8Ay13owHfQJZWte5.', 'Malaysia', '2004-12-18', 'customer');

-- Pre-seeded Products & Optical Repair Services
INSERT INTO products (sku, name, category, price, stock_qty, image_url) VALUES
('OK-CAM-01', 'OptiKraft X1 Mirrorless Body', 'Cameras', 6499.00, 8, 'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?auto=format&fit=crop&w=600&q=80'),
('OK-CAM-02', 'OptiKraft Pro Cinema Rig', 'Cameras', 7850.00, 5, 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=600&q=80'),
('OK-PRT-14', 'MK-IV 35mm CMOS Sensor Unit', 'OEM Parts', 1450.00, 15, 'https://i.ebayimg.com/images/g/ep8AAOSwtEZdDGCz/s-l1200.jpg'),
('OK-PRT-22', 'Carbon Shutter Blade Unit', 'OEM Parts', 420.00, 30, 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=600&q=80'),
('OK-PRT-31', 'CNC Titanium E-Mount Bayonet Ring', 'OEM Parts', 195.00, 18, 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=600&q=80'),
('OK-PRT-39', 'Mainboard LCD Flex Ribbon Cable', 'OEM Parts', 140.00, 50, 'Motherboard LCD.jpeg'),
('OK-LNS-01', 'KraftGlass 50mm f/1.2 Prime', 'Lenses', 3290.00, 6, 'https://images.unsplash.com/photo-1617005082133-548c4dd27f35?auto=format&fit=crop&w=600&q=80'),
('OK-LNS-02', 'KraftGlass 35mm f/1.4 Cine Lens', 'Lenses', 2890.00, 4, '35mm Lens.jpg'),
('OK-SRV-01', 'Cleanroom Sensor Calibration', 'Repair Service', 120.00, 12, 'Calibration Tool.jpg'),
('OK-SRV-05', 'Complete Mechanical Shutter Replacement', 'Repair Service', 650.00, 6, 'OptiKraft_Lab.jpeg'),
('OK-SRV-09', 'Ultrasonic Lens Fungus Removal', 'Repair Service', 380.00, 8, 'https://images.unsplash.com/photo-1617005082133-548c4dd27f35?auto=format&fit=crop&w=600&q=80');

-- Sample Orders so My Orders, Admin Orders, and Reports display data immediately
INSERT INTO orders (user_id, phone, address, city, postcode, state, payment_method, total_amount, order_status) VALUES
(2, '+60 12-345 6789', 'Kolej Kediaman UPNM, Kem Perdana Sungai Besi', 'Kuala Lumpur', '57000', 'W.P. Kuala Lumpur', 'FPX Online Banking', 6499.00, 'Completed'),
(2, '+60 12-345 6789', 'Kolej Kediaman UPNM, Kem Perdana Sungai Besi', 'Kuala Lumpur', '57000', 'W.P. Kuala Lumpur', 'Credit / Debit Card', 420.00, 'Processing');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1, 1, 1, 6499.00),
(2, 4, 1, 420.00);