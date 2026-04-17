<?php 
session_start();
// Bảo mật Admin
if (!isset($_SESSION['role']) || strtoupper($_SESSION['role']) !== 'ADMIN') {
    header("Location: ../auth/login.php"); exit();
}

require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar_admin.php'; 

// --- 1. XỬ LÝ XÓA ---
if (isset($_GET['del'])) {
    $sql_del = "BEGIN sp_DeleteRecord('Gallery', 'GalleryID', :id); END;";
    $stid_del = oci_parse($conn, $sql_del);
    oci_bind_by_name($stid_del, ':id', $_GET['del']);
    if(oci_execute($stid_del)) {
        echo "<script>alert('Đã xóa ảnh!'); window.location='gallery_mgmt.php';</script>";
    }
}

// --- 2. XỬ LÝ THÊM MỚI ---
if (isset($_POST['btn_add_gallery'])) {
    $img = "default.jpg";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = "gl_" . time() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/gallery/" . $img);
    }
    $sql = "BEGIN sp_AddGallery(:title, :cat, :desc, :img); END;";
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':title', $_POST['title']);
    oci_bind_by_name($stid, ':cat', $_POST['category']);
    oci_bind_by_name($stid, ':desc', $_POST['description']);
    oci_bind_by_name($stid, ':img', $img);
    oci_execute($stid);
    header("Location: gallery_mgmt.php");
}

// --- 3. XỬ LÝ CẬP NHẬT ---
if (isset($_POST['btn_edit_gallery'])) {
    $img = $_POST['old_image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = "gl_" . time() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/gallery/" . $img);
    }
    $sql = "BEGIN sp_UpdateGallery(:id, :title, :cat, :desc, :img); END;";
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':id', $_POST['gallery_id']);
    oci_bind_by_name($stid, ':title', $_POST['title']);
    oci_bind_by_name($stid, ':cat', $_POST['category']);
    oci_bind_by_name($stid, ':desc', $_POST['description']);
    oci_bind_by_name($stid, ':img', $img);
    if(oci_execute($stid)) {
        echo "<script>alert('Cập nhật thành công!'); window.location='gallery_mgmt.php';</script>";
    }
}

// Lấy danh sách từ View
$stid = oci_parse($conn, "SELECT * FROM VW_ADMIN_GALLERY");
oci_execute($stid);
?>

<div class="main-content" style="margin-left: 260px; background-color: #f1f5f9; min-height: 100vh;">
    <div class="p-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0 text-navy"><i class="fas fa-images me-2"></i>QUẢN LÝ ALBUM HÌNH ẢNH</h4>
                <button class="btn btn-info rounded-pill px-4 fw-bold text-white shadow" data-bs-toggle="modal" data-bs-target="#addGalleryModal">
                    <i class="fas fa-plus me-2"></i> THÊM HÌNH ẢNH
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr class="small fw-bold text-muted text-uppercase">
                            <th class="ps-3">Thumbnail</th>
                            <th>Tiêu đề & Mô tả</th>
                            <th>Thể Loại</th>
                            <th>Ngày Upload</th>
                            <th class="text-center">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = oci_fetch_array($stid, OCI_ASSOC)): ?>
                        <tr>
                            <td class="ps-3 py-3">
                                <img src="../assets/uploads/gallery/<?= $row['IMAGEPATH'] ?>" 
                                     class="rounded shadow-sm border preview-trigger" 
                                     width="100" height="70" style="object-fit: cover; cursor: pointer;"
                                     onclick="previewImage(this.src)">
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= $row['TITLE'] ?></div>
                                <div class="small text-muted text-truncate" style="max-width: 250px;"><?= $row['DESCRIPTION'] ?></div>
                            </td>
                            <td><span class="badge bg-light text-info border"><?= $row['CATEGORY'] ?></span></td>
                            <td class="small text-muted"><?= $row['DATESTR'] ?></td>
                            <td class="text-center">
                                <button class="btn btn-outline-primary btn-sm rounded-circle me-1" 
                                        onclick='openEditGallery(<?= json_encode($row, JSON_HEX_APOS) ?>)'>
                                    <i class="fas fa-pen"></i>
                                </button>
                                <a href="?del=<?= $row['GALLERYID'] ?>" class="btn btn-outline-danger btn-sm rounded-circle" 
                                   onclick="return confirm('Huy chắc chắn muốn xóa ảnh này?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addGalleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-info text-white border-0 p-4">
                <h5 class="fw-bold mb-0">THÊM ẢNH VÀO ALBUM</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="p-4">
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">TIÊU ĐỀ ẢNH</label>
                    <input type="text" name="title" class="form-control rounded-3" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">THỂ LOẠI</label>
                    <select name="category" class="form-select rounded-3">
                        <option>Không gian</option>
                        <option>Phòng nghỉ</option>
                        <option>Tiện ích</option>
                        <option>Sự kiện</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">MÔ TẢ NGẮN</label>
                    <textarea name="description" class="form-control rounded-3" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">CHỌN FILE ẢNH</label>
                    <input type="file" name="image" class="form-control rounded-3" accept="image/*" required>
                </div>
                <button type="submit" name="btn_add_gallery" class="btn btn-info w-100 rounded-pill text-white fw-bold py-2 shadow-sm mt-3">TẢI LÊN NGAY</button>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editGalleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0 p-4">
                <h5 class="fw-bold mb-0">CHỈNH SỬA THÔNG TIN</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="p-4">
                <input type="hidden" name="gallery_id" id="edit_gl_id">
                <input type="hidden" name="old_image" id="edit_gl_old_img">
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">TIÊU ĐỀ</label>
                    <input type="text" name="title" id="edit_gl_title" class="form-control rounded-3" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">THỂ LOẠI</label>
                    <input type="text" name="category" id="edit_gl_cat" class="form-control rounded-3">
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">MÔ TẢ</label>
                    <textarea name="description" id="edit_gl_desc" class="form-control rounded-3" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">THAY ĐỔI ẢNH (Bỏ trống nếu giữ cũ)</label>
                    <input type="file" name="image" class="form-control rounded-3">
                </div>
                <button type="submit" name="btn_edit_gallery" class="btn btn-primary w-100 rounded-pill fw-bold py-2 shadow-sm mt-2">LƯU THAY ĐỔI</button>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0 text-center">
            <img id="fullSizeImage" src="" class="img-fluid rounded shadow-lg border border-5 border-white">
        </div>
    </div>
</div>

<script>
function previewImage(src) {
    document.getElementById('fullSizeImage').src = src;
    var previewModal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
    previewModal.show();
}

function openEditGallery(data) {
    document.getElementById('edit_gl_id').value = data.GALLERYID;
    document.getElementById('edit_gl_old_img').value = data.IMAGEPATH;
    document.getElementById('edit_gl_title').value = data.TITLE;
    document.getElementById('edit_gl_cat').value = data.CATEGORY;
    document.getElementById('edit_gl_desc').value = data.DESCRIPTION || '';
    
    var editModal = new bootstrap.Modal(document.getElementById('editGalleryModal'));
    editModal.show();
}
</script>

<style>
.text-navy { color: #002d55; }
.preview-trigger:hover { transform: scale(1.05); transition: 0.3s; }
</style>

<?php include '../includes/footer.php'; ?>