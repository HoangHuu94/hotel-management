<?php 
// require_once '../config/db.php'; 
include '../includes/header.php'; 
include '../includes/navbar.php'; 
?>

<section class="py-5 bg-white page-fade-in">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="hotel-title-blue mb-2 text-uppercase" style="color: #004a8c; font-weight: bold; font-family: 'Playfair Display', serif; font-size: 2.8rem;">Liên Hệ Với Chúng Tôi</h2>
            <div class="decorative-divider"></div>
            <p class="text-muted mt-3">Royal Hotel luôn sẵn sàng lắng nghe và phục vụ Quý khách 24/7</p>
        </div>

        <div class="row mt-5">
            <div class="col-lg-5 mb-5">
                <div class="contact-info-box p-4 p-md-5 rounded-4 shadow-sm h-100" style="background-color: #f8faff; border-top: 6px solid #004a8c;">
                    <h4 class="fw-bold mb-4" style="color: #004a8c;">Royal Hotel & Resort</h4>
                    
                    <div class="d-flex mb-4 align-items-start">
                        <div class="contact-icon-circle me-3">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Địa chỉ tâm điểm:</h6>
                            <p class="small text-muted mb-0">Số 30-4, Phường 1, TP. Cao Lãnh, Tỉnh Đồng Tháp</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4 align-items-start">
                        <div class="contact-icon-circle me-3">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Hotline đặt phòng:</h6>
                            <p class="small text-muted mb-0">0789 987 344 (Mr. Huy)</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4 align-items-start">
                        <div class="contact-icon-circle me-3">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email hỗ trợ:</h6>
                            <p class="small text-muted mb-0">info@royalhotel.com<br>contact@royalhotel.com</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4 align-items-start">
                        <div class="contact-icon-circle me-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Giờ làm việc:</h6>
                            <p class="small text-muted mb-0">Mở cửa 24/7 (Kể cả ngày lễ, Tết)</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <h6 class="fw-bold mb-3 text-uppercase small" style="letter-spacing: 1px;">Kết nối mạng xã hội:</h6>
                        <div class="social-links-contact d-flex gap-3">
                            <a href="#" class="social-btn facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-btn youtube"><i class="fab fa-youtube"></i></a>
                            <a href="#" class="social-btn instagram"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 mb-5">
                <div class="contact-form-wrapper p-4 p-md-5 border-0 rounded-4 shadow-lg bg-white">
                    <h4 class="fw-bold mb-4" style="color: #004a8c;"><i class="far fa-paper-plane me-2"></i>Gửi Tin Nhắn Nhanh</h4>
                    <form action="process_contact.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted">Họ tên của bạn (*)</label>
                                <input type="text" name="fullname" class="form-control rounded-pill px-4 border-light-subtle" placeholder="Nhập họ tên..." required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted">Địa chỉ Email (*)</label>
                                <input type="email" name="email" class="form-control rounded-pill px-4 border-light-subtle" placeholder="email@example.com" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Số điện thoại liên hệ</label>
                            <input type="text" name="phone" class="form-control rounded-pill px-4 border-light-subtle" placeholder="Nhập số điện thoại...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Tiêu đề yêu cầu</label>
                            <input type="text" name="subject" class="form-control rounded-pill px-4 border-light-subtle" placeholder="Bạn cần hỗ trợ về vấn đề gì?">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Nội dung chi tiết</label>
                            <textarea name="message" class="form-control rounded-4 px-4 border-light-subtle" rows="5" placeholder="Để lại lời nhắn cho chúng tôi..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-lg w-100 w-md-auto transition-all" style="background-color: #004a8c; border: none;">
                            GỬI YÊU CẦU NGAY <i class="fas fa-chevron-right ms-2 small"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        
    </div>
</section>

<style>
/* CSS TRANG LIÊN HỆ ĐỒNG BỘ ROYAL */
.page-fade-in { animation: fadeIn 0.8s ease-in-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

.contact-icon-circle {
    width: 48px; height: 48px;
    background-color: #004a8c; color: white;
    border-radius: 14px; /* Bo góc kiểu hiện đại */
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; font-size: 1.2rem;
    box-shadow: 0 4px 10px rgba(0, 74, 140, 0.2);
}

.social-btn {
    width: 45px; height: 45px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: white; text-decoration: none;
    transition: 0.3s;
    font-size: 1.1rem;
}
.social-btn.facebook { background: #3b5998; }
.social-btn.youtube { background: #ff0000; }
.social-btn.instagram { background: #e1306c; }
.social-btn:hover { transform: translateY(-5px); color: white; opacity: 0.9; }

.form-control { background-color: #fcfcfc; transition: all 0.3s; }
.form-control:focus {
    background-color: #fff;
    border-color: #004a8c;
    box-shadow: 0 10px 20px rgba(0, 74, 140, 0.05);
}

.decorative-divider {
    width: 150px; height: 15px;
    background: url('https://caolanhhotel.com/images/title-decoration.png') no-repeat center;
    background-size: contain; margin: 0 auto;
}

.map-large { height: 500px; }

.transition-all { transition: all 0.3s ease; }
.btn-primary:hover { transform: translateY(-3px); box-shadow: 0 1rem 2rem rgba(0, 74, 140, 0.2) !important; }
</style>

<?php include '../includes/footer.php'; ?>