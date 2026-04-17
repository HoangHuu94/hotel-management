<?php 
require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include '../includes/navbar.php'; 

// 1. Lấy ID loại phòng và giá để tính toán từ Database
$room_type_id = isset($_GET['id']) ? $_GET['id'] : 1; 
$sql_price = "SELECT BasePrice, TypeName FROM RoomType WHERE RoomTypeID = :tid";
$stid_price = oci_parse($conn, $sql_price);
oci_bind_by_name($stid_price, ':tid', $room_type_id);
oci_execute($stid_price);
$room_info = oci_fetch_array($stid_price, OCI_ASSOC);
$base_price = $room_info['BASEPRICE'] ?? 0;
?>

<div class="container py-5" style="min-height: 80vh;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="p-4 text-center text-white" style="background-color: #004a8c;">
                    <h3 class="fw-bold mb-1 text-uppercase" style="letter-spacing: 1px;">Thông Tin Đặt Phòng</h3>
                    <p class="mb-0 opacity-75 small">Hạng phòng: <strong><?php echo $room_info['TYPENAME']; ?></strong> - <?php echo number_format($base_price); ?>đ / đêm</p>
                </div>
                
                <div class="card-body p-4 p-md-5 bg-light">
                    <form action="process_booking.php" method="POST" id="bookingForm">
                        
                        <div class="bg-white p-4 rounded-4 shadow-sm mb-4 border">
                            <label class="form-label fw-bold text-dark mb-3"><i class="fas fa-user-edit text-primary me-2"></i>1. Thông tin khách hàng:</label>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" name="full_name" class="form-control border-secondary-subtle" placeholder="Họ và tên *" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="tel" name="phone" class="form-control border-secondary-subtle" placeholder="Số điện thoại *" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control border-secondary-subtle" placeholder="Địa chỉ Email">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="id_card" class="form-control border-secondary-subtle" placeholder="Số CCCD/Passport *" required>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-4 rounded-4 shadow-sm mb-4 border">
                            <label class="form-label fw-bold text-dark mb-3"><i class="fas fa-bed text-primary me-2"></i>2. Chi tiết lưu trú:</label>
                            <div class="mb-3">
                                <select name="room_id" class="form-select border-secondary" required>
                                    <option value="">-- Chọn một phòng đang trống --</option>
                                    <?php
                                    $sql = "SELECT RoomID, RoomName FROM Room WHERE RoomTypeID = :tid AND Status = 'AVAILABLE'";
                                    $stid = oci_parse($conn, $sql);
                                    oci_bind_by_name($stid, ':tid', $room_type_id);
                                    oci_execute($stid);
                                    while ($r = oci_fetch_array($stid, OCI_ASSOC)) {
                                        echo "<option value='".$r['ROOMID']."'>Phòng ".$r['ROOMNAME']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Ngày nhận phòng:</label>
                                    <input type="date" name="checkin" id="checkin" class="form-control form-control-lg" required min="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Ngày trả phòng:</label>
                                    <input type="date" name="checkout" id="checkout" class="form-control form-control-lg" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-4 rounded-4 shadow-sm mb-4 border border-primary-subtle" style="background-color: #f8fbff !important;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold text-dark"><i class="fas fa-calculator text-primary me-2"></i>3. Tổng tiền dự kiến:</span>
                                <span class="h4 fw-bold text-primary mb-0" id="totalPriceDisplay">0 đ</span>
                            </div>
                            
                            <label class="form-label fw-bold text-dark mb-2">Số tiền đặt cọc (VNĐ):</label>
                            <input type="number" name="deposit" id="depositInput" class="form-control form-control-lg fw-bold text-danger" value="0" min="0" disabled>
                            <div class="form-text mt-2 small">
                                <i class="fas fa-info-circle me-1"></i> <span id="depositHint">Vui lòng chọn ngày để tính tiền phòng trước.</span>
                            </div>
                        </div>

                        <div class="bg-white p-4 rounded-4 shadow-sm mb-5 border">
                            <label class="form-label fw-bold text-dark mb-3"><i class="fas fa-credit-card text-info me-2"></i>4. Phương thức thanh toán:</label>
                            <div class="row g-3">
                                <div class="col-12 col-md-4">
                                    <input type="radio" class="btn-check" name="payment_method" id="pay_counter" value="counter" checked>
                                    <label class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 payment-box" for="pay_counter">
                                        <i class="fas fa-hand-holding-usd fa-2x mb-2"></i>
                                        <span class="fw-bold small text-dark">Tại quầy</span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-4">
                                    <input type="radio" class="btn-check" name="payment_method" id="pay_vnpay" value="vnpay">
                                    <label class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 payment-box" for="pay_vnpay">
                                        <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-VNPAY-QR-1.png" style="height: 35px; width: auto; object-fit: contain;" class="mb-2" alt="VNPay">
                                        <span class="fw-bold small text-dark">VNPay</span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-4">
                                    <input type="radio" class="btn-check" name="payment_method" id="pay_momo" value="momo">
                                    <label class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 payment-box" for="pay_momo">
                                        <img src="https://upload.wikimedia.org/wikipedia/vi/f/fe/MoMo_Logo.png" style="height: 35px; width: auto; object-fit: contain;" class="mb-2" alt="MoMo">
                                        <span class="fw-bold small text-dark">Ví MoMo</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill shadow-lg" style="background-color: #004a8c; border: none;">
                                <i class="fas fa-check-circle me-2"></i> XÁC NHẬN ĐẶT PHÒNG
                            </button>
                            <a href="rooms.php" class="btn btn-link text-muted text-decoration-none fw-bold small text-center">
                                <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách phòng
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Lấy dữ liệu từ PHP sang JS
const basePrice = <?php echo $base_price; ?>;
const checkinInput = document.getElementById('checkin');
const checkoutInput = document.getElementById('checkout');
const totalPriceDisplay = document.getElementById('totalPriceDisplay');
const depositInput = document.getElementById('depositInput');
const depositHint = document.getElementById('depositHint');

function calculateTotal() {
    const d1 = new Date(checkinInput.value);
    const d2 = new Date(checkoutInput.value);
    
    // Nếu cả 2 ngày đều được chọn và ngày trả > ngày nhận
    if (checkinInput.value && checkoutInput.value && d2 > d1) {
        const diffTime = Math.abs(d2 - d1);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
        const total = diffDays * basePrice;
        
        // Hiển thị tổng tiền định dạng VNĐ
        totalPriceDisplay.innerText = new Intl.NumberFormat('vi-VN').format(total) + ' đ';
        
        // Mở khóa ô đặt cọc và giới hạn mức trần
        depositInput.disabled = false;
        depositInput.max = total; 
        depositInput.placeholder = "Nhập tiền cọc (Tối đa " + new Intl.NumberFormat('vi-VN').format(total) + ")";
        depositHint.innerHTML = "Số tiền cọc tối đa cho " + diffDays + " đêm là <strong>" + new Intl.NumberFormat('vi-VN').format(total) + " đ</strong>";
    } else {
        // Reset nếu ngày không hợp lệ
        totalPriceDisplay.innerText = '0 đ';
        depositInput.disabled = true;
        depositInput.value = 0;
        depositHint.innerText = "Vui lòng chọn ngày nhận và trả phòng hợp lệ.";
    }
}

// Lắng nghe sự kiện thay đổi ngày
checkinInput.addEventListener('change', calculateTotal);
checkoutInput.addEventListener('change', calculateTotal);

// Kiểm tra tiền cọc khi người dùng nhập xong
depositInput.addEventListener('change', function() {
    const maxVal = parseInt(this.max);
    const currentVal = parseInt(this.value);

    if (currentVal > maxVal) {
        alert("⚠️ Số tiền đặt cọc không được lớn hơn tổng tiền phòng dự kiến (" + new Intl.NumberFormat('vi-VN').format(maxVal) + " đ)");
        this.value = maxVal; // Tự động kéo về mức tối đa
    }
});
</script>

<style>
.payment-box {
    border: 2px solid #dee2e6 !important;
    border-radius: 12px;
    background-color: #fff;
    transition: all 0.2s ease;
}
.payment-box:hover {
    background-color: #f8f9fa;
    border-color: #004a8c !important;
}
.btn-check:checked + .payment-box {
    border-color: #004a8c !important;
    background-color: #eef5ff;
    box-shadow: 0 0 0 0.25rem rgba(0, 74, 140, 0.1);
}
.form-control:focus {
    border-color: #004a8c;
    box-shadow: 0 0 0 0.25rem rgba(0, 74, 140, 0.1);
}
</style>

<?php include '../includes/footer.php'; ?>