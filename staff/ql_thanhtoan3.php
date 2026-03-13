<?php
require_once 'check_permission.php';        // DÒNG QUAN TRỌNG NHẤT
canAccess('thanhtoan');                     // Chỉ nhân viên có quyền thanh toán mới vào được

require_once '../config/database.php';

// Đảm bảo bảng tồn tại
$pdo->exec("CREATE TABLE IF NOT EXISTS PhuongThucThanhToan (
    maPTTT VARCHAR(20) PRIMARY KEY,
    tenPTTT VARCHAR(100) NOT NULL,
    moTa TEXT,
    trangThai ENUM('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
    thuTu INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$count = $pdo->query("SELECT COUNT(*) FROM phuongthucthanhtoan")->fetchColumn();
if ($count == 0) {
    $pdo->exec("INSERT INTO phuongthucthanhtoan (maPTTT, tenPTTT, moTa, thuTu) VALUES
        ('CASH','Tiền mặt','Thanh toán trực tiếp tại quầy',1),
        ('MOMO','Ví MoMo','Quét mã QR MoMo',2),
        ('ZALO','ZaloPay','Thanh toán qua ZaloPay',3),
        ('BANK','Chuyển khoản','Vietcombank: 1234567890 - TÂM TIỀN NET',4)");
}

// Lấy danh sách phương thức
$methods = $pdo->query("SELECT * FROM phuongthucthanhtoan ORDER BY thuTu ASC")->fetchAll(PDO::FETCH_ASSOC);

// Xem chi tiết lịch sử
$lichsu = [];
$tenPTTT = '';
if (isset($_GET['pttt'])) {
    $maPTTT = strtoupper($_GET['pttt']);
    $stmt = $pdo->prepare("
        SELECT n.*, COALESCE(k.hoTen, 'Khách lẻ') AS hoTen, t.maThe
        FROM naptien n
        LEFT JOIN thethanhvien t ON n.maThe = t.maThe
        LEFT JOIN khachhang k ON t.maKH = k.maKH
        WHERE n.maPTTT = ?
        ORDER BY n.thoiGianNap DESC
    ");
    $stmt->execute([$maPTTT]);
    $lichsu = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $ten = $pdo->query("SELECT tenPTTT FROM phuongthucthanhtoan WHERE maPTTT='$maPTTT'")->fetchColumn();
    $tenPTTT = $ten ?: $maPTTT;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phương thức Thanh toán • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body{background:#0f172a;color:#e2e8f0;font-family:'Segoe UI',sans-serif}
        .navbar{background:#1e293b}
        .method-card{background:#1e293b;padding:30px;border-radius:20px;text-align:center;transition:.3s;box-shadow:0 10px 30px rgba(0,0,0,.5)}
        .method-card:hover{transform:translateY(-10px)}
        .icon-large{font-size:4.5rem;margin-bottom:20px}
        .badge-trans{font-size:1.5rem;padding:10px 20px}
    </style>
</head>
<body>

<nav class="navbar navbar-dark shadow-lg mb-5">
    <div class="container-fluid">
        <a href="index3.php" class="navbar-brand fw-bold fs-4">NHÂN VIÊN • ShinEntii NET</a>
        <a href="index3.php" class="btn btn-outline-light">Quay lại Dashboard</a>
    </div>
</nav>

<div class="container">
    <h2 class="text-center text-primary fw-bold mb-5">
        <i class="bi bi-credit-card-2-front-fill"></i> PHƯƠNG THỨC THANH TOÁN
    </h2>

    <?php if (isset($_GET['pttt'])): ?>
        <!-- XEM CHI TIẾT LỊCH SỬ -->
        <div class="card bg-dark text-white shadow-lg">
            <div class="card-header text-center position-relative">
                <h3>Lịch sử: <strong class="text-warning"><?= htmlspecialchars($tenPTTT) ?></strong></h3>
                <a href="ql_thanhtoan3.php" class="btn btn-light btn-sm position-absolute top-0 end-0 mt-3 me-3">
                    ← Quay lại
                </a>
            </div>
            <div class="card-body">
                <?php if(empty($lichsu)): ?>
                    <p class="text-center py-5 text-muted fs-4">Chưa có giao dịch nào</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-dark table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Thời gian</th>
                                    <th>Khách hàng / Thẻ</th>
                                    <th>Số tiền</th>
                                    <th>Nhân viên</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($lichsu as $ls): ?>
                                <tr>
                                    <td><?= date('d/m/Y H:i', strtotime($ls['thoiGianNap'])) ?></td>
                                    <td>
                                        <?php if($ls['maThe']): ?>
                                            <span class="badge bg-info fs-6"><?= $ls['maThe'] ?></span><br>
                                        <?php endif; ?>
                                        <strong><?= htmlspecialchars($ls['hoTen']) ?></strong>
                                    </td>
                                    <td class="text-success fw-bold fs-5"><?= number_format($ls['soTienNap']) ?>đ</td>
                                    <td><?= $ls['maNV'] ?? 'Tự động' ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- DANH SÁCH PHƯƠNG THỨC (CHỈ XEM) -->
        <div class="row g-4">
            <?php foreach($methods as $m):
                $active = $m['trangThai'] == 'ACTIVE';
                $icon = match($m['maPTTT']) {
                    'CASH' => 'bi-cash-stack text-success',
                    'MOMO' => 'bi-phone-vibrate-fill text-danger',
                    'ZALO' => 'bi-chat-dots-fill text-primary',
                    'BANK' => 'bi-bank text-info',
                    default => 'bi-wallet2 text-secondary'
                };
                $total = $pdo->prepare("SELECT COUNT(*) FROM NapTien WHERE maPTTT = ?")->execute([$m['maPTTT']]);
                $total = $pdo->query("SELECT COUNT(*) FROM NapTien WHERE maPTTT = '{$m['maPTTT']}'")->fetchColumn();
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="method-card text-white">
                    <i class="bi <?= $icon ?> icon-large"></i>
                    <h4 class="fw-bold"><?= htmlspecialchars($m['tenPTTT']) ?></h4>
                    <p class="small"><?= nl2br(htmlspecialchars($m['moTa'] ?? 'Không có mô tả')) ?></p>

                    <div class="mt-4">
                        <span class="badge bg-light text-dark badge-trans">
                            <?= $total ?> giao dịch
                        </span>
                    </div>

                    <div class="mt-4">
                        <span class="badge <?= $active ? 'bg-success' : 'bg-secondary' ?> fs-6 px-4 py-2">
                            <?= $active ? 'Đang hoạt động' : 'Tạm tắt' ?>
                        </span>
                    </div>

                    <div class="mt-4">
                        <a href="?pttt=<?= $m['maPTTT'] ?>" class="btn btn-outline-light btn-lg rounded-pill">
                            Xem chi tiết →
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>