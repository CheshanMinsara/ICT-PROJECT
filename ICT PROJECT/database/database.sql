-- Create Database
CREATE DATABASE IF NOT EXISTS hungry_fork_db;
USE hungry_fork_db;

-- Create Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    category VARCHAR(100)
);

-- Create Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10, 2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert Initial Menu Items (based on index.html)
INSERT INTO products (name, price, image_url, category) VALUES 
('Chicken Rice', 1200.00, 'chickenrice.jpg', 'Lunch'),
('Egg Rice', 700.00, 'eggrice.jpg', 'Lunch'),
('Biriyani', 1000.00, 'biriyani.jpg', 'Dinner'),
('Normal Rice And Curry', 350.00, 'pic10.jpg', 'Lunch'),
('MixRice', 1200.00, 'mixrice.jpg', 'Lunch'),
('Kottu', 800.00, 'kottu.jpg', 'Dinner'),
('Pizza', 2100.00, 'pizza.png', 'Fast Food'),
('Burger', 700.00, 'barger.jpg', 'Fast Food'),
('Sandwich', 200.00, 'sanwich.jpg', 'Fast Food'),
('Pittu', 100.00, 'pittu.jpg', 'Breakfast'),
('String Hoppers', 200.00, 'pic7.jpg', 'Breakfast'),
('Egg Hoppers', 20.00, 'Sri-Lankan-Egg-Hoppers-for-Breakfast.webp', 'Breakfast'),
('Roti', 100.00, 'roti.jpg', 'Breakfast'),
('Fried Rice', 600.00, 'friedrice.jpg', 'Lunch'),
('Noodles', 500.00, 'noodles.jpg', 'Lunch'),
('Fried Chicken', 950.00, 'friedchicken.jpg', 'Dinner');
