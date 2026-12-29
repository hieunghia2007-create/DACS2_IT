<?php
// Lumina Luxury Floral Boutique - Trang Chủ (100% PHP Thuần)
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'Lumina Luxury Floral Boutique - Tuyệt Tác Hoa Tươi Cho Những Khoảnh Khắc Bất Hủ';

$pdo = Database::getConnection();

// Lấy sản phẩm nổi bật
$pStmt = $pdo->query("SELECT * FROM products WHERE is_active = 1 ORDER BY is_featured DESC, ratings_average DESC LIMIT 6");
$featuredProducts = $pStmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh mục hoa
$cStmt = $pdo->query("SELECT * FROM categories ORDER BY display_order ASC");
$categories = $cStmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. HERO SECTION -->
<section class="hero-section">
    <div class="hero-glow"></div>
    <div class="container hero-content">
        <div>
            <div class="hero-badge">
                <span>✦</span> Thương Hiệu Hoa Tươi Haute Couture <span>✦</span>
            </div>
            <h1 class="hero-title">
                Tuyệt Tác Hoa Tươi Cho
                <span>Khoảnh Khắc Bất Hủ</span>
            </h1>
            <p class="hero-desc">
                Tuyển chọn những cành hoa nhập khẩu thượng hạng từ Pháp, Ecuador và Hà Lan. Mỗi tác phẩm được các nghệ nhân cắm hoa thiết kế thủ công tỉ mỉ, đi kèm thiệp chúc mừng viết tay phong cách hoàng gia.
            </p>
            <div class="hero-buttons">
                <a href="<?= url('products.php') ?>" class="btn btn-gold">
                    Khám Phá Bộ Sưu Tập
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
                <a href="#calligraphy-section" class="btn btn-outline" style="color: #FAF7F2; border-color: rgba(250,247,242,0.4);">
                    Trải Nghiệm Viết Thiệp
                </a>
            </div>
        </div>

        <div class="hero-card-showcase">
            <div class="hero-img-frame">
                <img src="<?= asset('images/ai_bouquets/rose_moncheri.jpg') ?>" alt="Mon Chéri Ecuador Rose">
            </div>
            <div class="hero-floating-badge">
                <div class="number">100%</div>
                <div class="text">
                    Hoa Nhập Khẩu<br>Tươi Mới Mỗi Ngày
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. FEATURES BAR -->
<section class="features-bar">
    <div class="container features-grid">
        <div class="feature-item">
            <div class="feature-icon">🌿</div>
            <div>
                <h4>Hoa Nhập Khẩu Độc Quyền</h4>
                <p>Nguồn gốc núi lửa Ecuador & Provence Pháp</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🎨</div>
            <div>
                <h4>Thiết Kế Độc Bản</h4>
                <p>Nghệ nhân Florist cắm thủ công từng cành</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">✉️</div>
            <div>
                <h4>Thiệp Viết Tay Thư Pháp</h4>
                <p>Mực nhũ vàng trên nền giấy mỹ thuật cao cấp</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">⚡</div>
            <div>
                <h4>Giao Hỏa Tốc Đúng Giờ</h4>
                <p>Chính xác theo khung giờ cam kết 2 tiếng</p>
            </div>
        </div>
    </div>
</section>

<!-- 3. CATEGORIES SPOTLIGHT -->
<section style="padding: 70px 0 40px;">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Thế Giới Hoa Lumina</span>
            <h2 class="section-title">Những Tuyệt Tác Hoa Kiêu Sa</h2>
            <p class="section-desc">Từ những bông mẫu đơn vương giả đến đóa hồng nhung Ecuador quý phái, hãy để sắc hoa thay bạn gửi gắm muôn lời yêu thương.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;" class="categories-grid-container">
            <?php foreach ($categories as $cat): 
                $catImg = getImgUrl($cat['image_url'] ?? null);
            ?>
            <a href="<?= url('products.php?category=' . e($cat['slug'])) ?>" 
               style="position: relative; height: 280px; border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--color-border); display: block; box-shadow: var(--shadow-sm); transition: transform 0.3s ease, box-shadow 0.3s ease;" 
               class="category-card"
               onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
                <img src="<?= e($catImg) ?>" alt="<?= e($cat['name']) ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;"
                     onmouseover="this.style.transform='scale(1.08)';"
                     onmouseout="this.style.transform='scale(1)';"
                     onerror="this.src='<?= asset('images/ai_bouquets/phalaenopsis_white.jpg') ?>';">
                <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(13,25,18,0.88) 0%, rgba(13,25,18,0.2) 60%, transparent 100%); display: flex; flex-direction: column; justify-content: flex-end; padding: 22px; color: #FAF7F2;">
                    <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 4px;"><?= e($cat['name']) ?></h3>
                    <span style="font-size: 0.78rem; color: var(--color-gold-light); text-transform: uppercase; letter-spacing: 0.08em; font-weight: 600;">Khám phá ngay →</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
@media (min-width: 1024px) {
    .categories-grid-container {
        grid-template-columns: repeat(5, 1fr) !important;
    }
}
</style>

<!-- 4. FEATURED PRODUCTS GRID -->
<section style="padding: 60px 0 90px;">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Bộ Sưu Tập Tuyển Chọn</span>
            <h2 class="section-title">Tác Phẩm Hoa Nổi Bật Nhất</h2>
            <p class="section-desc">Những bó hoa được đặt nhiều nhất trong tuần, trao gửi trong những dịp sinh nhật, cầu hôn và kỷ niệm trọng đại.</p>
        </div>

        <div class="products-grid">
            <?php foreach ($featuredProducts as $prod): 
                $images = json_decode($prod['images'] ?? '[]', true);
                $firstImage = getImgUrl($images[0] ?? null);
            ?>
            <div class="product-card">
                <div class="product-img-wrapper">
                    <a href="<?= url('product.php?slug=' . e($prod['slug'])) ?>">
                        <img src="<?= e($firstImage) ?>" alt="<?= e($prod['name']) ?>">
                    </a>
                    <?php if ($prod['is_featured']): ?>
                        <span class="product-badge">Haute Couture</span>
                    <?php endif; ?>
                    <button class="product-quick-add" onclick='LuminaCart.addItem({
                        id: <?= json_encode($prod['id']) ?>,
                        name: <?= json_encode($prod['name']) ?>,
                        price: <?= (float)$prod['base_price'] ?>,
                        image: <?= json_encode($firstImage) ?>
                    })' title="Thêm nhanh vào giỏ hoa">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </button>
                </div>

                <div class="product-info">
                    <span class="product-category">Lumina Exclusive</span>
                    <h3 class="product-name">
                        <a href="<?= url('product.php?slug=' . e($prod['slug'])) ?>">
                            <?= e($prod['name']) ?>
                        </a>
                    </h3>
                    <p class="product-subtitle"><?= e($prod['subtitle']) ?></p>

                    <div class="product-footer">
                        <div class="product-price">
                            <?= formatVND((float)$prod['base_price']) ?>
                        </div>
                        <div class="product-rating">
                            <span>★</span>
                            <span><?= number_format((float)$prod['ratings_average'], 1) ?></span>
                            <span style="color: var(--color-text-muted); font-size: 0.75rem;">(<?= (int)$prod['ratings_count'] ?>)</span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align: center; margin-top: 50px;">
            <a href="<?= url('products.php') ?>" class="btn btn-emerald">
                Xem Tất Cả <?= count($featuredProducts) ?>+ Tác Phẩm Hoa
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>
    </div>
</section>

<!-- 5. INTERACTIVE LIVE CALLIGRAPHY CARD SHOWCASE -->
<section class="calligraphy-showcase" id="calligraphy-section">
    <div class="container calligraphy-grid">
        <div>
            <span class="hero-badge" style="background: rgba(212,175,55,0.15); border-color: rgba(212,175,55,0.3); color: var(--color-gold-light);">
                Trải Nghiệm Độc Bản
            </span>
            <h2 style="font-size: 2.8rem; line-height: 1.2; margin-bottom: 20px;">
                Dịch Vụ Viết Thiệp<br>
                <span style="font-family: var(--font-cursive); font-size: 3.6rem; color: var(--color-gold-light);">Thư Pháp Mực Vàng</span>
            </h2>
            <p style="font-size: 0.98rem; color: rgba(250,247,242,0.8); line-height: 1.7; margin-bottom: 30px;">
                Mỗi đóa hoa trao đi chỉ thật sự trọn vẹn khi đi cùng những câu chữ chân thành. Hãy nhập thử lời chúc của bạn, hệ thống sẽ mô phỏng ngay tấm thiệp viết tay sang trọng kèm con dấu sáp niêm phong hoàng gia.
            </p>

            <div style="background: rgba(255,255,255,0.06); padding: 24px; border-radius: var(--radius-md); border: 1px solid rgba(255,255,255,0.12);">
                <label style="display: block; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-gold-light); margin-bottom: 8px;">
                    Nhập lời chúc thử nghiệm:
                </label>
                <input type="text" id="home-card-input" value="Chúc em một đời an yên, rực rỡ và ngọt ngào như những đóa hoa tươi." 
                       style="width: 100%; padding: 14px 16px; border-radius: var(--radius-sm); border: 1px solid rgba(212,175,55,0.4); background: rgba(0,0,0,0.3); color: #FAF7F2; font-size: 0.95rem; outline: none; margin-bottom: 16px;">

                <div style="display: flex; gap: 12px; align-items: center;">
                    <span style="font-size: 0.8rem; color: rgba(250,247,242,0.7);">Font chữ:</span>
                    <button class="btn btn-outline-gold btn-sm" onclick="setHomeCardFont('Great Vibes')">Thư Pháp Cổ Điển</button>
                    <button class="btn btn-outline-gold btn-sm" onclick="setHomeCardFont('Dancing Script')">Chữ Viết Tay Tự Nhiên</button>
                    <button class="btn btn-outline-gold btn-sm" onclick="setHomeCardFont('Playfair Display')">Serif Quý Tộc</button>
                </div>
            </div>
        </div>

        <!-- The Preview Card -->
        <div>
            <div class="luxury-card-preview" id="home-card-preview">
                <div class="card-gold-border"></div>
                
                <div class="card-header-logo">
                    ✦ LUMINA FLORAL BOUTIQUE ✦
                </div>

                <div class="card-message-content" id="home-card-text" style="font-family: 'Great Vibes', cursive;">
                    Chúc em một đời an yên, rực rỡ và ngọt ngào như những đóa hoa tươi.
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #E8E2D6; padding-top: 16px;">
                    <div style="font-size: 0.75rem; color: #8C827A; letter-spacing: 0.08em; text-transform: uppercase;">
                        Handwritten in Gold Ink
                    </div>
                    <div class="card-wax-seal">
                        L
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Home Card interactive script
const cardInput = document.getElementById('home-card-input');
const cardText = document.getElementById('home-card-text');

if (cardInput && cardText) {
    cardInput.addEventListener('input', (e) => {
        cardText.textContent = e.target.value.trim() || 'Lời chúc của bạn sẽ xuất hiện tại đây...';
    });
}

function setHomeCardFont(font) {
    if (cardText) {
        cardText.style.fontFamily = font;
        if (font === 'Playfair Display') {
            cardText.style.fontSize = '1.3rem';
            cardText.style.fontStyle = 'italic';
        } else {
            cardText.style.fontSize = '1.8rem';
            cardText.style.fontStyle = 'normal';
        }
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
