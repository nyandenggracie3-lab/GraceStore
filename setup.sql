-- GraceStore Database Setup
-- Run this file in phpMyAdmin or MySQL to create the database

CREATE DATABASE IF NOT EXISTS gracestore;
USE gracestore;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    profile_image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255)
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) DEFAULT NULL,
    image VARCHAR(255) NOT NULL,
    stock INT DEFAULT 0,
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Seed admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@gracestore.com', '$2y$12$p5cvqoWUu.2kS7v9lPHLCerplYDHgnRt4MHb4P189ghYUkM0ZJi8a', 'admin');

-- Seed categories
INSERT INTO categories (name, slug, description, image) VALUES
('Women', 'women', 'Elegant styles for the modern woman', 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=800&q=80'),
('Men', 'men', 'Refined fashion for the contemporary man', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800&q=80'),
('Shoes', 'shoes', 'Step out in style with our shoe collection', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&q=80'),
('Accessories', 'accessories', 'Complete your look with premium accessories', 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=800&q=80'),
('Bags', 'bags', 'Carry your essentials in luxury', 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=800&q=80'),
('Sportswear', 'sportswear', 'Performance meets fashion', 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=800&q=80');

-- Seed products
INSERT INTO products (category_id, name, slug, description, price, sale_price, image, stock, featured) VALUES
(1, 'Floral Summer Dress', 'floral-summer-dress', 'Beautiful floral print dress perfect for summer occasions. Made with lightweight breathable fabric.', 89.99, 69.99, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=600&q=80', 25, 1),
(1, 'Silk Evening Gown', 'silk-evening-gown', 'Luxurious silk evening gown with a flowing silhouette. Perfect for formal events.', 249.99, NULL, 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=600&q=80', 10, 1),
(1, 'Casual Blazer', 'casual-blazer-women', 'A versatile blazer that transitions from office to evening. Tailored fit.', 129.99, 99.99, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=600&q=80', 15, 0),
(1, 'High-Waist Jeans', 'high-waist-jeans', 'Classic high-waist denim jeans with a modern slim fit. Premium quality cotton.', 79.99, NULL, 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=600&q=80', 30, 1),
(2, 'Classic Oxford Shirt', 'classic-oxford-shirt', 'Timeless oxford cotton shirt. Available in multiple colors.', 65.00, NULL, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=600&q=80', 40, 1),
(2, 'Slim Fit Chinos', 'slim-fit-chinos', 'Comfortable slim fit chinos for a polished casual look.', 59.99, 49.99, 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=600&q=80', 35, 0),
(2, 'Leather Bomber Jacket', 'leather-bomber-jacket', 'Genuine leather bomber jacket with ribbed cuffs and hem.', 299.99, 249.99, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&q=80', 12, 1),
(2, 'Cashmere Sweater', 'cashmere-sweater', 'Premium cashmere sweater. Incredibly soft and warm.', 189.99, NULL, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&q=80', 20, 0),
(3, 'White Platform Sneakers', 'white-platform-sneakers', 'Trendy white platform sneakers. Comfortable and stylish.', 119.99, 99.99, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&q=80', 50, 1),
(3, 'Classic Leather Boots', 'classic-leather-boots', 'Handcrafted leather boots that age beautifully.', 199.99, NULL, 'https://images.unsplash.com/photo-1608256246200-53e635b5b65f?w=600&q=80', 18, 1),
(3, 'Strappy High Heels', 'strappy-high-heels', 'Elegant strappy heels for a night out. Available in black and red.', 149.99, 129.99, 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=600&q=80', 22, 0),
(4, 'Gold Chain Necklace', 'gold-chain-necklace', '18K gold plated chain necklace. Minimalist and elegant.', 49.99, NULL, 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=600&q=80', 60, 1),
(4, 'Leather Belt', 'leather-belt', 'Genuine leather belt with a polished buckle.', 39.99, 29.99, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=600&q=80', 45, 0),
(4, 'Designer Sunglasses', 'designer-sunglasses', 'Premium UV-protection sunglasses with polarized lenses.', 159.99, NULL, 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=600&q=80', 30, 1),
(5, 'Quilted Crossbody Bag', 'quilted-crossbody-bag', 'Chic quilted crossbody bag with chain strap.', 179.99, 149.99, 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=600&q=80', 20, 1),
(5, 'Leather Tote Bag', 'leather-tote-bag', 'Spacious leather tote bag. Perfect for work or travel.', 219.99, NULL, 'https://images.unsplash.com/photo-1594223274512-ad4803739b7c?w=600&q=80', 15, 0),
(6, 'Yoga Leggings', 'yoga-leggings', 'High-performance yoga leggings with moisture-wicking fabric.', 54.99, 44.99, 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=600&q=80', 40, 0),
(6, 'Running Jacket', 'running-jacket', 'Lightweight water-resistant running jacket. Breathable and flexible.', 89.99, NULL, 'https://images.unsplash.com/photo-1556906781-9a412961c28c?w=600&q=80', 25, 1),
(6, 'Training Shorts', 'training-shorts', 'Comfortable training shorts with inner liner.', 39.99, NULL, 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=600&q=80', 55, 0),
(1, 'Cashmere Cardigan', 'cashmere-cardigan', 'Luxuriously soft cashmere cardigan for layering.', 179.99, 159.99, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&q=80', 14, 1);