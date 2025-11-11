<?php
include "db.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET': // Lấy tất cả danh mục
        $result = $conn->query("SELECT * FROM DanhMuc");
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    case 'POST': // Thêm danh mục
        $input = json_decode(file_get_contents('php://input'), true);
        $MaDM = $input['MaDM'];
        $TenDM = $input['TenDM'];
        $sql = "INSERT INTO DanhMuc (MaDM, TenDM) VALUES ('$MaDM', '$TenDM')";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'PUT': // Sửa danh mục
        $input = json_decode(file_get_contents('php://input'), true);
        $MaDM = $input['MaDM'];
        $TenDM = $input['TenDM'];
        $sql = "UPDATE DanhMuc SET TenDM='$TenDM' WHERE MaDM='$MaDM'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'DELETE': // Xóa danh mục
        $input = json_decode(file_get_contents('php://input'), true);
        $MaDM = $input['MaDM'];
        $sql = "DELETE FROM DanhMuc WHERE MaDM='$MaDM'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    default:
        echo json_encode(["error" => "Phương thức không hợp lệ"]);
}
?>
