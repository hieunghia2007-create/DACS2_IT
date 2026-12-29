<?php
// Lumina Luxury Floral Boutique - Đặt Hoa & Thanh Toán (100% PHP Thuần)
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'Đặt Hoa & Thanh Toán - Lumina Luxury Floral';
$pdo = Database::getConnection();
$user = currentUser();

// Lấy danh sách khung giờ giao hàng
$slots = $pdo->query("SELECT * FROM delivery_slot_configs WHERE is_active = 1 ORDER BY start_time ASC")->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 50px 24px 100px;">
    <!-- Page Header -->
    <div style="text-align: center; max-width: 600px; margin: 0 auto 40px;">
        <span class="section-tag">Trải Nghiệm Đặt Hoa Thượng Lưu</span>
        <h1 style="font-size: 2.4rem; font-family: var(--font-heading);">Hoàn Tất Đơn Đặt Hoa</h1>
        <p style="color: var(--color-text-muted); font-size: 0.92rem;">
            Chăm chút từng chi tiết để món quà hoa tươi của bạn được trao gửi hoàn hảo nhất.
        </p>
    </div>

    <!-- Empty Cart Warning -->
    <div id="checkout-empty-warning" style="display: none; text-align: center; padding: 60px 20px; background: #fff; border-radius: var(--radius-md); border: 1px solid var(--color-border); max-width: 600px; margin: 0 auto;">
        <div style="font-size: 3rem; margin-bottom: 12px;">🌸</div>
        <h3 style="font-size: 1.3rem; margin-bottom: 8px;">Giỏ hoa của bạn đang trống</h3>
        <p style="color: var(--color-text-muted); margin-bottom: 20px;">Vui lòng chọn ít nhất một tác phẩm hoa tươi trước khi thanh toán.</p>
        <a href="<?= url('products.php') ?>" class="btn btn-gold">Khám Phá Bộ Sưu Tập</a>
    </div>

    <!-- Main Checkout Form Grid -->
    <div id="checkout-main-grid" style="display: grid; grid-template-columns: 1.3fr 0.9fr; gap: 50px; align-items: start;">
        <!-- Left: Delivery & Recipient Form -->
        <form id="checkout-form" onsubmit="handleCheckoutSubmit(event)">
            <!-- 1. Recipient Info -->
            <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 30px; margin-bottom: 24px; box-shadow: var(--shadow-sm);">
                <h3 style="font-family: var(--font-heading); font-size: 1.25rem; color: var(--color-emerald); margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                    1. Thông Tin Người Nhận Hoa
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px;">Họ & Tên người nhận *</label>
                        <input type="text" name="recipientName" required placeholder="Ví dụ: Trần Linh Đan"
                               style="width: 100%; padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.9rem; outline: none;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px;">Số điện thoại người nhận *</label>
                        <input type="tel" name="recipientPhone" required placeholder="0908 123 456"
                               style="width: 100%; padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.9rem; outline: none;">
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px;">Địa chỉ chi tiết (Số nhà, tên đường, tòa nhà) *</label>
                    <input type="text" name="shippingAddress" required placeholder="Villa 18, Đường 45, Thảo Điền, TP. Thủ Đức"
                           style="width: 100%; padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.9rem; outline: none;">
                </div>
            </div>

            <!-- 2. Delivery Date & Time Slot -->
            <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 30px; margin-bottom: 24px; box-shadow: var(--shadow-sm);">
                <h3 style="font-family: var(--font-heading); font-size: 1.25rem; color: var(--color-emerald); margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                    2. Ngày & Khung Giờ Giao Hoa
                </h3>

                <div style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px;">Chọn ngày giao *</label>
                    <input type="date" name="deliveryDate" id="delivery-date-input" required
                           min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>"
                           style="width: 100%; padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.9rem; outline: none;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 10px;">Chọn khung giờ mong muốn *</label>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <?php foreach ($slots as $idx => $slot): ?>
                        <label style="display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border: 1px solid var(--color-border); border-radius: var(--radius-sm); cursor: pointer; background: #fff;" class="slot-option">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <input type="radio" name="deliveryTimeSlot" value="<?= e($slot['label']) ?>" <?= $idx === 0 ? 'checked' : '' ?> onchange="updateShippingSlotFee(<?= (float)$slot['extra_fee'] ?>)">
                                <span style="font-size: 0.88rem; font-weight: 500;"><?= e($slot['label']) ?></span>
                            </div>
                            <?php if ($slot['extra_fee'] > 0): ?>
                                <span style="font-size: 0.78rem; color: #DC2626; font-weight: 600;">+<?= formatVND((float)$slot['extra_fee']) ?> (Phụ phí đêm)</span>
                            <?php else: ?>
                                <span style="font-size: 0.78rem; color: #16A34A; font-weight: 600;">Chuẩn</span>
                            <?php endif; ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- 3. Sender Info & Card Message -->
            <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 30px; margin-bottom: 24px; box-shadow: var(--shadow-sm);">
                <h3 style="font-family: var(--font-heading); font-size: 1.25rem; color: var(--color-emerald); margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                    3. Lời Chúc & Người Gửi
                </h3>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px;">Nội dung thiệp chúc mừng viết tay</label>
                    <textarea name="cardMessage" id="checkout-card-message" rows="3" placeholder="Nhập lời chúc muốn viết lên thiệp chúc mừng tặng kèm..."
                              style="width: 100%; padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.9rem; outline: none;"></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px;">Tên người gửi (Bạn)</label>
                        <input type="text" name="senderName" value="<?= e($user['fullName'] ?? '') ?>" placeholder="Tên hoặc biệt danh của bạn"
                               style="width: 100%; padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.9rem; outline: none;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px;">Số điện thoại người gửi</label>
                        <input type="tel" name="senderPhone" value="<?= e($user['phone'] ?? '') ?>" placeholder="Để shipper gọi khi cần"
                               style="width: 100%; padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.9rem; outline: none;">
                    </div>
                </div>

                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.85rem;">
                    <input type="checkbox" name="isAnonymous" value="1">
                    <span>Gửi hoa ẩn danh (Bảo mật danh tính người tặng hoàn toàn)</span>
                </label>
            </div>

            <!-- 4. Payment Method -->
            <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 30px; box-shadow: var(--shadow-sm);">
                <h3 style="font-family: var(--font-heading); font-size: 1.25rem; color: var(--color-emerald); margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                    4. Phương Thức Thanh Toán
                </h3>

                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <label style="display: flex; align-items: center; gap: 12px; padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-sm); cursor: pointer;">
                        <input type="radio" name="paymentMethod" value="BANK_TRANSFER" checked>
                        <div>
                            <div style="font-weight: 600; font-size: 0.92rem;">Chuyển Khoản Ngân Hàng (Quét Mã VietQR)</div>
                            <div style="font-size: 0.78rem; color: var(--color-text-muted);">Tự động xác nhận giao dịch trong 30 giây</div>
                        </div>
                    </label>

                    <label style="display: flex; align-items: center; gap: 12px; padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-sm); cursor: pointer;">
                        <input type="radio" name="paymentMethod" value="MOMO">
                        <div>
                            <div style="font-weight: 600; font-size: 0.92rem;">Ví Điện Tử MoMo</div>
                            <div style="font-size: 0.78rem; color: var(--color-text-muted);">Thanh toán một chạm tiện lợi</div>
                        </div>
                    </label>

                    <label style="display: flex; align-items: center; gap: 12px; padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-sm); cursor: pointer;">
                        <input type="radio" name="paymentMethod" value="COD">
                        <div>
                            <div style="font-weight: 600; font-size: 0.92rem;">Thanh Toán Khi Nhận Hoa (COD)</div>
                            <div style="font-size: 0.78rem; color: var(--color-text-muted);">Áp dụng giao trực tiếp cho người đặt nhận</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Submit Button (Mobile) -->
            <div style="margin-top: 30px;">
                <button type="submit" id="submit-order-btn" class="btn btn-gold" style="width: 100%; padding: 16px; font-size: 1.05rem;">
                    Xác Nhận Đặt Hoa Ngay
                </button>
            </div>
        </form>

        <!-- Right: Order Summary Sidebar -->
        <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 30px; box-shadow: var(--shadow-sm); position: sticky; top: 110px;">
            <h3 style="font-family: var(--font-heading); font-size: 1.25rem; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid var(--color-border);">
                Đơn Hàng Của Bạn
            </h3>

            <div id="checkout-items-list" style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 24px; max-height: 320px; overflow-y: auto;">
                <!-- Rendered dynamically from LuminaCart -->
            </div>

            <div style="border-top: 1px solid var(--color-border); padding-top: 16px; display: flex; flex-direction: column; gap: 10px; font-size: 0.9rem;">
                <div style="display: flex; justify-content: space-between; color: var(--color-text-muted);">
                    <span>Tạm tính hoa:</span>
                    <span id="summary-subtotal" style="font-weight: 600; color: var(--color-text);">0 ₫</span>
                </div>
                <div style="display: flex; justify-content: space-between; color: var(--color-text-muted);">
                    <span>Phí vận chuyển:</span>
                    <span id="summary-shipping" style="font-weight: 600; color: #16A34A;">Miễn phí</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700; color: var(--color-emerald); padding-top: 12px; border-top: 1px dashed var(--color-border);">
                    <span>Tổng thanh toán:</span>
                    <span id="summary-total" style="font-family: var(--font-heading);">0 ₫</span>
                </div>
            </div>

            <div style="margin-top: 24px; padding: 14px; background: var(--color-bg-alt); border-radius: var(--radius-sm); font-size: 0.8rem; color: var(--color-text-muted); line-height: 1.5;">
                🌸 <b>Cam kết Lumina:</b> Hoa được bó mới 100% ngay sau khi đơn hàng được xác nhận, kèm gói dưỡng hoa & thiệp chúc mừng hoàng gia.
            </div>
        </div>
    </div>
</div>

<script>
let extraSlotFee = 0;

function renderCheckoutItems() {
    const items = LuminaCart.getItems();
    const container = document.getElementById('checkout-items-list');
    const warning = document.getElementById('checkout-empty-warning');
    const grid = document.getElementById('checkout-main-grid');

    if (!items || items.length === 0) {
        if (warning) warning.style.display = 'block';
        if (grid) grid.style.display = 'none';
        return;
    }

    if (warning) warning.style.display = 'none';
    if (grid) grid.style.display = 'grid';

    let html = '';
    let subtotal = 0;

    items.forEach(item => {
        const itemTotal = item.price * item.qty;
        subtotal += itemTotal;
        html += `
            <div style="display: flex; gap: 12px; align-items: center; border-bottom: 1px solid #F3EFE6; padding-bottom: 10px;">
                <img src="${item.image}" style="width: 50px; height: 50px; border-radius: 6px; object-fit: cover;">
                <div style="flex-grow: 1;">
                    <div style="font-size: 0.88rem; font-weight: 600;">${item.name}</div>
                    <div style="font-size: 0.75rem; color: #78716C;">${item.variantName} x ${item.qty}</div>
                </div>
                <div style="font-weight: 600; font-size: 0.9rem; color: var(--color-emerald);">
                    ${new Intl.NumberFormat('vi-VN').format(itemTotal)} ₫
                </div>
            </div>
        `;

        // If card message is in cart item, populate
        if (item.cardMessage && !document.getElementById('checkout-card-message').value) {
            document.getElementById('checkout-card-message').value = item.cardMessage;
        }
    });

    if (container) container.innerHTML = html;

    const subtotalEl = document.getElementById('summary-subtotal');
    const shippingEl = document.getElementById('summary-shipping');
    const totalEl = document.getElementById('summary-total');

    if (subtotalEl) subtotalEl.textContent = new Intl.NumberFormat('vi-VN').format(subtotal) + ' ₫';
    if (shippingEl) {
        shippingEl.textContent = extraSlotFee > 0 ? new Intl.NumberFormat('vi-VN').format(extraSlotFee) + ' ₫' : 'Miễn phí';
    }
    if (totalEl) totalEl.textContent = new Intl.NumberFormat('vi-VN').format(subtotal + extraSlotFee) + ' ₫';
}

function updateShippingSlotFee(fee) {
    extraSlotFee = fee;
    renderCheckoutItems();
}

async function handleCheckoutSubmit(e) {
    e.preventDefault();
    const btn = document.getElementById('submit-order-btn');
    btn.disabled = true;
    btn.textContent = 'Đang xử lý tạo đơn hàng...';

    const form = e.target;
    const formData = new FormData(form);

    const items = LuminaCart.getItems().map(item => ({
        productId: item.id,
        productVariantId: item.variantId || null,
        quantity: item.qty,
        name: item.name,
        price: item.price,
        image: item.image,
        variantName: item.variantName || ''
    }));

    const payload = {
        recipientName: formData.get('recipientName'),
        recipientPhone: formData.get('recipientPhone'),
        shippingAddress: formData.get('shippingAddress'),
        deliveryDate: formData.get('deliveryDate'),
        deliveryTimeSlot: formData.get('deliveryTimeSlot'),
        senderName: formData.get('senderName'),
        senderPhone: formData.get('senderPhone'),
        isAnonymous: formData.get('isAnonymous') ? 1 : 0,
        cardMessage: formData.get('cardMessage'),
        paymentMethod: formData.get('paymentMethod'),
        items: items
    };

    try {
        const res = await fetch('<?= url('ajax.php?action=create_order') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (data.success && data.data && data.data.orderNumber) {
            LuminaCart.clear();
            showToast('Đặt hoa thành công! Đang chuyển đến trang theo dõi...', 'success');
            setTimeout(() => {
                window.location.href = '<?= url('order-tracking.php?code=') ?>' + encodeURIComponent(data.data.orderNumber);
            }, 1000);
        } else {
            alert('Lỗi: ' + (data.message || 'Không thể tạo đơn hàng'));
            btn.disabled = false;
            btn.textContent = 'Xác Nhận Đặt Hoa Ngay';
        }
    } catch (err) {
        alert('Lỗi kết nối máy chủ: ' + err.message);
        btn.disabled = false;
        btn.textContent = 'Xác Nhận Đặt Hoa Ngay';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    renderCheckoutItems();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
