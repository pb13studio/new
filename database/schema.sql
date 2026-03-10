CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('super_admin','content_manager','editor','analyst') NOT NULL DEFAULT 'editor',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE stores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  website VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE coupons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  code VARCHAR(100) NOT NULL,
  description TEXT NULL,
  store_id INT NOT NULL,
  category_id INT NOT NULL,
  status ENUM('draft','scheduled','active','archived') NOT NULL DEFAULT 'draft',
  starts_at DATETIME NULL,
  ends_at DATETIME NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_coupon_store FOREIGN KEY (store_id) REFERENCES stores(id) ON DELETE CASCADE,
  CONSTRAINT fk_coupon_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

INSERT INTO stores (name, slug, website, created_at, updated_at)
VALUES ('Amazon', 'amazon', 'https://amazon.com', NOW(), NOW());

INSERT INTO categories (name, slug, created_at, updated_at)
VALUES ('Electronics', 'electronics', NOW(), NOW());

-- Password: Admin@123 (change immediately)
INSERT INTO users (name, email, password_hash, role, created_at, updated_at)
VALUES ('Admin', 'admin@example.com', '$2y$10$Q9xK1SCaavN6hCTkD6wwmOEQZf7iP/8vfS2Wf65fSPQ8HnYYT4LTa', 'super_admin', NOW(), NOW());
