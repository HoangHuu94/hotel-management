<div class="admin-sidebar shadow-sm" style="width: 260px; min-height: 100vh; background: #1f2937; color: #f3f4f6; position: fixed; z-index: 1000;">
    <div class="p-4 text-center border-bottom border-secondary mb-3">
        <h5 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 1.5px; color: #f3f4f6;">Quản Lý <span class="fs-6 opacity-75">Hotel</span></h5>
    </div>
    
    <div class="p-3">
        <div class="small text-uppercase fw-bold mb-2 px-3" style="font-size: 10px; color: #9ca3af; letter-spacing: 1px;">Thống kê</div>
        <nav class="nav flex-column gap-1 mb-4">
            <a href="report.php" class="nav-link adm-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'report.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie me-3 opacity-75"></i>Doanh thu
            </a>
        </nav>

        <div class="small text-uppercase fw-bold mb-2 px-3" style="font-size: 10px; color: #9ca3af; letter-spacing: 1px;">Vận hành</div>
        <nav class="nav flex-column gap-1 mb-4">
            <a href="rooms_mgmt.php" class="nav-link adm-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'rooms_mgmt.php') ? 'active' : ''; ?>">
                <i class="fas fa-door-open me-3 opacity-75"></i>Danh sách phòng
            </a>
            
            <a href="service_mgmt.php" class="nav-link adm-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'service_mgmt.php') ? 'active' : ''; ?>">
                <i class="fas fa-concierge-bell me-3 opacity-75"></i>Quản lý Dịch vụ
            </a>

            <a href="users_mgmt.php" class="nav-link adm-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'users_mgmt.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-lock me-3 opacity-75"></i>Tài khoản Lễ tân
            </a>
        </nav>

        <div class="small text-uppercase fw-bold mb-2 px-3" style="font-size: 10px; color: #9ca3af; letter-spacing: 1px;">Nội dung Web</div>
        <nav class="nav flex-column gap-1 mb-4">
            <a href="news_mgmt.php" class="nav-link adm-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'news_mgmt.php') ? 'active' : ''; ?>">
                <i class="fas fa-newspaper me-3 opacity-75"></i>Tin tức & Sự kiện
            </a>
            <a href="gallery_mgmt.php" class="nav-link adm-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'gallery_mgmt.php') ? 'active' : ''; ?>">
                <i class="fas fa-images me-3 opacity-75"></i>Album ảnh
            </a>
        </nav>

        <hr class="border-secondary my-3 opacity-50">
        
        <nav class="nav flex-column gap-1">
            <a href="../auth/logout.php" class="nav-link adm-nav-item text-danger py-2 fw-bold">
                <i class="fas fa-power-off me-3"></i>Đăng xuất
            </a>
        </nav>
    </div>
</div>

<style>
/* GIỮ NGUYÊN CSS CỦA HUY */
.adm-nav-item { color: #d1d5db !important; padding: 12px 18px !important; border-radius: 8px; transition: 0.2s; font-weight: 500; font-size: 14px; }
.adm-nav-item:hover { background: #374151; color: #fff !important; }
.adm-nav-item.active { background: #374151; color: #60a5fa !important; font-weight: 600; border-left: 3px solid #60a5fa; }
</style>