<?php
$pageTitle = 'Quản lý Tài liệu | PHP & RESTful API';
require_once __DIR__ . '/app/core/bootstrap.php';
$q = trim((string)($_GET['q'] ?? ''));
$items = [];
$dbError = '';
try {
    $items = book_search($kn, $q);
} catch (Throwable $e) {
    $dbError = 'Không thể tải tài liệu. Hãy kiểm tra đã import file database/database.sql (bảng Tai_lieu) chưa.';
}
render_header();
?>
<section class="panel">
  <div class="section-heading">
    <div>
      <span class="badge">QUẢN LÝ TÀI LIỆU</span>
      <h2 style="margin-top:10px">Danh sách tài liệu</h2>
      <p class="subtle">Dữ liệu lấy từ bảng <code>Tai_lieu</code>. Bạn có thể thao tác Thêm / Sửa / Xóa / Tìm kiếm qua API.</p>
    </div>
    <a class="btn primary" href="<?=h(site_url('tailieu_api.php'))?>">Mở giao diện API Tài liệu</a>
  </div>
  <div class="stats">
    <div class="stat"><strong><?=count($items)?></strong><span>Tài liệu hiện có</span></div>
    <div class="stat"><strong>REST</strong><span>api/tailieu.php</span></div>
    <div class="stat"><strong>PHP</strong><span>Kết nối MySQL (XAMPP)</span></div>
  </div>
</section>

<section class="panel" id="books">
  <div class="section-heading">
    <h2><?= $q !== '' ? 'Kết quả tìm kiếm: ' . h($q) : 'Tất cả tài liệu' ?></h2>
    <span class="badge"><?=count($items)?> tài liệu</span>
  </div>
  <?php if ($dbError): ?>
    <div class="notice error"><?=h($dbError)?></div>
  <?php elseif (!$items): ?>
    <div class="empty">Chưa tìm thấy tài liệu phù hợp.</div>
  <?php else: ?>
    <div class="book-grid">
      <?php foreach ($items as $b): ?>
        <article class="book-card">
          <span class="type"><?=h($b['Ma_TL'])?></span>
          <h3><?=h($b['Ten_TL'])?></h3>
          <p class="subtle" style="margin:4px 0">Tác giả: <strong><?=h($b['Tac_Gia'])?></strong></p>
          <p class="subtle" style="margin:4px 0">Ngày XB: <?=h($b['Ngay_XB'])?></p>
          <div class="price"><?=number_format((int)$b['Gia'], 0, ',', '.')?>đ</div>
          <div class="book-actions">
            <a class="btn ghost" href="<?=h(APP_BASE_URL)?>chitietsach.php?id=<?=urlencode($b['Ma_TL'])?>">Chi tiết</a>
            <form method="post" action="<?=h(site_url('actions/giohang_xuly.php'))?>">
              <input type="hidden" name="csrf" value="<?=h(csrf())?>">
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="id" value="<?=h($b['Ma_TL'])?>">
              <input type="hidden" name="qty" value="1">
              <button class="btn primary" type="submit">+ Giỏ hàng</button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php render_footer(); ?>
