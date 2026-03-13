<?php
session_start();
if (!isset($_SESSION['staff']) && !isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once dirname(__DIR__) . '/config/database.php';
require_once 'check_permission.php';
canAccess('may');

// ================== XỬ LÝ THÊM / SỬA / XÓA ==================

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

// Lấy danh sách máy (đảm bảo 100% có giá)
$machines = $pdo->query("SELECT * FROM may ORDER BY maMay")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý máy • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f0f2f5; }
        .table td { vertical-align: middle; }
        .status-empty { background:#d4edda; color:#155724; }
        .status-using { background:#f8d7da; color:#721c24; animation:pulse 2s infinite; }
        .status-maint { background:#fff3cd; color:#856404; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.7} }
    </style>
</head>
<body>

<nav class="navbar navbar-dark text-white" style="background:linear-gradient(45deg,#667eea,#764ba2);">
    <div class="container-fluid">
        <a href="index.php" class="navbar-brand fw-bold fs-4">Nhân Viên • ShinEntii NET</a>
        <a href="../auth/logout.php" class="btn btn-outline-light">Đăng xuất</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="index3.php" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
        <h2>Quản lý máy tính (<?= count($machines) ?> máy)</h2>
        <button class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#formModal" onclick="clearForm()">
            Thêm máy mới
        </button>
    </div>

    <?php if (isset($msg)): ?>
        <div class="alert <?= str_contains($msg,'thành công') ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show">
            <?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Mã máy</th>
                            <th>Tên máy</th>
                            <th>Loại</th>
                            <th>Giá/phút</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($machines as $m): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($m['maMay']) ?></strong></td>
                            <td><?= htmlspecialchars($m['tenMay'] ?? '') ?></td>
                            <td>
                                <span class="badge <?= $m['loaiMay']=='VIP'?'bg-danger':($m['loaiMay']=='COUPLE'?'bg-warning':'bg-primary') ?>">
                                    <?= $m['loaiMay'] ?>
                                </span>
                            </td>
                            <td>
                                <!-- ĐÃ SỬA: không bao giờ null -->
                                <?= number_format($m['donGiaPhut']) ?>đ
                            </td>
                            <td>
                                <span class="badge <?= $m['trangThai']=='EMPTY'?'status-empty':($m['trangThai']=='IN_USE'?'status-using':'status-maint') ?>">
                                    <?= $m['trangThai']=='EMPTY'?'Trống':($m['trangThai']=='IN_USE'?'Đang dùng':'Bảo trì') ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick='editMachine(<?= json_encode($m, JSON_HEX_QUOT|JSON_HEX_APOS) ?>)' data-bs-toggle="modal" data-bs-target="#formModal">
                                    Sửa
                                </button>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Xóa máy <?= $m['maMay'] ?>?')">
                                    <input type="hidden" name="maMay" value="<?= $m['maMay'] ?>">
                                    <button type="submit" name="delete" class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Thêm/Sửa -->
<div class="modal fade" id="formModal">
    <div class="modal-dialog">
        <form method="POST">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><span id="modalTitle">Thêm máy mới</span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="maMay" id="maMay">
                    <div class="mb-3">
                        <label class="form-label">Mã máy (VD: MAY001)</label>
                        <input type="text" name="maMay" id="inputMaMay" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tên máy</label>
                        <input type="text" name="tenMay" id="tenMay" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Loại máy</label>
                        <select name="loaiMay" id="loaiMay" class="form-select" required>
                            <option value="SINGLE">SINGLE</option>
                            <option value="COUPLE">COUPLE</option>
                            <option value="VIP">VIP</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giá/phút</label>
                        <input type="number" name="donGiaPhut" id="donGiaPhut" class="form-control" min="1000" value="5000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="trangThai" id="trangThai" class="form-select" required>
                            <option value="EMPTY">Trống</option>
                            <option value="IN_USE">Đang dùng</option>
                            <option value="MAINT">Bảo trì</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="add" id="btnAdd" class="btn btn-success">Thêm máy</button>
                    <button type="submit" name="edit" id="btnEdit" class="btn btn-primary" style="display:none">Cập nhật</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editMachine(m) {
    document.getElementById('modalTitle').textContent = 'Sửa máy ' + m.maMay;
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
    document.getElementById('modalTitle').textContent = 'Thêm máy mới';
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