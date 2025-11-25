INSERT INTO products (name, price, category, quantity, created_at) VALUES
('USB-C Cable', 9.99, 'Accessories', 500, '2025-01-10 10:00:00'),
('Wireless Mouse', 24.99, 'Peripherals', 300, '2025-01-12 09:00:00'),
('Mechanical Keyboard', 89.00, 'Peripherals', 150, '2025-02-01 12:30:00'),
('Laptop Stand', 39.50, 'Accessories', 200, '2025-02-10 08:15:00'),
('4K Monitor', 299.00, 'Displays', 80, '2025-02-20 11:00:00');

INSERT INTO sales (product_id, quantity, price_at_sale, sale_date) VALUES
(1, 3, 9.99, '2025-02-15 10:00:00'),
(1, 5, 9.99, '2025-02-16 11:30:00'),
(2, 2, 24.99, '2025-02-16 14:20:00'),
(3, 1, 89.00, '2025-02-18 09:45:00'),
(3, 3, 85.00, '2025-02-20 16:05:00'),
(4, 4, 39.50, '2025-02-21 10:10:00'),
(5, 2, 299.00, '2025-02-22 13:00:00'),
(2, 4, 23.99, '2025-02-23 08:30:00');
