CREATE DATABASE IF NOT EXISTS lab_management CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE lab_management;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','siswa','guru') NOT NULL DEFAULT 'siswa',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS labs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  location VARCHAR(255) DEFAULT NULL,
  capacity INT DEFAULT 20
);

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  lab_id INT,
  date DATE,
  start_time TIME,
  end_time TIME,
  purpose VARCHAR(255),
  status ENUM('pending','approved','rejected','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (lab_id) REFERENCES labs(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS bookings_node (
  id INT AUTO_INCREMENT PRIMARY KEY,
  lab_id INT,
  user_id INT DEFAULT NULL,
  lab_name VARCHAR(100),
  name VARCHAR(100),
  role VARCHAR(20) DEFAULT 'siswa',
  class VARCHAR(50),
  purpose VARCHAR(255),
  date DATE,
  start_time TIME,
  end_time TIME,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS damage_reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reporter_name VARCHAR(100) NOT NULL,
  computer_number VARCHAR(50) NOT NULL,
  description TEXT NOT NULL,
  report_date DATE NOT NULL,
  status ENUM('Menunggu','Diperbaiki','Selesai') DEFAULT 'Menunggu'
);

INSERT INTO labs (name, location, capacity) VALUES
('Lab Komputer A','Gedung X Lantai 2',30),
('Lab Komputer B','Gedung X Lantai 3',25)
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- ============================================
-- MIGRATION: Jalankan ini jika DB sudah ada
-- ============================================
-- ALTER TABLE users MODIFY COLUMN role ENUM('admin','siswa','guru') NOT NULL DEFAULT 'siswa';
-- UPDATE users SET role='siswa' WHERE role='user';
-- ALTER TABLE bookings_node ADD COLUMN IF NOT EXISTS user_id INT DEFAULT NULL AFTER id;
-- ALTER TABLE bookings_node ADD COLUMN IF NOT EXISTS role VARCHAR(20) DEFAULT 'siswa' AFTER name;
-- ALTER TABLE bookings_node ADD COLUMN IF NOT EXISTS purpose VARCHAR(255) AFTER class;
