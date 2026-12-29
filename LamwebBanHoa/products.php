<?php
// Lumina Luxury Floral Boutique - Bộ Sưu Tập Hoa Tươi (100% PHP Thuần)
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'Bộ Sưu Tập Hoa Tươi Cao Cấp - Lumina Luxury Floral';
$pdo = Database::getConnection();

// Lấy danh mục & dịp tặng để làm bộ lọc
$categories = $pdo->query("SELECT * FROM categories ORDER BY display_order ASC")->fetchAll(PDO::FETCH_ASSOC);
$occasions = $pdo->query("SELECT * FROM occasions ORDER BY display_order ASC")->fetchAll(PDO::FETCH_ASSOC);

// Xử lý bộ lọc từ URL
$catParam = $_GET['category'] ?? 'all';
$occParam = $_GET['occasion'] ?? 'all';
$searchParam = trim($_GET['search'] ?? '');
$sortParam = $_GET['sort'] ?? 'featured';

// Xây dựng câu truy vấn linh hoạt
$whereClauses = ["p.is_active = 1"];
$params = [];

if ($catParam !== 'all' && !empty($catParam)) {
    $whereClauses[] = "EXISTS (SELECT 1 FROM product_categories pc JOIN categories c ON pc.category_id = c.id WHERE pc.product_id = p.id AND c.slug = ?)";
    $params[] = $catParam;
}

if ($occParam !== 'all' && !empty($occParam)) {
    $whereClauses[] = "EXISTS (SELECT 1 FROM product_occasions po JOIN occasions o ON po.occasion_id = o.id WHERE po.product_id = p.id AND o.slug = ?)";
    $params[] = $occParam;
}

if (!empty($searchParam)) {
    $whereClauses[] = "(LOWER(p.name) LIKE ? OR LOWER(p.subtitle) LIKE ? OR LOWER(p.description) LIKE ?)";
    $kw = '%' . strtolower($searchParam) . '%';
    $params[] = $kw;
    $params[] = $kw;
    $params[] = $kw;
}

$whereSql = implode(' AND ', $whereClauses);

$orderBy = "p.is_featured DESC, p.ratings_average DESC";
if ($sortParam === 'price-asc') {
    $orderBy = "p.base_price ASC";
} elseif ($sortParam === 'price-desc') {
    $orderBy = "p.base_price DESC";
} elseif ($sortParam === 'rating') {
    $orderBy = "p.ratings_average DESC";
} elseif ($sortParam === 'newest') {
    $orderBy = "p.created_at DESC";
}

$query = "SELECT p.* FROM products p WHERE $whereSql ORDER BY $orderBy";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner -->
<div style="background: linear-gradient(135deg, #122118 0%, #1A3325 100%); color: #FAF7F2; padding: 60px 0 50px; text-align: center;">
    <div class="container">
        <span class="section-tag" style="color: var(--color-gold-light);">Haute Couture Collection</span>
        <h1 style="font-size: 3rem; margin-bottom: 12px; font-family: var(--font-heading);">Bộ Sưu Tập Hoa Tươi</h1>
        <p style="color: rgba(250,247,242,0.8); max-width: 600px; margin: 0 auto; font-size: 0.95rem;">
            Từng cành hoa được nâng niu và kết hợp hài hòa, mang vẻ đẹp kiêu sa và ngôn ngữ tình cảm sâu sắc.
        </p>
    </div>
</div>

<div class="container" style="padding: 40px 24px 90px;">
    <!-- Filters & Search Toolbar -->
    <div style="background: #FFFFFF; border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 24px; margin-bottom: 40px; box-shadow: var(--shadow-sm);">
        <form method="GET" action="<?= url('products.php') ?>" style="display: flex; flex-direction: column; gap: 20px;">
            <!-- Row 1: Search & Sort -->
            <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center; justify-content: space-between;">
                <div style="position: relative; flex-grow: 1; max-width: 480px;">
                    <input type="text" name="search" value="<?= e($searchParam) ?>" placeholder="Tìm tên hoa (Mẫu đơn, Hồng Ecuador, Tulip...)..." 
                           style="width: 100%; padding: 12px 18px 12px 42px; border-radius: var(--radius-full); border: 1px solid var(--color-border); font-size: 0.9rem; outline: none;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#78716C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%);">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 0.85rem; color: var(--color-text-muted);">Sắp xếp:</span>
                    <select name="sort" onchange="this.form.submit()" style="padding: 10px 16px; border-radius: var(--radius-full); border: 1px solid var(--color-border); font-size: 0.85rem; background: #fff; cursor: pointer;">
                        <option value="featured" <?= $sortParam === 'featured' ? 'selected' : '' ?>>Nổi bật nhất</option>
                        <option value="price-asc" <?= $sortParam === 'price-asc' ? 'selected' : '' ?>>Giá tăng dần</option>
                        <option value="price-desc" <?= $sortParam === 'price-desc' ? 'selected' : '' ?>>Giá giảm dần</option>
                        <option value="rating" <?= $sortParam === 'rating' ? 'selected' : '' ?>>Đánh giá cao nhất</option>
                        <option value="newest" <?= $sortParam === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                    </select>
                    <button type="submit" class="btn btn-emerald btn-sm">Lọc</button>
                    <?php if ($catParam !== 'all' || $occParam !== 'all' || !empty($searchParam)): ?>
                        <a href="<?= url('products.php') ?>" class="btn btn-outline btn-sm" style="font-size: 0.8rem;">Xóa bộ lọc</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Row 2: Category Pills -->
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-text);">Loài hoa:</span>
                <a href="<?= url('products.php?category=all&occasion=' . urlencode($occParam) . '&sort=' . urlencode($sortParam)) ?>" 
                   class="btn btn-sm <?= $catParam === 'all' ? 'btn-emerald' : 'btn-outline' ?>" style="border-radius: var(--radius-full); padding: 6px 16px;">
                    Tất Cả
                </a>
                <?php foreach ($categories as $cat): ?>
                <a href="<?= url('products.php?category=' . e($cat['slug']) . '&occasion=' . urlencode($occParam) . '&sort=' . urlencode($sortParam)) ?>" 
                   class="btn btn-sm <?= $catParam === $cat['slug'] ? 'btn-emerald' : 'btn-outline' ?>" style="border-radius: var(--radius-full); padding: 6px 16px;">
                    <?= e($cat['name']) ?>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Row 3: Occasions Pills -->
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-text);">Dịp tặng:</span>
                <a href="<?= url('products.php?category=' . urlencode($catParam) . '&occasion=all&sort=' . urlencode($sortParam)) ?>" 
                   class="btn btn-sm <?= $occParam === 'all' ? 'btn-outline-gold' : 'btn-outline' ?>" style="border-radius: var(--radius-full); padding: 5px 14px; font-size: 0.8rem;">
                    Mọi Dịp
                </a>
                <?php foreach ($occasions as $occ): ?>
                <a href="<?= url('products.php?category=' . urlencode($catParam) . '&occasion=' . e($occ['slug']) . '&sort=' . urlencode($sortParam)) ?>" 
                   class="btn btn-sm <?= $occParam === $occ['slug'] ? 'btn-gold' : 'btn-outline' ?>" style="border-radius: var(--radius-full); padding: 5px 14px; font-size: 0.8rem;">
                    <?= e($occ['name']) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </form>
    </div>

    <!-- Results Count -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <p style="font-size: 0.95rem; color: var(--color-text-muted);">
            Tìm thấy <b style="color: var(--color-emerald);"><?= count($products) ?></b> tuyệt tác hoa tươi
        </p>
    </div>

    <!-- Product Grid -->
    <?php if (empty($products)): ?>
    <div style="text-align: center; padding: 80px 20px; background: #fff; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
        <div style="font-size: 3rem; margin-bottom: 16px;">🌸</div>
        <h3 style="font-size: 1.4rem; margin-bottom: 8px;">Không tìm thấy tác phẩm hoa phù hợp</h3>
        <p style="color: var(--color-text-muted); margin-bottom: 24px;">Hãy thử tìm kiếm với từ khóa khác hoặc xóa bớt các điều kiện lọc.</p>
        <a href="<?= url('products.php') ?>" class="btn btn-gold">Xem Tất Cả Hoa</a>
    </div>
    <?php else: ?>
    <div class="products-grid">
        <?php foreach ($products as $prod): 
            $images = json_decode($prod['images'] ?? '[]', true);
            $firstImage = getImgUrl($images[0] ?? null);
        ?>
        <div class="product-card">
            <div class="product-img-wrapper">
                <a href="<?= url('product.php?slug=' . e($prod['slug'])) ?>">
                    <img src="<?= e($firstImage) ?>" alt="<?= e($prod['name']) ?>">
                </a>
                <?php if ($prod['is_featured']): ?>
                    <span class="product-badge">Haute Couture</span>
                <?php endif; ?>
                <button class="product-quick-add" onclick='LuminaCart.addItem({
                    id: <?= json_encode($prod['id']) ?>,
                    name: <?= json_encode($prod['name']) ?>,
                    price: <?= (float)$prod['base_price'] ?>,
                    image: <?= json_encode($firstImage) ?>
                })' title="Thêm nhanh vào giỏ hoa">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </button>
            </div>

            <div class="product-info">
                <span class="product-category">Lumina Exclusive</span>
                <h3 class="product-name">
                    <a href="<?= url('product.php?slug=' . e($prod['slug'])) ?>">
                        <?= e($prod['name']) ?>
                    </a>
                </h3>
                <p class="product-subtitle"><?= e($prod['subtitle']) ?></p>

                <div class="product-footer">
                    <div class="product-price">
                        <?= formatVND((float)$prod['base_price']) ?>
                    </div>
                    <div class="product-rating">
                        <span>★</span>
                        <span><?= number_format((float)$prod['ratings_average'], 1) ?></span>
                        <span style="color: var(--color-text-muted); font-size: 0.75rem;">(<?= (int)$prod['ratings_count'] ?>)</span>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
