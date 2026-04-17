<?php 
// 1. Khởi tạo session và kiểm tra quyền
session_start();
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'RECEPTIONIST' && $_SESSION['role'] !== 'ADMIN')) {
    header("Location: ../auth/login.php?error=unauthorized");
    exit();
}

require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar.php';

// 2. KÉO DỮ LIỆU THẬT
// Tui đã sửa lại Subquery để nó tìm cái Booking "mới nhất" mà chưa kết thúc 
// để tránh việc Huy để trạng thái Booking là 'CONFIRMED' mà phòng đã là 'OCCUPIED'
$sql = "SELECT r.RoomID, r.RoomName, r.Status, rt.TypeName,
        NVL((SELECT b.BookingID 
             FROM Booking b 
             JOIN BookingDetail bd ON b.BookingID = bd.BookingID 
             WHERE bd.RoomID = r.RoomID 
             AND b.Status NOT IN ('CANCELLED', 'COMPLETED') 
             AND ROWNUM = 1), 0) AS BOOKINGID
        FROM Room r 
        JOIN RoomType rt ON r.RoomTypeID = rt.RoomTypeID 
        ORDER BY r.RoomName ASC";

$stid = oci_parse($conn, $sql);
oci_execute($stid);

$rooms = [];
$counts = ['AVAILABLE' => 0, 'OCCUPIED' => 0, 'CLEANING' => 0, 'DIRTY' => 0];

while ($row = oci_fetch_array($stid, OCI_ASSOC)) {
    $rooms[] = $row;
    $status = $row['STATUS'];
    if (isset($counts[$status])) $counts[$status]++;
}
?>

<div class="main-content" style="margin-left: 260px; background-color: #f1f5f9; min-height: 100vh;">
    <div class="bg-white p-3 shadow-sm d-flex justify-content-between align-items-center px-4 sticky-top">
        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-desktop text-primary me-2"></i> SƠ ĐỒ PHÒNG TRỰC TUYẾN</h5>
        <div class="d-flex align-items-center gap-3">
            <a href="staff_booking.php" class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm text-dark btn-sm">
                <i class="fas fa-plus-circle me-1"></i> KHÁCH LẺ
            </a>
            <div class="vr"></div>
            <div class="d-flex align-items-center">
                <div class="text-end me-3">
                    <div class="small fw-bold text-primary" style="line-height: 1;"><i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['full_name']; ?></div>
                    <small class="text-muted" style="font-size: 10px;">Lễ tân đang trực</small>
                </div>
                <a href="../auth/logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold border-0 logout-hover">
                    <i class="fas fa-sign-out-alt"></i> Thoát
                </a>
            </div>
        </div>
    </div>

    <div class="p-4">
        <div class="card border-0 shadow-sm p-3 mb-4 rounded-4 bg-white text-center">
            <div class="d-flex gap-2 flex-wrap justify-content-center fw-bold small" id="room-filters">
                <button class="btn btn-outline-dark filter-btn active rounded-pill px-3" data-filter="all">TẤT CẢ (<?php echo count($rooms); ?>)</button>
                <button class="btn btn-outline-success filter-btn rounded-pill px-3" data-filter="AVAILABLE">TRỐNG (<?php echo $counts['AVAILABLE']; ?>)</button>
                <button class="btn btn-outline-danger filter-btn rounded-pill px-3" data-filter="OCCUPIED">CÓ KHÁCH (<?php echo $counts['OCCUPIED']; ?>)</button>
                <button class="btn btn-outline-warning filter-btn rounded-pill px-3" data-filter="CLEANING">ĐANG DỌN (<?php echo $counts['CLEANING']; ?>)</button>
            </div>
        </div>

        <div class="row g-3" id="room-container">
            <?php
            foreach($rooms as $r) {
                $status = $r['STATUS'];
                $r_id   = $r['ROOMID'];
                $b_id   = $r['BOOKINGID'];
                $r_name = $r['ROOMNAME'];
                $t_name = $r['TYPENAME'];
                
                $link = '#';
                if ($status == 'AVAILABLE') {
                    $color = '#10b981'; $status_text = 'Sẵn sàng';
                    $link = "staff_booking.php?room_id=" . $r_id;
                } elseif ($status == 'OCCUPIED') {
                    $color = '#ef4444'; $status_text = 'Có khách';
                    $link = ($b_id > 0) ? "checkout.php?id=" . $b_id : "#";
                } elseif ($status == 'CLEANING') {
                    $color = '#f59e0b'; $status_text = 'Đang dọn';
                } else {
                    $color = '#64748b'; $status_text = 'Phòng bẩn';
                }
            ?>
            <div class="col-6 col-md-3 col-lg-2 room-card-wrapper" data-status="<?php echo $status; ?>">
                <div class="room-card-rec border-0 shadow-sm rounded-4 overflow-hidden bg-white h-100 d-flex flex-column">
                    <a href="<?php echo $link; ?>" class="text-decoration-none flex-grow-1">
                        <div class="p-2 text-center text-white fw-bold" style="background: <?php echo $color; ?>; font-size: 1.1rem;">
                            <?php echo $r_name; ?>
                        </div>
                        <div class="p-3 text-center">
                            <div class="small fw-bold text-uppercase text-muted" style="font-size: 10px;"><?php echo $t_name; ?></div>
                            <div class="mt-1 fw-bold" style="color: <?php echo $color; ?>; font-size: 13px;">
                                <?php echo $status_text; ?>
                            </div>
                        </div>
                    </a>

                    <?php if ($status == 'OCCUPIED'): ?>
                        <div class="p-2 pt-0">
                            <?php if($b_id > 0): ?>
                                <button onclick="openOrderModal('<?= $r_id ?>', '<?= $b_id ?>', '<?= $r_name ?>')" 
                                        class="btn btn-warning btn-sm w-100 rounded-pill fw-bold shadow-sm" style="font-size: 11px;">
                                    <i class="fas fa-plus-circle me-1"></i> + DỊCH VỤ
                                </button>
                            <?php else: ?>
                                <small class="text-danger d-block text-center" style="font-size: 9px; cursor: help;" title="Vui lòng kiểm tra trạng thái đơn đặt phòng của phòng này trong Database">
                                    <i class="fas fa-exclamation-triangle"></i> Lỗi dữ liệu đơn
                                </small>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-warning text-dark border-0 p-4">
                <h5 class="fw-bold mb-0">GỌI DỊCH VỤ PHÒNG <span id="displayRoomName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="add_service_logic.php" method="POST" class="p-4">
                <input type="hidden" name="room_id" id="modal_room_id">
                <input type="hidden" name="booking_id" id="modal_booking_id">
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">CHỌN DỊCH VỤ / ĐỒ UỐNG</label>
                    <select name="service_id" class="form-select rounded-3 shadow-sm" required>
                        <option value="">-- Chọn trong thực đơn --</option>
                        <?php 
                        $s_stid = oci_parse($conn, "SELECT ServiceID, ServiceName, Price FROM Service ORDER BY ServiceName");
                        oci_execute($s_stid);
                        while ($s = oci_fetch_array($s_stid, OCI_ASSOC)) {
                            echo "<option value='{$s['SERVICEID']}'>{$s['SERVICENAME']} (" . number_format($s['PRICE']) . "đ)</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">SỐ LƯỢNG</label>
                    <input type="number" name="quantity" class="form-control rounded-3" value="1" min="1" required>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" name="btn_order_svc" class="btn btn-warning rounded-pill py-2 fw-bold shadow">XÁC NHẬN GỌI MÓN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openOrderModal(roomId, bookingId, roomName) {
    document.getElementById('modal_room_id').value = roomId;
    document.getElementById('modal_booking_id').value = bookingId;
    document.getElementById('displayRoomName').innerText = roomName;
    var myModal = new bootstrap.Modal(document.getElementById('orderModal'));
    myModal.show();
}

document.addEventListener("DOMContentLoaded", function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const roomCards = document.querySelectorAll('.room-card-wrapper');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const filterValue = this.getAttribute('data-filter');
            roomCards.forEach(card => {
                if (filterValue === 'all' || card.getAttribute('data-status') === filterValue) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>