SET NAMES utf8mb4;

INSERT INTO categories (id, name, description) VALUES
(1, 'Quạt đứng', 'Quạt cây dùng cho phòng khách, phòng ngủ và văn phòng'),
(2, 'Quạt để bàn', 'Quạt nhỏ gọn đặt bàn học, bàn làm việc'),
(3, 'Quạt trần', 'Quạt trần trang trí, lưu thông gió cho không gian lớn'),
(4, 'Quạt treo tường', 'Quạt tiết kiệm diện tích, phù hợp cửa hàng và phòng nhỏ'),
(5, 'Quạt không cánh', 'Quạt hiện đại, an toàn và dễ vệ sinh')
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description);

INSERT INTO products (id, sku, name, category_id, brand, model, power_w, wind_levels, price, cost_price, stock_qty, image_url, status) VALUES
(1, 'KF-01', 'Quạt đứng Kimson KF-01', 1, 'Kimson', 'KF-01', 55, 5, 2250000, 1850000, 24, 'https://images.pexels.com/photos/4389919/pexels-photo-4389919.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling'),
(2, 'KF-02', 'Quạt để bàn Kimson KF-02', 2, 'Kimson', 'KF-02', 35, 4, 1350000, 980000, 38, 'https://images.pexels.com/photos/8102643/pexels-photo-8102643.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling'),
(3, 'KF-03', 'Quạt trần Kimson KF-03', 3, 'Kimson', 'KF-03', 70, 6, 4600000, 3900000, 12, 'https://images.pexels.com/photos/10099328/pexels-photo-10099328.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling'),
(4, 'KF-04', 'Quạt treo tường Kimson KF-04', 4, 'Kimson', 'KF-04', 45, 3, 980000, 720000, 30, 'https://images.pexels.com/photos/3204515/pexels-photo-3204515.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling'),
(5, 'KF-05', 'Quạt không cánh Kimson KF-05', 5, 'Kimson', 'KF-05', 42, 8, 3650000, 3000000, 16, 'https://images.pexels.com/photos/8423024/pexels-photo-8423024.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling'),
(6, 'KF-06', 'Quạt điều hòa Kimson KF-06', 1, 'Kimson', 'KF-06', 90, 4, 2890000, 2400000, 10, 'https://images.pexels.com/photos/3110320/pexels-photo-3110320.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling'),
(7, 'KF-07', 'Quạt tháp Kimson KF-07', 5, 'Kimson', 'KF-07', 38, 8, 2450000, 1950000, 18, 'https://images.pexels.com/photos/35430057/pexels-photo-35430057.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling'),
(8, 'KF-08', 'Quạt mini Kimson KF-08', 2, 'Kimson', 'KF-08', 18, 3, 650000, 420000, 55, 'https://images.pexels.com/photos/4355932/pexels-photo-4355932.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling'),
(9, 'KF-09', 'Quạt công nghiệp Kimson KF-09', 1, 'Kimson', 'KF-09', 120, 3, 3200000, 2600000, 9, 'https://images.pexels.com/photos/4940602/pexels-photo-4940602.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling'),
(10, 'KF-10', 'Quạt hộp Kimson KF-10', 2, 'Kimson', 'KF-10', 40, 3, 890000, 620000, 40, 'https://images.pexels.com/photos/37184164/pexels-photo-37184164.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling'),
(11, 'KF-11', 'Quạt phun sương Kimson KF-11', 1, 'Kimson', 'KF-11', 95, 4, 3350000, 2700000, 14, 'https://images.pexels.com/photos/6699793/pexels-photo-6699793.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling'),
(12, 'KF-12', 'Quạt thông gió Kimson KF-12', 4, 'Kimson', 'KF-12', 30, 1, 760000, 510000, 36, 'https://images.pexels.com/photos/20653852/pexels-photo-20653852.jpeg?auto=compress&cs=tinysrgb&w=900', 'selling')
ON DUPLICATE KEY UPDATE
name = VALUES(name),
category_id = VALUES(category_id),
brand = VALUES(brand),
model = VALUES(model),
power_w = VALUES(power_w),
wind_levels = VALUES(wind_levels),
price = VALUES(price),
cost_price = VALUES(cost_price),
stock_qty = VALUES(stock_qty),
image_url = VALUES(image_url),
status = VALUES(status);

INSERT INTO customers (id, full_name, phone, email, address) VALUES
(1, 'Nguyễn Văn An', '0901234567', 'an.nguyen@example.com', '12 Nguyễn Trãi, Thanh Xuân, Hà Nội'),
(2, 'Trần Thị Bình', '0912345678', 'binh.tran@example.com', '25 Lê Lợi, Quận 1, TP.HCM'),
(3, 'Lê Minh Cường', '0987654321', 'cuong.le@example.com', '88 Hải Phòng, Đà Nẵng')
ON DUPLICATE KEY UPDATE
full_name = VALUES(full_name),
phone = VALUES(phone),
email = VALUES(email),
address = VALUES(address);

INSERT INTO roles (id, name, description) VALUES
(4, 'customer', 'Tài khoản khách hàng')
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description);

UPDATE users
SET password_hash = '$2y$10$zi1SxHCvgjl1dgLjehzrS.lWxJD0nG5R80aPRMNgTnwaR1/xjZgcK',
    full_name = 'Quản trị viên',
    status = 'active'
WHERE username = 'admin';

INSERT INTO users (id, username, email, password_hash, full_name, phone, status) VALUES
(2, 'khach', 'khach@example.com', '$2y$10$nIv0KXcOXlvjNP7pPGopFuvZq1beADz.oj93jMrOfRHBU2s9eYkZK', 'Khách hàng demo', '0911111111', 'active')
ON DUPLICATE KEY UPDATE
email = VALUES(email),
password_hash = VALUES(password_hash),
full_name = VALUES(full_name),
phone = VALUES(phone),
status = VALUES(status);

INSERT INTO user_roles (user_id, role_id) VALUES
(1, 1),
(2, 4)
ON DUPLICATE KEY UPDATE user_id = VALUES(user_id), role_id = VALUES(role_id);

DELETE ur
FROM user_roles ur
INNER JOIN users u ON u.id = ur.user_id
WHERE u.username <> 'admin' AND ur.role_id <> 4;

INSERT IGNORE INTO user_roles (user_id, role_id)
SELECT id, 4
FROM users
WHERE username <> 'admin';

INSERT INTO orders (id, order_code, customer_id, created_by, order_date, status, subtotal, discount_amount, total_amount, payment_method, payment_status, note) VALUES
(1, 'DH-20260531001', 1, 1, '2026-05-31 09:00:00', 'confirmed', 3600000, 0, 3600000, 'cash', 'paid', 'Giao giờ hành chính'),
(2, 'DH-20260531002', 2, 1, '2026-05-31 10:15:00', 'pending', 4600000, 200000, 4400000, 'bank_transfer', 'unpaid', 'Khách cần tư vấn lắp đặt quạt trần')
ON DUPLICATE KEY UPDATE
customer_id = VALUES(customer_id),
status = VALUES(status),
subtotal = VALUES(subtotal),
discount_amount = VALUES(discount_amount),
total_amount = VALUES(total_amount),
payment_method = VALUES(payment_method),
payment_status = VALUES(payment_status),
note = VALUES(note);

INSERT INTO order_items (id, order_id, product_id, quantity, unit_price, discount_amount, line_total) VALUES
(1, 1, 1, 1, 2250000, 0, 2250000),
(2, 1, 2, 1, 1350000, 0, 1350000),
(3, 2, 3, 1, 4600000, 0, 4600000)
ON DUPLICATE KEY UPDATE
order_id = VALUES(order_id),
product_id = VALUES(product_id),
quantity = VALUES(quantity),
unit_price = VALUES(unit_price),
discount_amount = VALUES(discount_amount),
line_total = VALUES(line_total);
