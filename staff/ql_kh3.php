<?php
session_start();
if (!isset($_SESSION['staff']) && !isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php"); exit();
}
require_once dirname(__DIR__) . '/config/database.php';
$khach = $pdo->query("SELECT * FROM khachhang ORDER BY ngayDangKy DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Khách hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>body{background:#0f172a;color:#e2e8f0}</style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container-fluid">
        <a href="index3.php" class="btn btn-light">Quay lại</a>
        <span class="mx-auto fs-4">Quản lý Khách hàng</span>
    </div>
</nav>
<?php
require_once 'check_permission.php';
canAccess('khachhang');
?>
<div class="container">
    <div class="table-responsive">
        <table class="table table-dark table-striped">
            <thead><tr><th>Mã KH</th><th>Họ tên</th><th>SĐT</th><th>Email</th><th>Ngày đăng ký</th></tr></thead>
            <tbody>
                <?php foreach($khach as $k): ?>
                <tr>
                    <td><?= $k['maKH'] ?></td>
                    <td><?= htmlspecialchars($k['hoTen']) ?></td>
                    <td><?= $k['sdt'] ?></td>
                    <td><?= $k['email'] ?></td>
                    <td><?= date('d/m/Y', strtotime($k['ngayDangKy'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>