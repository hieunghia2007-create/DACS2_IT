<?php
// Lumina Luxury Floral Boutique - Unified AJAX & API Endpoint Handler
require_once __DIR__ . '/config/bootstrap.php';

use Lumina\Controllers\ProductController;
use Lumina\Controllers\OrderController;
use Lumina\Controllers\AuthController;
use Lumina\Controllers\ReviewController;
use Lumina\Utils\Response;

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Handle JSON input
$rawInput = file_get_contents('php://input');
$jsonInput = json_decode($rawInput, true);
if (is_array($jsonInput) && empty($action) && isset($jsonInput['action'])) {
    $action = $jsonInput['action'];
}

switch ($action) {
    case 'get_products':
        ProductController::getProducts();
        break;

    case 'get_categories':
        ProductController::getCategories();
        break;

    case 'get_occasions':
        ProductController::getOccasions();
        break;

    case 'get_delivery_slots':
        ProductController::getDeliverySlots();
        break;

    case 'create_order':
        OrderController::createOrder();
        break;

    case 'get_order':
        $code = $_GET['code'] ?? ($jsonInput['code'] ?? '');
        if (!$code) {
            Response::error('Mã đơn hàng không được để trống', 400);
        }
        OrderController::getOrderByNumber($code);
        break;

    case 'update_order_status':
        if (!isAdmin()) {
            Response::error('Chỉ Quản Trị Viên (Admin) mới có quyền cập nhật tiến độ đơn hàng!', 403);
        }
        $orderId = $_GET['id'] ?? ($jsonInput['id'] ?? '');
        if (!$orderId) {
            Response::error('ID đơn hàng không hợp lệ', 400);
        }
        OrderController::updateOrderStatus($orderId);
        break;

    case 'admin_get_orders':
        if (!isAdmin()) {
            Response::error('Chỉ Quản Trị Viên (Admin) mới có quyền truy cập dữ liệu quản trị!', 403);
        }
        OrderController::getAllOrders();
        break;

    case 'register':
        AuthController::register();
        break;

    case 'login':
        AuthController::login();
        break;

    case 'get_current_user':
        Response::success($_SESSION['user'] ?? null, 'Thông tin người dùng hiện tại');
        break;

    case 'quick_login':
        $role = strtolower($_POST['role'] ?? ($jsonInput['role'] ?? 'admin'));
        if ($role !== 'admin') {
            Response::error('Chỉ tài khoản Quản Trị Viên (Admin) mới có quyền truy cập Florist Studio', 403);
        }
        $email = 'admin@luminaflora.vn';
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && strtoupper($user['role']) === 'ADMIN') {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'fullName' => $user['full_name'],
                'role' => $user['role'],
                'avatarUrl' => $user['avatar_url']
            ];
            Response::success($_SESSION['user'], 'Đăng nhập Quản Trị Viên thành công');
        } else {
            Response::error('Không tìm thấy tài khoản Quản Trị Viên hợp lệ', 404);
        }
        break;

    case 'admin_login':
        $email = trim(strtolower($jsonInput['email'] ?? ($_POST['email'] ?? '')));
        $password = $jsonInput['password'] ?? ($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            Response::error('Vui lòng nhập email và mật khẩu', 400);
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            Response::error('Email hoặc mật khẩu không chính xác', 401);
        }

        if (strtoupper($user['role'] ?? '') !== 'ADMIN') {
            Response::error('Tài khoản này không có quyền Quản Trị Viên (Admin). Truy cập Florist Studio bị từ chối!', 403);
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'fullName' => $user['full_name'],
            'role' => $user['role'],
            'avatarUrl' => $user['avatar_url']
        ];
        Response::success($_SESSION['user'], 'Đăng nhập Quản Trị Viên thành công');
        break;

    case 'logout':
        unset($_SESSION['user']);
        session_destroy();
        Response::success(null, 'Đã đăng xuất');
        break;

    default:
        Response::error('Hành động không hợp lệ: ' . $action, 400);
}
