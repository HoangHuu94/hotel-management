<?php 
session_start();
require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar_receptionist.php'; 

// Chỉ gọi từ View đã tạo sẵn trong Database
$stid = oci_parse($conn, "SELECT * FROM VW_SERVICE_ROOM_LIST");
oci_execute($stid);
?>

<div class="main-content" style="margin-left: 260px; background-color: #f1f5f9; min-height: 100vh;">
    <div class="p-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h4 class="fw-bold text-dark mb-4"><i class="fas fa-concierge-bell me-2 text-warning"></i> PHỤC VỤ DỊCH VỤ PHÒNG</h4>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr class="small fw-bold text-muted">
                            <th>PHÒNG</th>
                            <th>LOẠI PHÒNG</th>
                            <th>KHÁCH ĐANG Ở</th>
                            <th class="text-center">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $has_guest = false;
                        while ($row = oci_fetch_array($stid, OCI_ASSOC)): 
                            $has_guest = true;
                        ?>
                        <tr>
                            <td><span class="badge bg-danger px-3 py-2 fs-6"><?= $row['ROOMNAME'] ?></span></td>
                            <td><?= $row['TYPENAME'] ?></td>
                            <td class="fw-bold text-primary"><?= $row['FULLNAME'] ?></td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm rounded-pill px-3 fw-bold" 
                                        onclick="openOrderModal('<?= $row['ROOMID'] ?>', '<?= $row['BOOKINGID'] ?>', '<?= $row['ROOMNAME'] ?>')">
                                    <i class="fas fa-plus me-1"></i> Thêm dịch vụ
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; 
                        if (!$has_guest) echo "<tr><td colspan='4' class='text-center p-4 text-muted'>Hiện không có phòng nào đang sử dụng dịch vụ.</td></tr>";
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-warning text-dark border-0 p-4">
                <h5 class="fw-bold mb-0">GỌI MÓN CHO PHÒNG <span id="displayRoomName"></span></h5>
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
                        // Gọi từ View Menu
                        $s_stid = oci_parse($conn, "SELECT * FROM VW_SERVICE_MENU");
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
</script>

<?php include '../includes/footer.php'; ?>