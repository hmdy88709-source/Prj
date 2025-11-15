CREATE DATABASE IF NOT EXISTS university_feedback;
USE university_feedback;

CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    department VARCHAR(100),
    service VARCHAR(100),
    rating VARCHAR(50),
    notes TEXT
);
