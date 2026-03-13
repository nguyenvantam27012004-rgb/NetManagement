<?php
session_start();
if (!isset($_SESSION['admin']) && !isset($_SESSION['nhanvien'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once '../config/database.php';

$pdo->exec("UPDATE dichvu SET trangThai = CASE
    WHEN soLuongTon = 0 THEN 'OUT_OF_STOCK'
    WHEN soLuongTon <= 10 THEN 'LOW_STOCK'
    ELSE 'AVAILABLE' END");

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
        $nguoi = $_SESSION['admin'] ?? $_SESSION['nhanvien'] ?? 'Admin';
        $pdo->prepare("UPDATE dichvu SET soLuongTon = soLuongTon + ? WHERE maDV=?")
            ->execute([$sl, $maDV]);
        $pdo->prepare("INSERT INTO lichsunhapkho (maDV,soLuongNhap,nguoiNhap) VALUES(?,?,?)")
            ->execute([$maDV, $sl, $nguoi]);
    }
    header("Location: ql_dichvu.php");
    exit();
}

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
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý Dịch vụ • ShinEntii NET</title>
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
        .card-dv {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0,255,255,0.3);
            border-radius: 20px;
            transition: all 0.4s;
        }
        .card-dv:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0,255,255,0.4);
            border-color: var(--cyan);
        }
        .low-stock { background: rgba(255,0,0,0.15) !important; border-left: 5px solid #ff3366; }
        .out-stock { background: rgba(255,165,0,0.15) !important; border-left: 5px solid #ffaa00; }
        .btn-nhapkho {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: bold;
        }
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
        <h1 class="display-4 fw-bold">QUẢN LÝ DỊCH VỤ & TỒN KHO</h1>
        <p class="fs-3 text-info">Tổng: <strong class="text-warning"><?= count($dichvu) ?></strong> món</p>
    </div>

    <div class="text-end mb-4">
        <button class="btn btn-add btn-lg rounded-pill shadow-lg px-5 text-white" data-bs-toggle="modal" data-bs-target="#modalDV" onclick="resetForm()">
            THÊM MÓN MỚI
        </button>
    </div>

    <div class="card-dv shadow-lg">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>MÃ MÓN</th>
                        <th>TÊN MÓN</th>
                        <th>GIÁ</th>
                        <th>TỒN KHO</th>
                        <th>TRẠNG THÁI</th>
                        <th>NHẬP KHO NHANH</th>
                        <th>THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($dichvu as $dv):
                        $rowClass = $dv['trangThai']=='LOW_STOCK' ? 'low-stock' : ($dv['trangThai']=='OUT_OF_STOCK' ? 'out-stock' : '');
                    ?>
                    <tr class="<?= $rowClass ?>">
                        <td><strong class="text-cyan"><?= $dv['maDV'] ?></strong></td>
                        <td class="fw-bold"><?= htmlspecialchars($dv['tenDV']) ?></td>
                        <td class="text-warning fw-bold fs-5"><?= number_format($dv['donGia']) ?>đ</td>
                        <td>
                            <span class="badge <?= $dv['trangThai']=='LOW_STOCK'?'bg-danger':($dv['trangThai']=='OUT_OF_STOCK'?'bg-secondary':'bg-success') ?>">
                                <?= $dv['soLuongTon'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if($dv['trangThai']=='OUT_OF_STOCK'): ?>
                                <span class="badge bg-secondary">HẾT HÀNG</span>
                            <?php elseif($dv['trangThai']=='LOW_STOCK'): ?>
                                <span class="badge bg-warning text-dark">SẮP HẾT</span>
                            <?php else: ?>
                                <span class="badge bg-success">CÒN HÀNG</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-nhapkho btn-sm dropdown-toggle rounded-pill" data-bs-toggle="dropdown">
                                    NHẬP KHO
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" onclick="nhapKho('<?= $dv['maDV'] ?>',50)">+50 món</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="nhapKho('<?= $dv['maDV'] ?>',100)">+100 món</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="nhapKho('<?= $dv['maDV'] ?>',500)">+500 món</a></li>
                                </ul>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-edit text-white btn-sm rounded-pill px-4 me-2" onclick="edit('<?= $dv['maDV'] ?>')">
                                Sửa
                            </button>
                            <form method="POST" class="d-inline" onsubmit="return confirm('XÓA món <?= addslashes($dv['tenDV']) ?>?')">
                                <input type="hidden" name="maDV" value="<?= $dv['maDV'] ?>">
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
<div class="modal fade" id="modalDV">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST">
            <div class="modal-content bg-dark border-cyan text-white">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-cyan" id="modalTitle">THÊM MÓN MỚI</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="maDV" id="maDV">
                    <div class="mb-3">
                        <label class="form-label">Mã món</label>
                        <input type="text" name="maDV" id="inputMa" class="form-control form-control-lg text-uppercase bg-glass text-white" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tên món</label>
                        <input type="text" name="tenDV" id="tenDV" class="form-control form-control-lg bg-glass text-white" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Đơn giá (VNĐ)</label>
                        <input type="number" name="donGia" id="donGia" class="form-control form-control-lg bg-glass text-white" min="1000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số lượng tồn kho</label>
                        <input type="number" name="soLuongTon" id="soLuongTon" class="form-control form-control-lg bg-glass text-white" min="0" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tên file ảnh (không bắt buộc)</label>
                        <input type="text" name="anhDV" id="anhDV" class="form-control bg-glass text-white" placeholder="tra-sua.jpg">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="add" id="btnAdd" class="btn btn-success rounded-pill px-5">THÊM MỚI</button>
                    <button type="submit" name="edit" id="btnEdit" class="btn btn-primary rounded-pill px-5" style="display:none">CẬP NHẬT</button>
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
        document.getElementById('modalTitle').textContent = 'SỬA MÓN '+ma;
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
    document.getElementById('modalTitle').textContent = 'THÊM MÓN MỚI';
    document.querySelector('#modalDV form').reset();
    document.getElementById('inputMa').readOnly = false;
    document.getElementById('btnAdd').style.display='block';
    document.getElementById('btnEdit').style.display='none';
}
</script>
</body>
</html>