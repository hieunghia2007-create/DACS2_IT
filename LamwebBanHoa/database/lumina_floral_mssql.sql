-- ====================================================================
-- LUMINA LUXURY FLORAL BOUTIQUE - MICROSOFT SQL SERVER / T-SQL SCHEMA & SEED
-- Database: lumina_floral_db
-- Compatibility: SQL Server 2016, 2019, 2022, Azure SQL, SQL Express
-- ====================================================================

-- 1. TẠO CƠ SỞ DỮ LIỆU (NẾU CHƯA TỒN TẠI)
IF NOT EXISTS (SELECT * FROM sys.databases WHERE name = 'lumina_floral_db')
BEGIN
    CREATE DATABASE lumina_floral_db COLLATE Vietnamese_CI_AS;
END
GO

USE lumina_floral_db;
GO

-- 2. XÓA BẢNG CŨ NẾU ĐÃ TỒN TẠI ĐỂ TẠO LẠI SẠCH SẼ (DROP ACCORDING TO DEPENDENCY)
IF OBJECT_ID('order_status_history', 'U') IS NOT NULL DROP TABLE order_status_history;
IF OBJECT_ID('order_items', 'U') IS NOT NULL DROP TABLE order_items;
IF OBJECT_ID('orders', 'U') IS NOT NULL DROP TABLE orders;
IF OBJECT_ID('reviews', 'U') IS NOT NULL DROP TABLE reviews;
IF OBJECT_ID('product_variants', 'U') IS NOT NULL DROP TABLE product_variants;
IF OBJECT_ID('product_occasions', 'U') IS NOT NULL DROP TABLE product_occasions;
IF OBJECT_ID('product_categories', 'U') IS NOT NULL DROP TABLE product_categories;
IF OBJECT_ID('products', 'U') IS NOT NULL DROP TABLE products;
IF OBJECT_ID('occasions', 'U') IS NOT NULL DROP TABLE occasions;
IF OBJECT_ID('categories', 'U') IS NOT NULL DROP TABLE categories;
IF OBJECT_ID('addresses', 'U') IS NOT NULL DROP TABLE addresses;
IF OBJECT_ID('users', 'U') IS NOT NULL DROP TABLE users;
IF OBJECT_ID('delivery_slot_configs', 'U') IS NOT NULL DROP TABLE delivery_slot_configs;
GO

-- ====================================================================
-- 3. ĐỊNH NGHĨA CẤU TRÚC BẢNG (TABLE DEFINITIONS)
-- ====================================================================

-- 3.1 BẢNG NGƯỜI DÙNG (USERS)
CREATE TABLE users (
    id NVARCHAR(50) PRIMARY KEY,
    email NVARCHAR(255) NOT NULL UNIQUE,
    password_hash NVARCHAR(255) NOT NULL,
    full_name NVARCHAR(255) NOT NULL,
    phone NVARCHAR(50) NULL,
    avatar_url NVARCHAR(500) NULL,
    role NVARCHAR(20) NOT NULL DEFAULT 'CUSTOMER', -- 'CUSTOMER', 'ADMIN', 'FLORIST'
    refresh_token NVARCHAR(MAX) NULL,
    created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    updated_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME()
);
GO

-- 3.2 BẢNG SỔ ĐỊA CHỈ (ADDRESSES)
CREATE TABLE addresses (
    id NVARCHAR(50) PRIMARY KEY,
    user_id NVARCHAR(50) NOT NULL,
    recipient_name NVARCHAR(255) NOT NULL,
    recipient_phone NVARCHAR(50) NOT NULL,
    street_address NVARCHAR(500) NOT NULL,
    ward NVARCHAR(255) NULL,
    district NVARCHAR(255) NOT NULL,
    city NVARCHAR(255) NOT NULL DEFAULT N'TP. Hồ Chí Minh',
    is_default BIT NOT NULL DEFAULT 0,
    created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    updated_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    CONSTRAINT FK_Address_User FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
GO

-- 3.3 BẢNG LOÀI HOA (CATEGORIES)
CREATE TABLE categories (
    id NVARCHAR(50) PRIMARY KEY,
    name NVARCHAR(255) NOT NULL UNIQUE,
    slug NVARCHAR(255) NOT NULL UNIQUE,
    description NVARCHAR(MAX) NULL,
    image_url NVARCHAR(500) NULL,
    display_order INT NOT NULL DEFAULT 0,
    created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    updated_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME()
);
GO

-- 3.4 BẢNG DỊP TẶNG HOA (OCCASIONS)
CREATE TABLE occasions (
    id NVARCHAR(50) PRIMARY KEY,
    name NVARCHAR(255) NOT NULL UNIQUE,
    slug NVARCHAR(255) NOT NULL UNIQUE,
    description NVARCHAR(MAX) NULL,
    image_url NVARCHAR(500) NULL,
    display_order INT NOT NULL DEFAULT 0,
    created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    updated_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME()
);
GO

-- 3.5 BẢNG SẢN PHẨM NGHỆ THUẬT (PRODUCTS)
CREATE TABLE products (
    id NVARCHAR(50) PRIMARY KEY,
    name NVARCHAR(255) NOT NULL,
    slug NVARCHAR(255) NOT NULL UNIQUE,
    subtitle NVARCHAR(500) NULL,
    description NVARCHAR(MAX) NOT NULL,
    base_price FLOAT NOT NULL,
    stock INT NOT NULL DEFAULT 20,
    care_instructions NVARCHAR(MAX) NOT NULL,
    images NVARCHAR(MAX) NOT NULL, -- Lưu trữ mảng JSON URL ảnh
    model_3d_url NVARCHAR(500) NULL,
    is_featured BIT NOT NULL DEFAULT 0,
    is_active BIT NOT NULL DEFAULT 1,
    ratings_average FLOAT NOT NULL DEFAULT 5.0,
    ratings_count INT NOT NULL DEFAULT 0,
    created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    updated_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME()
);
GO

-- 3.6 BẢNG LIÊN KẾT SẢN PHẨM - DANH MỤC (PRODUCT_CATEGORIES)
CREATE TABLE product_categories (
    product_id NVARCHAR(50) NOT NULL,
    category_id NVARCHAR(50) NOT NULL,
    PRIMARY KEY (product_id, category_id),
    CONSTRAINT FK_ProdCat_Product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    CONSTRAINT FK_ProdCat_Category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);
GO

-- 3.7 BẢNG LIÊN KẾT SẢN PHẨM - DỊP TẶNG (PRODUCT_OCCASIONS)
CREATE TABLE product_occasions (
    product_id NVARCHAR(50) NOT NULL,
    occasion_id NVARCHAR(50) NOT NULL,
    PRIMARY KEY (product_id, occasion_id),
    CONSTRAINT FK_ProdOcc_Product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    CONSTRAINT FK_ProdOcc_Occasion FOREIGN KEY (occasion_id) REFERENCES occasions(id) ON DELETE CASCADE
);
GO

-- 3.8 BẢNG BIẾN THỂ KÍCH CỠ BÓ HOA (PRODUCT_VARIANTS)
CREATE TABLE product_variants (
    id NVARCHAR(50) PRIMARY KEY,
    product_id NVARCHAR(50) NOT NULL,
    name NVARCHAR(255) NOT NULL, -- "Size S - Nhã Nhặn", "Size M - Thanh Lịch", "Deluxe - Hoàng Gia"
    price_modifier FLOAT NOT NULL DEFAULT 0,
    stem_count INT NULL,
    dimension NVARCHAR(100) NULL,
    stock INT NOT NULL DEFAULT 10,
    is_default BIT NOT NULL DEFAULT 0,
    created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    updated_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    CONSTRAINT FK_Variant_Product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
GO

-- 3.9 BẢNG ĐƠN HÀNG (ORDERS)
CREATE TABLE orders (
    id NVARCHAR(50) PRIMARY KEY,
    order_number NVARCHAR(50) NOT NULL UNIQUE, -- "LUM-YYYYMMDD-XXXX"
    user_id NVARCHAR(50) NULL,
    subtotal FLOAT NOT NULL,
    shipping_fee FLOAT NOT NULL DEFAULT 0,
    discount_amount FLOAT NOT NULL DEFAULT 0,
    total_amount FLOAT NOT NULL,
    payment_method NVARCHAR(50) NOT NULL DEFAULT 'BANK_TRANSFER',
    payment_status NVARCHAR(50) NOT NULL DEFAULT 'PENDING',
    order_status NVARCHAR(50) NOT NULL DEFAULT 'PENDING', -- PENDING, CRAFTING, DELIVERING, COMPLETED, CANCELLED
    delivery_date DATETIME2 NOT NULL,
    delivery_time_slot NVARCHAR(255) NOT NULL,
    recipient_name NVARCHAR(255) NOT NULL,
    recipient_phone NVARCHAR(50) NOT NULL,
    shipping_address NVARCHAR(500) NOT NULL,
    sender_name NVARCHAR(255) NULL,
    sender_phone NVARCHAR(50) NULL,
    is_anonymous BIT NOT NULL DEFAULT 0,
    card_message NVARCHAR(MAX) NULL,
    card_font NVARCHAR(100) NOT NULL DEFAULT 'Cormorant',
    card_theme NVARCHAR(100) NOT NULL DEFAULT 'Pearl White & Gold',
    special_notes NVARCHAR(MAX) NULL,
    florist_notes NVARCHAR(MAX) NULL,
    created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    updated_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    CONSTRAINT FK_Order_User FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
GO

-- 3.10 BẢNG CHI TIẾT SẢN PHẨM TRONG ĐƠN (ORDER_ITEMS)
CREATE TABLE order_items (
    id NVARCHAR(50) PRIMARY KEY,
    order_id NVARCHAR(50) NOT NULL,
    product_id NVARCHAR(50) NOT NULL,
    product_variant_id NVARCHAR(50) NULL,
    product_name NVARCHAR(255) NOT NULL,
    variant_name NVARCHAR(255) NULL,
    product_image NVARCHAR(500) NULL,
    unit_price FLOAT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    total_price FLOAT NOT NULL,
    CONSTRAINT FK_OrderItem_Order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT FK_OrderItem_Product FOREIGN KEY (product_id) REFERENCES products(id),
    CONSTRAINT FK_OrderItem_Variant FOREIGN KEY (product_variant_id) REFERENCES product_variants(id) ON DELETE SET NULL
);
GO

-- 3.11 BẢNG LỊCH SỬ TIẾN ĐỘ BÓ HOA (ORDER_STATUS_HISTORY)
CREATE TABLE order_status_history (
    id NVARCHAR(50) PRIMARY KEY,
    order_id NVARCHAR(50) NOT NULL,
    status NVARCHAR(50) NOT NULL,
    title NVARCHAR(255) NOT NULL,
    note NVARCHAR(MAX) NULL,
    photo_url NVARCHAR(500) NULL,
    changed_by_user_id NVARCHAR(50) NULL,
    created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    CONSTRAINT FK_History_Order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT FK_History_User FOREIGN KEY (changed_by_user_id) REFERENCES users(id) ON DELETE SET NULL
);
GO

-- 3.12 BẢNG ĐÁNH GIÁ (REVIEWS)
CREATE TABLE reviews (
    id NVARCHAR(50) PRIMARY KEY,
    product_id NVARCHAR(50) NOT NULL,
    user_id NVARCHAR(50) NOT NULL,
    rating INT NOT NULL DEFAULT 5,
    title NVARCHAR(255) NULL,
    comment NVARCHAR(MAX) NOT NULL,
    images NVARCHAR(MAX) NULL, -- JSON array
    is_verified_purchase BIT NOT NULL DEFAULT 1,
    is_featured BIT NOT NULL DEFAULT 0,
    created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    updated_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    CONSTRAINT FK_Review_Product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    CONSTRAINT FK_Review_User FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
GO

-- 3.13 BẢNG CẤU HÌNH KHUNG GIỜ GIAO HOA (DELIVERY_SLOT_CONFIGS)
CREATE TABLE delivery_slot_configs (
    id NVARCHAR(50) PRIMARY KEY,
    label NVARCHAR(255) NOT NULL,
    start_time NVARCHAR(10) NOT NULL,
    end_time NVARCHAR(10) NOT NULL,
    max_orders INT NOT NULL DEFAULT 10,
    is_active BIT NOT NULL DEFAULT 1,
    is_express BIT NOT NULL DEFAULT 0,
    extra_fee FLOAT NOT NULL DEFAULT 0,
    created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
    updated_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME()
);
GO

-- TẠO CHỈ MỤC TỐI ƯU TRUY VẤN (INDEXES)
CREATE INDEX IX_Products_Slug ON products(slug);
CREATE INDEX IX_Products_IsActive ON products(is_active);
CREATE INDEX IX_Orders_OrderNumber ON orders(order_number);
CREATE INDEX IX_Orders_Status ON orders(order_status);
CREATE INDEX IX_Orders_UserId ON orders(user_id);
GO

-- ====================================================================
-- 4. DỮ LIỆU MẪU ĐẲNG CẤP (SEED DATA - INSERT QUERIES)
-- ====================================================================

-- 4.1 USERS (Password: Password123!)
INSERT INTO users (id, email, password_hash, full_name, phone, role, avatar_url)
VALUES 
('usr_admin', 'admin@luminaflora.vn', '$2a$10$wT3yK0qE/E9oWzN7i4qQce4eW3k7qD8K0K4Y8O4m6fL7e0q5f1eWy', N'Victoria Đặng (Creative Director)', '0909001001', 'ADMIN', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80'),
('usr_florist', 'florist@luminaflora.vn', '$2a$10$wT3yK0qE/E9oWzN7i4qQce4eW3k7qD8K0K4Y8O4m6fL7e0q5f1eWy', N'Julien Vũ (Master Florist)', '0909002002', 'FLORIST', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80'),
('usr_cust1', 'linh.dan@luxuryliving.vn', '$2a$10$wT3yK0qE/E9oWzN7i4qQce4eW3k7qD8K0K4Y8O4m6fL7e0q5f1eWy', N'Trần Linh Đan', '0908123456', 'CUSTOMER', 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=400&q=80'),
('usr_cust2', 'hoang.nam@techcorp.vn', '$2a$10$wT3yK0qE/E9oWzN7i4qQce4eW3k7qD8K0K4Y8O4m6fL7e0q5f1eWy', N'Nguyễn Hoàng Nam', '0912345678', 'CUSTOMER', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=400&q=80');

-- 4.2 ADDRESSES
INSERT INTO addresses (id, user_id, recipient_name, recipient_phone, street_address, ward, district, city, is_default)
VALUES
('addr_1', 'usr_cust1', N'Trần Linh Đan', '0908123456', N'Villa 18, Đường số 45, Thảo Điền', N'Phường Thảo Điền', N'Thành phố Thủ Đức', N'TP. Hồ Chí Minh', 1),
('addr_2', 'usr_cust2', N'Nguyễn Hoàng Nam', '0912345678', N'Căn hộ 24.08, Aqua 1, Vinhomes Golden River', N'Phường Bến Nghé', N'Quận 1', N'TP. Hồ Chí Minh', 1);

-- 4.3 DELIVERY SLOT CONFIGS
INSERT INTO delivery_slot_configs (id, label, start_time, end_time, max_orders, is_active, is_express, extra_fee)
VALUES
('slot_1', N'07:30 - 09:30 (Sương Mai - Giao sớm)', '07:30', '09:30', 8, 1, 0, 0),
('slot_2', N'10:00 - 12:00 (Buổi Trưa - Tươi mát công sở)', '10:00', '12:00', 12, 1, 0, 0),
('slot_3', N'13:30 - 15:30 (Đầu Chiều - Thanh tao)', '13:30', '15:30', 10, 1, 0, 0),
('slot_4', N'16:00 - 18:00 (Hoàng Hôn - Bất ngờ ngọt ngào)', '16:00', '18:00', 15, 1, 0, 0),
('slot_5', N'18:30 - 21:00 (Dạ Yến - Lãng mạn đêm)', '18:30', '21:00', 8, 1, 1, 50000);

-- 4.4 CATEGORIES
INSERT INTO categories (id, name, slug, description, image_url, display_order)
VALUES
('cat_rose', N'Hoa Hồng (Ecuador & David Austin)', 'hoa-hong-nhap-khau', N'Những đóa hồng Ecuador thân gỗ cao vút và hồng ngoại David Austin.', 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80', 1),
('cat_peony', N'Hoa Mẫu Đơn (Sarah Bernhardt Peony)', 'hoa-mau-don-peony', N'Biểu tượng của vẻ đẹp vương giả với từng lớp cánh bồng bềnh như lụa mềm.', 'https://images.unsplash.com/photo-1526047932273-341f2a7631f9?auto=format&fit=crop&w=800&q=80', 2),
('cat_tulip', N'Hoa Tulip Hà Lan Song Sắc', 'hoa-tulip-ha-lan', N'Tuyển chọn từ những cánh đồng hoa Keukenhof lừng danh.', 'https://images.unsplash.com/photo-1520763185298-1b434c919102?auto=format&fit=crop&w=800&q=80', 3),
('cat_hydrangea', N'Hoa Cẩm Tú Cầu Nhật Bản', 'hoa-cam-tu-cau-nhap-khau', N'Đóa hoa tròn đầy viên mãn, gam màu pastel khói nhẹ nhàng.', 'https://images.unsplash.com/photo-1508610048659-a06b669e3321?auto=format&fit=crop&w=800&q=80', 4),
('cat_orchid', N'Lan Hồ Điệp Nguyệt Bạch', 'lan-ho-diep-quy-phai', N'Cành hoa uốn lượn phong thủy, thanh tao quý phái.', 'https://images.unsplash.com/photo-1567696911980-2eed69a46042?auto=format&fit=crop&w=800&q=80', 5);

-- 4.5 OCCASIONS
INSERT INTO occasions (id, name, slug, description, image_url, display_order)
VALUES
('occ_bday', N'Sinh Nhật Rạng Rỡ', 'sinh-nhat', N'Gửi trao nguồn năng lượng tích cực và những lời chúc tuổi mới.', 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=800&q=80', 1),
('occ_anniv', N'Kỷ Niệm Tình Yêu & Cầu Hôn', 'ky-niem-cau-hon', N'Tôn vinh hành trình đồng điệu của hai trái tim.', 'https://images.unsplash.com/photo-1522748906645-95d8adfd52c7?auto=format&fit=crop&w=800&q=80', 2),
('occ_opening', N'Khai Trương & Khánh Thành', 'khai-truong-phu-quy', N'Lời chúc thịnh vượng, phát đạt và đại cát đại lợi.', 'https://images.unsplash.com/photo-1582794543139-8ac9cb0f7b11?auto=format&fit=crop&w=800&q=80', 3),
('occ_thanks', N'Tri Ân & Cảm Ơn', 'tri-an-cam-on', N'Sự chân thành gửi đến những người đã luôn nâng đỡ.', 'https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&w=800&q=80', 4);

-- 4.6 PRODUCTS
INSERT INTO products (id, name, slug, subtitle, description, base_price, stock, care_instructions, images, is_featured, ratings_average, ratings_count)
VALUES
(
  'prod_peony',
  N'Sarah Bernhardt Peony - Vương Giả Paris',
  'sarah-bernhardt-peony-vuong-gia-paris',
  N'Tuyệt tác Mẫu đơn hồng phấn kết hợp lá bạc Dollar và cỏ đồng nội châu Âu',
  N'Được mệnh danh là nữ hoàng của thế giới hoa, mang tone màu hồng phấn đất ngọt ngào kết hợp cùng sắc trắng Alabaster tinh khôi. Mỗi bông hoa khi bung nở có đường kính lên tới 18-20cm, tỏa hương thơm ngát tựa sương mai.',
  2850000,
  15,
  N'1. Cắt gốc chéo 45 độ trước khi cắm vào bình nước sạch. 2. Pha gói dưỡng hoa Chrysal vào 1 lít nước mát. 3. Đặt bình hoa nơi râm mát.',
  '["https://images.unsplash.com/photo-1526047932273-341f2a7631f9?auto=format&fit=crop&w=1200&q=85","https://images.unsplash.com/photo-1561181286-d3fee7d55364?auto=format&fit=crop&w=1200&q=85"]',
  1,
  5.0,
  1
),
(
  'prod_rose',
  N'Juliet Garden Rose & Eucalyptus - Giấc Mơ Nàng Thơ',
  'juliet-garden-rose-giac-mo-nang-tho',
  N'Hồng ngoại David Austin màu đào mật ong quý phái',
  N'Juliet Rose - đóa hoa có giá trị đắt đỏ và danh giá bậc nhất thế giới hoa cưới hoàng gia Anh Quốc. Với cấu trúc xoáy tâm hoa hoàn hảo hơn 90 cánh xếp tầng lớp.',
  2450000,
  20,
  N'1. Dùng nước lọc tinh khiết pha dưỡng hoa. 2. Nhẹ nhàng gỡ lớp lưới bảo vệ cánh hoa sau 30 phút. 3. Phun sương nhẹ vào sáng sớm.',
  '["https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1200&q=85"]',
  1,
  5.0,
  1
),
(
  'prod_tulip',
  N'Dutch Sunset Tulips - Thanh Âm Mùa Xuân Hà Lan',
  'dutch-sunset-tulips-thanh-am-mua-xuan',
  N'Bó Tulip phối sắc cam san hô, hồng phấn và trắng tinh tế',
  N'Được vận chuyển trực tiếp bằng đường hàng không kiểm soát nhiệt độ từ Hà Lan. Những búp Tulip vươn mình đón ánh sáng với độ căng mọng tuyệt hảo.',
  1950000,
  25,
  N'1. Tulip tiếp tục phát triển chiều dài sau khi cắt cắm. 2. Thêm vài viên đá lạnh vào bình nước mỗi sáng.',
  '["https://images.unsplash.com/photo-1520763185298-1b434c919102?auto=format&fit=crop&w=1200&q=85"]',
  1,
  5.0,
  1
);

-- 4.7 PRODUCT CATEGORIES & OCCASIONS
INSERT INTO product_categories (product_id, category_id)
VALUES 
('prod_peony', 'cat_peony'),
('prod_rose', 'cat_rose'),
('prod_tulip', 'cat_tulip');

INSERT INTO product_occasions (product_id, occasion_id)
VALUES 
('prod_peony', 'occ_bday'),
('prod_peony', 'occ_anniv'),
('prod_rose', 'occ_anniv'),
('prod_tulip', 'occ_bday');

-- 4.8 PRODUCT VARIANTS
INSERT INTO product_variants (id, product_id, name, price_modifier, stem_count, dimension, stock, is_default)
VALUES
('var_peony_s', 'prod_peony', N'Size S - Nhã Nhặn (10 Bông)', 0, 10, '35x45 cm', 10, 1),
('var_peony_m', 'prod_peony', N'Size M - Thanh Lịch (16 Bông)', 1200000, 16, '45x55 cm', 8, 0),
('var_peony_l', 'prod_peony', N'Size L - Đẳng Cấp (25 Bông)', 2600000, 25, '55x65 cm', 5, 0),
('var_peony_dlx', 'prod_peony', N'Deluxe - Hoàng Gia (35 Bông & Bình Pha Lê)', 4800000, 35, '65x75 cm', 3, 0),
('var_rose_s', 'prod_rose', N'Size S - Nhã Nhặn (15 Cành)', 0, 15, '35x50 cm', 10, 1),
('var_rose_m', 'prod_rose', N'Size M - Thanh Lịch (25 Cành)', 950000, 25, '45x60 cm', 8, 0),
('var_tulip_s', 'prod_tulip', N'Size Tiêu Chuẩn (20 Cành)', 0, 20, '30x45 cm', 15, 1),
('var_tulip_m', 'prod_tulip', N'Size Cao Cấp (35 Cành)', 800000, 35, '40x55 cm', 10, 0);

-- 4.9 SAMPLE ORDERS (LIFECYCLE)
INSERT INTO orders (
    id, order_number, user_id, subtotal, shipping_fee, discount_amount, total_amount,
    payment_method, payment_status, order_status, delivery_date, delivery_time_slot,
    recipient_name, recipient_phone, shipping_address, sender_name, sender_phone,
    is_anonymous, card_message, card_font, card_theme, special_notes, florist_notes
)
VALUES
(
    'ord_crafting',
    'LUM-20261019-001',
    'usr_cust1',
    4050000, 0, 0, 4050000,
    'BANK_TRANSFER', 'PAID', 'CRAFTING',
    '2026-10-20 10:00:00',
    N'10:00 - 12:00 (Buổi Trưa - Tươi mát công sở)',
    N'Đỗ Mỹ Linh', '0938112233',
    N'Tầng 12, Deutsches Haus, 33 Lê Duẩn, Bến Nghé, Quận 1, TP. HCM',
    N'Trần Linh Đan', '0908123456',
    0,
    N'Chúc mừng sinh nhật cô bạn thân nhất trần đời! Mong nụ cười của cậu sẽ luôn bừng nở rạng rỡ như những đóa Peony này nhé.',
    'Cormorant', 'Pearl White & Gold Embossed',
    N'Giao trong giờ hành chính, gọi trước 10 phút.',
    N'Đã tuyển 16 cành Peony hồng nhập mới sáng nay, cánh hoa hé nở 60%.'
),
(
    'ord_delivering',
    'LUM-20261019-002',
    'usr_cust2',
    2400000, 50000, 100000, 2350000,
    'VNPAY', 'PAID', 'DELIVERING',
    '2026-10-19 16:00:00',
    N'16:00 - 18:00 (Hoàng Hôn - Bất ngờ ngọt ngào)',
    N'Vũ Hoàng Yến', '0977889900',
    N'Villa Riviera, 60 Giang Văn Minh, An Phú, TP. Thủ Đức, TP. HCM',
    N'Người hâm mộ bí mật', '0912345678',
    1,
    N'Mừng kỷ niệm 1 năm ngày ta vô tình gặp gỡ tại quán quen. Cảm ơn em đã bước vào cuộc sống của anh.',
    'Playfair', 'Botanical Velvet',
    N'Khách yêu cầu ẩn danh tuyệt đối.',
    N'Đã hoàn thiện nơ lụa màu Dusty Rose, hoa được đặt trong thùng bảo ôn giữ ẩm 18°C.'
);

-- 4.10 ORDER ITEMS
INSERT INTO order_items (id, order_id, product_id, product_variant_id, product_name, variant_name, product_image, unit_price, quantity, total_price)
VALUES
('item_1', 'ord_crafting', 'prod_peony', 'var_peony_m', N'Sarah Bernhardt Peony - Vương Giả Paris', N'Size M - Thanh Lịch (16 Bông)', 'https://images.unsplash.com/photo-1526047932273-341f2a7631f9?auto=format&fit=crop&w=800&q=80', 4050000, 1, 4050000),
('item_2', 'ord_delivering', 'prod_rose', 'var_rose_s', N'Juliet Garden Rose & Eucalyptus - Giấc Mơ Nàng Thơ', N'Size S - Nhã Nhặn (15 Cành)', 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80', 2450000, 1, 2450000);

-- 4.11 ORDER STATUS HISTORY (TIMELINE)
INSERT INTO order_status_history (id, order_id, status, title, note, photo_url, changed_by_user_id)
VALUES
('hist_1', 'ord_crafting', 'PENDING', N'Đơn hàng đã được tiếp nhận', N'Hệ thống đã xác nhận thanh toán qua Chuyển khoản VietQR.', NULL, 'usr_admin'),
('hist_2', 'ord_crafting', 'CRAFTING', N'Master Florist đang thực hiện cắm hoa', N'Nghệ nhân Julien Vũ đang tỉa cành, chọn hoa tươi trong phòng lạnh và tạo hình bó hoa.', 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?auto=format&fit=crop&w=800&q=80', 'usr_florist'),
('hist_3', 'ord_delivering', 'PENDING', N'Đơn hàng thanh toán VNPAY thành công', N'Mã giao dịch VNPAY #882910.', NULL, 'usr_admin'),
('hist_4', 'ord_delivering', 'CRAFTING', N'Hoàn thiện tác phẩm hoa', N'Master Florist đã hoàn thiện bó hoa và thiệp viết tay theo yêu cầu.', NULL, 'usr_florist'),
('hist_5', 'ord_delivering', 'DELIVERING', N'Chuyên viên giao hoa Lumina đang trên đường', N'Bó hoa được đặt trong thùng bảo ôn giữ nhiệt độ 18°C để đảm bảo độ tươi tuyệt đối.', NULL, 'usr_admin');

-- 4.12 REVIEWS
INSERT INTO reviews (id, product_id, user_id, rating, title, comment, images, is_verified_purchase, is_featured)
VALUES
('rev_1', 'prod_peony', 'usr_cust1', 5, N'Đẹp vượt mong đợi, hoa thơm nức phòng', N'Bó Peony to khổng lồ, cánh hoa mịn như lụa. Dịch vụ theo dõi tiến độ cắm hoa real-time rất yên tâm và chuyên nghiệp!', '["https://images.unsplash.com/photo-1526047932273-341f2a7631f9?auto=format&fit=crop&w=800&q=80"]', 1, 1);
GO

PRINT N'🌸 [Lumina Floral Boutique] Đã khởi tạo thành công toàn bộ Database và Dữ liệu mẫu trên Microsoft SQL Server!';
GO
