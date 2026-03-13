<?php
session_start();

// TỰ ĐỘNG CHUYỂN HƯỚNG KHI ĐÃ ĐĂNG NHẬP
if (isset($_SESSION['level'])) {
    switch ($_SESSION['level']) {
        case 'admin':    header("Location: admin/index1.php"); exit();
        case 'staff':    header("Location: staff/index3.php"); exit();
        case 'customer': header("Location: customer/index2.php"); exit();
    }
}

require_once 'config/database.php'; // hoặc '../config/database.php' tùy vị trí

// === LẤY GIÁ GIỜ TỪ DATABASE (CẬP NHẬT REALTIME) ===
$gia_single = $pdo->query("SELECT donGiaPhut FROM may WHERE loaiMay='SINGLE' LIMIT 1")->fetchColumn() ?: 15000;
$gia_couple = $pdo->query("SELECT donGiaPhut FROM may WHERE loaiMay='COUPLE' LIMIT 1")->fetchColumn() ?: 25000;
$gia_vip    = $pdo->query("SELECT donGiaPhut FROM may WHERE loaiMay='VIP' LIMIT 1")->fetchColumn() ?: 80000;

// === LẤY KHUYẾN MÃI ĐANG ACTIVE ===
$today = date('Y-m-d');
$km = $pdo->query("
    SELECT * FROM khuyenmai 
    WHERE trangThai='ACTIVE' 
      AND ngayTao <= '$today' 
      AND ngayKetThuc >= '$today'
    ORDER BY id DESC LIMIT 1
")->fetch();

$khuyenmai = $km 
    ? ($km['loaiKM'] == 'percent' 
        ? "KHUYẾN MÃI KHỦNG: GIẢM {$km['giaTri']}% TOÀN BỘ HÓA ĐƠN!"
        : "KHUYẾN MÃI KHỦNG: TẶNG NGAY " . number_format($km['giaTri']) . "đ!")
    : "KHUYẾN MÃI KHỦNG: NẠP 500K TẶNG NGAY 300K + 1000 POINTS!";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShinEntii NET • Phòng Net Cao Cấp Nhất 2025</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@700;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #0f0f1a; color: #fff; }
        .navbar { background: rgba(0,0,0,0.8); backdrop-filter: blur(10px); position: fixed; top: 0; width: 100%; z-index: 1000; }
        .hero { height: 100vh; background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1606149059548-89b97d9b1e9f') center/cover no-repeat; display: flex; align-items: center; }
        .price-card { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 20px; transition: all 0.4s; }
        .price-card:hover { transform: translateY(-15px); box-shadow: 0 20px 40px rgba(0,255,255,0.3); }
        .promo { background: linear-gradient(45deg, #ff00aa, #00ffff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900; }
        .facility i { font-size: 3rem; color: #00ffff; }
        .text-cyan { color: #00ffff !important; }
        .bg-gradient-cyan { background: linear-gradient(45deg, #667eea, #764ba2); }
        .btn-outline-cyan { border-color: #00ffff; color: #00ffff; }
        .btn-outline-cyan:hover { background: #00ffff; color: #000; }
        .btn-cyan { background: linear-gradient(45deg, #667eea, #764ba2); border: none; }
    </style>
</head>
<body>

<!-- Navbar góc trên bên phải -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid justify-content-end">
        <div class="d-flex gap-3">
            <a href="auth/login.php" class="btn btn-outline-cyan text-white px-4"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập</a>
            <a href="auth/register.php" class="btn btn-cyan text-white px-4"><i class="bi bi-person-plus"></i> Đăng ký</a>
        </div>
    </div>
</nav>

<!-- Hero + Thương hiệu -->
<section class="hero text-center">
    <div class="container">
        <h1 class="display-1 fw-bold text-cyan">ShinEntii NET</h1>
        <p class="fs-2 mb-4">Phòng Net Cao Cấp • Gaming • Streaming • Chill</p>
        <div class="badge bg-gradient-cyan fs-3 px-5 py-3 rounded-pill mb-4">
            <?= $khuyenmai ?> <!-- TỰ ĐỘNG CẬP NHẬT TỪ CẤU HÌNH -->
        </div>
    </div>
</section>

<!-- Bảng giá – TỰ ĐỘNG LẤY TỪ DATABASE -->
<section id="price" class="py-5 bg-dark">
    <div class="container">
        <h2 class="text-center mb-5 display-5">BẢNG GIÁ DỊCH VỤ</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="price-card p-5 text-center border border-cyan">
                    <h3 class="fw-bold">SINGLE</h3>
                    <h2 class="text-cyan"><?= number_format($gia_single) ?>/giờ</h2>
                    <ul class="list-unstyled mt-4">
                        <li>PC RTX 3060 • 27" 144Hz</li>
                        <li>Ghế công thái học</li>
                        <li>Nước lọc miễn phí</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="price-card p-5 text-center border border-warning shadow-lg">
                    <div class="badge bg-warning text-dark position-absolute top-0 start-50 translate-middle-x">HOT</div>
                    <h3 class="fw-bold">COUPLE</h3>
                    <h2 class="text-warning"><?= number_format($gia_couple) ?>/giờ</h2>
                    <ul class="list-unstyled mt-4">
                        <li>2 PC RTX 4070 • 32" 165Hz</li>
                        <li>Ghế đôi siêu êm</li>
                        <li>2 nước ngọt miễn phí</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="price-card p-5 text-center border border-danger">
                    <h3 class="fw-bold">VIP ROOM</h3>
                    <h2 class="text-danger"><?= number_format($gia_vip) ?>/5 giờ</h2>
                    <ul class="list-unstyled mt-4">
                        <li>4 PC RTX 4090 • 49" OLED</li>
                        <li>Phòng riêng • Sofa • PS5</li>
                        <li>Đồ ăn nhẹ không giới hạn</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Chính sách & Ưu đãi – GIỮ NGUYÊN GIAO DIỆN CŨ -->
<section class="py-5 bg-black">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h2 class="display-6 mb-4">ƯU ĐÃI SIÊU KHỦNG</h2>
               <!-- ƯU ĐÃI SIÊU KHỦNG – TỰ ĐỘNG LẤY TỪ DATABASE -->
                <?php
                $uuDaiList = $pdo->query("SELECT noiDung FROM uudai ORDER BY thuTu ASC")->fetchAll(PDO::FETCH_COLUMN);
                if (empty($uuDaiList)) {
                    $uuDaiList = [
                        'Nạp 200K → Tặng 50K',
                        'Nạp 500K → Tặng 300K + 1000 points',
                        'Thành viên VIP → Giảm 20% giờ chơi',
                        'Giờ vàng 13h-17h → Chỉ 12K/giờ'
                    ];
                }
                ?>
                <ul class="list-unstyled fs-5">
                    <?php foreach($uuDaiList as $ud): ?>
                    <li class="mb-3"><span class="text-cyan">✓</span> <?= htmlspecialchars($ud) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-md-6">
                <h2 class="display-6 mb-4">CƠ SỞ VẬT CHẤT</h2>
                <!-- CƠ SỞ VẬT CHẤT – TỰ ĐỘNG LẤY TỪ DATABASE -->
                <?php
                $csList = $pdo->query("SELECT icon, tieuDe FROM CoSoVatChat ORDER BY thuTu ASC")->fetchAll(PDO::FETCH_ASSOC);
                if (empty($csList)) {
                    // Dữ liệu mặc định nếu chưa có trong DB
                    $csList = [
                        ['icon' => 'bi-cpu-fill', 'tieuDe' => 'RTX 4090'],
                        ['icon' => 'bi-display-fill', 'tieuDe' => '240Hz OLED'],
                        ['icon' => 'bi-wind', 'tieuDe' => 'Điều hòa 2 chiều'],
                        ['icon' => 'bi-cup-straw', 'tieuDe' => 'Menu đồ ăn đa dạng'],
                        ['icon' => 'bi-wifi', 'tieuDe' => 'Internet 1Gbps'],
                        ['icon' => 'bi-car-front-fill', 'tieuDe' => 'Chỗ để xe miễn phí'],
                    ];
                }
                ?>
                <div class="row text-center">
                    <?php foreach($csList as $cs): ?>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="facility">
                            <i class="<?= htmlspecialchars($cs['icon']) ?>" style="font-size:3rem;color:#00ffff"></i>
                        </div>
                        <br><?= htmlspecialchars($cs['tieuDe']) ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark py-4 text-center">
    <p>© 2025 ShinEntii NET • Hotline: 0909.888.999 • Địa chỉ: 123 Đường Gaming, Q.1, HCM</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>