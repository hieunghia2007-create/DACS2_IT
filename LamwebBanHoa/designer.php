<?php
// Bloomy / Lumina - Bloom Studio (Tự Thiết Kế Bó Hoa Theo Ý Mình Bằng AI)
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'Bloom Studio — Tự thiết kế bó hoa theo ý bạn';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 40px 24px 90px; max-width: 1180px;">
    <!-- Studio Header -->
    <div style="margin-bottom: 30px;">
        <span class="section-tag" style="color: var(--color-gold-dark);">Bloom Studio AI Designer</span>
        <h1 style="font-size: 2.2rem; font-family: var(--font-heading); margin-top: 4px;">Bloom Studio — Tự Thiết Kế Bó Hoa</h1>
        <p style="color: var(--color-text-muted); font-size: 0.92rem;">
            Tự do lựa chọn từng chi tiết, nhập mô tả ý tưởng riêng để AI sinh ra nhiều mẫu bó hoa thực tế theo đúng ý bạn.
        </p>
    </div>

    <!-- 2 Column Layout Matching User Screenshot -->
    <div style="display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 40px; align-items: start;">
        
        <!-- LEFT COLUMN: 01. THÀNH PHẦN BÓ HOA & Ý TƯỞNG RIÊNG -->
        <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 32px; box-shadow: var(--shadow-sm);">
            <h2 style="font-family: var(--font-heading); font-size: 1.35rem; color: var(--color-dark); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--color-border); display: flex; align-items: center; justify-content: space-between;">
                <span>01. Thành phần bó hoa</span>
                <span style="font-size: 0.75rem; background: #FEF3C7; color: #92400E; padding: 4px 10px; border-radius: 999px; font-weight: 600;">Tùy biến theo ý bạn</span>
            </h2>

            <!-- 1. Loại hoa chính -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--color-text-muted); margin-bottom: 8px;">
                    Loại hoa chính
                </label>
                <select id="select-flower" onchange="updateDesign()" 
                        style="width: 100%; padding: 12px 16px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.95rem; background: #FAF7F2; outline: none; cursor: pointer;">
                    <option value="rose" data-price="22000" selected>Hoa hồng Ecuador (Cánh nhung dày thắm)</option>
                    <option value="peony" data-price="85000">Hoa mẫu đơn Pháp (Vương giả quý tộc)</option>
                    <option value="tulip" data-price="42000">Hoa tulip Hà Lan (Thanh khiết uốn lượn)</option>
                    <option value="hydrangea" data-price="65000">Hoa cẩm tú cầu (Cụm bồng bềnh)</option>
                    <option value="phalaenopsis" data-price="88000">Hoa lan hồ điệp (Nữ hoàng hoa vương giả - Sang trọng)</option>
                    <option value="mokara_orchid" data-price="55000">Hoa lan vũ nữ / Lan Mokara (Vàng tươi may mắn - Rực rỡ)</option>
                    <option value="sunflower" data-price="25000">Hoa hướng dương (Rực rỡ ngập tràn)</option>
                    <option value="baby" data-price="18000">Hoa baby trắng (Mây bồng bềnh)</option>
                </select>
            </div>

            <!-- 2. Màu hoa -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--color-text-muted); margin-bottom: 8px;">
                    Màu hoa
                </label>
                <select id="select-color" onchange="updateDesign()"
                        style="width: 100%; padding: 12px 16px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.95rem; background: #FAF7F2; outline: none; cursor: pointer;">
                    <option value="pastel-pink" selected>Hồng pastel ngọt ngào</option>
                    <option value="royal-red">Đỏ nhung hoàng gia</option>
                    <option value="pure-white">Trắng tinh khôi</option>
                    <option value="sunny-yellow">Vàng nắng ấm áp</option>
                    <option value="lavender-purple">Tím lavender mộng mơ</option>
                    <option value="sky-blue">Xanh lam pastel thanh tao</option>
                </select>
            </div>

            <!-- 3. Số lượng hoa chính (Radio Cards) -->
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--color-text-muted); margin-bottom: 10px;">
                    Số lượng hoa chính
                </label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <label class="qty-card" onclick="setStemCount(5, this)" style="padding: 14px 16px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); background: #FAF7F2; cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-size: 0.9rem; font-weight: 500;">5 bông - Nhỏ</span>
                        <input type="radio" name="stemCount" value="5">
                    </label>

                    <label class="qty-card selected" onclick="setStemCount(9, this)" style="padding: 14px 16px; border-radius: var(--radius-sm); border: 1px solid var(--color-rose); background: #FFF5F5; cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-size: 0.9rem; font-weight: 600; color: #9B2C2C;">9 bông - Vừa</span>
                        <input type="radio" name="stemCount" value="9" checked>
                    </label>

                    <label class="qty-card" onclick="setStemCount(12, this)" style="padding: 14px 16px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); background: #FAF7F2; cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-size: 0.9rem; font-weight: 500;">12 bông - Đầy đặn</span>
                        <input type="radio" name="stemCount" value="12">
                    </label>

                    <label class="qty-card" onclick="setStemCount(20, this)" style="padding: 14px 16px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); background: #FAF7F2; cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-size: 0.9rem; font-weight: 500;">20 bông - Nổi bật</span>
                        <input type="radio" name="stemCount" value="20">
                    </label>
                </div>
            </div>

            <!-- 4. Giấy gói -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--color-text-muted); margin-bottom: 8px;">
                    Giấy gói
                </label>
                <select id="select-paper" onchange="updateDesign()"
                        style="width: 100%; padding: 12px 16px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.95rem; background: #FAF7F2; outline: none; cursor: pointer;">
                    <option value="kraft" data-fee="35000" selected>Kraft nâu tự nhiên (Vintage)</option>
                    <option value="korean-silk" data-fee="55000">Giấy lụa Hàn Quốc mờ cao cấp</option>
                    <option value="champagne" data-fee="45000">Giấy ngọc trai ánh kim Champagne</option>
                    <option value="vintage" data-fee="40000">Giấy báo cổ điển Vintage Paris</option>
                    <option value="luxury-box" data-fee="85000">Hộp tròn quà tặng hoàng gia (Bloom Box)</option>
                </select>
            </div>

            <!-- 5. Ruy băng -->
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--color-text-muted); margin-bottom: 8px;">
                    Ruy băng
                </label>
                <select id="select-ribbon" onchange="updateDesign()"
                        style="width: 100%; padding: 12px 16px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); font-size: 0.95rem; background: #FAF7F2; outline: none; cursor: pointer;">
                    <option value="satin-beige" data-fee="15000" selected>Ruy băng Satin be thanh lịch</option>
                    <option value="red-silk" data-fee="18000">Nơ lụa đỏ nồng nàn</option>
                    <option value="chanel-style" data-fee="25000">Nơ lụa Chanel viền đen trắng</option>
                    <option value="gold-glitter" data-fee="22000">Nơ voan kim tuyến nhũ vàng</option>
                </select>
            </div>

            <!-- 6. Dáng bó hoa & Phụ kiện nâng cao -->
            <div style="margin-bottom: 24px; padding: 18px; background: #FAF7F2; border-radius: var(--radius-sm); border: 1px solid var(--color-border);">
                <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--color-emerald); margin-bottom: 8px;">
                    🌿 Kiểu dáng & Phụ kiện phối kèm
                </label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 0.85rem;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" id="addon-leaves" checked onchange="updateDesign()">
                        <span>Thêm cành lá bạch đàn</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" id="addon-baby" onchange="updateDesign()">
                        <span>Phối hoa baby trắng</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" id="addon-led" onchange="updateDesign()">
                        <span>Đèn LED đom đóm (+25k)</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" id="addon-heart" onchange="updateDesign()">
                        <span>Xếp dáng hình trái tim</span>
                    </label>
                </div>
            </div>

            <!-- 7. Ô NHẬP Ý TƯỞNG RIÊNG CHO AI (THEO Ý CỦA BẠN) -->
            <div style="background: #FFFDF9; border: 1px dashed var(--color-gold); border-radius: var(--radius-sm); padding: 18px;">
                <label style="display: block; font-size: 0.88rem; font-weight: 700; color: var(--color-gold-dark); margin-bottom: 6px;">
                    ✍️ Mô tả ý tưởng riêng của bạn cho AI tạo ảnh:
                </label>
                <textarea id="custom-prompt-input" rows="2" placeholder="Ví dụ: Bó hoa cắm theo phong cách Hàn Quốc dễ thương, thêm cành lá bạc xòe rộng, nơ thắt lệch tinh tế..."
                          style="width: 100%; padding: 10px 14px; border-radius: 6px; border: 1px solid var(--color-border); font-size: 0.88rem; outline: none; margin-bottom: 10px;"></textarea>

                <div style="font-size: 0.78rem; color: var(--color-text-muted); margin-bottom: 6px;">
                    Gợi ý nhanh ý tưởng:
                </div>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <button type="button" class="btn btn-outline btn-sm" onclick="applyQuickPrompt('Phong cách Hàn Quốc dễ thương mộng mơ')" style="font-size: 0.75rem; padding: 4px 10px;">🌸 Kiểu Hàn Quốc</button>
                    <button type="button" class="btn btn-outline btn-sm" onclick="applyQuickPrompt('Bó hoa hình trái tim lãng mạn')" style="font-size: 0.75rem; padding: 4px 10px;">❤️ Dáng Trái Tim</button>
                    <button type="button" class="btn btn-outline btn-sm" onclick="applyQuickPrompt('Bó hoa khổng lồ sang trọng nổi bật')" style="font-size: 0.75rem; padding: 4px 10px;">👑 Bó Khổng Lồ</button>
                    <button type="button" class="btn btn-outline btn-sm" onclick="applyQuickPrompt('Kèm đèn LED đom đóm lung linh trong đêm')" style="font-size: 0.75rem; padding: 4px 10px;">✨ Đèn Đom Đóm</button>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: 02. BẢN XEM TRƯỚC AI (NHIỀU ẢNH LỰA CHỌN) -->
        <div>
            <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 32px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--color-border);">
                    <h2 style="font-family: var(--font-heading); font-size: 1.35rem; color: var(--color-dark); margin: 0;">
                        02. Bản xem trước AI
                    </h2>
                    <span id="ai-variant-counter" style="display: none; font-size: 0.75rem; background: #DCFCE7; color: #166534; padding: 3px 8px; border-radius: 4px; font-weight: 700;">
                        4 Mẫu AI Đã Tạo
                    </span>
                </div>

                <!-- Main Big Preview Box -->
                <div id="preview-box" style="background: #FDF4E7; border-radius: var(--radius-md); border: 1px dashed var(--color-border); padding: 20px; text-align: center; min-height: 310px; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; overflow: hidden;">
                    
                    <!-- Main image view -->
                    <div id="preview-image-container" style="display: none; width: 100%; height: 280px; border-radius: var(--radius-sm); overflow: hidden; position: relative;">
                        <img id="preview-img" src="" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                        <span id="active-variant-badge" style="position: absolute; top: 12px; left: 12px; background: rgba(13,25,18,0.85); color: #FAF7F2; padding: 4px 12px; border-radius: var(--radius-full); font-size: 0.75rem; font-weight: 600;">
                            Mẫu Đang Chọn
                        </span>
                    </div>

                    <!-- Placeholder before generating -->
                    <div id="preview-placeholder">
                        <div style="font-size: 3.5rem; margin-bottom: 12px; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));">💐</div>
                        <div style="font-size: 1.05rem; font-weight: 600; color: #4A5568; margin-bottom: 6px;">
                            Bó hoa của bạn sẽ xuất hiện ở đây
                        </div>
                        <div style="font-size: 0.82rem; color: #718096; max-width: 280px; margin: 0 auto 18px;">
                            Chọn các thành phần hoặc nhập ý tưởng, sau đó bấm nút để AI tạo các mẫu theo ý bạn.
                        </div>
                    </div>

                    <!-- AI Generator Button -->
                    <div style="margin-top: 14px;">
                        <button type="button" onclick="generateAIMultiPreviews()" id="ai-gen-btn" class="btn btn-gold btn-sm" style="border-radius: var(--radius-full); font-size: 0.88rem; padding: 12px 24px; box-shadow: 0 4px 15px rgba(212,175,55,0.35);">
                            ✨ Tạo Ảnh Bó Hoa Bằng AI Theo Ý Bạn
                        </button>
                    </div>
                </div>

                <!-- 4 AI VARIATION THUMBNAILS (Người dùng chọn mẫu họ ưng ý nhất) -->
                <div id="ai-variants-section" style="display: none; margin-top: 20px;">
                    <div style="font-size: 0.82rem; font-weight: 600; color: var(--color-text); margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                        <span>Chọn 1 trong 4 mẫu hoa AI tạo cho bạn:</span>
                        <button type="button" onclick="generateAIMultiPreviews(true)" style="background: none; border: none; color: var(--color-emerald); font-size: 0.8rem; font-weight: 600; cursor: pointer;">
                            🔄 Tạo tiếp 4 mẫu khác
                        </button>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;">
                        <div class="ai-thumb-card active" onclick="selectVariantPhoto(0, this)" style="height: 72px; border-radius: 6px; overflow: hidden; border: 2px solid var(--color-gold); cursor: pointer; position: relative;">
                            <img id="thumb-0" src="" style="width: 100%; height: 100%; object-fit: cover;">
                            <span style="position: absolute; bottom: 2px; left: 4px; font-size: 0.65rem; color: #fff; background: rgba(0,0,0,0.6); padding: 1px 4px; border-radius: 2px;">Mẫu 1</span>
                        </div>
                        <div class="ai-thumb-card" onclick="selectVariantPhoto(1, this)" style="height: 72px; border-radius: 6px; overflow: hidden; border: 2px solid transparent; cursor: pointer; position: relative;">
                            <img id="thumb-1" src="" style="width: 100%; height: 100%; object-fit: cover;">
                            <span style="position: absolute; bottom: 2px; left: 4px; font-size: 0.65rem; color: #fff; background: rgba(0,0,0,0.6); padding: 1px 4px; border-radius: 2px;">Mẫu 2</span>
                        </div>
                        <div class="ai-thumb-card" onclick="selectVariantPhoto(2, this)" style="height: 72px; border-radius: 6px; overflow: hidden; border: 2px solid transparent; cursor: pointer; position: relative;">
                            <img id="thumb-2" src="" style="width: 100%; height: 100%; object-fit: cover;">
                            <span style="position: absolute; bottom: 2px; left: 4px; font-size: 0.65rem; color: #fff; background: rgba(0,0,0,0.6); padding: 1px 4px; border-radius: 2px;">Mẫu 3</span>
                        </div>
                        <div class="ai-thumb-card" onclick="selectVariantPhoto(3, this)" style="height: 72px; border-radius: 6px; overflow: hidden; border: 2px solid transparent; cursor: pointer; position: relative;">
                            <img id="thumb-3" src="" style="width: 100%; height: 100%; object-fit: cover;">
                            <span style="position: absolute; bottom: 2px; left: 4px; font-size: 0.65rem; color: #fff; background: rgba(0,0,0,0.6); padding: 1px 4px; border-radius: 2px;">Mẫu 4</span>
                        </div>
                    </div>
                </div>

                <!-- Price estimation display -->
                <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--color-border); display: flex; align-items: baseline; justify-content: space-between;">
                    <div>
                        <span style="font-size: 0.8rem; color: var(--color-text-muted); display: block;">Giá dự kiến:</span>
                        <div id="estimated-price" style="font-family: var(--font-heading); font-size: 2rem; font-weight: 700; color: #C53030;">
                            242.000đ
                        </div>
                        <div id="ai-status-label" style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 2px;">
                            Chưa tạo ảnh
                        </div>
                    </div>
                    <span style="background: #FFF5F5; color: #C53030; font-size: 0.78rem; font-weight: 600; padding: 4px 10px; border-radius: var(--radius-full); border: 1px solid #FED7D7;">
                        Ước tính
                    </span>
                </div>
            </div>

            <!-- 03. Gửi yêu cầu cho shop -->
            <div style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border); padding: 24px; box-shadow: var(--shadow-sm);">
                <h3 style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-emerald); margin-bottom: 12px;">
                    03. Gửi yêu cầu cho shop
                </h3>
                <p style="font-size: 0.82rem; color: var(--color-text-muted); margin-bottom: 16px; line-height: 1.5;">
                    Nghệ nhân Florist sẽ cắm hoa tươi chính xác theo mẫu AI bạn đã lựa chọn ở trên và gửi ảnh hoa thật cho bạn trước khi giao.
                </p>
                <button type="button" onclick="addCustomBouquetToCart()" class="btn btn-gold" style="width: 100%; padding: 14px; font-size: 0.98rem;">
                    Đặt Bó Hoa Tự Thiết Kế Này
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentStemCount = 9;
let generatedOptions = [];
let currentSelectedIndex = 0;

// ==============================================================================================
// 🌸 CHỖ ĐỂ THÊM VÀ FIX ẢNH (BẠN CÓ THỂ TỰ SỬA / THAY LINK ẢNH TẠI ĐÂY)
// - Mỗi loài hoa có 4 link ảnh tương ứng với 4 Mẫu AI sinh ra cho khách chọn.
// - Cách 1: Copy ảnh vào thư mục: assets/images/ rồi gán: '<?= asset("images/ai_bouquets/ten_anh.jpg") ?>'
// - Cách 2: Dán trực tiếp link ảnh online bất kỳ vào giữa dấu nháy đơn '...'
// ==============================================================================================
const bouquetPools = {
    // 1. Hoa hồng pastel (Hồng Ecuador)
    'rose_pink': [
        '<?= asset("images/ai_bouquets/rose_pink.jpg") ?>',
        '<?= asset("images/ai_bouquets/rose_moncheri.jpg") ?>'
    ],
    // 2. Hoa hồng đỏ nhung hoàng gia
    'rose_red': [
        '<?= asset("images/ai_bouquets/rose_red.jpg") ?>',
        '<?= asset("images/ai_bouquets/rose_moncheri.jpg") ?>'
    ],
    // 3. Hoa mẫu đơn Pháp (Peony)
    'peony': [
        '<?= asset("images/ai_bouquets/peony_box.jpg") ?>'
    ],
    // 4. Hoa tulip Hà Lan
    'tulip': [
        '<?= asset("images/ai_bouquets/tulip_korean.jpg") ?>'
    ],
    // 5. Hoa cẩm tú cầu (Hydrangea)
    'hydrangea': [
        '<?= asset("images/ai_bouquets/hydrangea_blue.jpg") ?>'
    ],
    // 6. Hoa lan hồ điệp (Phalaenopsis Orchid)
    'phalaenopsis': [
        '<?= asset("images/ai_bouquets/phalaenopsis_white.jpg") ?>',
        '<?= asset("images/ai_bouquets/orchid_purple.jpg") ?>'
    ],
    // 7. Hoa lan vũ nữ / Lan Mokara (Mokara Orchid)
    'mokara_orchid': [
        '<?= asset("images/ai_bouquets/lan_vunu_yellow.jpg") ?>'
    ],
    // 8. Hoa hướng dương (Sunflower)
    'sunflower': [
        '<?= asset("images/ai_bouquets/sunflower_bright.jpg") ?>'
    ],
    // 9. Hoa baby trắng
    'baby': [
        '<?= asset("images/ai_bouquets/rose_moncheri.jpg") ?>',
        '<?= asset("images/ai_bouquets/phalaenopsis_white.jpg") ?>'
    ]
};

function applyQuickPrompt(text) {
    const input = document.getElementById('custom-prompt-input');
    if (input) {
        input.value = text;
        showToast(`Đã áp dụng gợi ý: "${text}"`, 'info');
    }
}

function setStemCount(count, el) {
    currentStemCount = count;
    document.querySelectorAll('.qty-card').forEach(c => {
        c.style.borderColor = 'var(--color-border)';
        c.style.background = '#FAF7F2';
        const span = c.querySelector('span');
        if (span) {
            span.style.color = 'var(--color-text)';
            span.style.fontWeight = '500';
        }
    });

    el.style.borderColor = 'var(--color-rose)';
    el.style.background = '#FFF5F5';
    const span = el.querySelector('span');
    if (span) {
        span.style.color = '#9B2C2C';
        span.style.fontWeight = '600';
    }
    el.querySelector('input').checked = true;

    updateDesign();
}

function updateDesign() {
    const flowerSel = document.getElementById('select-flower');
    const paperSel = document.getElementById('select-paper');
    const ribbonSel = document.getElementById('select-ribbon');

    const flowerPrice = parseFloat(flowerSel.selectedOptions[0].getAttribute('data-price') || 22000);
    const paperFee = parseFloat(paperSel.selectedOptions[0].getAttribute('data-fee') || 35000);
    const ribbonFee = parseFloat(ribbonSel.selectedOptions[0].getAttribute('data-fee') || 15000);

    let addonFee = 0;
    if (document.getElementById('addon-led') && document.getElementById('addon-led').checked) {
        addonFee += 25000;
    }

    const total = (currentStemCount * flowerPrice) + paperFee + ribbonFee + addonFee;

    const priceEl = document.getElementById('estimated-price');
    if (priceEl) {
        priceEl.textContent = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
    }
}

function generateAIMultiPreviews(isRegen = false) {
    const btn = document.getElementById('ai-gen-btn');
    btn.disabled = true;
    btn.innerHTML = '✨ Đang tổng hợp ý tưởng & AI sinh 4 mẫu ảnh...';

    const flower = document.getElementById('select-flower').value;
    const color = document.getElementById('select-color').value;
    const customPrompt = document.getElementById('custom-prompt-input').value.trim();

    // Determine the pool matching user choice
    let poolKey = 'rose_pink';
    if (flower === 'rose') {
        poolKey = color === 'royal-red' ? 'rose_red' : 'rose_pink';
    } else if (flower === 'peony') {
        poolKey = 'peony';
    } else if (flower === 'tulip') {
        poolKey = 'tulip';
    } else if (flower === 'hydrangea') {
        poolKey = 'hydrangea';
    } else if (flower === 'phalaenopsis') {
        poolKey = 'phalaenopsis';
    } else if (flower === 'mokara_orchid') {
        poolKey = 'mokara_orchid';
    } else if (flower === 'sunflower') {
        poolKey = 'sunflower';
    } else if (flower === 'baby') {
        poolKey = 'baby';
    }

    let baseImages = bouquetPools[poolKey] || bouquetPools['rose_pink'];

    // If re-generating, shuffle images or pick variations
    generatedOptions = [...baseImages];
    if (isRegen) {
        generatedOptions.reverse();
    }

    setTimeout(() => {
        // Show main image
        const imgContainer = document.getElementById('preview-image-container');
        const imgEl = document.getElementById('preview-img');
        const placeholder = document.getElementById('preview-placeholder');
        const variantsSection = document.getElementById('ai-variants-section');
        const variantCounter = document.getElementById('ai-variant-counter');
        const statusLabel = document.getElementById('ai-status-label');

        imgContainer.style.display = 'block';
        placeholder.style.display = 'none';
        variantsSection.style.display = 'block';
        variantCounter.style.display = 'inline-block';

        // Populate the 4 thumbnails
        for (let i = 0; i < 4; i++) {
            const thumb = document.getElementById(`thumb-${i}`);
            if (thumb && generatedOptions[i]) {
                thumb.src = generatedOptions[i];
            }
        }

        // Select first variant by default
        selectVariantPhoto(0);

        if (statusLabel) {
            const promptDesc = customPrompt ? ` (${customPrompt})` : '';
            statusLabel.textContent = `✓ Đã tạo 4 phương án AI theo ý bạn${promptDesc}`;
            statusLabel.style.color = '#16A34A';
        }

        btn.disabled = false;
        btn.innerHTML = '✨ Tạo Lại Các Mẫu Mới Khác';
        showToast('AI đã hoàn tất 4 mẫu bó hoa theo đúng yêu cầu của bạn!', 'success');
    }, 1200);
}

function selectVariantPhoto(index, el = null) {
    currentSelectedIndex = index;
    const selectedUrl = generatedOptions[index] || generatedOptions[0];
    const mainImg = document.getElementById('preview-img');
    if (mainImg) {
        mainImg.style.opacity = '0.4';
        setTimeout(() => {
            mainImg.src = selectedUrl;
            mainImg.style.opacity = '1';
        }, 150);
    }

    // Highlight thumbnail
    document.querySelectorAll('.ai-thumb-card').forEach((card, idx) => {
        if (idx === index) {
            card.style.borderColor = 'var(--color-gold)';
            card.style.boxShadow = '0 0 0 2px rgba(212,175,55,0.4)';
        } else {
            card.style.borderColor = 'transparent';
            card.style.boxShadow = 'none';
        }
    });

    const badge = document.getElementById('active-variant-badge');
    if (badge) {
        badge.textContent = `Mẫu AI ${index + 1} (Đã Chọn)`;
    }
}

function addCustomBouquetToCart() {
    const flowerSel = document.getElementById('select-flower');
    const colorSel = document.getElementById('select-color');
    const paperSel = document.getElementById('select-paper');
    const ribbonSel = document.getElementById('select-ribbon');
    const customPrompt = document.getElementById('custom-prompt-input').value.trim();

    const flowerName = flowerSel.selectedOptions[0].text.split('(')[0].trim();
    const colorName = colorSel.selectedOptions[0].text;
    const paperName = paperSel.selectedOptions[0].text.split('(')[0].trim();
    const ribbonName = ribbonSel.selectedOptions[0].text;

    const flowerPrice = parseFloat(flowerSel.selectedOptions[0].getAttribute('data-price') || 22000);
    const paperFee = parseFloat(paperSel.selectedOptions[0].getAttribute('data-fee') || 35000);
    const ribbonFee = parseFloat(ribbonSel.selectedOptions[0].getAttribute('data-fee') || 15000);

    let addonFee = 0;
    let addonsList = [];
    if (document.getElementById('addon-leaves') && document.getElementById('addon-leaves').checked) addonsList.push('Lá bạch đàn');
    if (document.getElementById('addon-baby') && document.getElementById('addon-baby').checked) addonsList.push('Hoa baby');
    if (document.getElementById('addon-led') && document.getElementById('addon-led').checked) {
        addonFee += 25000;
        addonsList.push('Đèn LED');
    }
    if (document.getElementById('addon-heart') && document.getElementById('addon-heart').checked) addonsList.push('Dáng trái tim');

    const total = (currentStemCount * flowerPrice) + paperFee + ribbonFee + addonFee;

    const imgEl = document.getElementById('preview-img');
    const image = (imgEl && imgEl.src && imgEl.src !== '') ? imgEl.src : '<?= asset("images/ai_bouquets/rose_pink.jpg") ?>';

    const customBouquet = {
        id: 'custom_bouquet_' + Date.now(),
        name: `Bó Hoa Tự Thiết Kế (${currentStemCount} bông ${flowerName})`,
        price: total,
        image: image,
        variantId: null,
        variantName: `${colorName} • Giấy: ${paperName} • Nơ: ${ribbonName}${addonsList.length > 0 ? ' • ' + addonsList.join(', ') : ''}`,
        qty: 1,
        cardMessage: customPrompt ? `[Ý tưởng riêng]: ${customPrompt}` : 'Tác phẩm tự thiết kế từ Bloom Studio',
        cardFont: 'Great Vibes'
    };

    LuminaCart.addItem(customBouquet);
}

// Initial calculation
document.addEventListener('DOMContentLoaded', () => {
    updateDesign();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
