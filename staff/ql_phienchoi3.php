<?php
session_start();
if (!isset($_SESSION['admin']) && !isset($_SESSION['staff'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once '../config/database.php';
require_once 'check_permission.php';
canAccess('phienchoi');

// === CHỈ TỰ ĐỘNG CHUYỂN MÁY TỪ TRỐNG → ĐANG DÙNG KHI CÓ PHIÊN CHƠI ===
// === KHÔNG GHI ĐÈ NẾU ADMIN ĐÃ SET THỦ CÔNG LÀ IN_USE / MAINT ===
$pdo->exec("
    UPDATE may m
    LEFT JOIN phienchoi p ON m.maMay = p.maMay AND p.trangThaiPhien = 'RUNNING'
    SET m.trangThai = CASE 
        WHEN p.maMay IS NOT NULL THEN 'IN_USE'           -- có phiên đang chạy → ép thành IN_USE
        WHEN m.trangThai = 'IN_USE' OR m.trangThai = 'MAINT' THEN m.trangThai  -- giữ nguyên nếu admin set thủ công
        ELSE 'EMPTY'                                      -- chỉ chuyển về TRỐNG nếu đang TRỐNG hoặc không có phiên
    END
");

// === TỰ ĐỘNG CẬP NHẬT PHÚT & TIỀN CHO PHIÊN ĐANG CHẠY ===
$pdo->exec("
    UPDATE phienchoi 
    SET 
        soPhutDaChoi = TIMESTAMPDIFF(MINUTE, thoiGianBatDau, NOW()),
        tienDaTru = TIMESTAMPDIFF(MINUTE, thoiGianBatDau, NOW()) * 200
    WHERE trangThaiPhien = 'RUNNING' AND thoiGianKetThuc IS NULL
");

// === KẾT THÚC PHIÊN ===
if (isset($_GET['ketthuc'])) {
    $maMay = $_GET['ketthuc'];
    $pdo->beginTransaction();
    $pdo->prepare("
        UPDATE phienchoi 
        SET thoiGianKetThuc = NOW(), trangThaiPhien = 'FINISHED'
        WHERE maMay = ? AND trangThaiPhien = 'RUNNING'
    ")->execute([$maMay]);
    // Chỉ chuyển máy về TRỐNG nếu không phải admin set MAINT
    $pdo->prepare("
        UPDATE may 
        SET trangThai = IF(trangThai = 'MAINT', 'MAINT', 'EMPTY') 
        WHERE maMay = ?
    ")->execute([$maMay]);
    $pdo->commit();
    header("Location: ql_phienchoi.php?msg=Kết thúc phiên thành công!");
    exit();
}

// LẤY DANH SÁCH MÁY + PHIÊN ĐANG CHƠI
$may = $pdo->query("
    SELECT 
        m.*,
        p.maPhien,
        p.maKH,
        k.hoTen,
        p.thoiGianBatDau,
        TIMESTAMPDIFF(MINUTE, p.thoiGianBatDau, NOW()) AS phutDaChoi
    FROM may m
    LEFT JOIN phienchoi p ON m.maMay = p.maMay AND p.trangThaiPhien = 'RUNNING'
    LEFT JOIN khachhang k ON p.maKH = k.maKH
    ORDER BY m.maMay ASC
")->fetchAll(PDO::FETCH_ASSOC);

$msg = $_GET['msg'] ?? '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Máy & Phiên Chơi • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body{background:#0a0e17;color:#e0fbfc;font-family:'Segoe UI',sans-serif}
        .navbar{background:#1e293b}
        .card-may{border-radius:25px;overflow:hidden;transition:.4s;position:relative;height:100%}
        .card-may:hover{transform:scale(1.08);box-shadow:0 30px 80px rgba(99,102,241,.9)}
        .may-trong{background:#166534;border:5px solid #22c55e}
        .may-dangdung{background:#7f1d1d;border:5px solid #ef4444}
        .may-baotri{background:#7c2d12;border:5px solid #f97316}
        .may-recliner{background:#581c87;border:5px solid #c084fc}
        .may-couple{background:#831843;border:5px solid #f43f5e}
        .time{font-size:4rem;font-weight:900;color:#f59e0b}
        .money{font-size:2.8rem;color:#fbbf24}
        .blink{animation:blink 0.7s infinite}
        @keyframes blink{0%,100%{opacity:1}50%{opacity:0}}
        .header-title{background:linear-gradient(45deg,#8b5cf6,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
    </style>
</head>
<body>

<nav class="navbar navbar-dark shadow-lg mb-5">
    <div class="container-fluid">
        <a href="index3.php" class="navbar-brand fw-bold fs-4">NHANVIEN • ShinEntii NET</a>
        <a href="../auth/logout.php" class="btn btn-outline-danger">Đăng xuất</a>
    </div>
</nav>

<div class="container">
    <?php if($msg): ?>
        <div class="alert alert-success text-center fs-4"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
<a href="index3.php" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
    <div class="text-center mb-5">
        
        <h1 class="display-3 header-title fw-bold">
            QUẢN LÝ PHIÊN CHƠI REALTIME
        </h1>
        <p class="fs-3 text-info">
            Tổng: <strong class="text-warning"><?= count($may) ?></strong> máy • 
            Đang dùng: <strong class="text-danger"><?= count(array_filter($may, fn($m)=>$m['trangThai']=='IN_USE')) ?></strong> • 
            Trống: <strong class="text-success"><?= count(array_filter($may, fn($m)=>$m['trangThai']=='EMPTY')) ?></strong>
        </p>
    </div>

    <div class="row g-4">
        <?php foreach($may as $m): 
            $dangDung = $m['trangThai'] == 'IN_USE';
            $phut = $m['phutDaChoi'] ?? 0;
            $tien = $phut * 200;

            $loaiClass = match($m['loaiMay'] ?? 'SINGLE') {
                'SINGLE' => '',
                'COUPLE' => 'may-couple',
                'RECLINER' => 'may-recliner',
                default => ''
            };
        ?>
        <div class="col-6 col-md-4 col-lg-3 col-xl-2">
            <div class="card card-may text-white <?= $dangDung ? 'may-dangdung' : ($m['trangThai']=='MAINT'?'may-baotri':'may-trong') ?> <?= $loaiClass ?> h-100">
                <div class="card-header text-center py-4" style="background:rgba(0,0,0,0.5)">
                    <h3 class="mb-0 fw-bold"><?= $m['maMay'] ?></h3>
                    <h5><?= $m['tenMay'] ?></h5>
                    <small class="badge bg-dark">
                        <?= $m['loaiMay']=='COUPLE'?'Ghế đôi':($m['loaiMay']=='RECLINER'?'Ghế nằm':'Ghế đơn') ?>
                    </small>
                </div>
                <div class="card-body text-center py-5">
                    <?php if($dangDung): ?>
                        <h4 class="fw-bold mb-3"><?= htmlspecialchars($m['hoTen'] ?? 'NONE') ?></h4>
                        <div class="time mb-3 <?= $phut <= 5 ? 'blink' : '' ?>">
                            <?= $phut ?> phút
                        </div>
                        <div class="money mb-4">
                            <?= number_format($tien) ?>đ
                        </div>
                        <div class="badge bg-danger fs-4 px-4 py-2 rounded-pill">
                            ĐANG CHƠI
                        </div>
                    <?php else: ?>
                        <i class="bi bi-pc-display-horizontal" style="font-size:7rem;color:#22c55e"></i>
                        <div class="badge bg-<?= $m['trangThai']=='MAINT'?'warning':'success' ?> fs-4 px-4 py-3 rounded-pill mt-4">
                            <?= $m['trangThai']=='MAINT' ? 'BẢO TRÌ' : 'MÁY TRỐNG' ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if($dangDung): ?>
                <div class="card-footer bg-dark text-center py-4">
                    <a href="?ketthuc=<?= $m['maMay'] ?>" 
                       class="btn btn-warning btn-lg w-100 rounded-pill shadow-lg fs-4"
                       onclick="return confirm('Kết thúc phiên máy <?= $m['maMay'] ?>?')">
                        KẾT THÚC PHIÊN
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
setInterval(() => location.reload(), 15000); // realtime 15s
</script>
</body>
</html>