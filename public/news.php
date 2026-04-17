<?php 
// include '../config/db.php'; 
include '../includes/header.php'; 
include '../includes/navbar.php'; 
?>

<section class="py-5 bg-white page-fade-in">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="hotel-title-blue mb-2 text-uppercase" style="color: #004a8c; font-weight: bold; font-family: 'Playfair Display', serif; font-size: 2.8rem;">Tin Tức & Sự Kiện</h2>
            <div class="decorative-divider" style="width: 150px; height: 15px; background: url('https://caolanhhotel.com/images/title-decoration.png') no-repeat center; background-size: contain; margin: 0 auto;"></div>
        </div>

        <div class="row mt-5">
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm overflow-hidden featured-news-card h-100 rounded-4">
                    <div class="position-relative" style="background: #f8f9fa; min-height: 400px;">
                        <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?q=80&w=1200&h=800&auto=format&fit=crop" 
                             class="card-img-top featured-img" alt="Royal Restaurant">
                        <div class="date-badge shadow">22 <br> <span>Th03</span></div>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="mb-2"><span class="badge bg-primary px-3 py-2 text-uppercase">Sự kiện mới</span></div>
                        <h3 class="fw-bold mb-3">
                            <a href="#" class="text-decoration-none text-dark hover-blue transition-all">CHÍNH THỨC KHAI TRƯƠNG NHÀ HÀNG ROYAL - ĐỈNH CAO ẨM THỰC 2026</a>
                        </h3>
                        <p class="text-muted mb-4 fs-5">
                            Sau thời gian nâng cấp, Nhà hàng Royal chính thức quay trở lại với diện mạo tân cổ điển sang trọng và thực đơn đẳng cấp thế giới...
                        </p>
                        <a href="#" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">Xem chi tiết <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <h5 class="fw-bold mb-4 border-start border-4 border-primary ps-3 text-uppercase">Tin mới nhất</h5>
                <div class="news-sidebar-list">
                    <div class="d-flex mb-4 news-item-small pb-3 border-bottom align-items-center">
                        <div class="flex-shrink-0 overflow-hidden rounded-3 shadow-sm" style="width: 110px; height: 85px;">
                            <img src="https://images.unsplash.com/photo-1582650625119-3a31f8fa2699?q=80&w=400&h=300&auto=format&fit=crop" class="w-100 h-100 object-fit-cover hover-zoom">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fw-bold mb-1 small-title"><a href="#" class="text-dark text-decoration-none">ƯU ĐÃI CHÀO XUÂN 2026</a></h6>
                            <span class="text-muted small"><i class="far fa-calendar-alt me-1"></i> 12/01/2026</span>
                        </div>
                    </div>

                    <div class="d-flex mb-4 news-item-small pb-3 border-bottom align-items-center">
                        <div class="flex-shrink-0 overflow-hidden rounded-3 shadow-sm" style="width: 110px; height: 85px;">
                            <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=400&h=300&auto=format&fit=crop" class="w-100 h-100 object-fit-cover hover-zoom">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fw-bold mb-1 small-title"><a href="#" class="text-dark text-decoration-none">BÍ QUYẾT TẬN HƯỞNG KỲ NGHỈ</a></h6>
                            <span class="text-muted small"><i class="far fa-calendar-alt me-1"></i> 05/01/2026</span>
                        </div>
                    </div>

                    <div class="d-flex mb-4 news-item-small pb-3 border-bottom align-items-center">
                    <!-- Ảnh Massage giống 2 bài trên -->
                    <div class="flex-shrink-0 overflow-hidden rounded-3 shadow-sm" style="width: 110px; height: 85px;">
                        <img src="https://duongsinhspa.vn/wp-content/uploads/2025/07/hot-stone-massage-spa.webp"
                            class="w-100 h-100 object-fit-cover hover-zoom"
                            alt="Hot stone massage tại spa">
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="fw-bold mb-1 small-title">
                            <a href="#" class="text-dark text-decoration-none">LIỆU TRÌNH MASSAGE ĐÁ NÓNG MỚI</a>
                        </h6>
                        <span class="text-muted small"><i class="far fa-calendar-alt me-1"></i> 20/12/2025</span>
                    </div>
                </div>
                </div>

                <div class="promo-banner mt-5 rounded-4 shadow-lg p-4 text-white text-center position-relative overflow-hidden" 
                     style="background: linear-gradient(rgba(0, 74, 140, 0.8), rgba(0, 74, 140, 0.8)), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=600&h=400&auto=format&fit=crop'); background-size: cover; background-position: center; min-height: 250px;">
                    <h4 class="fw-bold mb-2">ƯU ĐÃI ĐẶT TRỰC TUYẾN</h4>
                    <div class="display-6 fw-bold text-warning mb-2">-15%</div>
                    <a href="rooms.php" class="btn btn-warning btn-lg fw-bold rounded-pill px-4 text-dark shadow-sm">ĐẶT PHÒNG NGAY</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.featured-img { height: 480px; width: 100%; object-fit: cover; }
.hover-zoom { transition: 0.5s ease; }
.news-item-small:hover .hover-zoom { transform: scale(1.15); }
.date-badge { position: absolute; top: 25px; left: 25px; background: #ffc107; color: #000; padding: 12px 18px; border-radius: 8px; font-weight: bold; text-align: center; }
.date-badge span { font-size: 12px; display: block; }
.hover-blue:hover { color: #004a8c !important; }
</style>

<?php include '../includes/footer.php'; ?>