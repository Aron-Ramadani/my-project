
CREATE DATABASE IF NOT EXISTS mng_student;
USE mng_student;


CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO users (username, email, password)
VALUES ('admin', 'admin@example.com', '$2y$10$k0Q9uWqHeXx8dK5Kq1Nxeu5Vn2CkOd0B6XY0XBzLOZk3n2O8cTgX6');



CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    grade VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO students (name, age, grade) VALUES
('Alice Johnson', 14, '8th Grade'),
('Bob Smith', 15, '9th Grade'),
('Charlie Brown', 13, '7th Grade');
