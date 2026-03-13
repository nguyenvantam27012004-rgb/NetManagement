<?php
session_start();
if (!isset($_SESSION['admin']) && !isset($_SESSION['staff'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once '../config/database.php';

// === XỬ LÝ NẠP TIỀN ===
$msg = '';
if (isset($_POST['nap_xacnhan'])) {
    $maThe = $_POST['maThe'];
    $tien = (float)preg_replace('/[^0-9]/', '', $_POST['soTien'] ?? '0');
    $phuongthuc = $_POST['phuongthuc'] ?? 'tienmat';
    $maPTTT = strtoupper($phuongthuc == 'tienmat' ? 'CASH' : ($phuongthuc == 'chuyenkhoan' ? 'BANK' : $phuongthuc));
    $diem = floor($tien / 10000);
    $maNV = $_SESSION['staff'] ?? $_SESSION['admin'] ?? NULL;

    if ($tien > 0) {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE thethanhvien SET soDu = soDu + ?, diemTichLuy = diemTichLuy + ? WHERE maThe = ?")
            ->execute([$tien, $diem, $maThe]);
        $pdo->prepare("INSERT INTO naptien (maThe, soTienNap, maPTTT, maNV, thoiGianNap) VALUES (?,?,?, ?, NOW())")
            ->execute([$maThe, $tien, $maPTTT, $maNV]);
        $pdo->commit();

        $tenPT = $pdo->query("SELECT tenPTTT FROM phuongthucthanhtoan WHERE maPTTT='$maPTTT'")->fetchColumn();
        $msg = "Nạp thành công " . number_format($tien) . "đ bằng $tenPT → +$diem điểm!";
    }
    header("Location: ql_thethanhvien.php?msg=" . urlencode($msg));
    exit();
}

// === XỬ LÝ ĐỔI QUÀ ===
if (isset($_POST['doiQua'])) {
    $maThe = $_POST['maThe'];
    $idQua = (int)$_POST['idQua'];
    $qua = $pdo->query("SELECT * FROM quatang WHERE id = $idQua")->fetch();
    $the = $pdo->query("SELECT diemTichLuy FROM thethanhvien WHERE maThe = '$maThe'")->fetch();
    if ($qua && $the && $the['diemTichLuy'] >= $qua['diemCan'] && $qua['soLuongTon'] > 0) {
        $pdo->beginTransaction();
        $pdo->exec("UPDATE thethanhvien SET diemTichLuy = diemTichLuy - {$qua['diemCan']} WHERE maThe = '$maThe'");
        $pdo->exec("UPDATE quatang SET soLuongTon = soLuongTon - 1 WHERE id = $idQua");
        $pdo->commit();
        $msg = "Đổi quà thành công: {$qua['tenQua']}";
    } else {
        $msg = "Không đủ điểm hoặc hết quà!";
    }
    header("Location: ql_thethanhvien.php?msg=" . urlencode($msg));
    exit();
}

// LẤY DANH SÁCH THẺ + TÊN KHÁCH
$the = $pdo->query("
    SELECT t.*, k.hoTen 
    FROM thethanhvien t 
    LEFT JOIN khachhang k ON t.maKH = k.maKH 
    ORDER BY t.ngayPhatHanh DESC
")->fetchAll(PDO::FETCH_ASSOC);

$qua = $pdo->query("SELECT * FROM quatang ORDER BY diemCan ASC")->fetchAll();
$msg = $_GET['msg'] ?? '';
?>

<!DOCTYPE html>
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý Thẻ Thành Viên • ShinEntii NET</title>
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
        .card-the {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0,255,255,0.3);
            border-radius: 25px;
            transition: all 0.4s;
            overflow: hidden;
        }
        .card-the:hover {
            transform: translateY(-20px);
            box-shadow: 0 30px 60px rgba(0,255,255,0.5);
            border-color: var(--cyan);
        }
        .card-header-the {
            background: linear-gradient(45deg, var(--cyan), var(--pink));
            color: white;
            border-radius: 25px 25px 0 0;
        }
        .money {
            font-size: 3.5rem;
            font-weight: 900;
            background: linear-gradient(45deg, #00ff88, #00ffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .points {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(45deg, #ff00aa, #ff3366);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .badge-vip {
            background: linear-gradient(45deg, var(--cyan), var(--pink));
            color: white;
            font-size: 1.3rem;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 900;
        }
        .gift-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 2px dashed rgba(0,255,255,0.4);
            border-radius: 20px;
            transition: all 0.4s;
            text-align: center;
            padding: 30px 20px;
        }
        .gift-card:hover {
            border-color: var(--cyan);
            box-shadow: 0 20px 40px rgba(0,255,255,0.4);
            transform: translateY(-10px);
        }
        .btn-nap { background: linear-gradient(45deg, #00ff88, var(--cyan)); }
        .btn-doi { background: linear-gradient(45deg, var(--pink), #ff3366); }
        h1, h2, h3, h4, h5 {
            background: linear-gradient(45deg, var(--cyan), var(--pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top shadow-lg">
    <div class="container-fluid">
        <a href="<?= $_SESSION['admin'] ? 'index1.php' : 'index3.php' ?>" class="navbar-brand fw-bold fs-3">
            <?= $_SESSION['admin'] ? 'ADMIN' : 'NHÂN VIÊN' ?> • ShinEntii NET
        </a>
        <div class="d-flex gap-3">
            <a href="ql_thanhtoan.php" class="btn btn-outline-info rounded-pill">Lịch sử thanh toán</a>
            <a href="ql_khachhang.php" class="btn btn-outline-info rounded-pill">Quản lý khách</a>
            <a href="../auth/logout.php" class="btn btn-outline-danger rounded-pill">Đăng xuất</a>
        </div>
    </div>
</nav>

<div class="container pt-5 mt-5">
     <a href="index1.php" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">QUẢN LÝ THẺ THÀNH VIÊN</h1>
        <p class="fs-3 text-info">Tổng: <strong class="text-warning"><?= count($the) ?></strong> thẻ đang hoạt động</p>
    </div>

    <?php if($msg): ?>
    <div class="alert alert-success text-center rounded-pill fs-4 shadow-lg mb-5">
        <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

    <!-- DANH SÁCH THẺ -->
    <div class="row g-5 mb-5">
        <?php foreach($the as $t):
            $vip = $t['diemTichLuy'] >= 500 ? 'VIP KIM CƯƠNG' : ($t['diemTichLuy'] >= 200 ? 'VIP VÀNG' : 'THẺ THƯỜNG');
            $color = $t['diemTichLuy'] >= 500 ? '#00d4ff' : ($t['diemTichLuy'] >= 200 ? '#FFD700' : '#888');
        ?>
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card card-the h-100">
                <div class="card-header-the text-center py-4">
                    <h3 class="mb-0 fw-bold"><?= $t['maThe'] ?></h3>
                    <small>Phát hành: <?= date('d/m/Y', strtotime($t['ngayPhatHanh'])) ?></small>
                </div>
                <div class="card-body text-center py-5">
                    <h4 class="fw-bold text-white"><?= htmlspecialchars($t['hoTen'] ?? 'Chưa gắn khách') ?></h4>
                    <p class="text-cyan small">Mã KH: <strong><?= $t['maKH'] ?: 'Chưa có' ?></strong></p>

                    <div class="money my-4"><?= number_format($t['soDu']) ?>đ</div>
                    <div class="points mb-4">
                        <i class="bi bi-gem"></i> <?= number_format($t['diemTichLuy']) ?> điểm
                    </div>
                    <div class="badge-vip"><?= $vip ?></div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <button class="btn btn-nap text-white btn-lg w-100 rounded-pill shadow-lg" onclick="napTien('<?= $t['maThe'] ?>')">
                                NẠP TIỀN
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-doi text-white btn-lg w-100 rounded-pill shadow-lg" onclick="doiQua('<?= $t['maThe'] ?>')">
                                ĐỔI QUÀ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- DANH MỤC QUÀ TẶNG -->
    <h2 class="text-center mb-5 fw-bold">DANH MỤC ĐỔI QUÀ</h2>
    <div class="row g-4">
        <?php foreach($qua as $q): ?>
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="gift-card">
                <i class="bi bi-gift-fill" style="font-size:4rem;color:var(--cyan)"></i>
                <h5 class="mt-4 fw-bold text-white"><?= htmlspecialchars($q['tenQua']) ?></h5>
                <p class="text-warning fs-4 fw-bold mb-1"><?= $q['diemCan'] ?> điểm</p>
                <small class="text-success">Còn lại: <strong><?= $q['soLuongTon'] ?></strong> món</small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- MODAL NẠP TIỀN -->
<div class="modal fade" id="modalNapTien">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST">
            <div class="modal-content bg-dark border-cyan text-white">
                <div class="modal-header border-0">
                    <h4 class="modal-title fw-bold text-cyan">NẠP TIỀN THẺ: <span id="nap_maThe_show" class="text-warning"></span></h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="maThe" id="nap_maThe">
                    <div class="text-center mb-4">
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="phuongthuc" id="tm" value="tienmat" checked>
                            <label class="btn btn-outline-success rounded-start" for="tm">TIỀN MẶT</label>
                            <input type="radio" class="btn-check" name="phuongthuc" id="ck" value="chuyenkhoan">
                            <label class="btn btn-outline-info rounded-end" for="ck">CHUYỂN KHOẢN</label>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fs-4">Số tiền nạp</label>
                        <input type="text" name="soTien" id="soTienNap" class="form-control form-control-lg text-end text-warning fw-bold fs-1 bg-glass" placeholder="0" required>
                        <small class="text-success">Cứ 10.000đ = +1 điểm tích lũy</small>
                    </div>
                    <div class="text-center">
                        <button type="button" class="btn btn-outline-light rounded-pill mx-2" onclick="goiY(100000)">100K</button>
                        <button type="button" class="btn btn-outline-light rounded-pill mx-2" onclick="goiY(200000)">200K</button>
                        <button type="button" class="btn btn-outline-light rounded-pill mx-2" onclick="goiY(500000)">500K</button>
                        <button type="button" class="btn btn-outline-light rounded-pill mx-2" onclick="goiY(1000000)">1 TRIỆU</button>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" name="nap_xacnhan" class="btn btn-success btn-lg rounded-pill px-5 shadow-lg">
                        XÁC NHẬN NẠP TIỀN
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Đổi quà -->
<div class="modal fade" id="modalQua">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST">
            <div class="modal-content bg-dark border-cyan text-white">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-cyan">CHỌN QUÀ ĐỂ ĐỔI</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="maThe" id="qua_maThe">
                    <select name="idQua" class="form-select form-select-lg bg-glass text-white" required>
                        <?php foreach($qua as $q): if($q['soLuongTon']>0): ?>
                        <option value="<?= $q['id'] ?>"><?= $q['tenQua'] ?> - <?= $q['diemCan'] ?> điểm (còn <?= $q['soLuongTon'] ?>)</option>
                        <?php endif; endforeach; ?>
                    </select>
                </div>
                <div class="modal-footer border-0">
                    <button name="doiQua" class="btn btn-doi text-white btn-lg rounded-pill px-5 shadow-lg">
                        ĐỔI QUÀ NGAY
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function napTien(ma) {
    document.getElementById('nap_maThe').value = ma;
    document.getElementById('nap_maThe_show').textContent = ma;
    document.getElementById('soTienNap').value = '';
    new bootstrap.Modal('#modalNapTien').show();
}
function doiQua(ma) { 
    document.getElementById('qua_maThe').value = ma; 
    new bootstrap.Modal('#modalQua').show(); 
}
function goiY(tien) {
    document.getElementById('soTienNap').value = tien.toLocaleString('vi-VN');
}
</script>
</body>
</html>