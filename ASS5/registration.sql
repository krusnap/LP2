-- Create database
CREATE DATABASE IF NOT EXISTS registration;

-- Use the database
USE registration;

-- Create registrations table
CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(10) NOT NULL,
    event VARCHAR(200) NOT NULL
);

-- Sample data (optional)
INSERT INTO registrations (name, email, mobile, event) VALUES
('John Doe', 'john@example.com', '9876543210', 'Startup Investment Summit'),
('Jane Smith', 'jane@example.com', '9876543211', 'Tech Business Forum');
