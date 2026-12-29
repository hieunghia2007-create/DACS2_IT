# 🌸 Lumina Floral Boutique - Luxury E-Commerce Experience
> **Awwwards-Standard Luxury Floral Boutique** được xây dựng với công nghệ hiện đại bậc nhất: Next.js 14, React Three Fiber, GSAP & Lenis Smooth Scroll, Node.js/Express, Socket.io Real-Time, và Prisma ORM.

---

## 🎨 1. Định Hướng Nghệ Thuật & Thiết Kế (Luxury Editorial)

- **Bảng màu chủ đạo (Light Theme):**
  - **Alabaster Pearl (`#FAF9F6`):** Nền chính ngọc trai tinh khôi, sáng mịn.
  - **Warm Cream (`#F4F1EA`):** Màu nền phụ ấm áp, thanh tao.
  - **Botanical Green (`#2C4A3E`):** Xanh thực vật trầm biểu trưng cho sự sống và thiên nhiên.
  - **Dusty Rose (`#D4A39B`):** Hồng phấn đất lãng mạn, sang trọng.
  - **Charcoal Text (`#1C1C1C`):** Màu than chì mềm mại thay thế cho màu đen tuyệt đối.
- **Typography:**
  - **Editorial Heading:** *Cormorant Garamond* / *Playfair Display* (Serif quý tộc, thanh thoát).
  - **Body & UI:** *Plus Jakarta Sans* / *Inter* (Hiện đại, dễ đọc, chuẩn quốc tế).
- **Glassmorphism & Bento Grid:**
  - Kính mờ cao cấp: `backdrop-blur-md bg-white/60 border border-white/80 shadow-sm`.
  - Bộ sưu tập hoa theo mùa hiển thị dưới dạng **Bento Grid** bất đối xứng độc bản.

---

## 🏛️ 2. Kiến Trúc Dự Án (Architecture Blueprint)

Hệ thống được tổ chức theo mô hình **Monorepo / Client-Server** phân tách rõ ràng giữa Frontend trải nghiệm và Backend dịch vụ:

```
LamwebBanHoa/
├── docker-compose.yml           # Khởi chạy PostgreSQL 16 & Adminer DB GUI trong 1 click
├── package.json                 # Quản lý script khởi chạy đồng thời (Root Orchestration)
│
├── backend/                     # Node.js + Express + Prisma + Socket.io Server
│   ├── prisma/
│   │   ├── schema.prisma        # Database Schema hoàn chỉnh cho ngành hoa cao cấp
│   │   └── seed.ts              # Script nạp dữ liệu mẫu thực tế (Sản phẩm, Biến thể, Đơn hàng, Review)
│   ├── src/
│   │   ├── config/              # Kết nối Database, cấu hình JWT, Environment
│   │   ├── controllers/         # Điều hướng nghiệp vụ (Auth, Product, Order, Review)
│   │   ├── middlewares/         # Xác thực JWT, phân quyền (Role: Customer/Admin/Florist), Validate Zod
│   │   ├── routes/              # RESTful API endpoints
│   │   ├── services/            # Logic nghiệp vụ thanh toán, đơn hàng
│   │   ├── sockets/             # Socket.io cho tiến độ bó hoa theo thời gian thực (CRAFTING -> DELIVERING)
│   │   ├── utils/               # JWT helper, ApiResponse chuẩn hóa
│   │   ├── app.ts               # Khởi tạo Express app và middleware bảo mật (Helmet, Cors)
│   │   └── server.ts            # Khởi chạy HTTP Server + Socket.io Server (Port 5000)
│   ├── package.json
│   ├── tsconfig.json
│   └── .env.example
│
└── frontend/                    # Next.js 14 App Router (R3F, GSAP, Lenis, Tailwind, Zustand)
    ├── src/
    │   ├── app/                 # Next.js Pages & Layouts (Home, Products, Checkout, Tracking, Admin)
    │   ├── components/
    │   │   ├── canvas/          # 3D R3F Canvas: Cánh hoa rơi InstancedMesh, Fluid Repulsion
    │   │   ├── ui/              # Con trỏ từ tính (Magnetic Cursor), Glassmorphic Cards, Badges
    │   │   ├── cart/            # Slide-over Luxury Cart Drawer
    │   │   ├── card-builder/    # Live Greeting Card Maker (Xem trước thiệp & font viết tay)
    │   │   ├── delivery-picker/ # Bộ chọn ngày và khung giờ giao hoa thời gian thực
    │   │   └── layout/          # Glassmorphic Header & Editorial Footer
    │   ├── hooks/               # useLenis, useSocket, useMediaQuery
    │   ├── stores/              # Zustand: Giỏ hàng, Bộ lọc, Trạng thái 3D
    │   └── styles/              # Design Tokens & CSS Variables
    ├── package.json
    └── tsconfig.json
```

---

## 💾 3. Thiết Kế Cơ Sở Dữ Liệu (Database Schema)

Hệ thống cơ sở dữ liệu được thiết kế tối ưu với **Prisma ORM** gồm các thực thể cốt lõi:

| Thực thể | Mô tả |
| :--- | :--- |
| **`User`** | Khách hàng VIP, Quản trị viên (`ADMIN`), Nghệ nhân cắm hoa (`FLORIST`). Hỗ trợ JWT Refresh Token. |
| **`Address`** | Sổ địa chỉ giao hoa của người dùng với đầy đủ quận/huyện và cờ mặc định. |
| **`Category`** | Phân loại theo loài hoa quý (Hoa Hồng Ecuador, Mẫu Đơn Sarah Bernhardt, Tulip Hà Lan...). |
| **`Occasion`** | Phân loại theo mục đích tặng (Sinh Nhật, Kỷ Niệm Tình Yêu, Khai Trương, Cầu Hôn...). |
| **`Product`** | Sản phẩm nghệ thuật với câu chuyện cảm xúc, hướng dẫn dưỡng hoa chi tiết, ảnh phân giải cao. |
| **`ProductVariant`** | Kích thước bó hoa đa dạng (`Size S`, `Size M`, `Size L`, `Deluxe Hoàng Gia`) kèm số lượng cành và giá cộng thêm. |
| **`Order`** | Quản lý đơn hàng đặc thù: Khung giờ giao, Thiệp chúc mừng với font chữ tùy biến, Ghi chú cắm hoa. |
| **`OrderItem`** | Chi tiết sản phẩm trong đơn kèm snapshot thông tin tại thời điểm đặt hàng. |
| **`OrderStatusHistory`** | Lịch sử cập nhật trạng thái đơn hàng phục vụ tính năng **Live Florist Tracking** qua Socket.io. |
| **`Review`** | Đánh giá 5 sao kèm hình ảnh thực tế từ khách nhận hoa. |
| **`DeliverySlotConfig`** | Cấu hình 5 khung giờ giao hoa tiêu chuẩn trong ngày (Sương Mai, Buổi Trưa, Hoàng Hôn, Dạ Yến). |

---

## 🚀 4. Kế Hoạch 4 Giai Đoạn Thực Hiện

- [x] **Phase 1: Kiến trúc thư mục & Database Schema (`schema.prisma`) + Script Seed Dữ Liệu Mẫu**
- [ ] **Phase 2: Xây dựng Backend API hoàn chỉnh (Auth, Products, Cart/Checkout, Orders, Real-time Socket.io)**
- [ ] **Phase 3: Xây dựng 3D Canvas Background (`FloralCanvas.tsx`) & Hiệu ứng Lenis Smooth Scroll**
- [ ] **Phase 4: Xây dựng Giao diện Frontend hoàn chỉnh (Scrollytelling, Live Card Builder, Slot Picker, Admin Dashboard)**
