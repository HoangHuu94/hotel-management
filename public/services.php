<?php 
require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include '../includes/navbar.php'; 
?>

<section class="py-5 bg-white">
    <div class="container text-center">
        <h2 class="hotel-title-blue mb-2 text-uppercase" style="color: #004a8c; font-weight: bold; font-family: 'Playfair Display', serif; font-size: 3rem;">Dịch Vụ Đẳng Cấp</h2>
        <div class="decorative-divider mb-5" style="width: 150px; height: 20px; background: url('https://caolanhhotel.com/images/title-decoration.png') no-repeat center; background-size: contain; margin: 0 auto;"></div>

        <p class="text-muted mb-5 px-lg-5 fs-5" style="max-width: 900px; margin: 0 auto; line-height: 1.8;">
            Trải nghiệm hệ thống tiện ích tiêu chuẩn quốc tế tại Royal Hotel, nơi mọi nhu cầu của bạn đều được đáp ứng một cách tinh tế và chuyên nghiệp nhất.
        </p>

        <div class="row g-5 mt-2">
            <div class="col-md-4 col-sm-12 mb-5">
                <div class="service-item-box text-center">
                    <div class="service-circle-wrapper mx-auto mb-4 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=800&h=800&q=80" alt="Nhà hàng Royal">
                    </div>
                    <h4 class="fw-bold text-uppercase mb-3" style="color: #004a8c; letter-spacing: 1px;">Nhà Hàng Royal</h4>
                    <p class="text-muted px-4 mb-4">Không gian ẩm thực tinh tế với thực đơn đa dạng từ các đầu bếp danh tiếng.</p>
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">XEM CHI TIẾT</a>
                </div>
            </div>

            <div class="col-md-4 col-sm-12 mb-5">
                <div class="service-item-box text-center">
                    <div class="service-circle-wrapper mx-auto mb-4 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=800&h=800&q=80" alt="Hồ bơi vô cực">
                    </div>
                    <h4 class="fw-bold text-uppercase mb-3" style="color: #004a8c; letter-spacing: 1px;">Hồ Bơi Vô Cực</h4>
                    <p class="text-muted px-4 mb-4">Làn nước trong xanh mang lại cảm giác thư giãn tuyệt đối giữa lòng thành phố.</p>
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">XEM CHI TIẾT</a>
                </div>
            </div>

            <div class="col-md-4 col-sm-12 mb-5">
                <div class="service-item-box text-center">
                    <div class="service-circle-wrapper mx-auto mb-4 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1596464716127-f2a82984de30?auto=format&fit=crop&w=800&h=800&q=80" alt="Khu vui chơi trẻ em">
                    </div>
                    <h4 class="fw-bold text-uppercase mb-3" style="color: #004a8c; letter-spacing: 1px;">Khu Vui Chơi Trẻ Em</h4>
                    <p class="text-muted px-4 mb-4">Khu vực giải trí an toàn và đầy thú vị dành cho các vị khách nhí của gia đình.</p>
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">XEM CHI TIẾT</a>
                </div>
            </div>

            <div class="col-md-4 col-sm-12 mb-5">
                <div class="service-item-box text-center">
                    <div class="service-circle-wrapper mx-auto mb-4 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=800&h=800&q=80" alt="Royal Cafe">
                    </div>
                    <h4 class="fw-bold text-uppercase mb-3" style="color: #004a8c; letter-spacing: 1px;">Cafe & Lounge</h4>
                    <p class="text-muted px-4 mb-4">Thưởng thức trà chiều và cocktail trong không gian yên tĩnh, ấm cúng.</p>
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">XEM CHI TIẾT</a>
                </div>
            </div>

            <div class="col-md-4 col-sm-12 mb-5">
                <div class="service-item-box text-center">
                    <div class="service-circle-wrapper mx-auto mb-4 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1600334089648-b0d9d3028eb2?auto=format&fit=crop&w=800&h=800&q=80" alt="Royal Spa">
                    </div>
                    <h4 class="fw-bold text-uppercase mb-3" style="color: #004a8c; letter-spacing: 1px;">Royal Spa</h4>
                    <p class="text-muted px-4 mb-4">Liệu trình chăm sóc sức khỏe và làm đẹp chuyên sâu giúp phục hồi năng lượng.</p>
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">XEM CHI TIẾT</a>
                </div>
            </div>

            <div class="col-md-4 col-sm-12 mb-5">
                <div class="service-item-box text-center">
                    <div class="service-circle-wrapper mx-auto mb-4 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=800&h=800&q=80" alt="Trung tâm hội nghị">
                    </div>
                    <h4 class="fw-bold text-uppercase mb-3" style="color: #004a8c; letter-spacing: 1px;">Trung Tâm Hội Nghị</h4>
                    <p class="text-muted px-4 mb-4">Phòng họp hiện đại, sức chứa lớn phù hợp cho mọi sự kiện và hội thảo chuyên nghiệp.</p>
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">XEM CHI TIẾT</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* TĂNG KÍCH THƯỚC KHUNG ẢNH LÊN 280PX */
.service-circle-wrapper {
    width: 280px;
    height: 280px;
    border-radius: 50%;
    overflow: hidden;
    border: 8px solid #fff;
    background: #f8f9fa;
    transition: all 0.4s ease;
}

.service-item-box {
    transition: all 0.3s ease;
}

.service-item-box:hover .service-circle-wrapper {
    transform: scale(1.05);
    border-color: #004a8c;
    box-shadow: 0 1rem 3rem rgba(0, 74, 140, 0.2) !important;
}

.service-circle-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.btn-primary {
    background-color: #004a8c;
    border: none;
    transition: background 0.3s;
}

.btn-primary:hover {
    background-color: #002d55;
}

/* ĐIỀU CHỈNH CHO MOBILE */
@media (max-width: 768px) {
    .service-circle-wrapper {
        width: 220px;
        height: 220px;
    }
}
</style>

<?php include '../includes/footer.php'; ?>