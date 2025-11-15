-- Database schema and sample data for ASS6

CREATE DATABASE IF NOT EXISTS events_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE events_db;

CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  event_date DATE NOT NULL,
  location VARCHAR(255),
  description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO events (title,event_date,location,description) VALUES
('JS Workshop','2025-12-01','Lab A','Intro to JavaScript'),
('Design Meetup','2026-01-15','Hall B','Local designers meetup'),
('Community Run','2025-11-30','Park','5km run');

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Demo admin (username: admin, password: password)
INSERT INTO admins (username,password) VALUES ('admin','password');
