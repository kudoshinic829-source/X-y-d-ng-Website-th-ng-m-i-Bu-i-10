CREATE DATABASE IF NOT EXISTS smart_home_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_home_db;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS product_images;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 phone VARCHAR(20) DEFAULT '',
 address VARCHAR(255) DEFAULT '',
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','staff','customer') NOT NULL DEFAULT 'customer',
 status ENUM('active','locked') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 slug VARCHAR(180) NOT NULL UNIQUE,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 category_id INT NOT NULL,
 sku VARCHAR(80) NOT NULL UNIQUE,
 name VARCHAR(200) NOT NULL,
 brand VARCHAR(120) DEFAULT '',
 description TEXT,
 price DECIMAL(12,2) NOT NULL,
 stock INT NOT NULL DEFAULT 0,
 sold_count INT NOT NULL DEFAULT 0,
 is_featured TINYINT(1) NOT NULL DEFAULT 0,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_products_category FOREIGN KEY(category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE product_images (
 id INT AUTO_INCREMENT PRIMARY KEY,
 product_id INT NOT NULL,
 file_name VARCHAR(255) NOT NULL,
 original_name VARCHAR(255) NOT NULL,
 alt_text VARCHAR(255) DEFAULT '',
 is_primary TINYINT(1) NOT NULL DEFAULT 0,
 sort_order INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_images_product FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE,
 INDEX idx_product_images(product_id,is_primary,sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users(name,email,password,role,status) VALUES
('Quản trị viên','admin@smarthome.local','$2y$12$JQczz/kb5rddiory2zxA8.N8p9IzIrL/4K6rH1OA5gxHdQ.Q.jY96','admin','active'),
('Nhân viên','staff@smarthome.local','$2y$12$eUyt151jRs1Kg0i6663I6.ywAwLnRNiN.Xyt/9zUHPRHckroS3P52','staff','active');

INSERT INTO categories(name,slug,status) VALUES
('Laptop','laptop','active'),('Máy tính PC','may-tinh-pc','active'),('Phụ kiện','phu-kien','active'),('Màn hình','man-hinh','active'),('Máy tính bảng','may-tinh-bang','active');

INSERT INTO products(category_id,sku,name,brand,description,price,stock,is_featured,status) VALUES
(1,'LAP-DELL-001','Dell Inspiron 15','Dell','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',15990000,12,1,'active'),
(1,'LAP-DELL-002','Dell Vostro 3520','Dell','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',16990000,8,1,'active'),
(1,'LAP-HP-001','HP 15s','HP','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',14990000,10,1,'active'),
(1,'LAP-LEN-001','Lenovo IdeaPad Slim 3','Lenovo','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',13990000,9,1,'active'),
(1,'LAP-ASUS-001','ASUS Vivobook 15','ASUS','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',15490000,7,1,'active'),
(2,'PC-GAME-001','PC Gaming Core i5','Build PC','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',18990000,5,0,'active'),
(2,'PC-GAME-002','PC Gaming Ryzen 5','Build PC','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',19990000,4,0,'active'),
(2,'PC-OFF-001','PC Văn phòng i3','Build PC','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',8990000,11,0,'active'),
(2,'PC-GAME-003','PC Gaming RTX 4060','Build PC','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',25990000,3,0,'active'),
(2,'PC-OFF-002','PC Văn phòng i5','Build PC','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',11990000,6,0,'active'),
(3,'ACC-MOU-001','Chuột Logitech M331','Logitech','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',399000,30,0,'active'),
(3,'ACC-KB-001','Bàn phím cơ RGB','Akko','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',990000,18,0,'active'),
(3,'ACC-HEAD-001','Tai nghe Gaming Havit','Havit','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',590000,22,0,'active'),
(3,'ACC-MOU-002','Chuột Gaming Logitech G102','Logitech','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',499000,25,0,'active'),
(3,'ACC-PAD-001','Lót chuột cỡ lớn','Generic','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',150000,40,0,'active'),
(4,'MON-001','Màn hình LG 24 inch','LG','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',2890000,13,0,'active'),
(4,'MON-002','Màn hình Dell 27 inch','Dell','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',5490000,7,0,'active'),
(4,'MON-003','Màn hình MSI Gaming 165Hz','MSI','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',4990000,6,0,'active'),
(5,'TAB-001','Máy tính bảng TabOne 10','TabOne','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',3990000,9,0,'active'),
(5,'TAB-002','Máy tính bảng Android 11 inch','Generic','Sản phẩm mẫu phục vụ thực hành quản lý cửa hàng.',5290000,5,0,'active');

-- BUOI 7: KHUYEN MAI VA TINH TIEN O MAY CHU
CREATE TABLE IF NOT EXISTS coupons (
 id INT AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(50) NOT NULL UNIQUE,
 type ENUM('percent','fixed') NOT NULL,
 value DECIMAL(12,2) NOT NULL,
 min_order DECIMAL(12,2) NOT NULL DEFAULT 0,
 max_discount DECIMAL(12,2) NULL,
 start_date DATE NOT NULL,
 end_date DATE NOT NULL,
 usage_limit INT NOT NULL DEFAULT 0,
 used_count INT NOT NULL DEFAULT 0,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO coupons (code,type,value,min_order,max_discount,start_date,end_date,usage_limit,used_count,status) VALUES
('SALE10','percent',10,200000,50000,'2026-01-01','2026-12-31',0,0,'active'),
('GIAM50K','fixed',50000,300000,NULL,'2026-01-01','2026-12-31',100,0,'active'),
('HETHAN2025','percent',20,0,NULL,'2025-01-01','2025-12-31',0,0,'active'),
('HETLUOT','fixed',20000,0,NULL,'2026-01-01','2026-12-31',5,5,'active');

CREATE TABLE IF NOT EXISTS orders (
 id INT AUTO_INCREMENT PRIMARY KEY, code VARCHAR(20) NOT NULL UNIQUE, user_id INT NOT NULL,
 receiver_name VARCHAR(150) NOT NULL, phone VARCHAR(20) NOT NULL, address VARCHAR(255) NOT NULL,
 shipping_method ENUM('standard','express') NOT NULL DEFAULT 'standard', shipping_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
 subtotal DECIMAL(12,2) NOT NULL, discount DECIMAL(12,2) NOT NULL DEFAULT 0, total DECIMAL(12,2) NOT NULL,
 coupon_id INT NULL, payment_method VARCHAR(20) NOT NULL DEFAULT 'cod',
 status ENUM('PENDING','CONFIRMED','SHIPPING','DELIVERED','CANCELLED') NOT NULL DEFAULT 'PENDING',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id),
 FOREIGN KEY(coupon_id) REFERENCES coupons(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS order_items (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NOT NULL,
 product_name VARCHAR(255) NOT NULL, price DECIMAL(12,2) NOT NULL, quantity INT NOT NULL,
 line_total DECIMAL(12,2) NOT NULL, FOREIGN KEY(order_id) REFERENCES orders(id),
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BUOI 9: QUAN LY DON HANG, THANH TOAN VA GIAO HANG
ALTER TABLE orders
 ADD COLUMN payment_status ENUM('UNPAID','PAID','REFUNDED') NOT NULL DEFAULT 'UNPAID' AFTER payment_method,
 ADD COLUMN shipping_carrier VARCHAR(100) NULL AFTER payment_status,
 ADD COLUMN tracking_code VARCHAR(100) NULL AFTER shipping_carrier;

CREATE TABLE payments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT NOT NULL,
 method VARCHAR(20) NOT NULL,
 amount DECIMAL(12,2) NOT NULL,
 transaction_ref VARCHAR(100) NOT NULL UNIQUE,
 status ENUM('success','failed') NOT NULL,
 paid_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(order_id) REFERENCES orders(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_status_logs (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT NOT NULL,
 old_status VARCHAR(20) NOT NULL,
 new_status VARCHAR(20) NOT NULL,
 changed_by INT NULL,
 note VARCHAR(255) NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(order_id) REFERENCES orders(id),
 FOREIGN KEY(changed_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- BUOI 10: REVIEWS
CREATE TABLE IF NOT EXISTS reviews (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 product_id INT NOT NULL,
 rating TINYINT NOT NULL,
 comment TEXT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
 UNIQUE KEY uniq_user_product (user_id,product_id),
 CONSTRAINT fk_reviews_user FOREIGN KEY (user_id) REFERENCES users(id),
 CONSTRAINT fk_reviews_product FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
