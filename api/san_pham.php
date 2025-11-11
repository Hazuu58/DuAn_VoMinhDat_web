<?php
include "db.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET': // Lấy danh sách sản phẩm kèm danh mục & đơn vị tính
        $sql = "SELECT sp.*, dm.TenDM, dvt.TenDVT
                FROM SanPham sp
                LEFT JOIN DanhMuc dm ON sp.MaDM = dm.MaDM
                LEFT JOIN DonViTinh dvt ON sp.MaDVT = dvt.MaDVT";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    case 'POST': // Thêm sản phẩm
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "INSERT INTO SanPham (MaSP, TenSP, GiaBan, GiaGiamGia, CachDung, NhaSanXuat, ThanhPhan, CongDung, MaDM, MaDVT)
                VALUES ('{$input['MaSP']}', '{$input['TenSP']}', '{$input['GiaBan']}', '{$input['GiaGiamGia']}',
                        '{$input['CachDung']}', '{$input['NhaSanXuat']}', '{$input['ThanhPhan']}', '{$input['CongDung']}',
                        '{$input['MaDM']}', '{$input['MaDVT']}')";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'PUT': // Cập nhật sản phẩm
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "UPDATE SanPham SET 
                    TenSP='{$input['TenSP']}',
                    GiaBan='{$input['GiaBan']}',
                    GiaGiamGia='{$input['GiaGiamGia']}',
                    CachDung='{$input['CachDung']}',
                    NhaSanXuat='{$input['NhaSanXuat']}',
                    ThanhPhan='{$input['ThanhPhan']}',
                    CongDung='{$input['CongDung']}',
                    MaDM='{$input['MaDM']}',
                    MaDVT='{$input['MaDVT']}'
                WHERE MaSP='{$input['MaSP']}'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    case 'DELETE': // Xóa sản phẩm
        $input = json_decode(file_get_contents('php://input'), true);
        $sql = "DELETE FROM SanPham WHERE MaSP='{$input['MaSP']}'";
        echo json_encode(["success" => $conn->query($sql)]);
        break;

    default:
        echo json_encode(["error" => "Phương thức không hợp lệ"]);
}
?>
