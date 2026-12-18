<?php
require_once __DIR__.'/../app/core/bootstrap.php';

// Form đăng nhập duy nhất nằm trong footer.php.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    go('index.php#dang-nhap');
}

check_csrf();

// Giữ tương thích với tên input của giao diện gốc và bản mới.
$username = trim((string)($_POST['tendn'] ?? $_POST['txtTDNhap'] ?? ''));
$password = (string)($_POST['matkhau'] ?? $_POST['pswMKhau'] ?? '');

if ($username === '' || $password === '' || strlen($username) > 20) {
    flash('Vui lòng nhập tên đăng nhập và mật khẩu hợp lệ.', 'error');
    go('index.php#dang-nhap');
}

// Bảng admin riêng: role chỉ lưu trong Session, không thay đổi cấu trúc database.
$stmt = $kn->prepare('SELECT useradmin, passadmin FROM admin WHERE useradmin = ? LIMIT 1');
$stmt->bind_param('s', $username);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($admin && verify_password_and_upgrade(
    $kn, 'admin', 'useradmin', 'passadmin', $username, $password, $admin['passadmin']
)) {
    start_login($username, 'admin');
    flash('Đăng nhập quản trị thành công.');
    go('quantri.php');
}

$stmt = $kn->prepare('SELECT username, password FROM nguoi_dung WHERE username = ? LIMIT 1');
$stmt->bind_param('s', $username);
$stmt->execute();
$member = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($member && verify_password_and_upgrade(
    $kn, 'nguoi_dung', 'username', 'password', $username, $password, $member['password']
)) {
    start_login($username, 'user');
    flash('Đăng nhập thành viên thành công.');
    go('trangtt_canhan.php');
}

flash('Tên đăng nhập hoặc mật khẩu không đúng.', 'error');
go('index.php#dang-nhap');
