<?php
// Lumina Floral Boutique - Authentication Controller

namespace Lumina\Controllers;

use Database;
use PDO;
use Lumina\Utils\Response;
use Lumina\Utils\Jwt;
use Lumina\Middleware\AuthMiddleware;

class AuthController {
    public static function register(): void {
        $raw = file_get_contents('php://input');
        $input = json_decode($raw, true);
        if (!$input || !is_array($input)) {
            $input = $_POST;
        }
        if (!$input || !is_array($input)) {
            Response::error('Dữ liệu không hợp lệ', 400);
        }

        $fullName = trim($input['fullName'] ?? ($input['full_name'] ?? ''));
        $email = trim(strtolower($input['email'] ?? ''));
        $password = $input['password'] ?? '';
        $confirmPassword = $input['confirmPassword'] ?? ($input['confirm_password'] ?? null);
        $phone = trim($input['phone'] ?? '');

        if (strlen($fullName) < 2) {
            Response::error('Họ và tên tối thiểu 2 ký tự', 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Response::error('Địa chỉ email không hợp lệ', 400);
        }

        if (strlen($password) < 6) {
            Response::error('Mật khẩu tối thiểu 6 ký tự', 400);
        }

        if ($confirmPassword !== null && $password !== $confirmPassword) {
            Response::error('Mật khẩu xác nhận không trùng khớp', 400);
        }

        $pdo = Database::getConnection();

        // Check existing
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            Response::error('Email này đã được đăng ký trong hệ thống. Vui lòng đăng nhập.', 409);
        }

        $userId = 'usr_' . bin2hex(random_bytes(8));
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $now = date('Y-m-d H:i:s');

        // BẢO MẬT: Luôn luôn cố định role là CUSTOMER (Người dùng), tuyệt đối không nhận quyền ADMIN từ input
        $fixedRole = 'CUSTOMER';

        $tokens = Jwt::generateTokens([
            'id' => $userId,
            'email' => $email,
            'role' => $fixedRole,
        ]);

        $ins = $pdo->prepare("
            INSERT INTO users (id, email, password_hash, full_name, phone, role, refresh_token, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $ins->execute([$userId, $email, $passwordHash, $fullName, $phone, $fixedRole, $tokens['refreshToken'], $now, $now]);

        $user = [
            'id' => $userId,
            'fullName' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'role' => $fixedRole,
            'avatarUrl' => null,
            'createdAt' => $now,
        ];

        // Tự động lưu phiên đăng nhập PHP Session
        $_SESSION['user'] = $user;

        Response::success(array_merge(['user' => $user], $tokens), 'Đăng ký tài khoản thành viên thành công', 201);
    }

    public static function login(): void {
        $raw = file_get_contents('php://input');
        $input = json_decode($raw, true);
        if (!$input || !is_array($input)) {
            $input = $_POST;
        }
        if (!$input || !is_array($input)) {
            Response::error('Dữ liệu không hợp lệ', 400);
        }

        $email = trim(strtolower($input['email'] ?? ''));
        $password = $input['password'] ?? '';

        if (empty($email) || empty($password)) {
            Response::error('Vui lòng nhập email và mật khẩu', 400);
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            Response::error('Email hoặc mật khẩu không chính xác', 401);
        }

        $tokens = Jwt::generateTokens($user);

        // Update refresh token
        $up = $pdo->prepare("UPDATE users SET refresh_token = ? WHERE id = ?");
        $up->execute([$tokens['refreshToken'], $user['id']]);

        // Get addresses
        $addrStmt = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC");
        $addrStmt->execute([$user['id']]);
        $addresses = $addrStmt->fetchAll(PDO::FETCH_ASSOC);

        $userData = [
            'id' => $user['id'],
            'fullName' => $user['full_name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'role' => $user['role'],
            'avatarUrl' => $user['avatar_url'],
            'addresses' => $addresses,
        ];

        // Tự động lưu phiên đăng nhập PHP Session
        $_SESSION['user'] = $userData;

        Response::success(array_merge(['user' => $userData], $tokens), 'Đăng nhập thành công');
    }

    public static function refreshToken(): void {
        $input = json_decode(file_get_contents('php://input'), true);
        $refreshToken = $input['refreshToken'] ?? '';

        if (empty($refreshToken)) {
            Response::error('Refresh token không được để trống', 400);
        }

        $payload = Jwt::verify($refreshToken);
        if (!$payload) {
            Response::error('Refresh token không hợp lệ hoặc đã hết hạn', 401);
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$payload['userId']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || $user['refresh_token'] !== $refreshToken) {
            Response::error('Phiên làm việc không còn hiệu lực', 401);
        }

        $tokens = Jwt::generateTokens($user);
        $up = $pdo->prepare("UPDATE users SET refresh_token = ? WHERE id = ?");
        $up->execute([$tokens['refreshToken'], $user['id']]);

        Response::success($tokens, 'Làm mới token thành công');
    }

    public static function getProfile(): void {
        $auth = AuthMiddleware::authenticate();
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("SELECT id, full_name as fullName, email, phone, role, avatar_url as avatarUrl FROM users WHERE id = ?");
        $stmt->execute([$auth['userId']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            Response::error('Người dùng không tồn tại', 404);
        }

        $addrStmt = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC");
        $addrStmt->execute([$user['id']]);
        $user['addresses'] = $addrStmt->fetchAll(PDO::FETCH_ASSOC);

        Response::success($user, 'Lấy thông tin tài khoản thành công');
    }

    public static function addAddress(): void {
        $auth = AuthMiddleware::authenticate();
        $input = json_decode(file_get_contents('php://input'), true);

        $name = trim($input['recipientName'] ?? '');
        $phone = trim($input['recipientPhone'] ?? '');
        $address = trim($input['streetAddress'] ?? '');
        $district = trim($input['district'] ?? '');
        $city = $input['city'] ?? 'TP. Hồ Chí Minh';
        $ward = $input['ward'] ?? '';
        $isDefault = !empty($input['isDefault']) ? 1 : 0;

        if (empty($name) || empty($phone) || empty($address) || empty($district)) {
            Response::error('Vui lòng điền đầy đủ thông tin địa chỉ', 400);
        }

        $pdo = Database::getConnection();
        $now = date('Y-m-d H:i:s');
        $id = 'addr_' . bin2hex(random_bytes(8));

        if ($isDefault) {
            $pdo->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = ?")->execute([$auth['userId']]);
        }

        $stmt = $pdo->prepare("
            INSERT INTO addresses (id, user_id, recipient_name, recipient_phone, street_address, ward, district, city, is_default, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$id, $auth['userId'], $name, $phone, $address, $ward, $district, $city, $isDefault, $now, $now]);

        Response::success(['id' => $id], 'Thêm địa chỉ giao nhận hoa thành công', 201);
    }
}
