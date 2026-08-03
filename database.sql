CREATE DATABASE IF NOT EXISTS electric_billing
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE electric_billing;

DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS bills;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    full_name VARCHAR(120) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    billing_start_date DATE NOT NULL,
    billing_end_date DATE NOT NULL,
    due_date DATE NOT NULL,
    units_consumed DECIMAL(10,2) NOT NULL,
    generation_rate DECIMAL(10,4) NOT NULL,
    system_loss_rate DECIMAL(10,4) NOT NULL,
    generation_charge DECIMAL(10,2) NOT NULL,
    system_loss_charge DECIMAL(10,2) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('unpaid', 'paid') NOT NULL DEFAULT 'unpaid',
    payment_date DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bills_customer
        FOREIGN KEY (customer_id) REFERENCES users(id)
        ON DELETE CASCADE
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bill_id INT NOT NULL,
    customer_id INT NOT NULL,
    amount_paid DECIMAL(10,2) NOT NULL,
    change_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_bill
        FOREIGN KEY (bill_id) REFERENCES bills(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_payments_customer
        FOREIGN KEY (customer_id) REFERENCES users(id)
        ON DELETE CASCADE
);

INSERT INTO users (username, email, password, role, full_name, address) VALUES
('admin', 'admin@meralco.test', '$2y$10$BphFrTv7KG0iaM1K2ucAt.MtlcOtA2R3zDmbl/qZesW5aI1jrKTcy', 'admin', 'System Administrator', 'Meralco Billing Office'),
('juan', 'juan@example.com', '$2y$10$BphFrTv7KG0iaM1K2ucAt.MtlcOtA2R3zDmbl/qZesW5aI1jrKTcy', 'customer', 'Juan Dela Cruz', '123 Sampaguita Street, Manila'),
('maria', 'maria@example.com', '$2y$10$BphFrTv7KG0iaM1K2ucAt.MtlcOtA2R3zDmbl/qZesW5aI1jrKTcy', 'customer', 'Maria Santos', '45 Mabini Avenue, Quezon City');

INSERT INTO bills (
    customer_id,
    billing_start_date,
    billing_end_date,
    due_date,
    units_consumed,
    generation_rate,
    system_loss_rate,
    generation_charge,
    system_loss_charge,
    total_amount,
    status
) VALUES
(2, '2026-06-01', '2026-06-30', '2026-07-10', 142.00, 9.2500, 1.3500, 1313.50, 191.70, 1505.20, 'unpaid'),
(2, '2026-05-01', '2026-05-31', '2026-06-10', 128.00, 9.1000, 1.3000, 1164.80, 166.40, 1331.20, 'paid'),
(3, '2026-06-01', '2026-06-30', '2026-07-10', 166.50, 9.2500, 1.3500, 1540.13, 224.78, 1764.91, 'unpaid');

INSERT INTO payments (bill_id, customer_id, amount_paid, change_amount) VALUES
(2, 2, 1400.00, 68.80);

UPDATE bills SET payment_date = NOW() WHERE id = 2;
