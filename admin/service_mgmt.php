<?php 
session_start();
// 1. Bảo mật: Chỉ Admin mới được quyền truy cập
if (!isset($_SESSION['role']) || strtoupper($_SESSION['role']) !== 'ADMIN') {
    header("Location: ../auth/login.php?error=unauthorized");
    exit();
}

require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar_admin.php'; 

// 2. XỬ LÝ THÊM DỊCH VỤ MỚI (Gọi Procedure)
if (isset($_POST['btn_add_svc'])) {
    // Đảm bảo Huy đã chạy script tạo Procedure sp_Admin_AddService trong SQL Developer nhé
    $sql = "BEGIN sp_Admin_AddService(:name, :price, :desc); END;";
    $stid = oci_parse($conn, $sql);
    
    oci_bind_by_name($stid, ':name', $_POST['name']);
    oci_bind_by_name($stid, ':price', $_POST['price']);
    oci_bind_by_name($stid, ':desc', $_POST['desc']);
    
    if(oci_execute($stid)) {
        echo "<script>alert('Thêm dịch vụ thành công!'); window.location='service_mgmt.php';</script>";
    } else {
        $e = oci_error($stid);
        echo "<script>alert('Lỗi Oracle: " . addslashes($e['message']) . "');</script>";
    }
    oci_free_statement($stid);
}

// 3. XỬ LÝ XÓA DỊCH VỤ
if (isset($_GET['delete_id'])) {
    $sql_del = "DELETE FROM Service WHERE ServiceID = :id";
    $stid_del = oci_parse($conn, $sql_del);
    oci_bind_by_name($stid_del, ':id', $_GET['delete_id']);
    
    if(oci_execute($stid_del)) {
        header("Location: service_mgmt.php");
    } else {
        $e = oci_error($stid_del);
        echo "<script>alert('Không thể xóa: Dịch vụ này đang được sử dụng!'); window.location='service_mgmt.php';</script>";
    }
    oci_free_statement($stid_del);
}

// 4. LẤY DANH SÁCH DỊCH VỤ CẬP NHẬT
$stid = oci_parse($conn, "SELECT * FROM Service ORDER BY ServiceID DESC");
oci_execute($stid);
?>

<div class="main-content" style="margin-left: 260px; background-color: #f8fafc; min-height: 100vh;">
    <div class="bg-white p-4 shadow-sm d-flex justify-content-between align-items-center px-5 sticky-top">
        <div>
            <h4 class="fw-bold mb-0 text-dark"><i class="fas fa-concierge-bell text-primary me-2"></i> QUẢN LÝ THỰC ĐƠN & DỊCH VỤ</h4>
            <small class="text-muted">Quản lý danh sách sản phẩm, dịch vụ và đơn giá kinh doanh</small>
        </div>
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#addSvcModal">
            <i class="fas fa-plus-circle me-1"></i> THÊM MÓN MỚI
        </button>
    </div>

    <div class="p-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-header bg-white py-3 px-4 border-bottom border-light">
                <h6 class="fw-bold mb-0 text-uppercase small text-muted">Danh mục đang cung cấp</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-muted small fw-bold">
                            <th class="ps-4 py-3">TÊN DỊCH VỤ</th>
                            <th class="py-3">ĐƠN GIÁ</th>
                            <th class="py-3">MÔ TẢ CHI TIẾT</th>
                            <th class="text-center py-3">TRẠNG THÁI</th>
                            <th class="text-center py-3">HÀNH ĐỘNG</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = oci_fetch_array($stid, OCI_ASSOC)): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary-light text-primary rounded-3 p-2 me-3">
                                        <i class="fas fa-utensils"></i>
                                    </div>
                                    <span class="fw-bold text-dark"><?= $row['SERVICENAME'] ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-soft-primary text-primary px-3 py-2 rounded-pill fw-bold" style="font-size: 14px;">
                                    <?= number_format($row['PRICE']) ?> đ
                                </span>
                            </td>
                            <td>
                                <span class="text-muted small italic">
                                    <?= htmlspecialchars($row['DESCRIPTION'] ?? 'Chưa có mô tả') ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success-soft text-success rounded-pill px-3">Đang bán</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-light rounded-circle shadow-sm text-primary p-2" title="Chỉnh sửa">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="javascript:void(0)" onclick="confirmDelete(<?= $row['SERVICEID'] ?>)" 
                                       class="btn btn-sm btn-light rounded-circle shadow-sm text-danger p-2" title="Xóa món">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addSvcModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white p-4 border-0">
                <h5 class="fw-bold mb-0"><i class="fas fa-cart-plus me-2 text-warning"></i>THÊM DỊCH VỤ MỚI</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" class="p-4 bg-white">
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">TÊN DỊCH VỤ / SẢN PHẨM <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-tag text-muted"></i></span>
                        <input type="text" name="name" class="form-control border-0 bg-light rounded-end-3" placeholder="VD: Pepsi, Giặt sấy..." required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">ĐƠN GIÁ (VNĐ) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-dollar-sign text-muted"></i></span>
                        <input type="number" name="price" class="form-control border-0 bg-light rounded-end-3" placeholder="25000" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">MÔ TẢ NGẮN</label>
                    <textarea name="desc" class="form-control border-0 bg-light rounded-3" rows="3" placeholder="Nhập ghi chú..."></textarea>
                </div>
                <div class="d-grid gap-2 mt-4">
                    <button type="submit" name="btn_add_svc" class="btn btn-primary btn-lg rounded-pill fw-bold shadow">
                        XÁC NHẬN THÊM
                    </button>
                    <button type="button" class="btn btn-link text-decoration-none text-muted small" data-bs-dismiss="modal">Đóng</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* CSS Tinh Chỉnh Giao Diện Luxury */
.bg-primary-light { background-color: rgba(13, 110, 253, 0.1); }
.bg-soft-primary { background-color: #eef2ff; }
.bg-success-soft { background-color: #ecfdf5; color: #10b981; }
.btn-primary { background-color: #002d55; border: none; }
.btn-primary:hover { background-color: #004080; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,45,85,0.2); }
.table-hover tbody tr:hover { background-color: #fbfcfe; }
.form-control:focus { background-color: #fff !important; box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1); border: 1px solid #0d6efd !important; }
.input-group-text { border: none; }
</style>

<script>
function confirmDelete(id) {
    if (confirm('Lưu ý: Bạn chắc chắn muốn gỡ bỏ dịch vụ này khỏi hệ thống?')) {
        window.location.href = 'service_mgmt.php?delete_id=' + id;
    }
}
</script>

<?php include '../includes/footer.php'; ?>