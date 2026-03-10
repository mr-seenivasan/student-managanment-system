CREATE DATABASE student_system;

USE student_system;

CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    mobile_number VARCHAR(15),
    username VARCHAR(50),
    password VARCHAR(100)
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    register_number VARCHAR(50),
    name VARCHAR(100),
    email VARCHAR(100),
    mobile_number VARCHAR(15),
    course VARCHAR(100)
);