<?php
include "db.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $result = $conn->query("SELECT * FROM DonViTinh");
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $MaDVT = $input['MaDVT'];
        $TenDVT = $input['TenDVT'];
        $sql = "INSERT INTO DonViTinh (MaDVT, TenDVT) VALUES ('$MaDVT', '$TenDVT')";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        $MaDVT = $input['MaDVT'];
        $TenDVT = $input['TenDVT'];
        $sql = "UPDATE DonViTinh SET TenDVT='$TenDVT' WHERE MaDVT='$MaDVT'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'DELETE':
        $input = json_decode(file_get_contents('php://input'), true);
        $MaDVT = $input['MaDVT'];
        $sql = "DELETE FROM DonViTinh WHERE MaDVT='$MaDVT'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    default:
        echo json_encode(["error" => "Phương thức không hợp lệ"]);
}
?>
