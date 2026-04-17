<?php 
session_start();
if (!isset($_SESSION['role']) || strtoupper($_SESSION['role']) !== 'ADMIN') {
    header("Location: ../auth/login.php"); exit();
}

require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar_admin.php'; 

// Logic giữ nguyên nhưng tui bọc lại cho gọn
if (isset($_POST['btn_add'])) {
    $sql = "BEGIN sp_AddEmployee(:name, :phone, :role, :user, :pass); END;";
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':name', $_POST['fullname']);
    oci_bind_by_name($stid, ':phone', $_POST['phone']);
    oci_bind_by_name($stid, ':role', $_POST['role']);
    oci_bind_by_name($stid, ':user', $_POST['username']);
    oci_bind_by_name($stid, ':pass', $_POST['password']);
    if (oci_execute($stid)) {
        echo "<script>alert('Chào mừng thành viên mới!'); window.location='users_mgmt.php';</script>";
    }
}

if (isset($_GET['del'])) {
    $sql = "BEGIN sp_DeleteRecord('Employee', 'EmployeeID', :id); END;";
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':id', $_GET['del']);
    oci_execute($stid);
    header("Location: users_mgmt.php");
}

$stid = oci_parse($conn, "SELECT * FROM VW_ADMIN_EMPLOYEES ORDER BY Role, EmployeeID DESC");
oci_execute($stid);
?>

<div class="main-content" style="margin-left: 260px; background-color: #f0f2f5; min-height: 100vh;">
    <div class="header-royal d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1 text-navy">ĐIỀU HÀNH NHÂN SỰ</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="report.php" class="text-decoration-none">Admin</a></li>
                    <li class="breadcrumb-item active">Nhân viên</li>
                </ol>
            </nav>
        </div>
        <button class="btn btn-navy rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus-circle me-2"></i>THÊM THÀNH VIÊN
        </button>
    </div>

    <div class="p-4 pt-0">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-box bg-primary-soft text-primary"><i class="fas fa-users"></i></div>
                    <div class="ms-3">
                        <div class="small text-muted fw-bold">TỔNG NHÂN VIÊN</div>
                        <h4 class="fw-bold mb-0">12</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card border-start border-4 border-danger">
                    <div class="icon-box bg-danger-soft text-danger"><i class="fas fa-user-shield"></i></div>
                    <div class="ms-3">
                        <div class="small text-muted fw-bold">BAN QUẢN TRỊ</div>
                        <h4 class="fw-bold mb-0">3</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card border-start border-4 border-warning">
                    <div class="icon-box bg-warning-soft text-warning"><i class="fas fa-concierge-bell"></i></div>
                    <div class="ms-3">
                        <div class="small text-muted fw-bold">LỄ TÂN ĐANG TRỰC</div>
                        <h4 class="fw-bold mb-0">9</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-lg-soft rounded-4 overflow-hidden bg-white">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-navy">DANH SÁCH CÁN BỘ NHÂN VIÊN</h5>
                <div class="input-group w-auto">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control bg-light border-0 small" placeholder="Tìm tên nhân viên...">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 custom-table">
                    <thead>
                        <tr>
                            <th class="ps-4">NHÂN VIÊN</th>
                            <th>THÔNG TIN LIÊN HỆ</th>
                            <th>VAI TRÒ</th>
                            <th>TÀI KHOẢN</th>
                            <th class="text-end pe-4">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = oci_fetch_array($stid, OCI_ASSOC)): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-ring me-3">
                                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['FULLNAME']) ?>&background=random&color=fff&size=128" class="rounded-circle" width="45">
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-6"><?= $row['FULLNAME'] ?></div>
                                        <span class="text-muted small">ID: #00<?= $row['EMPLOYEEID'] ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="contact-item mb-1"><i class="fas fa-phone-alt text-muted me-2"></i><?= $row['PHONE'] ?></div>
                                <div class="contact-item"><i class="fas fa-envelope text-muted me-2"></i><span class="small opacity-75">royal@hotel.com</span></div>
                            </td>
                            <td>
                                <?php 
                                    $r = strtoupper($row['ROLE']);
                                    $cls = ($r == 'ADMIN') ? 'badge-royal-red' : 'badge-royal-blue';
                                ?>
                                <span class="badge <?= $cls ?>"><?= $r ?></span>
                            </td>
                            <td>
                                <div class="user-tag"><i class="fas fa-key me-2 text-warning"></i><?= $row['USERNAME'] ?></div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm rounded-pill overflow-hidden border">
                                    <button class="btn btn-white btn-sm px-3"><i class="fas fa-edit text-primary"></i></button>
                                    <a href="?del=<?= $row['EMPLOYEEID'] ?>" class="btn btn-white btn-sm px-3" onclick="return confirm('Huy chắc chắn muốn đình chỉ nhân viên này?')">
                                        <i class="fas fa-trash-alt text-danger"></i>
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

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-2xl rounded-5 overflow-hidden">
            <div class="p-4 bg-navy text-white d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0"><i class="fas fa-user-plus me-2"></i>TÀI KHOẢN MỚI</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" class="p-4">
                <div class="mb-4">
                    <label class="form-label-royal">HỌ VÀ TÊN</label>
                    <input type="text" name="fullname" class="form-control royal-input" placeholder="Nguyễn Văn A" required>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label-royal">ĐIỆN THOẠI</label>
                        <input type="text" name="phone" class="form-control royal-input" placeholder="0707..." required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-royal">VAI TRÒ</label>
                        <select name="role" class="form-select royal-input">
                            <option value="RECEPTIONIST">Lễ tân</option>
                            <option value="ADMIN">Quản trị viên</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label-royal">USERNAME</label>
                    <input type="text" name="username" class="form-control royal-input" placeholder="tên đăng nhập" required>
                </div>
                <div class="mb-5">
                    <label class="form-label-royal">MẬT KHẨU</label>
                    <input type="password" name="password" class="form-control royal-input" placeholder="••••••••" required>
                </div>
                <div class="d-flex gap-3">
                    <button type="button" class="btn btn-light rounded-pill flex-fill fw-bold" data-bs-dismiss="modal">HỦY</button>
                    <button type="submit" name="btn_add" class="btn btn-navy rounded-pill flex-fill fw-bold shadow">XÁC NHẬN TẠO</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* CUSTOM CSS HOÀNG GIA */
.text-navy { color: #002d55; }
.bg-navy { background: #002d55; }
.btn-navy { background: #002d55; color: #fff; border: none; transition: 0.3s; }
.btn-navy:hover { background: #004080; color: #fff; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,45,85,0.3); }

.header-royal { padding: 40px 30px; }

.stat-card {
    background: #fff; padding: 25px; border-radius: 20px;
    display: flex; align-items: center; box-shadow: 0 5px 20px rgba(0,0,0,0.03);
    transition: 0.3s;
}
.stat-card:hover { transform: translateY(-5px); }
.icon-box {
    width: 50px; height: 50px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
}
.bg-primary-soft { background: #eef2ff; }
.bg-danger-soft { background: #fff1f2; }
.bg-warning-soft { background: #fffbeb; }

.custom-table thead th {
    background: #f8fafc; padding: 15px; font-size: 11px;
    letter-spacing: 1px; color: #64748b; border: none;
}
.custom-table tbody td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; }

.avatar-ring {
    padding: 3px; border: 2px solid #e2e8f0; border-radius: 50%;
}

.badge-royal-red { background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; padding: 8px 15px; border-radius: 50px; }
.badge-royal-blue { background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; padding: 8px 15px; border-radius: 50px; }

.user-tag { background: #f8fafc; padding: 5px 12px; border-radius: 8px; font-family: monospace; font-size: 13px; color: #334155; }

.royal-input { border-radius: 12px; padding: 12px 15px; border: 2px solid #f1f5f9; background: #f8fafc; }
.royal-input:focus { background: #fff; border-color: #002d55; box-shadow: none; }
.form-label-royal { font-size: 11px; font-weight: 800; color: #94a3b8; letter-spacing: 1px; margin-bottom: 8px; }

.shadow-lg-soft { box-shadow: 0 20px 50px rgba(0,0,0,0.05) !important; }
</style>

<?php include '../includes/footer.php'; ?>