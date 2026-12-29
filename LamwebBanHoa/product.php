<?php
// Lumina Luxury Floral Boutique - Chi Tiết Hoa & Tùy Biến Thiệp Viết Tay (100% PHP Thuần)
require_once __DIR__ . '/config/bootstrap.php';

$pdo = Database::getConnection();
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header('Location: ' . url('products.php'));
    exit;
}

// Lấy thông tin sản phẩm
$pStmt = $pdo->prepare("SELECT * FROM products WHERE slug = ? AND is_active = 1 LIMIT 1");
$pStmt->execute([$slug]);
$product = $pStmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: ' . url('products.php'));
    exit;
}

$pageTitle = $product['name'] . ' - Lumina Luxury Floral';

// Lấy variants
$vStmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ? ORDER BY price_modifier ASC");
$vStmt->execute([$product['id']]);
$variants = $vStmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy đánh giá
$rStmt = $pdo->prepare("SELECT r.*, u.full_name, u.avatar_url FROM reviews r LEFT JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC");
$rStmt->execute([$product['id']]);
$reviews = $rStmt->fetchAll(PDO::FETCH_ASSOC);

$images = json_decode($product['images'] ?? '[]', true);
if (empty($images)) {
    $images = ['assets/images/ai_bouquets/rose_moncheri.jpg'];
}
$images = array_map('getImgUrl', $images);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 50px 24px 100px;">
    <!-- Breadcrumb -->
    <div style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 30px;">
        <a href="<?= url('index.php') ?>">Trang Chủ</a> / 
        <a href="<?= url('products.php') ?>">Bộ Sưu Tập</a> / 
        <span style="color: var(--color-text); font-weight: 500;"><?= e($product['name']) ?></span>
    </div>

    <div style="display: grid; grid-template-columns: 1.1fr 1fr; gap: 60px; align-items: start;">
        <!-- Left: Image Gallery -->
        <div>
            <div style="border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--color-border); box-shadow: var(--shadow-md); height: 540px; background: #FAF7F2; margin-bottom: 20px;">
                <img id="main-product-img" src="<?= e($images[0]) ?>" alt="<?= e($product['name']) ?>" style="width: 100%; height: 100%; object-fit: cover; transition: all 0.3s ease;">
            </div>

            <?php if (count($images) > 1): ?>
            <div style="display: flex; gap: 16px;">
                <?php foreach ($images as $idx => $imgUrl): ?>
                <div onclick="document.getElementById('main-product-img').src = '<?= e($imgUrl) ?>'" 
                     style="width: 80px; height: 80px; border-radius: var(--radius-sm); overflow: hidden; border: 2px solid <?= $idx === 0 ? 'var(--color-gold)' : 'var(--color-border)' ?>; cursor: pointer;">
                    <img src="<?= e($imgUrl) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Care instructions box -->
            <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 24px; margin-top: 32px;">
                <h4 style="font-family: var(--font-heading); font-size: 1.1rem; color: var(--color-emerald); margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                    🌿 Hướng Dẫn Dưỡng Hoa Tươi Lâu (Lumina Care)
                </h4>
                <div style="font-size: 0.88rem; line-height: 1.7; color: var(--color-text-muted); white-space: pre-line;">
                    <?= e($product['care_instructions'] ?? "1. Cắt chéo gốc 45 độ bằng dao sắc trước khi cắm.\n2. Đặt bình hoa nơi thoáng mát (18 - 22°C), tránh gió máy lạnh trực tiếp.\n3. Thay nước sạch mỗi ngày một lần và nhỏ gói dưỡng hoa Lumina kèm theo.") ?>
                </div>
            </div>
        </div>

        <!-- Right: Product Info & Calligraphy Card Builder -->
        <div>
            <span class="product-category" style="font-size: 0.82rem;">Haute Couture Floral Masterpiece</span>
            <h1 style="font-size: 2.4rem; font-family: var(--font-heading); margin: 8px 0 12px; line-height: 1.25;">
                <?= e($product['name']) ?>
            </h1>
            <p style="font-size: 1rem; color: var(--color-text-muted); line-height: 1.6; margin-bottom: 20px;">
                <?= e($product['subtitle']) ?>
            </p>

            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid var(--color-border);">
                <div id="display-price" style="font-family: var(--font-heading); font-size: 2rem; font-weight: 700; color: var(--color-emerald);">
                    <?= formatVND((float)$product['base_price']) ?>
                </div>
                <div style="background: var(--color-bg-alt); padding: 6px 14px; border-radius: var(--radius-full); font-size: 0.85rem; font-weight: 600; color: var(--color-gold-dark);">
                    ★ <?= number_format((float)$product['ratings_average'], 1) ?> (<?= (int)$product['ratings_count'] ?> đánh giá)
                </div>
                <div style="font-size: 0.82rem; color: #16A34A; font-weight: 600;">
                    ● Còn <?= (int)$product['stock'] ?> tác phẩm
                </div>
            </div>

            <!-- Size / Variant Selection -->
            <?php if (!empty($variants)): ?>
            <div style="margin-bottom: 28px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 12px;">
                    Chọn Kích Cỡ Bó Hoa:
                </label>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 12px;">
                    <?php foreach ($variants as $idx => $v): 
                        $totalVarPrice = (float)$product['base_price'] + (float)$v['price_modifier'];
                    ?>
                    <button type="button" 
                            class="variant-btn <?= $idx === 0 ? 'active' : '' ?>"
                            onclick="selectVariant(this, '<?= e($v['id']) ?>', '<?= e($v['name']) ?>', <?= $totalVarPrice ?>)"
                            style="padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid <?= $idx === 0 ? 'var(--color-gold)' : 'var(--color-border)' ?>; background: <?= $idx === 0 ? '#FAF7F2' : '#FFFFFF' ?>; cursor: pointer; text-align: left; transition: all 0.2s ease;">
                        <div style="font-weight: 600; font-size: 0.88rem;"><?= e($v['name']) ?></div>
                        <div style="font-size: 0.78rem; color: var(--color-text-muted); margin-top: 2px;"><?= e($v['dimension'] ?? '') ?></div>
                        <div style="font-size: 0.82rem; font-weight: 700; color: var(--color-emerald); margin-top: 4px;"><?= formatVND($totalVarPrice) ?></div>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Handwritten Calligraphy Card Creator Section -->
            <div style="background: #FFFFFF; border: 1px solid var(--color-gold); border-radius: var(--radius-md); padding: 24px; margin-bottom: 30px; box-shadow: var(--shadow-sm);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                    <span style="font-family: var(--font-serif-brand); font-size: 0.85rem; font-weight: 700; color: var(--color-gold-dark); text-transform: uppercase; letter-spacing: 0.1em;">
                        ✉️ Thiệp Chúc Mừng Viết Tay (Tặng Kèm)
                    </span>
                    <span style="font-size: 0.75rem; background: #DCFCE7; color: #166534; padding: 2px 8px; border-radius: 4px; font-weight: 600;">Miễn phí 100%</span>
                </div>

                <textarea id="card-message-input" rows="3" placeholder="Nhập lời chúc chân thành của bạn (Nghệ nhân sẽ viết tay bằng mực nhũ vàng lên thiệp mỹ thuật)..."
                          style="width: 100%; padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.9rem; font-family: var(--font-sans); outline: none; margin-bottom: 14px;"></textarea>

                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 16px;">
                    <span style="font-size: 0.8rem; color: var(--color-text-muted);">Font chữ thiệp:</span>
                    <button type="button" class="btn btn-outline btn-sm font-picker-btn active" onclick="changeCardFont('Great Vibes', this)">Thư Pháp</button>
                    <button type="button" class="btn btn-outline btn-sm font-picker-btn" onclick="changeCardFont('Dancing Script', this)">Viết Tay Tự Nhiên</button>
                    <button type="button" class="btn btn-outline btn-sm font-picker-btn" onclick="changeCardFont('Playfair Display', this)">Serif Cổ Điển</button>
                </div>

                <!-- Live Card Preview -->
                <div class="luxury-card-preview" style="padding: 24px; min-height: 180px; background: #FCF9F2;">
                    <div class="card-gold-border"></div>
                    <div class="card-header-logo" style="font-size: 0.68rem;">LUMINA FLORAL BOUTIQUE</div>
                    <div id="live-card-preview-text" class="card-message-content" style="font-family: 'Great Vibes', cursive; font-size: 1.5rem; min-height: 60px;">
                        Lời chúc của bạn sẽ hiện tại đây theo thời gian thực...
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #E8E2D6; padding-top: 10px;">
                        <span style="font-size: 0.7rem; color: #8C827A;">Royal Wax Sealed</span>
                        <div class="card-wax-seal" style="width: 32px; height: 32px; font-size: 0.75rem;">L</div>
                    </div>
                </div>
            </div>

            <!-- Add to Cart & Buy Now Buttons -->
            <div style="display: flex; gap: 16px;">
                <button type="button" class="btn btn-gold" onclick="addProductToCart(false)" style="flex: 1;">
                    Thêm Vào Giỏ Hoa
                </button>
                <button type="button" class="btn btn-emerald" onclick="addProductToCart(true)" style="flex: 1;">
                    Đặt Ngay Tác Phẩm Này
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentPrice = <?= (float)$product['base_price'] ?>;
let currentVariantId = '<?= $variants[0]['id'] ?? '' ?>';
let currentVariantName = '<?= $variants[0]['name'] ?? 'Tiêu Chuẩn' ?>';
let currentCardFont = 'Great Vibes';

function selectVariant(btn, id, name, price) {
    document.querySelectorAll('.variant-btn').forEach(b => {
        b.style.borderColor = 'var(--color-border)';
        b.style.backgroundColor = '#FFFFFF';
    });
    btn.style.borderColor = 'var(--color-gold)';
    btn.style.backgroundColor = '#FAF7F2';

    currentPrice = price;
    currentVariantId = id;
    currentVariantName = name;
    document.getElementById('display-price').textContent = new Intl.NumberFormat('vi-VN').format(price) + ' ₫';
}

const cardInput = document.getElementById('card-message-input');
const cardPreview = document.getElementById('live-card-preview-text');

if (cardInput && cardPreview) {
    cardInput.addEventListener('input', (e) => {
        cardPreview.textContent = e.target.value.trim() || 'Lời chúc của bạn sẽ hiện tại đây theo thời gian thực...';
    });
}

function changeCardFont(font, btn) {
    currentCardFont = font;
    document.querySelectorAll('.font-picker-btn').forEach(b => b.classList.remove('btn-gold'));
    btn.classList.add('btn-gold');
    if (cardPreview) {
        cardPreview.style.fontFamily = font;
        cardPreview.style.fontSize = font === 'Playfair Display' ? '1.15rem' : '1.5rem';
    }
}

function addProductToCart(isBuyNow = false) {
    const item = {
        id: <?= json_encode($product['id']) ?>,
        name: <?= json_encode($product['name']) ?>,
        price: currentPrice,
        image: <?= json_encode($images[0]) ?>,
        variantId: currentVariantId,
        variantName: currentVariantName,
        qty: 1,
        cardMessage: cardInput ? cardInput.value.trim() : '',
        cardFont: currentCardFont
    };

    LuminaCart.addItem(item);

    if (isBuyNow) {
        window.location.href = '<?= url('checkout.php') ?>';
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
