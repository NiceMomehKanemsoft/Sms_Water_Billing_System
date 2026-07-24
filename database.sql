-- SMS Water Billing System Database
-- Run this in phpMyAdmin to create the database and tables

CREATE DATABASE IF NOT EXISTS sms_water_billing;
USE sms_water_billing;

-- Admin users table
CREATE TABLE admin_users (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO admin_users (username, password) VALUES 
('admin', '$2y$10$2wvtDHXrJVNC28tZzN6uYOU/FV/HkAOoDvuTRtGtn8y9CxbFusYgq');

-- Customers table
CREATE TABLE customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    account_number VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Meters table
CREATE TABLE meters (
    meter_id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    meter_number VARCHAR(50) UNIQUE NOT NULL,
    installation_date DATE NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Meter readings table
CREATE TABLE meter_readings (
    reading_id INT PRIMARY KEY AUTO_INCREMENT,
    meter_id INT NOT NULL,
    reading_date DATE NOT NULL,
    reading_value BIGINT NOT NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bills table
CREATE TABLE bills (
    bill_id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    meter_id INT NOT NULL,
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    consumption BIGINT NOT NULL,
    amount_due DECIMAL(10,2) NOT NULL,
    due_date DATE NOT NULL,
    status ENUM('unpaid', 'paid', 'overdue') DEFAULT 'unpaid',
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    paid_at TIMESTAMP NULL
);

-- SMS logs table
CREATE TABLE sms_logs (
    sms_id INT PRIMARY KEY AUTO_INCREMENT,
    phone VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(50) NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data for testing
INSERT INTO customers (account_number, name, phone, address) VALUES
('WB001', 'Sani Shaibu', '+2348012345678', '123 Main Street, Lagos'),
('WB002', 'A Makinta', '+2348087654321', '456 Oak Avenue, Abuja'),
('WB003', 'Abba Nyamuli', '+2348098765432', '789 Pine Road, Port Harcourt');

INSERT INTO meters (customer_id, meter_number, installation_date, status) VALUES
(1, 'M001', '2024-01-15', 'active'),
(2, 'M002', '2024-01-20', 'active'),
(3, 'M003', '2024-02-01', 'active');

INSERT INTO meter_readings (meter_id, reading_date, reading_value) VALUES
(1, '2024-01-15', 1000),
(1, '2024-02-15', 1250),
(1, '2024-03-15', 1480),
(2, '2024-01-20', 800),
(2, '2024-02-20', 1050),
(2, '2024-03-20', 1300),
(3, '2024-02-01', 500),
(3, '2024-03-01', 720),
(3, '2024-04-01', 950);

-- Sample bills for testing reports
INSERT INTO bills (customer_id, meter_id, period_start, period_end, consumption, amount_due, due_date, status, generated_at) VALUES
(1, 1, '2024-01-01', '2024-01-31', 250, 12500.00, '2024-02-14', 'paid', '2024-02-01 10:00:00'),
(1, 1, '2024-02-01', '2024-02-29', 230, 11500.00, '2024-03-15', 'unpaid', '2024-03-01 10:00:00'),
(2, 2, '2024-01-01', '2024-01-31', 250, 12500.00, '2024-02-14', 'paid', '2024-02-01 10:00:00'),
(2, 2, '2024-02-01', '2024-02-29', 250, 12500.00, '2024-03-15', 'overdue', '2024-03-01 10:00:00'),
(3, 3, '2024-02-01', '2024-02-29', 220, 11000.00, '2024-03-15', 'unpaid', '2024-03-01 10:00:00'),
(3, 3, '2024-03-01', '2024-03-31', 230, 11500.00, '2024-04-14', 'paid', '2024-04-01 10:00:00');