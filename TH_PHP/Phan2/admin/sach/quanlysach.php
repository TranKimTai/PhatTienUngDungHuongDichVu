<?php
require_once __DIR__ . '/../../app/core/bootstrap.php';
require_admin();
$q = trim((string)($_GET['q'] ?? ''));
$rows = book_search($kn, $q);
$pageTitle = 'Quản lý tài liệu | Quản trị';
render_header();
?>
<section class="panel">
  <a href="<?=h(APP_BASE_URL)?>admin/quantri.php">← Quay lại quản trị</a>
  <div class="section-heading" style="margin-top:12px">
    <h2>Quản lý Tài liệu (Tai_lieu)</h2>
    <form method="get" style="display:flex;gap:8px">
      <input name="q" value="<?=h($q)?>" placeholder="Tìm theo tên tài liệu...">
      <button class="btn ghost" type="submit">Tìm</button>
      <a class="btn ghost" href="<?=h(APP_BASE_URL)?>admin/sach/quanlysach.php">Tìm hết</a>
    </form>
  </div>
  <div class="table-scroller">
    <table class="data-table">
      <thead>
        <tr>
          <th>Ma_TL</th>
          <th>Ten_TL</th>
          <th>Ngay_XB</th>
          <th>Tac_Gia</th>
          <th>Gia</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?=h($r['Ma_TL'])?></td>
            <td><?=h($r['Ten_TL'])?></td>
            <td><?=h($r['Ngay_XB'])?></td>
            <td><?=h($r['Tac_Gia'])?></td>
            <td><?=number_format((int)$r['Gia'], 0, ',', '.')?>đ</td>
            <td>
              <a class="btn small ghost" href="<?=h(APP_BASE_URL)?>admin/sach/sach_form.php?id=<?=urlencode($r['Ma_TL'])?>">Sửa</a>
              <a class="btn small danger" href="<?=h(APP_BASE_URL)?>admin/sach/sach_xoa.php?id=<?=urlencode($r['Ma_TL'])?>">Xóa</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="form-actions" style="margin-top:16px;justify-content:flex-end">
    <a class="btn primary" href="<?=h(APP_BASE_URL)?>admin/sach/sach_form.php">+ Thêm tài liệu</a>
  </div>
</section>
<?php render_footer(); ?>
