<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['maKH'])) {
    echo json_encode(['error' => 'Chưa đăng nhập']);
    exit();
}

$maKH = $_SESSION['maKH'];

try {
    // Số dư
    $stmt = $pdo->prepare("SELECT soDu FROM thethanhvien WHERE maKH = ?");
    $stmt->execute([$maKH]);
    $soDu = $stmt->fetchColumn() ?: 0;

    // Máy đang dùng
    $mayDangDung = 'Chưa mở máy';
    $thoiGianChoi = 0;
    $stmt = $pdo->prepare("SELECT m.tenMay, TIMESTAMPDIFF(MINUTE, p.thoiGianBatDau, NOW()) AS phut
                           FROM phienchoi p
                           JOIN may m ON p.maMay = m.maMay
                           WHERE p.maKH = ? AND p.trangThaiPhien = 'RUNNING'");
    $stmt->execute([$maKH]);
    if ($row = $stmt->fetch()) {
        $mayDangDung = $row['tenMay'];
        $thoiGianChoi = (int)$row['phut'];
    }

    // MENU DỊCH VỤ
    $dichVu = $pdo->query("SELECT maDV, tenDV, donGia, anhDV FROM dichvu WHERE trangThai != 'OUT_OF_STOCK'")->fetchAll(PDO::FETCH_ASSOC);

    // LỊCH SỬ GỌI MÓN – SỬA ĐÚNG TÊN BẢNG + CỘT
    $lichSu = $pdo->prepare("
        SELECT dv.tenDV, ct.soLuong, DATE_FORMAT(dh.thoiGian, '%H:%i') AS gio
        FROM donhang dh
        JOIN chitietdonhang ct ON dh.maDon = ct.maDon
        JOIN dichvu dv ON ct.maDV = dv.maDV
        WHERE dh.maKH = ? AND DATE(dh.thoiGian) = CURDATE()
        ORDER BY dh.thoiGian DESC
    ");
    $lichSu->execute([$maKH]);
    $ls = $lichSu->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'soDu' => (int)$soDu,
        'mayDangDung' => $mayDangDung,
        'thoiGianChoi' => $thoiGianChoi,
        'dichVu' => $dichVu,
        'lichSu' => $ls
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    error_log("API Customer lỗi: " . $e->getMessage());
    echo json_encode(['error' => 'Lỗi server']);
}
?>