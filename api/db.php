<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "test1"; // Đổi theo tên database của bạn

$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die(json_encode(["error" => "Kết nối thất bại: " . $conn->connect_error]));
}
echo "Thanh Cong"
?>
