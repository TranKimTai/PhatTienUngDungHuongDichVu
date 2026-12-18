<?php $isAdmin=is_admin(); $isUser=is_user(); ?>
</main>
<aside class="rightbar">
  <div class="side-card account-box" id="dang-nhap">
    <?php if ($isAdmin): ?>
      <div class="side-title">🛡️ Quản trị viên</div>
      <p>Xin chào, <strong><?=h(auth_name())?></strong>!</p>
      <a class="btn primary full" href="<?=h(APP_BASE_URL)?>admin/quantri.php">Bảng quản trị</a>
      <a class="account-signout" href="<?=h(APP_BASE_URL)?>actions/thoat.php">Đăng xuất</a>
    <?php elseif ($isUser): ?>
      <div class="side-title">👤 Tài khoản của bạn</div>
      <p>Xin chào, <strong><?=h(auth_name())?></strong>!</p>
      <a class="btn primary full" href="<?=h(APP_BASE_URL)?>trangtt_canhan.php">Xem thông tin cá nhân</a>
      <a class="account-signout" href="<?=h(APP_BASE_URL)?>actions/thoat.php">Đăng xuất</a>
    <?php else: ?>
      <div class="side-title">🔐 Đăng nhập</div>
      <p>Đăng nhập để xem thông tin và sử dụng các chức năng tài khoản.</p>
      <form class="account-login-form" action="<?=h(APP_BASE_URL)?>actions/xuly_dangnhap.php" method="post">
        <input type="hidden" name="csrf" value="<?=h(csrf())?>">
        <label for="right-username">Tên đăng nhập</label>
        <input id="right-username" type="text" name="tendn" maxlength="20" autocomplete="username" placeholder="Nhập tên đăng nhập" required>
        <label for="right-password">Mật khẩu</label>
        <input id="right-password" type="password" name="matkhau" autocomplete="current-password" placeholder="Nhập mật khẩu" required>
        <button type="submit" class="btn primary full">Đăng nhập</button>
      </form>
      <p class="tiny account-register">Chưa có tài khoản? <a href="<?=h(APP_BASE_URL)?>dangky.php">Đăng ký thành viên</a></p>
    <?php endif; ?>
  </div>
  <div class="side-card promo"><span>✨ GÓC HỌC TẬP</span><h3>Thực hành PHP &amp; MySQL</h3>
    <p>Học qua dự án quản lý bán sách, từ cơ bản tới quản trị.</p>
    <a href="<?=h(APP_BASE_URL)?>index.php#books">Khám phá sách →</a>
  </div>
</aside>
</div></div>
<footer class="footer"><div class="wrap footer-inner"><div><strong>📚 SachHay.com</strong><span> • Cùng bạn đi tìm tri thức</span></div><span>Đồ án thực hành PHP – MySQL · Giao diện được làm mới</span></div></footer>
</body></html>
