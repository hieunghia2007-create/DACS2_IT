<?php
// Lumina Luxury Floral Boutique - Auth Modal (Đăng Nhập & Đăng Ký Người Dùng)
?>
<div id="auth-modal-overlay" class="auth-modal-overlay" style="display: none;" onclick="if(event.target === this) closeAuthModal();">
    <div class="auth-modal-box">
        <!-- Close Button -->
        <button class="auth-modal-close" onclick="closeAuthModal()" aria-label="Đóng">&times;</button>

        <!-- Brand Icon / Header -->
        <div style="text-align: center; margin-bottom: 22px;">
            <div style="font-size: 2.2rem; margin-bottom: 6px;">🌸</div>
            <h3 style="font-family: var(--font-heading); font-size: 1.6rem; color: var(--color-dark); margin-bottom: 4px;">
                bloomy<span style="color: var(--color-gold-dark);">.</span>
            </h3>
            <p style="font-size: 0.82rem; color: var(--color-text-muted);">
                Không gian hoa tươi nghệ thuật & dịch vụ thư pháp cao cấp
            </p>
        </div>

        <!-- Tab Switcher -->
        <div class="auth-tabs">
            <button id="auth-tab-btn-login" class="auth-tab-btn active" onclick="switchAuthTab('login')">
                Đăng Nhập
            </button>
            <button id="auth-tab-btn-register" class="auth-tab-btn" onclick="switchAuthTab('register')">
                Đăng Ký Khách Hàng
            </button>
        </div>

        <!-- Alert Message Box -->
        <div id="auth-modal-msg" style="display: none; padding: 10px 14px; border-radius: var(--radius-sm); font-size: 0.82rem; margin-bottom: 16px; line-height: 1.4;"></div>

        <!-- 1. LOGIN FORM -->
        <div id="auth-pane-login" class="auth-pane active">
            <form onsubmit="handleModalLogin(event)" style="display: flex; flex-direction: column; gap: 14px;">
                <div>
                    <label class="auth-label">Email của bạn:</label>
                    <input type="email" id="modal-login-email" required placeholder="name@example.com" class="auth-input">
                </div>
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: baseline;">
                        <label class="auth-label">Mật khẩu:</label>
                    </div>
                    <input type="password" id="modal-login-password" required placeholder="Nhập mật khẩu..." class="auth-input">
                </div>
                <button type="submit" id="modal-login-btn" class="btn btn-emerald" style="width: 100%; padding: 13px; font-weight: 600; margin-top: 6px;">
                    Đăng Nhập Ngay
                </button>
            </form>

            <div style="margin-top: 18px; text-align: center; font-size: 0.82rem; color: var(--color-text-muted);">
                Chưa có tài khoản thành viên? 
                <a href="javascript:void(0)" onclick="switchAuthTab('register')" style="color: var(--color-gold-dark); font-weight: 600;">Đăng ký ngay &rarr;</a>
            </div>
        </div>

        <!-- 2. REGISTER FORM (CHỈ CHO ĐĂNG KÝ USER / KHÁCH HÀNG) -->
        <div id="auth-pane-register" class="auth-pane" style="display: none;">
            <div style="background: #F4FBF7; border: 1px solid #C6E7D2; padding: 10px 14px; border-radius: var(--radius-sm); margin-bottom: 14px; font-size: 0.78rem; color: #166534; line-height: 1.4;">
                🌿 <b>Dành cho Khách hàng:</b> Đăng ký để lưu địa chỉ nhận hoa, tích điểm VIP và theo dõi tiến trình cắm hoa độc bản.
            </div>

            <form onsubmit="handleModalRegister(event)" style="display: flex; flex-direction: column; gap: 12px;">
                <div>
                    <label class="auth-label">Họ và tên của bạn: <span style="color:#DC2626;">*</span></label>
                    <input type="text" id="modal-reg-name" required placeholder="Ví dụ: Nguyễn Phương Anh" class="auth-input">
                </div>
                <div>
                    <label class="auth-label">Địa chỉ Email: <span style="color:#DC2626;">*</span></label>
                    <input type="email" id="modal-reg-email" required placeholder="name@example.com" class="auth-input">
                </div>
                <div>
                    <label class="auth-label">Số điện thoại nhận hoa:</label>
                    <input type="tel" id="modal-reg-phone" placeholder="Ví dụ: 0908 123 456" class="auth-input">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div>
                        <label class="auth-label">Mật khẩu: <span style="color:#DC2626;">*</span></label>
                        <input type="password" id="modal-reg-password" required minlength="6" placeholder="Tối thiểu 6 ký tự" class="auth-input">
                    </div>
                    <div>
                        <label class="auth-label">Xác nhận MK: <span style="color:#DC2626;">*</span></label>
                        <input type="password" id="modal-reg-confirm" required minlength="6" placeholder="Nhập lại mật khẩu" class="auth-input">
                    </div>
                </div>

                <button type="submit" id="modal-reg-btn" class="btn btn-gold" style="width: 100%; padding: 13px; font-weight: 700; margin-top: 6px;">
                    Tạo Tài Khoản Khách Hàng
                </button>
            </form>

            <div style="margin-top: 16px; text-align: center; font-size: 0.82rem; color: var(--color-text-muted);">
                Đã có tài khoản? 
                <a href="javascript:void(0)" onclick="switchAuthTab('login')" style="color: var(--color-emerald); font-weight: 600;">Đăng nhập tại đây</a>
            </div>
        </div>
    </div>
</div>

<style>
.auth-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(18, 33, 24, 0.65);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: authFadeIn 0.25s ease-out;
}

@keyframes authFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.auth-modal-box {
    background: #FFFFFF;
    border-radius: var(--radius-lg, 16px);
    width: 100%;
    max-width: 440px;
    padding: 32px 30px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    position: relative;
    border: 1px solid var(--color-border, #E8E2D6);
    animation: authSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes authSlideUp {
    from { opacity: 0; transform: translateY(20px) scale(0.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.auth-modal-close {
    position: absolute;
    top: 14px;
    right: 18px;
    background: transparent;
    border: none;
    font-size: 1.8rem;
    color: var(--color-text-muted, #78716C);
    cursor: pointer;
    line-height: 1;
    padding: 4px;
    transition: color 0.2s;
}
.auth-modal-close:hover {
    color: var(--color-dark, #122118);
}

.auth-tabs {
    display: flex;
    background: var(--color-bg, #FAF7F2);
    border-radius: var(--radius-full, 999px);
    padding: 4px;
    margin-bottom: 20px;
    border: 1px solid var(--color-border, #E8E2D6);
}

.auth-tab-btn {
    flex: 1;
    padding: 9px 14px;
    border: none;
    background: transparent;
    border-radius: var(--radius-full, 999px);
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--color-text-muted, #78716C);
    cursor: pointer;
    transition: all 0.25s;
}

.auth-tab-btn.active {
    background: #FFFFFF;
    color: var(--color-dark, #122118);
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.auth-label {
    display: block;
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--color-text, #44403C);
    margin-bottom: 5px;
}

.auth-input {
    width: 100%;
    padding: 11px 14px;
    border-radius: var(--radius-sm, 8px);
    border: 1.5px solid var(--color-border, #E8E2D6);
    font-size: 0.88rem;
    outline: none;
    background: #FFFFFF;
    box-sizing: border-box;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.auth-input:focus {
    border-color: var(--color-emerald, #1B4332);
    box-shadow: 0 0 0 3px rgba(27, 67, 50, 0.12);
}
</style>

<script>
function openAuthModal(tab = 'login') {
    const overlay = document.getElementById('auth-modal-overlay');
    if (overlay) {
        overlay.style.display = 'flex';
        switchAuthTab(tab);
    }
}

function closeAuthModal() {
    const overlay = document.getElementById('auth-modal-overlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
    const msg = document.getElementById('auth-modal-msg');
    if (msg) msg.style.display = 'none';
}

function switchAuthTab(tab) {
    const loginTab = document.getElementById('auth-tab-btn-login');
    const regTab = document.getElementById('auth-tab-btn-register');
    const loginPane = document.getElementById('auth-pane-login');
    const regPane = document.getElementById('auth-pane-register');
    const msg = document.getElementById('auth-modal-msg');
    if (msg) msg.style.display = 'none';

    if (tab === 'register') {
        if (loginTab) loginTab.classList.remove('active');
        if (regTab) regTab.classList.add('active');
        if (loginPane) loginPane.style.display = 'none';
        if (regPane) regPane.style.display = 'block';
    } else {
        if (regTab) regTab.classList.remove('active');
        if (loginTab) loginTab.classList.add('active');
        if (regPane) regPane.style.display = 'none';
        if (loginPane) loginPane.style.display = 'block';
    }
}

function setAuthModalMessage(text, isError = true) {
    const msg = document.getElementById('auth-modal-msg');
    if (!msg) return;
    msg.style.display = 'block';
    if (isError) {
        msg.style.background = '#FEE2E2';
        msg.style.color = '#991B1B';
        msg.style.border = '1px solid #FCA5A5';
        msg.innerHTML = '⚠️ ' + text;
    } else {
        msg.style.background = '#DCFCE7';
        msg.style.color = '#166534';
        msg.style.border = '1px solid #86EFAC';
        msg.innerHTML = '🌸 ' + text;
    }
}

async function handleModalLogin(event) {
    event.preventDefault();
    const email = document.getElementById('modal-login-email').value.trim();
    const password = document.getElementById('modal-login-password').value;
    const btn = document.getElementById('modal-login-btn');

    if (!email || !password) {
        setAuthModalMessage('Vui lòng nhập đầy đủ email và mật khẩu');
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Đang xác thực...';

    try {
        const res = await fetch('<?= url("ajax.php?action=login") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });
        const json = await res.json();
        if (json.success) {
            setAuthModalMessage('Đăng nhập thành công! Đang tải lại...', false);
            if (typeof showToast === 'function') {
                showToast(`Xin chào mừng trở lại, <b>${json.data.user.fullName || json.data.user.full_name}</b>!`);
            }
            setTimeout(() => {
                window.location.reload();
            }, 700);
        } else {
            setAuthModalMessage(json.error || 'Email hoặc mật khẩu không chính xác');
        }
    } catch (e) {
        setAuthModalMessage('Không thể kết nối máy chủ, vui lòng thử lại');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Đăng Nhập Ngay';
    }
}

async function handleModalRegister(event) {
    event.preventDefault();
    const fullName = document.getElementById('modal-reg-name').value.trim();
    const email = document.getElementById('modal-reg-email').value.trim();
    const phone = document.getElementById('modal-reg-phone').value.trim();
    const password = document.getElementById('modal-reg-password').value;
    const confirmPassword = document.getElementById('modal-reg-confirm').value;
    const btn = document.getElementById('modal-reg-btn');

    if (!fullName || !email || !password) {
        setAuthModalMessage('Vui lòng điền đầy đủ các thông tin bắt buộc (*)');
        return;
    }

    if (password.length < 6) {
        setAuthModalMessage('Mật khẩu tối thiểu phải từ 6 ký tự');
        return;
    }

    if (password !== confirmPassword) {
        setAuthModalMessage('Mật khẩu xác nhận không trùng khớp');
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Đang khởi tạo tài khoản...';

    try {
        const res = await fetch('<?= url("ajax.php?action=register") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                fullName,
                email,
                phone,
                password,
                confirmPassword
            })
        });
        const json = await res.json();
        if (json.success) {
            setAuthModalMessage('Đăng ký tài khoản khách hàng thành công! Đang đăng nhập...', false);
            if (typeof showToast === 'function') {
                showToast(`Chào mừng khách quý <b>${fullName}</b> đã gia nhập Bloomy!`);
            }
            setTimeout(() => {
                window.location.reload();
            }, 800);
        } else {
            setAuthModalMessage(json.error || 'Không thể tạo tài khoản, vui lòng thử lại');
        }
    } catch (e) {
        setAuthModalMessage('Lỗi hệ thống khi đăng ký tài khoản');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Tạo Tài Khoản Khách Hàng';
    }
}

async function handleGlobalLogout() {
    try {
        await fetch('<?= url("ajax.php?action=logout") ?>', { method: 'POST' });
        if (typeof showToast === 'function') {
            showToast('Đã đăng xuất tài khoản thành công', 'info');
        }
        setTimeout(() => {
            window.location.reload();
        }, 500);
    } catch (e) {
        window.location.reload();
    }
}
</script>
