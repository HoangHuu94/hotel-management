<?php 
session_start();
if (!isset($_SESSION['role']) || strtoupper($_SESSION['role']) !== 'ADMIN') {
    header("Location: ../auth/login.php"); exit();
}

require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar_admin.php'; 

// 1. XỬ LÝ THÊM TIN TỨC (CÓ UPLOAD ẢNH)
if (isset($_POST['btn_add_news'])) {
    $img = "default_news.jpg";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = "news_" . time() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/news/" . $img);
    }

    $sql = "BEGIN sp_AddNews(:title, :sum, :cont, :img); END;";
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':title', $_POST['title']);
    oci_bind_by_name($stid, ':sum', $_POST['summary']);
    oci_bind_by_name($stid, ':cont', $_POST['content']);
    oci_bind_by_name($stid, ':img', $img);
    
    if (oci_execute($stid)) {
        echo "<script>alert('Đăng tin thành công!'); window.location='news_mgmt.php';</script>";
    }
}

// 2. XỬ LÝ XÓA
if (isset($_GET['del'])) {
    $sql = "BEGIN sp_DeleteRecord('News', 'NewsID', :id); END;";
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':id', $_GET['del']);
    oci_execute($stid);
    header("Location: news_mgmt.php");
}

// 3. LẤY DANH SÁCH TỪ VIEW
$stid = oci_parse($conn, "SELECT * FROM VW_ADMIN_NEWS");
oci_execute($stid);
?>

<div class="main-content" style="margin-left: 260px; background-color: #f1f5f9; min-height: 100vh;">
    <div class="header-royal d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1 text-navy">TRUYỀN THÔNG & SỰ KIỆN</h4>
            <p class="text-muted small mb-0">Biên tập nội dung khuyến mãi và tin tức khách sạn</p>
        </div>
        <button class="btn btn-navy rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#addNewsModal">
            <i class="fas fa-edit me-2"></i>VIẾT TIN MỚI
        </button>
    </div>

    <div class="p-4 pt-0">
        <div class="row g-4">
            <?php while ($row = oci_fetch_array($stid, OCI_ASSOC)): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 news-card overflow-hidden bg-white">
                    <div class="position-relative">
                        <img src="../assets/uploads/news/<?= $row['IMAGEPATH'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="date-badge"><?= $row['DATESTR'] ?></div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-navy mb-2 text-truncate-2"><?= $row['TITLE'] ?></h5>
                        <p class="small text-muted mb-0 text-truncate-3"><?= $row['SUMMARY'] ?></p>
                    </div>
                    <div class="card-footer bg-white border-0 p-4 pt-0 d-flex justify-content-between align-items-center">
                        <span class="text-warning small fw-bold">ID: #<?= $row['NEWSID'] ?></span>
                        <div class="btn-group shadow-sm rounded-pill overflow-hidden border">
                            <button class="btn btn-white btn-sm px-3"><i class="fas fa-pen text-primary"></i></button>
                            <a href="?del=<?= $row['NEWSID'] ?>" class="btn btn-white btn-sm px-3" onclick="return confirm('Huy chắc chắn muốn gỡ bài viết này?')">
                                <i class="fas fa-trash-alt text-danger"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="addNewsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-2xl rounded-5 overflow-hidden">
            <div class="p-4 bg-navy text-white d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0"><i class="fas fa-pen-nib me-2"></i>BIÊN TẬP NỘI DUNG</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="p-4">
                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label-royal">TIÊU ĐỀ TIN TỨC (*)</label>
                        <input type="text" name="title" class="form-control royal-input" placeholder="Ví dụ: Ưu đãi mùa hè 2026..." required>
                    </div>
                    <div class="col-12">
                        <label class="form-label-royal">TÓM TẮT NGẮN</label>
                        <textarea name="summary" class="form-control royal-input" rows="2" placeholder="Hiển thị ở trang danh sách..." required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label-royal">NỘI DUNG CHI TIẾT</label>
                        <textarea name="content" class="form-control royal-input" rows="6" placeholder="Viết nội dung đầy đủ tại đây..."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label-royal">HÌNH ẢNH MINH HỌA</label>
                        <input type="file" name="image" class="form-control royal-input" accept="image/*" required>
                        <small class="text-muted">Định dạng JPG, PNG, WEBP (Khuyên dùng ảnh ngang 800x500)</small>
                    </div>
                </div>
                <div class="d-flex gap-3 mt-5">
                    <button type="button" class="btn btn-light rounded-pill flex-fill fw-bold py-2" data-bs-dismiss="modal">HỦY BỎ</button>
                    <button type="submit" name="btn_add_news" class="btn btn-navy rounded-pill flex-fill fw-bold py-2 shadow">XUẤT BẢN TIN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* STYLE ĐỘC QUYỀN ROYAL NEWS */
.text-navy { color: #002d55; }
.bg-navy { background: #002d55; }
.btn-navy { background: #002d55; color: #fff; border: none; transition: 0.3s; }
.btn-navy:hover { background: #004080; color: #fff; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,45,85,0.3); }

.header-royal { padding: 40px 30px; }

.news-card { transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); cursor: pointer; }
.news-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.08) !important; }

.date-badge {
    position: absolute; bottom: 15px; right: 15px;
    background: rgba(0, 45, 85, 0.9); color: #fff;
    padding: 5px 15px; border-radius: 50px; font-size: 11px; font-weight: bold;
    backdrop-filter: blur(5px);
}

/* Cắt chữ để card luôn đều nhau */
.text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 3rem; }
.text-truncate-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; height: 3.5rem; }

.royal-input { border-radius: 12px; padding: 12px 15px; border: 2px solid #f1f5f9; background: #f8fafc; }
.royal-input:focus { border-color: #002d55; background: #fff; box-shadow: none; }
.form-label-royal { font-size: 11px; font-weight: 800; color: #94a3b8; letter-spacing: 1px; margin-bottom: 8px; text-uppercase: uppercase; }

.rounded-5 { border-radius: 2rem !important; }
.shadow-2xl { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
</style>

<?php include '../includes/footer.php'; ?>