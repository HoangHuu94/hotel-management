<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 
include '../includes/navbar.php'; 

// 1. Lấy ID phòng từ URL
$room_id = $_GET['id'] ?? 1;

// 2. GỌI PROCEDURE (Thay cho câu SELECT cũ để bảo mật và nhanh hơn)
$p_cursor = oci_new_cursor($conn);
$sql = "BEGIN sp_GetRoomTypeDetail(:id, :p_cursor); END;";
$stid = oci_parse($conn, $sql);

oci_bind_by_name($stid, ":id", $room_id);
oci_bind_by_name($stid, ":p_cursor", $p_cursor, -1, OCI_B_CURSOR);

oci_execute($stid);
oci_execute($p_cursor);
$room = oci_fetch_array($p_cursor, OCI_ASSOC);

// 3. Xử lý khi không thấy phòng
if (!$room) {
    echo "<div class='container py-5 text-center'><div class='alert alert-danger shadow rounded-4'>Không tìm thấy thông tin phòng! <a href='rooms.php' class='alert-link'>Quay lại</a></div></div>";
    include '../includes/footer.php';
    exit;
}

// 4. Cấu hình ảnh (Huy có thể đưa đống này vào Database sau này cho Pro)
$room_images = [
    1 => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32',
    2 => 'https://images.unsplash.com/photo-1590490359683-658d3d23f972',
    3 => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a',
    4 => 'https://images.unsplash.com/photo-1591088398332-8a7761a9e844',
];
$img_url = $room_images[$room['ROOMTYPEID']] ?? 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb';
$final_img = $img_url . "?auto=format&fit=crop&w=1200&h=800&q=80";

// Tình trạng phòng
$isAvailable = ($room['AVAILABLECOUNT'] > 0);
$statusText = $isAvailable ? "Còn phòng (" . $room['AVAILABLECOUNT'] . ")" : "Hết phòng";
$statusClass = $isAvailable ? "text-success" : "text-danger";
?>

<section class="py-5 bg-light page-fade-in">
    <div class="container my-4">
        <div class="row bg-white shadow-lg rounded-4 overflow-hidden g-0 border-0">
            
            <div class="col-md-7 position-relative">
                <img src="<?= $final_img ?>" class="img-fluid w-100 h-100 object-fit-cover" style="min-height: 600px;" alt="<?= $room['TYPENAME'] ?>">
                <div class="position-absolute top-0 start-0 p-4">
                    <span class="badge bg-warning text-dark px-3 py-2 fs-6 shadow-sm letter-spacing-1">ROYAL LUXURY</span>
                </div>
            </div>

            <div class="col-md-5 p-5 text-start d-flex flex-column justify-content-center">
                
                <h2 class="fw-bold text-uppercase mb-3 text-navy" style="font-family: 'Playfair Display', serif;"><?= $room['TYPENAME'] ?></h2>
                <p class="text-muted mb-4" style="line-height: 1.8;"><?= $room['DESCRIPTION'] ?></p>

                <div class="mb-4 p-4 bg-light rounded-4 border">
                    <div class="row g-3">
                        <div class="col-6 small"><i class="fas fa-vector-square text-primary me-2"></i> <strong>35m² - 45m²</strong></div>
                        <div class="col-6 small"><i class="fas fa-bed text-primary me-2"></i> <strong>Giường King</strong></div>
                        <div class="col-6 small"><i class="fas fa-users text-primary me-2"></i> Tối đa: <b><?= $room['MAXOCCUPANCY'] ?> khách</b></div>
                        <div class="col-6 small"><i class="fas fa-info-circle text-primary me-2"></i> <strong class="<?= $statusClass ?>"><?= $statusText ?></strong></div>
                    </div>
                </div>

                <div class="price-detail mb-4 border-start border-4 border-primary ps-3 bg-light p-3 rounded-end">
                    <h5 class="mb-1 text-dark small fw-bold">GIÁ NGÀY THƯỜNG</h5>
                    <div class="text-danger fs-3 fw-bold mb-2"><?= number_format($room['BASEPRICE']) ?> đ <span class="text-muted fs-6 fw-normal">/ đêm</span></div>
                    <h6 class="mb-0 text-muted small">Cuối tuần & Lễ: <b class="text-dark"><?= number_format($room['WEEKENDPRICE']) ?> đ</b></h6>
                </div>

                <h6 class="fw-bold mb-3 text-uppercase small" style="letter-spacing: 1px;">Tiện nghi đẳng cấp:</h6>
                <div class="d-flex flex-wrap gap-2 mb-5">
                    <span class="badge bg-white text-dark border p-2 shadow-sm fw-normal"><i class="fas fa-wifi text-primary me-1"></i> High-speed Wifi</span>
                    <span class="badge bg-white text-dark border p-2 shadow-sm fw-normal"><i class="fas fa-snowflake text-primary me-1"></i> Máy lạnh</span>
                    <span class="badge bg-white text-dark border p-2 shadow-sm fw-normal"><i class="fas fa-tv text-primary me-1"></i> Smart TV 4K</span>
                    <span class="badge bg-white text-dark border p-2 shadow-sm fw-normal"><i class="fas fa-bath text-primary me-1"></i> Bồn tắm nằm</span>
                    <span class="badge bg-white text-dark border p-2 shadow-sm fw-normal"><i class="fas fa-coffee text-primary me-1"></i> Mini Bar</span>
                    <span class="badge bg-white text-dark border p-2 shadow-sm fw-normal"><i class="fas fa-wind text-primary me-1"></i> Máy sấy</span>
                </div>

                <?php if ($isAvailable): ?>
                    <a href="booking.php?id=<?= $room['ROOMTYPEID'] ?>" class="btn btn-navy w-100 py-3 fw-bold fs-5 shadow rounded-pill">
                        ĐẶT PHÒNG NGAY <i class="fas fa-calendar-check ms-2"></i>
                    </a>
                <?php else: ?>
                    <button class="btn btn-secondary w-100 py-3 fw-bold fs-5 shadow rounded-pill" disabled>HIỆN ĐANG HẾT PHÒNG</button>
                <?php endif; ?>

            </div>
            
        </div>
    </div>
</section>

<style>
.text-navy { color: #002d55; }
.btn-navy { background-color: #002d55; color: white; border: none; transition: 0.3s; }
.btn-navy:hover { background-color: #004080; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,45,85,0.2); }
.page-fade-in { animation: fadeIn 0.6s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
.letter-spacing-1 { letter-spacing: 1px; }
</style>

<?php include '../includes/footer.php'; ?>