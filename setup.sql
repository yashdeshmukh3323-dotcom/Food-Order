-- Create database
CREATE DATABASE food_order;

-- Use database
USE food_order;

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_admin BOOLEAN DEFAULT FALSE
);

-- Create categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description TEXT,
    image VARCHAR(255)
);

-- Create food_items table
CREATE TABLE food_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category_id INT,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Create orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'preparing', 'ready', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    delivery_address TEXT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Create order_items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    food_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (food_id) REFERENCES food_items(id)
);

-- Insert sample categories
INSERT INTO categories (name, description) VALUES
('Pizza', 'Delicious pizzas with various toppings'),
('Burgers', 'Juicy burgers and sandwiches'),
('Pasta', 'Italian pasta dishes'),
('Salads', 'Fresh and healthy salads'),
('Appetizers', 'Tasty starters and snacks'),
('Desserts', 'Sweet treats and ice creams');

-- Insert sample food items
INSERT INTO food_items (name, description, price, category_id) VALUES
('Margherita Pizza', 'Classic pizza with tomato sauce, mozzarella, and basil', 250.00, 1),
('Pepperoni Pizza', 'Pizza topped with pepperoni and cheese', 300.00, 1),
('Cheese Burger', 'Juicy beef burger with cheese and veggies', 150.00, 2),
('Chicken Burger', 'Grilled chicken burger with mayo', 180.00, 2),
('Pasta Alfredo', 'Creamy pasta with Alfredo sauce', 200.00, 3),
('Pasta Carbonara', 'Pasta with bacon and egg sauce', 220.00, 3),
('Caesar Salad', 'Fresh salad with Caesar dressing', 100.00, 4),
('Greek Salad', 'Mediterranean salad with feta cheese', 120.00, 4),
('Chicken Wings', 'Spicy chicken wings with sauce', 180.00, 5),
('Mozzarella Sticks', 'Crispy cheese sticks', 140.00, 5),
('Ice Cream Sundae', 'Vanilla ice cream with toppings', 120.00, 6),
('Chocolate Cake', 'Rich chocolate cake', 150.00, 6);

-- Insert admin user (password: admin123)
INSERT INTO users (name, email, password, is_admin) VALUES
('Admin', 'admin@foodapp.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', TRUE);