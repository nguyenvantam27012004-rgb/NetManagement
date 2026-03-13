<?php
$hash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $hash = password_hash($password, PASSWORD_DEFAULT);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký admin</title>
</head>
<body>
<form method="POST" action="">
    <div>
        <input type="text" name="password" placeholder="Nhập mật khẩu">
    </div>
    <button type="submit">ĐĂNG KÝ NGAY - admin</button>
</form>

<?php if ($hash): ?>
    <p>Mật khẩu đã băm: <?= $hash ?></p>
<?php endif; ?>
</body>
</html>
