CREATE DATABASE IF NOT EXISTS db_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_ecommerce;

CREATE TABLE IF NOT EXISTS categories (
  id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
  id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
  id INT(11) NOT NULL AUTO_INCREMENT,
  category_id INT(11) NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT DEFAULT NULL,
  price DECIMAL(12,2) DEFAULT NULL,
  stock INT(11) DEFAULT NULL,
  image VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(4) DEFAULT 1,
  created_at DATETIME DEFAULT NULL,
  PRIMARY KEY (id),
  KEY category_id (category_id),
  CONSTRAINT products_ibfk_1 FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
  id INT(11) NOT NULL AUTO_INCREMENT,
  customer_name VARCHAR(120) DEFAULT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  address TEXT DEFAULT NULL,
  total DECIMAL(12,2) DEFAULT NULL,
  status VARCHAR(50) DEFAULT NULL,
  created_at DATETIME DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_details (
  id INT(11) NOT NULL AUTO_INCREMENT,
  order_id INT(11) DEFAULT NULL,
  product_id INT(11) DEFAULT NULL,
  quantity INT(11) DEFAULT NULL,
  price DECIMAL(12,2) DEFAULT NULL,
  PRIMARY KEY (id),
  KEY order_id (order_id),
  KEY product_id (product_id),
  CONSTRAINT order_details_ibfk_1 FOREIGN KEY (order_id) REFERENCES orders(id),
  CONSTRAINT order_details_ibfk_2 FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO categories (id, name) VALUES
(1, 'Mesin Pemotong Rumput'),
(2, 'Hiasan Dinding dari Besi'),
(3, 'Sablon Kaos');

INSERT INTO admins (username, password_hash)
SELECT 'admin', '$2y$10$GGo.aGD70F7lWIWK/urAbuBcuq706lGxMSvQiCa12FeOEQrcoOyXO'
WHERE NOT EXISTS (SELECT 1 FROM admins WHERE username = 'admin');

INSERT INTO products (category_id, name, description, price, stock, image, is_active, created_at)
SELECT 1, 'Mesin Pemotong Rumput Mini', 'Mesin ringan untuk merawat halaman rumah dan taman.', 1250000, 10, 'mesin-pemotong-rumput.svg', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Mesin Pemotong Rumput Mini');

INSERT INTO products (category_id, name, description, price, stock, image, is_active, created_at)
SELECT 2, 'Hiasan Dinding Daun', 'Hiasan dinding besi dekoratif bergaya modern.', 275000, 15, 'hiasan-dinding-daun.svg', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Hiasan Dinding Daun');

INSERT INTO products (category_id, name, description, price, stock, image, is_active, created_at)
SELECT 3, 'Kaos Sablon Custom', 'Kaos berkualitas dengan sablon sesuai desain Anda.', 95000, 30, 'kaos-sablon-custom.svg', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Kaos Sablon Custom');

UPDATE products SET image = 'mesin-pemotong-rumput.svg' WHERE name = 'Mesin Pemotong Rumput Mini' AND (image IS NULL OR image = '');
UPDATE products SET image = 'hiasan-dinding-daun.svg' WHERE name = 'Hiasan Dinding Daun' AND (image IS NULL OR image = '');
UPDATE products SET image = 'kaos-sablon-custom.svg' WHERE name = 'Kaos Sablon Custom' AND (image IS NULL OR image = '');
