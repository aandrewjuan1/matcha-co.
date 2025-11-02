-- Matcha Co. POS System Database Schema

CREATE DATABASE IF NOT EXISTS matcha_pos;
USE matcha_pos;

-- Users table with roles
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'superadmin') NOT NULL DEFAULT 'admin',
    status ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    added_by INT NOT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_date_added (date_added)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    cashier_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_amount DECIMAL(10, 2) NOT NULL,
    change_amount DECIMAL(10, 2) NOT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cashier_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_date_added (date_added),
    INDEX idx_order_number (order_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    INDEX idx_order_id (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default superadmin (password: admin123)
INSERT INTO users (username, password, full_name, role, status) VALUES
('superadmin', '$2y$10$9qVpVB8NiQZcp5s1YmQPM.HzyVNNM60X.7NiiJPeoWklfIBGWHtSG', 'Super Administrator', 'superadmin', 'active'),
('admin', '$2y$10$lW.CWgiEJlXL7/xwhO0S2Od4cSFgDAdzorQnVdLesWy1qlQCEaz7a', 'Cashier Admin', 'admin', 'active');

-- Note: Default password is 'admin123' for both accounts

-- Insert sample products (added by superadmin with ID = 1)
INSERT INTO products (name, price, image_url, added_by) VALUES
('Iced Matcha Latte', 115.00, 'https://blenz.com/wp-content/uploads/2023/08/blenz-iced-matcha-latte.png', 1),
('Matcha Ice Cream', 80.00, 'https://static.vecteezy.com/system/resources/previews/046/032/458/non_2x/green-matcha-soft-serve-ice-cream-cone-creamy-delicious-and-refreshing-summer-treat-free-png.png', 1),
('Matcha Cheesecake', 185.00, 'https://d2s742iet3d3t1.cloudfront.net/restaurants/restaurant-173674000000000000/menu/items/7/item-900000000425924847_1694671630.png?size=medium', 1),
('Matcha Mochi', 100.00, 'https://bubbiesicecream.com/cdn/shop/products/ProductHero-Staged_Green-Tea_480x.png?v=1642685305', 1),
('Hot Matcha Latte', 110.00, 'https://png.pngtree.com/png-vector/20250111/ourmid/pngtree-warm-matcha-latte-with-a-velvety-texture-png-image_15148905.png', 1),
('Matcha Frappe', 130.00, 'https://static.vecteezy.com/system/resources/thumbnails/049/160/027/small_2x/matcha-milkshake-topped-with-fresh-leaves-and-a-striped-straw-png.png', 1),
('Matcha Croissant', 90.00, 'https://png.pngtree.com/png-clipart/20240314/original/pngtree-croissant-green-tea-with-almond-png-image_14583069.png', 1),
('Matcha Roll Cake', 95.00, 'https://sevenleavestea.com/wp-content/uploads/2022/05/matcha_roll_cake-1-2.png', 1),
('Matcha Parfait', 140.00, 'https://sevenleavestea.com/wp-content/uploads/2022/05/matcha_shiratama_parfait-1.png', 1),
('Matcha Pudding', 85.00, 'https://sevenleavestea.com/wp-content/uploads/2022/05/matcha_azuki_shiratama_latte_hot-1-1.png', 1);
