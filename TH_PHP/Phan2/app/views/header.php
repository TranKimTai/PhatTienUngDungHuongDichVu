<?php
require_once dirname(__DIR__) . '/core/bootstrap.php';
$pageTitle = $pageTitle ?? 'Quản lý Tài liệu – PHP & RESTful API';
$current = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$isAdmin = is_admin();
$isUser = is_user();
$isGuest = !$isAdmin && !$isUser;
?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=h($pageTitle)?></title><link rel="stylesheet" href="<?=h(site_url('assets/css/sachhay-style.css'))?>?v=4"></head><body>
<header class="topbar"><div class="wrap topbar-inner">
<a class="brand" href="<?=h(APP_BASE_URL)?>index.php"><span class="brand-icon">📚</span><span>TaiLieu<span class="brand-dot">.</span><small>PHP & RESTful API</small></span></a>
<form action="<?=h(APP_BASE_URL)?>index.php" method="get" class="search"><input name="q" value="<?=h($_GET['q'] ?? '')?>" placeholder="Tìm tên tài liệu, tác giả, mã TL..." aria-label="Tìm kiếm tài liệu"><button type="submit">Tìm kiếm</button></form>
<nav class="top-actions" aria-label="Điều hướng chính">
  <a href="<?=h(site_url('index.php'))?>">Trang chủ</a>
  <a href="<?=h(site_url('tailieu_api.php'))?>">Quản lý Tài liệu (API)</a>
  <a class="nav-cart" href="<?=h(site_url('giohang.php'))?>" aria-label="Giỏ hàng">🛒 Giỏ hàng <span class="cart-count"><?=cart_count()?></span></a>
</nav>
</div></header>
<div class="wrap"><div class="layout"><aside class="sidebar">
<div class="side-card"><div class="side-title">📖 Tài liệu & API</div>
  <a class="side-link" href="<?=h(site_url('tailieu_api.php'))?>">⚡ Giao diện API Tài liệu</a>
  <a class="side-link" href="<?=h(site_url('api/tailieu.php'))?>" target="_blank">🔗 Endpoint JSON (GET)</a>
  <a class="side-link" href="<?=h(site_url('index.php#books'))?>">📚 Tất cả tài liệu</a>
</div>
<div class="side-card"><div class="side-title">💻 Bài tập PHP cơ bản</div>
<?php foreach(['Máy tính','Phương trình bậc I','Phương trình bậc II','Tính diện tích','Phân loại tam giác','Ngày trong tháng','Bảng cửu chương','Cửu chương nâng cao','Số nguyên tố','Ngày tháng hiện tại'] as $i=>$label): ?>
<a class="side-link" href="<?=h(dirname(rtrim(APP_BASE_URL, "/")))?>/Phan1/bt<?=$i+1?>.php">BT<?=$i+1?> · <?=h($label)?></a>
<?php endforeach;?></div>
<?php if($isAdmin): ?>
<div class="side-card"><div class="side-title">⚙️ Quản lý dữ liệu</div>
  <a class="side-link" href="<?=h(site_url('admin/sach/quanlysach.php'))?>">Quản lý tài liệu</a>
  <a class="side-link" href="<?=h(site_url('admin/loai/quanlyloai.php'))?>">Quản lý loại</a>
</div>
<?php endif; ?>
</aside><main class="content">
<?php if(!empty($_SESSION['flash'])): $f=$_SESSION['flash'];unset($_SESSION['flash']);?><div class="notice <?=h($f['type'])?>"><?=h($f['message'])?></div><?php endif;?>
