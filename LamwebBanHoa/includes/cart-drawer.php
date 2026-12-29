<!-- Lumina Luxury Cart Slide-over Drawer -->
<div class="cart-drawer-overlay" id="cart-drawer-overlay">
    <div class="cart-drawer">
        <div class="cart-drawer-header">
            <div>
                <h3 style="font-family: var(--font-heading); font-size: 1.25rem;">Bộ Sưu Tập Giỏ Hoa</h3>
                <p style="font-size: 0.78rem; color: var(--color-text-muted);">Những tuyệt phẩm hoa tươi bạn đã chọn</p>
            </div>
            <button onclick="LuminaCart.close()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--color-text-muted);">&times;</button>
        </div>

        <div class="cart-drawer-items" id="cart-items-container">
            <!-- Dynamic items rendered via LuminaCart.render() in JS -->
        </div>

        <div class="cart-drawer-footer">
            <div class="cart-subtotal-row">
                <span style="font-weight: 500; font-size: 0.95rem; color: var(--color-text-muted);">Tạm tính:</span>
                <span id="cart-subtotal-val" style="color: var(--color-emerald); font-family: var(--font-heading); font-size: 1.3rem;">0 ₫</span>
            </div>
            <p style="font-size: 0.75rem; color: var(--color-text-muted); margin-bottom: 16px;">
                * Phí giao hàng và phụ phí khung giờ sẽ được tính tại bước thanh toán.
            </p>
            <a href="<?= url('checkout.php') ?>" id="cart-checkout-btn" class="btn btn-gold" style="width: 100%;">
                Tiến Hành Đặt Hoa Ngay
            </a>
        </div>
    </div>
</div>
