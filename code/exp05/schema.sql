CREATE DATABASE IF NOT EXISTS bank CHARACTER SET utf8mb4;
USE bank;

CREATE TABLE accounts (
  account_no    INT PRIMARY KEY,
  customer_name VARCHAR(50) NOT NULL,
  account_type  ENUM('Savings', 'Current') NOT NULL,
  balance       DECIMAL(10,2) NOT NULL DEFAULT 0
);
