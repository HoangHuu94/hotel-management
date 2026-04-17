<?php
// 1. Khởi tạo session và kiểm tra quyền truy cập
session_start();

// Chỉ cho phép Lễ tân hoặc Admin thực hiện nạp dịch vụ
if (!isset($_SESSION['role']) || !in_array(strtoupper($_SESSION['role']), ['ADMIN', 'RECEPTIONIST'])) {
    die("Bạn không có quyền thực hiện thao tác này!");
}

// 2. Kết nối Database
require_once __DIR__ . '/../config/db.php';

// 3. Xử lý khi nhận dữ liệu từ Form Modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_order_svc'])) {
    
    // Nhận dữ liệu từ form (Sử dụng các hidden input từ dashboard.php)
    $booking_id = $_POST['booking_id'];
    $service_id = $_POST['service_id'];
    $quantity   = $_POST['quantity'];
    $room_id    = $_POST['room_id']; // Dùng để quay lại đúng trang nếu cần

    // Kiểm tra tính hợp lệ của dữ liệu
    if (empty($booking_id) || empty($service_id) || $quantity <= 0) {
        echo "<script>alert('Vui lòng chọn dịch vụ và nhập số lượng hợp lệ!'); window.history.back();</script>";
        exit();
    }

    // 4. Chuẩn bị câu lệnh gọi Procedure trong Oracle
    // Đã xóa bỏ đoạn "Standard Double" gây lỗi ORA-06550
    $sql = "BEGIN sp_Receptionist_Order(:bid, :sid, :qty); END;";
    
    $stid = oci_parse($conn, $sql);

    // Bind (ràng buộc) các biến PHP vào câu lệnh SQL
    oci_bind_by_name($stid, ':bid', $booking_id);
    oci_bind_by_name($stid, ':sid', $service_id);
    oci_bind_by_name($stid, ':qty', $quantity);

    // 5. Thực thi câu lệnh
    if (oci_execute($stid)) {
        // Thành công: Thông báo và quay lại trang Sơ đồ phòng
        echo "<script>
                alert('Thành công: Đã nạp dịch vụ vào hóa đơn!');
                window.location.href = 'dashboard.php'; 
              </script>";
    } else {
        // Thất bại: Lấy lỗi từ Oracle và hiển thị
        $e = oci_error($stid);
        $error_msg = addslashes($e['message']);
        echo "<script>
                alert('Lỗi Oracle: $error_msg'); 
                window.history.back();
              </script>";
    }

    // 6. Giải phóng tài nguyên
    oci_free_statement($stid);
    oci_close($conn);

} else {
    // Nếu khách truy cập trực tiếp file này mà không qua Form
    header("Location: dashboard.php");
    exit();
}
?>