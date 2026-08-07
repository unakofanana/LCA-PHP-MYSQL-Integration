# AfriStaff

## Description
AfriStaff is a simple HR management web application built for a growing company to manage its staff directory. It allows HR administrators to view, create, update, and delete staff records seamlessly through a web browser.

## Tech Stack
* **PHP**: Server-side scripting language used for processing business logic and database interactions.
* **MySQL**: Relational database management system used for storing staff records.
* **XAMPP**: Local web server environment providing Apache and MySQL.
* **phpMyAdmin**: Web interface used for managing the MySQL database.
* **HTML**: Markup language used to structure web pages and forms.
* **CSS**: Stylesheet language used to format and present the application.

## Prerequisites
* XAMPP installed with Apache and MySQL services running.
* MySQL running explicitly on **port 3307**.

## Database Setup
1. Open phpMyAdmin (`http://localhost/phpmyadmin/`) or MySQL Workbench on port 3307.
2. Execute the following SQL script to create the database and seed initial data:

```sql
CREATE DATABASE IF NOT EXISTS afristaff_db;
USE afristaff_db;

CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    department VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO staff (first_name, last_name, department, email) VALUES
('Sipho', 'Mbeki', 'Engineering', 'sipho.m@afristaff.com'),
('Ayesha', 'Khan', 'Human Resources', 'ayesha.k@afristaff.com'),
('Thabo', 'Molefe', 'Sales', 'thabo.m@afristaff.com');