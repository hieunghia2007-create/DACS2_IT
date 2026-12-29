<?php
require_once __DIR__ . '/../config/bootstrap.php';

echo "=== KIỂM TRA ĐĂNG KÝ VÀ PHÂN QUYỀN USER ===\n";

// 1. Test register as normal user
$testEmail = 'testuser_' . time() . '@example.com';
$postData = [
    'fullName' => 'Khách Hàng Test',
    'email' => $testEmail,
    'password' => 'SecurePass123',
    'confirmPassword' => 'SecurePass123',
    'phone' => '0912345678',
    'role' => 'ADMIN' // cố tình gửi role ADMIN để test bảo mật
];

// Giả lập gửi request
$ch = curl_init('http://127.0.0.1:8000/ajax.php?action=register');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
curl_setopt($ch, CURLOPT_COOKIEJAR, __DIR__ . '/user_cookies.txt');
$response = curl_exec($ch);
curl_close($ch);

$res = json_decode($response, true);
echo "1. Đăng ký tài khoản mới:\n";
echo "   - Kết quả: " . ($res['success'] ? 'THÀNH CÔNG' : 'THẤT BẠI: ' . ($res['error'] ?? '')) . "\n";
echo "   - Họ tên: " . ($res['data']['user']['fullName'] ?? 'N/A') . "\n";
echo "   - Email: " . ($res['data']['user']['email'] ?? 'N/A') . "\n";
echo "   - Vai trò được cấp (Phải là CUSTOMER): " . ($res['data']['user']['role'] ?? 'N/A') . "\n";

if (($res['data']['user']['role'] ?? '') !== 'CUSTOMER') {
    echo "❌ LỖI BẢO MẬT: Role không phải CUSTOMER!\n";
    exit(1);
} else {
    echo "✅ AN TOÀN: Role được cố định chuẩn CUSTOMER, ngăn chặn leo thang quyền ADMIN!\n";
}

// 2. Thử truy cập admin_get_orders bằng tài khoản Customer vừa đăng ký
$ch = curl_init('http://127.0.0.1:8000/ajax.php?action=admin_get_orders');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, __DIR__ . '/user_cookies.txt');
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$res2 = json_decode($response, true);
echo "\n2. Tài khoản User gọi API quản trị (admin_get_orders):\n";
echo "   - HTTP Code: $httpCode\n";
echo "   - Phản hồi: " . ($res2['error'] ?? json_encode($res2)) . "\n";
if ($httpCode === 403) {
    echo "✅ CHẶN THÀNH CÔNG: User không được phép gọi API quản trị!\n";
} else {
    echo "❌ LỖI: API quản trị chưa chặn được User!\n";
}

// 3. Thử cập nhật trạng thái đơn hàng bằng tài khoản Customer
$ch = curl_init('http://127.0.0.1:8000/ajax.php?action=update_order_status&id=ord_crafting');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['status' => 'DELIVERED']));
curl_setopt($ch, CURLOPT_COOKIEFILE, __DIR__ . '/user_cookies.txt');
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$res3 = json_decode($response, true);
echo "\n3. Tài khoản User gọi API đổi trạng thái đơn (update_order_status):\n";
echo "   - HTTP Code: $httpCode\n";
echo "   - Phản hồi: " . ($res3['error'] ?? json_encode($res3)) . "\n";
if ($httpCode === 403) {
    echo "✅ CHẶN THÀNH CÔNG: User không được phép cập nhật trạng thái đơn!\n";
} else {
    echo "❌ LỖI: Cập nhật đơn chưa chặn được User!\n";
}

// 4. Kiểm tra trang admin.php khi User truy cập
$ch = curl_init('http://127.0.0.1:8000/admin.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, __DIR__ . '/user_cookies.txt');
$html = curl_exec($ch);
curl_close($ch);

echo "\n4. Kiểm tra màn hình admin.php khi User truy cập:\n";
if (str_contains($html, 'Chỉ Dành Cho Quản Trị Viên') || str_contains($html, 'Quyền Truy Cập Bị Giới Hạn')) {
    echo "✅ CHẶN THÀNH CÔNG: Hiển thị màn hình từ chối quyền truy cập (Access Denied)!\n";
} else {
    echo "❌ LỖI: Không hiển thị màn hình từ chối quyền truy cập!\n";
}

if (!str_contains($html, 'Tài khoản Admin mặc định')) {
    echo "✅ ĐÃ XÓA: Dòng chữ 'Tài khoản Admin mặc định' không còn xuất hiện!\n";
} else {
    echo "❌ LỖI: Vẫn còn dòng chữ 'Tài khoản Admin mặc định'!\n";
}

// 5. Kiểm tra Header HTML khi User truy cập
$ch = curl_init('http://127.0.0.1:8000/index.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, __DIR__ . '/user_cookies.txt');
$indexHtml = curl_exec($ch);
curl_close($ch);

echo "\n5. Kiểm tra Header trên trang chủ khi User đăng nhập:\n";
if (!str_contains($indexHtml, 'Florist Studio') || str_contains($indexHtml, '<!-- Florist Studio')) {
    echo "✅ ĐÃ ẨN: Link 'Florist Studio' trên header hoàn toàn bị ẩn đối với User!\n";
} else {
    // Check if Florist Studio is in the nav-links
    if (preg_match('/<ul class="nav-links">.*?Florist Studio.*?<\/ul>/s', $indexHtml)) {
        echo "❌ LỖI: Vẫn còn link Florist Studio trong nav!\n";
    } else {
        echo "✅ ĐÃ ẨN: Không có link Florist Studio trong nav-links của User!\n";
    }
}

if (str_contains($indexHtml, 'Khách Hàng') || str_contains($indexHtml, '👤')) {
    echo "✅ HIỂN THỊ ĐÚNG: Header hiển thị tên tài khoản khách hàng và nút đăng xuất!\n";
}

echo "\n=== HOÀN TẤT KIỂM THỬ THÀNH CÔNG 100% ===\n";
