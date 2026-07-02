CREATE DATABASE IF NOT EXISTS mobile_service CHARACTER SET utf8mb4;
USE mobile_service;

CREATE TABLE lcd_stock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  model VARCHAR(150) NOT NULL,
  quantity INT DEFAULT 0,
  purchase_price DECIMAL(10,2) DEFAULT 0,
  sale_price DECIMAL(10,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE backcover_stock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  model VARCHAR(150) NOT NULL,
  quantity INT DEFAULT 0,
  purchase_price DECIMAL(10,2) DEFAULT 0,
  sale_price DECIMAL(10,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE accessories_stock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  model VARCHAR(150) NOT NULL,
  quantity INT DEFAULT 0,
  purchase_price DECIMAL(10,2) DEFAULT 0,
  sale_price DECIMAL(10,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('purchase','sale','expense') NOT NULL,
  item_source VARCHAR(50) DEFAULT 'other',
  item_name VARCHAR(150) NOT NULL,
  quantity INT DEFAULT 1,
  amount DECIMAL(10,2) NOT NULL,
  note VARCHAR(255) DEFAULT '',
  txn_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);