<?php
session_start();
if (!isset($_SESSION['staff']) && !isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once dirname(__DIR__) . '/config/database.php';
require_once 'check_permission.php';
// Lấy tên nhân viên đang đăng nhập
$tenNV = $_SESSION['staff'] ?? $_SESSION['admin'] ?? 'Nhân viên';
// Đếm nhanh số liệu
$tongKhach = $pdo->query("SELECT COUNT(*) FROM khachhang")->fetchColumn();
$tongThe   = $pdo->query("SELECT COUNT(*) FROM thethanhvien")->fetchColumn();
$tongMayDangChoi = $pdo->query("SELECT COUNT(*) FROM may WHERE trangThai = 'IN_USE'")->fetchColumn();
$tongDoanhThuHomNay = $pdo->query("SELECT COALESCE(SUM(soTienNap),0) FROM naptien WHERE DATE(thoiGianNap) = CURDATE()")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhân viên • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body{background:#0f172a;color:#e2e8f0;font-family:'Segoe UI',sans-serif}
        .navbar{background:linear-gradient(135deg,#1e293b,#334155)}
        .card-dashboard{background:#1e293b;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,.5);transition:.3s}
        .card-dashboard:hover{transform:translateY(-10px);box-shadow:0 20px 40px rgba(59,130,246,.4)}
        .icon-box{width:80px;height:80px;background:rgba(59,130,246,.2);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:2.5rem;color:#60a5fa}
        .badge-count{font-size:2.5rem;font-weight:900}
        .menu-item{background:#1e293b;border-radius:15px;padding:20px;margin-bottom:15px;transition:.3s;text-align:center;color:white}
        .menu-item:hover{background:#334155;transform:scale(1.05)}
        .menu-item i{font-size:3rem;margin-bottom:15px;color:#60a5fa}
    </style>
</head>
<body>

<nav class="navbar navbar-dark shadow-lg">
    <div class="container-fluid">
        <a href="nhanvien.php" class="navbar-brand fw-bold fs-3">
            <i class="bi bi-person-badge"></i> NHÂN VIÊN • ShinEntii NET
        </a>
        <div>
            <span class="text-info me-3">Chào, <?= htmlspecialchars($tenNV) ?></span>
            <a href="../auth/logout.php" class="btn btn-outline-danger rounded-pill">
                <i class="bi bi-box-arrow-right"></i> Đăng xuất
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h2 class="text-center text-primary fw-bold mb-5">TRANG QUẢN TRỊ NHÂN VIÊN</h2>

    <!-- THỐNG KÊ NHỎ -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card-dashboard text-center p-4 text-white">
                <div class="icon-box"><i class="bi bi-people-fill"></i></div>
                <h4>Khách hàng</h4>
                <p class="badge-count text-info"><?= $tongKhach ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-dashboard text-center p-4 text-white">
                <div class="icon-box"><i class="bi bi-credit-card-2-front-fill"></i></div>
                <h4>Thẻ thành viên</h4>
                <p class="badge-count text-warning"><?= $tongThe ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-dashboard text-center p-4 text-white">
                <div class="icon-box"><i class="bi bi-pc-display-horizontal"></i></div>
                <h4>Máy đang dùng</h4>
                <p class="badge-count text-danger"><?= $tongMayDangChoi ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-dashboard text-center p-4 text-white">
                <div class="icon-box"><i class="bi bi-currency-dollar"></i></div>
                <h4>Doanh thu hôm nay</h4>
                <p class="badge-count text-success"><?= number_format($tongDoanhThuHomNay) ?>đ</p>
            </div>
        </div>
    </div>

    <!-- MENU CHỨC NĂNG -->
    <div class="row g-4">
        <div class="col-md-4">
            <a href="ql_kh3.php" class="text-decoration-none">
                <div class="menu-item">
                    <i class="bi bi-person-lines-fill"></i>
                    <h4>Quản lý Khách hàng</h4>
                    <p>Xem, tìm kiếm, thêm khách</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="ql_thethanhvien3.php" class="text-decoration-none">
                <div class="menu-item">
                    <i class="bi bi-credit-card-fill"></i>
                    <h4>Quản lý Thẻ Thành viên</h4>
                    <p>Nạp tiền, đổi quà, xem thông tin thẻ</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="ql_phienchoi3.php" class="text-decoration-none">
                <div class="menu-item">
                    <i class="bi bi-display-fill"></i>
                    <h4>Quản lý Máy & Phiên chơi</h4>
                    <p>Xem realtime máy đang dùng, kết thúc phiên</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="ql_thanhtoan3.php" class="text-decoration-none">
                <div class="menu-item">
                    <i class="bi bi-receipt"></i>
                    <h4>Lịch sử Nạp tiền & Thanh toán</h4>
                    <p>Xem tất cả giao dịch nạp tiền</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="ql_may3.php" class="text-decoration-none">
                <div class="menu-item">
                    <i class="bi bi-pc-display"></i>
                    <h4>Quản lý Máy tính</h4>
                    <p>Thêm/sửa/xóa/bảo trì máy</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="ql_dichvu3.php" class="text-decoration-none">
                <div class="menu-item">
                    <i class="bi bi-box-arrow-right"></i>
                    <h4>Quản lý Dịch Vụ</h4>
                    <p>Thêm/sửa/xóa dịch vụ</p>
                </div>
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>