CREATE DATABASE IF NOT EXISTS aroma_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aroma_shop;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  role ENUM('buyer','manager','admin') NOT NULL DEFAULT 'buyer',
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  INDEX users_role_index (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  parent_id BIGINT UNSIGNED NULL,
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  description TEXT NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT categories_parent_id_foreign FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL,
  INDEX categories_is_active_index (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  external_id VARCHAR(100) NULL UNIQUE,
  category_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  botanical_name VARCHAR(255) NULL,
  description TEXT NULL,
  extraction_method VARCHAR(150) NULL,
  country_of_origin VARCHAR(150) NULL,
  volume_ml DECIMAL(8,2) NOT NULL DEFAULT 0,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  stock_quantity INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  last_synced_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT products_category_id_foreign FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
  INDEX products_category_active_stock_index (category_id, is_active, stock_quantity),
  INDEX products_stock_quantity_index (stock_quantity),
  INDEX products_is_active_index (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_images (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id BIGINT UNSIGNED NOT NULL,
  path VARCHAR(255) NOT NULL,
  alt VARCHAR(255) NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  is_main BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT product_images_product_id_foreign FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_attributes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(255) NOT NULL,
  value TEXT NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT product_attributes_product_id_foreign FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE carts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  session_id VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT carts_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX carts_session_id_index (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cart_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cart_id BIGINT UNSIGNED NOT NULL,
  product_id BIGINT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT cart_items_cart_id_foreign FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
  CONSTRAINT cart_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  UNIQUE KEY cart_items_cart_product_unique (cart_id, product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE orders (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'new',
  total_amount DECIMAL(10,2) NOT NULL,
  customer_name VARCHAR(255) NOT NULL,
  customer_phone VARCHAR(30) NOT NULL,
  customer_email VARCHAR(255) NULL,
  delivery_address TEXT NULL,
  comment TEXT NULL,
  one_c_order_id VARCHAR(100) NULL,
  sync_status VARCHAR(30) NOT NULL DEFAULT 'pending',
  synced_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT orders_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX orders_status_index (status),
  INDEX orders_sync_status_index (sync_status),
  INDEX orders_one_c_order_id_index (one_c_order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  product_id BIGINT UNSIGNED NOT NULL,
  product_name_snapshot VARCHAR(255) NOT NULL,
  price_snapshot DECIMAL(10,2) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT order_items_order_id_foreign FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT order_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE integration_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  direction VARCHAR(20) NOT NULL,
  entity_type VARCHAR(50) NOT NULL,
  entity_id BIGINT UNSIGNED NULL,
  external_id VARCHAR(100) NULL,
  status VARCHAR(30) NOT NULL,
  request_payload JSON NULL,
  response_payload JSON NULL,
  error_message TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX integration_logs_direction_index (direction),
  INDEX integration_logs_entity_type_status_index (entity_type, status),
  INDEX integration_logs_external_id_index (external_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE stocks_history (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id BIGINT UNSIGNED NOT NULL,
  external_id VARCHAR(100) NULL,
  old_quantity INT NOT NULL DEFAULT 0,
  new_quantity INT NOT NULL DEFAULT 0,
  source VARCHAR(50) NOT NULL DEFAULT 'site',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT stocks_history_product_id_foreign FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  INDEX stocks_history_external_id_index (external_id),
  INDEX stocks_history_source_index (source)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (name,email,phone,role,password,created_at,updated_at) VALUES
('Администратор','admin@example.com','+7 999 000-00-01','admin','$2y$12$replace_with_laravel_hash',NOW(),NOW()),
('Менеджер','manager@example.com','+7 999 000-00-02','manager','$2y$12$replace_with_laravel_hash',NOW(),NOW()),
('Покупатель','buyer@example.com','+7 999 000-00-03','buyer','$2y$12$replace_with_laravel_hash',NOW(),NOW());

INSERT INTO categories (id,name,slug,description,is_active,created_at,updated_at) VALUES
(1,'Эфирные масла','essential-oils','Натуральные эфирные масла для ароматерапии и косметического применения.',1,NOW(),NOW()),
(2,'Базовые масла','base-oils','Базовые масла для массажа, ухода и смешивания с эфирными маслами.',1,NOW(),NOW()),
(3,'Аксессуары','accessories','Аромалампы, флаконы, пипетки и сопутствующие товары.',1,NOW(),NOW());

INSERT INTO products (category_id,external_id,name,slug,botanical_name,description,extraction_method,country_of_origin,volume_ml,price,stock_quantity,is_active,last_synced_at,created_at,updated_at) VALUES
(1,'1C-EO-LAV-10','Эфирное масло лаванды 10 мл','efirnoe-maslo-lavandy-10-ml','Lavandula angustifolia','Мягкое цветочное масло для расслабляющей ароматерапии, ухода за кожей и ароматизации пространства.','Паровая дистилляция','Франция',10,520,18,1,NOW(),NOW(),NOW()),
(1,'1C-EO-TEA-10','Эфирное масло чайного дерева 10 мл','efirnoe-maslo-chainogo-dereva-10-ml','Melaleuca alternifolia','Свежий травяной аромат, часто используется в уходовых смесях и для ароматизации воздуха.','Паровая дистилляция','Австралия',10,480,21,1,NOW(),NOW(),NOW()),
(1,'1C-EO-ORG-10','Эфирное масло апельсина 10 мл','efirnoe-maslo-apelsina-10-ml','Citrus sinensis','Яркий цитрусовый аромат для создания бодрящей атмосферы и ароматических композиций.','Холодный отжим','Италия',10,350,35,1,NOW(),NOW(),NOW()),
(2,'1C-BO-JOJ-50','Масло жожоба 50 мл','maslo-zhozhoba-50-ml','Simmondsia chinensis','Базовое масло для ухода за кожей и волосами, подходит для смешивания с эфирными маслами.','Холодный отжим','Аргентина',50,690,14,1,NOW(),NOW(),NOW()),
(3,'1C-ACC-DIFF-01','Керамическая аромалампа','keramicheskaya-aromalampa',NULL,'Компактная аромалампа для использования с эфирными маслами в домашних условиях.',NULL,'Россия',0,850,9,1,NOW(),NOW(),NOW());
