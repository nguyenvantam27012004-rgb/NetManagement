<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once '../config/database.php';

$msg = '';

if ($_POST) {
    try {
        $pdo->beginTransaction();

        $pdo->prepare("UPDATE may SET donGiaPhut = ? WHERE loaiMay = 'SINGLE'")->execute([$_POST['gia_single']]);
        $pdo->prepare("UPDATE may SET donGiaPhut = ? WHERE loaiMay = 'COUPLE'")->execute([$_POST['gia_couple']]);
        $pdo->prepare("UPDATE may SET donGiaPhut = ? WHERE loaiMay = 'VIP'")->execute([$_POST['gia_vip']]);

        $pdo->exec("DELETE FROM khuyenmai");
        if (!empty($_POST['km'])) {
            $stmt = $pdo->prepare("INSERT INTO khuyenmai (tenKM, loaiKM, giaTri, dieuKien, ngayTao, ngayKetThuc, trangThai) VALUES (?,?,?,?,?,?, 'ACTIVE')");
            foreach ($_POST['km'] as $km) {
                if (!empty($km['ten']) && !empty($km['giatri'])) {
                    $stmt->execute([$km['ten'], $km['loai'], $km['giatri'], $km['dieukien']??0, $km['tungay'], $km['denngay']]);
                }
            }
        }
                // Lưu ưu đãi
        $pdo->exec("DELETE FROM uudai");
        if (!empty($_POST['uudai'])) {
            $stmt = $pdo->prepare("INSERT INTO uudai (noiDung, thuTu) VALUES (?, ?)");
            $stt = 1;
            foreach ($_POST['uudai'] as $txt) {
                if(trim($txt)!='') $stmt->execute([$txt, $stt++]);
            }
        }

        // Lưu cơ sở vật chất
        $pdo->exec("DELETE FROM cosovatchat");
        if (!empty($_POST['coso_icon'])) {
            $stmt = $pdo->prepare("INSERT INTO cosovatchat (icon, tieuDe, thuTu) VALUES (?, ?, ?)");
            $stt = 1;
            foreach ($_POST['coso_icon'] as $i => $icon) {
                $tieude = $_POST['coso_tieude'][$i] ?? '';
                if(trim($icon)!='' && trim($tieude)!='') {
                    $stmt->execute([$icon, $tieude, $stt++]);
                }
            }
        }

        $pdo->prepare("INSERT INTO cauhinh (ten,giaTri) VALUES (?,?) ON DUPLICATE KEY UPDATE giaTri=VALUES(giaTri)")->execute(['gio_mo_cua', $_POST['gio_mo']]);
        $pdo->prepare("INSERT INTO cauhinh (ten,giaTri) VALUES (?,?) ON DUPLICATE KEY UPDATE giaTri=VALUES(giaTri)")->execute(['gio_dong_cua', $_POST['gio_dong']]);
        $pdo->prepare("INSERT INTO cauhinh (ten,giaTri) VALUES (?,?) ON DUPLICATE KEY UPDATE giaTri=VALUES(giaTri)")->execute(['tich_diem_moi_10k', $_POST['tich_diem']??1]);

        $pdo->commit();
        $msg = "Cập nhật cấu hình thành công! Trang chủ khách đã được làm mới ngay lập tức!";
    } catch (Exception $e) {
        $pdo->rollBack();
        $msg = "Lỗi: " . $e->getMessage();
    }
    header("Location: cauhinh_gia.php?msg=" . urlencode($msg));
    exit();
}

// Lấy dữ liệu hiện tại
$gia_single = $pdo->query("SELECT donGiaPhut FROM may WHERE loaiMay='SINGLE' LIMIT 1")->fetchColumn() ?: 15000;
$gia_couple = $pdo->query("SELECT donGiaPhut FROM may WHERE loaiMay='COUPLE' LIMIT 1")->fetchColumn() ?: 25000;
$gia_vip    = $pdo->query("SELECT donGiaPhut FROM may WHERE loaiMay='VIP' LIMIT 1")->fetchColumn() ?: 80000;

$gioMo = $pdo->query("SELECT giaTri FROM cauhinh WHERE ten='gio_mo_cua'")->fetchColumn() ?: '08:00';
$gioDong = $pdo->query("SELECT giaTri FROM cauhinh WHERE ten='gio_dong_cua'")->fetchColumn() ?: '23:00';
$tichDiem = $pdo->query("SELECT giaTri FROM cauhinh WHERE ten='tich_diem_moi_10k'")->fetchColumn() ?: 1;
$khuyenmai = $pdo->query("SELECT * FROM khuyenmai ORDER BY id DESC")->fetchAll();
$msg = $_GET['msg'] ?? '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cấu hình Giá & Khuyến mãi • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@700;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #0f0f1a; color: #fff; min-height:100vh; }
        .navbar { background: rgba(0,0,0,0.9); backdrop-filter: blur(15px); border-bottom: 2px solid #00ffff; }
        .card-config { background: rgba(255,255,255,0.08); backdrop-filter: blur(15px); border-radius: 25px; border: 1px solid rgba(0,255,255,0.3); }
        .form-control, .form-select { background: rgba(255,255,255,0.1); border: none; color: white; border-radius: 15px; }
        .form-control:focus { background: rgba(255,255,255,0.2); box-shadow: 0 0 20px rgba(0,255,255,0.5); }
        .btn-save { background: linear-gradient(45deg, #667eea, #764ba2); border: none; padding: 15px 50px; border-radius: 50px; font-size: 1.3rem; }
        .btn-preview { background: linear-gradient(45deg, #00ffff, #ff00aa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; border: 2px solid #00ffff; }
        .price-box { background: rgba(0,255,255,0.1); border: 2px solid #00ffff; border-radius: 20px; }
        .promo-badge { background: linear-gradient(45deg, #ff00aa, #00ffff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 2rem; font-weight: 900; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
        <a href="index1.php" class="navbar-brand fw-bold fs-3" style="background: linear-gradient(45deg,#00ffff,#ff00aa); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            ADMIN • ShinEntii NET
        </a>
        <div>
            <a href="../trangchu.php" target="_blank" class="btn btn-outline-light me-3">
                Xem trang chủ
            </a>
            <a href="../auth/logout.php" class="btn btn-outline-danger rounded-pill">Đăng xuất</a>
        </div>
    </div>
</nav>

<div class="container pt-5 mt-5">
    <a href="index1.php" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
    <div class="text-center mb-5 pt-4">
        <h1 class="display-4 fw-bold" style="background: linear-gradient(45deg,#00ffff,#ff00aa); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            CẤU HÌNH GIÁ GIỜ & KHUYẾN MÃI
        </h1>
        <p class="fs-4 text-info">THAY ĐỔI</p>
    </div>

    <?php if($msg): ?>
    <div class="alert alert-success text-center rounded-pill fs-4 shadow-lg">
        <strong><?= htmlspecialchars($msg) ?></strong>
    </div>
    <?php endif; ?>

    <form method="POST" class="card-config shadow-lg p-5">
        <!-- BẢNG GIÁ GIỜ -->
        <h3 class="text-center mb-4 text-cyan fw-bold">BẢNG GIÁ GIỜ</h3>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="price-box p-4">
                    <h4 class="text-info">SINGLE</h4>
                    <input type="number" name="gia_single" value="<?= $gia_single ?>" class="form-control form-control-lg text-center bg-transparent text-cyan fw-bold fs-3">
                    <small class="text-muted">đồng/giờ</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="price-box p-4 border-warning">
                    <h4 class="text-warning">COUPLE <span class="badge bg-warning text-dark">HOT</span></h4>
                    <input type="number" name="gia_couple" value="<?= $gia_couple ?>" class="form-control form-control-lg text-center bg-transparent text-warning fw-bold fs-3">
                    <small class="text-muted">đồng/giờ</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="price-box p-4 border-danger">
                    <h4 class="text-danger">VIP ROOM</h4>
                    <input type="number" name="gia_vip" value="<?= $gia_vip ?>" class="form-control form-control-lg text-center bg-transparent text-danger fw-bold fs-3" >
                    <small class="text-muted">đồng/5 giờ</small>
                </div>
            </div>
        </div>

        <hr class="border-secondary my-5">

        <!-- KHUYẾN MÃI ĐANG HIỆN TRÊN TRANG CHỦ -->
        <h3 class="text-center mb-4 promo">KHUYẾN MÃI</h3>
        <div id="kmList" class="mb-4">
            <?php foreach($khuyenmai as $i => $km): ?>
            <div class="bg-glass rounded-4 p-4 mb-3 border border-info">
                <div class="row g-3 align-items-center">
                    <div class="col-md-5"><input type="text" name="km[<?= $i ?>][ten]" value="<?= htmlspecialchars($km['tenKM']) ?>" class="form-control form-control-lg" placeholder="Tên khuyến mãi"></div>
                    <div class="col-md-2">
                        <select name="km[<?= $i ?>][loai]" class="form-select form-select-lg">
                            <option value="percent" <?= $km['loaiKM']=='percent'?'selected':'' ?>>Giảm %</option>
                            <option value="cash" <?= $km['loaiKM']=='cash'?'selected':'' ?>>Giảm tiền mặt</option>
                        </select>
                    </div>
                    <div class="col-md-2"><input type="number" name="km[<?= $i ?>][giatri]" value="<?= $km['giaTri'] ?>" class="form-control form-control-lg text-center"></div>
                    <div class="col-md-3"><input type="date" name="km[<?= $i ?>][tungay]" value="<?= $km['ngayTao'] ?>" class="form-control"></div>
                    <div class="col-md-3"><input type="date" name="km[<?= $i ?>][denngay]" value="<?= $km['ngayKetThuc'] ?>" class="form-control"></div>
                    <div class="col-1"><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('div').remove()">×</button></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center">
            <button type="button" class="btn btn-info btn-lg rounded-pill px-4" onclick="addKM()">+ Thêm khuyến mãi</button>
        </div>

        <hr class="border-secondary my-5">

        <div class="row g-4">
            <div class="col-md-4">
                <label>Giờ mở cửa</label>
                <input type="time" name="gio_mo" value="<?= $gioMo ?>" class="form-control form-control-lg">
            </div>
            <div class="col-md-4">
                <label>Giờ đóng cửa</label>
                <input type="time" name="gio_dong" value="<?= $gioDong ?>" class="form-control form-control-lg">
            </div>
            <div class="col-md-4">
                <label>Tích điểm (mỗi ? đồng = 1 điểm)</label>
                <input type="number" name="tich_diem" value="<?= $tichDiem ?>" class="form-control form-control-lg text-center">
            </div>
        </div>
                <!-- ƯU ĐÃI SIÊU KHỦNG – CHỈNH SỬA ĐƯỢC Ở ĐÂY -->
        <hr class="border-secondary my-5">
        <h3 class="text-center mb-4 promo">ƯU ĐÃI SIÊU KHỦNG (hiển thị trên trang chủ)</h3>
        <div id="uuDaiList">
            <?php 
            $uuDaiList = $pdo->query("SELECT * FROM UuDai ORDER BY thuTu")->fetchAll();
            foreach($uuDaiList as $i => $ud): ?>
            <div class="input-group mb-3">
                <span class="input-group-text text-cyan">✓</span>
                <input type="text" name="uudai[<?= $i ?>]" value="<?= htmlspecialchars($ud['noiDung']) ?>" class="form-control form-control-lg">
                <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()">×</button>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mb-4">
            <button type="button" class="btn btn-info rounded-pill" onclick="addUuDai()">+ Thêm ưu đãi</button>
        </div>

        <!-- CƠ SỞ VẬT CHẤT – CHỈNH SỬA ĐƯỢC Ở ĐÂY -->
        <h3 class="text-center mb-4 text-cyan">CƠ SỞ VẬT CHẤT (hiển thị trên trang chủ)</h3>
        <div class="row g-3" id="coSoList">
            <?php 
            $csList = $pdo->query("SELECT * FROM cosovatchat ORDER BY thuTu")->fetchAll();
            foreach($csList as $i => $cs): ?>
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="<?= $cs['icon'] ?>"></i></span>
                    <input type="text" name="coso_icon[<?= $i ?>]" value="<?= $cs['icon'] ?>" class="form-control" placeholder="icon class (ví dụ: bi-cpu-fill)">
                    <input type="text" name="coso_tieude[<?= $i ?>]" value="<?= htmlspecialchars($cs['tieuDe']) ?>" class="form-control" placeholder="Tiêu đề">
                    <button type="button" class="btn btn-danger" onclick="this.parentElement.parentElement.remove()">×</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-3">
            <button type="button" class="btn btn-info rounded-pill" onclick="addCoSo()">+ Thêm cơ sở vật chất</button>
        </div>
         <div class="text-center mt-5">
            <button type="submit" class="btn btn-save btn-lg px-5 shadow-lg rounded-pill fs-4">
                LƯU & ÁP DỤNG NGAY CHO TRANG CHỦ
            </button>
        </div>
    </form>
</div>

<script>
let kmIndex = <?= count($khuyenmai) ?>;
function addKM() {
    kmIndex++;
    const html = `<div class="bg-glass rounded-4 p-4 mb-3 border border-info">
        <div class="row g-3 align-items-center">
            <div class="col-md-5"><input type="text" name="km[${kmIndex}][ten]" class="form-control form-control-lg" placeholder="Tên khuyến mãi"></div>
            <div class="col-md-2"><select name="km[${kmIndex}][loai]" class="form-select form-select-lg"><option value="percent">Giảm %</option><option value="cash">Giảm tiền mặt</option></select></div>
            <div class="col-md-2"><input type="number" name="km[${kmIndex}][giatri]" class="form-control form-control-lg text-center"></div>
            <div class="col-md-3"><input type="date" name="km[${kmIndex}][tungay]" class="form-control"></div>
            <div class="col-md-3"><input type="date" name="km[${kmIndex}][denngay]" class="form-control"</div>
            <div class="col-1"><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('div').remove()">×</button></div>
        </div>
    </div>`;
    document.getElementById('kmList').insertAdjacentHTML('beforeend', html);
}
function addUuDai() {
    const list = document.getElementById('uuDaiList');
    const div = document.createElement('div');
    div.className = 'input-group mb-3';
    div.innerHTML = `
        <span class="input-group-text text-cyan">✓</span>
        <input type="text" name="uudai[]" class="form-control form-control-lg" placeholder="Nhập nội dung ưu đãi">
        <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()">×</button>`;
    list.appendChild(div);
}

function addCoSo() {
    const list = document.getElementById('coSoList');
    const div = document.createElement('div');
    div.className = 'col-md-6';
    div.innerHTML = `
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-star-fill"></i></span>
            <input type="text" name="coso_icon[]" class="form-control" placeholder="icon class">
            <input type="text" name="coso_tieude[]" class="form-control" placeholder="Tiêu đề">
            <button type="button" class="btn btn-danger" onclick="this.parentElement.parentElement.remove()">×</button>
        </div>`;
    list.appendChild(div);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>