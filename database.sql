CREATE DATABASE IF NOT EXISTS zeroguilt;
USE zeroguilt;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    protein DECIMAL(5,1) NOT NULL,
    calories INT NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(8,2) NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    status ENUM('pending','processing','delivered') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@zeroguilt.ie', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO products (name, description, protein, calories, price, image) VALUES
('Chocolate Protein Mousse', 'Rich dark chocolate mousse made with whey isolate and oat milk. Zero sugar, all gains. Perfect post-workout treat that actually tastes like dessert. Made fresh daily in our Dublin kitchen.', 28.5, 210, 6.50, 'choc_mousse.jpg'),
('Rasmalai Tres Leches', 'A Dublin-meets-Lahore fusion. Traditional rasmalai soaked in a three-milk blend, all sugar-free using erythritol. Topped with crushed pistachios and rose water protein cream. High in casein for overnight recovery.', 32.0, 245, 7.25, 'rasmalai.jpg'),
('Vanilla Protein Cheesecake', 'New York-style cheesecake with a flaxseed and almond crust. Sweetened with stevia. Packed with Greek yoghurt and cream cheese for a slow-digesting protein hit. Great for meal prep.', 25.0, 195, 6.00, 'cheesecake.jpg'),
('Peanut Butter Brownie', 'Fudgy, dense brownie made with black beans and natural peanut butter. Sweetened with monk fruit. A macro-friendly treat you can eat without the guilt. Each slice has more protein than most protein bars.', 22.0, 220, 5.50, 'pb_brownie.jpg');
