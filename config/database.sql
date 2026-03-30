-- ========================================================
-- Sweets Shop Database Schema
-- ========================================================

CREATE DATABASE IF NOT EXISTS sweets_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sweets_shop;

-- ========================================================
-- PRODUCTS TABLE
-- ========================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    stock INT DEFAULT 10,
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_featured (featured)
);

-- ========================================================
-- ORDERS TABLE
-- ========================================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(30),
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','confirmed','delivered','cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_order_number (order_number),
    INDEX idx_status (status)
);

-- ========================================================
-- ORDER ITEMS TABLE
-- ========================================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NULL,
    product_name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    image VARCHAR(255),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- ========================================================
-- SEED DATA — SWEETS PRODUCTS
-- ========================================================
INSERT INTO products (name, category, description, price, image, featured) VALUES

-- Cakes
('Chocolate Fudge Cake', 'Cakes', 'Rich chocolate cake with creamy fudge frosting. Perfect for chocolate lovers.', 25.00, 'chocolate_cake.jpg', 1),
('Red Velvet Cake', 'Cakes', 'Classic red velvet with cream cheese frosting. A timeless favorite.', 28.00, 'red_velvet.jpg', 1),
('Vanilla Birthday Cake', 'Cakes', 'Light vanilla sponge with buttercream frosting. Customizable with message.', 22.00, 'vanilla_cake.jpg', 0),
('Carrot Cake', 'Cakes', 'Moist carrot cake with walnuts and cream cheese frosting.', 26.00, 'carrot_cake.jpg', 0),

-- Cookies
('Chocolate Chip Cookies', 'Cookies', 'Classic cookies packed with chocolate chips. Baked fresh daily.', 8.00, 'choc_chip.jpg', 1),
('Oatmeal Raisin', 'Cookies', 'Healthy oatmeal cookies with sweet raisins and cinnamon.', 7.00, 'oatmeal.jpg', 0),
('Sugar Cookies', 'Cookies', 'Buttery sugar cookies topped with colorful sprinkles.', 6.00, 'sugar_cookies.jpg', 0),
('Double Chocolate', 'Cookies', 'Intense chocolate cookies with white chocolate chunks.', 9.00, 'double_choc.jpg', 0),

-- Pastries
('Croissant', 'Pastries', 'Flaky, buttery French croissant. Plain or filled with chocolate.', 5.00, 'croissant.jpg', 1),
('Apple Turnover', 'Pastries', 'Puff pastry filled with cinnamon apples and light glaze.', 6.00, 'apple_turnover.jpg', 0),
('Cinnamon Roll', 'Pastries', 'Soft, gooey cinnamon roll topped with cream cheese icing.', 7.00, 'cinnamon_roll.jpg', 1),
('Éclair', 'Pastries', 'Choux pastry filled with vanilla cream and chocolate glaze.', 8.00, 'eclair.jpg', 0),

-- Cupcakes
('Strawberry Cupcake', 'Cupcakes', 'Vanilla cupcake topped with strawberry buttercream.', 4.00, 'strawberry_cupcake.jpg', 0),
('Chocolate Cupcake', 'Cupcakes', 'Rich chocolate cupcake with chocolate ganache.', 4.00, 'chocolate_cupcake.jpg', 1),
('Salted Caramel', 'Cupcakes', 'Caramel cupcake with salted caramel frosting.', 5.00, 'salted_caramel.jpg', 0),

-- Special Treats
('Macarons Box', 'Special', 'Assorted French macarons. 6 pieces per box.', 15.00, 'macarons.jpg', 1),
('Cheesecake Slice', 'Special', 'Creamy New York cheesecake with berry topping.', 12.00, 'cheesecake.jpg', 0),
('Brownie Bites', 'Special', 'Rich chocolate brownie bites, perfect for sharing.', 10.00, 'brownie.jpg', 0);