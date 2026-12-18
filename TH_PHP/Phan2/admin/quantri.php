<?php
require_once __DIR__ . '/../app/core/bootstrap.php';
require_admin();
$u = $kn->query('SELECT username, hoten, gioitinh, quocgia, hinhdaidien FROM nguoi_dung ORDER BY username')->fetch_all(MYSQLI_ASSOC);
$books = (int)$kn->query('SELECT COUNT(*) FROM Tai_lieu')->fetch_row()[0];
$cats = (int)$kn->query('SELECT COUNT(*) FROM loai')->fetch_row()[0];
$pageTitle = 'Quản trị hệ thống';
render_header();
?>
<section class="panel">
  <span class="badge">QUẢN TRỊ HỆ THỐNG</span>
  <h2 style="margin:12px 0">Bảng điều khiển</h2>
  <p class="subtle">Xin chào <?=h(auth_name())?>. Quản lý thành viên, tài liệu và danh mục.</p>
  <div class="stats">
    <div class="stat"><strong><?=count($u)?></strong><span>Người dùng</span></div>
    <div class="stat"><strong><?=$books?></strong><span>Tài liệu</span></div>
    <div class="stat"><strong><?=$cats?></strong><span>Danh mục</span></div>
  </div>
  <div class="form-actions" style="margin-top:17px">
    <a class="btn primary" href="<?=h(APP_BASE_URL)?>tailieu_api.php">Quản lý Tài liệu (API)</a>
    <a class="btn ghost" href="<?=h(APP_BASE_URL)?>admin/sach/quanlysach.php">Quản lý Tài liệu (PHP)</a>
    <a class="btn ghost" href="<?=h(APP_BASE_URL)?>admin/loai/quanlyloai.php">Quản lý loại</a>
  </div>
</section>
<section class="panel">
  <div class="section-heading"><h2>Danh sách người dùng</h2><span class="badge"><?=count($u)?> tài khoản</span></div>
  <div class="table-scroller">
    <table class="data-table">
      <thead><tr><th>Ảnh</th><th>Tài khoản</th><th>Họ tên</th><th>Giới tính</th><th>Quốc gia</th><th>Thao tác</th></tr></thead>
      <tbody>
        <?php foreach ($u as $r): ?>
          <tr>
            <td><?php $avatar = valid_image_path((string)$r['hinhdaidien']); if ($avatar): ?><img src="<?=h(APP_BASE_URL)?><?=h($avatar)?>" alt="Ảnh"><?php endif; ?></td>
            <td><?=h($r['username'])?></td>
            <td><?=h($r['hoten'])?></td>
            <td><?=$r['gioitinh'] == 0 ? 'Nam' : 'Nữ'?></td>
            <td><?=h(country($r['quocgia']))?></td>
            <td>
              <a class="btn small ghost" href="<?=h(APP_BASE_URL)?>admin/nguoidung/sua.php?user=<?=urlencode($r['username'])?>">Sửa</a>
              <a class="btn small danger" href="<?=h(APP_BASE_URL)?>admin/nguoidung/xoa.php?user=<?=urlencode($r['username'])?>">Xóa</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php render_footer(); ?>
