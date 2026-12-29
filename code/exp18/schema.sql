CREATE DATABASE IF NOT EXISTS college CHARACTER SET utf8mb4;
USE college;

CREATE TABLE students (
  roll_no INT PRIMARY KEY,
  name    VARCHAR(50) NOT NULL,
  course  VARCHAR(50) NOT NULL,
  marks   INT NOT NULL
);

INSERT INTO students (roll_no, name, course, marks) VALUES
  (101, 'Anu', 'Computer Engineering', 82),
  (102, 'Balaji', 'Computer Engineering', 67),
  (103, 'Divya', 'Cyber Forensics', 35);
