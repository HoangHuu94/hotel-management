<?php
// 1. Khởi tạo session để nhận diện người dùng
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Lấy tên file hiện tại để highlight menu
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="../assets/images/logo.png" alt="Loyal Hotel" class="rounded-circle me-2" style="width:50px; height:50px; object-fit:cover;">
            <span class="logo-text fw-bold" style="font-family: 'Playfair Display', serif; font-size: 1.4rem; color: #004a8c;">Loyal Hotel</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                
                <li class="nav-item mx-1">
                    <a class="nav-link px-3 py-2 <?php echo ($current_page == 'index.php' || $current_page == '') ? 'active-custom text-white' : ''; ?>" href="index.php">TRANG CHỦ</a>
                </li>

                <li class="nav-item mx-1">
                    <a class="nav-link px-3 py-2 <?php echo ($current_page == 'about.php') ? 'active-custom text-white' : ''; ?>" href="about.php">GIỚI THIỆU</a>
                </li>

                <li class="nav-item mx-1">
                    <a class="nav-link px-3 py-2 <?php echo ($current_page == 'rooms.php') ? 'active-custom text-white' : ''; ?>" href="rooms.php">LOẠI PHÒNG</a>
                </li>

                <li class="nav-item mx-1">
                    <a class="nav-link px-3 py-2 <?php echo ($current_page == 'services.php') ? 'active-custom text-white' : ''; ?>" href="services.php">DỊCH VỤ</a>
                </li>

                <li class="nav-item mx-1">
                    <a class="nav-link px-3 py-2 <?php echo ($current_page == 'album.php') ? 'active-custom text-white' : ''; ?>" href="album.php">ALBUM ẢNH</a>
                </li>

                <li class="nav-item mx-1">
                    <a class="nav-link px-3 py-2 <?php echo ($current_page == 'news.php') ? 'active-custom text-white' : ''; ?>" href="news.php">TIN TỨC</a>
                </li>

                <li class="nav-item mx-1">
                    <a class="nav-link px-3 py-2 <?php echo ($current_page == 'contact.php') ? 'active-custom text-white' : ''; ?>" href="contact.php">LIÊN HỆ</a>
                </li>
                
                <li class="nav-item ms-3 me-2">
                    <div class="input-group input-group-sm rounded-pill border overflow-hidden bg-light" style="width: 130px;">
                        <input type="text" class="form-control border-0 bg-transparent px-3" placeholder="Tìm...">
                        <button class="btn btn-light border-0"><i class="fas fa-search"></i></button>
                    </div>
                </li>

                <li class="nav-item ms-1">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="dropdown">
                            <a class="nav-link px-3 py-2 active-custom text-white dropdown-toggle border-0 shadow-sm" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> <?php echo explode(' ', $_SESSION['full_name'])[0]; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3 rounded-4 overflow-hidden">
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <li><a class="dropdown-item py-3 px-4 fw-bold" href="../admin/report.php"><i class="fas fa-chart-line me-2 text-primary"></i> QUẢN TRỊ HỆ THỐNG</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item py-3 px-4 fw-bold" href="../receptionist/index.php"><i class="fas fa-concierge-bell me-2 text-success"></i> SƠ ĐỒ LỄ TÂN</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider m-0 opacity-10"></li>
                                <li><a class="dropdown-item py-3 px-4 text-danger fw-bold bg-light-subtle" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i> ĐĂNG XUẤT</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a class="nav-link px-4 py-2 login-btn-custom" href="../auth/login.php">
                            <i class="fas fa-user-lock me-1"></i> ĐĂNG NHẬP
                        </a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
/* CSS NỀN TẢNG CỦA HUY */
.nav-link {
    font-size: 13px;
    font-weight: bold;
    color: #333 !important;
    border-radius: 50px;
    transition: 0.2s ease-in-out;
}
.nav-link:hover {
    color: #0056b3 !important;
    background-color: #f8f9fa;
}
.active-custom {
    background-color: #0056b3 !important; 
    color: #ffffff !important; 
    box-shadow: 0 4px 10px rgba(0, 86, 179, 0.2);
}

/* NÚT ĐĂNG NHẬP CUSTOM (KHẮC PHỤC MÀU XẤU) */
.login-btn-custom {
    font-size: 11px !important;
    font-weight: 800 !important;
    color: #0056b3 !important; /* Xanh của Loyal */
    border: 2px solid #0056b3 !important; /* Viền xanh */
    background: transparent;
    transition: all 0.3s ease-in-out !important;
    letter-spacing: 0.5px;
}

.login-btn-custom:hover {
    background-color: #0056b3 !important; /* Lấp đầy màu xanh khi hover */
    color: #ffffff !important; /* Chữ trắng */
    box-shadow: 0 5px 15px rgba(0, 86, 179, 0.3);
    transform: translateY(-2px);
}

/* Dropdown Menu Style */
.dropdown-menu {
    border-radius: 15px !important;
    animation: slideUp 0.3s ease-out;
    min-width: 200px;
}
.dropdown-item {
    font-size: 12px;
    transition: 0.2s;
}
.dropdown-item:hover {
    background-color: #f1f7ff !important;
    color: #0056b3 !important;
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>