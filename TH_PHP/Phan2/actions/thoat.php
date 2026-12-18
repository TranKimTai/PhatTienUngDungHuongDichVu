<?php
require_once __DIR__.'/../app/core/bootstrap.php';
// Chỉ có một cơ chế xác thực cho cả thành viên và quản trị viên.
unset($_SESSION['auth'], $_SESSION['nguoidung'], $_SESSION['nguoiquantri']);
session_regenerate_id(true);
flash('Đã đăng xuất thành công.');
go('index.php');
