-- Real Estate AI — Database Setup
-- Database: real_estate_ai

CREATE DATABASE IF NOT EXISTS real_estate_ai;
USE real_estate_ai;

-- Admin users
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Property types
CREATE TABLE IF NOT EXISTS property_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_name VARCHAR(100) NOT NULL UNIQUE
);

-- Properties
CREATE TABLE IF NOT EXISTS properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    property_type VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Enquiries
CREATE TABLE IF NOT EXISTS enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

-- Default property types
INSERT IGNORE INTO property_types (type_name) VALUES
('Apartment'),
('Villa'),
('House'),
('Land');

-- Default admin: username admin / password admin@123
INSERT IGNORE INTO admin_users (username, password) VALUES
('admin', '$2y$10$3pKWO2rk91SDOQ0LlIqekOORRP1XL0bSimL/9TwluXDmz4Dwt7WVW');

-- Sample properties (optional — remove if not needed)
INSERT INTO properties (title, description, price, property_type, city, image) VALUES
('Skyline Luxury Apartment', 'Spacious 3BHK apartment with panoramic city views, modular kitchen, and premium fittings in a gated community.', 8500000.00, 'Apartment', 'Chennai', ''),
('Palm Grove Villa', 'Elegant 4-bedroom villa with private garden, swimming pool, and smart home features in a serene neighbourhood.', 24500000.00, 'Villa', 'Bangalore', ''),
('Green Meadows House', 'Well-maintained independent house with ample parking, solar panels, and close proximity to schools.', 12000000.00, 'House', 'Hyderabad', ''),
('Prime Commercial Land', 'Corner plot with clear title, ideal for residential or commercial development. Excellent road connectivity.', 5500000.00, 'Land', 'Pune', '');
