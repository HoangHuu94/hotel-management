<?php 
session_start();
// 1. Kiểm tra quyền Admin (Bảo mật)
if (!isset($_SESSION['role']) || strtoupper($_SESSION['role']) !== 'ADMIN') {
    header("Location: ../auth/login.php?error=unauthorized");
    exit();
}

require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar_admin.php'; 

// 2. XỬ LÝ THÊM PHÒNG MỚI (GỌI PROCEDURE TRONG SQL)
if (isset($_POST['add_room'])) {
    $r_name = trim($_POST['room_name']);
    $r_type = $_POST['room_type_id'];
    
    $sql_add = "BEGIN sp_AddNewRoom(:name, :type); END;";
    $stid_add = oci_parse($conn, $sql_add);
    oci_bind_by_name($stid_add, ':name', $r_name);
    oci_bind_by_name($stid_add, ':type', $r_type);
    
    if (oci_execute($stid_add)) {
        echo "<script>alert('Thêm phòng $r_name thành công!'); window.location='rooms_mgmt.php';</script>";
    }
}

// 3. XỬ LÝ ĐỔI TRẠNG THÁI PHÒNG NHANH
if (isset($_POST['update_status'])) {
    $r_id = $_POST['room_id'];
    $r_status = $_POST['new_status'];
    $sql_proc = "BEGIN sp_UpdateRoomStatus(:id, :stat); END;";
    $stid_proc = oci_parse($conn, $sql_proc);
    oci_bind_by_name($stid_proc, ':id', $r_id);
    oci_bind_by_name($stid_proc, ':stat', $r_status);
    oci_execute($stid_proc);
}

// 4. LẤY DỮ LIỆU ĐỂ ĐỔ VÀO FORM VÀ BẢNG
// Lấy danh sách loại phòng cho Dropdown trong Modal
$sql_types = "SELECT RoomTypeID, TypeName FROM RoomType ORDER BY TypeName";
$stid_types = oci_parse($conn, $sql_types);
oci_execute($stid_types);
$room_types = [];
while ($row = oci_fetch_array($stid_types, OCI_ASSOC)) { $room_types[] = $row; }

// Lấy danh sách phòng từ View (Huy đã tạo View này chưa?)
$sql = "SELECT * FROM VW_ADMIN_ROOM_LIST ORDER BY RoomName";
$stid = oci_parse($conn, $sql);
oci_execute($stid);
?>

<div class="main-content" style="margin-left: 260px; background-color: #f1f5f9; min-height: 100vh;">
    <div class="bg-white p-3 shadow-sm d-flex justify-content-between align-items-center px-4 sticky-top" style="z-index: 999;">
        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-door-open text-primary me-2"></i> HỆ THỐNG QUẢN LÝ PHÒNG</h5>
        
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#addRoomModal">
            <i class="fas fa-plus-circle me-1"></i> THÊM PHÒNG MỚI
        </button>
    </div>

    <div class="p-4">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="mb-0 fw-bold text-muted text-uppercase" style="font-size: 12px; letter-spacing: 1px;">Danh sách tất cả các phòng</h6>
            </div>
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr class="text-secondary small fw-bold">
                        <th class="px-4 py-3">TÊN PHÒNG</th>
                        <th class="py-3">LOẠI PHÒNG</th>
                        <th class="py-3">GIÁ CƠ BẢN</th>
                        <th class="py-3 text-center">TRẠNG THÁI</th>
                        <th class="py-3 text-end px-4">THAO TÁC NHANH</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = oci_fetch_array($stid, OCI_ASSOC)): ?>
                    <tr>
                        <td class="px-4 py-3 fw-bold text-dark" style="font-size: 1.1rem;">P.<?php echo $row['ROOMNAME']; ?></td>
                        <td class="py-3"><span class="badge bg-light text-dark border fw-normal px-3"><?php echo $row['TYPENAME']; ?></span></td>
                        <td class="py-3 fw-bold text-primary"><?php echo number_format($row['BASEPRICE']); ?> đ</td>
                        <td class="py-3 text-center">
                            <?php 
                                $status = $row['STATUS'];
                                $badge_class = ($status == 'AVAILABLE') ? 'bg-success' : (($status == 'OCCUPIED') ? 'bg-danger' : 'bg-warning text-dark');
                                $status_vn = ($status == 'AVAILABLE') ? 'Sẵn sàng' : (($status == 'OCCUPIED') ? 'Có khách' : 'Bảo trì');
                            ?>
                            <span class="badge <?php echo $badge_class; ?> rounded-pill px-3 py-2 shadow-sm" style="min-width: 90px;">
                                <?php echo $status_vn; ?>
                            </span>
                        </td>
                        <td class="py-3 text-end px-4">
                            <form method="POST" class="d-inline-flex gap-2">
                                <input type="hidden" name="room_id" value="<?php echo $row['ROOMID']; ?>">
                                <select name="new_status" class="form-select form-select-sm rounded-pill" style="width: 130px;" onchange="this.form.submit()">
                                    <option disabled selected>Cập nhật TT...</option>
                                    <option value="AVAILABLE">Sẵn sàng</option>
                                    <option value="CLEANING">Bảo trì</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addRoomModal" tabindex="-1" aria-labelledby="addRoomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold text-dark" id="addRoomModalLabel"><i class="fas fa-plus-circle text-primary me-2"></i>THÀNH VIÊN PHÒNG MỚI</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Tên / Số phòng</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-tag"></i></span>
                            <input type="text" name="room_name" class="form-control border-start-0 py-2" placeholder="Ví dụ: 101, VIP-01..." required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted text-uppercase">Loại phòng nghỉ</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-layer-group"></i></span>
                            <select name="room_type_id" class="form-select border-start-0 py-2" required>
                                <option value="" disabled selected>-- Chọn loại phòng --</option>
                                <?php foreach($room_types as $type): ?>
                                    <option value="<?php echo $type['ROOMTYPEID']; ?>"><?php echo $type['TYPENAME']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold text-muted" data-bs-dismiss="modal">HỦY BỎ</button>
                    <button type="submit" name="add_room" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">LƯU PHÒNG NGAY</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* CSS cho bảng sang trọng */
.table thead th { border-bottom: none; }
.table tbody tr:hover { background-color: #f8fafc; transition: 0.3s; }
.form-select:focus { border-color: #0d6efd; box-shadow: none; }
</style>

<?php include '../includes/footer.php'; ?>