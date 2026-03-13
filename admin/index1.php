<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@700;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>
    <style>
        :root {
            --cyan: #00ffff;
            --pink: #ff00aa;
            --dark: #0f0f1a;
            --glass: rgba(255,255,255,0.08);
        }
        body {
            background: var(--dark);
            color: #e0fbfc;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, #1a1a2e, #16213e) !important;
            border-bottom: 3px solid var(--cyan);
            box-shadow: 0 10px 30px rgba(0,255,255,0.3);
        }
        .sidebar {
            background: rgba(20,25,45,0.95);
            backdrop-filter: blur(15px);
            border-right: 2px solid var(--cyan);
            min-height: 100vh;
            padding-top: 2rem;
        }
        .sidebar .list-group-item {
            background: transparent;
            border: none;
            color: #aaa;
            padding: 1rem 1.5rem;
            border-radius: 15px;
            margin: 0.5rem 1rem;
            transition: all 0.3s;
        }
        .sidebar .list-group-item:hover,
        .sidebar .list-group-item.active {
            background: linear-gradient(45deg, var(--cyan), var(--pink));
            color: white !important;
            transform: translateX(10px);
            box-shadow: 0 10px 20px rgba(0,255,255,0.4);
        }
        .stat-card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(0,255,255,0.3);
            border-radius: 20px;
            transition: all 0.4s;
        }
        .stat-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0,255,255,0.3);
            border-color: var(--cyan);
        }
        .pc-card {
            background: var(--glass);
            border: 2px solid #333;
            border-radius: 20px;
            height: 160px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: all 0.4s;
            font-weight: bold;
            position: relative;
            overflow: hidden;
        }
        .pc-empty   { border-color: #00ff88; box-shadow: 0 0 20px rgba(0,255,136,0.5); }
        .pc-inuse   { border-color: #ff3366; box-shadow: 0 0 30px rgba(255,51,102,0.7); animation: pulse 2s infinite; }
        .pc-maint   { border-color: #ffaa00; box-shadow: 0 0 20px rgba(255,170,0,0.5); }
        @keyframes pulse {
            0%,100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .chart-container {
            background: var(--glass);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid rgba(0,255,255,0.2);
        }
        .toast-custom {
            background: linear-gradient(45deg, var(--pink), var(--cyan));
            color: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(255,0,170,0.6);
            min-width: 350px;
        }
        .badge-new {
            background: linear-gradient(45deg, #ff3366, #ff00aa);
            animation: blink 1s infinite;
        }
        @keyframes blink {
            0%,100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        h1, h2, h3, h4, h5 { 
            background: linear-gradient(45deg, var(--cyan), var(--pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top shadow-lg">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold fs-3">
            ADMIN • ShinEntii NET
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-info">Xin chào, Thầy Thịnh Dễ Thương!</span>
            <a href="../auth/logout.php" class="btn btn-outline-danger rounded-pill px-4">
                Đăng xuất
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid pt-5 mt-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 sidebar">
            <div class="list-group">
                <a href="index1.php" class="list-group-item active">
                    Dashboard
                </a>
                <a href="ql_may.php" class="list-group-item">
                    Quản lý máy
                </a>
                <a href="ql_dichvu.php" class="list-group-item">
                    Dịch vụ & Tồn kho
                </a>
                <a href="ql_nhanvien.php" class="list-group-item">
                    Nhân viên
                </a>
                <a href="bao_cao.php" class="list-group-item">
                    Báo cáo doanh thu
                </a>
                <a href="ql_khachhang.php" class="list-group-item">
                    Quản lý Khách hàng
                </a>
                <a href="ql_thanhtoan.php" class="list-group-item">
                    Quản lý Thanh toán
                </a>
                <a href="ql_thethanhvien.php" class="list-group-item">
                    Quản lý Thẻ thành viên
                </a>
                <a href="ql_phienchoi.php" class="list-group-item">
                    Quản lý Phiên chơi
                </a>
                <a href="cauhinh_gia.php" class="list-group-item">
                    Cấu hình Giá & Khuyến mãi
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10 ps-4">
            <!-- Thống kê nhanh -->
            <div class="row g-4 mb-5">
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card p-4 text-center">
                        <h5 class="text-info">Doanh thu hôm nay</h5>
                        <h2 id="doanhThuNgay" class="text-warning fw-bold">0 đ</h2>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card p-4 text-center">
                        <h5 class="text-success">Máy đang hoạt động</h5>
                        <h2 id="mayDangChoi" class="text-cyan fw-bold">0 / 50</h2>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card p-4 text-center">
                        <h5 class="text-warning">Đơn món mới <span id="soDonMoi" class="badge badge-new">0</span></h5>
                        <h2 id="tongDonMoi" class="text-pink fw-bold">0 đơn</h2>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card p-4 text-center">
                        <h5 class="text-danger">Khách đang chơi</h5>
                        <h2 id="khachDangChoi" class="text-cyan fw-bold">0 người</h2>
                    </div>
                </div>
            </div>

            <!-- Biểu đồ + Lưới máy -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="chart-container">
                        <h3 class="text-center mb-4">DOANH THU 7 NGÀY GẦN NHẤT</h3>
                        <canvas id="chartDoanhThu"></canvas>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg" style="background:var(--glass);backdrop-filter:blur(15px);border-radius:20px">
                        <div class="card-header text-center text-cyan fw-bold">
                            TRẠNG THÁI MÁY (Realtime)
                        </div>
                        <div class="card-body p-3">
                            <div id="gridMay" class="row g-3">
                                <!-- Load realtime -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast thông báo chung (nạp tiền, đổi quà, thêm máy, gọi món...) -->
<div id="toastContainer" class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999"></div>

<audio id="soundNewOrder" src="assets/sound/ting.mp3" preload="auto"></audio>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Biểu đồ gradient
    const ctx = document.getElementById('chartDoanhThu').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, '#00ffff');
    gradient.addColorStop(1, '#ff00aa');

    const chart = new Chart(ctx, {
        type: 'line',
        data: { labels: [], datasets: [{ label: 'Doanh thu (đ)', data: [], borderColor: '#00ffff', backgroundColor: gradient, tension: 0.4, fill: true }] },
        options: { responsive: true, plugins: { legend: { labels: { color: '#fff' } } }, scales: { x: { grid: { color: 'rgba(255,255,255,0.1)' } }, y: { grid: { color: 'rgba(255,255,255,0.1)' } } } }
    });

    function loadDashboard() {
        fetch('api_admin.php')
            .then(r => r.json())
            .then(data => {
                // Cập nhật thống kê
                document.getElementById('doanhThuNgay').textContent = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(data.doanhThuNgay);
                document.getElementById('mayDangChoi').textContent = data.mayDangChoi + ' / ' + data.tongMay;
                document.getElementById('khachDangChoi').textContent = data.khachDangChoi + ' người';
                document.getElementById('tongDonMoi').textContent = data.donMoi.length + ' đơn';
                document.getElementById('soDonMoi').textContent = data.donMoi.length;

                // Biểu đồ
                chart.data.labels = data.chart7ngay.labels;
                chart.data.datasets[0].data = data.chart7ngay.data;
                chart.update();

                // Lưới máy
                let html = '';
                data.may.forEach(m => {
                    let status = m.trangThai === 'EMPTY' ? 'pc-empty' : m.trangThai === 'IN_USE' ? 'pc-inuse' : 'pc-maint';
                    let info = m.trangThai === 'IN_USE' ? `<small class="text-warning">${m.hoTen || 'Khách vãng lai'}</small><br><small>${m.thoiGianChoi} phút - ${new Intl.NumberFormat('vi-VN').format(m.tienHienTai)}đ</small>` :
                              m.trangThai === 'MAINT' ? '<small class="text-warning">Bảo trì</small>' : '<small class="text-success fw-bold">MÁY TRỐNG</small>';
                    html += `
                        <div class="col-4 col-md-3 col-lg-2">
                            <div class="pc-card text-center ${status}">
                                <h5 class="mb-2">${m.tenMay}</h5>
                                ${info}
                            </div>
                        </div>`;
                });
                document.getElementById('gridMay').innerHTML = html;

                // Thông báo đơn món mới + các sự kiện khác (nạp tiền, đổi quà, thêm máy...)
                if (data.notifications && data.notifications.length > 0) {
                    data.notifications.forEach(noti => showToast(noti));
                    document.getElementById('soundNewOrder').play();
                }
            });
    }

    function showToast(noti) {
        const toast = document.createElement('div');
        toast.className = 'toast toast-custom align-items-center text-white border-0';
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <strong>${noti.title}</strong><br>
                    ${noti.message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>`;
        document.getElementById('toastContainer').appendChild(toast);
        new bootstrap.Toast(toast, { delay: 10000 }).show();
    }

    loadDashboard();
    setInterval(loadDashboard, 5000);
</script>
</body>
</html>