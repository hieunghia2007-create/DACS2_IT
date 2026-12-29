<?php
// Lumina Floral Boutique - Authentication Middleware

namespace Lumina\Middleware;

use Lumina\Utils\Response;
use Lumina\Utils\Jwt;

class AuthMiddleware {
    public static function getBearerToken(): ?string {
        $headers = [];
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
        } else {
            foreach ($_SERVER as $name => $value) {
                if (substr($name, 0, 5) == 'HTTP_') {
                    $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
                }
            }
        }

        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? $_SERVER['HTTP_AUTHORIZATION'] ?? null;
        if (!$authHeader) {
            return null;
        }

        if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public static function authenticate(): array {
        $token = self::getBearerToken();
        if (!$token) {
            Response::error('Vui lòng đăng nhập để thực hiện chức năng này', 401);
        }

        $payload = Jwt::verify($token);
        if (!$payload) {
            Response::error('Phiên đăng nhập không hợp lệ hoặc đã hết hạn', 401);
        }

        return $payload;
    }

    public static function optionalAuthenticate(): ?array {
        $token = self::getBearerToken();
        if (!$token) {
            return null;
        }

        return Jwt::verify($token);
    }

    public static function requireRoles(array $user, string ...$roles): void {
        if (!in_array($user['role'] ?? '', $roles, true)) {
            Response::error('Bạn không có quyền truy cập khu vực này', 403);
        }
    }
}
