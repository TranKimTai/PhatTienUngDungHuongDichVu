<?php
require_once __DIR__ . '/app/core/bootstrap.php';
$rows = cart_rows($kn);
$totals = cart_totals($rows);
$pageTitle = 'Giỏ hàng của bạn';
render_header();
?>
<section class="panel">
  <div class="section-heading">
    <div>
      <span class="badge">GIỎ HÀNG</span>
      <h2 style="margin-top:10px">Giỏ hàng của bạn</h2>
      <p class="subtle">Giá được lấy trực tiếp từ bảng <code>Tai_lieu</code> trong cơ sở dữ liệu.</p>
    </div>
    <a class="btn ghost" href="<?=h(site_url('index.php#books'))?>">← Tiếp tục xem tài liệu</a>
  </div>
  <?php if (!$rows): ?>
    <div class="cart-empty">
      <div class="cart-emoji">🛒</div>
      <h3>Giỏ hàng đang trống</h3>
      <p>Hãy chọn những tài liệu bạn cần.</p>
      <a class="btn primary" href="<?=h(site_url('index.php#books'))?>">Xem tài liệu</a>
    </div>
  <?php else: ?>
    <div class="table-scroller">
      <table class="data-table cart-table">
        <thead>
          <tr><th>Tài liệu</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $item): ?>
            <tr>
              <td>
                <div class="cart-product">
                  <span class="cart-no-image">📖</span>
                  <a href="<?=h(site_url('chitietsach.php?id=' . urlencode($item['id'])))?>"><?=h($item['name'])?> (<?=h($item['id'])?>)</a>
                </div>
              </td>
              <td class="cart-money"><?=vnd($item['price'])?></td>
              <td>
                <form action="<?=h(site_url('actions/giohang_xuly.php'))?>" method="post" class="quantity-form">
                  <input type="hidden" name="csrf" value="<?=h(csrf())?>">
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="id" value="<?=h($item['id'])?>">
                  <input type="number" min="0" max="99" name="qty" value="<?=$item['qty']?>" required onchange="this.form.requestSubmit()">
                  <noscript><button class="btn ghost small" type="submit">Cập nhật</button></noscript>
                </form>
              </td>
              <td class="cart-money"><strong><?=vnd($item['total'])?></strong></td>
              <td>
                <form method="post" action="<?=h(site_url('actions/giohang_xuly.php'))?>">
                  <input type="hidden" name="csrf" value="<?=h(csrf())?>">
                  <input type="hidden" name="action" value="remove">
                  <input type="hidden" name="id" value="<?=h($item['id'])?>">
                  <button type="submit" class="btn danger small">Xóa</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="cart-bottom">
      <form action="<?=h(site_url('actions/giohang_xuly.php'))?>" method="post" onsubmit="return confirm('Làm trống toàn bộ giỏ hàng?')">
        <input type="hidden" name="csrf" value="<?=h(csrf())?>">
        <input type="hidden" name="action" value="clear">
        <button type="submit" class="btn ghost">Xóa tất cả</button>
      </form>
      <div class="cart-summary">
        <div><span>Tổng số lượng</span><strong><?=$totals['quantity']?> tài liệu</strong></div>
        <div><span>Tạm tính</span><strong><?=vnd($totals['subtotal'])?></strong></div>
        <div class="cart-total"><span>Tổng tiền</span><strong><?=vnd($totals['total'])?></strong></div>
      </div>
    </div>
  <?php endif; ?>
</section>
<?php render_footer(); ?>
