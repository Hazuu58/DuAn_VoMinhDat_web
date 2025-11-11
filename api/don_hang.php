<?php
include "db.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET': // Lấy danh sách đơn hàng (kèm tên nhân viên)
        $sql = "SELECT dh.*, nv.HoTen AS TenNhanVien
                FROM DonHang dh
                LEFT JOIN NhanVien nv ON dh.MaNV = nv.MaNV";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode($data);
        break;

    case 'POST': // Thêm đơn hàng
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "INSERT INTO DonHang (SoDH, NgayTao, GiamGia, MaNV)
                VALUES ('{$input['SoDH']}', '{$input['NgayTao']}', '{$input['GiamGia']}', '{$input['MaNV']}')";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'PUT': // Cập nhật đơn hàng
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "UPDATE DonHang SET 
                    NgayTao='{$input['NgayTao']}',
                    GiamGia='{$input['GiamGia']}',
                    MaNV='{$input['MaNV']}'
                WHERE SoDH='{$input['SoDH']}'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'DELETE': // Xóa đơn hàng
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "DELETE FROM DonHang WHERE SoDH='{$input['SoDH']}'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    default:
        echo json_encode(["error" => "Phương thức không hợp lệ"]);
}
?>
