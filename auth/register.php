<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký • SHINENTII NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #00ffff 0%, #ff00aa 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        .logo {
            width: 120px; height: 120px;
            background: linear-gradient(45deg, #00ffff, #ff00aa);
            border-radius: 50%;
            margin: -60px auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(0,255,255,0.6);
        }
        .btn-reg {
            background: linear-gradient(45deg, #00ffff, #ff00aa);
            border: none;
            border-radius: 50px;
            padding: 12px;
            font-weight: bold;
        }
        .glow-text { background: linear-gradient(45deg, #00ffff, #ff00aa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900; }
    </style>
    <!-- ... giữ nguyên head ... -->
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="login-card p-5">
                <!-- ... giữ nguyên logo ... -->

                <!-- THÔNG BÁO THÀNH CÔNG – SỬA DÙNG TEMP + UNSET -->
                <?php if(isset($_GET['success'])): ?>
                    <div class="alert alert-success text-center">
                        <i class="bi bi-check-circle-fill fs-2"></i><br>
                        <strong class="fs-3">ĐĂNG KÝ THÀNH CÔNG!</strong><br><br>
                        Mã KH: <strong class="text-primary fs-4"><?= $_SESSION['maKH_temp'] ?? '' ?></strong><br>
                        Thẻ thành viên: <strong class="text-success fs-4"><?= $_SESSION['maThe_temp'] ?? '' ?></strong><br><br>
                        Đang chuyển về trang đăng nhập...
                    </div>
                    <?php 
                    unset($_SESSION['maKH_temp']); 
                    unset($_SESSION['maThe_temp']); 
                    ?>
                    <script>setTimeout(() => location.href='login.php', 5000);</script>
                <?php endif; ?>

                <!-- THÔNG BÁO LỖI – HIỆN TỪ SESSION -->
                <?php if(isset($_SESSION['error_msg'])): ?>
                    <div class="alert alert-danger text-center">
                        <i class="bi bi-exclamation-triangle"></i> 
                        <?= htmlspecialchars($_SESSION['error_msg']) ?>
                    </div>
                    <?php unset($_SESSION['error_msg']); ?>
                <?php endif; ?>
                    <form action="process_register.php" method="POST">
                    <div class="mb-3">
                        <input type="text" name="hoTen" class="form-control form-control-lg" placeholder="Họ và tên" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control form-control-lg" placeholder="Email" required>
                    </div>
                    <div class="mb-3">
                        <input type="tel" name="soDienThoai" class="form-control form-control-lg" placeholder="Số điện thoại" required>
                    </div>
                    <div class="mb-4">
                        <input type="password" name="matKhau" class="form-control form-control-lg" placeholder="Mật khẩu" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-reg w-100 text-white mb-3">
                        <i class="bi bi-person-plus"></i> ĐĂNG KÝ NGAY
                    </button>

                    <div class="text-center">
                        <a href="login.php" class="text-decoration-none">
                            <i class="bi bi-arrow-left"></i> Quay lại đăng nhập
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
</body>
</html>