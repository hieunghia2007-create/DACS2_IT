<?php
// Lumina Floral Boutique - Pure PHP JWT Helper (HS256)

namespace Lumina\Utils;

class Jwt {
    private static function base64UrlEncode(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string {
        return base64_decode(strtr($data, '-_', '+/'));
    }

    public static function generate(array $payload, int $expiresIn = 86400): string {
        $secret = env('JWT_SECRET', 'lumina_luxury_boutique_secret_key_2026');
        $header = ['typ' => 'JWT', 'alg' => 'HS256'];

        $payload['iat'] = time();
        $payload['exp'] = time() + $expiresIn;

        $base64Header = self::base64UrlEncode(json_encode($header));
        $base64Payload = self::base64UrlEncode(json_encode($payload));

        $signature = hash_hmac('sha256', "$base64Header.$base64Payload", $secret, true);
        $base64Signature = self::base64UrlEncode($signature);

        return "$base64Header.$base64Payload.$base64Signature";
    }

    public static function verify(string $token): ?array {
        $secret = env('JWT_SECRET', 'lumina_luxury_boutique_secret_key_2026');
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        list($base64Header, $base64Payload, $base64Signature) = $parts;

        $signature = self::base64UrlDecode($base64Signature);
        $expectedSignature = hash_hmac('sha256', "$base64Header.$base64Payload", $secret, true);

        if (!hash_equals($signature, $expectedSignature)) {
            return null;
        }

        $payload = json_decode(self::base64UrlDecode($base64Payload), true);
        if (!$payload || !isset($payload['exp']) || $payload['exp'] < time()) {
            return null;
        }

        return $payload;
    }

    public static function generateTokens(array $user): array {
        $accessExpires = (int)env('JWT_EXPIRES_IN', 86400); // 24h
        $refreshExpires = 7 * 86400; // 7 days

        $payload = [
            'userId' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        return [
            'accessToken' => self::generate($payload, $accessExpires),
            'refreshToken' => self::generate($payload, $refreshExpires),
        ];
    }
}
