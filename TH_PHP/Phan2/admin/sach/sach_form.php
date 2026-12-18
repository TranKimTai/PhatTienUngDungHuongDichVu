<?php
require_once __DIR__ . '/../../app/core/bootstrap.php';
require_admin();
$id = trim((string)($_GET['id'] ?? ''));
$isEdit = ($id !== '');
$s = ['Ma_TL' => '', 'Ten_TL' => '', 'Ngay_XB' => '', 'Tac_Gia' => '', 'Gia' => 0];
if ($isEdit) {
    $found = book_find($kn, $id);
    if (!$found) {
        flash('Không tìm thấy tài liệu.', 'error');
        go('quanlysach.php');
    }
    $s = $found;
}
$pageTitle = $isEdit ? 'Sửa tài liệu' : 'Thêm tài liệu';
render_header();
?>
<section class="panel">
  <a href="<?=h(APP_BASE_URL)?>admin/sach/quanlysach.php">← Quay lại danh sách</a>
  <h2 style="margin:15px 0"><?=$isEdit ? 'Cập nhật tài liệu' : 'Thêm tài liệu mới'?></h2>
  <form class="form" method="post" action="<?=h(APP_BASE_URL)?>admin/sach/sach_luu.php">
    <input type="hidden" name="csrf" value="<?=h(csrf())?>">
    <input type="hidden" name="is_edit" value="<?=$isEdit ? '1' : '0'?>">
    <div class="form-row">
      <div>
        <label>Ma_TL *</label>
        <input name="Ma_TL" maxlength="20" required <?=$isEdit ? 'readonly' : ''?> value="<?=h($s['Ma_TL'])?>" placeholder="TL04">
      </div>
      <div>
        <label>Ten_TL *</label>
        <input name="Ten_TL" maxlength="255" required value="<?=h($s['Ten_TL'])?>">
      </div>
    </div>
    <div class="form-row">
      <div>
        <label>Ngay_XB *</label>
        <input name="Ngay_XB" type="date" required value="<?=h($s['Ngay_XB'])?>">
      </div>
      <div>
        <label>Tac_Gia *</label>
        <input name="Tac_Gia" maxlength="150" required value="<?=h($s['Tac_Gia'])?>">
      </div>
    </div>
    <div>
      <label>Gia (VNĐ) *</label>
      <input name="Gia" type="number" min="0" max="2147483647" required value="<?=h($s['Gia'])?>">
    </div>
    <button class="btn primary" type="submit"><?=$isEdit ? 'Lưu cập nhật' : 'Thêm tài liệu'?></button>
  </form>
</section>
<?php render_footer(); ?>
