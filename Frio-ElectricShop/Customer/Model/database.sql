CREATE DATABASE electric_shop;


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    country VARCHAR(50) NOT NULL,
    role VARCHAR(20) DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    location VARCHAR(255) NOT NULL,
    status VARCHAR(30) DEFAULT 'Processing',
    FOREIGN KEY (customer_id)
        REFERENCES users(id)
        ON DELETE SET NULL
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)
        REFERENCES orders(id)
        ON DELETE CASCADE
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image_path VARCHAR(255) NOT NULL
);

INSERT INTO products (product_name, category, price, image_path)
VALUES
('Apple iPhone 15', 'Mobile Phones', 85000, 'images/mobile1.jpg'),
('Samsung Galaxy S24', 'Mobile Phones', 75000, 'images/mobile2.jpg'),
('Xiaomi Redmi Note 13', 'Mobile Phones', 25000, 'images/mobile3.jpg'),
('Google Pixel 8', 'Mobile Phones', 65000, 'images/mobile4.jpg'),
('OnePlus 12', 'Mobile Phones', 90000, 'images/mobile5.jpg'),
('Vivo V30', 'Mobile Phones', 45000, 'images/mobile6.jpg'),
('Realme 12 Pro', 'Mobile Phones', 35000, 'images/mobile7.jpg'),
('HP Pavilion 15', 'Laptops', 75000, 'images/laptop1.jpg'),
('Dell Inspiron 15', 'Laptops', 68000, 'images/laptop2.jpg'),
('ASUS VivoBook 15', 'Laptops', 62000, 'images/laptop3.jpg'),
('Lenovo IdeaPad Slim 3', 'Laptops', 58000, 'images/laptop4.jpg'),
('Apple MacBook Air M2', 'Laptops', 115000, 'images/laptop5.jpg'),
('Acer Aspire 5', 'Laptops', 65000, 'images/laptop6.jpg'),
('Sony WH-CH520', 'Headphones', 5500, 'images/headphone1.jpg'),
('JBL Tune 510BT', 'Headphones', 4500, 'images/headphone2.jpg'),
('Anker Soundcore Q20i', 'Headphones', 6000, 'images/headphone3.jpg'),
('Logitech Wireless Mouse', 'Electronic Accessories', 1200, 'images/accessory1.jpg'),
('Mechanical Keyboard', 'Electronic Accessories', 3500, 'images/accessory2.jpg'),
('Anker Power Bank', 'Electronic Accessories', 2800, 'images/accessory3.jpg'),
('USB-C Hub Adapter', 'Electronic Accessories', 1800, 'images/accessory4.jpg'),
('Adjustable Laptop Stand', 'Electronic Accessories', 1500, 'images/accessory5.jpg'),
('JBL Bluetooth Speaker', 'Electronic Accessories', 4000, 'images/accessory6.jpg'),
('SanDisk USB Flash Drive', 'Electronic Accessories', 900, 'images/accessory7.jpg');
