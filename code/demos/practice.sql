CREATE DATABASE IF NOT EXISTS practice CHARACTER SET utf8mb4;
USE practice;

CREATE TABLE books (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(50) NOT NULL,
  price INT NOT NULL
);

INSERT INTO books (title, price) VALUES
  ('PHP Basics', 250),
  ('Learning SQL', 320),
  ('Web Design', 180);
