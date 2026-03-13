<?php
session_start();
require_once '../config/database.php'; // đường dẫn đúng từ auth/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email   = trim($_POST['email'] ?? '');
    $matkhau = $_POST['matkhau'] ?? '';
    $role    = $_POST['role'] ?? '';

    if (empty($email) || empty($matkhau) || empty($role)) {
        header("Location: login.php?error=empty");
        exit();
    }

    try {
        if ($role === 'admin') {
            $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($matkhau, $user['matKhau'])) {
                $_SESSION['admin'] = $user['maAdmin'];
                $_SESSION['admin_name'] = $user['hoTen'];
                $_SESSION['level'] = 'admin';
                header("Location: ../admin/index1.php");
                exit();
            } else {
                header("Location: login.php?error=invalid");
                exit();
            }
        }

        elseif ($role === 'staff') {
            $stmt = $pdo->prepare("SELECT * FROM nhanvien WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($matkhau, $user['matKhau'])) {
                if ($user['dangLamViec'] != 1) {
                    header("Location: login.php?error=locked");
                    exit();
                }

                $_SESSION['staff'] = true;
                $_SESSION['nhanvien'] = $user['maNV'];
                $_SESSION['hoTenNV'] = $user['hoTen'];
                $_SESSION['level'] = 'staff';
                header("Location: ../staff/index3.php");
                exit();
            } else {
                header("Location: login.php?error=invalid");
                exit();
            }
        }

        elseif ($role === 'customer') {
            $stmt = $pdo->prepare("SELECT k.*, t.soDu, t.diemTichLuy 
                                    FROM khachhang k 
                                    LEFT JOIN thethanhvien t ON k.maKH = t.maKH 
                                    WHERE k.email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($matkhau, $user['matKhau'])) {
                $_SESSION['customer'] = true;
                $_SESSION['maKH'] = $user['maKH'];
                $_SESSION['hoTenKH'] = $user['hoTen'];
                $_SESSION['soDu'] = $user['soDu'] ?? 0;
                $_SESSION['diemTichLuy'] = $user['diemTichLuy'] ?? 0;
                $_SESSION['level'] = 'customer';
                header("Location: ../customer/index2.php");
                exit();
            } else {
                header("Location: login.php?error=invalid");
                exit();
            }
        }

        // Nếu role không hợp lệ
        header("Location: login.php?error=role");
        exit();

    } catch (Exception $e) {
        error_log("Lỗi login: " . $e->getMessage());
        header("Location: login.php?error=system");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>