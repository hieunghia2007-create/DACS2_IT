<?php
// Lumina Luxury Floral Boutique - Core Application Bootstrap

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoloader for Lumina\* classes in src/
spl_autoload_register(function ($class) {
    $prefix = 'Lumina\\';
    $baseDir = __DIR__ . '/../src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Load App & Database Config
require_once __DIR__ . '/app.php';
require_once __DIR__ . '/database.php';

// Helper: Dynamic Base URL (supports both built-in server & XAMPP/Laragon subdirectories)
function getBaseUrl(): string {
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $scriptDir = str_replace('\\', '/', $scriptDir);
    return rtrim($scriptDir, '/');
}

function url(string $path = ''): string {
    $base = getBaseUrl();
    $path = ltrim($path, '/');
    if ($base === '' || $base === '/') {
        return '/' . $path;
    }
    return $base . '/' . $path;
}

function asset(string $path): string {
    return url('assets/' . ltrim($path, '/'));
}

function getImgUrl(string|null $url): string {
    if (empty($url)) {
        return asset('images/ai_bouquets/rose_pink.jpg');
    }
    if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
        return $url;
    }
    return url($url);
}

function formatVND(float|int $amount): string {
    return number_format($amount, 0, ',', '.') . ' ₫';
}

function e(string|null $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool {
    return !empty($_SESSION['user']);
}

function isAdmin(): bool {
    return !empty($_SESSION['user']) && strtoupper($_SESSION['user']['role'] ?? '') === 'ADMIN';
}

