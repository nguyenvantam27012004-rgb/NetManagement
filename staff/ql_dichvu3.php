<?php
session_start();
if (!isset($_SESSION['admin']) && !isset($_SESSION['staff'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once dirname(__DIR__) . '/config/database.php';
require_once 'check_permission.php';
canAccess('dichvu');

// === 1. TẠO BẢNG + LỊCH SỬ NHẬP KHO (tự động ghi log mọi lần nhập) ===


// === 2. CẬP NHẬT TRẠNG THÁI TỒN KHO TỰ ĐỘNG ===
$pdo->exec("UPDATE dichvu SET trangThai = CASE
    WHEN soLuongTon = 0 THEN 'OUT_OF_STOCK'
    WHEN soLuongTon <= 10 THEN 'LOW_STOCK'
    ELSE 'AVAILABLE' END");

// === 3. XỬ LÝ THÊM / SỬA / XÓA / NHẬP KHO NHANH ===
if ($_POST) {
    $maDV = strtoupper(trim($_POST['maDV'] ?? ''));
    $tenDV = trim($_POST['tenDV'] ?? '');
    $donGia = (float)($_POST['donGia'] ?? 0);
    $soLuongTon = (int)($_POST['soLuongTon'] ?? 0);

    if (isset($_POST['add'])) {
        $pdo->prepare("INSERT INTO dichvu (maDV,tenDV,donGia,soLuongTon,anhDV) VALUES(?,?,?,?,?)")
            ->execute([$maDV,$tenDV,$donGia,$soLuongTon,$_POST['anhDV']??'']);
    }
    if (isset($_POST['edit'])) {
        $pdo->prepare("UPDATE dichvu SET tenDV=?,donGia=?,soLuongTon=?,anhDV=? WHERE maDV=?")
            ->execute([$tenDV,$donGia,$soLuongTon,$_POST['anhDV']??'',$maDV]);
    }
    if (isset($_POST['delete'])) {
        $pdo->prepare("DELETE FROM dichvu WHERE maDV=?")->execute([$maDV]);
    }
    if (isset($_POST['nhapkho'])) {
        $sl = (int)$_POST['sl'];
        $nguoi = $_SESSION['admin'] ?? $_SESSION['staff'] ?? 'Admin';
        $pdo->prepare("UPDATE dichvu SET soLuongTon = soLuongTon + ? WHERE maDV=?")
            ->execute([$sl, $maDV]);
        $pdo->prepare("INSERT INTO lichsunhapkho (maDV,soLuongNhap,nguoiNhap) VALUES(?,?,?)")
            ->execute([$maDV, $sl, $nguoi]);
    }
    header("Location: ql_dichvu.php");
    exit();
}

// LẤY DỮ LIỆU + LẤY DỮ LIỆU SỬA (JSON)
if (isset($_GET['get'])) {
    $stmt = $pdo->prepare("SELECT * FROM dichvu WHERE maDV=?");
    $stmt->execute([$_GET['get']]);
    header('Content-Type: application/json');
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC) ?: []);
    exit();
}

$dichvu = $pdo->query("SELECT * FROM dichvu ORDER BY maDV")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Dịch vụ • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body{background:#f0f2f5;font-family:'Segoe UI',sans-serif}
        .navbar{background:linear-gradient(45deg,#667eea,#764ba2)}
        .low-stock{background:#ffebee !important;color:#c62828 !important;font-weight:bold}
        .out-stock{background:#fff3cd !important;color:#856404 !important}
        .table th{background:#e3f2fd}
    </style>
</head>
<body>

<nav class="navbar navbar-dark text-white mb-4">
    <div class="container-fluid">
        <a href="index.php" class="navbar-brand fw-bold fs-4">ADMIN • TÂM TIỀN NET</a>
        <a href="../auth/logout.php" class="btn btn-outline-light">Đăng xuất</a>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
          <a href="index1.php" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
        <h2 class="text-success">Quản lý Dịch vụ (<?= count($dichvu) ?> món)</h2>
        <button class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#modalDV" onclick="resetForm()">
            Thêm món mới
        </button>
    </div>

    <div class="card shadow">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Mã món</th>
                        <th>Tên món</th>
                        <th>Giá</th>
                        <th>Tồn kho</th>
                        <th>Trạng thái</th>
                        <th>Nhập kho nhanh</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($dichvu as $dv):
                        $rowClass = $dv['trangThai']=='LOW_STOCK' ? 'low-stock' : ($dv['trangThai']=='OUT_OF_STOCK' ? 'out-stock' : '');
                    ?>
                    <tr class="<?= $rowClass ?>">
                        <td><strong><?= $dv['maDV'] ?></strong></td>
                        <td><?= htmlspecialchars($dv['tenDV']) ?></td>
                        <td class="text-danger fw-bold"><?= number_format($dv['donGia']) ?>đ</td>
                        <td><?= $dv['soLuongTon'] ?>
                            <?php if($dv['trangThai']=='LOW_STOCK'): ?>
                                <span class="badge bg-danger ms-2">Sắp hết hàng</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($dv['trangThai']=='OUT_OF_STOCK'): ?>
                                <span class="badge bg-secondary">Hết hàng</span>
                            <?php elseif($dv['trangThai']=='LOW_STOCK'): ?>
                                <span class="badge bg-warning text-dark">Còn ít</span>
                            <?php else: ?>
                                <span class="badge bg-success">Còn hàng</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">Nhập kho</button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" onclick="nhapKho('<?= $dv['maDV'] ?>',50)">+50</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="nhapKho('<?= $dv['maDV'] ?>',100)">+100</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="nhapKho('<?= $dv['maDV'] ?>',500)">+500</a></li>
                                </ul>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="edit('<?= $dv['maDV'] ?>')" title="Sửa">
                                Sửa
                            </button>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Xóa món <?= addslashes($dv['tenDV']) ?>?')">
                                <input type="hidden" name="maDV" value="<?= $dv['maDV'] ?>">
                                <button type="submit" name="delete" class="btn btn-danger btn-sm" title="Xóa">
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
<div class="modal fade" id="modalDV">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalTitle">Thêm món mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="maDV" id="maDV">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mã món (VD: DV006)</label>
                        <input type="text" name="maDV" id="inputMa" class="form-control text-uppercase" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên món</label>
                        <input type="text" name="tenDV" id="tenDV" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Đơn giá (VNĐ)</label>
                        <input type="number" name="donGia" id="donGia" class="form-control" min="1000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Số lượng tồn kho</label>
                        <input type="number" name="soLuongTon" id="soLuongTon" class="form-control" min="0" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tên file ảnh (không bắt buộc)</label>
                        <input type="text" name="anhDV" id="anhDV" class="form-control" placeholder="tra-sua.jpg">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="add" id="btnAdd" class="btn btn-success">Thêm mới</button>
                    <button type="submit" name="edit" id="btnEdit" class="btn btn-primary" style="display:none">Cập nhật</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function nhapKho(ma, sl) {
    if(confirm('Nhập thêm '+sl+' món '+ma+' vào kho?')) {
        const f = document.createElement('form');
        f.method = 'POST';
        f.innerHTML = `<input name="maDV" value="${ma}"><input name="sl" value="${sl}"><input type="hidden" name="nhapkho">`;
        document.body.appendChild(f); f.submit();
    }
}
function edit(ma) {
    fetch('?get='+ma).then(r=>r.json()).then(d=>{
        document.getElementById('modalTitle').textContent = 'Sửa món '+ma;
        document.getElementById('maDV').value = d.maDV;
        document.getElementById('inputMa').value = d.maDV;
        document.getElementById('inputMa').readOnly = true;
        document.getElementById('tenDV').value = d.tenDV;
        document.getElementById('donGia').value = d.donGia;
        document.getElementById('soLuongTon').value = d.soLuongTon;
        document.getElementById('anhDV').value = d.anhDV||'';
        document.getElementById('btnAdd').style.display='none';
        document.getElementById('btnEdit').style.display='block';
        new bootstrap.Modal('#modalDV').show();
    });
}
function resetForm() {
    document.getElementById('modalTitle').textContent = 'Thêm món mới';
    document.querySelector('#modalDV form').reset();
    document.getElementById('inputMa').readOnly = false;
    document.getElementById('btnAdd').style.display='block';
    document.getElementById('btnEdit').style.display='none';
}
</script>
</body>
</html>