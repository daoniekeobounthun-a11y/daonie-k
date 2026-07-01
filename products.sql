-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    discount INT DEFAULT 0,
    image VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample products
INSERT INTO products (name, description, price, discount, image, category, stock) VALUES
('Fresh Apples', 'Organic fresh red apples', 5.99, 10, 'apples.jpg', 'fruits', 50),
('Carrots', 'Farm fresh carrots', 2.99, 5, 'carrots.jpg', 'vegetables', 100),
('Tomatoes', 'Ripe juicy tomatoes', 3.49, 0, 'tomatoes.jpg', 'vegetables', 75),
('Bananas', 'Golden ripe bananas', 2.49, 15, 'bananas.jpg', 'fruits', 120),
('Broccoli', 'Fresh green broccoli', 4.99, 0, 'broccoli.jpg', 'vegetables', 45),
('Oranges', 'Sweet oranges', 6.99, 8, 'oranges.jpg', 'fruits', 60),
('Lettuce', 'Crisp lettuce heads', 1.99, 0, 'lettuce.jpg', 'vegetables', 80),
('Strawberries', 'Fresh sweet strawberries', 7.99, 12, 'strawberries.jpg', 'fruits', 40);
