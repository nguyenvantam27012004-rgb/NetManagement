<?php
session_start();
if (!isset($_SESSION['admin']) && 
    (!isset($_SESSION['staff']) || 
     !($pdo->query("SELECT quyenXemBaoCao FROM nhanvien WHERE taiKhoan='{$_SESSION['staff']}'")->fetchColumn() ?? 0))) {
    header("Location: ../auth/login.php");
    exit();
}
require_once '../config/database.php';

// HÀM TẠO HOẶC CẬP NHẬT BÁO CÁO NGÀY (REALTIME – NẠP TIỀN LÀ CẬP NHẬT NGAY!)
function capNhatBaoCaoNgay($pdo) {
    $today = date('Y-m-d');

    // Tính doanh thu realtime
    $gio = $pdo->query("SELECT COALESCE(SUM(tienDaTru),0) FROM phienchoi 
                        WHERE DATE(thoiGianKetThuc)='$today' AND trangThaiPhien='FINISHED'")->fetchColumn() ?: 0;

    $dichvu = 0;
    try {
        $dichvu = $pdo->query("SELECT COALESCE(SUM(ct.soLuong * dv.donGia),0) 
                               FROM chitietdonhang ct 
                               JOIN donhang dh ON ct.maDon = dh.maDon 
                               JOIN dichvu dv ON ct.maDV = dv.maDV 
                               WHERE DATE(dh.thoiGian)='$today'")->fetchColumn() ?: 0;
    } catch (Exception $e) { $dichvu = 0; }

    $nap = $pdo->query("SELECT COALESCE(SUM(soTienNap),0) FROM naptien WHERE DATE(thoiGianNap)='$today'")->fetchColumn() ?: 0;

    $tong = $gio + $dichvu + $nap;
    $phien = $pdo->query("SELECT COUNT(*) FROM phienchoi WHERE DATE(thoiGianKetThuc)='$today' AND trangThaiPhien='FINISHED'")->fetchColumn();

    $maBC = 'BC' . date('Ymd');
    $nguoiLap = $_SESSION['admin'] ?? $_SESSION['staff'] ?? 'Hệ thống';

    // KIỂM TRA BÁO CÁO ĐÃ TỒN TẠI CHƯA → CẬP NHẬT, CHƯA THÌ TẠO MỚI
    $exists = $pdo->query("SELECT 1 FROM baocao WHERE maBaoCao='$maBC' LIMIT 1")->fetchColumn();

    if ($exists) {
        // CẬP NHẬT REALTIME
        $pdo->prepare("UPDATE baocao SET tongDoanhThu=?, tongDichVu=?, tongPhien=?, nguoiLap=? WHERE maBaoCao=?")
            ->execute([$tong, $dichvu, $phien, $nguoiLap, $maBC]);
    } else {
        // TẠO MỚI
        $pdo->prepare("INSERT INTO baocao (maBaoCao, nguoiLap, tuNgay, denNgay, tongDoanhThu, tongDichVu, tongPhien) 
                       VALUES (?,?,?,?,?,?,?)")
            ->execute([$maBC, $nguoiLap, $today, $today, $tong, $dichvu, $phien]);
    }
}
capNhatBaoCaoNgay($pdo);

// Lấy 30 ngày gần nhất
$baoCao = $pdo->query("SELECT * FROM baocao ORDER BY tuNgay DESC LIMIT 30")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Báo cáo Doanh thu • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@700;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --cyan:#00ffff; --pink:#ff00aa; --dark:#0f0f1a; --glass:rgba(255,255,255,0.08); }
        body { background:var(--dark); color:#e0fbfc; font-family:'Poppins',sans-serif; }
        .navbar { background:linear-gradient(135deg,#1a1a2e,#16213e)!important; border-bottom:3px solid var(--cyan); box-shadow:0 10px 30px rgba(0,255,255,0.3); }
        .stat-card { background:var(--glass); backdrop-filter:blur(20px); border:1px solid rgba(0,255,255,0.3); border-radius:20px; transition:all .4s; }
        .stat-card:hover { transform:translateY(-15px); box-shadow:0 25px 50px rgba(0,255,255,0.4); }
        .chart-box { background:var(--glass); backdrop-filter:blur(20px); border-radius:25px; padding:30px; border:1px solid rgba(0,255,255,0.3); }
        .money { font-size:3rem; font-weight:900; background:linear-gradient(45deg,#00ff88,var(--cyan)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        h1,h2,h3,h4,h5 { background:linear-gradient(45deg,var(--cyan),var(--pink)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; font-weight:900; }
        .table thead { background:rgba(0,255,255,0.1); color:var(--cyan); }
        .table-hover tbody tr:hover { background:rgba(0,255,255,0.1); transform:translateX(10px); transition:.3s; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top shadow-lg">
    <div class="container-fluid">
        <a href="<?= $_SESSION['admin']?'index1.php':'index3.php' ?>" class="navbar-brand fw-bold fs-3">
            <?= $_SESSION['admin']?'ADMIN':'NHÂN VIÊN' ?> • ShinEntii NET
        </a>
        <a href="../auth/logout.php" class="btn btn-outline-danger rounded-pill px-4">Đăng xuất</a>
    </div>
</nav>

<div class="container pt-5 mt-5">
    <a href="<?= $_SESSION['admin']?'index1.php':'index3.php' ?>" class="btn btn-light mb-4">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">BÁO CÁO DOANH THU</h1>
        <p class="fs-3 text-info">Giờ chơi + Dịch vụ + Nạp tiền thẻ</p>
    </div>

    <!-- THỐNG KÊ HÔM NAY (REALTIME) -->
    <?php
    $today = date('Y-m-d');
    $gio = $pdo->query("SELECT COALESCE(SUM(tienDaTru),0) FROM phienchoi WHERE DATE(thoiGianKetThuc)='$today' AND trangThaiPhien='FINISHED'")->fetchColumn() ?: 0;
    $dichvu = 0;
    try {
        $dichvu = $pdo->query("SELECT COALESCE(SUM(ct.soLuong * dv.donGia),0) 
                               FROM chitietdonhang ct 
                               JOIN donhang dh ON ct.maDon = dh.maDon 
                               JOIN dichvu dv ON ct.maDV = dv.maDV 
                               WHERE DATE(dh.thoiGian)='$today'")->fetchColumn() ?: 0;
    } catch (Exception $e) { $dichvu = 0; }
    $nap = $pdo->query("SELECT COALESCE(SUM(soTienNap),0) FROM naptien WHERE DATE(thoiGianNap)='$today'")->fetchColumn() ?: 0;
    $tong = $gio + $dichvu + $nap;
    ?>
    <div class="row g-4 mb-5">
        <div class="col-md-3"><div class="stat-card p-4 text-center"><h5>Giờ chơi</h5><p class="money"><?=number_format($gio)?>đ</p></div></div>
        <div class="col-md-3"><div class="stat-card p-4 text-center"><h5>Dịch vụ</h5><p class="money"><?=number_format($dichvu)?>đ</p></div></div>
        <div class="col-md-3"><div class="stat-card p-4 text-center"><h5>Nạp tiền thẻ</h5><p class="money"><?=number_format($nap)?>đ</p></div></div>
        <div class="col-md-3"><div class="stat-card p-4 text-center border-cyan border-3"><h5>TỔNG HÔM NAY</h5><p class="money display-5"><?=number_format($tong)?>đ</p></div></div>
    </div>

    <!-- BIỂU ĐỒ 30 NGÀY -->
    <div class="chart-box shadow-lg mb-5">
        <h3 class="text-center mb-4">DOANH THU 30 NGÀY GẦN NHẤT</h3>
        <canvas id="chartDoanhThu"></canvas>
    </div>

    <!-- BẢNG CHI TIẾT -->
    <h2 class="text-center mb-4">BÁO CÁO CHI TIẾT</h2>
    <div class="card shadow-lg border-0" style="background:var(--glass);backdrop-filter:blur(20px);border-radius:25px">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>NGÀY</th>
                            <th>GIỜ CHƠI</th>
                            <th>DỊCH VỤ</th>
                            <th>NẠP TIỀN</th>
                            <th>TỔNG DOANH THU</th>
                            <th>SỐ PHIÊN</th>
                            <th>NGƯỜI LẬP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($baoCao as $bc): 
                            $napNgay = $pdo->query("SELECT COALESCE(SUM(soTienNap),0) FROM naptien WHERE DATE(thoiGianNap)='{$bc['tuNgay']}'")->fetchColumn();
                        ?>
                        <tr>
                            <td class="text-info fw-bold"><?= date('d/m/Y', strtotime($bc['tuNgay'])) ?></td>
                            <td class="text-success"><?= number_format($bc['tongDoanhThu'] - $bc['tongDichVu'] - $napNgay) ?>đ</td>
                            <td class="text-warning"><?= number_format($bc['tongDichVu']) ?>đ</td>
                            <td class="text-info"><?= number_format($napNgay) ?>đ</td>
                            <td class="text-cyan fw-bold fs-5"><?= number_format($bc['tongDoanhThu']) ?>đ</td>
                            <td><span class="badge bg-primary fs-6"><?= $bc['tongPhien'] ?> phiên</span></td>
                            <td><?= htmlspecialchars($bc['nguoiLap'] ?? 'Hệ thống') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartDoanhThu').getContext('2d');
const gradient = ctx.createLinearGradient(0,0,0,500);
gradient.addColorStop(0,'#00ffff');
gradient.addColorStop(1,'#ff00aa');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: [<?= implode(',', array_map(fn($b) => "'".date('d/m', strtotime($b['tuNgay']))."'", $baoCao)) ?>],
        datasets: [{
            label: 'Tổng doanh thu (VNĐ)',
            data: [<?= implode(',', array_map(fn($b) => $b['tongDoanhThu'], $baoCao)) ?>],
            borderColor: '#00ffff',
            backgroundColor: gradient,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#ff00aa',
            pointRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { labels: { color: '#fff' } } },
        scales: { x: { grid: { color: 'rgba(255,255,255,0.1)' } }, y: { grid: { color: 'rgba(255,255,255,0.1)' } } }
    }
});
</script>
</body>
</html>