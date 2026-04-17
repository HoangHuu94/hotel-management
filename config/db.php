<?php
// Bật hiển thị lỗi để biết nó sai ở đâu
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = oci_connect("Huy", "123", "localhost:1521/ORCL21PDB1", 'UTF8');

if (!$conn) {
    $e = oci_error();
    die("❌ Lỗi kết nối Oracle: " . $e['message']);
}
?>