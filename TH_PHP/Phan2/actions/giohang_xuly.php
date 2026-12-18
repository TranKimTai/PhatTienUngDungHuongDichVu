<?php
require_once __DIR__ . '/../app/core/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('giohang.php');
check_csrf();
$action = (string)($_POST['action'] ?? '');
$id = trim((string)($_POST['id'] ?? ''));
$qty = filter_var($_POST['qty'] ?? null, FILTER_VALIDATE_INT);

if ($action === 'clear') {
    $_SESSION['cart'] = [];
    flash('Đã làm trống giỏ hàng.');
    go('giohang.php');
}
if ($id === '') {
    flash('Mã tài liệu không hợp lệ.', 'error');
    go('giohang.php');
}
if ($action === 'remove') {
    cart_set($id, 0);
    flash('Đã xóa tài liệu khỏi giỏ hàng.');
    go('giohang.php');
}
if ($qty === false || $qty < 0 || $qty > 99) {
    flash('Số lượng phải từ 0 đến 99.', 'error');
    go('giohang.php');
}
if ($action === 'update') {
    cart_set($id, $qty);
    flash('Đã cập nhật số lượng.');
    go('giohang.php');
}
if ($action === 'add' && $qty >= 1) {
    $item = book_find($kn, $id);
    if (!$item) {
        flash('Tài liệu không tồn tại.', 'error');
        go('giohang.php');
    }
    cart_add($id, $qty);
    flash('Đã thêm tài liệu vào giỏ hàng.');
    go('giohang.php');
}
flash('Thao tác không hợp lệ.', 'error');
go('giohang.php');
