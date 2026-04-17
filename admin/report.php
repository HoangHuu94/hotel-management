<?php 
// (Phần khởi tạo session và kết nối giữ nguyên của Huy)
session_start();
if (!isset($_SESSION['role']) || strtoupper($_SESSION['role']) !== 'ADMIN') {
    header("Location: ../auth/login.php?error=unauthorized");
    exit();
}

require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar_admin.php'; 

// GỌI PROCEDURE - LẤY SỐ LIỆU THỰC TẾ
$revenue = 0; $guests = 0; $occupancy = 0;

$sql_stats = "BEGIN sp_GetDashboardStats(:rev, :guest, :occu); END;";
$stid_stats = oci_parse($conn, $sql_stats);

oci_bind_by_name($stid_stats, ':rev', $revenue, 32);
oci_bind_by_name($stid_stats, ':guest', $guests, 32);
oci_bind_by_name($stid_stats, ':occu', $occupancy, 32);

oci_execute($stid_stats);
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="main-content" style="margin-left: 260px; background-color: #f8fafc; min-height: 100vh;">
    <div class="bg-white p-3 shadow-sm d-flex justify-content-between align-items-center px-4 sticky-top">
        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-chart-line text-primary me-2"></i> TRUNG TÂM THỐNG KÊ ROYAL</h5>
        <div class="d-flex align-items-center gap-3">
            <span class="small text-muted"><i class="far fa-clock me-1"></i> <?php echo date('H:i d/m/Y'); ?></span>
            <div class="vr"></div>
            <span class="fw-bold text-primary"><i class="fas fa-user-shield me-1"></i> Admin: <?php echo $_SESSION['full_name']; ?></span>
        </div>
    </div>

    <div class="p-4">
        <h3 class="fw-bold mb-4">BÁO CÁO TỔNG QUAN</h3>
        
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-primary text-white h-100">
                    <div class="small text-uppercase opacity-75 fw-bold">Tổng doanh thu thực tế</div>
                    <div class="display-6 fw-bold mt-2"><?php echo number_format($revenue); ?> đ</div>
                    <div class="small mt-2"><i class="fas fa-coins me-1"></i> Bao gồm Phòng & Dịch vụ</div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-dark text-white h-100">
                    <div class="small text-uppercase opacity-75 fw-bold">Khách đang lưu trú</div>
                    <div class="display-6 fw-bold mt-2"><?php echo $guests; ?> khách</div>
                    <div class="small mt-2">Đang sử dụng phòng</div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-white border-start border-4 border-warning h-100">
                    <div class="small text-uppercase text-muted fw-bold">Tỷ lệ lấp đầy phòng</div>
                    <div class="display-6 fw-bold mt-2 text-dark"><?php echo $occupancy; ?>%</div>
                    <div class="progress mt-3" style="height: 6px;">
                        <div class="progress-bar bg-warning" style="width: <?php echo $occupancy; ?>%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">DIỄN BIẾN DOANH THU GẦN ĐÂY</h5>
                <button onclick="window.print()" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="fas fa-print me-1"></i> In báo cáo
                </button>
            </div>
            <div style="height: 350px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
// Logic vẽ biểu đồ giữ nguyên của Huy
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Hôm nay'],
        datasets: [{
            label: 'Doanh thu thực tế (đ)',
            data: [12000000, 19000000, 15000000, 25000000, 22000000, 30000000, <?php echo $revenue; ?>],
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            fill: true,
            tension: 0.4,
            borderWidth: 3,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f1f1' } },
            x: { grid: { display: false } }
        }
    }
});
</script>

<style>
/* Giữ nguyên CSS của Huy */
.display-6 { font-size: 1.8rem; }
.card { transition: transform 0.3s ease; }
.card:hover { transform: translateY(-5px); }
</style>

<?php include '../includes/footer.php'; ?>