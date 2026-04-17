<?php 
require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar.php'; 

// 1. Lấy ID từ URL (Vd: checkin.php?id=101)
$booking_id = $_GET['id'] ?? 0;

// 2. Truy vấn lấy thông tin khách hàng từ View đã tạo
$sql = "SELECT * FROM v_BookingManagement WHERE BookingID = :bid";
$stid = oci_parse($conn, $sql);
oci_bind_by_name($stid, ':bid', $booking_id);
oci_execute($stid);
$data = oci_fetch_array($stid, OCI_ASSOC);

// Nếu không tìm thấy đơn này thì quay về danh sách
if (!$data) {
    header("Location: booking_list.php");
    exit();
}

// 3. Xử lý khi nhấn nút XÁC NHẬN
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql_checkin = "BEGIN PKG_HOTEL_LOGIC.sp_CheckIn(:bid); END;";
    $stid_checkin = oci_parse($conn, $sql_checkin);
    oci_bind_by_name($stid_checkin, ':bid', $booking_id);
    
    if (oci_execute($stid_checkin)) {
        echo "<script>alert('Làm thủ tục nhận phòng thành công!'); window.location='booking_list.php';</script>";
    }
}
?>

<div class="main-content" style="margin-left: 260px; background-color: #f1f5f9; min-height: 100vh;">
    <div class="p-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h4 class="fw-bold mb-4" style="color: #004a8c;">
                <i class="fas fa-user-check me-2"></i> LÀM THỦ TỤC NHẬN PHÒNG (Mã đơn: #<?php echo $booking_id; ?>)
            </h4>
            <hr>
            
            <form action="" method="POST">
                <div class="row">
                    <div class="col-lg-7 border-end pe-lg-4">
                        <h6 class="fw-bold text-muted mb-3">1. THÔNG TIN KHÁCH HÀNG</h6>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Họ tên khách hàng</label>
                                <input type="text" class="form-control rounded-pill px-3 bg-light" value="<?php echo $data['CUSTOMERNAME']; ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Số điện thoại</label>
                                <input type="text" class="form-control rounded-pill px-3 bg-light" value="<?php echo $data['PHONE']; ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Trạng thái đơn</label>
                                <input type="text" class="form-control rounded-pill px-3 bg-light" value="<?php echo $data['STATUS']; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5 ps-lg-4 mt-4 mt-lg-0">
                        <h6 class="fw-bold text-muted mb-3">2. CHI TIẾT LƯU TRÚ</h6>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Phòng nhận</label>
                                <input type="text" class="form-control rounded-pill px-3 bg-light" value="Phòng <?php echo $data['ROOMNAME']; ?> (<?php echo $data['TYPENAME']; ?>)" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Ngày nhận phòng</label>
                                <input type="text" class="form-control rounded-pill px-3 bg-light" value="<?php echo date('d/m/Y', strtotime($data['CHECKINDATE'])); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Ngày trả (Dự kiến)</label>
                                <input type="text" class="form-control rounded-pill px-3 bg-light" value="<?php echo date('d/m/Y', strtotime($data['CHECKOUTDATE'])); ?>" readonly>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Tiền đã cọc (VNĐ)</label>
                                <input type="text" class="form-control rounded-pill px-3 bg-light" value="<?php echo number_format($data['DEPOSITAMOUNT']); ?> VNĐ" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 text-end">
                    <a href="booking_list.php" class="btn btn-light rounded-pill px-4 me-2 fw-bold">QUAY LẠI</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow">
                        XÁC NHẬN NHẬN PHÒNG <i class="fas fa-check-circle ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>