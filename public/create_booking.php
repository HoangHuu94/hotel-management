<?php
// 1. Bật hiển thị lỗi để Huy dễ theo dõi nếu có vấn đề phát sinh
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Kết nối Database (Huy kiểm tra đường dẫn file db.php cho đúng nhé)
require_once("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 3. Nhận dữ liệu từ Form của trang search_room.php
    $room_id = $_POST['room_id'] ?? 0;
    $checkin = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';
    
    // Mặc định khách hàng là Nguyễn Hoàng Hữu (ID = 1) 
    // Sau này Huy làm trang Login thì thay bằng $_SESSION['customer_id']
    $customer_id = 1; 
    $deposit = 0; 

    // Kiểm tra dữ liệu đầu vào
    if ($room_id > 0 && !empty($checkin) && !empty($checkout)) {
        
        // 4. Chuẩn bị câu lệnh gọi Package Oracle (Đã xóa chữ 'civilization' thừa)
        $sql = "BEGIN 
                    PKG_HOTEL_LOGIC.sp_CreateBooking(
                        :cust_id, 
                        :room_id, 
                        TO_DATE(:cin, 'YYYY-MM-DD'), 
                        TO_DATE(:cout, 'YYYY-MM-DD'), 
                        :dep
                    ); 
                END;";
        
        $stid = oci_parse($conn, $sql);
        
        // 5. Bind các biến an toàn để tránh SQL Injection
        oci_bind_by_name($stid, ':cust_id', $customer_id);
        oci_bind_by_name($stid, ':room_id', $room_id);
        oci_bind_by_name($stid, ':cin', $checkin);
        oci_bind_by_name($stid, ':cout', $checkout);
        oci_bind_by_name($stid, ':dep', $deposit);

        // 6. Thực thi
        if (oci_execute($stid)) {
            // THÀNH CÔNG: Hiện thông báo và đẩy khách về lại trang chủ
            echo "<script>
                alert('Chúc mừng! Bạn đã đặt phòng thành công tại Loyal Hotel.');
                window.location.href = 'index.php'; 
            </script>";
        } else {
            // THẤT BẠI: Hiện lỗi từ Oracle
            $e = oci_error($stid);
            echo "<div style='color:red; padding:20px; border:1px solid red;'>";
            echo "<h4>Lỗi hệ thống Oracle:</h4> " . $e['message'];
            echo "<br><br><a href='javascript:history.back()'>Quay lại thử lại</a>";
            echo "</div>";
        }
    } else {
        echo "<script>alert('Dữ liệu không hợp lệ. Vui lòng thử lại!'); window.history.back();</script>";
    }
} else {
    // Nếu khách cố tình truy cập trực tiếp file này mà không qua Form
    header("Location: index.php");
    exit;
}
?>