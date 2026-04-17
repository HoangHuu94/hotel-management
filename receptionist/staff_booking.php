<?php 
// Bật báo lỗi để dễ debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar.php'; 

// ==========================================
// XỬ LÝ "1 CHẠM": TẠO KHÁCH -> TẠO ĐƠN -> ĐỔI TRẠNG THÁI PHÒNG
// ==========================================
if (isset($_POST['btn_checkin'])) {
    
    // 1. Lấy thông tin khách hàng nhập trực tiếp
    $custName  = $_POST['cust_name'];
    $custPhone = $_POST['cust_phone'];
    $custIDCard= $_POST['cust_idcard'];

    // 2. Lấy thông tin phòng và tiền
    $roomID  = $_POST['room_id'];
    $checkIn = $_POST['checkin'];
    $checkOut= $_POST['checkout'];
    $deposit = $_POST['deposit'] == '' ? 0 : $_POST['deposit']; // 100% tiền phòng

    // BƯỚC A: TỰ ĐỘNG THÊM KHÁCH HÀNG VÀ LẤY ID VỪA TẠO
    $sql_add_cust = "BEGIN 
                        INSERT INTO Customer (FullName, Phone, IDCard) 
                        VALUES (:fname, :phone, :idcard) 
                        RETURNING CustomerID INTO :new_cust_id; 
                     END;";
    $stid_add = oci_parse($conn, $sql_add_cust);
    
    oci_bind_by_name($stid_add, ':fname', $custName);
    oci_bind_by_name($stid_add, ':phone', $custPhone);
    oci_bind_by_name($stid_add, ':idcard', $custIDCard);
    
    // Khai báo biến để hứng ID trả về
    $new_cust_id = 0;
    oci_bind_by_name($stid_add, ':new_cust_id', $new_cust_id, -1, SQLT_INT);
    
    // Chạy lệnh tạo khách
    if (oci_execute($stid_add)) {
        
        // BƯỚC B: TẠO ĐƠN ĐẶT PHÒNG VỚI ID KHÁCH VỪA TẠO
        $sql_book = "BEGIN PKG_HOTEL_LOGIC.sp_CreateBooking(:cust, :room, TO_DATE(:cin, 'YYYY-MM-DD'), TO_DATE(:cout, 'YYYY-MM-DD'), :dep); END;";
        $stid_book = oci_parse($conn, $sql_book);
        
        oci_bind_by_name($stid_book, ':cust', $new_cust_id);
        oci_bind_by_name($stid_book, ':room', $roomID);
        oci_bind_by_name($stid_book, ':cin', $checkIn);
        oci_bind_by_name($stid_book, ':cout', $checkOut);
        oci_bind_by_name($stid_book, ':dep', $deposit);

        if (oci_execute($stid_book)) {
            // BƯỚC C: Ép trạng thái phòng thành Đang ở
            $sql_update_room = "UPDATE Room SET Status = 'OCCUPIED' WHERE RoomID = :rid";
            $stid_update = oci_parse($conn, $sql_update_room);
            oci_bind_by_name($stid_update, ':rid', $roomID);
            oci_execute($stid_update);
            oci_commit($conn); 

            echo "<script>
                    alert('Khách ($custName) đã nhận phòng & thanh toán thành công! Sơ đồ phòng đã được cập nhật.');
                    window.location='index.php'; 
                  </script>";
            exit;
        } else {
            $e = oci_error($stid_book);
            $error_msg = "Lỗi tạo đơn phòng: " . $e['message'];
        }
    } else {
        $e = oci_error($stid_add);
        $error_msg = "Lỗi thêm thông tin khách: " . $e['message'];
    }
}

$selected_room_id = isset($_GET['room_id']) ? $_GET['room_id'] : '';
?>

<div class="main-content" style="margin-left: 260px; background-color: #f1f5f9; min-height: 100vh;">
    <div class="bg-white p-3 shadow-sm d-flex justify-content-between align-items-center px-4 sticky-top">
        <h5 class="fw-bold mb-0 text-dark">
            <a href="index.php" class="text-decoration-none text-muted me-2"><i class="fas fa-arrow-left"></i></a> 
            THỦ TỤC NHẬN KHÁCH TẠI QUẦY (OFFLINE)
        </h5>
    </div>

    <div class="p-4 d-flex justify-content-center">
        <div class="card border-0 shadow-sm rounded-4 w-100 bg-white" style="max-width: 900px;">
            <div class="card-header bg-primary text-white p-4 rounded-top-4 border-0 text-center">
                <h4 class="fw-bold mb-0"><i class="fas fa-bolt me-2 text-warning"></i> LẬP PHIẾU NHẬN PHÒNG NHANH</h4>
                <small class="opacity-75">Dành cho khách vãng lai (Walk-in)</small>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <?php if(isset($error_msg)) echo "<div class='alert alert-danger'>Lỗi: $error_msg</div>"; ?>

                <form action="" method="POST">
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-12 mb-2">
                            <h6 class="fw-bold text-primary mb-3 border-bottom pb-2"><i class="fas fa-user-edit me-2"></i>1. Nhập thông tin Khách hàng</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-muted">Họ và tên <span class="text-danger">*</span></label>
                                    <input type="text" name="cust_name" class="form-control fw-bold" placeholder="Nguyễn Văn A" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-muted">Số điện thoại <span class="text-danger">*</span></label>
                                    <input type="text" name="cust_phone" class="form-control fw-bold" placeholder="090..." required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-muted">CCCD / Passport</label>
                                    <input type="text" name="cust_idcard" class="form-control" placeholder="Tùy chọn">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <h6 class="fw-bold text-primary mb-3 border-bottom pb-2 mt-3"><i class="fas fa-bed me-2"></i>2. Thông tin Lưu trú & Thanh toán</h6>
                            <label class="form-label fw-bold text-secondary small">Chọn Phòng trống:</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-door-open text-success"></i></span>
                                <select name="room_id" id="room_select" class="form-select border-start-0 fw-bold text-dark" required onchange="calculateTotal()">
                                    <option value="" data-price="0">-- Chọn phòng --</option>
                                    <?php
                                    $sql_room = "SELECT r.RoomID, r.RoomName, rt.TypeName, rt.BasePrice 
                                                 FROM Room r 
                                                 JOIN RoomType rt ON r.RoomTypeID = rt.RoomTypeID 
                                                 WHERE r.Status = 'AVAILABLE' ORDER BY r.RoomName";
                                    $stid_room = oci_parse($conn, $sql_room);
                                    oci_execute($stid_room);
                                    while ($r = oci_fetch_array($stid_room, OCI_ASSOC)) {
                                        $selected = ($selected_room_id == $r['ROOMID']) ? 'selected' : '';
                                        $price = number_format($r['BASEPRICE']);
                                        echo "<option value='".$r['ROOMID']."' data-price='".$r['BASEPRICE']."' $selected>Phòng ".$r['ROOMNAME']." (".$r['TYPENAME'].") - Giá: $price đ/đêm</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Nhận phòng (Check-in):</label>
                            <input type="date" name="checkin" id="checkin_date" class="form-control" required value="<?php echo date('Y-m-d'); ?>" readonly style="background-color: #e9ecef;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Trả phòng (Dự kiến):</label>
                            <input type="date" name="checkout" id="checkout_date" class="form-control" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" onchange="calculateTotal()">
                        </div>

                        <div class="col-md-12 mt-4">
                            <div class="p-3 bg-light border rounded-3 border-primary border-start border-4">
                                <label class="form-label fw-bold text-danger mb-1">TỔNG TIỀN PHÒNG CẦN THU (100%):</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-hand-holding-usd text-success"></i></span>
                                    <input type="number" name="deposit" id="total_payment" class="form-control border-start-0 fw-bold text-danger fs-3 bg-white" placeholder="0" value="0" readonly>
                                    <span class="input-group-text bg-white fw-bold">VNĐ</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-3">
                    <button type="button" onclick="window.location.href='dashboard.php';" class="btn btn-light border fw-bold px-4 py-2">
                        <i class="fas fa-times me-1"></i> HỦY BỎ
                    </button>   
                    
                    <button type="submit" name="btn_checkin" class="btn btn-primary fw-bold px-5 py-2 shadow-sm" style="background-color: #004a8c;">
                        <i class="fas fa-check-circle me-2"></i> TẠO ĐƠN & NHẬN PHÒNG
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.form-control:focus, .form-select:focus { box-shadow: none; border-color: #004a8c; }
.input-group-text { color: #6c757d; }
</style>

<script>
function calculateTotal() {
    var roomSelect = document.getElementById("room_select");
    var checkinDate = document.getElementById("checkin_date").value;
    var checkoutDate = document.getElementById("checkout_date").value;
    var paymentInput = document.getElementById("total_payment");

    if (roomSelect.selectedIndex > 0 && checkinDate && checkoutDate) {
        var selectedOption = roomSelect.options[roomSelect.selectedIndex];
        var pricePerNight = parseFloat(selectedOption.getAttribute("data-price"));

        var date1 = new Date(checkinDate);
        var date2 = new Date(checkoutDate);
        var timeDiff = Math.abs(date2.getTime() - date1.getTime());
        var diffDays = Math.ceil(timeDiff / (1000 * 3600 * 24)); 

        if (diffDays <= 0) diffDays = 1; 

        var total = pricePerNight * diffDays;
        paymentInput.value = total;
    } else {
        paymentInput.value = 0;
    }
}

document.addEventListener("DOMContentLoaded", function() {
    calculateTotal();
});
</script>

