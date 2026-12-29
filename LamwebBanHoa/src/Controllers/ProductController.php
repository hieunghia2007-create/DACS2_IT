<?php
// Lumina Floral Boutique - Product Controller

namespace Lumina\Controllers;

use Database;
use PDO;
use Lumina\Utils\Response;

class ProductController {
    public static function getProducts(): void {
        $pdo = Database::getConnection();

        $category = $_GET['category'] ?? null;
        $occasion = $_GET['occasion'] ?? null;
        $minPrice = isset($_GET['minPrice']) ? (float)$_GET['minPrice'] : null;
        $maxPrice = isset($_GET['maxPrice']) ? (float)$_GET['maxPrice'] : null;
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        $isFeatured = isset($_GET['isFeatured']) ? $_GET['isFeatured'] : null;
        $sort = $_GET['sort'] ?? 'featured';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = max(1, min(50, (int)($_GET['limit'] ?? 12)));
        $offset = ($page - 1) * $limit;

        $whereClauses = ["p.is_active = 1"];
        $params = [];

        if (!empty($search)) {
            $whereClauses[] = "(LOWER(p.name) LIKE ? OR LOWER(p.subtitle) LIKE ? OR LOWER(p.description) LIKE ?)";
            $keyword = '%' . strtolower($search) . '%';
            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
        }

        if (!empty($category) && $category !== 'all') {
            $whereClauses[] = "EXISTS (SELECT 1 FROM product_categories pc JOIN categories c ON pc.category_id = c.id WHERE pc.product_id = p.id AND c.slug = ?)";
            $params[] = $category;
        }

        if (!empty($occasion) && $occasion !== 'all') {
            $whereClauses[] = "EXISTS (SELECT 1 FROM product_occasions po JOIN occasions o ON po.occasion_id = o.id WHERE po.product_id = p.id AND o.slug = ?)";
            $params[] = $occasion;
        }

        if ($minPrice !== null) {
            $whereClauses[] = "p.base_price >= ?";
            $params[] = $minPrice;
        }

        if ($maxPrice !== null) {
            $whereClauses[] = "p.base_price <= ?";
            $params[] = $maxPrice;
        }

        if ($isFeatured !== null) {
            $whereClauses[] = "p.is_featured = ?";
            $params[] = ($isFeatured === 'true' || $isFeatured === '1') ? 1 : 0;
        }

        $whereSql = implode(' AND ', $whereClauses);

        // Sort order
        $orderSql = "p.is_featured DESC, p.created_at DESC";
        switch ($sort) {
            case 'price_asc':
                $orderSql = "p.base_price ASC";
                break;
            case 'price_desc':
                $orderSql = "p.base_price DESC";
                break;
            case 'rating':
                $orderSql = "p.ratings_average DESC";
                break;
            case 'newest':
                $orderSql = "p.created_at DESC";
                break;
        }

        // Total count
        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p WHERE $whereSql");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        // Paginated products
        $sql = "SELECT p.* FROM products p WHERE $whereSql ORDER BY $orderSql LIMIT ? OFFSET ?";
        $dataParams = array_merge($params, [$limit, $offset]);
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dataParams);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $products = [];
        foreach ($rows as $row) {
            $products[] = self::formatProduct($pdo, $row);
        }

        $totalPages = ceil($total / $limit);

        Response::paginate($products, [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'totalPages' => $totalPages,
        ], 'Lấy danh sách hoa cao cấp thành công');
    }

    public static function getProductBySlug(string $slug): void {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("SELECT * FROM products WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            Response::error('Tác phẩm hoa không tồn tại', 404);
        }

        $product = self::formatProduct($pdo, $row, true);

        // Fetch related products (same category)
        $catId = $product['category']['id'] ?? '';
        $related = [];
        if ($catId) {
            $relStmt = $pdo->prepare("
                SELECT p.* FROM products p
                JOIN product_categories pc ON pc.product_id = p.id
                WHERE pc.category_id = ? AND p.id != ? AND p.is_active = 1
                LIMIT 4
            ");
            $relStmt->execute([$catId, $product['id']]);
            $relRows = $relStmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($relRows as $r) {
                $related[] = self::formatProduct($pdo, $r);
            }
        }

        Response::success([
            'product' => $product,
            'relatedProducts' => $related,
        ], 'Lấy chi tiết tác phẩm hoa thành công');
    }

    public static function getCategories(): void {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT c.*, (SELECT COUNT(*) FROM product_categories pc WHERE pc.category_id = c.id) as products_count
            FROM categories c
            ORDER BY c.display_order ASC
        ");
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($categories as &$c) {
            $c['_count'] = ['products' => (int)$c['products_count']];
            unset($c['products_count']);
        }

        Response::success($categories, 'Lấy danh mục loài hoa thành công');
    }

    public static function getOccasions(): void {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT o.*, (SELECT COUNT(*) FROM product_occasions po WHERE po.occasion_id = o.id) as products_count
            FROM occasions o
            ORDER BY o.display_order ASC
        ");
        $occasions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($occasions as &$o) {
            $o['_count'] = ['products' => (int)$o['products_count']];
            unset($o['products_count']);
        }

        Response::success($occasions, 'Lấy danh mục dịp tặng hoa thành công');
    }

    public static function getDeliverySlots(): void {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT id, label, start_time as startTime, end_time as endTime, is_express as isExpress, extra_fee as extraFee
            FROM delivery_slot_configs
            WHERE is_active = 1
            ORDER BY start_time ASC
        ");
        $slots = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($slots as &$s) {
            $s['isExpress'] = (bool)$s['isExpress'];
            $s['extraFee'] = (float)$s['extraFee'];
        }

        Response::success($slots, 'Lấy danh sách khung giờ giao hoa thành công');
    }

    private static function formatProduct(PDO $pdo, array $row, bool $includeReviews = false): array {
        $images = json_decode($row['images'] ?? '[]', true);
        if (!is_array($images)) $images = [];

        // Category
        $catStmt = $pdo->prepare("
            SELECT c.id, c.name, c.slug FROM categories c
            JOIN product_categories pc ON pc.category_id = c.id
            WHERE pc.product_id = ? LIMIT 1
        ");
        $catStmt->execute([$row['id']]);
        $cat = $catStmt->fetch(PDO::FETCH_ASSOC) ?: ['id' => '', 'name' => 'Hoa Tươi', 'slug' => 'all'];

        // Occasion
        $occStmt = $pdo->prepare("
            SELECT o.id, o.name, o.slug FROM occasions o
            JOIN product_occasions po ON po.occasion_id = o.id
            WHERE po.product_id = ? LIMIT 1
        ");
        $occStmt->execute([$row['id']]);
        $occ = $occStmt->fetch(PDO::FETCH_ASSOC) ?: ['id' => '', 'name' => 'Dịp Lễ', 'slug' => 'all'];

        // Variants
        $varStmt = $pdo->prepare("
            SELECT id, name, price_modifier as priceModifier, stem_count as stemCount, dimension, is_default as isDefault
            FROM product_variants WHERE product_id = ?
            ORDER BY price_modifier ASC
        ");
        $varStmt->execute([$row['id']]);
        $variants = $varStmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($variants as &$v) {
            $v['priceModifier'] = (float)$v['priceModifier'];
            $v['isDefault'] = (bool)$v['isDefault'];
            if ($v['stemCount'] !== null) $v['stemCount'] = (int)$v['stemCount'];
        }

        $formatted = [
            'id' => $row['id'],
            'name' => $row['name'],
            'slug' => $row['slug'],
            'subtitle' => $row['subtitle'] ?? '',
            'description' => $row['description'],
            'basePrice' => (float)$row['base_price'],
            'stock' => (int)$row['stock'],
            'careInstructions' => $row['care_instructions'],
            'images' => $images,
            'model3dUrl' => $row['model_3d_url'],
            'isFeatured' => (bool)$row['is_featured'],
            'ratingsAverage' => (float)$row['ratings_average'],
            'ratingsCount' => (int)$row['ratings_count'],
            'category' => $cat,
            'categories' => [['category' => $cat]],
            'occasion' => $occ,
            'occasions' => [['occasion' => $occ]],
            'variants' => $variants,
            'createdAt' => $row['created_at'],
        ];

        if ($includeReviews) {
            $revStmt = $pdo->prepare("
                SELECT r.id, r.rating, r.title, r.comment, r.images, r.created_at as createdAt,
                       u.id as user_id, u.full_name as user_name, u.avatar_url as user_avatar
                FROM reviews r
                JOIN users u ON r.user_id = u.id
                WHERE r.product_id = ? AND r.is_verified_purchase = 1
                ORDER BY r.created_at DESC
            ");
            $revStmt->execute([$row['id']]);
            $revRows = $revStmt->fetchAll(PDO::FETCH_ASSOC);
            $reviews = [];
            foreach ($revRows as $rr) {
                $reviews[] = [
                    'id' => $rr['id'],
                    'rating' => (int)$rr['rating'],
                    'title' => $rr['title'],
                    'comment' => $rr['comment'],
                    'images' => json_decode($rr['images'] ?? '[]', true) ?: [],
                    'createdAt' => $rr['createdAt'],
                    'user' => [
                        'id' => $rr['user_id'],
                        'fullName' => $rr['user_name'],
                        'avatarUrl' => $rr['user_avatar'],
                    ],
                ];
            }
            $formatted['reviews'] = $reviews;
        }

        return $formatted;
    }
}
