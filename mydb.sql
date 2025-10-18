CREATE DATABASE mydb;

USE mydb;

CREATE TABLE employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  firstname VARCHAR(50),
  lastname VARCHAR(50),
  email VARCHAR(100),
  password VARCHAR(100),
  gender VARCHAR(10),
  image VARCHAR(255),
  uuid VARCHAR(100),
  phone VARCHAR(20)
);
