-- T-MAX-OS Database Setup
-- Run this file to create the database and tables
-- Source: C:\wamp64\www\T-MAX-OS

CREATE DATABASE IF NOT EXISTS tmax_os CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tmax_os;

-- -----------------------------------------------------------
-- Tables
-- -----------------------------------------------------------

CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(500) NOT NULL,
    title VARCHAR(255) NOT NULL,
    subtitle TEXT,
    btnText VARCHAR(100) DEFAULT 'Shop Now'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer VARCHAR(255) NOT NULL,
    product VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Default users
-- -----------------------------------------------------------

INSERT IGNORE INTO users (username, password, name) VALUES
    ('admin', 'admin123', 'Admin'),
    ('user',  'user123',  'User');

-- -----------------------------------------------------------
-- Categories
-- -----------------------------------------------------------

INSERT IGNORE INTO categories (name) VALUES
    ('Laptops'),
    ('Smartphones'),
    ('Monitors'),
    ('Audio'),
    ('Wearables'),
    ('Tablets');

-- -----------------------------------------------------------
-- Banners
-- -----------------------------------------------------------

TRUNCATE banners;
INSERT INTO banners (image, title, subtitle, btnText) VALUES
    ('uploads/product_1778520497_66d7ad77.jpg',
     'T-MAX-OS',
     ' " ဈေးဝယ်ရူးတမ်းမရှောက်တိုင်းကိုပဲ ပုံမှန်ရာသီဥတုကိုပါ ပြောင်းလဲနေမှာ T-MAX-OS"',
     'Shop Now'),
    ('uploads/product_1778520643_27c1e4eb.jpg',
     'Next-Gen Smartphones',
     '" မင်းရဲ့နောက်ဆုံးအရာရာတိုင်းကို၊ မင်းလိုချင်တိုင်း အရာအားလုံးကို အရှိအသွယ်တိုင်းလိုက်ပါ။ T-MAX-OS မှာ အဆုံးသတ်လိုက်ပါ။ "',
     'Explore Phones'),
    ('uploads/product_1778520828_d2e24492.jpg',
     'Best Sell',
     '" T-MAX-OS: အဆင်ဂတ်ကိုယ် မင်းလက်ထဲ အရောက်ပို့ပေးမယ့် Shopping Partner "',
     'Shop Now');

-- -----------------------------------------------------------
-- Products
-- -----------------------------------------------------------

TRUNCATE products;
INSERT INTO products (name, category, price, oldPrice, image, stock, rating, badge, description) VALUES
    ('Nothing Speakers',     'Audio',  500,   799, 'uploads/product_1778516793_81ac4226.jpg', 100, 0, 'New', 'Nothing Speakers White'),
    ('Nothing speakers',     'Audio',  500,   700, 'uploads/product_1778517327_219eb58d.jpg',  10,  0, 'New', 'Nothing Speakers Black'),
    ('Nothing Headphones',   'Audio',  599,   799, 'uploads/product_1778517592_4d9e57e1.jpg', 100, 0, 'New', 'Industrial design of Nothing headphones'),
    ('HP-01',                'Audio',  499,   599, 'uploads/product_1778522796_ba2184bc.jpg',  10,  0, 'New', 'Quick Midnight grind, headphones inspired from Teenage engineering. Embracing the tactile feature.'),
    ('Sony headphones',      'Audio',  300,   599, 'uploads/product_1778522932_72b8f757.jpg',  10,  0, 'New', 'Clear the noise with these.');

-- -----------------------------------------------------------
-- Orders
-- -----------------------------------------------------------

TRUNCATE orders;
INSERT INTO orders (customer, product, amount, status) VALUES
    ('MG MG',           'Nothing speaks ', 500,   'Pending'),
    ('Jane Smith',      'Quantum Smartphone X', 899, 'Shipped'),
    ('Bob Johnson',     'Wireless Headphones',  299, 'Pending'),
    ('Alice Brown',     'Smart Watch Pro',     249, 'Shipped'),
    ('Charlie Wilson',  '4K Monitor',          549, 'Delivered');
