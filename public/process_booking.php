<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Tiếp nhận dữ liệu từ Form booking.php
    $roomID  = $_POST['room_id'];
    $checkIn = $_POST['checkin'];
    $checkOut= $_POST['checkout'];
    $deposit = $_POST['deposit'] == '' ? 0 : $_POST['deposit'];
    $payment_method = $_POST['payment_method'] ?? 'counter';

    // Lấy thông tin khách hàng (Dùng cho trường hợp khách mới)
    $fullName = $_POST['full_name'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $email    = $_POST['email'] ?? '';
    $idCard   = $_POST['id_card'] ?? '';

    // 2. XỬ LÝ CUSTOMER_ID (Tìm hoặc tạo mới nếu chưa có)
    $custID = $_POST['customer_id'] ?? 0;

    if ($custID == 0 && !empty($phone)) {
        $sql_cust = "BEGIN sp_GetOrCreateCustomer(:name, :phone, :idcard, :email, :out_id); END;";
        $stid_cust = oci_parse($conn, $sql_cust);
        oci_bind_by_name($stid_cust, ':name', $fullName);
        oci_bind_by_name($stid_cust, ':phone', $phone);
        oci_bind_by_name($stid_cust, ':idcard', $idCard);
        oci_bind_by_name($stid_cust, ':email', $email);
        oci_bind_by_name($stid_cust, ':out_id', $custID, 32);
        oci_execute($stid_cust);
        oci_free_statement($stid_cust);
    }

    // =========================================================
    // LUỒNG 1: CHỌN MOMO/VNPAY VÀ CHƯA XÁC NHẬN THANH TOÁN
    // =========================================================
    if ($payment_method !== 'counter' && !isset($_POST['confirm_payment'])) {
        
        $gateway_name = ($payment_method === 'vnpay') ? 'VNPay' : 'Ví MoMo';
        $logo_url = ($payment_method === 'vnpay') ? 'https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-VNPAY-QR-1.png' : 'https://business.momo.vn/assets/img/logo_momo.png';
        $color_theme = ($payment_method === 'vnpay') ? '#004a8c' : '#a50064';
        
        $order_code = strtoupper($payment_method) . time();
        $qr_data = urlencode("Thanh toan don hang $order_code, So tien: $deposit VND");
        $qr_image_url = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . $qr_data;

        ?>
        <!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <title>Cổng thanh toán <?php echo $gateway_name; ?></title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        </head>
        <body class="bg-light">
            <div class="container py-5">
                <div class="row justify-content-center">
                    <div class="col-md-5">
                        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                            <div class="p-3 text-center text-white" style="background-color: <?php echo $color_theme; ?>;">
                                <img src="<?php echo $logo_url; ?>" alt="Logo" style="height: 35px; object-fit: contain; filter: brightness(0) invert(1);">
                            </div>
                            <div class="card-body p-4 text-center">
                                <h5 class="fw-bold mb-4">Quét mã để đặt cọc</h5>
                                <div class="bg-white border rounded-4 p-3 mx-auto shadow-sm mb-4" style="width: fit-content;">
                                    <img src="<?php echo $qr_image_url; ?>" alt="QR Code" style="width: 220px; height: 220px;">
                                </div>
                                
                                <div class="bg-light rounded-3 p-3 text-start mb-4 border small">
                                    <div class="d-flex justify-content-between mb-2"><span>Mã đơn:</span> <b><?php echo $order_code; ?></b></div>
                                    <div class="d-flex justify-content-between mb-2"><span>Khách hàng:</span> <b><?php echo $fullName; ?></b></div>
                                    <div class="d-flex justify-content-between pt-2 border-top">
                                        <span>Số tiền:</span> <b class="fs-5" style="color: <?php echo $color_theme; ?>;"><?php echo number_format($deposit); ?> đ</b>
                                    </div>
                                </div>

                                <form method="POST" action="process_booking.php">
                                    <input type="hidden" name="customer_id" value="<?php echo $custID; ?>">
                                    <input type="hidden" name="room_id" value="<?php echo $roomID; ?>">
                                    <input type="hidden" name="checkin" value="<?php echo $checkIn; ?>">
                                    <input type="hidden" name="checkout" value="<?php echo $checkOut; ?>">
                                    <input type="hidden" name="deposit" value="<?php echo $deposit; ?>">
                                    <input type="hidden" name="payment_method" value="<?php echo $payment_method; ?>">
                                    <input type="hidden" name="confirm_payment" value="1">
                                    
                                    <button type="submit" class="btn w-100 py-3 fw-bold text-white rounded-pill shadow-sm" style="background-color: <?php echo $color_theme; ?>;">
                                        XÁC NHẬN ĐÃ CHUYỂN TIỀN
                                    </button>
                                </form>
                                <a href="rooms.php" class="btn btn-link text-muted mt-3 text-decoration-none small">Hủy giao dịch</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit();
    }

    // =========================================================
    // LUỒNG 2: THANH TOÁN TẠI QUẦY HOẶC ĐÃ QUÉT QR XONG
    // =========================================================
    
    // Gọi Procedure PKG_HOTEL_LOGIC để chèn đơn vào Database
    $sql_book = "BEGIN PKG_HOTEL_LOGIC.sp_CreateBooking(:cust, :room, TO_DATE(:cin, 'YYYY-MM-DD'), TO_DATE(:cout, 'YYYY-MM-DD'), :dep); END;";
    $stid_book = oci_parse($conn, $sql_book);
    
    oci_bind_by_name($stid_book, ':cust', $custID);
    oci_bind_by_name($stid_book, ':room', $roomID);
    oci_bind_by_name($stid_book, ':cin', $checkIn);
    oci_bind_by_name($stid_book, ':cout', $checkOut);
    oci_bind_by_name($stid_book, ':dep', $deposit);

    if (oci_execute($stid_book)) {
        $msg = ($payment_method === 'counter') ? "Đặt phòng thành công! Thanh toán tại quầy." : "Thanh toán trực tuyến thành công!";
        echo "<script>alert('$msg'); window.location='rooms.php';</script>";
    } else {
        $e = oci_error($stid_book);
        die("Lỗi đặt phòng: " . $e['message']);
    }
}
?>