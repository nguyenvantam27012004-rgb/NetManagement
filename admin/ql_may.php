<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once '../config/database.php';

$msg = '';

if ($_POST) {
    $maMay     = trim($_POST['maMay'] ?? '');
    $tenMay    = trim($_POST['tenMay'] ?? '');
    $loaiMay   = $_POST['loaiMay'] ?? 'SINGLE';
    $donGiaPhut   = (float)($_POST['donGiaPhut'] ?? 5000);
    $trangThai = $_POST['trangThai'] ?? 'EMPTY';

    try {
        if (isset($_POST['add'])) {
            $stmt = $pdo->prepare("INSERT INTO may (maMay, tenMay, loaiMay, donGiaPhut, trangThai) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$maMay, $tenMay, $loaiMay, $donGiaPhut, $trangThai]);
            $msg = "Thêm máy thành công!";
        }
        if (isset($_POST['edit'])) {
            $stmt = $pdo->prepare("UPDATE may SET tenMay=?, loaiMay=?, donGiaPhut=?, trangThai=? WHERE maMay=?");
            $stmt->execute([$tenMay, $loaiMay, $donGiaPhut, $trangThai, $maMay]);
            $msg = "Cập nhật thành công!";
        }
        if (isset($_POST['delete'])) {
            $stmt = $pdo->prepare("DELETE FROM may WHERE maMay = ?");
            $stmt->execute([$maMay]);
            $msg = "Xóa máy thành công!";
        }
    } catch (Exception $e) {
        $msg = "Lỗi: " . $e->getMessage();
    }
}

$machines = $pdo->query("SELECT * FROM may ORDER BY maMay")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý máy • SHINENTII NET</title>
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
        .card-m {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0,255,255,0.3);
            border-radius: 20px;
            transition: all 0.4s;
        }
        .card-m:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0,255,255,0.4);
            border-color: var(--cyan);
        }
        .machine-row {
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            transition: all 0.3s;
        }
        .machine-row:hover {
            background: rgba(0,255,255,0.1);
            transform: translateX(10px);
        }
        .status-empty   { background: rgba(0,255,136,0.2); border-left: 5px solid #00ff88; }
        .status-using   { background: rgba(255,51,102,0.2); border-left: 5px solid #ff3366; animation: pulse 2s infinite; }
        .status-maint   { background: rgba(255,170,0,0.2); border-left: 5px solid #ffaa00; }
        @keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.7; } }
        .btn-add { background: linear-gradient(45deg, var(--cyan), #00ff88); }
        .btn-edit { background: linear-gradient(45deg, #667eea, #764ba2); }
        .btn-delete { background: linear-gradient(45deg, #ff3366, var(--pink)); }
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
        <h1 class="display-4 fw-bold">QUẢN LÝ MÁY TÍNH</h1>
        <p class="fs-3 text-info">Tổng: <strong class="text-warning"><?= count($machines) ?></strong> máy</p>
    </div>

    <?php if (isset($msg)): ?>
    <div class="alert <?= str_contains($msg,'thành công') ? 'alert-success' : 'alert-danger' ?> text-center rounded-pill fs-4 shadow-lg mb-4">
        <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

    <div class="text-end mb-4">
        <button class="btn btn-add btn-lg rounded-pill shadow-lg px-5 text-white" data-bs-toggle="modal" data-bs-target="#formModal" onclick="clearForm()">
            THÊM MÁY MỚI
        </button>
    </div>

    <div class="card-m shadow-lg">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>MÃ MÁY</th>
                        <th>TÊN MÁY</th>
                        <th>LOẠI MÁY</th>
                        <th>GIÁ/PHÚT</th>
                        <th>TRẠNG THÁI</th>
                        <th>THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($machines as $m): ?>
                    <tr class="machine-row <?= $m['trangThai']=='EMPTY'?'status-empty':($m['trangThai']=='IN_USE'?'status-using':'status-maint') ?>">
                        <td><strong class="text-cyan"><?= htmlspecialchars($m['maMay']) ?></strong></td>
                        <td class="fw-bold"><?= htmlspecialchars($m['tenMay'] ?? 'Chưa đặt tên') ?></td>
                        <td>
                            <span class="badge <?= $m['loaiMay']=='VIP'?'bg-danger':($m['loaiMay']=='COUPLE'?'bg-warning text-dark':'bg-primary') ?> fs-6 px-3 py-2">
                                <?= $m['loaiMay'] == 'VIP' ? 'VIP ROOM' : ($m['loaiMay'] == 'COUPLE' ? 'GHẾ ĐÔI' : 'GHẾ ĐƠN') ?>
                            </span>
                        </td>
                        <td class="text-warning fw-bold fs-5"><?= number_format($m['donGiaPhut']) ?>đ</td>
                        <td>
                            <span class="badge <?= $m['trangThai']=='EMPTY'?'bg-success':($m['trangThai']=='IN_USE'?'bg-danger':'bg-warning text-dark') ?> fs-6 px-4 py-2">
                                <?= $m['trangThai']=='EMPTY'?'MÁY TRỐNG':($m['trangThai']=='IN_USE'?'ĐANG DÙNG':'BẢO TRÌ') ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-edit text-white btn-sm rounded-pill px-4 me-2" onclick='editMachine(<?= json_encode($m, JSON_HEX_QUOT|JSON_HEX_APOS) ?>)' data-bs-toggle="modal" data-bs-target="#formModal">
                                Sửa
                            </button>
                            <form method="POST" class="d-inline" onsubmit="return confirm('XÓA máy <?= $m['maMay'] ?>?')">
                                <input type="hidden" name="maMay" value="<?= $m['maMay'] ?>">
                                <button type="submit" name="delete" class="btn btn-delete text-white btn-sm rounded-pill px-4">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Thêm/Sửa -->
<div class="modal fade" id="formModal">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST">
            <div class="modal-content bg-dark border-cyan text-white">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-cyan" id="modalTitle">THÊM MÁY MỚI</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="maMay" id="maMay">
                    <div class="mb-3">
                        <label class="form-label">Mã máy (VD: MAY001)</label>
                        <input type="text" name="maMay" id="inputMaMay" class="form-control form-control-lg bg-glass text-white text-uppercase" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tên máy</label>
                        <input type="text" name="tenMay" id="tenMay" class="form-control form-control-lg bg-glass text-white" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Loại máy</label>
                        <select name="loaiMay" id="loaiMay" class="form-select form-select-lg bg-glass text-white">
                            <option value="SINGLE">GHẾ ĐƠN</option>
                            <option value="COUPLE">GHẾ ĐÔI</option>
                            <option value="VIP">VIP ROOM</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giá/phút (VNĐ)</label>
                        <input type="number" name="donGiaPhut" id="donGiaPhut" class="form-control form-control-lg bg-glass text-white" min="1000" value="5000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="trangThai" id="trangThai" class="form-select form-select-lg bg-glass text-white">
                            <option value="EMPTY">MÁY TRỐNG</option>
                            <option value="IN_USE">ĐANG DÙNG</option>
                            <option value="MAINT">BẢO TRÌ</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="add" id="btnAdd" class="btn btn-success rounded-pill px-5">THÊM MÁY</button>
                    <button type="submit" name="edit" id="btnEdit" class="btn btn-primary rounded-pill px-5" style="display:none">CẬP NHẬT</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editMachine(m) {
    document.getElementById('modalTitle').textContent = 'SỬA MÁY ' + m.maMay;
    document.getElementById('maMay').value = m.maMay;
    document.getElementById('inputMaMay').value = m.maMay;
    document.getElementById('inputMaMay').readOnly = true;
    document.getElementById('tenMay').value = m.tenMay || '';
    document.getElementById('loaiMay').value = m.loaiMay;
    document.getElementById('donGiaPhut').value = m.donGiaPhut;
    document.getElementById('trangThai').value = m.trangThai;

    document.getElementById('btnAdd').style.display = 'none';
    document.getElementById('btnEdit').style.display = 'block';
}
function clearForm() {
    document.getElementById('modalTitle').textContent = 'THÊM MÁY MỚI';
    document.querySelector('#formModal form').reset();
    document.getElementById('inputMaMay').value = '';
    document.getElementById('inputMaMay').readOnly = false;
    document.getElementById('donGiaPhut').value = '5000';
    document.getElementById('btnAdd').style.display = 'block';
    document.getElementById('btnEdit').style.display = 'none';
}
</script>
</body>
</html>