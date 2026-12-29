<?php
// Lumina Luxury Floral Boutique - Theo Dõi Đơn Hoa Thời Gian Thực (100% PHP Thuần)
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'Theo Dõi Đơn Hoa Thời Gian Thực - Bloomy / Lumina Floral';
$pdo = Database::getConnection();

$user = currentUser();
$isAdmin = isAdmin();

// Lấy danh sách các đơn hàng phù hợp với quyền hạn người dùng
$recentOrders = [];
if ($isAdmin) {
    // Admin xem được danh sách đơn hàng toàn hệ thống để giám sát
    $recentOrdersStmt = $pdo->query("SELECT order_number, recipient_name, total_amount, order_status, created_at FROM orders ORDER BY created_at DESC LIMIT 8");
    $recentOrders = $recentOrdersStmt->fetchAll(PDO::FETCH_ASSOC);
} elseif ($user) {
    // Khách hàng đã đăng nhập: CHỈ xem được các đơn hàng của chính tài khoản mình
    $recentOrdersStmt = $pdo->prepare("SELECT order_number, recipient_name, total_amount, order_status, created_at FROM orders WHERE user_id = ? OR (recipient_phone = ? AND recipient_phone != '') ORDER BY created_at DESC LIMIT 8");
    $recentOrdersStmt->execute([$user['id'], $user['phone'] ?? '']);
    $recentOrders = $recentOrdersStmt->fetchAll(PDO::FETCH_ASSOC);
}

$code = trim($_GET['code'] ?? '');
if (empty($code) && !empty($recentOrders)) {
    $code = $recentOrders[0]['order_number'];
} elseif (empty($code)) {
    $code = 'LUM-20261019-001';
}

$order = null;
$orderItems = [];
$history = [];

if (!empty($code)) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, $code]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($order) {
        $iStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $iStmt->execute([$order['id']]);
        $orderItems = $iStmt->fetchAll(PDO::FETCH_ASSOC);

        $hStmt = $pdo->prepare("SELECT osh.*, u.full_name as user_name, u.role as user_role FROM order_status_history osh LEFT JOIN users u ON osh.changed_by_user_id = u.id WHERE osh.order_id = ? ORDER BY osh.created_at DESC");
        $hStmt->execute([$order['id']]);
        $history = $hStmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// 5 Chronological Stages
$stages = [
    [
        'key' => 'PENDING',
        'icon' => '📋',
        'title' => 'Đã Tiếp Nhận',
        'desc' => 'Hệ thống đã nhận yêu cầu và xác nhận đơn hoa tươi',
        'timeHint' => 'Bước khởi tạo'
    ],
    [
        'key' => 'PREPARING',
        'icon' => '🌸',
        'title' => 'Nghệ Nhân Cắm Hoa',
        'desc' => 'Florist tuyển chọn hoa tươi phòng lạnh & tạo hình tác phẩm',
        'timeHint' => 'Ước tính: 45 - 60 phút'
    ],
    [
        'key' => 'INSPECTION',
        'icon' => '🎀',
        'title' => 'Kiểm Định & Thắt Nơ',
        'desc' => 'Kiểm duyệt độ xòe cánh hoa, thắt nơ lụa & lồng thiệp thư pháp',
        'timeHint' => 'Ước tính: 15 phút'
    ],
    [
        'key' => 'DELIVERING',
        'icon' => '🚚',
        'title' => 'Đang Vận Chuyển',
        'desc' => 'Shipper chuyên biệt bảo quản lạnh đang mang đến địa chỉ',
        'timeHint' => 'Giao hỏa tốc đúng hẹn'
    ],
    [
        'key' => 'DELIVERED',
        'icon' => '💐',
        'title' => 'Đã Trao Tận Tay',
        'desc' => 'Tác phẩm hoa đã trao tận tay người nhận với nụ cười trọn vẹn',
        'timeHint' => 'Hoàn tất xuất sắc'
    ],
];

function getStageIndex(string $status): int {
    $s = strtoupper(trim($status));
    $map = [
        'PENDING' => 0,
        'CONFIRMED' => 0,
        'PAID' => 0,
        'PREPARING' => 1,
        'CRAFTING' => 1,
        'INSPECTION' => 2,
        'PACKING' => 2,
        'DELIVERING' => 3,
        'SHIPPING' => 3,
        'DELIVERED' => 4,
        'COMPLETED' => 4
    ];
    return $map[$s] ?? 0;
}

function getStatusBadgeInfo(string $status): array {
    $s = strtoupper(trim($status));
    return match($s) {
        'PENDING', 'CONFIRMED' => ['bg' => '#FEF3C7', 'color' => '#92400E', 'label' => 'Đã Tiếp Nhận', 'step' => 1],
        'PREPARING', 'CRAFTING' => ['bg' => '#DBEAFE', 'color' => '#1E40AF', 'label' => 'Đang Cắm Hoa', 'step' => 2],
        'INSPECTION', 'PACKING' => ['bg' => '#F3E8FF', 'color' => '#6B21A8', 'label' => 'Kiểm Định & Thắt Nơ', 'step' => 3],
        'DELIVERING', 'SHIPPING' => ['bg' => '#FFEDD5', 'color' => '#C2410C', 'label' => 'Đang Vận Chuyển', 'step' => 4],
        'DELIVERED', 'COMPLETED' => ['bg' => '#DCFCE7', 'color' => '#166534', 'label' => 'Đã Trao Tận Tay', 'step' => 5],
        default => ['bg' => '#F3F4F6', 'color' => '#374151', 'label' => $status, 'step' => 1],
    };
}

$currentStageIndex = $order ? getStageIndex($order['order_status']) : 0;
$badgeInfo = $order ? getStatusBadgeInfo($order['order_status']) : ['bg' => '#F3F4F6', 'color' => '#374151', 'label' => '', 'step' => 1];

require_once __DIR__ . '/includes/header.php';
?>

<style>
/* CSS Animations for Work Progress Effect */
@keyframes pulse-ring {
    0% {
        box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.7), 0 0 0 0 rgba(27, 67, 50, 0.5);
    }
    70% {
        box-shadow: 0 0 0 16px rgba(212, 175, 55, 0), 0 0 0 26px rgba(27, 67, 50, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(212, 175, 55, 0), 0 0 0 0 rgba(27, 67, 50, 0);
    }
}

@keyframes live-dot-blink {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.35; transform: scale(0.85); }
}

@keyframes shimmer-line {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

.timeline-progress-track {
    position: absolute;
    top: 36px;
    left: 10%;
    right: 10%;
    height: 8px;
    background: #E8E2D6;
    border-radius: 999px;
    z-index: 1;
    overflow: hidden;
}

.timeline-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #1B4332 0%, #10B981 45%, #D4AF37 100%);
    background-size: 200% 100%;
    border-radius: 999px;
    transition: width 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
    box-shadow: 0 0 14px rgba(16, 185, 129, 0.6);
    animation: shimmer-line 3s infinite linear;
}

.step-card {
    text-align: center;
    position: relative;
    z-index: 2;
    padding: 12px 6px;
    transition: all 0.3s ease;
}

.step-circle {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    margin: 0 auto 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    font-weight: 700;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
}

.step-circle.is-passed {
    background: #1B4332;
    color: #FAF7F2;
    border: 3px solid #D4AF37;
    box-shadow: 0 4px 14px rgba(27, 67, 50, 0.25);
}

.step-circle.is-current {
    background: linear-gradient(135deg, #D4AF37 0%, #F5DE91 50%, #C5A059 100%);
    color: #122118;
    border: 4px solid #1B4332;
    transform: scale(1.18);
    animation: pulse-ring 2s infinite ease-out;
}

.step-circle.is-upcoming {
    background: #FFFFFF;
    color: #9CA3AF;
    border: 2px dashed #D1D5DB;
}

.step-badge-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    margin-top: 6px;
    letter-spacing: 0.02em;
}

.step-badge-pill.passed {
    background: #DCFCE7;
    color: #166534;
}

.step-badge-pill.active {
    background: #FEF3C7;
    color: #92400E;
    box-shadow: 0 0 8px rgba(212, 175, 55, 0.4);
}

.step-badge-pill.upcoming {
    background: #F3F4F6;
    color: #9CA3AF;
}

.order-history-badge {
    position: relative;
    padding-left: 28px;
}
.order-history-badge::before {
    content: '';
    position: absolute;
    left: 8px;
    top: 6px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--color-emerald);
}
.order-history-badge::after {
    content: '';
    position: absolute;
    left: 12px;
    top: 20px;
    bottom: -16px;
    width: 2px;
    background: var(--color-border);
}
.order-history-item:last-child .order-history-badge::after {
    display: none;
}
</style>

<div class="container" style="padding: 40px 24px 100px;">
    <!-- Page Header & Search Bar -->
    <div style="text-align: center; max-width: 720px; margin: 0 auto 36px;">
        <span class="section-tag">Haute Couture Live Progress</span>
        <h1 style="font-size: 2.3rem; font-family: var(--font-heading); margin-bottom: 10px;">Theo Dõi Tiến Độ Cắm Hoa Thời Gian Thực</h1>
        <p style="color: var(--color-text-muted); font-size: 0.92rem; margin-bottom: 22px;">
            Hệ thống kết nối trực tiếp với phòng lạnh Florist Studio của nghệ nhân. Mọi thao tác cắt tỉa, thắt nơ và bàn giao đều được đồng bộ tức thì.
        </p>

        <!-- Search Form -->
        <form method="GET" action="<?= url('order-tracking.php') ?>" style="display: flex; gap: 10px; justify-content: center; max-width: 500px; margin: 0 auto 20px;">
            <input type="text" name="code" value="<?= e($code) ?>" placeholder="Nhập mã đơn (ví dụ: LUM-20261019-001)..."
                   style="flex-grow: 1; padding: 12px 20px; border-radius: var(--radius-full); border: 1.5px solid var(--color-border); font-size: 0.92rem; outline: none; background: #fff; box-shadow: var(--shadow-sm);">
            <button type="submit" class="btn btn-emerald btn-sm" style="border-radius: var(--radius-full); padding: 0 24px;">Tra Cứu</button>
        </form>

        <!-- Quick Switcher Bar for Recent Orders -->
        <?php if (!empty($recentOrders)): ?>
        <div style="display: flex; align-items: center; justify-content: center; gap: 8px; flex-wrap: wrap; font-size: 0.8rem; color: var(--color-text-muted);">
            <span><?= $isAdmin ? 'Đơn hàng gần đây (Admin):' : 'Đơn hoa của bạn:' ?></span>
            <?php foreach ($recentOrders as $ro): 
                $isActiveOrder = ($ro['order_number'] === $code);
            ?>
            <a href="<?= url('order-tracking.php?code=' . urlencode($ro['order_number'])) ?>" 
               style="padding: 4px 12px; border-radius: var(--radius-full); border: 1px solid <?= $isActiveOrder ? 'var(--color-emerald)' : 'var(--color-border)' ?>;
                      background: <?= $isActiveOrder ? 'var(--color-emerald)' : '#FFFFFF' ?>;
                      color: <?= $isActiveOrder ? '#FAF7F2' : 'var(--color-text)' ?>;
                      font-weight: <?= $isActiveOrder ? '700' : '500' ?>;">
                <?= e($ro['order_number']) ?> (<?= e($ro['order_status']) ?>)
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($isAdmin): ?>
        <div style="margin-top: 14px;">
            <a href="<?= url('admin.php') ?>" class="btn btn-gold btn-sm" style="font-size: 0.78rem; padding: 6px 16px;">
                👑 Mở Bảng Quản Trị Florist Studio Để Đổi Trạng Thái
            </a>
        </div>
        <?php endif; ?>
    </div>

    <?php if (!$order): ?>
    <!-- 404 NOT FOUND -->
    <div style="text-align: center; padding: 70px 20px; background: #fff; border-radius: var(--radius-md); border: 1px solid var(--color-border); max-width: 600px; margin: 0 auto; box-shadow: var(--shadow-md);">
        <div style="font-size: 3.5rem; margin-bottom: 14px;">🔍</div>
        <h3 style="font-size: 1.4rem; margin-bottom: 8px; font-family: var(--font-heading);">Không tìm thấy đơn hàng: <?= e($code) ?></h3>
        <p style="color: var(--color-text-muted); margin-bottom: 24px; font-size: 0.9rem;">
            Vui lòng kiểm tra lại mã số đơn hoa hoặc chọn đơn mẫu bên dưới để xem tiến trình.
        </p>
        <a href="<?= url('order-tracking.php?code=LUM-20261019-001') ?>" class="btn btn-gold btn-sm">Xem Đơn Mẫu LUM-20261019-001</a>
    </div>

    <?php else: ?>

    <!-- MAIN ORDER TRACKING CONTAINER -->
    <div style="background: #FFFFFF; border-radius: var(--radius-lg); border: 1px solid var(--color-border); padding: 36px 40px; box-shadow: var(--shadow-md); margin-bottom: 40px;">
        
        <!-- Header: Code, Delivery Time & Live Sync Pill -->
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; border-bottom: 1px solid var(--color-border); padding-bottom: 24px; margin-bottom: 36px;">
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                    <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.12em; color: var(--color-gold-dark); font-weight: 700;">BLOOMY HAUTE COUTURE</span>
                    <span style="font-size: 0.75rem; background: var(--color-bg-alt); padding: 2px 8px; border-radius: 4px; color: var(--color-text-muted);">
                        Đặt lúc: <?= date('H:i - d/m/Y', strtotime($order['created_at'])) ?>
                    </span>
                </div>
                <h2 style="font-family: var(--font-serif-brand); font-size: 2rem; color: var(--color-dark); letter-spacing: 0.02em;">
                    <?= e($order['order_number']) ?>
                </h2>
                <div style="font-size: 0.88rem; color: var(--color-text-muted); margin-top: 4px;">
                    Khung giờ nhận: <b style="color: var(--color-emerald);"><?= e($order['delivery_time_slot']) ?></b> • Ngày: <b><?= date('d/m/Y', strtotime($order['delivery_date'])) ?></b>
                </div>
            </div>

            <div style="text-align: right;">
                <div id="live-status-pill" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 24px; border-radius: var(--radius-full); font-weight: 700; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.05em; background: <?= $badgeInfo['bg'] ?>; color: <?= $badgeInfo['color'] ?>; box-shadow: var(--shadow-sm); transition: all 0.3s ease;">
                    <span style="width: 10px; height: 10px; border-radius: 50%; background: <?= $badgeInfo['color'] ?>; display: inline-block; animation: live-dot-blink 1.5s infinite ease-in-out;"></span>
                    <span id="live-status-text"><?= e($order['order_status']) ?> (<?= e($badgeInfo['label']) ?>)</span>
                </div>
                <div style="font-size: 0.76rem; color: #16A34A; margin-top: 8px; display: flex; align-items: center; justify-content: flex-end; gap: 6px;">
                    <span style="width: 7px; height: 7px; border-radius: 50%; background: #16A34A; display: inline-block; animation: live-dot-blink 1.2s infinite ease-in-out;"></span>
                    <span>Đang tự động đồng bộ Live với Florist Studio</span>
                </div>
            </div>
        </div>

        <!-- 5-STAGE WORK PROGRESS STEPPER -->
        <div style="margin-bottom: 50px; position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <div style="font-size: 0.82rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-text-muted);">
                    Quy Trình Sáng Tạo & Bàn Giao Tác Phẩm
                </div>
                <div id="stage-counter-text" style="font-size: 0.85rem; font-weight: 600; color: var(--color-gold-dark);">
                    Giai đoạn <?= ($currentStageIndex + 1) ?>/5: <?= e($stages[$currentStageIndex]['title']) ?>
                </div>
            </div>

            <!-- Stepper Container -->
            <div style="position: relative; padding: 10px 0;">
                <!-- Background connecting track -->
                <div class="timeline-progress-track">
                    <div id="stepper-fill-bar" class="timeline-progress-fill" style="width: <?= min(100, $currentStageIndex * 25) ?>%;"></div>
                </div>

                <!-- 5 Steps Nodes -->
                <div style="display: grid; grid-template-columns: repeat(5, 1fr); position: relative; z-index: 2;">
                    <?php foreach ($stages as $idx => $stg): 
                        $isPassed = $idx < $currentStageIndex;
                        $isCurrent = $idx === $currentStageIndex;
                        $circleClass = $isCurrent ? 'is-current' : ($isPassed ? 'is-passed' : 'is-upcoming');
                        $badgeClass = $isCurrent ? 'active' : ($isPassed ? 'passed' : 'upcoming');
                        $badgeText = $isCurrent ? '● Đang thực hiện' : ($isPassed ? '✓ Đã xong' : 'Chờ xử lý');
                    ?>
                    <div class="step-card" id="step-col-<?= $idx ?>">
                        <div class="step-circle <?= $circleClass ?>" id="step-circle-<?= $idx ?>" title="<?= e($stg['title']) ?>">
                            <?php if ($isPassed): ?>
                                <span>✓</span>
                            <?php elseif ($isCurrent): ?>
                                <span><?= $stg['icon'] ?></span>
                            <?php else: ?>
                                <span style="font-size: 1rem;"><?= ($idx + 1) ?></span>
                            <?php endif; ?>
                        </div>

                        <div id="step-title-<?= $idx ?>" style="font-weight: 700; font-size: 0.92rem; margin-bottom: 4px; color: <?= ($isPassed || $isCurrent) ? 'var(--color-dark)' : 'var(--color-text-muted)' ?>;">
                            <?= e($stg['title']) ?>
                        </div>

                        <div style="font-size: 0.74rem; color: var(--color-text-muted); line-height: 1.4; max-width: 170px; margin: 0 auto 6px;">
                            <?= e($stg['desc']) ?>
                        </div>

                        <div class="step-badge-pill <?= $badgeClass ?>" id="step-badge-<?= $idx ?>">
                            <?= $badgeText ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- 2-COLUMN ORDER DETAILS -->
        <div style="display: grid; grid-template-columns: 1.05fr 1fr; gap: 40px; border-top: 1px solid var(--color-border); padding-top: 36px;">
            <!-- Left: Recipient Info & Luxury Calligraphy Card Preview -->
            <div>
                <h4 style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-emerald); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                    📍 Thông Tin Giao Nhận Tác Phẩm
                </h4>
                <div style="background: var(--color-bg); padding: 22px; border-radius: var(--radius-sm); font-size: 0.9rem; line-height: 1.8; margin-bottom: 26px; border: 1px solid var(--color-border);">
                    <div>👤 <b>Người nhận:</b> <span style="font-weight: 600;"><?= e($order['recipient_name']) ?></span> (<?= e($order['recipient_phone']) ?>)</div>
                    <div>📍 <b>Địa chỉ:</b> <?= e($order['shipping_address']) ?></div>
                    <div>📅 <b>Ngày giao:</b> <?= date('d/m/Y', strtotime($order['delivery_date'])) ?> (<?= e($order['delivery_time_slot']) ?>)</div>
                    <div>🎁 <b>Người gửi:</b> <?= $order['is_anonymous'] ? '<span style="color: var(--color-gold-dark); font-weight: 600;">Ẩn danh theo yêu cầu khách quý</span>' : e($order['sender_name'] ?? 'Khách quý') ?></div>
                    <?php if (!empty($order['special_notes'])): ?>
                    <div style="margin-top: 6px; padding-top: 6px; border-top: 1px dashed var(--color-border); color: #B45309;">
                        📝 <b>Lưu ý giao hàng:</b> <?= e($order['special_notes']) ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Handwritten Calligraphy Card -->
                <?php if (!empty($order['card_message'])): ?>
                <h4 style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-gold-dark); margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                    ✒️ Thiệp Thư Pháp Đi Kèm
                </h4>
                <div class="luxury-card-preview" style="padding: 24px; min-height: 140px; background: #FCF9F2; border-radius: var(--radius-sm); border: 1px solid rgba(212,175,55,0.3); margin-bottom: 26px;">
                    <div class="card-gold-border"></div>
                    <div class="card-message-content" style="font-family: 'Great Vibes', cursive; font-size: 1.55rem; min-height: 60px; color: #2C2621; line-height: 1.5;">
                        <?= nl2br(e($order['card_message'])) ?>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 14px; border-top: 1px dashed rgba(212,175,55,0.25); padding-top: 10px;">
                        <span style="font-size: 0.75rem; color: var(--color-text-muted);">Mẫu thiệp: <?= e($order['card_theme'] ?? 'Pearl White & Gold') ?></span>
                        <span class="card-wax-seal" style="width: 32px; height: 32px; font-size: 0.75rem; display: inline-flex;">L</span>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Real-Time Florist Activity Log -->
                <h4 style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-emerald); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                    ⏱️ Nhật Ký Cập Nhật Studio (Live Timeline)
                </h4>
                <div id="timeline-history-container" style="display: flex; flex-direction: column; gap: 14px;">
                    <?php if (empty($history)): ?>
                    <div style="font-size: 0.85rem; color: var(--color-text-muted); font-style: italic;">
                        Đơn hàng đang chờ nghệ nhân tiếp nhận và ghi nhận bước thực hiện đầu tiên.
                    </div>
                    <?php else: ?>
                    <?php foreach ($history as $h): ?>
                    <div class="order-history-item" style="display: flex; gap: 14px; font-size: 0.88rem;">
                        <div class="order-history-badge"></div>
                        <div style="flex-grow: 1; background: var(--color-bg); padding: 12px 16px; border-radius: var(--radius-sm); border: 1px solid var(--color-border);">
                            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
                                <b style="color: var(--color-dark);"><?= e($h['title']) ?></b>
                                <span style="font-size: 0.75rem; color: var(--color-text-muted);"><?= date('H:i - d/m/Y', strtotime($h['created_at'])) ?></span>
                            </div>
                            <?php if (!empty($h['note'])): ?>
                            <div style="font-size: 0.82rem; color: var(--color-text-muted); line-height: 1.5;"><?= e($h['note']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($h['user_name'])): ?>
                            <div style="font-size: 0.75rem; color: var(--color-gold-dark); margin-top: 4px; font-weight: 600;">
                                ✍️ Thực hiện: <?= e($h['user_name']) ?> (<?= e($h['user_role'] ?? 'Florist') ?>)
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right: Order Items, Summary & Admin Link -->
            <div>
                <h4 style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-emerald); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                    🌸 Tác Phẩm Hoa Tuyển Chọn (<?= count($orderItems) ?>)
                </h4>

                <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 24px; max-height: 380px; overflow-y: auto;">
                    <?php foreach ($orderItems as $item): 
                        $imgSrc = getImgUrl($item['product_image'] ?? null);
                    ?>
                    <div style="display: flex; gap: 16px; align-items: center; background: #FAF7F2; padding: 14px 18px; border-radius: var(--radius-sm); border: 1px solid var(--color-border);">
                        <img src="<?= e($imgSrc) ?>" alt="<?= e($item['product_name']) ?>" style="width: 65px; height: 65px; border-radius: 8px; object-fit: cover; border: 1px solid var(--color-border);">
                        <div style="flex-grow: 1;">
                            <div style="font-weight: 700; font-size: 0.95rem; color: var(--color-dark);"><?= e($item['product_name']) ?></div>
                            <div style="font-size: 0.8rem; color: var(--color-text-muted); margin-top: 2px;">
                                <?= e($item['variant_name'] ?? 'Tiêu Chuẩn') ?> • SL: <b><?= (int)$item['quantity'] ?></b>
                            </div>
                        </div>
                        <div style="font-weight: 700; color: var(--color-emerald); font-size: 1.05rem; font-family: var(--font-heading);">
                            <?= formatVND((float)$item['total_price']) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Financial Summary Box -->
                <div style="background: var(--color-bg); padding: 20px; border-radius: var(--radius-sm); font-size: 0.92rem; line-height: 1.9; border: 1px solid var(--color-border);">
                    <div style="display: flex; justify-content: space-between; color: var(--color-text-muted);">
                        <span>Tạm tính tác phẩm:</span>
                        <span style="font-weight: 600; color: var(--color-text);"><?= formatVND((float)$order['subtotal']) ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: var(--color-text-muted);">
                        <span>Phí vận chuyển chuyên biệt:</span>
                        <span style="color: #16A34A; font-weight: 600;">
                            <?= (float)$order['shipping_fee'] > 0 ? formatVND((float)$order['shipping_fee']) : 'Miễn phí' ?>
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: var(--color-text-muted);">
                        <span>Hình thức thanh toán:</span>
                        <span style="font-weight: 600; color: var(--color-text);"><?= e($order['payment_method']) ?> (<?= e($order['payment_status']) ?>)</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 1.35rem; font-weight: 700; color: var(--color-emerald); border-top: 1px dashed var(--color-border); padding-top: 12px; margin-top: 12px; font-family: var(--font-heading);">
                        <span>Tổng cộng:</span>
                        <span><?= formatVND((float)$order['total_amount']) ?></span>
                    </div>
                </div>

                <!-- Two-Screen Sync Simulator Banner -->
                <div style="margin-top: 26px; padding: 20px; border: 1.5px dashed var(--color-gold); border-radius: var(--radius-md); background: #FFFDF9; text-align: center;">
                    <div style="font-size: 0.9rem; font-weight: 700; color: var(--color-gold-dark); margin-bottom: 6px;">
                        ✦ Trải Nghiệm Đồng Bộ Hai Màn Hình Thời Gian Thực
                    </div>
                    <p style="font-size: 0.82rem; color: var(--color-text-muted); margin-bottom: 14px; line-height: 1.6;">
                        Mở song song tab <a href="<?= url('admin.php') ?>" target="_blank" style="color: var(--color-emerald); font-weight: 700; text-decoration: underline;">Florist Studio Quản Trị</a>. Khi bấm chuyển bước ở trang Admin, tiến độ ở màn hình này sẽ tự động chạy mượt mà ngay lập tức!
                    </p>
                    <a href="<?= url('admin.php') ?>" target="_blank" class="btn btn-outline-gold btn-sm" style="font-size: 0.82rem;">
                        Mở Florist Studio Quản Trị (Tab Mới) ↗
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Confetti JS Library -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<script>
// Stages Definition for Client Sync
const STAGES = [
    { key: 'PENDING', icon: '📋', title: 'Đã Tiếp Nhận' },
    { key: 'PREPARING', icon: '🌸', title: 'Nghệ Nhân Cắm Hoa' },
    { key: 'INSPECTION', icon: '🎀', title: 'Kiểm Định & Thắt Nơ' },
    { key: 'DELIVERING', icon: '🚚', title: 'Đang Vận Chuyển' },
    { key: 'DELIVERED', icon: '💐', title: 'Đã Trao Tận Tay' }
];

function getClientStageIndex(status) {
    if (!status) return 0;
    const s = status.toUpperCase().trim();
    const map = {
        'PENDING': 0, 'CONFIRMED': 0, 'PAID': 0,
        'PREPARING': 1, 'CRAFTING': 1,
        'INSPECTION': 2, 'PACKING': 2,
        'DELIVERING': 3, 'SHIPPING': 3,
        'DELIVERED': 4, 'COMPLETED': 4
    };
    return (map[s] !== undefined) ? map[s] : 0;
}

function getBadgeDetails(status) {
    const s = (status || '').toUpperCase().trim();
    switch (s) {
        case 'PENDING':
        case 'CONFIRMED':
            return { bg: '#FEF3C7', color: '#92400E', label: 'Đã Tiếp Nhận' };
        case 'PREPARING':
        case 'CRAFTING':
            return { bg: '#DBEAFE', color: '#1E40AF', label: 'Đang Cắm Hoa' };
        case 'INSPECTION':
        case 'PACKING':
            return { bg: '#F3E8FF', color: '#6B21A8', label: 'Kiểm Định & Thắt Nơ' };
        case 'DELIVERING':
        case 'SHIPPING':
            return { bg: '#FFEDD5', color: '#C2410C', label: 'Đang Vận Chuyển' };
        case 'DELIVERED':
        case 'COMPLETED':
            return { bg: '#DCFCE7', color: '#166534', label: 'Đã Trao Tận Tay' };
        default:
            return { bg: '#F3F4F6', color: '#374151', label: status };
    }
}

let currentStatus = <?= json_encode($order['order_status'] ?? '') ?>;
const orderCode = <?= json_encode($code) ?>;

function celebrateDelivery() {
    if (typeof confetti === 'function') {
        confetti({
            particleCount: 120,
            spread: 80,
            origin: { y: 0.6 }
        });
        setTimeout(() => {
            confetti({
                particleCount: 80,
                angle: 60,
                spread: 55,
                origin: { x: 0 }
            });
            confetti({
                particleCount: 80,
                angle: 120,
                spread: 55,
                origin: { x: 1 }
            });
        }, 300);
    }
}

// Dynamic Stepper DOM Update without reload
function updateStepperDOM(newStatus) {
    const newIdx = getClientStageIndex(newStatus);
    const badge = getBadgeDetails(newStatus);

    // 1. Update Fill Bar
    const fillBar = document.getElementById('stepper-fill-bar');
    if (fillBar) {
        fillBar.style.width = Math.min(100, newIdx * 25) + '%';
    }

    // 2. Update Header Status Pill
    const pill = document.getElementById('live-status-pill');
    const pillText = document.getElementById('live-status-text');
    if (pill && pillText) {
        pill.style.background = badge.bg;
        pill.style.color = badge.color;
        pillText.textContent = `${newStatus} (${badge.label})`;
    }

    // 3. Update Stage Counter text
    const counterText = document.getElementById('stage-counter-text');
    if (counterText && STAGES[newIdx]) {
        counterText.textContent = `Giai đoạn ${newIdx + 1}/5: ${STAGES[newIdx].title}`;
    }

    // 4. Update Each Step Node
    STAGES.forEach((stg, i) => {
        const circle = document.getElementById(`step-circle-${i}`);
        const badgeEl = document.getElementById(`step-badge-${i}`);
        const titleEl = document.getElementById(`step-title-${i}`);

        if (circle) {
            circle.className = 'step-circle';
            if (i < newIdx) {
                circle.classList.add('is-passed');
                circle.innerHTML = '<span>✓</span>';
            } else if (i === newIdx) {
                circle.classList.add('is-current');
                circle.innerHTML = `<span>${stg.icon}</span>`;
            } else {
                circle.classList.add('is-upcoming');
                circle.innerHTML = `<span style="font-size: 1rem;">${i + 1}</span>`;
            }
        }

        if (badgeEl) {
            badgeEl.className = 'step-badge-pill';
            if (i < newIdx) {
                badgeEl.classList.add('passed');
                badgeEl.textContent = '✓ Đã xong';
            } else if (i === newIdx) {
                badgeEl.classList.add('active');
                badgeEl.textContent = '● Đang thực hiện';
            } else {
                badgeEl.classList.add('upcoming');
                badgeEl.textContent = 'Chờ xử lý';
            }
        }

        if (titleEl) {
            titleEl.style.color = (i <= newIdx) ? 'var(--color-dark)' : 'var(--color-text-muted)';
        }
    });

    if (newIdx === 4) {
        celebrateDelivery();
    }
}

// Live Polling every 2.5s
async function pollOrderStatus() {
    if (!orderCode) return;
    try {
        const res = await fetch('<?= url('ajax.php?action=get_order&code=') ?>' + encodeURIComponent(orderCode));
        const json = await res.json();
        if (json.success && json.data) {
            const latestStatus = json.data.orderStatus;
            if (latestStatus && latestStatus !== currentStatus) {
                const oldStatus = currentStatus;
                currentStatus = latestStatus;
                updateStepperDOM(latestStatus);
                showToast(`✨ Tiến độ vừa được nghệ nhân cập nhật: <b>${latestStatus}</b>!`, 'success');

                // Reload timeline history smoothly after 800ms to fetch latest notes
                setTimeout(() => {
                    fetch(window.location.href)
                        .then(r => r.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            const newHistory = doc.getElementById('timeline-history-container');
                            const oldHistory = document.getElementById('timeline-history-container');
                            if (newHistory && oldHistory) {
                                oldHistory.innerHTML = newHistory.innerHTML;
                            }
                        });
                }, 800);
            }
        }
    } catch (e) {
        // Silent fail on polling
    }
}

setInterval(pollOrderStatus, 2500);

// Celebrate if already DELIVERED
document.addEventListener('DOMContentLoaded', () => {
    if (getClientStageIndex(currentStatus) === 4) {
        setTimeout(celebrateDelivery, 600);
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
