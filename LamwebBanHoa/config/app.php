<?php
// Lumina Floral Boutique - App Configuration

// Helper function to read .env
function loadEnv($path) {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($key, $val) = explode('=', $line, 2);
            $key = trim($key);
            $val = trim($val, " \t\n\r\0\x0B\"'");
            if (!array_key_exists($key, $_SERVER) && !array_key_exists($key, $_ENV)) {
                putenv("$key=$val");
                $_ENV[$key] = $val;
                $_SERVER[$key] = $val;
            }
        }
    }
}

// Load .env
loadEnv(__DIR__ . '/../.env');

function env($key, $default = null) {
    $val = getenv($key);
    if ($val === false) {
        return $_ENV[$key] ?? $_SERVER[$key] ?? $default;
    }
    return $val;
}

return [
    'name' => 'Lumina Luxury Floral Boutique PHP API',
    'version' => '1.0.0',
    'env' => env('APP_ENV', 'development'),
    'port' => (int)env('PORT', 5000),
    'client_url' => env('CLIENT_URL', 'http://localhost:3000'),
    'jwt_secret' => env('JWT_SECRET', 'lumina_luxury_boutique_secret_key_2026'),
    'jwt_expires_in' => (int)env('JWT_EXPIRES_IN', 86400),
];
