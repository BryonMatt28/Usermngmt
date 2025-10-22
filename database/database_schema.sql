

CREATE DATABASE IF NOT EXISTS user_management;
USE user_management;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    is_admin BOOLEAN DEFAULT FALSE,
    password VARCHAR(255) NOT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a default admin user (password: password)
INSERT INTO users (username, firstname, lastname, is_admin, password) 
VALUES ('admin', 'Admin', 'User', TRUE, '$2y$10$upcvdT4w2nJf8MT6NR0Aee90R8Vy/KjlXWQ/TKgmJw/iAKXBWRSnq')
ON DUPLICATE KEY UPDATE username = username;
