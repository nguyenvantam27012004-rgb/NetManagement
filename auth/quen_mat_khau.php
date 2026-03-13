<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';

// === GỬI LINK ĐẶT LẠI MẬT KHẨU ===
if (isset($_POST['gui_email'])) {
    $email = trim($_POST['email']);

    $stmt = $pdo->prepare("SELECT maKH, hoTen FROM khachhang WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        $error = "Email không tồn tại trong hệ thống!";
    } else {
        // Xóa token cũ
        $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);

        // Tạo token mới
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", time() + 900);

        $pdo->prepare("INSERT INTO password_resets(email, token, expires_at) VALUES(?,?,?)")
            ->execute([$email, $token, $expires]);

        // === ĐÃ DỜI TOÀN BỘ PHẦN GỬI EMAIL VÀO ĐÂY → KHÔNG CÒN WARNING ===
        $link = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . "/quen_mat_khau.php?token=" . $token;

        $to      = $email;
        $subject = 'Đặt lại mật khẩu ShinEntii NET';

        $message = '
        <html>
        <head><meta charset="UTF-8"></head>
        <body style="font-family:Arial,sans-serif">
            <h2>Xin chào ' . htmlspecialchars($user['hoTen']) . ',</h2>
            <p>Click nút bên dưới để đặt lại mật khẩu (hiệu lực 15 phút):</p>
            <div style="text-align:center;margin:40px 0">
                <a href="' . $link . '" 
                   style="background:#667eea;color:white;padding:18px 50px;text-decoration:none;border-radius:50px;font-size:18px;font-weight:bold;display:inline-block">
                   ĐẶT LẠI MẬT KHẨU
                </a>
            </div>
            <p>Nếu bạn không yêu cầu, vui lòng bỏ qua email này.</p>
            <hr><small>Link: ' . $link . '</small>
        </body>
        </html>';

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: ShinEntii NET <no-reply@" . $_SERVER['HTTP_HOST'] . ">\r\n";

        if (mail($to, $subject, $message, $headers)) {
            $success = "Đã gửi link đặt lại mật khẩu đến email của bạn!";
        } else {
            $error = "Gửi email thất bại (mail() chưa bật trên localhost)";
        }
        // === KẾT THÚC PHẦN GỬI EMAIL ===
    }
}

// === XỬ LÝ ĐẶT LẠI MẬT KHẨU ===
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $stmt = $pdo->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
    $stmt->execute([$token]);
    $reset = $stmt->fetch();

    if (!$reset) {
        $error_token = "Link đã hết hạn hoặc không hợp lệ!";
    }
}

if (isset($_POST['dat_lai'])) {
    $token = $_POST['token'];
    $mk1   = $_POST['matkhau'];
    $mk2   = $_POST['matkhau2'];

    if ($mk1 !== $mk2) {
        $error_token = "Mật khẩu không khớp!";
    } elseif (strlen($mk1) < 6) {
        $error_token = "Mật khẩu phải ít nhất 6 ký tự!";
    } else {
        $stmt = $pdo->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
        $stmt->execute([$token]);
        $row = $stmt->fetch();

        if ($row) {
            $hash = password_hash($mk1, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE khachhang SET matKhau = ? WHERE email = ?")
                ->execute([$hash, $row['email']]);
            $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$row['email']]);
            $final_success = "Đặt lại mật khẩu thành công! <a href='login.php' class='btn btn-success'>Đăng nhập ngay</a>";
        } else {
            $error_token = "Token không hợp lệ hoặc đã hết hạn!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quên mật khẩu • ShinEntii NET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea, #764ba2); min-height: 100vh; display: flex; align-items: center; }
        .card { border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card">
                <div class="card-body p-5 text-center">

                    <?php if (isset($final_success)): ?>
                        <div class="alert alert-success p-4 fs-5"><?= $final_success ?></div>

                    <?php elseif (isset($_GET['token']) && !isset($error_token)): ?>
                        <h3>Đặt mật khẩu mới</h3>
                        <form method="POST" class="mt-4">
                            <input type="hidden" name="token" value="<?=htmlspecialchars($_GET['token'])?>">
                            <div class="mb-3">
                                <input type="password" name="matkhau" class="form-control form-control-lg" placeholder="Mật khẩu mới" required minlength="6">
                            </div>
                            <div class="mb-4">
                                <input type="password" name="matkhau2" class="form-control form-control-lg" placeholder="Nhập lại mật khẩu" required>
                            </div>
                            <button type="submit" name="dat_lai" class="btn btn-success w-100 btn-lg">CẬP NHẬT MẬT KHẨU</button>
                        </form>
                        <?php if (isset($error_token)) echo "<div class='alert alert-danger mt-3'>$error_token</div>"; ?>

                    <?php else: ?>
                        <h3><i class="bi bi-shield-lock fs-1"></i><br>Quên mật khẩu</h3>
                        <p class="text-muted mb-4">Nhập email để nhận link đặt lại</p>

                        <?php if (isset($success)) echo "<div class='alert alert-success mb-3'>$success</div>"; ?>
                        <?php if (isset($error))   echo "<div class='alert alert-danger mb-3'>$error</div>"; ?>

                        <form method="POST">
                            <div class="mb-4">
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="you@example.com" required>
                            </div>
                            <button type="submit" name="gui_email" class="btn btn-primary w-100 btn-lg">
                                GỬI LINK ĐẶT LẠI
                            </button>
                        </form>
                    <?php endif; ?>
                    <div class="mt-4">
                        <a href="login.php" class="text-decoration-none">Quay lại đăng nhập</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>