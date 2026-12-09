CREATE DATABASE IF NOT EXISTS spiceroute_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE spiceroute_db;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('rider', 'admin') NOT NULL DEFAULT 'rider',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE routes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    route_code VARCHAR(20) NOT NULL UNIQUE,
    zone_label VARCHAR(50) NOT NULL,
    origin VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    fare_ec DECIMAL(6,2) NOT NULL DEFAULT 2.50,
    status ENUM('Active', 'Delayed', 'Diverted') NOT NULL DEFAULT 'Active',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    sender_name VARCHAR(100) NOT NULL,
    sender_email VARCHAR(150) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('New', 'Reviewed', 'Resolved') NOT NULL DEFAULT 'New',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_messages_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO routes (route_code, zone_label, origin, destination, fare_ec, status) VALUES
('SG-GA-01', 'Zone 2', 'St. George Terminal', 'Grand Anse', 2.50, 'Active'),
('SG-GR-02', 'Zone 6', 'Melville Street', 'Grenville', 8.00, 'Active'),
('SG-GY-03', 'Zone 4', 'St. George Terminal', 'Gouyave', 5.00, 'Delayed');