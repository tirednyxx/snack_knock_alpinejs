CREATE DATABASE snack_knock;
USE snack_knock;

CREATE TABLE superadmin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL
);

INSERT INTO superadmin (username, password) VALUES ('superadminxx', 'superadminpwzz');

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  status ENUM('Active', 'Suspended') DEFAULT 'Active'
);

CREATE TABLE menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  added_by VARCHAR(50) NOT NULL,
  date_added DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id VARCHAR(20) NOT NULL,
  items TEXT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  payment DECIMAL(10,2) NOT NULL,
  change_due DECIMAL(10,2) NOT NULL,
  status ENUM('Pending', 'Completed') DEFAULT 'Pending',
  date_created DATETIME DEFAULT CURRENT_TIMESTAMP
);
