<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include 'sidebar.php'; 

$booking_id = $_GET['id'] ?? 0;

if ($booking_id == 0) {
    echo "<div class='main-content' style='margin-left: 260px; padding: 100px 50px;'>
            <div class='card border-0 shadow-lg rounded-4 p-5 text-center'>
                <i class='fas fa-receipt fa-4x text-muted mb-4'></i>
                <h3 class='fw-bold text-navy'>THIẾU MÃ HÓA ĐƠN</h3>
                <p class='text-muted'>Vui lòng chọn một phòng đang lưu trú để thực hiện thanh toán.</p>
                <a href='booking_list.php' class='btn btn-navy rounded-pill px-5 mt-3 fw-bold'>QUAY LẠI DANH SÁCH</a>
            </div>
          </div>";
    exit;
}

// --- 1. LẤY THÔNG TIN CHUNG TỪ PACKAGE ---
$p_cursor = oci_new_cursor($conn);
$sql = "BEGIN PKG_HOTEL_LOGIC.sp_GetCheckoutInfo(:bid, :p_cursor); END;";
$stid = oci_parse($conn, $sql);
oci_bind_by_name($stid, ":bid", $booking_id);
oci_bind_by_name($stid, ":p_cursor", $p_cursor, -1, OCI_B_CURSOR);
oci_execute($stid);
oci_execute($p_cursor);
$data = oci_fetch_array($p_cursor, OCI_ASSOC);

if (!$data) {
    echo "<div class='main-content' style='margin-left: 260px; padding: 50px;'>
            <div class='alert alert-danger rounded-4 shadow'>Không tìm thấy dữ liệu cho đơn hàng #$booking_id</div>
          </div>";
    exit;
}

// --- 2. GỌI PROCEDURE LẤY DỊCH VỤ (CURSOR) ---
$p_svc_cursor = oci_new_cursor($conn);
$sql_svc = "BEGIN sp_GetCheckoutServices(:bid, :p_cursor); END;";
$stid_svc = oci_parse($conn, $sql_svc);
oci_bind_by_name($stid_svc, ":bid", $booking_id);
oci_bind_by_name($stid_svc, ":p_cursor", $p_svc_cursor, -1, OCI_B_CURSOR);
oci_execute($stid_svc);
oci_execute($p_svc_cursor);

// --- 3. GỌI PROCEDURE TÍNH TOÁN TỔNG HỢP (ĐỂ LẤY CÁC CON SỐ CHUẨN) ---
$room_total = 0; $service_total = 0; $vat = 0; $final_total = 0; $deposit = 0;
$sql_totals = "BEGIN sp_GetCheckoutTotals(:bid, :room, :svc, :vat, :final, :dep); END;";
$stid_totals = oci_parse($conn, $sql_totals);
oci_bind_by_name($stid_totals, ":bid", $booking_id);
oci_bind_by_name($stid_totals, ":room", $room_total, 32);
oci_bind_by_name($stid_totals, ":svc", $service_total, 32);
oci_bind_by_name($stid_totals, ":vat", $vat, 32);
oci_bind_by_name($stid_totals, ":final", $final_total, 32);
oci_bind_by_name($stid_totals, ":dep", $deposit, 32);
oci_execute($stid_totals);

// FIX LỖI 0 ĐÊM TRÊN GIAO DIỆN HIỂN THỊ
$display_nights = ($data['TOTALNIGHTS'] <= 0) ? 1 : $data['TOTALNIGHTS'];

// Xử lý hoàn tất trả phòng
if (isset($_POST['btn_complete'])) {
    $room_id = $data['ROOMID'];
    $sql_done = "BEGIN PKG_HOTEL_LOGIC.sp_FinalCheckOut(:bid, :rid); END;";
    $stid_done = oci_parse($conn, $sql_done);
    oci_bind_by_name($stid_done, ':bid', $booking_id);
    oci_bind_by_name($stid_done, ':rid', $room_id);
    if (oci_execute($stid_done)) {
        echo "<script>alert('Thanh toán thành công! Phòng hiện đã trống.'); window.location='dashboard.php';</script>";
    }
}
?>

<div class="main-content" style="margin-left: 260px; background-color: #f0f2f5; min-height: 100vh;">
    <div class="p-4 pb-0 d-flex justify-content-between align-items-center">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none">Vận hành</a></li>
                <li class="breadcrumb-item active">Thanh toán hóa đơn</li>
            </ol>
        </nav>
        <div class="text-end">
            <span class="badge bg-white text-navy shadow-sm px-3 py-2 rounded-pill">
                <i class="fas fa-circle text-success me-1 small"></i> Đang xử lý Check-out
            </span>
        </div>
    </div>

    <div class="p-4">
        <form action="" method="POST">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="invoice-paper shadow-lg">
                    <div class="d-flex justify-content-between mb-5">
                        <div>
                            <h2 class="fw-bold text-navy mb-0">ROYAL <span class="text-warning">HOTEL</span></h2>
                            <p class="small text-muted mb-0">30-4, Phường 1, TP. Cao Lãnh, Đồng Tháp</p>
                            <p class="small text-muted">Hotline: 0978 123 456</p>
                        </div>
                        <div class="text-end">
                            <h4 class="fw-bold text-uppercase mb-1">Hóa đơn chi tiết</h4>
                            <p class="text-muted mb-0">Số: #BILL-<?php echo $booking_id; ?></p>
                            <p class="text-muted small">Ngày: <?php echo date('d/m/Y H:i'); ?></p>
                        </div>
                    </div>

                    <div class="row mb-5 py-4 border-top border-bottom border-light">
                        <div class="col-md-6 border-end">
                            <label class="info-label">KHÁCH HÀNG</label>
                            <h5 class="fw-bold text-dark mb-1"><?php echo $data['CUSTOMERNAME']; ?></h5>
                            <p class="small text-muted mb-0"><i class="fas fa-id-card me-2"></i><?php echo $data['IDCARD'] ?? 'Chưa cập nhật'; ?></p>
                            <p class="small text-muted"><i class="fas fa-phone me-2"></i><?php echo $data['PHONE']; ?></p>
                        </div>
                        <div class="col-md-6 ps-md-4">
                            <label class="info-label">CHI TIẾT LƯU TRÚ</label>
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Phòng:</span> <span class="fw-bold text-navy">P.<?php echo $data['ROOMNAME']; ?> (<?php echo $data['TYPENAME']; ?>)</span>
                            </div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Thời gian:</span> <span><?php echo date('d/m/Y', strtotime($data['CHECKINDATE'])); ?> - <?php echo date('d/m/Y', strtotime($data['CHECKOUTDATE'])); ?></span>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span>Tổng số đêm:</span> <span class="badge bg-navy-light text-navy"><?php echo $display_nights; ?> Đêm</span>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="table table-borderless custom-table">
                            <thead class="text-muted small fw-bold text-uppercase border-bottom">
                                <tr>
                                    <th>Hạng mục / Dịch vụ</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-bottom-dashed">
                                    <td class="py-4">
                                        <div class="fw-bold text-dark">Tiền thuê phòng nghỉ</div>
                                        <small class="text-muted">Áp dụng giá theo hạng phòng (Tính tối thiểu 1 đêm)</small>
                                    </td>
                                    <td class="text-center py-4"><?php echo $display_nights; ?></td>
                                    <td class="text-end py-4"><?php echo number_format($data['BASEPRICE']); ?> đ</td>
                                    <td class="text-end py-4 fw-bold"><?php echo number_format($room_total); ?> đ</td>
                                </tr>

                                <?php 
                                $has_svc = false;
                                while ($svc = oci_fetch_array($p_svc_cursor, OCI_ASSOC)): 
                                    $has_svc = true;
                                ?>
                                <tr class="border-bottom-dashed">
                                    <td class="py-3 ps-3">
                                        <div class="text-primary fw-bold"><i class="fas fa-concierge-bell me-2 small"></i><?php echo $svc['SERVICENAME']; ?></div>
                                    </td>
                                    <td class="text-center py-3"><?php echo $svc['QUANTITY']; ?></td>
                                    <td class="text-end py-3"><?php echo number_format($svc['UNITPRICE']); ?> đ</td>
                                    <td class="text-end py-3 fw-bold"><?php echo number_format($svc['AMOUNT']); ?> đ</td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center py-4 opacity-50">
                        <p class="small mb-0">*** Cảm ơn quý khách đã tin tưởng dịch vụ tại Royal Hotel ***</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="bg-navy p-4 text-white">
                        <h5 class="fw-bold mb-0"><i class="fas fa-wallet me-2 text-warning"></i>Tổng kết thanh toán</h5>
                    </div>
                    <div class="p-4 bg-white">
                        <div class="summary-item">
                            <span>Tạm tính (Phòng):</span>
                            <span class="fw-bold"><?php echo number_format($room_total); ?> đ</span>
                        </div>
                        <div class="summary-item">
                            <span>Dịch vụ phát sinh:</span>
                            <span class="fw-bold text-primary">+ <?php echo number_format($service_total); ?> đ</span>
                        </div>
                        <div class="summary-item">
                            <span>Phí dịch vụ & Thuế (8%):</span>
                            <span>+ <?php echo number_format($vat); ?> đ</span>
                        </div>
                        <div class="summary-item text-success fw-bold">
                            <span>Tiền đã cọc trước:</span>
                            <span>- <?php echo number_format($deposit); ?> đ</span>
                        </div>
                        <hr class="dashed my-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold text-navy h5 mb-0">CẦN THU:</span>
                            <span class="h3 fw-bold text-danger mb-0"><?php echo number_format($final_total); ?> đ</span>
                        </div>

                        <label class="form-label small fw-bold text-muted mb-3 text-uppercase">Phương thức thanh toán</label>
                        <div class="payment-methods mb-4">
                            <input type="radio" class="btn-check" name="pay_method" id="pay_cash" checked>
                            <label class="btn btn-outline-light text-dark shadow-none w-100 mb-2 text-start p-3 rounded-3 border-2" for="pay_cash">
                                <i class="fas fa-money-bill-wave me-3 text-success"></i> Tiền mặt
                            </label>

                            <input type="radio" class="btn-check" name="pay_method" id="pay_card">
                            <label class="btn btn-outline-light text-dark shadow-none w-100 mb-2 text-start p-3 rounded-3 border-2" for="pay_card">
                                <i class="fas fa-credit-card me-3 text-primary"></i> Quẹt thẻ ATM/Credit
                            </label>

                            <input type="radio" class="btn-check" name="pay_method" id="pay_bank">
                            <label class="btn btn-outline-light text-dark shadow-none w-100 text-start p-3 rounded-3 border-2" for="pay_bank">
                                <i class="fas fa-university me-3 text-info"></i> Chuyển khoản qua QR
                            </label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="btn_complete" class="btn btn-navy btn-lg rounded-pill fw-bold py-3 shadow">
                                XÁC NHẬN TRẢ PHÒNG <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                            <button type="button" onclick="window.print()" class="btn btn-link text-decoration-none text-muted fw-bold">
                                <i class="fas fa-print me-2"></i> In bản nháp hóa đơn
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>

<style>
/* GIỮ NGUYÊN CSS CỦA HUY */
.text-navy { color: #002d55; }
.bg-navy { background: #002d55; }
.bg-navy-light { background: #eef2ff; }
.btn-navy { background: #002d55; color: #fff; }
.btn-navy:hover { background: #004080; color: #fff; transform: translateY(-2px); }

.invoice-paper {
    background: #fff;
    padding: 50px;
    border-radius: 4px;
    position: relative;
    border-top: 5px solid #002d55;
}
.invoice-paper::after {
    content: ""; position: absolute; bottom: -10px; left: 0; right: 0; height: 10px;
    background-image: radial-gradient(circle at 10px -5px, transparent 12px, #fff 13px);
    background-size: 20px 20px;
}

.info-label { display: block; font-size: 11px; font-weight: 800; color: #94a3b8; letter-spacing: 1.5px; margin-bottom: 10px; }
.custom-table th { border: none; padding-bottom: 20px; }
.border-bottom-dashed { border-bottom: 1px dashed #e2e8f0 !important; }
.summary-item { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 15px; }
.dashed { border-top: 2px dashed #f1f5f9; }
.btn-check:checked + .btn-outline-light { border-color: #002d55 !important; background-color: #f8fafc !important; font-weight: bold; }

@media print {
    .main-content { margin-left: 0 !important; background: white !important; }
    .sidebar, .btn-navy, .payment-methods, .breadcrumb { display: none !important; }
    .invoice-paper { box-shadow: none !important; border: 1px solid #eee; }
    .col-lg-8 { width: 100% !important; }
}
</style>

<?php include '../includes/footer.php'; ?>