CREATE DATABASE IF NOT EXISTS mobile_service CHARACTER SET utf8mb4;
USE mobile_service;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) DEFAULT '',
  role ENUM('admin','technician','cashier') DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT IGNORE INTO users (username,password,full_name,role) VALUES ('admin','admin123','Administrator','admin');

CREATE TABLE IF NOT EXISTS accessories_stock (
  id INT AUTO_INCREMENT PRIMARY KEY, model VARCHAR(150) NOT NULL, quantity INT DEFAULT 0,
  purchase_price DECIMAL(10,2) DEFAULT 0, sale_price DECIMAL(10,2) DEFAULT 0,
  reorder_level INT DEFAULT 5, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS parts_stock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category ENUM('display','battery','speaker','charging_port','camera','other') DEFAULT 'other',
  model VARCHAR(150) NOT NULL, quantity INT DEFAULT 0,
  purchase_price DECIMAL(10,2) DEFAULT 0, sale_price DECIMAL(10,2) DEFAULT 0,
  reorder_level INT DEFAULT 5, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS mobile_stock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  phone_type ENUM('button','smartphone') DEFAULT 'smartphone',
  brand VARCHAR(100) NOT NULL, model VARCHAR(150) NOT NULL, imei VARCHAR(50) DEFAULT '',
  quantity INT DEFAULT 0, purchase_price DECIMAL(10,2) DEFAULT 0, sale_price DECIMAL(10,2) DEFAULT 0,
  reorder_level INT DEFAULT 2, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, phone VARCHAR(30) NOT NULL,
  email VARCHAR(150) DEFAULT '', address VARCHAR(255) DEFAULT '', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS suppliers (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, phone VARCHAR(30) DEFAULT '',
  email VARCHAR(150) DEFAULT '', address VARCHAR(255) DEFAULT '', due_amount DECIMAL(10,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS jobs (
  id INT AUTO_INCREMENT PRIMARY KEY, customer_id INT NOT NULL, device_model VARCHAR(150) NOT NULL,
  imei VARCHAR(50) DEFAULT '', problem_description TEXT, parts_used VARCHAR(255) DEFAULT '',
  status ENUM('received','diagnosing','repairing','ready','delivered') DEFAULT 'received',
  estimated_cost DECIMAL(10,2) DEFAULT 0, final_cost DECIMAL(10,2) DEFAULT 0, warranty_days INT DEFAULT 0,
  technician VARCHAR(100) DEFAULT '', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Unified ledger: purchase rows auto-created when stock is added, sale rows auto-created when stock is sold
CREATE TABLE IF NOT EXISTS transactions (
  id INT AUTO_INCREMENT PRIMARY KEY, type ENUM('purchase','sale','expense') NOT NULL,
  item_source VARCHAR(50) DEFAULT 'other', item_name VARCHAR(150) NOT NULL, quantity INT DEFAULT 1,
  amount DECIMAL(10,2) NOT NULL, note VARCHAR(255) DEFAULT '', txn_date DATE NOT NULL,
  customer_name VARCHAR(150) DEFAULT '', customer_phone VARCHAR(30) DEFAULT '',
  created_by_name VARCHAR(100) DEFAULT '', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(50) UNIQUE NOT NULL,
  setting_value VARCHAR(255) DEFAULT ''
);
INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
('shop_name', 'Mobile Service POS'),('shop_address', ''),('shop_phone', ''),
('currency_symbol', '৳'),('print_type', 'a4');