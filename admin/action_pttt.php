<?php
session_start();
if (!isset($_SESSION['admin'])) exit();
require_once dirname(__DIR__) . '/config/database.php';

// Lấy dữ liệu để sửa
if (isset($_GET['get'])) {
    $stmt = $pdo->prepare("SELECT * FROM phuongthucthanhtoan WHERE maPTTT = ?");
    $stmt->execute([$_GET['get']]);
    header('Content-Type: application/json');
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC) ?: []);
    exit();
}

// Bật/tắt
if (isset($_POST['toggle'])) {
    $maPTTT = $_POST['toggle'];
    $stmt = $pdo->prepare("SELECT trangThai FROM phuongthucthanhtoan WHERE maPTTT = ?");
    $stmt->execute([$maPTTT]);
    $current = $stmt->fetchColumn();
    $new = $current === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';
    $pdo->prepare("UPDATE phuongthucthanhtoan SET trangThai = ? WHERE maPTTT = ?")
        ->execute([$new, $maPTTT]);
    exit();
}

// Lưu (thêm/sửa)
if ($_POST && isset($_POST['tenPTTT'])) {
    $maPTTT = strtoupper(trim($_POST['maPTTT']));
    $tenPTTT = trim($_POST['tenPTTT']);
    $moTa = $_POST['moTa'] ?? '';
    $status = isset($_POST['trangThai']) ? 'ACTIVE' : 'INACTIVE';

    $check = $pdo->prepare("SELECT 1 FROM phuongthucthanhtoan WHERE maPTTT = ?");
    $check->execute([$maPTTT]);
    if ($check->fetchColumn()) {
        $pdo->prepare("UPDATE phuongthucthanhtoan SET tenPTTT=?, moTa=?, trangThai=? WHERE maPTTT=?")
            ->execute([$tenPTTT, $moTa, $status, $maPTTT]);
    } else {
        $pdo->prepare("INSERT INTO phuongthucthanhtoan (maPTTT, tenPTTT, moTa, trangThai) VALUES (?,?,?,?)")
            ->execute([$maPTTT, $tenPTTT, $moTa, $status]);
    }
}
header("Location: ql_thanhtoan.php");
exit();