<?php
// Lumina Luxury Floral Boutique - Footer Template
require_once __DIR__ . '/cart-drawer.php';
?>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Brand Column -->
            <div class="footer-col">
                <a href="<?= url('index.php') ?>" class="brand-logo" style="align-items: flex-start; margin-bottom: 20px;">
                    <span class="brand-title" style="color: #FAF7F2;">Lumina</span>
                    <span class="brand-subtitle" style="color: var(--color-gold);">Haute Couture Floral</span>
                </a>
                <p style="font-size: 0.88rem; color: rgba(250,247,242,0.7); line-height: 1.7; margin-bottom: 20px;">
                    Thương hiệu hoa tươi nghệ thuật cao cấp. Chúng tôi không chỉ cắm hoa, chúng tôi dệt nên những thông điệp cảm xúc bất hủ qua từng cành hoa nhập khẩu tuyển chọn khắt khe.
                </p>
                <div style="display: flex; gap: 12px; font-size: 1.2rem;">
                    <span>🌸</span> <span>🌿</span> <span>✨</span>
                </div>
            </div>

            <!-- Collections -->
            <div class="footer-col">
                <h5>Bộ Sưu Tập</h5>
                <ul class="footer-links">
                    <li><a href="<?= url('products.php?category=peony') ?>">Hoa Mẫu Đơn Paris</a></li>
                    <li><a href="<?= url('products.php?category=rose') ?>">Hoa Hồng Ecuador</a></li>
                    <li><a href="<?= url('products.php?category=tulip') ?>">Hoa Tulip Hà Lan</a></li>
                    <li><a href="<?= url('products.php?category=hydrangea') ?>">Hoa Cẩm Tú Cầu</a></li>
                    <li><a href="<?= url('products.php?category=orchid') ?>">Lan Hồ Điệp Vương Giả</a></li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div class="footer-col">
                <h5>Trải Nghiệm Khách Hàng</h5>
                <ul class="footer-links">
                    <li><a href="<?= url('order-tracking.php') ?>">Theo Dõi Tiến Độ Đơn Hoa</a></li>
                    <li><a href="<?= url('products.php') ?>">Dịch Vụ Thiệp Thư Pháp</a></li>
                    <?php if (isAdmin()): ?>
                    <li><a href="<?= url('admin.php') ?>" style="color: var(--color-gold);">👑 Florist Studio Quản Trị</a></li>
                    <?php endif; ?>
                    <li><a href="javascript:void(0)" onclick="alert('Hotline VIP: 1900 8888 (24/7)')">Hotline VIP 24/7</a></li>
                    <li><a href="javascript:void(0)" onclick="alert('Cam kết bảo hành hoa tươi tối thiểu 3 - 5 ngày')">Cam Kết Chất Lượng</a></li>
                </ul>
            </div>

            <!-- Boutique Studio Addresses -->
            <div class="footer-col">
                <h5>Boutique Showroom</h5>
                <p style="font-size: 0.85rem; color: rgba(250,247,242,0.75); margin-bottom: 12px;">
                    📍 <b>Thảo Điền Studio:</b><br>
                    Villa 18, Đường 45, Phường Thảo Điền, TP. Thủ Đức, TP.HCM
                </p>
                <p style="font-size: 0.85rem; color: rgba(250,247,242,0.75); margin-bottom: 16px;">
                    📍 <b>Quận 1 Flagship:</b><br>
                    68 Đồng Khởi, Phường Bến Nghé, Quận 1, TP.HCM
                </p>
                <p style="font-size: 0.82rem; color: var(--color-gold);">
                    Giờ mở cửa: 07:00 - 22:00 (Mỗi ngày)
                </p>
            </div>
        </div>

        <div class="footer-bottom">
            <div>
                © <?= date('Y') ?> Lumina Luxury Floral Boutique. Toàn bộ hệ thống vận hành 100% PHP thuần.
            </div>
            <div style="display: flex; gap: 14px; align-items: center;">
                <?php if (isAdmin()): ?>
                    <a href="<?= url('admin.php') ?>" style="color: var(--color-gold); font-size: 0.82rem; font-weight: 600;">👑 Bảng Quản Trị Florist Studio</a>
                <?php elseif (!isLoggedIn()): ?>
                    <a href="javascript:void(0)" onclick="openAuthModal('login')" style="color: var(--color-gold); font-size: 0.82rem;">Đăng nhập</a>
                    <span style="color: rgba(250,247,242,0.3); font-size: 0.75rem;">•</span>
                    <a href="javascript:void(0)" onclick="openAuthModal('register')" style="color: var(--color-gold); font-size: 0.82rem;">Đăng ký khách hàng</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>

<!-- Auth Modal (Login / Register User) -->
<?php require_once __DIR__ . '/auth-modal.php'; ?>

<!-- Core Script -->
<script src="<?= asset('js/lumina.js') ?>"></script>
</body>
</html>
