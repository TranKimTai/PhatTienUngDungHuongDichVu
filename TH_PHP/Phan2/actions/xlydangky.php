<?php
require_once __DIR__.'/../app/core/bootstrap.php';
if (is_admin()) go('quantri.php');
if (is_user()) go('trangtt_canhan.php');
if($_SERVER['REQUEST_METHOD']!=='POST')go('dangky.php');check_csrf();
$user=trim((string)($_POST['tendn']??''));$pass=(string)($_POST['matkhau']??'');$name=trim((string)($_POST['hoten']??''));$sex=(string)($_POST['gioitinh']??'');$country=(string)($_POST['quocgia']??'');
if(!preg_match('/^[A-Za-z0-9_]{1,20}$/',$user)||strlen($pass)<8||$name===''||mb_strlen($name)>50||!in_array($sex,['0','1'],true)||!in_array($country,['vn','cn','jp','k'],true)){flash('Thông tin đăng ký không hợp lệ.','error');go('dangky.php');}
$img=null;
try{
  $check=$kn->prepare('SELECT username FROM nguoi_dung WHERE username=?');$check->bind_param('s',$user);$check->execute();if($check->get_result()->fetch_assoc())throw new RuntimeException('Tên đăng nhập đã tồn tại.');$check->close();
  $check=$kn->prepare('SELECT useradmin FROM admin WHERE useradmin=?');$check->bind_param('s',$user);$check->execute();if($check->get_result()->fetch_assoc())throw new RuntimeException('Tên đăng nhập đã được sử dụng.');$check->close();
  $img=upload_avatar('hinhanh');$hash=password_hash($pass,PASSWORD_DEFAULT);$sex=(int)$sex;
  $stmt=$kn->prepare('INSERT INTO nguoi_dung (username,password,hoten,gioitinh,quocgia,hinhdaidien) VALUES (?,?,?,?,?,?)');$stmt->bind_param('sssiss',$user,$hash,$name,$sex,$country,$img);$stmt->execute();
  start_login($user, 'user');flash('Chào mừng bạn đến với SachHay!');go('trangtt_canhan.php');
}catch(Throwable $e){if($img && is_file(APP_ROOT.'/'.$img))unlink(APP_ROOT.'/'.$img);flash($e instanceof RuntimeException?$e->getMessage():'Không thể đăng ký. Vui lòng kiểm tra cơ sở dữ liệu.','error');go('dangky.php');}
