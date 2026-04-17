<?php 
require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include '../includes/navbar.php'; 

// Mảng ảnh Unsplash tương ứng với từng loại phòng để nhìn cho đa dạng
// Nếu Huy có nhiều hơn 4 loại phòng, nó sẽ tự lấy ảnh mặc định ở cuối
$room_images = [
    1 => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32', // Deluxe Room
    2 => 'https://images.unsplash.com/photo-1590490359683-658d3d23f972', // Suite Room
    3 => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a', // Premium Room
    4 => 'https://images.unsplash.com/photo-1591088398332-8a7761a9e844', // Family Room
];
$default_img = 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb';
?>

<section class="py-5 bg-white">
    <div class="container text-center">
        <h2 class="hotel-title-blue mb-2 text-uppercase" style="color: #004a8c; font-weight: bold; font-family: 'Playfair Display', serif; font-size: 2.8rem;">Hệ Thống Phòng Nghỉ</h2>
        <div class="decorative-divider mb-5" style="width: 150px; height: 20px; background: url('https://caolanhhotel.com/images/title-decoration.png') no-repeat center; background-size: contain; margin: 0 auto;"></div>

        <div class="row mt-4">
            <?php
            // Truy vấn lấy dữ liệu từ View và Function (Đúng yêu cầu của Huy)
            $sql = "SELECT v.*, fn_GetWeekendPrice(v.BasePrice) as WeekendPrice 
                    FROM v_RoomTypeStatus v 
                    ORDER BY v.RoomTypeID ASC";
            
            $stid = oci_parse($conn, $sql);
            oci_execute($stid);

            while ($row = oci_fetch_array($stid, OCI_ASSOC)) {
                $isAvailable = ($row['AVAILABLECOUNT'] > 0);
                $statusText = $isAvailable ? "Còn phòng (" . $row['AVAILABLECOUNT'] . ")" : "Hết phòng";
                $statusClass = $isAvailable ? "badge bg-success" : "badge bg-danger";
                
                // Lấy ảnh tương ứng hoặc ảnh mặc định
                $img_url = isset($room_images[$row['ROOMTYPEID']]) ? $room_images[$row['ROOMTYPEID']] : $default_img;
                // Ép kích thước ảnh về 1000x650 để tăm tắp
                $final_img = $img_url . "?auto=format&fit=crop&w=1000&h=650&q=80";
            ?>
            <div class="col-md-12 mb-5">
                <div class="room-card-wide row g-0 shadow-lg border rounded-4 overflow-hidden transition-all">
                    <div class="col-md-7 position-relative">
                        <img src="<?php echo $final_img; ?>" class="img-fluid w-100 h-100 room-img-zoom" style="object-fit: cover; min-height: 400px;">
                        
                        <div class="position-absolute top-0 start-0 p-4 w-100" style="background: linear-gradient(rgba(0,0,0,0.6), transparent);">
                            <h3 class="text-white fw-bold mb-0 text-uppercase" style="letter-spacing: 2px;"><?php echo $row['TYPENAME']; ?></h3>
                        </div>
                        
                        <div class="position-absolute bottom-0 start-0 p-3 w-100 text-white" style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                            <span class="<?php echo $statusClass; ?> px-3 py-2 me-2">
                                <i class="fas fa-door-open me-1"></i> <?php echo $statusText; ?>
                            </span>
                            <span class="badge bg-dark border-white border px-3 py-2">
                                <i class="fas fa-users me-1"></i> Tối đa: <?php echo $row['MAXOCCUPANCY']; ?> khách
                            </span>
                        </div>

                        <div class="price-diagonal-badge shadow-lg">
                            <div class="small opacity-75">Giá từ:</div>
                            <div class="fw-bold"><?php echo number_format($row['BASEPRICE']); ?> đ</div>
                            <div class="small fw-normal" style="font-size: 0.7rem;">(Cuối tuần: <?php echo number_format($row['WEEKENDPRICE']); ?> đ)</div>
                        </div>
                    </div>

                    <div class="col-md-5 p-5 text-start d-flex flex-column justify-content-center bg-white">
                        <h4 class="fw-bold mb-3 text-primary text-uppercase"><?php echo $row['TYPENAME']; ?></h4>
                        <p class="text-muted mb-4" style="line-height: 1.8;">
                            <?php echo $row['DESCRIPTION']; ?>
                        </p>
                        
                        <h6 class="fw-bold mb-3 text-dark" style="font-size: 0.85rem; letter-spacing: 1px;">TIỆN NGHI CAO CẤP:</h6>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <span class="amenity-item"><i class="fas fa-wifi"></i> Free Wifi</span>
                            <span class="amenity-item"><i class="fas fa-snowflake"></i> Máy lạnh</span>
                            <span class="amenity-item"><i class="fas fa-tv"></i> Smart TV</span>
                            <span class="amenity-item"><i class="fas fa-coffee"></i> Mini Bar</span>
                            <span class="amenity-item"><i class="fas fa-broom"></i> Daily Service</span>
                        </div>
                        
                        <div class="d-flex gap-3 mt-4">
                            <?php if ($isAvailable): ?>
                                <a href="booking.php?id=<?php echo $row['ROOMTYPEID']; ?>" class="btn btn-primary px-5 py-3 fw-bold rounded-pill shadow-sm flex-grow-1">
                                    <i class="fas fa-calendar-check me-2"></i> ĐẶT PHÒNG
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary px-5 py-3 fw-bold rounded-pill flex-grow-1" disabled>TẠM HẾT PHÒNG</button>
                            <?php endif; ?>
                            <a href="room_detail.php?id=<?php echo $row['ROOMTYPEID']; ?>" class="btn btn-outline-primary px-4 py-3 fw-bold rounded-pill">
                                <i class="fas fa-info-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<style>
/* CSS Royal Style cho Rooms - Đã gọt sạch hiệu ứng zoom */
.room-card-wide { transition: all 0.4s ease; border: none !important; }
.room-card-wide:hover { 
    transform: translateY(-5px); /* Chỉ nhấc lên nhè nhẹ cho thanh lịch */
    box-shadow: 0 1.5rem 3rem rgba(0,0,0,0.12) !important; 
}

/* Đã xóa hoàn toàn .room-img-zoom và transform: scale(1.05) ở đây */

.price-diagonal-badge {
    position: absolute;
    top: 20px;
    right: -10px;
    background: #ffc107;
    color: #000;
    padding: 10px 25px;
    font-weight: bold;
    transform: rotate(2deg);
    border-radius: 5px;
    z-index: 10;
}

.amenity-item {
    background: #f8f9fa;
    color: #555;
    padding: 6px 15px;
    border-radius: 50px;
    font-size: 0.8rem;
    border: 1px solid #eee;
}

.amenity-item i { color: #004a8c; margin-right: 5px; }

.btn-primary { background-color: #004a8c; border: none; transition: 0.3s; }
.btn-primary:hover { background-color: #002d55; transform: scale(1.02); }

.transition-all { transition: all 0.3s ease; }
</style>

<?php include '../includes/footer.php'; ?>