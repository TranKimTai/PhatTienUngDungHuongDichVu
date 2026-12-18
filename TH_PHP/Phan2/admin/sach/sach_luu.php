<?php
require_once __DIR__ . '/../../app/core/bootstrap.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('quanlysach.php');
check_csrf();

$isEdit = ($_POST['is_edit'] ?? '0') === '1';
$ma_tl = trim((string)($_POST['Ma_TL'] ?? ''));
$ten_tl = trim((string)($_POST['Ten_TL'] ?? ''));
$ngay_xb = trim((string)($_POST['Ngay_XB'] ?? ''));
$tac_gia = trim((string)($_POST['Tac_Gia'] ?? ''));
$gia = filter_var($_POST['Gia'] ?? null, FILTER_VALIDATE_INT);

if ($ma_tl === '' || mb_strlen($ma_tl) > 20 || $ten_tl === '' || mb_strlen($ten_tl) > 255 || $ngay_xb === '' || $tac_gia === '' || mb_strlen($tac_gia) > 150 || $gia === false || $gia < 0) {
    flash('Vui lòng kiểm tra thông tin tài liệu.', 'error');
    go('sach_form.php' . ($isEdit ? '?id=' . urlencode($ma_tl) : ''));
}

try {
    if ($isEdit) {
        $stmt = $kn->prepare('UPDATE Tai_lieu SET Ten_TL = ?, Ngay_XB = ?, Tac_Gia = ?, Gia = ? WHERE Ma_TL = ?');
        $stmt->bind_param('sssis', $ten_tl, $ngay_xb, $tac_gia, $gia, $ma_tl);
    } else {
        $stmt = $kn->prepare('INSERT INTO Tai_lieu (Ma_TL, Ten_TL, Ngay_XB, Tac_Gia, Gia) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssi', $ma_tl, $ten_tl, $ngay_xb, $tac_gia, $gia);
    }
    $stmt->execute();
    flash($isEdit ? 'Đã cập nhật tài liệu.' : 'Đã thêm tài liệu mới.');
    go('quanlysach.php');
} catch (Throwable $e) {
    flash('Không thể lưu tài liệu (có thể trùng Ma_TL).', 'error');
    go('sach_form.php' . ($isEdit ? '?id=' . urlencode($ma_tl) : ''));
}
