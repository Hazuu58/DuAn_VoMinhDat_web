<?php
include "db.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET': // Lấy danh sách nhân viên
        $result = $conn->query("SELECT * FROM NhanVien");
        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode($data);
        break;

    case 'POST': // Thêm nhân viên
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "INSERT INTO NhanVien (MaNV, HoTen, GioiTinh, NamSinh, NgayVaoLam)
                VALUES ('{$input['MaNV']}', '{$input['HoTen']}', '{$input['GioiTinh']}', '{$input['NamSinh']}', '{$input['NgayVaoLam']}')";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'PUT': // Sửa nhân viên
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "UPDATE NhanVien SET 
                    HoTen='{$input['HoTen']}',
                    GioiTinh='{$input['GioiTinh']}',
                    NamSinh='{$input['NamSinh']}',
                    NgayVaoLam='{$input['NgayVaoLam']}'
                WHERE MaNV='{$input['MaNV']}'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'DELETE': // Xóa nhân viên
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "DELETE FROM NhanVien WHERE MaNV='{$input['MaNV']}'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    default:
        echo json_encode(["error" => "Phương thức không hợp lệ"]);
}
?>
