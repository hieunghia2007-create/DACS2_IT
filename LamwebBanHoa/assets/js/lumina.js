/**
 * Lumina Luxury Floral Boutique - Client Interactive Engine
 */

// 1. Toast Notification System
function showToast(message, type = 'success') {
  let container = document.getElementById('toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = 'toast';
  toast.innerHTML = `
    <span style="font-size: 1.2rem;">${type === 'success' ? '🌸' : '⚠️'}</span>
    <div>${message}</div>
  `;
  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(10px)';
    toast.style.transition = 'all 0.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 3500);
}

// 2. Cart Engine (Persistent via LocalStorage)
const LuminaCart = {
  key: 'lumina_luxury_cart',
  
  getItems() {
    try {
      return JSON.parse(localStorage.getItem(this.key)) || [];
    } catch (e) {
      return [];
    }
  },

  saveItems(items) {
    localStorage.setItem(this.key, JSON.stringify(items));
    this.updateBadge();
    this.render();
  },

  addItem(item) {
    const items = this.getItems();
    const existingIndex = items.findIndex(
      i => i.id === item.id && (i.variantId || '') === (item.variantId || '')
    );

    if (existingIndex > -1) {
      items[existingIndex].qty += (item.qty || 1);
    } else {
      items.push({
        id: item.id,
        name: item.name,
        price: item.price,
        image: item.image,
        variantId: item.variantId || null,
        variantName: item.variantName || 'Tiêu Chuẩn',
        qty: item.qty || 1,
        cardMessage: item.cardMessage || '',
        cardFont: item.cardFont || 'Great Vibes'
      });
    }

    this.saveItems(items);
    showToast(`Đã thêm <b>${item.name}</b> vào bộ sưu tập của bạn!`);
    this.open();
  },

  updateQty(index, delta) {
    const items = this.getItems();
    if (!items[index]) return;

    items[index].qty += delta;
    if (items[index].qty <= 0) {
      items.splice(index, 1);
    }
    this.saveItems(items);
  },

  removeItem(index) {
    const items = this.getItems();
    items.splice(index, 1);
    this.saveItems(items);
    showToast('Đã bỏ sản phẩm khỏi giỏ hàng', 'info');
  },

  clear() {
    localStorage.removeItem(this.key);
    this.updateBadge();
    this.render();
  },

  getTotal() {
    return this.getItems().reduce((sum, item) => sum + (item.price * item.qty), 0);
  },

  getCount() {
    return this.getItems().reduce((sum, item) => sum + item.qty, 0);
  },

  updateBadge() {
    const badges = document.querySelectorAll('.cart-badge');
    const count = this.getCount();
    badges.forEach(b => {
      b.textContent = count;
      b.style.display = count > 0 ? 'flex' : 'none';
    });
  },

  open() {
    const overlay = document.getElementById('cart-drawer-overlay');
    if (overlay) {
      overlay.classList.add('active');
      this.render();
    }
  },

  close() {
    const overlay = document.getElementById('cart-drawer-overlay');
    if (overlay) {
      overlay.classList.remove('active');
    }
  },

  render() {
    const container = document.getElementById('cart-items-container');
    const subtotalEl = document.getElementById('cart-subtotal-val');
    const checkoutBtn = document.getElementById('cart-checkout-btn');
    if (!container) return;

    const items = this.getItems();
    if (items.length === 0) {
      container.innerHTML = `
        <div style="text-align: center; padding: 40px 10px; color: #78716C;">
          <div style="font-size: 2.5rem; margin-bottom: 12px;">🌸</div>
          <p style="font-weight: 500;">Bộ sưu tập giỏ hoa của bạn đang trống</p>
          <p style="font-size: 0.85rem; margin-top: 6px;">Hãy lựa chọn những bó hoa tươi kiêu sa nhất</p>
        </div>
      `;
      if (subtotalEl) subtotalEl.textContent = '0 ₫';
      if (checkoutBtn) checkoutBtn.style.display = 'none';
      return;
    }

    let html = '';
    items.forEach((item, index) => {
      const priceFmt = new Intl.NumberFormat('vi-VN').format(item.price) + ' ₫';
      html += `
        <div class="cart-item">
          <img src="${item.image || 'https://images.unsplash.com/photo-1526047932273-341f2a7631f9?auto=format&fit=crop&w=200&q=80'}" class="cart-item-img" alt="${item.name}">
          <div class="cart-item-info">
            <div class="cart-item-title">${item.name}</div>
            <div class="cart-item-variant">${item.variantName}</div>
            <div class="cart-item-price">${priceFmt}</div>
            <div class="cart-item-qty">
              <button class="qty-btn" onclick="LuminaCart.updateQty(${index}, -1)">-</button>
              <span style="font-weight: 600; font-size: 0.9rem;">${item.qty}</span>
              <button class="qty-btn" onclick="LuminaCart.updateQty(${index}, 1)">+</button>
              <button onclick="LuminaCart.removeItem(${index})" style="background: none; border: none; color: #9CA3AF; margin-left: auto; cursor: pointer; font-size: 0.8rem;">Xóa</button>
            </div>
          </div>
        </div>
      `;
    });

    container.innerHTML = html;
    if (subtotalEl) {
      subtotalEl.textContent = new Intl.NumberFormat('vi-VN').format(this.getTotal()) + ' ₫';
    }
    if (checkoutBtn) {
      checkoutBtn.style.display = 'inline-flex';
    }
  }
};

// 3. Falling Rose Petals Canvas Effect
function initPetalsCanvas() {
  const canvas = document.getElementById('petals-canvas');
  if (!canvas) return;

  const ctx = canvas.getContext('2d');
  let width = (canvas.width = window.innerWidth);
  let height = (canvas.height = window.innerHeight);

  window.addEventListener('resize', () => {
    width = canvas.width = window.innerWidth;
    height = canvas.height = window.innerHeight;
  });

  const petals = [];
  const petalCount = 22;

  class Petal {
    constructor() {
      this.reset();
    }
    reset() {
      this.x = Math.random() * width;
      this.y = Math.random() * -height;
      this.size = Math.random() * 12 + 8;
      this.speedY = Math.random() * 1.2 + 0.8;
      this.speedX = Math.sin(Math.random()) * 0.8;
      this.rotation = Math.random() * 360;
      this.rotationSpeed = (Math.random() - 0.5) * 1.5;
      this.opacity = Math.random() * 0.4 + 0.35;
      // Soft rose & champagne tones
      const colors = [
        'rgba(244, 187, 194, ',
        'rgba(232, 180, 184, ',
        'rgba(255, 228, 225, ',
        'rgba(247, 215, 219, '
      ];
      this.color = colors[Math.floor(Math.random() * colors.length)];
    }
    update() {
      this.y += this.speedY;
      this.x += Math.sin(this.y * 0.01) + this.speedX;
      this.rotation += this.rotationSpeed;

      if (this.y > height + 20) {
        this.reset();
        this.y = -20;
      }
    }
    draw() {
      ctx.save();
      ctx.translate(this.x, this.y);
      ctx.rotate((this.rotation * Math.PI) / 180);
      ctx.fillStyle = this.color + this.opacity + ')';
      ctx.beginPath();
      ctx.moveTo(0, 0);
      ctx.bezierCurveTo(this.size / 2, -this.size / 2, this.size, 0, 0, this.size);
      ctx.bezierCurveTo(-this.size, 0, -this.size / 2, -this.size / 2, 0, 0);
      ctx.fill();
      ctx.restore();
    }
  }

  for (let i = 0; i < petalCount; i++) {
    petals.push(new Petal());
  }

  function animate() {
    ctx.clearRect(0, 0, width, height);
    petals.forEach(p => {
      p.update();
      p.draw();
    });
    requestAnimationFrame(animate);
  }
  animate();
}

// 4. Confetti Cannon (celebration for completed orders)
function launchConfetti() {
  const count = 100;
  const defaults = { origin: { y: 0.6 } };

  for (let i = 0; i < count; i++) {
    const el = document.createElement('div');
    el.className = 'confetti-piece';
    el.style.position = 'fixed';
    el.style.left = Math.random() * 100 + 'vw';
    el.style.top = '-10px';
    el.style.width = Math.random() * 10 + 6 + 'px';
    el.style.height = Math.random() * 10 + 6 + 'px';
    el.style.backgroundColor = ['#D4AF37', '#1B4332', '#E8B4B8', '#F5DE91', '#FFFFFF'][Math.floor(Math.random() * 5)];
    el.style.borderRadius = Math.random() > 0.5 ? '50%' : '2px';
    el.style.zIndex = '9999';
    el.style.pointerEvents = 'none';
    el.style.transition = `transform ${Math.random() * 2 + 1.5}s ease-out, opacity ${Math.random() * 2 + 1.5}s ease-out`;

    document.body.appendChild(el);

    setTimeout(() => {
      el.style.transform = `translate(${ (Math.random() - 0.5) * 300 }px, ${ window.innerHeight + 50 }px) rotate(${ Math.random() * 720 }deg)`;
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 2500);
    }, 20);
  }
}

// Init when DOM ready
document.addEventListener('DOMContentLoaded', () => {
  LuminaCart.updateBadge();
  initPetalsCanvas();

  // Close drawer on background click
  const overlay = document.getElementById('cart-drawer-overlay');
  if (overlay) {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) {
        LuminaCart.close();
      }
    });
  }
});
