<footer class="footer-royal pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-4">
                    <h2 class="fw-bold mb-1" style="font-family: 'Playfair Display', serif; color: #ffc107;">ROYAL HOTEL</h2>
                    <div class="small text-white-50 text-uppercase letter-spacing-2">Luxury & Resort Experience</div>
                </div>
                <p class="text-white-50 mb-4 pe-lg-5" style="line-height: 1.8;">
                    Tọa lạc tại trung tâm thành phố, Royal Hotel mang đến không gian nghỉ dưỡng đẳng cấp 5 sao với dịch vụ tận tâm và kiến trúc tân cổ điển sang trọng.
                </p>
                <div class="footer-social">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="text-white fw-bold mb-4 border-start border-3 border-warning ps-3">LIÊN KẾT</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php">Trang chủ</a></li>
                    <li><a href="rooms.php">Phòng nghỉ</a></li>
                    <li><a href="services.php">Dịch vụ</a></li>
                    <li><a href="about.php">Giới thiệu</a></li>
                    <li><a href="news.php">Tin tức</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="text-white fw-bold mb-4 border-start border-3 border-warning ps-3">LIÊN HỆ</h5>
                <div class="contact-info text-white-50">
                    <p class="mb-3"><i class="fas fa-map-marker-alt text-warning me-2"></i> 30-4, Phường 1, TP. Cao Lãnh, Đồng Tháp</p>
                    <p class="mb-3"><i class="fas fa-phone-alt text-warning me-2"></i> Hotline: 0978 123 456</p>
                    <p class="mb-3"><i class="fas fa-envelope text-warning me-2"></i> info@royalhotel.com</p>
                    <p><i class="fas fa-clock text-warning me-2"></i> Phục vụ: 24/7</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="text-white fw-bold mb-4 border-start border-3 border-warning ps-3">BẢN ĐỒ</h5>
                <div class="map-container shadow-sm rounded-3 overflow-hidden">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3925.3344605175653!2d105.63229877479785!3d10.315053189806487!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x310a6496660144f7%3A0xe54d8a571f5446c7!2sCao%20Lanh%20Hotel!5e0!3m2!1svi!2s!4v1711123456789!5m2!1svi!2s" 
                        width="100%" height="150" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>

        <hr class="border-light opacity-10 my-4">

        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center small text-white-50">
            <p class="mb-2 mb-md-0">&copy; 2026 <strong>Royal Hotel</strong>. Thiết kế bởi Lý Trần Huy.</p>
            <div class="footer-bottom-links">
                <a href="#" class="text-white-50 me-3 text-decoration-none">Chính sách bảo mật</a>
                <a href="#" class="text-white-50 text-decoration-none">Điều khoản sử dụng</a>
            </div>
        </div>
    </div>
</footer>

<style>
/* STYLE FOOTER ĐẲNG CẤP */
.footer-royal {
    background: linear-gradient(rgba(0, 20, 40, 0.95), rgba(0, 20, 40, 0.95)), url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1500&q=80');
    background-size: cover;
    background-position: center;
    color: #fff;
}

.letter-spacing-2 { letter-spacing: 2px; }

.footer-links li { margin-bottom: 12px; }
.footer-links li a {
    color: rgba(255,255,255,0.6);
    text-decoration: none;
    transition: all 0.3s ease;
}
.footer-links li a:hover {
    color: #ffc107;
    padding-left: 8px;
}

.social-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,0.1);
    color: #fff;
    border-radius: 50%;
    margin-right: 10px;
    transition: all 0.3s ease;
    text-decoration: none;
}
.social-icon:hover {
    background: #ffc107;
    color: #000;
    transform: translateY(-3px);
}

.map-container iframe {
    filter: grayscale(0.3) contrast(1.1);
    transition: all 0.5s ease;
}
.map-container:hover iframe {
    filter: grayscale(0);
}
</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Script nhỏ để đảm bảo Modal luôn hoạt động khi click
        document.addEventListener('DOMContentLoaded', function () {
            console.log("Hệ thống Royal Hotel đã sẵn sàng!");
        });
    </script>
</body>
</html>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">