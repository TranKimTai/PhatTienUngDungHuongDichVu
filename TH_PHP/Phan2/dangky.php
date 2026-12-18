<?php
require_once __DIR__.'/app/core/bootstrap.php';
if (is_admin()) go('quantri.php');
if (is_user()) go('trangtt_canhan.php');
?>
<?php $pageTitle='Đăng ký thành viên | SachHay';render_header();?>
<section class="panel"><span class="badge">THÀNH VIÊN MỚI</span><h2 style="margin:10px 0">Tạo tài khoản SachHay</h2><p class="subtle">Tham gia cùng cộng đồng yêu sách. Điền thông tin bên dưới để đăng ký.</p>
<form class="form form-narrow" method="post" action="<?=h(APP_BASE_URL)?>actions/xlydangky.php" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=h(csrf())?>">
<div class="form-row"><div><label for="tendn">Tên đăng nhập *</label><input id="tendn" name="tendn" pattern="[A-Za-z0-9_]+" maxlength="20" placeholder="Ví dụ: sinhvien01" required></div><div><label for="matkhau">Mật khẩu *</label><input id="matkhau" name="matkhau" type="password" minlength="8" placeholder="Từ 8 ký tự" required></div></div>
<div><label for="hoten">Họ và tên *</label><input id="hoten" name="hoten" maxlength="50" required placeholder="Nhập họ và tên"></div>
<div><label>Giới tính *</label><div class="radios"><label><input type="radio" name="gioitinh" value="0" required> Nam</label><label><input type="radio" name="gioitinh" value="1"> Nữ</label></div></div>
<div><label for="quocgia">Quốc gia *</label><select id="quocgia" name="quocgia"><option value="vn">Việt Nam</option><option value="cn">Trung Quốc</option><option value="jp">Nhật Bản</option><option value="k">Khác</option></select></div>
<div><label for="hinhanh">Ảnh đại diện *</label><input id="hinhanh" type="file" name="hinhanh" accept="image/jpeg,image/png,image/webp" required><small class="subtle">Tối đa 2MB; JPG, PNG hoặc WebP.</small></div>
<div class="form-actions"><button type="submit" class="btn primary">Tạo tài khoản</button><button type="reset" class="btn ghost">Làm lại</button></div><p class="subtle">Đã có tài khoản? <a href="<?=h(APP_BASE_URL)?>index.php#dang-nhap">Đăng nhập tại cột phải →</a></p>
</form></section><?php render_footer();?>
