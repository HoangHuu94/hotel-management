<?php 
session_start();
// Nếu đã đăng nhập rồi thì đá thẳng vào trong
if(isset($_SESSION['role'])) {
    $role = strtoupper($_SESSION['role']);
    if($role == 'ADMIN') header("Location: ../admin/report.php");
    else header("Location: ../receptionist/index.php");
    exit();
}
include '../includes/header.php'; 
?>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600&display=swap" rel="stylesheet">

<div class="login-wrapper">
    <div class="login-overlay"></div>
    
    <div class="login-box page-fade-in">
        <div class="card border-0 shadow-2xl overflow-hidden glass-card">
            <div class="p-5 text-center pb-4">
                <div class="crown-icon mb-3">
                    <i class="fas fa-crown fa-3x text-warning"></i>
                </div>
                <h2 class="hotel-name">ROYAL HOTEL</h2>
                <div class="management-text">SYSTEM MANAGEMENT</div>
                <div class="divider-gold mx-auto mt-3"></div>
            </div>

            <div class="px-5 pb-5 pt-0">
                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger border-0 small py-2 rounded-pill mb-4 text-center">
                        <i class="fas fa-exclamation-circle me-1"></i> Thông tin không chính xác!
                    </div>
                <?php endif; ?>

                <form action="check_role.php" method="POST">
                    <div class="mb-4">
                        <label class="form-label-royal">TÊN ĐĂNG NHẬP</label>
                        <div class="input-royal-group">
                            <span class="icon"><i class="fas fa-user-circle"></i></span>
                            <input type="text" name="username" class="input-royal" placeholder="Username" required>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label-royal">MẬT KHẨU BẢO MẬT</label>
                        <div class="input-royal-group">
                            <span class="icon"><i class="fas fa-shield-alt"></i></span>
                            <input type="password" name="password" class="input-royal" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-royal-login w-100 py-3 fw-bold shadow-lg">
                        XÁC THỰC TRUY CẬP <i class="fas fa-chevron-right ms-2"></i>
                    </button>
                </form>
            </div>

            <div class="card-footer-royal py-4 text-center">
                <a href="../public/index.php" class="back-link">
                    <i class="fas fa-long-arrow-alt-left me-2"></i> Trở về trang chủ khách sạn
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* CSS NÂNG CẤP ĐẲNG CẤP */
.login-wrapper {
    min-height: 100vh;
    display: flex; align-items: center; justify-content: center;
    background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1920&q=80') no-repeat center center;
    background-size: cover;
    position: relative;
    font-family: 'Inter', sans-serif;
}

.login-overlay {
    position: absolute; top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(135deg, rgba(0, 45, 85, 0.85) 0%, rgba(0, 20, 40, 0.9) 100%);
    z-index: 1;
}

.login-box {
    position: relative; z-index: 2;
    width: 100%; max-width: 440px;
    padding: 20px;
}

.glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 2rem !important;
}

.hotel-name {
    font-family: 'Playfair Display', serif;
    color: #002d55;
    font-weight: 700;
    letter-spacing: 3px;
    font-size: 1.8rem;
}

.management-text {
    font-size: 10px;
    letter-spacing: 4px;
    color: #6c757d;
    font-weight: 700;
}

.divider-gold {
    width: 60px; height: 3px;
    background: #ffc107;
    border-radius: 50px;
}

/* INPUT STYLE */
.form-label-royal {
    font-size: 11px; font-weight: 700; color: #adb5bd;
    margin-bottom: 8px; letter-spacing: 1px;
}

.input-royal-group {
    position: relative;
    display: flex; align-items: center;
}

.input-royal-group .icon {
    position: absolute; left: 18px; color: #adb5bd;
}

.input-royal {
    width: 100%;
    padding: 14px 15px 14px 48px;
    border: 1px solid #eef2f6;
    background: #f8fafc;
    border-radius: 50px;
    font-size: 14px;
    transition: 0.3s;
}

.input-royal:focus {
    outline: none; background: #fff;
    border-color: #002d55;
    box-shadow: 0 5px 15px rgba(0, 45, 85, 0.05);
}

/* BUTTON STYLE */
.btn-royal-login {
    background: #002d55;
    color: #fff; border: none;
    border-radius: 50px;
    letter-spacing: 1px;
    transition: all 0.4s ease;
}

.btn-royal-login:hover {
    background: #ffc107;
    color: #002d55;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 193, 7, 0.3) !important;
}

.back-link {
    color: #6c757d; font-size: 13px; text-decoration: none;
    font-weight: 600; transition: 0.3s;
}

.back-link:hover { color: #002d55; }

/* ANIMATION */
.page-fade-in {
    animation: fadeInUp 0.8s ease-out;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>