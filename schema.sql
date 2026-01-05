
-- สร้างฐานข้อมูล (ถ้ายังไม่มี)
-- CREATE DATABASE repair_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE repair_system;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  line_id VARCHAR(128) UNIQUE,
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255),
  fullname VARCHAR(120) NOT NULL,
  position VARCHAR(120),
  department VARCHAR(120),
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
