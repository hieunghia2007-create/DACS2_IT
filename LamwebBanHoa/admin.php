<?php
// Lumina Luxury Floral Boutique - Florist Studio Quản Trị (100% PHP Thuần)
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'Florist Studio Quản Trị - Bloomy / Lumina Luxury Floral';
$pdo = Database::getConnection();

// Kiểm tra phiên đăng nhập: CHỈ TÀI KHOẢN ADMIN MỚI ĐƯỢC TRUY CẬP
$user = $_SESSION['user'] ?? null;
$isAdmin = $user && strtoupper($user['role'] ?? '') === 'ADMIN';

// Lấy danh sách đơn hàng (chỉ khi là ADMIN)
$orders = [];
$stats = [
    'total' => 0,
    'pending' => 0,
    'crafting' => 0,
    'inspection' => 0,
    'delivering' => 0,
    'delivered' => 0,
    'revenue' => 0
];

if ($isAdmin) {
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($orders as $o) {
        $st = strtoupper(trim($o['order_status']));
        $stats['total']++;
        if (in_array($st, ['PENDING', 'CONFIRMED'])) {
            $stats['pending']++;
        } elseif (in_array($st, ['PREPARING', 'CRAFTING'])) {
            $stats['crafting']++;
        } elseif (in_array($st, ['INSPECTION', 'PACKING'])) {
            $stats['inspection']++;
        } elseif (in_array($st, ['DELIVERING', 'SHIPPING'])) {
            $stats['delivering']++;
        } elseif (in_array($st, ['DELIVERED', 'COMPLETED'])) {
            $stats['delivered']++;
            $stats['revenue'] += (float)$o['total_amount'];
        }
    }
}

function getAdminBadge(string $status): array {
    $s = strtoupper(trim($status));
    return match($s) {
        'PENDING', 'CONFIRMED' => ['bg' => '#FEF3C7', 'color' => '#92400E', 'label' => 'Chờ Cắm Hoa'],
        'PREPARING', 'CRAFTING' => ['bg' => '#DBEAFE', 'color' => '#1E40AF', 'label' => 'Đang Cắm Hoa'],
        'INSPECTION', 'PACKING' => ['bg' => '#F3E8FF', 'color' => '#6B21A8', 'label' => 'Kiểm Định & Thắt Nơ'],
        'DELIVERING', 'SHIPPING' => ['bg' => '#FFEDD5', 'color' => '#C2410C', 'label' => 'Đang Giao Hoa'],
        'DELIVERED', 'COMPLETED' => ['bg' => '#DCFCE7', 'color' => '#166534', 'label' => 'Đã Giao Thành Công'],
        default => ['bg' => '#F3F4F6', 'color' => '#374151', 'label' => $status],
    };
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 40px 24px 100px;">
    <?php if (!$user): ?>
    <!-- 1. LOGIN SCREEN (CHỈ CHO PHÉP TÀI KHOẢN ADMIN) -->
    <div style="max-width: 500px; margin: 40px auto; background: #FFFFFF; border-radius: var(--radius-lg); border: 1px solid var(--color-border); padding: 40px; box-shadow: var(--shadow-lg); text-align: center;">
        <div style="font-size: 3.2rem; margin-bottom: 12px;">🌸</div>
        <span class="section-tag" style="background: rgba(212,175,55,0.12); color: var(--color-gold-dark);">Admin Studio Access</span>
        <h2 style="font-family: var(--font-heading); font-size: 1.85rem; margin-bottom: 10px;">Đăng Nhập Quản Trị Studio</h2>
        <p style="color: var(--color-text-muted); font-size: 0.88rem; margin-bottom: 26px; line-height: 1.6;">
            Khu vực bảo mật dành riêng cho <b>Quản Trị Viên (Admin)</b>. Các tài khoản khác không được phép truy cập.
        </p>

        <!-- Quick 1-Click Login: CHỈ DÀNH CHO ADMIN -->
        <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 22px;">
            <button onclick="quickLogin('admin')" class="btn btn-gold" style="width: 100%; padding: 15px; font-weight: 700;">
                👑 Đăng Nhập Nhanh: Admin Victoria Đặng
            </button>
        </div>

        <div style="margin: 20px 0; display: flex; align-items: center; gap: 10px; color: var(--color-text-muted); font-size: 0.78rem;">
            <div style="flex-grow: 1; height: 1px; background: var(--color-border);"></div>
            <span>HOẶC ĐĂNG NHẬP MẬT KHẨU ADMIN</span>
            <div style="flex-grow: 1; height: 1px; background: var(--color-border);"></div>
        </div>

        <form onsubmit="handleAdminPasswordLogin(event)" style="display: flex; flex-direction: column; gap: 14px; text-align: left;">
            <div>
                <label style="font-size: 0.8rem; font-weight: 600; color: var(--color-text); margin-bottom: 4px; display: block;">Email Quản Trị Viên:</label>
                <input type="email" id="admin-email" placeholder="admin@luminaflora.vn" required
                       style="width: 100%; padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.88rem; outline: none; background: #FFF;">
            </div>
            <div>
                <label style="font-size: 0.8rem; font-weight: 600; color: var(--color-text); margin-bottom: 4px; display: block;">Mật Khẩu:</label>
                <input type="password" id="admin-password" placeholder="Nhập mật khẩu..." required
                       style="width: 100%; padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.88rem; outline: none; background: #FFF;">
            </div>
            <button type="submit" id="admin-login-btn" class="btn btn-emerald" style="width: 100%; padding: 13px; font-size: 0.92rem; margin-top: 4px;">
                Đăng Nhập Quản Trị Viên
            </button>
        </form>
    </div>

    <?php elseif (!$isAdmin): ?>
    <!-- 2. ACCESS DENIED SCREEN IF USER LOGGED IN BUT NOT ADMIN -->
    <div style="max-width: 520px; margin: 50px auto; background: #FFFFFF; border-radius: var(--radius-lg); border: 1.5px solid #FCA5A5; padding: 40px; box-shadow: var(--shadow-lg); text-align: center;">
        <div style="font-size: 3.5rem; margin-bottom: 14px;">🚫</div>
        <span class="section-tag" style="background: #FEE2E2; color: #DC2626; border-color: #FCA5A5;">Quyền Truy Cập Bị Giới Hạn</span>
        <h2 style="font-family: var(--font-heading); font-size: 1.8rem; margin-bottom: 12px; color: #991B1B;">Chỉ Dành Cho Quản Trị Viên</h2>
        <p style="color: var(--color-text-muted); font-size: 0.92rem; margin-bottom: 24px; line-height: 1.6;">
            Bạn đang đăng nhập bằng tài khoản: <b style="color: var(--color-dark);"><?= e($user['fullName']) ?></b><br>
            Vai trò hiện tại: <span style="background: #FEF3C7; color: #92400E; padding: 2px 8px; border-radius: 4px; font-weight: 700;"><?= e($user['role']) ?></span>.<br><br>
            Trang Florist Studio chỉ cho phép tài khoản <b>Quản Trị Viên (Admin)</b> điều hành. Các tài khoản khác không có quyền truy cập.
        </p>

        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <button onclick="handleLogout()" class="btn btn-gold btn-sm" style="padding: 12px 22px;">
                Đổi Sang Tài Khoản Admin ➔
            </button>
            <a href="<?= url('index.php') ?>" class="btn btn-outline btn-sm" style="padding: 12px 22px;">
                Về Trang Chủ
            </a>
        </div>
    </div>

    <?php else: ?>
    <!-- 2. STUDIO DASHBOARD WHEN LOGGED IN -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 36px; flex-wrap: wrap; gap: 20px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <span class="section-tag" style="margin-bottom: 0;">Haute Couture Operations</span>
                <span style="font-size: 0.75rem; background: #DCFCE7; color: #166534; padding: 2px 8px; border-radius: 4px; font-weight: 700;">● Live Sync Active</span>
            </div>
            <h1 style="font-size: 2.2rem; font-family: var(--font-heading);">Florist Studio Điều Hành</h1>
            <p style="color: var(--color-text-muted); font-size: 0.9rem;">
                Xin chào <b><?= e($user['fullName']) ?></b> (<?= e($user['role']) ?>) • Nhấn đổi trạng thái để đẩy cập nhật trực tiếp cho khách hàng.
            </p>
        </div>

        <div style="display: flex; gap: 12px; align-items: center;">
            <a href="<?= url('order-tracking.php') ?>" target="_blank" class="btn btn-outline-gold btn-sm">
                Xem Màn Hình Khách Hàng (Tab Mới) ↗
            </a>
            <button onclick="handleLogout()" class="btn btn-outline btn-sm">
                Đăng Xuất
            </button>
        </div>
    </div>

    <!-- Metrics Cards Bar -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 18px; margin-bottom: 36px;">
        <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 20px; box-shadow: var(--shadow-sm);">
            <div style="font-size: 0.78rem; text-transform: uppercase; color: var(--color-text-muted); font-weight: 700; letter-spacing: 0.05em;">Tổng Đơn Hàng</div>
            <div id="stat-total" style="font-size: 2rem; font-weight: 700; color: var(--color-dark); margin-top: 6px; font-family: var(--font-heading);"><?= $stats['total'] ?></div>
        </div>

        <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 20px; box-shadow: var(--shadow-sm);">
            <div style="font-size: 0.78rem; text-transform: uppercase; color: #D97706; font-weight: 700; letter-spacing: 0.05em;">Chờ Cắm Hoa</div>
            <div id="stat-pending" style="font-size: 2rem; font-weight: 700; color: #D97706; margin-top: 6px; font-family: var(--font-heading);"><?= $stats['pending'] ?></div>
        </div>

        <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 20px; box-shadow: var(--shadow-sm);">
            <div style="font-size: 0.78rem; text-transform: uppercase; color: #2563EB; font-weight: 700; letter-spacing: 0.05em;">Đang Cắm Hoa</div>
            <div id="stat-crafting" style="font-size: 2rem; font-weight: 700; color: #2563EB; margin-top: 6px; font-family: var(--font-heading);"><?= $stats['crafting'] ?></div>
        </div>

        <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 20px; box-shadow: var(--shadow-sm);">
            <div style="font-size: 0.78rem; text-transform: uppercase; color: #7C3AED; font-weight: 700; letter-spacing: 0.05em;">Kiểm Định & Thắt Nơ</div>
            <div id="stat-inspection" style="font-size: 2rem; font-weight: 700; color: #7C3AED; margin-top: 6px; font-family: var(--font-heading);"><?= $stats['inspection'] ?></div>
        </div>

        <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 20px; box-shadow: var(--shadow-sm);">
            <div style="font-size: 0.78rem; text-transform: uppercase; color: #EA580C; font-weight: 700; letter-spacing: 0.05em;">Đang Vận Chuyển</div>
            <div id="stat-delivering" style="font-size: 2rem; font-weight: 700; color: #EA580C; margin-top: 6px; font-family: var(--font-heading);"><?= $stats['delivering'] ?></div>
        </div>

        <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 20px; box-shadow: var(--shadow-sm);">
            <div style="font-size: 0.78rem; text-transform: uppercase; color: #16A34A; font-weight: 700; letter-spacing: 0.05em;">Đã Giao Thành Công</div>
            <div id="stat-delivered" style="font-size: 2rem; font-weight: 700; color: #16A34A; margin-top: 6px; font-family: var(--font-heading);"><?= $stats['delivered'] ?></div>
        </div>

        <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 20px; box-shadow: var(--shadow-sm);">
            <div style="font-size: 0.78rem; text-transform: uppercase; color: var(--color-gold-dark); font-weight: 700; letter-spacing: 0.05em;">Doanh Thu Hoàn Tất</div>
            <div id="stat-revenue" style="font-size: 1.55rem; font-weight: 700; color: var(--color-gold-dark); margin-top: 6px; font-family: var(--font-heading);"><?= formatVND($stats['revenue']) ?></div>
        </div>
    </div>

    <!-- Orders Filter Tabs & Table Container -->
    <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); box-shadow: var(--shadow-sm); overflow: hidden;">
        
        <!-- Table Top Bar -->
        <div style="padding: 24px 28px; border-bottom: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <h3 style="font-family: var(--font-heading); font-size: 1.3rem;">Danh Sách Đơn Hàng Cần Xử Lý</h3>
                <span style="font-size: 0.84rem; color: var(--color-text-muted);">
                    Nhấn nút chuyển bước hoặc chọn trạng thái trực tiếp để cập nhật ngay cho khách
                </span>
            </div>

            <!-- Quick Filter Buttons -->
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button onclick="filterOrders('ALL')" class="order-filter-btn active" data-filter="ALL" style="padding: 6px 14px; border-radius: var(--radius-full); border: 1px solid var(--color-border); font-size: 0.8rem; cursor: pointer; background: var(--color-emerald); color: #fff;">
                    Tất Cả (<?= $stats['total'] ?>)
                </button>
                <button onclick="filterOrders('ACTIVE')" class="order-filter-btn" data-filter="ACTIVE" style="padding: 6px 14px; border-radius: var(--radius-full); border: 1px solid var(--color-border); font-size: 0.8rem; cursor: pointer; background: #fff; color: var(--color-text);">
                    Đang Xử Lý (<?= $stats['pending'] + $stats['crafting'] + $stats['inspection'] + $stats['delivering'] ?>)
                </button>
                <button onclick="filterOrders('COMPLETED')" class="order-filter-btn" data-filter="COMPLETED" style="padding: 6px 14px; border-radius: var(--radius-full); border: 1px solid var(--color-border); font-size: 0.8rem; cursor: pointer; background: #fff; color: var(--color-text);">
                    Đã Giao (<?= $stats['delivered'] ?>)
                </button>
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.88rem;">
                <thead>
                    <tr style="background: var(--color-bg); border-bottom: 1px solid var(--color-border); color: var(--color-text-muted); text-transform: uppercase; font-size: 0.76rem; letter-spacing: 0.06em;">
                        <th style="padding: 16px 20px;">Mã Đơn & Giờ Đặt</th>
                        <th style="padding: 16px 20px;">Người Nhận & Địa Chỉ</th>
                        <th style="padding: 16px 20px;">Khung Giờ Giao</th>
                        <th style="padding: 16px 20px;">Tổng Tiền</th>
                        <th style="padding: 16px 20px;">Trạng Thái</th>
                        <th style="padding: 16px 20px; text-align: right; min-width: 280px;">Cập Nhật Tiến Độ Trực Tiếp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="6" style="padding: 50px; text-align: center; color: var(--color-text-muted);">
                            Chưa có đơn hàng nào trong hệ thống.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($orders as $o): 
                        $statusRaw = strtoupper(trim($o['order_status']));
                        $badge = getAdminBadge($statusRaw);
                        $isFinished = in_array($statusRaw, ['DELIVERED', 'COMPLETED']);
                    ?>
                    <tr id="order-row-<?= e($o['id']) ?>" class="order-table-row" data-status="<?= e($statusRaw) ?>" style="border-bottom: 1px solid var(--color-border); transition: background 0.2s ease;">
                        <td style="padding: 18px 20px; font-weight: 700; font-family: var(--font-serif-brand);">
                            <a href="<?= url('order-tracking.php?code=' . e($o['order_number'])) ?>" target="_blank" style="color: var(--color-emerald); text-decoration: underline;" title="Mở trang xem tiến độ">
                                <?= e($o['order_number']) ?> ↗
                            </a>
                            <div style="font-size: 0.74rem; color: var(--color-text-muted); font-family: var(--font-sans); font-weight: 400; margin-top: 4px;">
                                <?= date('H:i - d/m/Y', strtotime($o['created_at'])) ?>
                            </div>
                        </td>

                        <td style="padding: 18px 20px;">
                            <div style="font-weight: 600; color: var(--color-dark);"><?= e($o['recipient_name']) ?></div>
                            <div style="font-size: 0.78rem; color: var(--color-text-muted);"><?= e($o['recipient_phone']) ?></div>
                            <div style="font-size: 0.75rem; color: var(--color-text-muted); max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= e($o['shipping_address']) ?>">
                                📍 <?= e($o['shipping_address']) ?>
                            </div>
                            <?php if (!empty($o['card_message'])): ?>
                            <div style="font-size: 0.72rem; color: var(--color-gold-dark); margin-top: 2px;">
                                ✍️ Có thiệp chúc mừng
                            </div>
                            <?php endif; ?>
                        </td>

                        <td style="padding: 18px 20px;">
                            <div style="font-weight: 600; color: var(--color-emerald);"><?= e($o['delivery_time_slot']) ?></div>
                            <div style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 2px;">
                                📅 <?= date('d/m/Y', strtotime($o['delivery_date'])) ?>
                            </div>
                        </td>

                        <td style="padding: 18px 20px; font-weight: 700; color: var(--color-emerald); font-size: 0.95rem; font-family: var(--font-heading);">
                            <?= formatVND((float)$o['total_amount']) ?>
                        </td>

                        <td style="padding: 18px 20px;">
                            <span id="row-status-badge-<?= e($o['id']) ?>" style="display: inline-block; padding: 5px 14px; border-radius: var(--radius-full); font-size: 0.76rem; font-weight: 700; background: <?= $badge['bg'] ?>; color: <?= $badge['color'] ?>; white-space: nowrap;">
                                <?= e($statusRaw) ?> (<?= e($badge['label']) ?>)
                            </span>
                        </td>

                        <!-- Direct Actions & Status Selector -->
                        <td style="padding: 18px 20px; text-align: right;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center; flex-wrap: wrap;">
                                
                                <!-- Primary Next Step Button -->
                                <div id="action-btn-container-<?= e($o['id']) ?>">
                                    <?php if (in_array($statusRaw, ['PENDING', 'CONFIRMED'])): ?>
                                        <button onclick="updateOrderStatus('<?= e($o['id']) ?>', 'PREPARING', 'Nghệ nhân đang tuyển chọn hoa tươi phòng lạnh')" class="btn btn-emerald btn-sm" style="padding: 6px 14px; font-size: 0.78rem;">
                                            🌸 Bắt Đầu Cắm Hoa
                                        </button>
                                    <?php elseif (in_array($statusRaw, ['PREPARING', 'CRAFTING'])): ?>
                                        <button onclick="updateOrderStatus('<?= e($o['id']) ?>', 'INSPECTION', 'Đã cắm xong, nghệ nhân đang kiểm định & thắt nơ lụa')" class="btn btn-gold btn-sm" style="padding: 6px 14px; font-size: 0.78rem;">
                                            🎀 Kiểm Định & Thắt Nơ
                                        </button>
                                    <?php elseif (in_array($statusRaw, ['INSPECTION', 'PACKING'])): ?>
                                        <button onclick="updateOrderStatus('<?= e($o['id']) ?>', 'DELIVERING', 'Shipper Lumina đang vận chuyển bằng thùng bảo ôn lạnh')" class="btn btn-emerald btn-sm" style="padding: 6px 14px; font-size: 0.78rem;">
                                            🚚 Bắt Đầu Giao Hoa
                                        </button>
                                    <?php elseif (in_array($statusRaw, ['DELIVERING', 'SHIPPING'])): ?>
                                        <button onclick="updateOrderStatus('<?= e($o['id']) ?>', 'DELIVERED', 'Đã trao hoa tận tay người nhận với nụ cười rạng rỡ')" class="btn btn-gold btn-sm" style="padding: 6px 14px; font-size: 0.78rem;">
                                            🎉 Xác Nhận Đã Giao
                                        </button>
                                    <?php else: ?>
                                        <span style="font-size: 0.8rem; color: #16A34A; font-weight: 700; padding: 4px 8px;">
                                            ✓ Hoàn Tất Giao Hoa
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <!-- Jump to Any Stage Dropdown -->
                                <select onchange="onDirectStatusSelect('<?= e($o['id']) ?>', this.value)" 
                                        style="padding: 5px 10px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.76rem; background: #FFF; outline: none; cursor: pointer;">
                                    <option value="" disabled selected>Chuyển bước...</option>
                                    <option value="PENDING" <?= in_array($statusRaw, ['PENDING', 'CONFIRMED']) ? 'selected' : '' ?>>1. Tiếp Nhận</option>
                                    <option value="PREPARING" <?= in_array($statusRaw, ['PREPARING', 'CRAFTING']) ? 'selected' : '' ?>>2. Cắm Hoa</option>
                                    <option value="INSPECTION" <?= in_array($statusRaw, ['INSPECTION', 'PACKING']) ? 'selected' : '' ?>>3. Kiểm Định</option>
                                    <option value="DELIVERING" <?= in_array($statusRaw, ['DELIVERING', 'SHIPPING']) ? 'selected' : '' ?>>4. Đang Giao</option>
                                    <option value="DELIVERED" <?= in_array($statusRaw, ['DELIVERED', 'COMPLETED']) ? 'selected' : '' ?>>5. Đã Giao</option>
                                </select>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
async function quickLogin(role) {
    try {
        const res = await fetch('<?= url('ajax.php?action=quick_login') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ role: 'admin' })
        });
        const data = await res.json();
        if (data.success) {
            showToast('Đăng nhập Quản Trị Viên thành công!', 'success');
            setTimeout(() => window.location.reload(), 400);
        } else {
            alert(data.message || 'Lỗi đăng nhập');
        }
    } catch (e) {
        alert('Lỗi: ' + e.message);
    }
}

async function handleAdminPasswordLogin(e) {
    e.preventDefault();
    const btn = document.getElementById('admin-login-btn');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Đang xác thực quyền Admin...';
    }

    const email = document.getElementById('admin-email').value.trim();
    const password = document.getElementById('admin-password').value;

    try {
        const res = await fetch('<?= url('ajax.php?action=admin_login') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email: email, password: password })
        });
        const data = await res.json();
        if (data.success) {
            showToast('Đăng nhập Quản Trị Viên thành công!', 'success');
            setTimeout(() => window.location.reload(), 400);
        } else {
            alert('Truy cập bị từ chối: ' + (data.message || 'Sai thông tin hoặc không có quyền Admin'));
            if (btn) {
                btn.disabled = false;
                btn.textContent = 'Đăng Nhập Quản Trị Viên';
            }
        }
    } catch (err) {
        alert('Lỗi kết nối: ' + err.message);
        if (btn) {
            btn.disabled = false;
            btn.textContent = 'Đăng Nhập Quản Trị Viên';
        }
    }
}

async function handleLogout() {
    await fetch('<?= url('ajax.php?action=logout') ?>');
    window.location.reload();
}

function onDirectStatusSelect(orderId, nextStatus) {
    if (!nextStatus) return;
    const noteMap = {
        'PENDING': 'Hệ thống đã tiếp nhận đơn hoa',
        'PREPARING': 'Nghệ nhân Florist đang cắm hoa trong phòng lạnh',
        'INSPECTION': 'Đang kiểm định cánh hoa & thắt nơ thiệp hoàng gia',
        'DELIVERING': 'Shipper chuyên biệt đang trên đường giao hoa',
        'DELIVERED': 'Tác phẩm hoa đã trao tận tay người nhận thành công'
    };
    updateOrderStatus(orderId, nextStatus, noteMap[nextStatus] || 'Cập nhật trạng thái');
}

async function updateOrderStatus(orderId, nextStatus, note) {
    try {
        const res = await fetch('<?= url('ajax.php?action=update_order_status&id=') ?>' + encodeURIComponent(orderId), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                status: nextStatus,
                note: note,
                title: note
            })
        });

        const data = await res.json();
        if (data.success) {
            showToast(`✨ Đã cập nhật tiến độ đơn sang: <b>${nextStatus}</b>! Màn hình khách hàng đang đồng bộ tự động.`, 'success');
            setTimeout(() => {
                window.location.reload();
            }, 600);
        } else {
            alert('Lỗi cập nhật: ' + (data.message || 'Không thể đổi trạng thái'));
        }
    } catch (e) {
        alert('Lỗi kết nối: ' + e.message);
    }
}

function filterOrders(type) {
    document.querySelectorAll('.order-filter-btn').forEach(b => {
        b.style.background = '#fff';
        b.style.color = 'var(--color-text)';
    });
    const clickedBtn = document.querySelector(`.order-filter-btn[data-filter="${type}"]`);
    if (clickedBtn) {
        clickedBtn.style.background = 'var(--color-emerald)';
        clickedBtn.style.color = '#fff';
    }

    const rows = document.querySelectorAll('.order-table-row');
    rows.forEach(r => {
        const st = r.getAttribute('data-status');
        const isFinished = (st === 'DELIVERED' || st === 'COMPLETED');
        if (type === 'ALL') {
            r.style.display = '';
        } else if (type === 'ACTIVE') {
            r.style.display = !isFinished ? '' : 'none';
        } else if (type === 'COMPLETED') {
            r.style.display = isFinished ? '' : 'none';
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
