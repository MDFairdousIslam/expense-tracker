-- SQL to create database and table for Daily Expense Tracker
CREATE DATABASE IF NOT EXISTS expense_db;
USE expense_db;
CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    expense_date DATE NOT NULL
);
