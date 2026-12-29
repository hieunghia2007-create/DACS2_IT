<?php
// Lumina Floral Boutique - Database Seeder (Multi-Database Support)

function SeedDatabase(PDO $pdo, string $driver = 'sqlite') {
    // If SQLite, run schema first
    if ($driver === 'sqlite') {
        $schemaSql = file_get_contents(__DIR__ . '/schema_sqlite.sql');
        $pdo->exec($schemaSql);
    }

    // Check if products already exist
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    if ($stmt && (int)$stmt->fetchColumn() > 0) {
        return; // Already seeded
    }

    $now = date('Y-m-d H:i:s');
    $passwordHash = password_hash('Password123!', PASSWORD_BCRYPT);

    // 1. Users
    $users = [
        ['usr_admin', 'admin@luminaflora.vn', $passwordHash, 'Victoria Đặng (Creative Director)', '0909001001', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80', 'ADMIN'],
        ['usr_florist', 'florist@luminaflora.vn', $passwordHash, 'Julien Vũ (Master Florist)', '0909002002', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80', 'FLORIST'],
        ['usr_cust1', 'linh.dan@luxuryliving.vn', $passwordHash, 'Trần Linh Đan', '0908123456', 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=400&q=80', 'CUSTOMER'],
    ];

    $uStmt = $pdo->prepare("INSERT OR REPLACE INTO users (id, email, password_hash, full_name, phone, avatar_url, role, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($driver === 'mysql') {
        $uStmt = $pdo->prepare("INSERT INTO users (id, email, password_hash, full_name, phone, avatar_url, role, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE full_name=VALUES(full_name)");
    }
    foreach ($users as $u) {
        $uStmt->execute([$u[0], $u[1], $u[2], $u[3], $u[4], $u[5], $u[6], $now, $now]);
    }

    // Addresses
    $addrStmt = $pdo->prepare("INSERT OR IGNORE INTO addresses (id, user_id, recipient_name, recipient_phone, street_address, ward, district, city, is_default, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($driver === 'mysql') {
        $addrStmt = $pdo->prepare("INSERT IGNORE INTO addresses (id, user_id, recipient_name, recipient_phone, street_address, ward, district, city, is_default, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    }
    $addrStmt->execute(['addr_1', 'usr_cust1', 'Trần Linh Đan', '0908123456', 'Villa 18, Đường số 45, Thảo Điền', 'Phường Thảo Điền', 'Thành phố Thủ Đức', 'TP. Hồ Chí Minh', 1, $now, $now]);

    // 2. Categories
    $categories = [
        ['cat_peony', 'Hoa Mẫu Đơn (Peony)', 'peony', 'Biểu tượng của sự quyền quý, vương giả và cuộc sống viên mãn.', 'assets/images/ai_bouquets/peony_box.jpg', 1],
        ['cat_rose', 'Hoa Hồng Ecuador', 'rose', 'Tuyển chọn từ những nông trại núi lửa cao nhất thế giới với cánh nhung dày thắm.', 'assets/images/ai_bouquets/rose_moncheri.jpg', 2],
        ['cat_tulip', 'Hoa Tulip Hà Lan', 'tulip', 'Vẻ đẹp thanh tao, tinh khôi với dáng hoa uốn lượn tự nhiên độc bản.', 'assets/images/ai_bouquets/tulip_korean.jpg', 3],
        ['cat_hydrangea', 'Hoa Cẩm Tú Cầu', 'hydrangea', 'Những cụm hoa bồng bềnh như mây, mang sắc xanh lam pastel kỳ ảo.', 'assets/images/ai_bouquets/hydrangea_blue.jpg', 4],
        ['cat_orchid', 'Hoa Lan Hồ Điệp', 'orchid', 'Tuyệt tác của thiên nhiên với những cánh hoa đối xứng hoàn mỹ.', 'assets/images/ai_bouquets/phalaenopsis_white.jpg', 5],
    ];

    $catStmt = $pdo->prepare("INSERT OR REPLACE INTO categories (id, name, slug, description, image_url, display_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($driver === 'mysql') {
        $catStmt = $pdo->prepare("INSERT INTO categories (id, name, slug, description, image_url, display_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name)");
    }
    foreach ($categories as $c) {
        $catStmt->execute([$c[0], $c[1], $c[2], $c[3], $c[4], $c[5], $now, $now]);
    }

    // 3. Occasions
    $occasions = [
        ['occ_birthday', 'Sinh Nhật Thượng Lưu', 'birthday', 'Khoảnh khắc rực rỡ ghi dấu tuổi mới thăng hoa.', 'assets/images/ai_bouquets/peony_box.jpg', 1],
        ['occ_anniversary', 'Kỷ Niệm Tình Yêu', 'anniversary', 'Tôn vinh những năm tháng đồng hành sâu sắc và nồng thắm.', 'assets/images/ai_bouquets/rose_moncheri.jpg', 2],
        ['occ_opening', 'Khai Trương Đại Cát', 'grand-opening', 'Mang lại vượng khí, tài lộc dồi dào và khởi đầu rực rỡ.', 'assets/images/ai_bouquets/phalaenopsis_white.jpg', 3],
        ['occ_romantic', 'Lời Tỏ Tình Lãng Mạn', 'romantic', 'Khi mọi ngôn từ đều nhường chỗ cho sắc hoa nồng cháy.', 'assets/images/ai_bouquets/rose_red.jpg', 4],
        ['occ_gratitude', 'Tri Ân & Kính Trọng', 'gratitude', 'Bày tỏ tấm lòng biết ơn trang trọng gửi đến đối tác và đấng sinh thành.', 'assets/images/ai_bouquets/tulip_korean.jpg', 5],
    ];

    $occStmt = $pdo->prepare("INSERT OR REPLACE INTO occasions (id, name, slug, description, image_url, display_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($driver === 'mysql') {
        $occStmt = $pdo->prepare("INSERT INTO occasions (id, name, slug, description, image_url, display_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name)");
    }
    foreach ($occasions as $o) {
        $occStmt->execute([$o[0], $o[1], $o[2], $o[3], $o[4], $o[5], $now, $now]);
    }

    // 4. Delivery Slots
    $slots = [
        ['slot_1', '07:30 - 09:30 (Sương Mai - Giao sớm)', '07:30', '09:30', 10, 1, 0, 0],
        ['slot_2', '10:00 - 12:00 (Buổi Trưa - Tươi mát công sở)', '10:00', '12:00', 15, 1, 0, 0],
        ['slot_3', '13:30 - 15:30 (Đầu Chiều - Thanh tao trang nhã)', '13:30', '15:30', 15, 1, 0, 0],
        ['slot_4', '16:30 - 18:30 (Hoàng Hôn - Tan tầm ngọt ngào)', '16:30', '18:30', 12, 1, 0, 0],
        ['slot_5', '19:30 - 21:30 (Dạ Yến - Sang trọng bất ngờ)', '19:30', '21:30', 8, 1, 1, 50000],
    ];

    $slotStmt = $pdo->prepare("INSERT OR REPLACE INTO delivery_slot_configs (id, label, start_time, end_time, max_orders, is_active, is_express, extra_fee, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($driver === 'mysql') {
        $slotStmt = $pdo->prepare("INSERT INTO delivery_slot_configs (id, label, start_time, end_time, max_orders, is_active, is_express, extra_fee, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE label=VALUES(label)");
    }
    foreach ($slots as $s) {
        $slotStmt->execute([$s[0], $s[1], $s[2], $s[3], $s[4], $s[5], $s[6], $s[7], $now, $now]);
    }

    // 5. Products & Variants & Taxonomies
    $products = [
        [
            'id' => 'prod_peony_paris',
            'name' => 'Sarah Bernhardt Peony - Vương Giả Paris',
            'slug' => 'sarah-bernhardt-peony-vuong-gia-paris',
            'subtitle' => 'Mẫu đơn Pháp hồng phấn phối cành bạch đàn bạc nơ lụa Chanel',
            'description' => 'Tuyệt phẩm hoa mẫu đơn hồng phớt Sarah Bernhardt nhập khẩu trực tiếp từ vùng Provence, Pháp. Những lớp cánh xoăn bồng bềnh tỏa hương ngọt ngào dịu nhẹ, kết hợp cùng lá bạch đàn bạc khuynh diệp và nơ lụa cao cấp.',
            'basePrice' => 2850000,
            'stock' => 15,
            'careInstructions' => "1. Cắt chéo gốc 45 độ bằng dao sắc trước khi cắm.\n2. Đặt bình hoa nơi thoáng mát (18 - 22°C), tránh gió máy lạnh trực tiếp.\n3. Thay nước sạch mỗi ngày một lần và nhỏ gói dưỡng hoa Lumina kèm theo.",
            'images' => json_encode([
                'assets/images/ai_bouquets/peony_box.jpg',
            ]),
            'model3dUrl' => null,
            'isFeatured' => 1,
            'ratingsAverage' => 4.9,
            'ratingsCount' => 38,
            'categoryId' => 'cat_peony',
            'occasionId' => 'occ_birthday',
            'variants' => [
                ['var_peony_s', 'Size S - Tinh Tế (10 Bông)', 0, 10, '35x45 cm', 1],
                ['var_peony_m', 'Size M - Thanh Lịch (16 Bông)', 1200000, 16, '45x55 cm', 0],
                ['var_peony_l', 'Size L - Vương Giả (25 Bông)', 2600000, 25, '55x65 cm', 0],
            ],
        ],
        [
            'id' => 'prod_rose_moncheri',
            'name' => 'Mon Chéri Ecuador Rose - Hồng Đỏ Tình Yêu',
            'slug' => 'mon-cheri-ecuador-rose-hong-do-tinh-yeu',
            'subtitle' => 'Hồng đỏ nhung Ecuador 80cm mix baby trắng ngọc trai Nam Phi',
            'description' => 'Những bông hồng đỏ thắm được nuôi dưỡng từ độ cao 2.800m trên sườn núi lửa Ecuador, sở hữu búp hoa to gấp 3 lần hồng thông thường với cánh dày mịn như nhung dạ hội.',
            'basePrice' => 2450000,
            'stock' => 20,
            'careInstructions' => "1. Giữ ẩm cuống hoa liên tục bằng túi thạch dưỡng ẩm.\n2. Phun sương nhẹ lên cánh hoa vào sáng sớm.",
            'images' => json_encode([
                'assets/images/ai_bouquets/rose_moncheri.jpg',
                'assets/images/ai_bouquets/rose_red.jpg',
            ]),
            'model3dUrl' => null,
            'isFeatured' => 1,
            'ratingsAverage' => 5.0,
            'ratingsCount' => 54,
            'categoryId' => 'cat_rose',
            'occasionId' => 'occ_anniversary',
            'variants' => [
                ['var_rose_s', 'Size S - Nhã Nhặn (15 Cành)', 0, 15, '40x50 cm', 1],
                ['var_rose_m', 'Size M - Thanh Lịch (25 Cành)', 950000, 25, '45x60 cm', 0],
                ['var_rose_l', 'Size L - Đẳng Cấp (50 Cành)', 2800000, 50, '60x75 cm', 0],
            ],
        ],
        [
            'id' => 'prod_tulip_white',
            'name' => 'Pure Elegance White Tulip - Thuần Khiết Hà Lan',
            'slug' => 'pure-elegance-white-tulip-thuan-khiet',
            'subtitle' => 'Tulip trắng tuyết Amsterdam phối giỏ mây đan thủ công',
            'description' => 'Được nhập trực tiếp từ sàn đấu giá hoa Keukenhof Hà Lan. Cành hoa uốn lượn tự nhiên vươn theo ánh sáng, tượng trưng cho tình yêu chân thành và lòng kính trọng.',
            'basePrice' => 1950000,
            'stock' => 18,
            'careInstructions' => "1. Tulip ưa nước rất lạnh. Bỏ 2-3 viên đá lạnh vào bình mỗi sáng.\n2. Tránh đặt gần đĩa hoa quả chín.",
            'images' => json_encode([
                'assets/images/ai_bouquets/tulip_korean.jpg',
            ]),
            'model3dUrl' => null,
            'isFeatured' => 1,
            'ratingsAverage' => 4.8,
            'ratingsCount' => 26,
            'categoryId' => 'cat_tulip',
            'occasionId' => 'occ_gratitude',
            'variants' => [
                ['var_tulip_s', 'Size S (20 Cành Tulip)', 0, 20, '35x45 cm', 1],
                ['var_tulip_l', 'Size L (50 Cành Tulip)', 1750000, 50, '50x65 cm', 0],
            ],
        ],
        [
            'id' => 'prod_rose_royal_velvet',
            'name' => 'Royal Velvet Dark Red Rose - Đỏ Nhung Huyền Bí',
            'slug' => 'royal-velvet-dark-red-rose-huyen-bi',
            'subtitle' => 'Hồng đỏ rượu vang Bordeaux 99 bông phong cách hoàng gia',
            'description' => 'Kiệt tác hoa dành riêng cho những dịp trọng đại nhất. 99 bông hồng đỏ nhung thẫm tượng trưng cho tình yêu trường tồn vĩnh cửu.',
            'basePrice' => 3250000,
            'stock' => 8,
            'careInstructions' => "1. Bó hoa đã được nghệ nhân cố định trong xốp giữ ẩm cao cấp.\n2. Châm thêm 150ml nước lạnh vào tâm bó hoa mỗi ngày.",
            'images' => json_encode([
                'assets/images/ai_bouquets/rose_red.jpg',
                'assets/images/ai_bouquets/rose_moncheri.jpg',
            ]),
            'model3dUrl' => null,
            'isFeatured' => 1,
            'ratingsAverage' => 5.0,
            'ratingsCount' => 42,
            'categoryId' => 'cat_rose',
            'occasionId' => 'occ_romantic',
            'variants' => [
                ['var_red_s', 'Size S (19 Bông - Một Lòng Một Dạ)', 0, 19, '40x55 cm', 1],
                ['var_red_m', 'Size M (33 Bông - Duyên Nợ Ba Đời)', 1500000, 33, '50x70 cm', 0],
                ['var_red_l', 'Size L (99 Bông - Thiên Trường Địa Cửu)', 5500000, 99, '75x90 cm', 0],
            ],
        ],
        [
            'id' => 'prod_hydrangea_blue',
            'name' => 'Celestial Blue Hydrangea - Tú Cầu Trời Âu',
            'slug' => 'celestial-blue-hydrangea-cam-tu-cau-troi-au',
            'subtitle' => 'Cẩm tú cầu xanh pastel Hà Lan phối hoa sao biển và nhím biển tím',
            'description' => 'Sắc xanh lam mềm mại như bầu trời Địa Trung Hải lúc bình minh. Cụm hoa khổng lồ đường kính lên đến 25cm tạo chiều sâu nghệ thuật ấn tượng.',
            'basePrice' => 1850000,
            'stock' => 14,
            'careInstructions' => "1. Cẩm tú cầu rất khát nước. Cắt vát sâu và đập dập nhẹ 1cm gốc.\n2. Có thể ngâm toàn bộ đầu bông hoa vào chậu nước mát 15 phút nếu hoa có dấu hiệu mỏi cánh.",
            'images' => json_encode([
                'assets/images/ai_bouquets/hydrangea_blue.jpg',
            ]),
            'model3dUrl' => null,
            'isFeatured' => 0,
            'ratingsAverage' => 4.7,
            'ratingsCount' => 19,
            'categoryId' => 'cat_hydrangea',
            'occasionId' => 'occ_birthday',
            'variants' => [
                ['var_hyd_std', 'Bó Tiêu Chuẩn (3 Đầu Tú Cầu Lớn)', 0, 15, '45x55 cm', 1],
                ['var_hyd_dlx', 'Bó Deluxe (5 Đầu Tú Cầu Khổng Lồ)', 950000, 25, '60x70 cm', 0],
            ],
        ],
        [
            'id' => 'prod_orchid_phalaenopsis',
            'name' => 'Phalaenopsis Orchid - Lan Hồ Điệp Quý Phái',
            'slug' => 'phalaenopsis-orchid-lan-ho-diep-quy-phai',
            'subtitle' => 'Thuyền lan hồ điệp hoàng hậu 9 cành chậu gốm men rạn cổ Bát Tràng',
            'description' => '9 cành hồ điệp trắng họng vàng tuyển lựa loại A+ với 10-12 hoa/cành đang kỳ mãn khai. Trưng bày sang trọng trong phòng khách hoặc sảnh tiệc tân gia, khai trương.',
            'basePrice' => 4500000,
            'stock' => 10,
            'careInstructions' => "1. Tưới nước gốc mỗi tuần 1 lần (khoảng 150ml nước quanh gốc).\n2. Tuyệt đối không tưới nước lên cánh hoa.\n3. Đặt nơi có ánh sáng tán xạ, độ bền hoa từ 6-8 tuần.",
            'images' => json_encode([
                'assets/images/ai_bouquets/phalaenopsis_white.jpg',
                'assets/images/ai_bouquets/orchid_purple.jpg',
                'assets/images/ai_bouquets/lan_vunu_yellow.jpg',
            ]),
            'model3dUrl' => null,
            'isFeatured' => 1,
            'ratingsAverage' => 5.0,
            'ratingsCount' => 31,
            'categoryId' => 'cat_orchid',
            'occasionId' => 'occ_opening',
            'variants' => [
                ['var_orch_5', 'Chậu 5 Cành - Phú Quý', 0, 5, '50x70 cm', 1],
                ['var_orch_9', 'Thuyền 9 Cành - Trường Thọ Đại Cát', 3200000, 9, '80x95 cm', 0],
            ],
        ],
    ];

    $pStmt = $pdo->prepare("INSERT OR REPLACE INTO products (id, name, slug, subtitle, description, base_price, stock, care_instructions, images, model_3d_url, is_featured, is_active, ratings_average, ratings_count, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($driver === 'mysql') {
        $pStmt = $pdo->prepare("INSERT INTO products (id, name, slug, subtitle, description, base_price, stock, care_instructions, images, model_3d_url, is_featured, is_active, ratings_average, ratings_count, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name)");
    }

    $pcStmt = $pdo->prepare("INSERT OR REPLACE INTO product_categories (product_id, category_id) VALUES (?, ?)");
    if ($driver === 'mysql') {
        $pcStmt = $pdo->prepare("INSERT IGNORE INTO product_categories (product_id, category_id) VALUES (?, ?)");
    }

    $poStmt = $pdo->prepare("INSERT OR REPLACE INTO product_occasions (product_id, occasion_id) VALUES (?, ?)");
    if ($driver === 'mysql') {
        $poStmt = $pdo->prepare("INSERT IGNORE INTO product_occasions (product_id, occasion_id) VALUES (?, ?)");
    }

    $vStmt = $pdo->prepare("INSERT OR REPLACE INTO product_variants (id, product_id, name, price_modifier, stem_count, dimension, stock, is_default, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($driver === 'mysql') {
        $vStmt = $pdo->prepare("INSERT INTO product_variants (id, product_id, name, price_modifier, stem_count, dimension, stock, is_default, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name)");
    }

    foreach ($products as $p) {
        $pStmt->execute([
            $p['id'],
            $p['name'],
            $p['slug'],
            $p['subtitle'],
            $p['description'],
            $p['basePrice'],
            $p['stock'],
            $p['careInstructions'],
            $p['images'],
            $p['model3dUrl'],
            $p['isFeatured'],
            1,
            $p['ratingsAverage'],
            $p['ratingsCount'],
            $now,
            $now,
        ]);

        $pcStmt->execute([$p['id'], $p['categoryId']]);
        $poStmt->execute([$p['id'], $p['occasionId']]);

        foreach ($p['variants'] as $v) {
            $vStmt->execute([$v[0], $p['id'], $v[1], $v[2], $v[3], $v[4], 10, $v[5], $now, $now]);
        }
    }

    // 6. Demo Order with Timeline (LUM-20261019-001)
    $orderNumber = 'LUM-20261019-001';
    $orderId = 'ord_demo_001';
    $oStmt = $pdo->prepare("INSERT OR REPLACE INTO orders (id, order_number, user_id, subtotal, shipping_fee, discount_amount, total_amount, payment_method, payment_status, order_status, delivery_date, delivery_time_slot, recipient_name, recipient_phone, shipping_address, sender_name, sender_phone, is_anonymous, card_message, card_font, card_theme, florist_notes, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($driver === 'mysql') {
        $oStmt = $pdo->prepare("INSERT INTO orders (id, order_number, user_id, subtotal, shipping_fee, discount_amount, total_amount, payment_method, payment_status, order_status, delivery_date, delivery_time_slot, recipient_name, recipient_phone, shipping_address, sender_name, sender_phone, is_anonymous, card_message, card_font, card_theme, florist_notes, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE order_status=VALUES(order_status)");
    }

    $oStmt->execute([
        $orderId,
        $orderNumber,
        'usr_cust1',
        4050000,
        0,
        0,
        4050000,
        'BANK_TRANSFER',
        'PAID',
        'PREPARING',
        $now,
        '10:00 - 12:00 (Buổi Trưa - Tươi mát công sở)',
        'Đỗ Mỹ Linh',
        '0938112233',
        'Tầng 12, Deutsches Haus, 33 Lê Duẩn, Bến Nghé, Quận 1, TP. HCM',
        'Trần Linh Đan',
        '0908123456',
        0,
        'Chúc mừng sinh nhật cô bạn thân nhất trần đời! Mong nụ cười của cậu sẽ luôn rạng rỡ như đóa Peony này nhé.',
        'Cormorant',
        'Pearl White & Gold Embossed',
        'Đã hoàn thiện tạo dáng bó hoa tự do phong cách Paris, đang niêm phong hộp giữ ẩm 18°C.',
        date('Y-m-d H:i:s', time() - 3600),
        $now,
    ]);

    // Order Items
    $oiStmt = $pdo->prepare("INSERT OR REPLACE INTO order_items (id, order_id, product_id, product_variant_id, product_name, variant_name, product_image, unit_price, quantity, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($driver === 'mysql') {
        $oiStmt = $pdo->prepare("INSERT IGNORE INTO order_items (id, order_id, product_id, product_variant_id, product_name, variant_name, product_image, unit_price, quantity, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    }
    $oiStmt->execute([
        'oi_1',
        $orderId,
        'prod_peony_paris',
        'var_peony_m',
        'Sarah Bernhardt Peony - Vương Giả Paris',
        'Size M - Thanh Lịch (16 Bông)',
        'assets/images/ai_bouquets/peony_box.jpg',
        4050000,
        1,
        4050000,
    ]);

    // Order Status History
    $oshStmt = $pdo->prepare("INSERT OR REPLACE INTO order_status_history (id, order_id, status, title, note, photo_url, changed_by_user_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($driver === 'mysql') {
        $oshStmt = $pdo->prepare("INSERT IGNORE INTO order_status_history (id, order_id, status, title, note, photo_url, changed_by_user_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    }
    $oshStmt->execute([
        'osh_1',
        $orderId,
        'PENDING',
        'Đơn hoa đã được xác nhận',
        'Hệ thống đã nhận thanh toán thành công qua chuyển khoản.',
        null,
        'usr_admin',
        date('Y-m-d H:i:s', time() - 3600),
    ]);
    $oshStmt->execute([
        'osh_2',
        $orderId,
        'PREPARING',
        'Master Florist Julien Vũ đang cắm hoa',
        'Đang tỉa cành và phối hoa mẫu đơn nhập khẩu tươi mới trong phòng lạnh.',
        'assets/images/ai_bouquets/peony_box.jpg',
        'usr_florist',
        date('Y-m-d H:i:s', time() - 1800),
    ]);

    // 7. Reviews
    $rStmt = $pdo->prepare("INSERT OR REPLACE INTO reviews (id, product_id, user_id, rating, title, comment, images, is_verified_purchase, is_featured, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($driver === 'mysql') {
        $rStmt = $pdo->prepare("INSERT IGNORE INTO reviews (id, product_id, user_id, rating, title, comment, images, is_verified_purchase, is_featured, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    }
    $rStmt->execute([
        'rev_1',
        'prod_peony_paris',
        'usr_cust1',
        5,
        'Hoa đẹp hơn cả trong ảnh!',
        'Hoa mẫu đơn nở căng tràn sức sống, hương thơm thanh khiết vô cùng. Bạn mình nhận hoa đã cảm động đến rơi nước mắt!',
        json_encode(['https://images.unsplash.com/photo-1526047932273-341f2a7631f9?auto=format&fit=crop&w=600&q=80']),
        1,
        1,
        $now,
        $now,
    ]);
}
