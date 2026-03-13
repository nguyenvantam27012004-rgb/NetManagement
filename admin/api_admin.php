<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

// Kiểm tra quyền (admin hoặc nhân viên có quyền xem báo cáo)
if (!isset($_SESSION['admin']) && 
    (!isset($_SESSION['staff']) || 
     !($pdo->query("SELECT quyenXemBaoCao FROM nhanvien WHERE maNV='{$_SESSION['staff']}'")->fetchColumn() ?? 0))) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// 1. Doanh thu hôm nay (giờ chơi + dịch vụ + nạp tiền)
$today = date('Y-m-d');

$doanhThuGio = $pdo->query("SELECT COALESCE(SUM(tienDaTru),0) FROM phienchoi 
                            WHERE DATE(thoiGianKetThuc)='$today' AND trangThaiPhien='FINISHED'")->fetchColumn() ?: 0;

$dichVu = 0;
try {
    $dichVu = $pdo->query("SELECT COALESCE(SUM(ct.soLuong * dv.donGia),0) 
                           FROM chitietdonhang ct 
                           JOIN donhang dh ON ct.maDon = dh.maDon 
                           JOIN dichvu dv ON ct.maDV = dv.maDV 
                           WHERE DATE(dh.thoiGian)='$today'")->fetchColumn() ?: 0;
} catch (Exception $e) { $dichVu = 0; }

$napTien = $pdo->query("SELECT COALESCE(SUM(soTienNap),0) FROM naptien WHERE DATE(thoiGianNap)='$today'")->fetchColumn() ?: 0;

$doanhThuNgay = $doanhThuGio + $dichVu + $napTien;

// 2. Máy đang hoạt động + tổng máy
$mayDangChoi = $pdo->query("SELECT COUNT(*) FROM may WHERE trangThai = 'IN_USE'")->fetchColumn();
$tongMay = $pdo->query("SELECT COUNT(*) FROM may")->fetchColumn();

// 3. Khách đang chơi
$khachDangChoi = $pdo->query("SELECT COUNT(DISTINCT maKH) FROM phienchoi WHERE trangThaiPhien = 'RUNNING'")->fetchColumn();
// 4. Đơn món mới (giả sử có bảng DonHang với trạng thái PENDING)
$donMoi = [];
try {
    $donMoiQuery = $pdo->query("SELECT dh.maDon, m.tenMay, dv.tenDV, ct.soLuong, k.hoTen 
                                FROM donhang dh 
                                JOIN may m ON dh.maMay = m.maMay 
                                JOIN chitietdonhang ct ON dh.maDon = ct.maDon 
                                JOIN dichvu dv ON ct.maDV = dv.maDV 
                                LEFT JOIN khachhang k ON dh.maKH = k.maKH 
                                WHERE dh.trangThai = 'PENDING' 
                                ORDER BY dh.thoiGian DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
    $donMoi = $donMoiQuery;
} catch (Exception $e) { $donMoi = []; }

// 5. Danh sách máy realtime
$mayList = $pdo->query("SELECT m.maMay, m.tenMay, m.trangThai, 
                        p.thoiGianBatDau, p.thoiGianKetThuc, 
                        TIMESTAMPDIFF(MINUTE, p.thoiGianBatDau, COALESCE(p.thoiGianKetThuc, NOW())) AS thoiGianChoi,
                        p.tienDaTru AS tienHienTai,
                        k.hoTen
                        FROM may m 
                        LEFT JOIN phienchoi p ON m.maMay = p.maMay AND p.trangThaiPhien = 'RUNNING'
                        LEFT JOIN khachhang k ON p.maKH = k.maKH 
                        ORDER BY m.maMay")->fetchAll(PDO::FETCH_ASSOC);

// 6. Biểu đồ doanh thu 7 ngày gần nhất
$chart7ngay = ['labels' => [], 'data' => []];
for ($i = 6; $i >= 0; $i--) {
    $ngay = date('Y-m-d', strtotime("-$i days"));
    $label = date('d/m', strtotime($ngay));

    $dtNgay = $pdo->query("SELECT COALESCE(SUM(tienDaTru),0) FROM phienchoi 
                           WHERE DATE(thoiGianKetThuc)='$ngay' AND trangThaiPhien='FINISHED'")->fetchColumn() ?: 0;

    $dvNgay = 0;
    try {
        $dvNgay = $pdo->query("SELECT COALESCE(SUM(ct.soLuong * dv.donGia),0) 
                               FROM chitietdonhang ct 
                               JOIN donhang dh ON ct.maDon = dh.maDon 
                               JOIN dichvu dv ON ct.maDV = dv.maDV 
                               WHERE DATE(dh.thoiGian)='$ngay'")->fetchColumn() ?: 0;
    } catch (Exception $e) {}

    $napNgay = $pdo->query("SELECT COALESCE(SUM(soTienNap),0) FROM naptien WHERE DATE(thoiGianNap)='$ngay'")->fetchColumn() ?: 0;
    $tongNgay = $dtNgay + $dvNgay + $napNgay;

    $chart7ngay['labels'][] = $label;
    $chart7ngay['data'][] = $tongNgay;
}

// Trả JSON
echo json_encode([
    'doanhThuNgay' => $doanhThuNgay,
    'mayDangChoi' => (int)$mayDangChoi,
    'tongMay' => (int)$tongMay,
    'khachDangChoi' => (int)$khachDangChoi,
    'donMoi' => $donMoi,
    'may' => $mayList,
    'chart7ngay' => $chart7ngay
]);