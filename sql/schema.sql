-- Tạo database
CREATE DATABASE IF NOT EXISTS phone_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE phone_store;

-- Bảng admin (BẮT BUỘC - để đăng nhập quản lý)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bảng sản phẩm
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    brand VARCHAR(50),
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    specifications TEXT,
    stock INT DEFAULT 0,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bảng đơn hàng
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_address TEXT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'shipping', 'completed', 'cancelled') DEFAULT 'pending',
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bảng chi tiết đơn hàng
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert dữ liệu mẫu admin (password: admin123 - không hash)
INSERT INTO admins (username, password, full_name) VALUES
('admin', 'admin123', 'Administrator');

-- Insert dữ liệu mẫu sản phẩm
INSERT INTO products (name, brand, price, description, specifications, stock, image_url) VALUES
('iPhone 15 Pro Max', 'Apple', 29990000, 'iPhone 15 Pro Max với chip A17 Pro mạnh mẽ', 'Màn hình: 6.7 inch, RAM: 8GB, Bộ nhớ: 256GB, Camera: 48MP', 50, '/Web_dien_thoai/assets/images/iphone-15-pro-max_2__5_2_1_1.webp'),
('Samsung Galaxy S24 Ultra', 'Samsung', 26990000, 'Galaxy S24 Ultra với bút S Pen tích hợp', 'Màn hình: 6.8 inch, RAM: 12GB, Bộ nhớ: 512GB, Camera: 200MP', 45, '/Web_dien_thoai/assets/images/samsung-galaxy-s24-ultra-12gb-256gb-da-kich-hoat-den.webp'),
('Xiaomi 14 Pro', 'Xiaomi', 18990000, 'Xiaomi 14 Pro với camera Leica', 'Màn hình: 6.73 inch, RAM: 12GB, Bộ nhớ: 256GB, Camera: 50MP', 60, '/Web_dien_thoai/assets/images/xiaomi-14_2__2_1.png'),
('OPPO Find X7 Ultra', 'OPPO', 22990000, 'OPPO Find X7 Ultra camera chuyên nghiệp', 'Màn hình: 6.82 inch, RAM: 16GB, Bộ nhớ: 512GB, Camera: 50MP', 30, '/Web_dien_thoai/assets/images/oppo_find_x7_ultra.jpg'),
('Vivo X100 Pro', 'Vivo', 19990000, 'Vivo X100 Pro với công nghệ sạc nhanh', 'Màn hình: 6.78 inch, RAM: 12GB, Bộ nhớ: 256GB, Camera: 50MP', 40, '/Web_dien_thoai/assets/images/dien-thoai-vivo-x100-pro_1__2.webp');

-- Insert đơn hàng mẫu
INSERT INTO orders (customer_name, customer_phone, customer_address, total_amount, status, note) VALUES
('Nguyễn Văn A', '0901234567', '123 Đường ABC, Quận 1, TP.HCM', 29990000, 'completed', 'Giao giờ hành chính'),
('Trần Thị B', '0912345678', '456 Đường XYZ, Quận 2, TP.HCM', 45980000, 'completed', NULL),
('Lê Văn C', '0923456789', '789 Đường DEF, Quận 3, TP.HCM', 18990000, 'pending', 'Giao cuối tuần');

-- Insert chi tiết đơn hàng mẫu
INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal) VALUES
(1, 1, 'iPhone 15 Pro Max', 29990000, 1, 29990000),
(2, 1, 'iPhone 15 Pro Max', 29990000, 1, 29990000),
(2, 3, 'Xiaomi 14 Pro', 18990000, 1, 18990000),
(3, 3, 'Xiaomi 14 Pro', 18990000, 1, 18990000);