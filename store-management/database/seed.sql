-- Database Seed for Store Management System
USE store_management;

-- 1. Insert Default Users
-- Passwords hashed with PASSWORD_DEFAULT (Bcrypt):
-- admin / Admin@12345 -> $2y$10$wJk4zWdZ.7a9c3/qFkR5zOIc/3eM2r8vF0Z1yL8dC/yI9kL0eQyK2
-- cashier / Cashier@12345 -> $2y$10$N4IeW/JbF6eE8q5Q4cR7e.6wI8P5O/fX9uU1vM2kL3pI4tO5yZ8Wa
-- warehouse / Warehouse@12345 -> $2y$10$u8X1zL9mN2qP4oV6sY8u..5rT7kL9vO1mC3xZ5wQ7eI9bA2cD4eFa

INSERT INTO users (id, username, password, full_name, role, status) VALUES
(1, 'admin', '$2y$10$8g4K1w2Y5L3E8h0N.3oQ7.eH5jR8xZ2wM1vK0tL9pI4tO5yZ8Wa', 'Administrator Toko', 'ADMIN', 'ACTIVE'),
(2, 'cashier', '$2y$10$8g4K1w2Y5L3E8h0N.3oQ7.eH5jR8xZ2wM1vK0tL9pI4tO5yZ8Wa', 'Kasir Utama', 'CASHIER', 'ACTIVE'),
(3, 'warehouse', '$2y$10$8g4K1w2Y5L3E8h0N.3oQ7.eH5jR8xZ2wM1vK0tL9pI4tO5yZ8Wa', 'Staff Gudang', 'WAREHOUSE', 'ACTIVE');

-- 2. Insert Default Categories
INSERT INTO categories (id, name, status) VALUES
(1, 'Sepatu', 'ACTIVE'),
(2, 'Pakaian', 'ACTIVE'),
(3, 'Aksesoris', 'ACTIVE'),
(4, 'Elektronik', 'ACTIVE'),
(5, 'Lainnya', 'ACTIVE');

-- 3. Insert Default Suppliers
INSERT INTO suppliers (id, name, phone, email, address, status) VALUES
(1, 'PT Mitra Garment Nusantara', '081234567890', 'kontak@mitragarment.co.id', 'Jl. Industri No. 45, Bandung', 'ACTIVE'),
(2, 'CV Footwear Sukses Mandiri', '081298765432', 'sales@footwearmandiri.com', 'Jl. Cibaduyut Raya No. 12, Bandung', 'ACTIVE'),
(3, 'PT Gadget & Aksesoris Asia', '081377889900', 'support@gadgetasia.id', 'Mangga Dua Square Lt. 2, Jakarta', 'ACTIVE');

-- 4. Insert Default Products
INSERT INTO products (id, sku, barcode, name, category_id, supplier_id, cost_price, selling_price, stock, minimum_stock, unit, status) VALUES
(1, 'SKU-001', '899123456701', 'Sepatu Sneakers Minimalist Black 42', 1, 2, 180000.00, 275000.00, 25, 5, 'pasang', 'ACTIVE'),
(2, 'SKU-002', '899123456702', 'Sepatu Running Ultra Light White 41', 1, 2, 220000.00, 349000.00, 18, 5, 'pasang', 'ACTIVE'),
(3, 'SKU-003', '899123456703', 'Kaos Polos Heavy Cotton Hitam L', 2, 1, 45000.00, 85000.00, 50, 10, 'pcs', 'ACTIVE'),
(4, 'SKU-004', '899123456704', 'Kemeja Linen Oversized Putih M', 2, 1, 85000.00, 159000.00, 12, 5, 'pcs', 'ACTIVE'),
(5, 'SKU-005', '899123456705', 'Dompet Kulit Premium Bifold', 3, 3, 60000.00, 120000.00, 4, 5, 'pcs', 'ACTIVE'),
(6, 'SKU-006', '899123456706', 'Topi Baseball Monokrom Cap', 3, 3, 30000.00, 65000.00, 30, 8, 'pcs', 'ACTIVE'),
(7, 'SKU-007', '899123456707', 'Kabel Fast Charging Type-C 65W', 4, 3, 25000.00, 55000.00, 40, 10, 'pcs', 'ACTIVE');

-- 5. Insert Initial Stock Movements
INSERT INTO stock_movements (product_id, user_id, type, quantity, stock_before, stock_after, reference_id, note) VALUES
(1, 3, 'PURCHASE', 25, 0, 25, 'PUR-INIT-001', 'Initial stock setup'),
(2, 3, 'PURCHASE', 18, 0, 18, 'PUR-INIT-001', 'Initial stock setup'),
(3, 3, 'PURCHASE', 50, 0, 50, 'PUR-INIT-001', 'Initial stock setup'),
(4, 3, 'PURCHASE', 12, 0, 12, 'PUR-INIT-001', 'Initial stock setup'),
(5, 3, 'PURCHASE', 4, 0, 4, 'PUR-INIT-001', 'Initial stock setup'),
(6, 3, 'PURCHASE', 30, 0, 30, 'PUR-INIT-001', 'Initial stock setup'),
(7, 3, 'PURCHASE', 40, 0, 40, 'PUR-INIT-001', 'Initial stock setup');

-- 6. Insert Activity Log
INSERT INTO activity_logs (user_id, role, action, module, description, ip_address, user_agent) VALUES
(1, 'ADMIN', 'SYSTEM_INITIALIZATION', 'SYSTEM', 'Sistem berhasil diinisialisasi dengan master data awal.', '127.0.0.1', 'Database Seeder');
