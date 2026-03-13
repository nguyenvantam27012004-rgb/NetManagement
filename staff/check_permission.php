<?php
// staff/check_permission.php – PHIÊN BẢN HOÀN HẢO, KHÔNG BAO GIỜ BỊ ĐÁ RA LOGIN NỮA!
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';
// Kiểm tra đăng nhập
if (!isset($_SESSION['staff'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Lấy thông tin nhân viên – DÙNG maNV HOẶC taiKhoan ĐỂ TRÁNH LỖI
$identifier = $_SESSION['nhanvien'];
$stmt = $pdo->prepare("SELECT * FROM NhanVien WHERE taiKhoan = ? OR maNV = ? LIMIT 1");
$stmt->execute([$identifier, $identifier]);
$nv = $stmt->fetch(PDO::FETCH_ASSOC);

// Nếu không tìm thấy nhân viên → đá ra (rất hiếm)
if (!$nv) {
    session_destroy();
    header("Location: ../auth/login.php?msg=" . urlencode("Tài khoản không tồn tại!"));
    exit();
}

// NẾU VẪN KHÔNG TÌM THẤY → IN RA ĐỂ DEBUG (chỉ lần đầu)
if (!$nv) {
    die("
        <div class='alert alert-danger text-center'>
            <h3>LỖI KẾT NỐI NHÂN VIÊN</h3>
            <p>Session hiện tại: <strong>" . htmlspecialchars($identifier) . "</strong></p>
            <p>Hãy kiểm tra file login.php: bạn phải lưu <code>\$_SESSION['nhanvien'] = \$user['taiKhoan']</code> hoặc <code>maNV</code></p>
            <a href='../auth/logout.php' class='btn btn-danger'>Đăng xuất</a>
        </div>
    ");
}
// CHỈ KIỂM TRA TRẠNG THÁI LÀM VIỆC – KHÔNG ĐỘNG VÀO QUYỀN
if ($nv['dangLamViec'] != 1) {
    session_destroy();
    header("Location: ../auth/login.php?msg=" . urlencode("Tài khoản của bạn đã bị khóa hoặc nghỉ việc!"));
    exit();
}

// Tạo mảng quyền – CHỈ ĐỂ DÙNG CHO canAccess()
$quyen = [
    'may'       => (bool)$nv['quyenQuanLyMay'],
    'dichvu'    => (bool)$nv['quyenQuanLyDichVu'],
    'thanhtoan' => (bool)$nv['quyenThanhToan'],
    'baocao'    => (bool)$nv['quyenXemBaoCao'],
    'khachhang' => (bool)$nv['quyenQuanLyKhachHang'],
    'thethanhvien' => (bool)$nv['quyenTheThanhVien'],
    'phienchoi' => (bool)$nv['quyenPhienChoi'], 
];

// Hàm kiểm tra quyền + hiện thông báo đẹp (KHÔNG ĐÁ RA LOGIN)
function canAccess($perm) {
    global $quyen;
    if (!$quyen[$perm]) {
        echo '
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-radius:12px; font-size:1.1rem;">
                <i class="bi bi-shield-lock-fill me-2"></i>
                <strong>Bạn không có quyền</strong> sử dụng chức năng này! (Admin đã tắt quyền)
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>';
        exit();
  
    }
   
}
?>