<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 
include '../includes/navbar.php'; 
?>

<section class="hero-section">
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <img src="../assets/images/logo_caolanh.png" alt="Logo" class="mb-4" width="150" style="filter: brightness(0) invert(1);">
                    <h1 class="hero-title" style="font-family: 'Playfair Display', serif;">ROYAL HOTEL<br>& RESORT</h1>
                    <p class="hero-subtitle mt-4">Nâng tầm trải nghiệm nghỉ dưỡng của bạn với tiêu chí<br>
                    "Tận tâm - Đẳng cấp - Chuyên nghiệp".</p>
                    <a href="#room-system" class="btn btn-warning btn-lg rounded-pill px-5 py-3 mt-4 fw-bold shadow-lg text-dark">KHÁM PHÁ NGAY</a>
                </div>
            </div>
            <div class="col-lg-6 position-relative d-none d-lg-block">
                <div class="collage-container">
                    <div class="circle-img img-1 shadow-lg" style="background-image: url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="circle-img img-2 shadow-lg" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="circle-img img-3 shadow-lg" style="background-image: url('https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=800&q=80');"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="booking-bar shadow-lg rounded-pill p-4 bg-white">
        <form action="search_room.php" method="POST" class="row align-items-center text-center g-0">
            <div class="col-md-3 border-end">
                <label class="small fw-bold text-muted d-block text-uppercase">Ngày đến</label>
                <input type="date" name="checkin" class="form-control border-0 text-center fw-bold fs-5" required>
            </div>
            <div class="col-md-3 border-end">
                <label class="small fw-bold text-muted d-block text-uppercase">Ngày đi</label>
                <input type="date" name="checkout" class="form-control border-0 text-center fw-bold fs-5" required>
            </div>
            <div class="col-md-3 border-end">
                <label class="small fw-bold text-muted d-block text-uppercase">Loại phòng</label>
                <select name="type" class="form-select border-0 text-center fw-bold fs-5">
                    <option value="">Tất cả hạng phòng</option>
                    <?php
                    $stid = oci_parse($conn, "SELECT ROOMTYPEID, TYPENAME FROM ROOMTYPE");
                    oci_execute($stid);
                    while ($rt = oci_fetch_array($stid, OCI_ASSOC)) {
                        echo "<option value='".$rt['ROOMTYPEID']."'>".$rt['TYPENAME']."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3 px-2">
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow fs-5 text-uppercase">Tìm phòng</button>
            </div>
        </form>
    </div>
</div>

<section class="py-5 mt-5 bg-white text-center">
    <div class="container">
        <h2 class="hotel-title-blue mb-2 text-uppercase" style="color: #004a8c; font-weight: bold; font-family: 'Playfair Display', serif;">Tại sao nên chọn Royal Hotel</h2>
        <div class="decorative-divider mb-5" style="width: 120px; height: 15px; background: url('https://caolanhhotel.com/images/title-decoration.png') no-repeat center; background-size: contain; margin: 0 auto;"></div>
        
        <div class="row g-4 mt-2">
            <div class="col-md-3 col-6">
                <div class="feature-card-royal p-4 h-100 shadow-sm rounded-4 border-0 transition-all">
                    <div class="feature-icon-wrapper mb-3 mx-auto">
                        <i class="fas fa-leaf fa-2x"></i>
                    </div>
                    <h6 class="fw-bold text-uppercase mb-2">Không gian xanh</h6>
                    <p class="small text-muted mb-0">Môi trường trong lành, hòa mình cùng thiên nhiên đất Sen Hồng.</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="feature-card-royal p-4 h-100 shadow-sm rounded-4 border-0 transition-all">
                    <div class="feature-icon-wrapper mb-3 mx-auto">
                        <i class="fas fa-concierge-bell fa-2x"></i>
                    </div>
                    <h6 class="fw-bold text-uppercase mb-2">Dịch vụ 24/7</h6>
                    <p class="small text-muted mb-0">Đội ngũ nhân viên tận tâm, sẵn sàng hỗ trợ Quý khách mọi lúc.</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="feature-card-royal p-4 h-100 shadow-sm rounded-4 border-0 transition-all">
                    <div class="feature-icon-wrapper mb-3 mx-auto">
                        <i class="fas fa-thumbs-up fa-2x"></i>
                    </div>
                    <h6 class="fw-bold text-uppercase mb-2">Uy tín hàng đầu</h6>
                    <p class="small text-muted mb-0">Cam kết chất lượng dịch vụ đạt chuẩn quốc tế.</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="feature-card-royal p-4 h-100 shadow-sm rounded-4 border-0 transition-all">
                    <div class="feature-icon-wrapper mb-3 mx-auto">
                        <i class="fas fa-tags fa-2x"></i>
                    </div>
                    <h6 class="fw-bold text-uppercase mb-2">Ưu đãi hấp dẫn</h6>
                    <p class="small text-muted mb-0">Nhiều chương trình tri ân và khuyến mãi cho khách hàng thân thiết.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* STYLE NÂNG CẤP ĐẲNG CẤP */
.feature-card-royal {
    background: #ffffff;
    border: 1px solid #f1f1f1 !important;
    cursor: default;
}

.feature-icon-wrapper {
    width: 80px;
    height: 80px;
    background: #f8faff;
    color: #004a8c;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.4s ease;
    border: 1px solid #eef2f6;
}

/* Hiệu ứng khi Hover vào Card */
.feature-card-royal:hover {
    transform: translateY(-10px);
    box-shadow: 0 1rem 3rem rgba(0, 74, 140, 0.1) !important;
    border-color: #004a8c !important;
}

.feature-card-royal:hover .feature-icon-wrapper {
    background: #004a8c;
    color: #ffc107; /* Đổi màu icon sang vàng gold khi hover */
    transform: scale(1.1);
}

.transition-all {
    transition: all 0.4s ease;
}
</style>

<section class="py-5">
    <div class="container text-center">
        <h2 class="hotel-title-blue mb-3 text-uppercase">Dịch vụ đẳng cấp</h2>
        <a href="services.php" class="btn btn-primary rounded-pill px-4 mb-5 shadow-sm">Xem chi tiết</a>
        <div class="row mt-4">
           <div class="col-md-3 col-6 mb-5">
                <div class="service-circle-wrapper mx-auto mb-4 shadow overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=600&h=600&q=80" 
                         alt="Royal Restaurant" class="service-img">
                </div>
                <h6 class="fw-bold text-uppercase">Nhà hàng</h6>
            </div>
            <div class="col-md-3 col-6 mb-5">
                <div class="service-circle-wrapper mx-auto mb-4 shadow">
                    <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=600&q=80" alt="Pool">
                </div>
                <h6 class="fw-bold text-uppercase">Hồ bơi</h6>
            </div>
            <div class="col-md-3 col-6 mb-5">
                <div class="service-circle-wrapper mx-auto mb-4 shadow">
                    <img src="https://images.unsplash.com/photo-1566454544259-f4b94c3d758c?auto=format&fit=crop&w=600&q=80" alt="Kids Club">
                </div>
                <h6 class="fw-bold text-uppercase">Khu vui chơi</h6>
            </div>
            <div class="col-md-3 col-6 mb-5">
                <div class="service-circle-wrapper mx-auto mb-4 shadow">
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=600&q=80" alt="Cafe">
                </div>
                <h6 class="fw-bold text-uppercase">Lounge & Cafe</h6>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white text-center">
    <div class="container">
        <h2 class="hotel-title-blue mb-2 text-uppercase" style="color: #004a8c; font-weight: bold; font-family: 'Playfair Display', serif;">Khoảnh khắc ấn tượng</h2>
        <div class="decorative-divider mb-4" style="width: 120px; height: 15px; background: url('https://caolanhhotel.com/images/title-decoration.png') no-repeat center; background-size: contain; margin: 0 auto;"></div>
        
        <div class="row g-3">
            <div class="col-md-4 col-sm-6">
                <div class="album-item shadow-sm overflow-hidden rounded-4 border">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&h=533&q=80" 
                         class="img-fluid w-100 gallery-img" alt="Lobby">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="album-item shadow-sm overflow-hidden rounded-4 border">
                    <img src="https://images.unsplash.com/photo-1584132967334-10e028bd69f7?auto=format&fit=crop&w=800&h=533&q=80" 
                         class="img-fluid w-100 gallery-img" alt="Pool">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="album-item shadow-sm overflow-hidden rounded-4 border">
                    <img src="https://images.unsplash.com/photo-1590490359683-658d3d23f972?auto=format&fit=crop&w=800&h=533&q=80" 
                         class="img-fluid w-100 gallery-img" alt="Suite">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="album-item shadow-sm overflow-hidden rounded-4 border">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800&h=533&q=80" 
                         class="img-fluid w-100 gallery-img" alt="Fine Dining">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="album-item shadow-sm overflow-hidden rounded-4 border">
                    <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&h=533&q=80" 
                         class="img-fluid w-100 gallery-img" alt="Exterior">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="album-item shadow-sm overflow-hidden rounded-4 border">
                    <img src="https://images.unsplash.com/photo-1600334089648-b0d9d3028eb2?auto=format&fit=crop&w=800&h=533&q=80" 
                         class="img-fluid w-100 gallery-img" alt="Royal Spa">
                </div>
            </div>
        </div>
    </div>
</section>

<section id="room-system" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center hotel-title-blue mb-2 text-uppercase" style="color: #004a8c; font-weight: bold; font-family: 'Playfair Display', serif; font-size: 2.5rem;">Hệ thống phòng nghỉ</h2>
        <div class="decorative-divider mb-5" style="width: 120px; height: 15px; background: url('https://caolanhhotel.com/images/title-decoration.png') no-repeat center; background-size: contain; margin: 0 auto;"></div>
        
        <div class="row">
            <?php
            $room_images = [
                1 => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32', // Deluxe
                2 => 'https://images.unsplash.com/photo-1590490359683-658d3d23f972', // Suite
                3 => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a', // Premium
            ];
            $default_img = 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb';

            $sql_rooms = "SELECT v.*, fn_GetWeekendPrice(v.BasePrice) as WeekendPrice 
                          FROM v_RoomTypeStatus v 
                          WHERE ROWNUM <= 3 
                          ORDER BY v.RoomTypeID ASC";
            
            $stid_rooms = oci_parse($conn, $sql_rooms);
            oci_execute($stid_rooms);

            while ($room = oci_fetch_array($stid_rooms, OCI_ASSOC)) {
                $isAvailable = ($room['AVAILABLECOUNT'] > 0);
                $statusText = $isAvailable ? "Còn phòng (" . $room['AVAILABLECOUNT'] . ")" : "Hết phòng";
                $statusClass = $isAvailable ? "badge bg-success" : "badge bg-danger";
                
                $img_url = isset($room_images[$room['ROOMTYPEID']]) ? $room_images[$room['ROOMTYPEID']] : $default_img;
                $final_img = $img_url . "?auto=format&fit=crop&w=1000&h=650&q=80";
            ?>
            <div class="col-md-12 mb-5">
                <div class="room-item-wide row shadow-lg bg-white g-0 overflow-hidden rounded-4 border-0 room-card-hover">
                    <div class="col-md-7 position-relative">
                        <img src="<?php echo $final_img; ?>" class="img-fluid w-100 h-100" style="object-fit: cover; min-height: 400px;">
                        
                        <div class="position-absolute top-0 start-0 p-4 w-100" style="background: linear-gradient(rgba(0,0,0,0.6), transparent);">
                            <h3 class="text-white fw-bold mb-0 text-uppercase" style="letter-spacing: 2px;"><?php echo $room['TYPENAME']; ?></h3>
                        </div>
                        
                        <div class="position-absolute bottom-0 start-0 p-3 w-100 text-white" style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                            <span class="<?php echo $statusClass; ?> px-3 py-2 me-2">
                                <i class="fas fa-door-open me-1"></i> <?php echo $statusText; ?>
                            </span>
                            <span class="badge bg-dark border-white border px-3 py-2">
                                <i class="fas fa-users me-1"></i> Tối đa: <?php echo $room['MAXOCCUPANCY']; ?> khách
                            </span>
                        </div>

                        <div class="price-diagonal-badge shadow-lg">
                            <div class="small opacity-75">Giá từ:</div>
                            <div class="fw-bold"><?php echo number_format($room['BASEPRICE']); ?> đ</div>
                            <div class="small fw-normal" style="font-size: 0.7rem;">(Cuối tuần: <?php echo number_format($room['WEEKENDPRICE']); ?> đ)</div>
                        </div>
                    </div>
                    
                    <div class="col-md-5 p-5 d-flex flex-column justify-content-center">
                        <h3 class="fw-bold mb-3 text-uppercase" style="color: #004a8c;"><?php echo $room['TYPENAME']; ?></h3>
                        <p class="text-muted small mb-4" style="line-height: 1.8;"><?php echo $room['DESCRIPTION']; ?></p>
                        
                        <div class="room-amenities mb-4">
                            <span class="badge bg-light text-dark border me-1 p-2"><i class="fas fa-wifi text-primary me-1"></i> Free Wifi</span>
                            <span class="badge bg-light text-dark border me-1 p-2"><i class="fas fa-snowflake text-primary me-1"></i> Điều hòa</span>
                            <span class="badge bg-light text-dark border me-1 p-2"><i class="fas fa-tv text-primary me-1"></i> Smart TV</span>
                        </div>
                        
                        <div class="d-flex gap-2 mt-auto">
                            <?php if ($isAvailable): ?>
                                <a href="booking.php?id=<?php echo $room['ROOMTYPEID']; ?>" class="btn btn-primary px-4 fw-bold rounded-pill shadow-sm flex-grow-1" style="background-color: #004a8c; border: none;">ĐẶT PHÒNG NGAY</a>
                            <?php else: ?>
                                <button class="btn btn-secondary px-4 fw-bold rounded-pill flex-grow-1" disabled>TẠM HẾT PHÒNG</button>
                            <?php endif; ?>
                            <a href="room_detail.php?id=<?php echo $room['ROOMTYPEID']; ?>" class="btn btn-outline-primary px-4 rounded-pill fw-bold" style="color: #004a8c; border-color: #004a8c;">CHI TIẾT</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center hotel-title-blue mb-2 text-uppercase" style="color: #004a8c; font-weight: bold; font-family: 'Playfair Display', serif; font-size: 2.5rem;">Tin Tức & Cẩm Nang</h2>
        <div class="decorative-divider mb-5" style="width: 120px; height: 15px; background: url('https://caolanhhotel.com/images/title-decoration.png') no-repeat center; background-size: contain; margin: 0 auto;"></div>
        
        <div class="row g-4">
            <div class="col-md-7">
                <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-4 news-card-hover">
                    <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&h=500&q=80" class="card-img-top w-100 object-fit-cover" style="height: 300px;" alt="Khai trương">
                    <div class="card-body p-4 p-lg-5 d-flex flex-column">
                        <div class="mb-2"><span class="badge bg-warning text-dark px-3 py-2">SỰ KIỆN NỔI BẬT</span></div>
                        <h4 class="fw-bold text-uppercase mt-2 mb-3" style="color: #004a8c;">Khai trương nhà hàng quốc tế Royal Restaurant</h4>
                        <p class="text-muted mb-4" style="line-height: 1.7;">Trải nghiệm tinh hoa ẩm thực Á - Âu tại không gian đẳng cấp 5 sao với thực đơn được thiết kế riêng bởi các đầu bếp danh tiếng...</p>
                        <a href="news.php" class="btn btn-outline-primary rounded-pill px-4 py-2 mt-auto align-self-start fw-bold" style="border-color: #004a8c; color: #004a8c;">XEM CHI TIẾT</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-5">
                <div class="bg-light p-4 rounded-4 shadow-sm h-100 d-flex flex-column">
                    <h5 class="fw-bold mb-4 border-start border-4 border-primary ps-3" style="color: #004a8c;">TIN TỨC MỚI NHẤT</h5>
                    
                    <div class="d-flex mb-4 pb-4 border-bottom align-items-center">
                        <img src="https://images.unsplash.com/photo-1582650625119-3a31f8fa2699?auto=format&fit=crop&w=200&h=200&q=80" class="rounded-3 shadow-sm object-fit-cover" style="width: 90px; height: 90px;" alt="Mừng xuân">
                        <div class="ms-3">
                            <h6 class="fw-bold mb-2 small" style="line-height: 1.4;">
                                <a href="news.php" class="text-decoration-none text-dark hover-text-blue">CHÀO XUÂN 2026 - ƯU ĐÃI NGHỈ DƯỠNG ĐẾN 30%</a>
                            </h6>
                            <span class="text-muted small"><i class="far fa-calendar-alt me-1"></i> 12/01/2026</span>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-4 pb-4 border-bottom align-items-center">
                        <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=200&h=200&q=80" class="rounded-3 shadow-sm object-fit-cover" style="width: 90px; height: 90px;" alt="Bí quyết">
                        <div class="ms-3">
                            <h6 class="fw-bold mb-2 small" style="line-height: 1.4;">
                                <a href="news.php" class="text-decoration-none text-dark hover-text-blue">BÍ QUYẾT TẬN HƯỞNG KỲ NGHỈ SANG TRỌNG TẠI ROYAL</a>
                            </h6>
                            <span class="text-muted small"><i class="far fa-calendar-alt me-1"></i> 05/01/2026</span>
                        </div>
                    </div>

                    <div class="mt-auto text-center pt-2">
                        <a href="news.php" class="text-decoration-none fw-bold" style="color: #004a8c;">Xem tất cả bài viết <i class="fas fa-angle-double-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Album Ảnh */
.gallery-img { height: 280px; object-fit: cover; transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
.album-item:hover .gallery-img { transform: scale(1.15); }
.album-item { background: #f8f9fa; border: none !important; }

/* Phòng (Đã gọt sạch Zoom) */
.room-card-hover { transition: all 0.3s ease; }
.room-card-hover:hover { transform: translateY(-5px); box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important; }
.price-diagonal-badge {
    position: absolute; top: 20px; right: -10px; background: #ffc107; color: #000;
    padding: 10px 25px; font-weight: bold; transform: rotate(2deg); border-radius: 5px; z-index: 10;
}

/* Cẩm Nang & Tin tức */
.news-card-hover { transition: transform 0.3s ease, box-shadow 0.3s ease; border: 1px solid #f1f1f1 !important; }
.news-card-hover:hover { transform: translateY(-5px); box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important; }
.hover-text-blue { transition: color 0.3s ease; }
.hover-text-blue:hover { color: #004a8c !important; }
.object-fit-cover { object-fit: cover; }
</style>

<?php include '../includes/footer.php'; ?>