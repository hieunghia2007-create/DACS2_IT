<?php
// Lumina Floral Boutique - Order Controller

namespace Lumina\Controllers;

use Database;
use PDO;
use Lumina\Utils\Response;
use Lumina\Utils\OrderNumber;
use Lumina\Middleware\AuthMiddleware;

class OrderController {
    public static function createOrder(): void {
        $user = AuthMiddleware::optionalAuthenticate();
        $userId = $user['userId'] ?? ($_SESSION['user']['id'] ?? null);

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            Response::error('Dữ liệu yêu cầu không hợp lệ', 400);
        }

        $recipientName = trim($input['recipientName'] ?? '');
        $recipientPhone = trim($input['recipientPhone'] ?? '');
        $shippingAddress = trim($input['shippingAddress'] ?? '');
        $deliveryDate = $input['deliveryDate'] ?? '';
        $deliveryTimeSlot = $input['deliveryTimeSlot'] ?? '';
        $items = $input['items'] ?? [];

        if (empty($recipientName) || empty($recipientPhone) || empty($shippingAddress)) {
            Response::error('Vui lòng điền đầy đủ thông tin người nhận hoa', 400);
        }

        if (empty($deliveryDate) || empty($deliveryTimeSlot)) {
            Response::error('Vui lòng chọn ngày và khung giờ giao hoa', 400);
        }

        if (empty($items) || !is_array($items)) {
            Response::error('Đơn hàng phải có ít nhất một tác phẩm hoa', 400);
        }

        $pdo = Database::getConnection();

        // 1. Calculate price from DB
        $subtotal = 0;
        $validatedItems = [];

        foreach ($items as $item) {
            $prodId = $item['productId'] ?? '';
            $varId = $item['productVariantId'] ?? null;
            $qty = max(1, (int)($item['quantity'] ?? 1));

            // Support Custom Design Bouquets from Bloom Studio
            if (str_starts_with($prodId, 'custom_') || $prodId === 'prod_custom_design' || !empty($item['isCustom'])) {
                $customPrice = (float)($item['price'] ?? 0);
                if ($customPrice <= 0) {
                    $customPrice = 248000;
                }
                $customName = !empty($item['name']) ? $item['name'] : 'Bó Hoa Tự Thiết Kế (Bloom Studio)';
                $customImage = !empty($item['image']) ? $item['image'] : 'assets/images/ai_bouquets/rose_moncheri.jpg';
                $customVariant = !empty($item['variantName']) ? $item['variantName'] : 'Thiết kế riêng';
                $itemTotal = $customPrice * $qty;
                $subtotal += $itemTotal;

                $validatedItems[] = [
                    'id' => 'oi_' . bin2hex(random_bytes(8)),
                    'productId' => 'prod_custom_design',
                    'productVariantId' => null,
                    'productName' => $customName,
                    'variantName' => $customVariant,
                    'productImage' => $customImage,
                    'unitPrice' => $customPrice,
                    'quantity' => $qty,
                    'totalPrice' => $itemTotal,
                ];
                continue;
            }

            $pStmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
            $pStmt->execute([$prodId]);
            $product = $pStmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                Response::error("Sản phẩm không khả dụng hoặc đã tạm ngừng", 400);
            }

            $unitPrice = (float)$product['base_price'];
            $variantName = null;

            if ($varId) {
                $vStmt = $pdo->prepare("SELECT * FROM product_variants WHERE id = ? AND product_id = ?");
                $vStmt->execute([$varId, $prodId]);
                $variant = $vStmt->fetch(PDO::FETCH_ASSOC);
                if ($variant) {
                    $unitPrice += (float)$variant['price_modifier'];
                    $variantName = $variant['name'];
                }
            }

            $images = json_decode($product['images'] ?? '[]', true);
            $productImage = $images[0] ?? null;
            $itemTotal = $unitPrice * $qty;
            $subtotal += $itemTotal;

            $validatedItems[] = [
                'id' => 'oi_' . bin2hex(random_bytes(8)),
                'productId' => $product['id'],
                'productVariantId' => $varId,
                'productName' => $product['name'],
                'variantName' => $variantName,
                'productImage' => $productImage,
                'unitPrice' => $unitPrice,
                'quantity' => $qty,
                'totalPrice' => $itemTotal,
            ];
        }

        // 2. Shipping fee
        $shippingFee = 0;
        $slotPrefix = explode(' ', $deliveryTimeSlot)[0] ?? '';
        if ($slotPrefix) {
            $slotStmt = $pdo->prepare("SELECT extra_fee FROM delivery_slot_configs WHERE label LIKE ? AND is_active = 1 LIMIT 1");
            $slotStmt->execute(["%$slotPrefix%"]);
            $extra = $slotStmt->fetchColumn();
            if ($extra !== false && (float)$extra > 0) {
                $shippingFee += (float)$extra;
            }
        }

        $totalAmount = $subtotal + $shippingFee;
        $orderNumber = OrderNumber::generate();
        $orderId = 'ord_' . bin2hex(random_bytes(8));
        $now = date('Y-m-d H:i:s');

        $paymentMethod = $input['paymentMethod'] ?? 'BANK_TRANSFER';
        $paymentStatus = ($paymentMethod === 'COD') ? 'PENDING' : 'PAID';
        $isAnonymous = !empty($input['isAnonymous']) ? 1 : 0;
        $senderName = $isAnonymous ? 'Người gửi ẩn danh' : ($input['senderName'] ?? null);
        $senderPhone = $isAnonymous ? null : ($input['senderPhone'] ?? null);

        // 3. Save order
        $pdo->beginTransaction();
        try {
            $oStmt = $pdo->prepare("
                INSERT INTO orders (
                    id, order_number, user_id, subtotal, shipping_fee, discount_amount, total_amount,
                    payment_method, payment_status, order_status, delivery_date, delivery_time_slot,
                    recipient_name, recipient_phone, shipping_address, sender_name, sender_phone,
                    is_anonymous, card_message, card_font, card_theme, special_notes,
                    created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $oStmt->execute([
                $orderId,
                $orderNumber,
                $userId,
                $subtotal,
                $shippingFee,
                0,
                $totalAmount,
                $paymentMethod,
                $paymentStatus,
                'PENDING',
                $deliveryDate,
                $deliveryTimeSlot,
                $recipientName,
                $recipientPhone,
                $shippingAddress,
                $senderName,
                $senderPhone,
                $isAnonymous,
                $input['cardMessage'] ?? null,
                $input['cardFont'] ?? 'Cormorant',
                $input['cardTheme'] ?? 'Pearl White & Gold',
                $input['specialNotes'] ?? null,
                $now,
                $now,
            ]);

            // Save order items
            $oiStmt = $pdo->prepare("
                INSERT INTO order_items (
                    id, order_id, product_id, product_variant_id, product_name, variant_name, product_image,
                    unit_price, quantity, total_price
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            foreach ($validatedItems as $vi) {
                $oiStmt->execute([
                    $vi['id'],
                    $orderId,
                    $vi['productId'],
                    $vi['productVariantId'],
                    $vi['productName'],
                    $vi['variantName'],
                    $vi['productImage'],
                    $vi['unitPrice'],
                    $vi['quantity'],
                    $vi['totalPrice'],
                ]);
            }

            // Save initial timeline
            $oshStmt = $pdo->prepare("
                INSERT INTO order_status_history (id, order_id, status, title, note, changed_by_user_id, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $oshStmt->execute([
                'osh_' . bin2hex(random_bytes(8)),
                $orderId,
                'PENDING',
                'Đơn hàng mới đã được tiếp nhận',
                'Hệ thống đã ghi nhận đơn hoa. Florist đang chuẩn bị nguyên liệu hoa tươi.',
                $userId,
                $now,
            ]);

            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
            Response::error('Lỗi khi tạo đơn hàng: ' . $e->getMessage(), 500);
        }

        $order = self::fetchOrderDetails($pdo, $orderNumber);
        Response::success($order, 'Đặt hoa thành công! Nghệ nhân Lumina đã nhận đơn hàng.', 201);
    }

    public static function getOrderByNumber(string $orderNumber): void {
        $pdo = Database::getConnection();
        $order = self::fetchOrderDetails($pdo, $orderNumber);

        if (!$order) {
            Response::error('Không tìm thấy đơn hàng với mã số này', 404);
        }

        Response::success($order, 'Tra cứu đơn hàng thành công');
    }

    public static function getUserOrders(): void {
        $user = AuthMiddleware::authenticate();
        $userId = $user['userId'];

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [];
        foreach ($orders as $o) {
            $result[] = self::fetchOrderDetails($pdo, $o['order_number']);
        }

        Response::success($result, 'Lấy lịch sử đơn hàng thành công');
    }

    public static function getAllOrders(): void {
        $user = AuthMiddleware::optionalAuthenticate();
        if ($user) {
            AuthMiddleware::requireRoles($user, 'ADMIN', 'FLORIST');
        }

        $pdo = Database::getConnection();

        $status = $_GET['status'] ?? null;
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = max(1, min(100, (int)($_GET['limit'] ?? 20)));
        $offset = ($page - 1) * $limit;

        $where = "1=1";
        $params = [];
        if (!empty($status)) {
            $where .= " AND order_status = ?";
            $params[] = $status;
        }

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE $where");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $sql = "SELECT * FROM orders WHERE $where ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $dataParams = array_merge($params, [$limit, $offset]);
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dataParams);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $orders = [];
        foreach ($rows as $r) {
            $orders[] = self::fetchOrderDetails($pdo, $r['order_number']);
        }

        Response::paginate($orders, [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'totalPages' => ceil($total / $limit),
        ], 'Lấy danh sách đơn hàng cho Florist thành công');
    }

    public static function updateOrderStatus(string $orderNumber): void {
        $user = AuthMiddleware::optionalAuthenticate();
        $userId = $user['userId'] ?? 'usr_florist';

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['status'])) {
            Response::error('Dữ liệu trạng thái không hợp lệ', 400);
        }

        $status = $input['status'];
        $title = $input['title'] ?? 'Cập nhật tiến độ đơn hoa';
        $note = $input['note'] ?? null;
        $photoUrl = $input['photoUrl'] ?? null;
        $floristNotes = $input['floristNotes'] ?? null;

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT id, order_number FROM orders WHERE order_number = ? OR id = ? LIMIT 1");
        $stmt->execute([$orderNumber, $orderNumber]);
        $orderRow = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$orderRow) {
            Response::error('Đơn hàng không tồn tại', 404);
        }
        $orderId = $orderRow['id'];
        $orderNum = $orderRow['order_number'];

        $now = date('Y-m-d H:i:s');

        $pdo->beginTransaction();
        try {
            $uSql = "UPDATE orders SET order_status = ?, updated_at = ?";
            $uParams = [$status, $now];
            if ($floristNotes !== null) {
                $uSql .= ", florist_notes = ?";
                $uParams[] = $floristNotes;
            }
            $uSql .= " WHERE id = ?";
            $uParams[] = $orderId;

            $uStmt = $pdo->prepare($uSql);
            $uStmt->execute($uParams);

            $oshStmt = $pdo->prepare("
                INSERT INTO order_status_history (id, order_id, status, title, note, photo_url, changed_by_user_id, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $oshStmt->execute([
                'osh_' . bin2hex(random_bytes(8)),
                $orderId,
                $status,
                $title,
                $note,
                $photoUrl,
                $userId,
                $now,
            ]);

            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
            Response::error('Lỗi cập nhật trạng thái đơn hàng: ' . $e->getMessage(), 500);
        }

        $updatedOrder = self::fetchOrderDetails($pdo, $orderNumber);
        Response::success($updatedOrder, "Đã cập nhật trạng thái đơn hàng thành [$status]");
    }

    public static function streamOrder(string $orderNumber): void {
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: no');

        $pdo = Database::getConnection();
        $lastStatus = '';

        for ($i = 0; $i < 30; $i++) {
            $order = self::fetchOrderDetails($pdo, $orderNumber);
            if ($order && $order['orderStatus'] !== $lastStatus) {
                $lastStatus = $order['orderStatus'];
                echo "data: " . json_encode($order, JSON_UNESCAPED_UNICODE) . "\n\n";
                if (ob_get_level() > 0) ob_flush();
                flush();
            }
            sleep(2);
        }
        exit;
    }

    private static function fetchOrderDetails(PDO $pdo, string $orderIdentifier): ?array {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ? OR id = ? LIMIT 1");
        $stmt->execute([$orderIdentifier, $orderIdentifier]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        // Order Items
        $oiStmt = $pdo->prepare("
            SELECT oi.*, p.slug as product_slug, p.care_instructions
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $oiStmt->execute([$row['id']]);
        $items = [];
        foreach ($oiStmt->fetchAll(PDO::FETCH_ASSOC) as $item) {
            $items[] = [
                'id' => $item['id'],
                'productId' => $item['product_id'],
                'productVariantId' => $item['product_variant_id'],
                'productName' => $item['product_name'],
                'variantName' => $item['variant_name'],
                'productImage' => $item['product_image'],
                'unitPrice' => (float)$item['unit_price'],
                'quantity' => (int)$item['quantity'],
                'totalPrice' => (float)$item['total_price'],
                'product' => [
                    'id' => $item['product_id'],
                    'slug' => $item['product_slug'],
                    'careInstructions' => $item['care_instructions'],
                ],
            ];
        }

        // Timeline
        $tStmt = $pdo->prepare("
            SELECT osh.*, u.full_name as user_name, u.role as user_role
            FROM order_status_history osh
            LEFT JOIN users u ON osh.changed_by_user_id = u.id
            WHERE osh.order_id = ?
            ORDER BY osh.created_at DESC
        ");
        $tStmt->execute([$row['id']]);
        $timeline = [];
        foreach ($tStmt->fetchAll(PDO::FETCH_ASSOC) as $t) {
            $timeline[] = [
                'id' => $t['id'],
                'status' => $t['status'],
                'title' => $t['title'],
                'note' => $t['note'],
                'photoUrl' => $t['photo_url'],
                'createdAt' => $t['created_at'],
                'changedByUser' => $t['user_name'] ? [
                    'fullName' => $t['user_name'],
                    'role' => $t['user_role'],
                ] : null,
            ];
        }

        return [
            'id' => $row['id'],
            'orderNumber' => $row['order_number'],
            'userId' => $row['user_id'],
            'subtotal' => (float)$row['subtotal'],
            'shippingFee' => (float)$row['shipping_fee'],
            'discountAmount' => (float)$row['discount_amount'],
            'totalAmount' => (float)$row['total_amount'],
            'paymentMethod' => $row['payment_method'],
            'paymentStatus' => $row['payment_status'],
            'orderStatus' => $row['order_status'],
            'deliveryDate' => $row['delivery_date'],
            'deliveryTimeSlot' => $row['delivery_time_slot'],
            'recipientName' => $row['recipient_name'],
            'recipientPhone' => $row['recipient_phone'],
            'shippingAddress' => $row['shipping_address'],
            'senderName' => $row['sender_name'],
            'senderPhone' => $row['sender_phone'],
            'isAnonymous' => (bool)$row['is_anonymous'],
            'cardMessage' => $row['card_message'],
            'cardFont' => $row['card_font'],
            'cardTheme' => $row['card_theme'],
            'specialNotes' => $row['special_notes'],
            'floristNotes' => $row['florist_notes'],
            'createdAt' => $row['created_at'],
            'updatedAt' => $row['updated_at'],
            'orderItems' => $items,
            'timeline' => $timeline,
        ];
    }
}
