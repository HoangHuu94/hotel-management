<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Cắt bỏ khoảng trắng thừa
    $username_input = trim($_POST['username']); 
    $password_input = trim($_POST['password']);

    // 2. Sửa lại tên biến bind từ :user thành :uname (để tránh trùng từ khóa USER của Oracle)
    $sql = "SELECT EmployeeID, FullName, Role, Password FROM Employee 
            WHERE Username = :uname";
    
    $stid = oci_parse($conn, $sql);
    
    // Lưu ý: Trong hàm oci_bind_by_name, tham số thứ 2 nên có dấu hai chấm ":"
    oci_bind_by_name($stid, ":uname", $username_input);
    
    $result = oci_execute($stid);

    if (!$result) {
        $e = oci_error($stid);
        die("Lỗi thực thi SQL: " . $e['message']);
    }

    $row = oci_fetch_array($stid, OCI_ASSOC);

    if ($row) {
        // 3. So sánh mật khẩu (Phân biệt hoa thường)
        if ($row['PASSWORD'] === $password_input) {
            $_SESSION['user_id']   = $row['EMPLOYEEID'];
            $_SESSION['full_name'] = $row['FULLNAME'];
            $_SESSION['role']      = strtoupper($row['ROLE']); 

            if ($_SESSION['role'] == 'ADMIN') {
                header("Location: ../admin/report.php");
            } else if ($_SESSION['role'] == 'RECEPTIONIST') {
                header("Location: ../receptionist/dashboard.php");
            } else {
                header("Location: login.php?error=role_khong_hop_le");
            }
            exit();
        } else {
            // Sai Pass
            echo "<script>alert('Mật khẩu không chính xác!'); window.location='login.php';</script>";
            exit();
        }
    } else {
        // Sai User
        echo "<script>alert('Tài khoản [ $username_input ] không tồn tại!'); window.location='login.php';</script>";
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>