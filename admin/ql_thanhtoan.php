<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once '../config/database.php';

// Tạo bảng + dữ liệu mẫu
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS phuongthucthanhtoan (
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
            ('BANK','Chuyển khoản','Vietcombank: 1234567890 - SHINENTII NET',4)");
    }
} catch(Exception $e) {}

// Bật/tắt
if (isset($_POST['toggle'])) {
    $ma = $_POST['toggle'];
    $current = $pdo->query("SELECT trangThai FROM phuongthucthanhtoan WHERE maPTTT='$ma'")->fetchColumn();
    $new = ($current == 'ACTIVE') ? 'INACTIVE' : 'ACTIVE';
    $pdo->exec("UPDATE phuongthucthanhtoan SET trangThai='$new' WHERE maPTTT='$ma'");
    header("Location: ql_thanhtoan.php");
    exit();
}

// Lấy danh sách
$methods = $pdo->query("SELECT * FROM phuongthucthanhtoan ORDER BY thuTu ASC")->fetchAll(PDO::FETCH_ASSOC);

// Lịch sử giao dịch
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
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý Thanh toán • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@700;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --cyan: #00ffff;
            --pink: #ff00aa;
            --dark: #0f0f1a;
            --glass: rgba(255,255,255,0.08);
        }
        body { background: var(--dark); color: #e0fbfc; font-family: 'Poppins', sans-serif; min-height: 100vh; }
        .navbar {
            background: linear-gradient(135deg, #1a1a2e, #16213e) !important;
            border-bottom: 3px solid var(--cyan);
            box-shadow: 0 10px 30px rgba(0,255,255,0.3);
        }
        .method-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0,255,255,0.3);
            border-radius: 25px;
            transition: all 0.4s;
            overflow: hidden;
        }
        .method-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0,255,255,0.4);
            border-color: var(--cyan);
        }
        .icon-giant {
            font-size: 5rem;
            background: linear-gradient(45deg, var(--cyan), var(--pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .badge-transactions {
            background: linear-gradient(45deg, var(--cyan), #00ff88);
            color: black;
            font-size: 1.3rem;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 900;
        }
        .switch-glow .form-check-input:checked {
            background-color: var(--cyan);
            border-color: var(--cyan);
            box-shadow: 0 0 20px var(--cyan);
        }
        .btn-history {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
        }
        h1, h2, h3, h4, h5 {
            background: linear-gradient(45deg, var(--cyan), var(--pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
        }
        .table thead {
            background: rgba(0,255,255,0.1);
            color: var(--cyan);
        }
        .table-hover tbody tr:hover {
            background: rgba(0,255,255,0.1);
            transform: translateX(10px);
            transition: all 0.3s;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top shadow-lg">
    <div class="container-fluid">
        <a href="index1.php" class="navbar-brand fw-bold fs-3">
            ADMIN • ShinEntii NET
        </a>
        <a href="../auth/logout.php" class="btn btn-outline-danger rounded-pill px-4">Đăng xuất</a>
    </div>
</nav>

<div class="container pt-5 mt-5">
     <a href="index1.php" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">QUẢN LÝ PHƯƠNG THỨC THANH TOÁN</h1>
    </div>

    <?php if (isset($_GET['pttt'])): ?>
        <!-- CHI TIẾT LỊCH SỬ -->
        <div class="card shadow-lg border-0" style="background:var(--glass);backdrop-filter:blur(20px);border-radius:25px">
            <div class="card-header text-center position-relative" style="background:linear-gradient(45deg,var(--cyan),var(--pink));border-radius:25px 25px 0 0">
                <h3 class="text-white fw-bold">LỊCH SỬ GIAO DỊCH - <?= htmlspecialchars($tenPTTT) ?></h3>
                <a href="ql_thanhtoan.php" class="btn btn-light position-absolute top-0 end-0 mt-3 me-3 rounded-pill">
                    Quay lại
                </a>
            </div>
            <div class="card-body p-4">
                <?php if(empty($lichsu)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-receipt" style="font-size:6rem;opacity:0.3"></i>
                        <p class="fs-3 text-muted mt-3">Chưa có giao dịch nào</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>THỜI GIAN</th>
                                    <th>KHÁCH HÀNG</th>
                                    <th>SỐ TIỀN</th>
                                    <th>NHÂN VIÊN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($lichsu as $ls): ?>
                                <tr>
                                    <td class="text-info fw-bold"><?= date('d/m/Y H:i', strtotime($ls['thoiGianNap'])) ?></td>
                                    <td>
                                        <?php if($ls['maThe']): ?>
                                            <span class="badge bg-info text-dark me-2"><?= $ls['maThe'] ?></span>
                                        <?php endif; ?>
                                        <strong><?= htmlspecialchars($ls['hoTen']) ?></strong>
                                    </td>
                                    <td class="text-success fw-bold fs-4"><?= number_format($ls['soTienNap']) ?>đ</td>
                                    <td class="text-warning"><?= $ls['maNV'] ?? 'Tự động' ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- DANH SÁCH PHƯƠNG THỨC -->
        <div class="row g-4">
            <?php foreach($methods as $m):
                $active = $m['trangThai'] == 'ACTIVE';
                $icon = match($m['maPTTT']) {
                    'CASH' => 'bi-cash-stack',
                    'MOMO' => 'bi-phone-vibrate-fill',
                    'ZALO' => 'bi-chat-dots-fill',
                    'BANK' => 'bi-bank',
                    default => 'bi-wallet2'
                };
                $color = match($m['maPTTT']) {
                    'CASH' => '#00ff88', 'MOMO' => '#ff3366', 'ZALO' => '#3366ff', 'BANK' => '#00d4ff', default => '#ff00aa'
                };
                $count = $pdo->prepare("SELECT COUNT(*) FROM NapTien WHERE maPTTT = ?")->execute([$m['maPTTT']]);
                $count = $pdo->query("SELECT COUNT(*) FROM NapTien WHERE maPTTT = '{$m['maPTTT']}'")->fetchColumn();
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card method-card text-center p-5 h-100">
                    <i class="bi <?= $icon ?> icon-giant" style="color:<?= $color ?>"></i>
                    <h3 class="mt-4 fw-bold text-white"><?= htmlspecialchars($m['tenPTTT']) ?></h3>
                    <p class="text-muted small mt-3"><?= nl2br(htmlspecialchars($m['moTa'] ?? '')) ?></p>

                    <div class="mt-4">
                        <span class="badge-transactions">
                            <?= $count ?> GIAO DỊCH
                        </span>
                    </div>

                    <div class="mt-5 d-flex justify-content-center align-items-center gap-4">
                        <div class="form-check form-switch switch-glow">
                            <input class="form-check-input" type="checkbox" <?= $active?'checked':'' ?> onchange="toggle('<?= $m['maPTTT'] ?>')">
                            <label class="form-check-label fw-bold <?= $active?'text-success':'text-danger' ?>">
                                <?= $active ? 'ĐANG HOẠT ĐỘNG' : 'ĐÃ TẮT' ?>
                            </label>
                        </div>

                        <a href="?pttt=<?= $m['maPTTT'] ?>" class="btn btn-history text-white rounded-pill px-5">
                            XEM LỊCH SỬ
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggle(ma){
    if(confirm('Thay đổi trạng thái phương thức ' + ma + '?')){
        fetch('',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'toggle='+ma})
        .then(()=>location.reload());
    }
}
</script>
</body>
</html>