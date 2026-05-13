<?php
// Run this script ONCE to set up the database

$conn = new mysqli('localhost', 'root', '');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS tmax_os CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db('tmax_os');

// Create tables
$conn->query("CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(500) NOT NULL,
    title VARCHAR(255) NOT NULL,
    subtitle TEXT,
    btnText VARCHAR(100) DEFAULT 'Shop Now'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    oldPrice DECIMAL(10,2) DEFAULT 0,
    image VARCHAR(500) NOT NULL,
    stock INT DEFAULT 0,
    rating DECIMAL(2,1) DEFAULT 0,
    badge VARCHAR(50) DEFAULT 'New',
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer VARCHAR(255) NOT NULL,
    product VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Insert default users if not exist
$check = $conn->query("SELECT id FROM users WHERE username='admin'");
if ($check->num_rows === 0) {
    $conn->query("INSERT INTO users (username, password, name) VALUES ('admin', 'admin123', 'Admin'), ('user', 'user123', 'User')");
}

// Migrate data from JSON
$json = json_decode(file_get_contents(__DIR__ . '/products.json'), true);

// Categories
foreach ($json['categories'] as $cat) {
    $conn->query("INSERT IGNORE INTO categories (name) VALUES ('" . $conn->real_escape_string($cat) . "')");
}

// Banners
$conn->query("TRUNCATE banners");
foreach ($json['banners'] as $b) {
    $stmt = $conn->prepare("INSERT INTO banners (image, title, subtitle, btnText) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $b['image'], $b['title'], $b['subtitle'], $b['btnText']);
    $stmt->execute();
}

// Products
$conn->query("TRUNCATE products");
foreach ($json['products'] as $p) {
    $stmt = $conn->prepare("INSERT INTO products (name, category, price, oldPrice, image, stock, rating, badge, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssddsidss", $p['name'], $p['category'], $p['price'], $p['oldPrice'], $p['image'], $p['stock'], $p['rating'], $p['badge'], $p['description']);
    $stmt->execute();
}

// Orders
$conn->query("TRUNCATE orders");
foreach ($json['orders'] as $o) {
    $stmt = $conn->prepare("INSERT INTO orders (customer, product, amount, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $o['customer'], $o['product'], $o['amount'], $o['status']);
    $stmt->execute();
}

echo "Database setup complete! All data migrated successfully.";
$conn->close();
