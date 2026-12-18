<?php
require_once __DIR__ . '/../../app/core/bootstrap.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('quanlyloai.php');
check_csrf();
$id = (string)($_POST['maloai'] ?? '');
try {
    $stmt = $kn->prepare('DELETE FROM loai WHERE maloai = ?');
    $stmt->bind_param('s', $id);
    $stmt->execute();
    flash($stmt->affected_rows ? 'Đã xóa loại.' : 'Không tìm thấy loại.');
} catch (Throwable $e) {
    flash('Không thể xóa loại.', 'error');
}
go('quanlyloai.php');
