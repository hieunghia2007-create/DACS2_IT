<?php
// Bloomy / Lumina Luxury Floral Boutique - Header Template
if (!defined('BASE_BOOTSTRAP_LOADED')) {
    require_once __DIR__ . '/../config/bootstrap.php';
    define('BASE_BOOTSTRAP_LOADED', true);
}

$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
$pageTitle = $pageTitle ?? 'bloomy. — Tuyệt tác hoa tươi nghệ thuật';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="bloomy. - Thương hiệu hoa tươi nhập khẩu cao cấp. Thiết kế độc bản, Bloom Studio tự thiết kế bó hoa bằng AI, làm thiệp thư pháp thủ công và giao hoa hỏa tốc.">
    <link rel="stylesheet" href="<?= asset('css/lumina.css') ?>">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🌸</text></svg>">
</head>
<body>

<!-- Floating Rose Petals Canvas Particle Effect -->
<canvas id="petals-canvas"></canvas>

<!-- Top Announcement Bar -->
<div style="background: #122118; color: #FAF7F2; font-size: 0.78rem; letter-spacing: 0.08em; text-align: center; padding: 8px 16px; border-bottom: 1px solid rgba(212,175,55,0.25);">
    <span style="color: #D4AF37;">✦</span> BLOOM STUDIO: TỰ THIẾT KẾ BÓ HOA BẰNG AI • GIAO HỎA TỐC 2 GIỜ • TẶNG KÈM THIỆP THƯ PHÁP HOÀNG GIA <span style="color: #D4AF37;">✦</span>
</div>

<!-- Main Sticky Header -->
<header class="site-header">
    <div class="container header-inner">
        <!-- Logo matching screenshot "bloomy." -->
        <a href="<?= url('index.php') ?>" class="brand-logo" style="flex-direction: row; align-items: baseline; gap: 4px;">
            <span class="brand-title" style="font-family: var(--font-heading); font-size: 2rem; font-weight: 700; text-transform: lowercase; letter-spacing: -0.02em; color: #1A202C;">
                bloomy<span style="color: var(--color-gold-dark);">.</span>
            </span>
        </a>

        <!-- Navigation Links matching user screenshot: Trang chủ | Hoa mẫu | Bloom Studio | Đơn của tôi -->
        <nav>
            <ul class="nav-links">
                <li>
                    <a href="<?= url('index.php') ?>" class="nav-link <?= $currentScript === 'index.php' ? 'active' : '' ?>">
                        Trang chủ
                    </a>
                </li>
                <li>
                    <a href="<?= url('products.php') ?>" class="nav-link <?= $currentScript === 'products.php' ? 'active' : '' ?>">
                        Hoa mẫu
                    </a>
                </li>
                <li>
                    <a href="<?= url('designer.php') ?>" class="nav-link <?= $currentScript === 'designer.php' ? 'active' : '' ?>" style="<?= $currentScript === 'designer.php' ? 'color: var(--color-emerald); font-weight: 700;' : '' ?>">
                        Bloom Studio
                    </a>
                </li>
                <li>
                    <a href="<?= url('order-tracking.php') ?>" class="nav-link <?= $currentScript === 'order-tracking.php' ? 'active' : '' ?>">
                        Đơn của tôi
                    </a>
                </li>
                <?php if (isAdmin()): ?>
                <li>
                    <a href="<?= url('admin.php') ?>" class="nav-link <?= $currentScript === 'admin.php' ? 'active' : '' ?>" style="font-size: 0.8rem; color: var(--color-gold-dark); font-weight: 600;">
                        👑 Florist Studio
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>

        <!-- Right Actions -->
        <div class="header-actions" style="display: flex; align-items: center; gap: 10px;">
            <a href="<?= url('designer.php') ?>" class="btn btn-gold btn-sm" style="display: none; @media(min-width: 768px){ display: inline-flex; } font-size: 0.8rem; padding: 8px 18px;">
                ✨ Tự Thiết Kế Bó Hoa
            </a>

            <!-- User Auth Section -->
            <?php $curUser = currentUser(); ?>
            <?php if ($curUser): ?>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <?php if (isAdmin()): ?>
                        <a href="<?= url('admin.php') ?>" title="Khu vực Quản Trị Viên" style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.78rem; background: #FEF3C7; color: #92400E; padding: 5px 12px; border-radius: 999px; text-decoration: none; font-weight: 700; border: 1px solid #FCD34D;">
                            👑 Admin
                        </a>
                    <?php else: ?>
                        <a href="<?= url('order-tracking.php') ?>" title="Đơn hàng của tôi" style="display: inline-flex; align-items: center; gap: 5px; font-size: 0.82rem; color: var(--color-dark); text-decoration: none; font-weight: 600; padding: 4px 8px; background: rgba(0,0,0,0.04); border-radius: 999px;">
                            <span>👤</span> <span style="max-width: 110px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= e(explode(' ', trim($curUser['fullName']))[0]) ?></span>
                        </a>
                    <?php endif; ?>
                    <button onclick="handleGlobalLogout()" title="Đăng xuất" style="background: none; border: 1px solid var(--color-border); border-radius: 999px; padding: 5px 10px; font-size: 0.75rem; color: var(--color-text-muted); cursor: pointer; transition: all 0.2s;">
                        Thoát
                    </button>
                </div>
            <?php else: ?>
                <div style="display: flex; align-items: center; gap: 6px;">
                    <button onclick="openAuthModal('login')" class="btn btn-outline btn-sm" style="font-size: 0.78rem; padding: 6px 13px; border-radius: 999px;">
                        Đăng nhập
                    </button>
                    <button onclick="openAuthModal('register')" class="btn btn-emerald btn-sm" style="font-size: 0.78rem; padding: 6px 13px; border-radius: 999px;">
                        Đăng ký
                    </button>
                </div>
            <?php endif; ?>

            <button class="cart-btn" onclick="LuminaCart.open()" aria-label="Giỏ hoa">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <span class="cart-badge" style="display: none;">0</span>
            </button>
        </div>
    </div>
</header>
