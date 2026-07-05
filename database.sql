CREATE DATABASE IF NOT EXISTS mobile_service_pos CHARACTER SET utf8mb4;
USE mobile_service_pos;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) DEFAULT '',
  role ENUM('admin','technician','cashier') DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO users (username,password,full_name,role) VALUES ('admin','admin123','Administrator','admin');

CREATE TABLE customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(150) DEFAULT '',
  address VARCHAR(255) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE suppliers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  phone VARCHAR(30) DEFAULT '',
  address VARCHAR(255) DEFAULT '',
  due_amount DECIMAL(10,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('accessories','parts') NOT NULL,
  name VARCHAR(100) NOT NULL
);
INSERT INTO categories (type,name) VALUES
('accessories','Charger'),('accessories','Headphone'),('accessories','Back Cover'),
('accessories','Power Bank'),('accessories','Cable'),('accessories','Bluetooth Speaker'),
('parts','Display'),('parts','Battery'),('parts','Speaker'),('parts','Charging Port'),('parts','Camera'),('parts','Other');

CREATE TABLE accessories_stock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT DEFAULT 0,
  model VARCHAR(150) NOT NULL,
  quantity INT DEFAULT 0,
  purchase_price DECIMAL(10,2) DEFAULT 0,
  sale_price DECIMAL(10,2) DEFAULT 0,
  reorder_level INT DEFAULT 5,
  supplier_id INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE parts_stock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT DEFAULT 0,
  model VARCHAR(150) NOT NULL,
  quantity INT DEFAULT 0,
  purchase_price DECIMAL(10,2) DEFAULT 0,
  sale_price DECIMAL(10,2) DEFAULT 0,
  reorder_level INT DEFAULT 5,
  supplier_id INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE mobile_stock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  phone_type ENUM('button','smartphone') DEFAULT 'smartphone',
  brand VARCHAR(100) NOT NULL,
  model VARCHAR(150) NOT NULL,
  imei VARCHAR(50) DEFAULT '',
  quantity INT DEFAULT 0,
  purchase_price DECIMAL(10,2) DEFAULT 0,
  sale_price DECIMAL(10,2) DEFAULT 0,
  reorder_level INT DEFAULT 2,
  supplier_id INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE purchase_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  supplier_id INT DEFAULT 0,
  source VARCHAR(30) NOT NULL,
  item_name VARCHAR(200) NOT NULL,
  quantity INT DEFAULT 1,
  unit_price DECIMAL(10,2) DEFAULT 0,
  total_amount DECIMAL(10,2) DEFAULT 0,
  paid_amount DECIMAL(10,2) DEFAULT 0,
  due_amount DECIMAL(10,2) DEFAULT 0,
  purchase_date DATE NOT NULL,
  note VARCHAR(255) DEFAULT '',
  created_by VARCHAR(100) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE sale_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  source VARCHAR(30) NOT NULL,
  stock_id INT DEFAULT 0,
  item_name VARCHAR(200) NOT NULL,
  quantity INT DEFAULT 1,
  unit_price DECIMAL(10,2) DEFAULT 0,
  total_amount DECIMAL(10,2) DEFAULT 0,
  discount DECIMAL(10,2) DEFAULT 0,
  paid_amount DECIMAL(10,2) DEFAULT 0,
  due_amount DECIMAL(10,2) DEFAULT 0,
  customer_name VARCHAR(150) DEFAULT '',
  customer_phone VARCHAR(30) DEFAULT '',
  sale_date DATE NOT NULL,
  created_by VARCHAR(100) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  device_model VARCHAR(150) NOT NULL,
  imei VARCHAR(50) DEFAULT '',
  problem_description TEXT,
  parts_used TEXT,
  parts_cost DECIMAL(10,2) DEFAULT 0,
  labor_cost DECIMAL(10,2) DEFAULT 0,
  discount DECIMAL(10,2) DEFAULT 0,
  final_cost DECIMAL(10,2) DEFAULT 0,
  paid_amount DECIMAL(10,2) DEFAULT 0,
  due_amount DECIMAL(10,2) DEFAULT 0,
  status ENUM('received','diagnosing','repairing','ready','delivered') DEFAULT 'received',
  warranty_days INT DEFAULT 0,
  technician VARCHAR(100) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('purchase','sale','expense') NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  party_name VARCHAR(150) DEFAULT '',
  note VARCHAR(255) DEFAULT '',
  ref_type VARCHAR(30) DEFAULT '',
  ref_id INT DEFAULT 0,
  payment_date DATE NOT NULL,
  created_by VARCHAR(100) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(50) UNIQUE NOT NULL,
  setting_value VARCHAR(255) DEFAULT ''
);
INSERT INTO settings (setting_key,setting_value) VALUES
('shop_name','Mobile Service POS'),('shop_address',''),('shop_phone',''),
('currency_symbol','৳'),('print_type','a4');