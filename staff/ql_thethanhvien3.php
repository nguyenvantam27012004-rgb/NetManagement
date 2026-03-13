<?php
session_start();
if (!isset($_SESSION['admin']) && !isset($_SESSION['staff'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
require_once 'check_permission.php';
canAccess('thethanhvien');

// === HÀM TỰ ĐỘNG TẠO THẺ THÀNH VIÊN KHI CÓ KHÁCH MỚI (GỌI TỪ ql_khachhang.php) ===
function taoTheTuDong($pdo, $maKH) {
    $last = $pdo->query("SELECT maThe FROM thethanhvien ORDER BY maThe DESC LIMIT 1")->fetchColumn();
    $num = $last ? (int)substr($last, 3) + 1 : 1;
    $maThe = 'THE' . str_pad($num, 3, '0', STR_PAD_LEFT);
    
    $pdo->prepare("INSERT INTO thethanhvien (maThe, maKH, soDu, diemTichLuy, ngayPhatHanh, tinhThai) 
                   VALUES (?, ?, 0, 0, CURDATE(), 'ACTIVE')")->execute([$maThe, $maKH]);
}

// === XỬ LÝ NẠP TIỀN (CHỌN PHƯƠNG THỨC → CỘNG SỐ DƯ + ĐIỂM + GHI LỊCH SỬ) ===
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
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Thẻ Thành Viên • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body{background:#f0f2f5;font-family:'Segoe UI',sans-serif}
        .navbar{background:linear-gradient(45deg,#667eea,#764ba2)}
        .card-the{border-radius:20px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.15);transition:all .3s}
        .card-the:hover{transform:translateY(-12px)}
        .gift-card{background:#fff;border:2px dashed #ddd;text-align:center;padding:20px;border-radius:15px;transition:.3s}
        .gift-card:hover{border-color:#28a745;background:#f8fff8}
        .badge-vip{font-size:1.1rem;padding:10px 20px;border-radius:50px}
        .money{font-size:3.5rem;font-weight:900;color:#ffc107}
        .points{font-size:2rem;color:#0d6efd;font-weight:bold}
    </style>
</head>
<body>

<nav class="navbar navbar-dark text-white mb-4">
    <div class="container-fluid">
        <a href="index3.php" class="navbar-brand fw-bold fs-4">NhanVien • ShinEntii NET</a>
        <div>
            <a href="index3.php" class="btn btn-outline-light">Quay lại Dashboard</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if($msg): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-lg">
            <strong><?= htmlspecialchars($msg) ?></strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <h2 class="text-success fw-bold mb-4">Quản lý Thẻ Thành Viên (<?= count($the) ?> thẻ)</h2>

    <div class="row g-4 mb-5">
        <?php foreach($the as $t):
            $vip = $t['diemTichLuy'] >= 300 ? 'VIP Kim Cương' : ($t['diemTichLuy'] >= 100 ? 'VIP Vàng' : 'Thẻ Thường');
            $color = $t['diemTichLuy'] >= 300 ? 'bg-info' : ($t['diemTichLuy'] >= 100 ? 'bg-warning text-dark' : 'bg-secondary');
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card card-the text-white">
                <div class="card-header text-center py-3" style="background:rgba(0,0,0,0.4)">
                    <h4 class="mb-0 fw-bold"><?= $t['maThe'] ?></h4>
                    <small>Phát hành: <?= date('d/m/Y', strtotime($t['ngayPhatHanh'])) ?></small>
                </div>
                <div class="card-body text-center">
                    <h5 class="fw-bold"><?= htmlspecialchars($t['hoTen'] ?? 'Chưa gắn khách') ?></h5>
                    <p class="text-muted small">Mã KH: <strong><?= $t['maKH'] ?></strong></p>

                    <div class="money my-3"><?= number_format($t['soDu']) ?>đ</div>
                    <div class="points mb-3">
                        <i class="bi bi-gem text-warning"></i> <?= number_format($t['diemTichLuy']) ?> điểm
                    </div>
                    <span class="badge <?= $color ?> badge-vip"><?= $vip ?></span>
                </div>
                <div class="card-footer bg-white text-dark p-3">
                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <button class="btn btn-success btn-sm w-100 rounded-pill" onclick="napTien('<?= $t['maThe'] ?>')">
                                Nạp tiền
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-primary btn-sm w-100 rounded-pill" onclick="doiQua('<?= $t['maThe'] ?>')">
                                Đổi quà
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- DANH MỤC QUÀ TẶNG -->
    <h2 class="text-success fw-bold mb-4">Danh Mục Đổi Quà (<?= count($qua) ?> món)</h2>
    <div class="row g-4">
        <?php foreach($qua as $q): ?>
        <div class="col-md-4 col-lg-3">
            <div class="gift-card shadow-sm">
                <div class="bg-light rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:80px;height:80px;">
                    <i class="bi bi-gift fs-1 text-success"></i>
                </div>
                <h6 class="fw-bold"><?= htmlspecialchars($q['tenQua']) ?></h6>
                <p class="text-danger fw-bold fs-5 mb-1"><?= $q['diemCan'] ?> điểm</p>
                <small class="text-muted">Còn lại: <?= $q['soLuongTon'] ?> món</small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- MODAL NẠP TIỀN (CHỌN PHƯƠNG THỨC + GHI LỊCH SỬ) -->
<div class="modal fade" id="modalNapTien">
    <div class="modal-dialog modal-lg">
        <form method="POST">
            <div class="modal-content bg-dark text-white border-0 rounded-4 shadow-lg">
                <div class="modal-header bg-success border-0">
                    <h4 class="modal-title fw-bold">NẠP TIỀN THẺ: <span id="nap_maThe_show" class="text-warning"></span></h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="maThe" id="nap_maThe">

                    <div class="row g-3 mb-4">
                        <div class="col-4">
                            <input type="radio" class="btn-check" name="phuongthuc" id="tm" value="tienmat" checked>
                            <label class="btn btn-outline-success w-100 py-4 rounded-3" for="tm">Tiền mặt</label>
                        </div>
                        <div class="col-4">
                            <input type="radio" class="btn-check" name="phuongthuc" id="ck" value="chuyenkhoan">
                            <label class="btn btn-outline-info w-100 py-4 rounded-3" for="ck">Chuyển khoản<br><small>Momo/VietQR</small></label>
                        </div>
                        <div class="col-4">
                            <input type="radio" class="btn-check" name="phuongthuc" id="the" value="the">
                            <label class="btn btn-outline-warning w-100 py-4 rounded-3" for="the">Thẻ ngân hàng</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fs-4">Số tiền nạp</label>
                        <input type="text" name="soTien" id="soTienNap" class="form-control form-control-lg text-end text-warning fw-bold fs-1" placeholder="0" required>
                        <small class="text-success">Cứ 10.000đ = +1 điểm tích lũy</small>
                    </div>

                    <div id="qrSection" class="text-center mb-4" style="display:none">
                        <img src="../assets/qr-momo.jpg" class="img-fluid rounded-4 shadow-lg" style="max-height:320px">
                        <p class="mt-3 fs-5">Nội dung: <code class="bg-light text-dark px-3 py-2 rounded">NAP <?= $_SESSION['nhanvien']??'ADMIN' ?> <span id="maTheQR"></span></code></p>
                    </div>

                    <div class="text-center">
                        <button type="button" class="btn btn-outline-light btn-sm mx-1" onclick="goiY(100000)">100K</button>
                        <button type="button" class="btn btn-outline-light btn-sm mx-1" onclick="goiY(200000)">200K</button>
                        <button type="button" class="btn btn-outline-light btn-sm mx-1" onclick="goiY(500000)">500K</button>
                        <button type="button" class="btn btn-outline-light btn-sm mx-1" onclick="goiY(1000000)">1 TRIỆU</button>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" name="nap_xacnhan" class="btn btn-success btn-lg px-5 rounded-pill shadow-lg">XÁC NHẬN NẠP TIỀN</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Đổi quà -->
<div class="modal fade" id="modalQua">
    <div class="modal-dialog">
        <form method="POST">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white"><h5>Chọn quà để đổi</h5></div>
                <div class="modal-body">
                    <input type="hidden" name="maThe" id="qua_maThe">
                    <select name="idQua" class="form-select" required>
                        <?php foreach($qua as $q): if($q['soLuongTon']>0): ?>
                        <option value="<?= $q['id'] ?>"><?= $q['tenQua'] ?> - <?= $q['diemCan'] ?> điểm (còn <?= $q['soLuongTon'] ?>)</option>
                        <?php endif; endforeach; ?>
                    </select>
                </div>
                <div class="modal-footer">
                    <button name="doiQua" class="btn btn-primary btn-lg">Đổi quà</button>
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
    document.getElementById('maTheQR').textContent = ma;
    document.getElementById('soTienNap').value = '';
    document.getElementById('qrSection').style.display = 'none';
    new bootstrap.Modal('#modalNapTien').show();
}
function doiQua(ma) { 
    document.getElementById('qua_maThe').value = ma; 
    new bootstrap.Modal('#modalQua').show(); 
}

document.querySelectorAll('[name=phuongthuc]').forEach(el => {
    el.addEventListener('change', () => {
        document.getElementById('qrSection').style.display = el.value === 'chuyenkhoan' ? 'block' : 'none';
    });
});
function goiY(tien) {
    document.getElementById('soTienNap').value = tien.toLocaleString('vi-VN');
}
</script>
</body>
</html>