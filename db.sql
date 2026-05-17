CREATE DATABASE zakat_db;
USE zakat_db;

CREATE TABLE zakat_calculations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    total_income DECIMAL(15,2),
    zakat_percentage DECIMAL(5,2),
    zakat_amount DECIMAL(15,2),
    charity_fund DECIMAL(15,2),
    calculation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE charity_funds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fund_name VARCHAR(255),
    target_amount DECIMAL(15,2),
    current_amount DECIMAL(15,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample charity funds
INSERT INTO charity_funds (fund_name, target_amount) VALUES
('Orphan Support Fund', 50000.00),
('Emergency Relief Fund', 100000.00),
('Education Fund', 75000.00),
('Healthcare Fund', 80000.00);