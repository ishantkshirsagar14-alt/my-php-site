CREATE DATABASE IF NOT EXISTS fashion_designer_db;
USE fashion_designer_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    profile_image VARCHAR(255) DEFAULT 'default.png',
    user_type ENUM('admin', 'designer', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS dresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    category ENUM('Saree', 'Kurti', 'Salwar', 'Dress') NOT NULL,
    image VARCHAR(255) NOT NULL,
    designer_id INT,
    views INT DEFAULT 0,
    likes INT DEFAULT 0,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (designer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dress_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dress_id) REFERENCES dresses(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_like (dress_id, user_id)
);

CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    dress_id INT NOT NULL,
    quantity INT DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (dress_id) REFERENCES dresses(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default admin account (Password: 12345)
INSERT INTO users (name, email, password, phone, user_type) 
VALUES ('Rutuja', 'admin@fashion.local', '$2y$10$RWX5nhTmDrlbqyoWzuvwr.PI6f5dxdnokaXBS9JyO9bOmYZKcipz6', '0000000000', 'admin');

-- Insert default designer account (Password: 12345)
INSERT INTO users (name, email, password, phone, user_type) 
VALUES ('Anita Dongre', 'designer@fashion.local', '$2y$10$RWX5nhTmDrlbqyoWzuvwr.PI6f5dxdnokaXBS9JyO9bOmYZKcipz6', '1111111111', 'designer');

-- Insert default user account (Password: 12345)
INSERT INTO users (name, email, password, phone, user_type) 
VALUES ('Test User', 'user@fashion.local', '$2y$10$RWX5nhTmDrlbqyoWzuvwr.PI6f5dxdnokaXBS9JyO9bOmYZKcipz6', '2222222222', 'user');
