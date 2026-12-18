<?php
require_once __DIR__ . '/app/core/bootstrap.php';
$id = trim((string)($_GET['id'] ?? ''));
if ($id === '') go('index.php');
$s = book_find($kn, $id);
$pageTitle = $s ? $s['Ten_TL'] . ' | Tài liệu' : 'Không tìm thấy tài liệu';
render_header();
?>
<section class="panel">
  <?php if (!$s): ?>
    <div class="empty">Không tìm thấy tài liệu này.</div>
  <?php else: ?>
    <a href="<?=h(APP_BASE_URL)?>index.php#books">← Quay lại danh sách</a>
    <div style="margin-top:17px">
      <span class="badge">Mã TL: <?=h($s['Ma_TL'])?></span>
      <h2 style="margin:12px 0"><?=h($s['Ten_TL'])?></h2>
      <div class="price" style="font-size:24px;margin-bottom:12px"><?=number_format((int)$s['Gia'], 0, ',', '.')?>đ</div>
      <p><strong>Tác giả:</strong> <?=h($s['Tac_Gia'])?></p>
      <p><strong>Ngày xuất bản:</strong> <?=h($s['Ngay_XB'])?></p>
      <form class="form buy-form" method="post" action="<?=h(site_url('actions/giohang_xuly.php'))?>">
        <input type="hidden" name="csrf" value="<?=h(csrf())?>">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="id" value="<?=h($s['Ma_TL'])?>">
        <label for="buy-qty">Số lượng</label>
        <input id="buy-qty" name="qty" type="number" value="1" min="1" max="99" required>
        <button type="submit" class="btn primary">🛒 Thêm vào giỏ hàng</button>
      </form>
    </div>
  <?php endif; ?>
</section>
<?php render_footer(); ?>
