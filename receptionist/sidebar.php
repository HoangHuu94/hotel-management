<div class="reception-sidebar shadow-sm" style="width: 260px; min-height: 100vh; background: #1e293b; color: #f8fafc; position: fixed; z-index: 1000;">
    <div class="p-4 text-center border-bottom border-secondary mb-3">
        <h5 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 1px; color: #38bdf8;">Lễ Tân <span class="text-white fs-6">Hotel</span></h5>
    </div>
    
    <div class="p-3">
        <nav class="nav flex-column gap-2">
            <a href="dashboard.php" class="nav-link rec-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-th-large me-3"></i>Sơ đồ phòng
            </a>

            <a href="checkin.php" class="nav-link rec-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'checkin.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-plus me-3"></i>Nhận phòng (Check-in)
            </a>

            <a href="checkout.php" class="nav-link rec-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'checkout.php') ? 'active' : ''; ?>">
                <i class="fas fa-sign-out-alt me-3"></i>Trả phòng (Check-out)
            </a>

            <a href="booking_list.php" class="nav-link rec-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'booking_list.php') ? 'active' : ''; ?>">
                <i class="fas fa-list-ul me-3"></i>Danh sách đặt trước
            </a>

            <a href="customers.php" class="nav-link rec-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'customers.php') ? 'active' : ''; ?>">
                <i class="fas fa-users me-3"></i>Khách đang ở
            </a>

            <hr class="border-secondary my-3">

            <a href="../public/index.php" class="nav-link rec-nav-item text-info">
                <i class="fas fa-external-link-alt me-3"></i>Ra trang chủ khách
            </a>
        </nav>
    </div>
</div>

<style>
/* Giữ nguyên Style cũ của Huy */
.rec-nav-item { color: #94a3b8 !important; padding: 12px 18px !important; border-radius: 10px; transition: 0.3s; font-weight: 500; font-size: 14px; }
.rec-nav-item:hover { background: #334155; color: #fff !important; transform: translateX(5px); }
.rec-nav-item.active { background: #38bdf8; color: #fff !important; box-shadow: 0 4px 12px rgba(56, 189, 248, 0.3); }
</style>