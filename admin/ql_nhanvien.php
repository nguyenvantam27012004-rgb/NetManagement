<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once '../config/database.php';

$msg = '';
if ($_POST) {
    $maNV   = strtoupper(trim($_POST['maNV']));
    $hoTen  = trim($_POST['hoTen']);
    $taiKhoan = trim($_POST['taiKhoan']);
    $email  = trim($_POST['email'] ?? '');
    $matKhau = !empty($_POST['matKhau']) ? password_hash($_POST['matKhau'], PASSWORD_DEFAULT) : null;

    $qMay    = isset($_POST['qMay']) ? 1 : 0;
    $qDichVu = isset($_POST['qDichVu']) ? 1 : 0;
    $qThanhToan = isset($_POST['qThanhToan']) ? 1 : 0;
    $qBaoCao = isset($_POST['qBaoCao']) ? 1 : 0;
    $dangLam = isset($_POST['dangLam']) ? 1 : 0;

    try {
        if (isset($_POST['add'])) {
            $pdo->prepare("INSERT INTO nhanvien 
                (maNV, hoTen, taiKhoan, matKhau, email, dangLamViec, 
                 quyenQuanLyMay, quyenQuanLyDichVu, quyenThanhToan, quyenXemBaoCao, ngayTao) 
                VALUES (?,?,?, ?,?, ?, ?,?,?,?, NOW())")
                ->execute([$maNV, $hoTen, $taiKhoan, $matKhau, $email, $dangLam, $qMay, $qDichVu, $qThanhToan, $qBaoCao]);
            $msg = "Thêm nhân viên thành công!";
        }

        if (isset($_POST['edit'])) {
            $sql = "UPDATE nhanvien SET hoTen=?, taiKhoan=?, email=?, dangLamViec=?, 
                    quyenQuanLyMay=?, quyenQuanLyDichVu=?, quyenThanhToan=?, quyenXemBaoCao=?";
            $params = [$hoTen, $taiKhoan, $email, $dangLam, $qMay, $qDichVu, $qThanhToan, $qBaoCao];
            if ($matKhau) {
                $sql .= ", matKhau=?";
                $params[] = $matKhau;
            }
            $sql .= " WHERE maNV=?";
            $params[] = $maNV;
            $pdo->prepare($sql)->execute($params);
            $msg = "Cập nhật nhân viên $maNV thành công!";
        }

        if (isset($_POST['delete'])) {
            $pdo->prepare("DELETE FROM nhanvien WHERE maNV=?")->execute([$maNV]);
            $msg = "Đã xóa nhân viên $maNV!";
        }
    } catch (Exception $e) {
        $msg = "Lỗi: " . $e->getMessage();
    }
    header("Location: ql_nhanvien.php?msg=" . urlencode($msg));
    exit();
}

$nhanvien = $pdo->query("SELECT * FROM nhanvien ORDER BY ngayTao DESC")->fetchAll();
$msg = $_GET['msg'] ?? '';
?>

<!DOCTYPE html>
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phân quyền Nhân viên • ShinEntii NET</title>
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
        .card-nv {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0,255,255,0.3);
            border-radius: 20px;
            transition: all 0.4s;
        }
        .card-nv:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0,255,255,0.4);
            border-color: var(--cyan);
        }
        .nv-row {
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            transition: all 0.3s;
        }
        .nv-row:hover {
            background: rgba(0,255,255,0.1);
            transform: translateX(10px);
        }
        .status-active   { background: rgba(0,255,136,0.2); border-left: 5px solid #00ff88; }
        .status-inactive { background: rgba(255,51,102,0.2); border-left: 5px solid #ff3366; }
        .badge-permission {
            background: linear-gradient(45deg, var(--cyan), var(--pink));
            color: white;
            font-size: 0.9rem;
            padding: 6px 12px;
            border-radius: 20px;
            margin: 2px;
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
        <a href="index1.php" class="navbar-brand fw-bold fs-3">
            ADMIN • SHINENTII NET
        </a>
        <a href="../auth/logout.php" class="btn btn-outline-danger rounded-pill px-4">Đăng xuất</a>
       
    </div>
</nav>

<div class="container pt-5 mt-5">
     <a href="index1.php" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">PHÂN QUYỀN NHÂN VIÊN</h1>
        <p class="fs-3 text-info">Tổng: <strong class="text-warning"><?= count($nhanvien) ?></strong> nhân viên</p>
    </div>

    <?php if($msg): ?>
    <div class="alert <?= strpos($msg,'thành công')!==false ? 'alert-success' : 'alert-danger' ?> text-center rounded-pill fs-4 shadow-lg mb-4">
        <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

    <div class="text-end mb-4">
        <button class="btn btn-add btn-lg rounded-pill shadow-lg px-5 text-white" data-bs-toggle="modal" data-bs-target="#modalNV" onclick="clearForm()">
            THÊM NHÂN VIÊN
        </button>
    </div>

    <div class="card-nv shadow-lg">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>MÃ NV</th>
                        <th>HỌ TÊN</th>
                        <th>TÀI KHOẢN</th>
                        <th>TRẠNG THÁI</th>
                        <th>QUYỀN HẠN</th>
                        <th>THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($nhanvien as $nv): ?>
                    <tr class="nv-row <?= $nv['dangLamViec']==0 ? 'status-inactive' : 'status-active' ?>">
                        <td><strong class="text-cyan"><?= $nv['maNV'] ?></strong></td>
                        <td class="fw-bold"><?= htmlspecialchars($nv['hoTen']) ?></td>
                        <td><?= htmlspecialchars($nv['taiKhoan']) ?></td>
                        <td>
                            <span class="badge <?= $nv['dangLamViec'] ? 'bg-success' : 'bg-secondary' ?> fs-6 px-4 py-2">
                                <?= $nv['dangLamViec'] ? 'ĐANG LÀM' : 'ĐÃ NGHỈ' ?>
                            </span>
                        </td>
                        <td>
                            <?php if($nv['quyenQuanLyMay']): ?><span class="badge-permission">Máy</span><?php endif; ?>
                            <?php if($nv['quyenQuanLyDichVu']): ?><span class="badge-permission">Dịch vụ</span><?php endif; ?>
                            <?php if($nv['quyenThanhToan']): ?><span class="badge-permission">Thanh toán</span><?php endif; ?>
                            <?php if($nv['quyenXemBaoCao']): ?><span class="badge-permission">Báo cáo</span><?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-edit text-white btn-sm rounded-pill px-4 me-2" onclick='edit(<?= json_encode($nv, JSON_HEX_QUOT|JSON_HEX_APOS) ?>)' data-bs-toggle="modal" data-bs-target="#modalNV">
                                Sửa
                            </button>
                            <form method="POST" class="d-inline" onsubmit="return confirm('XÓA nhân viên <?= $nv['maNV'] ?>?')">
                                <input type="hidden" name="maNV" value="<?= $nv['maNV'] ?>">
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

<!-- Modal Thêm/Sửa Nhân viên -->
<div class="modal fade" id="modalNV">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST">
            <div class="modal-content bg-dark border-cyan text-white">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-cyan" id="modalTitle">THÊM NHÂN VIÊN MỚI</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="maNV" id="maNV">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Mã NV</label>
                            <input name="maNV" id="fmaNV" class="form-control form-control-lg bg-glass text-white text-uppercase" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Họ tên</label>
                            <input name="hoTen" id="hoTen" class="form-control form-control-lg bg-glass text-white" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tài khoản</label>
                            <input name="taiKhoan" id="taiKhoan" class="form-control form-control-lg bg-glass text-white" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mật khẩu (để trống nếu không đổi)</label>
                            <input type="password" name="matKhau" class="form-control form-control-lg bg-glass text-white" autocomplete="new-password">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input name="email" id="email" class="form-control form-control-lg bg-glass text-white">
                        </div>
                    </div>
                    <hr class="border-secondary">
                    <div class="row g-3">
                        <div class="col-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="qMay" id="qMay"><label class="form-check-label">Quản lý máy</label></div></div>
                        <div class="col-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="qDichVu" id="qDichVu"><label class="form-check-label">Quản lý dịch vụ</label></div></div>
                        <div class="col-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="qThanhToan" id="qThanhToan"><label class="form-check-label">Thanh toán / Nạp tiền</label></div></div>
                        <div class="col-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="qBaoCao" id="qBaoCao"><label class="form-check-label">Xem báo cáo</label></div></div>
                        <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="dangLam" id="dangLam" checked><label class="form-check-label">Đang làm việc</label></div></div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="add" id="btnAdd" class="btn btn-success rounded-pill px-5">THÊM NHÂN VIÊN</button>
                    <button type="submit" name="edit" id="btnEdit" class="btn-primary rounded-pill px-5" style="display:none">CẬP NHẬT</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function edit(nv) {
    document.getElementById('modalTitle').textContent = 'SỬA NHÂN VIÊN ' + nv.maNV;
    document.getElementById('maNV').value = nv.maNV;
    document.getElementById('fmaNV').value = nv.maNV; document.getElementById('fmaNV').readOnly = true;
    document.getElementById('hoTen').value = nv.hoTen;
    document.getElementById('taiKhoan').value = nv.taiKhoan;
    document.getElementById('email').value = nv.email || '';
    document.getElementById('qMay').checked = nv.quyenQuanLyMay == 1;
    document.getElementById('qDichVu').checked = nv.quyenQuanLyDichVu == 1;
    document.getElementById('qThanhToan').checked = nv.quyenThanhToan == 1;
    document.getElementById('qBaoCao').checked = nv.quyenXemBaoCao == 1;
    document.getElementById('dangLam').checked = nv.dangLamViec == 1;
    document.getElementById('btnAdd').style.display = 'none';
    document.getElementById('btnEdit').style.display = 'block';
}
function clearForm() {
    document.getElementById('modalTitle').textContent = 'THÊM NHÂN VIÊN MỚI';
    document.querySelector('#modalNV form').reset();
    document.getElementById('fmaNV').readOnly = false;
    document.getElementById('dangLam').checked = true;
    document.getElementById('btnAdd').style.display = 'block';
    document.getElementById('btnEdit').style.display = 'none';
}
</script>
</body>
</html>