-- MAGERWA Vehicle Tracking Management System
-- Database Schema

CREATE DATABASE IF NOT EXISTS magerwa_vtms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE magerwa_vtms;

-- Admin users
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    national_id VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Clients
CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    national_id VARCHAR(50) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Vehicles
CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chassis_number VARCHAR(100) NOT NULL UNIQUE,
    manufacture_company VARCHAR(150) NOT NULL,
    manufacture_year YEAR NOT NULL,
    price DECIMAL(15, 2) NOT NULL,
    model_name VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Vehicle-Client linkages with plate numbers
CREATE TABLE IF NOT EXISTS vehicle_linkages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_id INT NOT NULL,
    client_id INT NOT NULL,
    plate_number VARCHAR(20) NOT NULL UNIQUE,
    linked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    UNIQUE KEY unique_vehicle_client (vehicle_id, client_id)
) ENGINE=InnoDB;

CREATE INDEX idx_clients_national_id ON clients(national_id);
CREATE INDEX idx_vehicles_chassis ON vehicles(chassis_number);
CREATE INDEX idx_linkages_plate ON vehicle_linkages(plate_number);
