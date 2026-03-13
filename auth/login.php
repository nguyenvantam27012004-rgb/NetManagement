<?php session_start();
    if( isset($_SESSION['admin'])) {
    header("Location: ../admin/index1.php");
    exit();
}
if( isset($_SESSION['maNV'])){
    header("Location: ../staff/index3.php");
    exit();
}
if (isset($_SESSION['maKH'])) {
    header("Location: ../customer/index2.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập • Phòng NET Tâm Như</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            width: 120px;
            height: 120px;
            background: #667eea;
            border-radius: 50%;
            margin: -60px auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        .role-btn {
            border: 2px solid #ddd;
            border-radius: 12px;
            padding: 12px;
            transition: all 0.3s;
        }
        .role-btn.active {
            border-color: #667eea;
            background: #f0f3ff;
            color: #667eea;
            font-weight: bold;
        }
        .btn-login {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 50px;
            padding: 12px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(102,126,234,0.4);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="login-card p-5">
                <div class="text-center">
                    <div class="logo">
                        <i class="bi bi-controller text-white" style="font-size: 3rem;"></i>
                    </div>
                    <h3 class="mb-4 fw-bold text-dark">PHÒNG NET ShinEntii</h3>
                </div>

                <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger text-center">
                    <i class="bi bi-exclamation-triangle"></i> Sai email hoặc mật khẩu!
                </div>
                <?php endif; ?>

                <?php if(isset($_GET['reset'])): ?>
                <div class="alert alert-success text-center">
                    <i class="bi bi-check-circle"></i> Mật khẩu đã được đặt lại thành công!
                </div>
                <?php endif; ?>

                <form action="./process_login.php" method="POST">
                    <!-- Chọn role -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted">Bạn là ai?</label>
                        <div class="row g-2">
                            <div class="col-4">
                                <button type="button" class="role-btn w-100 text-center active" data-role="customer">
                                    <i class="bi bi-person-circle fs-3"></i><br>Khách hàng
                                </button>
                            </div>
                            <div class="col-4">
                                <button type="button" class="role-btn w-100 text-center" data-role="staff">
                                    <i class="bi bi-headset fs-3"></i><br>Nhân viên
                                </button>
                            </div>
                            <div class="col-4">
                                <button type="button" class="role-btn w-100 text-center" data-role="admin">
                                    <i class="bi bi-shield-lock fs-3"></i><br>Admin
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="role" id="role" value="customer">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control form-control-lg" placeholder="nhập email..." required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" name="matkhau" class="form-control form-control-lg" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-login w-100 text-white mb-3">
                        <i class="bi bi-box-arrow-in-right"></i> ĐĂNG NHẬP
                    </button>

                   
                    

                    <div class="text-center">
                        <a href="quen_mat_khau.php" class="text-decoration-none small">
                            <i class="bi bi-key"></i> Quên mật khẩu?
                        </a>
                    </div>
                </form>

                <hr class="my-4">
                <p class="text-center text-muted small">
                    © 2025 Phòng NET Tâm Như • Đồ án tốt nghiệp
                </p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Chọn role
    document.querySelectorAll('.role-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('role').value = this.getAttribute('data-role');
        });
    });
</script>
</body>
</html>