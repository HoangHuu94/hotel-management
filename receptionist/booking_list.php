<?php 
require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
// Thay Navbar bằng Sidebar của lễ tân
include 'sidebar.php'; 
?>

<div class="main-content" style="margin-left: 260px; background: #f4f7f6; min-height: 100vh; padding-top: 20px;">
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark"><i class="fas fa-list text-primary me-2"></i> QUẢN LÝ ĐẶT PHÒNG</h2>
            <div class="text-end">
                <span class="badge bg-white text-dark shadow-sm p-2 border">Hệ thống Lễ tân</span>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="py-3 ps-4">Mã Đơn</th>
                            <th>Khách Hàng</th>
                            <th>Phòng</th>
                            <th>Ngày Đến - Đi</th>
                            <th>Trạng Thái</th>
                            <th class="text-center">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Phần gọi Package giữ nguyên như cũ của Huy nhé...
                        $p_cursor = oci_new_cursor($conn);
                        $sql = "BEGIN PKG_HOTEL_LOGIC.sp_GetLatestBookings(:p_cursor); END;";
                        $stid = oci_parse($conn, $sql);
                        oci_bind_by_name($stid, ":p_cursor", $p_cursor, -1, OCI_B_CURSOR);
                        oci_execute($stid);
                        oci_execute($p_cursor);

                        while ($row = oci_fetch_array($p_cursor, OCI_ASSOC)) {
                            $status = $row['STATUS'];
                        ?>
                        <tr>
                            <td class="ps-4 fw-bold text-primary">#<?php echo $row['BOOKINGID']; ?></td>
                            <td><b><?php echo $row['CUSTOMERNAME']; ?></b></td>
                            <td><span class="badge bg-light text-dark border">Phòng <?php echo $row['ROOMNAME']; ?></span></td>
                            <td><?php echo date('d/m/Y', strtotime($row['CHECKINDATE'])); ?></td>
                            <td>
                                <?php 
                                    $badgeClass = 'bg-primary';
                                    if($status == 'CHECKED-IN') $badgeClass = 'bg-info text-dark';
                                    if($status == 'COMPLETED') $badgeClass = 'bg-success';
                                ?>
                                <span class="badge rounded-pill <?php echo $badgeClass; ?>">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($status == 'CONFIRMED'): ?>
                                    <a href="checkin.php?id=<?php echo $row['BOOKINGID']; ?>" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">Check-in</a>
                                <?php elseif ($status == 'CHECKED-IN'): ?>
                                    <a href="checkout.php?id=<?php echo $row['BOOKINGID']; ?>" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm">Thanh toán</a>
                                <?php else: ?>
                                    <span class="text-muted small"><i class="fas fa-check-double"></i> Xong</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>