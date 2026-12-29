<?php
// Fix and sync database records, fix broken product images, and ensure custom design product exists
require_once __DIR__ . '/../config/bootstrap.php';

$pdo = Database::getConnection();

// 1. Ensure custom product exists for Bloom Studio custom orders
$pdo->exec("INSERT OR IGNORE INTO products (id, name, slug, subtitle, description, base_price, stock, is_featured, is_active, images)
VALUES ('prod_custom_design', 'Bó Hoa Tự Thiết Kế', 'bo-hoa-tu-thiet-ke', 'Tác phẩm hoa tươi theo yêu cầu từ Bloom Studio', 'Hoa tươi cắm theo yêu cầu thiết kế riêng của quý khách', 0, 999, 0, 1, '[\"assets/images/ai_bouquets/rose_pink.jpg\"]')");

// 2. Fix product images in products table
$updates = [
    'prod_rose_moncheri' => json_encode(['assets/images/ai_bouquets/rose_moncheri.jpg', 'assets/images/ai_bouquets/rose_red.jpg']),
    'prod_rose_royal_velvet' => json_encode(['assets/images/ai_bouquets/rose_red.jpg', 'assets/images/ai_bouquets/rose_moncheri.jpg']),
    'prod_orchid_phalaenopsis' => json_encode(['assets/images/ai_bouquets/phalaenopsis_white.jpg', 'assets/images/ai_bouquets/orchid_purple.jpg', 'assets/images/ai_bouquets/lan_vunu_yellow.jpg']),
    'prod_peony_paris' => json_encode(['assets/images/ai_bouquets/peony_box.jpg']),
    'prod_tulip_white' => json_encode(['assets/images/ai_bouquets/tulip_korean.jpg']),
    'prod_hydrangea_blue' => json_encode(['assets/images/ai_bouquets/hydrangea_blue.jpg']),
    'prod_custom_design' => json_encode(['assets/images/ai_bouquets/rose_pink.jpg']),
];

$stmt = $pdo->prepare("UPDATE products SET images = ? WHERE id = ?");
foreach ($updates as $id => $imagesJson) {
    $stmt->execute([$imagesJson, $id]);
}

// 3. Fix categories images
$catUpdates = [
    'cat_peony' => 'assets/images/ai_bouquets/peony_box.jpg',
    'cat_rose' => 'assets/images/ai_bouquets/rose_moncheri.jpg',
    'cat_tulip' => 'assets/images/ai_bouquets/tulip_korean.jpg',
    'cat_hydrangea' => 'assets/images/ai_bouquets/hydrangea_blue.jpg',
    'cat_orchid' => 'assets/images/ai_bouquets/phalaenopsis_white.jpg',
];

$cStmt = $pdo->prepare("UPDATE categories SET image_url = ? WHERE id = ?");
foreach ($catUpdates as $catId => $catImg) {
    $cStmt->execute([$catImg, $catId]);
}

// 4. Fix occasions images
$occUpdates = [
    'occ_birthday' => 'assets/images/ai_bouquets/peony_box.jpg',
    'occ_anniversary' => 'assets/images/ai_bouquets/rose_moncheri.jpg',
    'occ_opening' => 'assets/images/ai_bouquets/phalaenopsis_white.jpg',
    'occ_romantic' => 'assets/images/ai_bouquets/rose_red.jpg',
    'occ_gratitude' => 'assets/images/ai_bouquets/tulip_korean.jpg',
];

$oStmt = $pdo->prepare("UPDATE occasions SET image_url = ? WHERE id = ?");
foreach ($occUpdates as $occId => $occImg) {
    $oStmt->execute([$occImg, $occId]);
}

// 5. Normalize all orders status to standard stages
// PENDING, PREPARING (CRAFTING), INSPECTION (PACKING), DELIVERING, DELIVERED
$pdo->exec("UPDATE orders SET order_status = 'PREPARING' WHERE order_status IN ('CRAFTING', 'crafting')");
$pdo->exec("UPDATE orders SET order_status = 'INSPECTION' WHERE order_status IN ('PACKING', 'packing')");

echo "Database updated successfully!\n";
