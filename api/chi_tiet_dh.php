<?php
include "db.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET': // Lấy chi tiết đơn hàng (kèm tên SP)
        $SoDH = $_GET['SoDH'] ?? null;
        $sql = "SELECT ct.*, sp.TenSP 
                FROM ChiTietDH ct 
                LEFT JOIN SanPham sp ON ct.MaSP = sp.MaSP";
        if ($SoDH) $sql .= " WHERE ct.SoDH = '$SoDH'";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode($data);
        break;

    case 'POST': // Thêm chi tiết đơn hàng
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "INSERT INTO ChiTietDH (SoDH, MaSP, SoLuong, Gia)
                VALUES ('{$input['SoDH']}', '{$input['MaSP']}', '{$input['SoLuong']}', '{$input['Gia']}')";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'PUT': // Cập nhật chi tiết đơn hàng
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "UPDATE ChiTietDH SET 
                    SoLuong='{$input['SoLuong']}',
                    Gia='{$input['Gia']}'
                WHERE SoDH='{$input['SoDH']}' AND MaSP='{$input['MaSP']}'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'DELETE': // Xóa chi tiết đơn hàng
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "DELETE FROM ChiTietDH WHERE SoDH='{$input['SoDH']}' AND MaSP='{$input['MaSP']}'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    default:
        echo json_encode(["error" => "Phương thức không hợp lệ"]);
}
?>
