<?php
// Lumina Floral Boutique - Review Controller

namespace Lumina\Controllers;

use Database;
use PDO;
use Lumina\Utils\Response;
use Lumina\Middleware\AuthMiddleware;

class ReviewController {
    public static function createReview(): void {
        $auth = AuthMiddleware::authenticate();
        $input = json_decode(file_get_contents('php://input'), true);

        $productId = $input['productId'] ?? '';
        $rating = max(1, min(5, (int)($input['rating'] ?? 5)));
        $title = $input['title'] ?? null;
        $comment = trim($input['comment'] ?? '');
        $images = $input['images'] ?? [];

        if (empty($productId) || empty($comment)) {
            Response::error('Vui lòng nhập nhận xét cho tác phẩm hoa', 400);
        }

        $pdo = Database::getConnection();

        // Check product
        $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        if (!$stmt->fetch()) {
            Response::error('Sản phẩm hoa không tồn tại', 404);
        }

        $reviewId = 'rev_' . bin2hex(random_bytes(8));
        $now = date('Y-m-d H:i:s');

        $ins = $pdo->prepare("
            INSERT INTO reviews (id, product_id, user_id, rating, title, comment, images, is_verified_purchase, is_featured, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 1, 0, ?, ?)
        ");
        $ins->execute([$reviewId, $productId, $auth['userId'], $rating, $title, $comment, json_encode($images), $now, $now]);

        // Recalculate average rating
        $avgStmt = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as cnt FROM reviews WHERE product_id = ?");
        $avgStmt->execute([$productId]);
        $stats = $avgStmt->fetch(PDO::FETCH_ASSOC);

        $newAvg = round((float)($stats['avg_rating'] ?? 5.0), 1);
        $newCount = (int)($stats['cnt'] ?? 1);

        $up = $pdo->prepare("UPDATE products SET ratings_average = ?, ratings_count = ? WHERE id = ?");
        $up->execute([$newAvg, $newCount, $productId]);

        Response::success([
            'id' => $reviewId,
            'productId' => $productId,
            'rating' => $rating,
            'title' => $title,
            'comment' => $comment,
            'createdAt' => $now,
        ], 'Cảm ơn quý khách đã gửi đánh giá tác phẩm hoa!', 201);
    }

    public static function getProductReviews(string $productId): void {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT r.*, u.full_name as user_name, u.avatar_url as user_avatar
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            WHERE r.product_id = ?
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$productId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $reviews = [];
        foreach ($rows as $r) {
            $reviews[] = [
                'id' => $r['id'],
                'productId' => $r['product_id'],
                'rating' => (int)$r['rating'],
                'title' => $r['title'],
                'comment' => $r['comment'],
                'images' => json_decode($r['images'] ?? '[]', true) ?: [],
                'createdAt' => $r['created_at'],
                'user' => [
                    'id' => $r['user_id'],
                    'fullName' => $r['user_name'],
                    'avatarUrl' => $r['user_avatar'],
                ],
            ];
        }

        Response::success($reviews, 'Lấy danh sách đánh giá thành công');
    }
}
