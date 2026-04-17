<?php 
require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar.php'; 

// 1. Lấy tham số lọc và tìm kiếm từ URL
$floor = $_GET['floor'] ?? 'all';
$search = $_GET['search'] ?? '';

// 2. Xây dựng câu SQL động
$sql = "SELECT * FROM v_BookingManagement WHERE Status = 'CHECKED-IN'";

// Lọc theo tầng (Dựa vào số đầu của tên phòng)
if ($floor !== 'all') {
    $sql .= " AND RoomName LIKE :floor_prefix";
}

// Lọc theo tên khách hoặc số phòng
if (!empty($search)) {
    $sql .= " AND (UPPER(CustomerName) LIKE UPPER(:search) OR RoomName LIKE :search)";
}

$sql .= " ORDER BY RoomName ASC";

$stid = oci_parse($conn, $sql);

// Bind dữ liệu an toàn
if ($floor !== 'all') {
    $fp = $floor . '%';
    oci_bind_by_name($stid, ':floor_prefix', $fp);
}
if (!empty($search)) {
    $s = '%' . $search . '%';
    oci_bind_by_name($stid, ':search', $s);
}

oci_execute($stid);
?>

<div class="main-content" style="margin-left: 260px; background-color: #f1f5f9; min-height: 100vh;">
    <div class="p-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="row align-items-center mb-4 g-3">
                <div class="col-md-4">
                    <h4 class="fw-bold mb-0" style="color: #004a8c;">
                        <i class="fas fa-users me-2"></i> KHÁCH ĐANG LƯU TRÚ
                    </h4>
                </div>
                
                <div class="col-md-4">
                    <form action="" method="GET" class="position-relative">
                        <input type="hidden" name="floor" value="<?php echo $floor; ?>">
                        <input type="text" name="search" class="form-control rounded-pill ps-4 shadow-none border-primary" 
                               placeholder="Tìm tên khách, số phòng..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn position-absolute top-50 end-0 translate-middle-y me-2 text-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <div class="col-md-4 text-md-end">
                    <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                        <a href="?floor=all&search=<?php echo $search; ?>" 
                           class="btn <?php echo $floor == 'all' ? 'btn-primary' : 'btn-outline-primary'; ?> px-3 fw-bold small">Tất cả</a>
                        <a href="?floor=1&search=<?php echo $search; ?>" 
                           class="btn <?php echo $floor == '1' ? 'btn-primary' : 'btn-outline-primary'; ?> px-3 small">Tầng 1</a>
                        <a href="?floor=2&search=<?php echo $search; ?>" 
                           class="btn <?php echo $floor == '2' ? 'btn-primary' : 'btn-outline-primary'; ?> px-3 small">Tầng 2</a>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead style="background-color: #f8fafc;">
                        <tr class="small fw-bold text-muted text-uppercase">
                            <th class="ps-3">Phòng</th>
                            <th>Khách Hàng</th>
                            <th>Ngày Đến</th>
                            <th>Dự Kiến Ở</th>
                            <th>Tiền Cọc</th>
                            <th class="text-center">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $hasGuests = false;
                        while ($row = oci_fetch_array($stid, OCI_ASSOC)) {
                            $hasGuests = true;
                        ?>
                        <tr>
                            <td class="ps-3">
                                <span class="badge bg-danger fs-6 rounded-3 shadow-sm px-3">
                                    P.<?php echo $row['ROOMNAME']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo $row['CUSTOMERNAME']; ?></div>
                                <div class="small text-muted"><i class="fas fa-phone-alt me-1"></i> <?php echo $row['PHONE']; ?></div>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($row['CHECKINDATE'])); ?></td>
                            <td><span class="text-primary fw-bold"><?php echo $row['TOTALNIGHTS']; ?> đêm</span></td>
                            <td><small class="text-muted"><?php echo number_format($row['DEPOSITAMOUNT']); ?> đ</small></td>
                            <td class="text-center">
                                <a href="checkout.php?id=<?php echo $row['BOOKINGID']; ?>" 
                                   class="btn btn-info btn-sm text-white rounded-pill px-3 fw-bold me-1">
                                    HÓA ĐƠN
                                </a>
                                <a href="checkout.php?id=<?php echo $row['BOOKINGID']; ?>" 
                                   class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">
                                    CHECK-OUT
                                </a>
                            </td>
                        </tr>
                        <?php 
                        } 
                        if (!$hasGuests) {
                            echo "<tr><td colspan='6' class='text-center py-5 text-muted'>Không tìm thấy khách nào phù hợp.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
/* CSS xịn của Huy giữ nguyên */
.table { border-collapse: separate; border-spacing: 0 8px; }
.table tr { box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: 0.3s; }
.table tbody tr:hover { transform: scale(1.005); background-color: #fff !important; }
.table td:first-child { border-radius: 12px 0 0 12px; }
.table td:last-child { border-radius: 0 12px 12px 0; }
.form-control:focus { border-color: #004a8c; box-shadow: none; }
</style>

<?php include '../includes/footer.php'; ?>