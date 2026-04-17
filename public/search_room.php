<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("../config/db.php");
include '../includes/header.php'; 
include '../includes/navbar.php'; 

// 1. Lấy ngày từ Form tìm kiếm (Trang chủ gửi qua)
$checkin = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';

// Kiểm tra nếu khách chưa chọn ngày
if (empty($checkin) || empty($checkout)) {
    echo "<div class='container mt-5'><div class='alert alert-warning shadow-sm rounded-4'>";
    echo "Huy ơi, vui lòng quay lại trang chủ chọn đầy đủ ngày nhận và trả phòng nhé!";
    echo "<br><a href='index.php' class='btn btn-primary mt-3 rounded-pill'>Quay lại trang chủ</a>";
    echo "</div></div>";
    include '../includes/footer.php';
    exit;
}

// 2. SQL tìm phòng TRỐNG (Không bị trùng lịch với các đơn đã có)
$sql = "
SELECT r.RoomID, r.RoomName, r.Price, rt.TypeName, rt.RoomTypeID
FROM Room r
JOIN RoomType rt ON r.RoomTypeID = rt.RoomTypeID
WHERE r.Status = 'AVAILABLE'
AND r.RoomID NOT IN (
    SELECT bd.RoomID 
    FROM Booking b
    JOIN BookingDetail bd ON b.BookingID = bd.BookingID
    WHERE b.Status IN ('CONFIRMED', 'CHECKED-IN')
    AND (
        (TO_DATE(:cin, 'YYYY-MM-DD') < b.CheckOutDate) AND 
        (TO_DATE(:cout, 'YYYY-MM-DD') > b.CheckInDate)
    )
)";

$stid = oci_parse($conn, $sql);
oci_bind_by_name($stid, ':cin', $checkin);
oci_bind_by_name($stid, ':cout', $checkout);
oci_execute($stid);
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-uppercase" style="color: #004a8c;">Kết quả tìm kiếm phòng</h2>
        <div class="badge bg-light text-primary border px-3 py-2 fs-6 rounded-pill shadow-sm">
            <i class="fas fa-calendar-alt me-2"></i>
            Từ <?= date('d/m/Y', strtotime($checkin)) ?> đến <?= date('d/m/Y', strtotime($checkout)) ?>
        </div>
    </div>

    <div class="row g-4">
    <?php 
    $found = false;
    while ($row = oci_fetch_array($stid, OCI_ASSOC)) { 
        $found = true;
    ?>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                <img src="../assets/images/room<?php echo $row['ROOMTYPEID']; ?>.jpg" class="card-img-top" style="height: 220px; object-fit: cover;">
                
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h4 class="fw-bold mb-0">Phòng <?= $row['ROOMNAME'] ?></h4>
                        <span class="badge bg-success rounded-pill">Sẵn sàng</span>
                    </div>
                    <p class="text-muted small mb-3"><i class="fas fa-tag me-1"></i> <?= $row['TYPENAME'] ?></p>
                    
                    <h5 class="text-danger fw-bold mb-4">
                        <?= number_format($row['PRICE']) ?> đ <small class="text-muted fw-normal" style="font-size: 0.8rem;">/ đêm</small>
                    </h5>

                    <form action="booking.php" method="GET">
                        <input type="hidden" name="room_id" value="<?= $row['ROOMID'] ?>">
                        <input type="hidden" name="checkin" value="<?= $checkin ?>">
                        <input type="hidden" name="checkout" value="<?= $checkout ?>">
                        
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm py-2">
                            ĐẶT PHÒNG NÀY <i class="fas fa-arrow-right ms-1"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php } 
    if (!$found) {
        echo "<div class='text-center py-5 w-100'>";
        echo "<img src='../assets/images/no-results.png' style='width:150px;' class='mb-4 opacity-50'>";
        echo "<h3 class='text-muted'>Rất tiếc Huy ơi, không còn phòng nào trống trong khoảng thời gian này!</h3>";
        echo "<p>Huy thử chọn ngày khác xem sao nhé.</p>";
        echo "</div>";
    }
    ?>
    </div>
</div>

<style>
.card { transition: transform 0.3s ease, shadow 0.3s ease; }
.card:hover { transform: translateY(-8px); box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important; }
</style>

<?php include '../includes/footer.php'; ?>