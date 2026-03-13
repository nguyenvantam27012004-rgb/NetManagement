<?php
session_start();
if (!isset($_SESSION['customer'])) {
    header("Location: ../auth/login.php");
    exit();
}
$maKH = $_SESSION['maKH'];
?>
<!DOCTYPE html>
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Khách hàng • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@700;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --cyan:#00ffff; --pink:#ff00aa; --dark:#0f0f1a; --glass:rgba(255,255,255,0.08); }
        body { background:var(--dark); color:#e0fbfc; font-family:'Poppins',sans-serif; min-height:100vh; }
        .navbar { background:linear-gradient(135deg,#1a1a2e,#16213e)!important; border-bottom:3px solid var(--cyan); box-shadow:0 10px 30px rgba(0,255,255,0.3); }
        .card-glass { background:var(--glass); backdrop-filter:blur(20px); border:1px solid rgba(0,255,255,0.3); border-radius:25px; transition:all .4s; }
        .card-glass:hover { transform:translateY(-15px); box-shadow:0 25px 50px rgba(0,255,255,0.4); border-color:var(--cyan); }
        .pc-now { border:4px solid var(--cyan); animation:glow 2s infinite; box-shadow:0 0 40px rgba(0,255,255,0.6); }
        @keyframes glow { 0%,100%{box-shadow:0 0 40px rgba(0,255,255,0.6);} 50%{box-shadow:0 0 60px rgba(0,255,255,0.8);} }
        .btn-neon { background:linear-gradient(45deg,var(--cyan),var(--pink)); border:none; border-radius:50px; padding:12px 30px; font-weight:bold; transition:all .3s; }
        .btn-neon:hover { box-shadow:0 0 30px rgba(0,255,255,0.8); transform:scale(1.05); }
        .money { font-size:3.5rem; font-weight:900; background:linear-gradient(45deg,#00ff88,var(--cyan)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        .time-play { font-size:2.5rem; font-weight:bold; background:linear-gradient(45deg,var(--pink),#ff3366); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        .toast-custom { background:linear-gradient(45deg,var(--pink),var(--pink),var(--cyan)); color:white; border-radius:15px; box-shadow:0 10px 30px rgba(255,0,170,0.6); }
        h1,h2,h3,h4,h5 { background:linear-gradient(45deg,var(--cyan),var(--pink)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; font-weight:900; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top shadow-lg">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold fs-4">
            <i class="bi bi-person-circle"></i> Xin chào, <?= htmlspecialchars($_SESSION['hoTenKH']) ?>
        </span>
        <a href="../auth/logout.php" class="btn btn-outline-danger rounded-pill px-4">Đăng xuất</a>
    </div>
</nav>

<div class="container pt-5 mt-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-glass text-center p-4 mb-4">
                <i class="bi bi-person-circle" style="font-size:5rem;color:var(--cyan)"></i>
                <h3 class="mt-3"><?= htmlspecialchars($_SESSION['hoTenKH']) ?></h3>
                <p class="text-muted">Mã KH: <strong class="text-cyan"><?= $maKH ?></strong></p>
                <h2 class="money mt-4" id="soDu">0 đ</h2>
                <button class="btn btn-neon mt-3 px-5">NẠP TIỀN</button>
            </div>

            <div class="card-glass pc-now text-center p-4">
                <h4><i class="bi bi-pc-display"></i> MÁY ĐANG DÙNG</h4>
                <h2 id="mayHienTai" class="text-cyan fw-bold">Chưa mở máy</h2>
                <h3 class="time-play" id="thoiGianChoi">0 phút</h3>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-glass mb-4">
                <div class="card-header text-center" style="background:linear-gradient(45deg,var(--cyan),var(--pink));border-radius:25px 25px 0 0">
                    <h3 class="text-white fw-bold">GỌI MÓN NHANH</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4" id="menuDichVu"></div>
                </div>
            </div>

            <div class="card-glass">
                <div class="card-header text-center" style="background:linear-gradient(45deg,var(--pink),#ff3366);border-radius:25px 25px 0 0">
                    <h3 class="text-white fw-bold">LỊCH SỬ GỌI MÓN HÔM NAY</h3>
                </div>
                <div class="card-body">
                    <div id="lichSuDon" class="text-center text-muted py-5 fs-4">Chưa có đơn nào</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="toastContainer" class="position-fixed bottom-0 end-0 p-3" style="z-index:9999"></div>
<audio id="tingSound" src="../assets/sound/ting.mp3" preload="auto"></audio>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function loadCustomerData() {
        fetch('api_customer.php')
            .then(r => r.json())
            .then(d => {
                document.getElementById('soDu').innerText = new Intl.NumberFormat('vi-VN').format(d.soDu || 0) + ' đ';
                document.getElementById('mayHienTai').innerText = d.mayDangDung || 'Chưa mở máy';
                document.getElementById('thoiGianChoi').innerText = (d.thoiGianChoi || 0) + ' phút';

                let html = '';
                d.dichVu.forEach(dv => {
                    html += `<div class="col-md-4 col-lg-3">
                        <div class="card-glass text-center h-100 p-3">
                            <img src="../assets/img/${dv.anhDV || 'default.jpg'}" class="rounded" style="height:150px;object-fit:cover;width:100%">
                            <h5 class="mt-3">${dv.tenDV}</h5>
                            <p class="text-warning fs-4 fw-bold">${new Intl.NumberFormat('vi-VN').format(dv.donGia)} đ</p>
                            <button class="btn btn-neon w-100" onclick="goiMon('${dv.maDV}')">GỌI NGAY</button>
                        </div>
                    </div>`;
                });
                document.getElementById('menuDichVu').innerHTML = html;

                if (d.lichSu && d.lichSu.length > 0) {
                    let ls = '';
                    d.lichSu.forEach(x => {
                        ls += `<div class="alert alert-info py-3 mb-2 rounded-pill">
                            <strong>${x.tenDV}</strong> × ${x.soLuong} - ${x.gio}
                        </div>`;
                    });
                    document.getElementById('lichSuDon').innerHTML = ls;
                } else {
                    document.getElementById('lichSuDon').innerHTML = '<div class="text-center text-muted py-5 fs-4">Chưa có đơn nào</div>';
                }
            })
            .catch(err => console.error('Lỗi:', err));
    }

    function goiMon(maDV) {
    const form = new FormData();
    form.append('maDV', maDV);

    fetch('api_goimon.php', {
        method: 'POST',
        body: form
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            document.getElementById('tingSound').play();
            const toast = document.createElement('div');
            toast.className = 'toast toast-custom align-items-center';
            toast.innerHTML = `<div class="d-flex">
                <div class="toast-body text-white fw-bold text-center fs-4">
                    ĐÃ GỬI ĐƠN MÓN THÀNH CÔNG!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>`;
            document.getElementById('toastContainer').appendChild(toast);
            new bootstrap.Toast(toast, {delay:5000}).show();

            // RELOAD LỊCH SỬ NGAY SAU KHI GỌI MÓN THÀNH CÔNG
            loadCustomerData();
        } else {
            alert('Lỗi: ' + (res.error || 'Không thể gọi món'));
        }
    })
    .catch(err => {
        console.error(err);
        alert('Lỗi kết nối');
    });
}

    loadCustomerData();
    setInterval(loadCustomerData, 8000);
</script>
</body>
</html>