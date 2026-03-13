<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';

if ($_POST) {
    $hoTen       = trim($_POST['hoTen']);
    $email       = trim($_POST['email']);
    $sdt         = $_POST['soDienThoai']; // đổi tên biến cho dễ
    $matKhau     = password_hash($_POST['matKhau'], PASSWORD_DEFAULT);

    try {
        $pdo->beginTransaction();

        // Kiểm tra trùng email hoặc sđt – SỬA CỘT sdt
        $check = $pdo->prepare("SELECT COUNT(*) FROM khachhang WHERE email = ? OR sdt = ?");
        $check->execute([$email, $sdt]);
        if ($check->fetchColumn() > 0) {
            $_SESSION['error_msg'] = "Email hoặc số điện thoại đã tồn tại!";
            header("Location: register.php");
            exit();
        }

        // Tạo mã khách tự động KH00001, KH00002... – SỬA 'KH' ĐÚNG
        $stmt = $pdo->query("SELECT maKH FROM khachhang ORDER BY maKH DESC LIMIT 1");
        $last = $stmt->fetchColumn();
        $newNumber = $last ? (intval(substr($last, 2)) + 1) : 1;
        $maKH = 'KH' . str_pad($newNumber, 5, '0', STR_PAD_LEFT);

        // Insert khách hàng – SỬA CỘT sdt
        $sql = "INSERT INTO khachhang (maKH, hoTen, sdt, email, matKhau, ngayDangKy) 
                VALUES (?, ?, ?, ?, ?, CURDATE())";
        $pdo->prepare($sql)->execute([$maKH, $hoTen, $sdt, $email, $matKhau]);

        // TỰ ĐỘNG TẠO THẺ THÀNH VIÊN – SỬA 'THE' ĐÚNG
        $stmt = $pdo->query("SELECT maThe FROM thethanhvien ORDER BY maThe DESC LIMIT 1");
        $lastThe = $stmt->fetchColumn();
        $numThe = $lastThe ? (int)substr($lastThe, 3) + 1 : 1;
        $maThe = 'THE' . str_pad($numThe, 3, '0', STR_PAD_LEFT);

        $pdo->prepare("INSERT INTO thethanhvien (maThe, maKH, soDu, diemTichLuy, tinhThai) 
                       VALUES (?, ?, 0, 0, 'ACTIVE')")->execute([$maThe, $maKH]);

        $pdo->commit();

        // Lưu tạm để hiện thông báo
        $_SESSION['maKH_temp'] = $maKH;
        $_SESSION['maThe_temp'] = $maThe;

        header("Location: register.php?success=1");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Lỗi đăng ký: " . $e->getMessage());
        $_SESSION['error_msg'] = "Lỗi hệ thống, vui lòng thử lại!";
        header("Location: register.php");
        exit();
    }
}
?>