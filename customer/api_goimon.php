<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['maKH'])) {
    echo json_encode(['error' => 'Chưa đăng nhập']);
    exit();
}

$maKH = $_SESSION['maKH'];
$maDV = $_POST['maDV'] ?? '';

if (!$maDV) {
    echo json_encode(['error' => 'Thiếu mã dịch vụ']);
    exit();
}

try {
    $pdo->beginTransaction();

    // MÃ ĐƠN SIÊU DUY NHẤT – KHÔNG BAO GIỜ TRÙNG (microtime + uniqid)
    $maDon = 'DH' . uniqid() . rand(10,99);

    // Tạo đơn hàng
    $pdo->prepare("INSERT INTO donhang (maDon, maKH, thoiGian, trangThai) VALUES (?, ?, NOW(), 'PENDING')")
        ->execute([$maDon, $maKH]);

    // Thêm món
    $pdo->prepare("INSERT INTO chitietdonhang (maDon, maDV, soLuong, donGia)
                   SELECT ?, maDV, 1, donGia FROM dichvu WHERE maDV = ?")
        ->execute([$maDon, $maDV]);

    $pdo->commit();

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Lỗi gọi món: " . $e->getMessage());
    echo json_encode(['error' => 'Lỗi hệ thống']);
}
?>