USE smart_home_db;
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
