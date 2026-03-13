<?php
session_start();
if (!isset($_SESSION['admin']) && !isset($_SESSION['staff'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once '../config/database.php';

$msg = '';

if ($_POST) {
    $pdo->beginTransaction();
    try {
        if (isset($_POST['xoa'])) {
            $maKH = $_POST['maKH'];
            $pdo->prepare("DELETE FROM khachhang WHERE maKH = ?")->execute([$maKH]);
            $msg = "Đã xóa khách hàng $maKH thành công!";
        }
        if (isset($_POST['edit'])) {
            $pdo->prepare("UPDATE khachhang SET hoTen=?, soDienThoai=?, email=? WHERE maKH=?")
                ->execute([$_POST['hoTen'], $_POST['soDienThoai'], $_POST['email'], $_POST['maKH']]);
            $msg = "Cập nhật thông tin thành công!";
        }
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $msg = "Lỗi: " . $e->getMessage();
    }
    header("Location: ql_khachhang.php?msg=" . urlencode($msg));
    exit();
}

$khach = $pdo->query("SELECT * FROM khachhang ORDER BY ngayDangKy DESC")->fetchAll(PDO::FETCH_ASSOC);
$msg = $_GET['msg'] ?? '';
?>

<!DOCTYPE html>
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý Khách hàng • ShinEntii NET</title>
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
        .card-kh {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0,255,255,0.3);
            border-radius: 25px;
            transition: all 0.4s;
            overflow: hidden;
        }
        .card-kh:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0,255,255,0.4);
            border-color: var(--cyan);
        }
        .avatar {
            width: 90px; height: 90px;
            background: linear-gradient(45deg, var(--cyan), var(--pink));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; font-weight: 900; color: #000;
            margin: 0 auto 15px;
            box-shadow: 0 0 30px rgba(0,255,255,0.6);
        }
        .vip-diamond {
            background: linear-gradient(45deg, #00d4ff, #7fffd4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
            font-size: 1.4rem;
        }
        .vip-gold {
            background: linear-gradient(45deg, #FFD700, #FFA500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
        }
        .badge-points {
            background: linear-gradient(45deg, var(--cyan), var(--pink));
            color: white;
            font-size: 1.1rem;
            padding: 8px 20px;
            border-radius: 50px;
        }
        .btn-edit { background: linear-gradient(45deg, #667eea, #764ba2); border: none; }
        .btn-delete { background: linear-gradient(45deg, #ff3366, #ff00aa); border: none; }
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
        <a href="../auth/logout.php" class="btn btn-outline-danger rounded-pill px-4">Đăng xuất</a>
       
    </div>
</nav>

<div class="container pt-5 mt-5">
     <a href="index1.php" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">QUẢN LÝ KHÁCH HÀNG</h1>
        <p class="fs-3 text-info">Tổng: <strong class="text-warning"><?= count($khach) ?></strong> khách hàng</p>
    </div>

    <?php if($msg): ?>
    <div class="alert alert-success text-center rounded-pill fs-4 shadow-lg mb-4">
        <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

    <?php if(empty($khach)): ?>
    <div class="text-center py-5">
        <i class="bi bi-person-x" style="font-size:8rem; opacity:0.3"></i>
        <p class="fs-2 text-muted mt-4">Chưa có khách hàng nào</p>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach($khach as $k): 
            $diem = $k['diemTichLuy'] ?? 0;
            $tongNap = $k['tongNap'] ?? 0;
            $hang = $diem >= 500 ? '<span class="vip-diamond">VIP KIM CƯƠNG</span>' :
                   ($diem >= 200 ? '<span class="vip-gold">VIP VÀNG</span>' : 'Thành viên Thường');
        ?>
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card card-kh h-100">
                <div class="card-body text-center p-4">
                    <div class="avatar">
                        <?= strtoupper(substr($k['hoTen'] ?? 'K', 0, 1)) ?>
                    </div>
                    <h4 class="fw-bold <?= $diem >= 200 ? 'vip-gold' : '' ?>">
                        <?= htmlspecialchars($k['hoTen'] ?? 'Chưa có tên') ?>
                    </h4>
                    <p class="text-cyan small">Mã: <strong><?= $k['maKH'] ?></strong></p>

                    <div class="mt-3">
                        <p><i class="bi bi-phone text-info"></i> <?= htmlspecialchars($k['soDienThoai'] ?? 'Chưa có') ?></p>
                        <p><i class="bi bi-wallet2 text-warning"></i> <strong class="text-warning fs-5"><?= number_format($tongNap) ?>đ</strong></p>
                        <p class="mb-2">
                            <span class="badge-points me-2"><?= $diem ?> điểm</span>
                            <br><strong>Hạng:</strong> <?= $hang ?>
                        </p>
                        <small class="text-muted">Đăng ký: <?= date('d/m/Y', strtotime($k['ngayDangKy'])) ?></small>
                    </div>

                    <div class="d-flex gap-2 justify-content-center mt-4">
                        <button class="btn btn-edit text-white btn-sm rounded-pill px-4" onclick="edit('<?= $k['maKH'] ?>')">
                            Sửa
                        </button>
                        <form method="POST" class="d-inline" onsubmit="return confirm('XÓA VĨNH VIỄN khách hàng <?= $k['maKH'] ?>?')">
                            <input type="hidden" name="maKH" value="<?= $k['maKH'] ?>">
                            <button type="submit" name="xoa" class="btn btn-delete text-white btn-sm rounded-pill px-4">
                                Xóa
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Sửa -->
<div class="modal fade" id="modalKH">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST">
            <div class="modal-content bg-dark border-cyan text-white">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-cyan">SỬA THÔNG TIN KHÁCH HÀNG</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="maKH" id="maKH">
                    <div class="mb-3">
                        <label class="form-label">Họ tên</label>
                        <input type="text" name="hoTen" id="hoTen" class="form-control form-control-lg bg-glass text-white" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="soDienThoai" id="soDienThoai" class="form-control form-control-lg bg-glass text-white">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control form-control-lg bg-glass text-white">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="edit" class="btn btn-cyan rounded-pill px-4">Cập nhật</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function edit(ma) {
    fetch('?get='+ma)
        .then(r => r.json())
        .then(d => {
            document.getElementById('maKH').value = d.maKH;
            document.getElementById('hoTen').value = d.hoTen || '';
            document.getElementById('soDienThoai').value = d.soDienThoai || '';
            document.getElementById('email').value = d.email || '';
            new bootstrap.Modal('#modalKH').show();
        });
}
</script>
</body>
</html>