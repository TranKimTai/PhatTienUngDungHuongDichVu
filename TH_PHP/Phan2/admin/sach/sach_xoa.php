<?php
require_once __DIR__ . '/../../app/core/bootstrap.php';
require_admin();
$id = trim((string)($_POST['id'] ?? ($_GET['id'] ?? '')));
if ($id === '') go('quanlysach.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $stmt = $kn->prepare('DELETE FROM Tai_lieu WHERE Ma_TL = ?');
    $stmt->bind_param('s', $id);
    $stmt->execute();
    flash('Đã xóa tài liệu.');
    go('quanlysach.php');
}

$row = book_find($kn, $id);
if (!$row) go('quanlysach.php');
$pageTitle = 'Xóa tài liệu';
render_header();
?>
<section class="panel">
  <h2>Xác nhận xóa tài liệu</h2>
  <p>Bạn chắc chắn muốn xóa <strong><?=h($row['Ten_TL'])?></strong> (<?=h($row['Ma_TL'])?>)?</p>
  <form method="post" class="form-actions">
    <input type="hidden" name="csrf" value="<?=h(csrf())?>">
    <input type="hidden" name="id" value="<?=h($id)?>">
    <button type="submit" class="btn danger">Xác nhận xóa</button>
    <a class="btn ghost" href="<?=h(APP_BASE_URL)?>admin/sach/quanlysach.php">Hủy</a>
  </form>
</section>
<?php render_footer(); ?>
