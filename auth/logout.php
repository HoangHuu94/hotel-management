<?php
// 1. Phải khởi tạo session thì mới xóa nó được
session_start();

// 2. Xóa sạch các biến session
session_unset();

// 3. Hủy bỏ session hoàn toàn
session_destroy();

// 4. Xóa luôn cookie session trên trình duyệt (cho chắc cú)
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-3600, '/');
}

// 5. Đá về trang chủ của khách hàng (hoặc trang login tùy Huy)
header("Location: ../public/index.php");
exit();
?>