# Library Management System - PHP + MySQL version

What's added:
- `php/db.php` - database connection
- `php/register.php` - handle registration
- `php/login.php` - handle login + sessions
- `php/logout.php` - logout
- `php/add_book.php` - admin add book handler (handles simple image upload)
- `php/favorites.php` - toggle favorites for logged-in user

Database:
Run these SQL commands to create DB and tables:

CREATE DATABASE library_db;
USE library_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    book_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

How to run:
- Place project in your webserver root (e.g., XAMPP htdocs).
- Import DB schema (phpMyAdmin).
- Make sure `php` folder is accessible and `images/` is writable for uploads.
- Open `Pages/LoginPages/register.html` to create accounts.

Notes:
- I updated the Register and login forms to point to the new PHP handlers.
- This is a basic integration to get you started. We'll add more features (edit/delete, protection on all pages, prepared statements) on request.
