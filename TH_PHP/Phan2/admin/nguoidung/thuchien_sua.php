<?php
require_once __DIR__.'/../../app/core/bootstrap.php';require_admin();if($_SERVER['REQUEST_METHOD']!=='POST')go('quantri.php');check_csrf();
$user=trim((string)($_POST['tendn']??''));$name=trim((string)($_POST['hoten']??''));$sex=(string)($_POST['gioitinh']??'');$country=(string)($_POST['quocgia']??'');$newPass=(string)($_POST['matkhau']??'');
if($user===''||$name===''||mb_strlen($name)>50||!in_array($sex,['0','1'],true)||!in_array($country,['vn','cn','jp','k'],true)||($newPass!==''&&strlen($newPass)<8)){flash('Thông tin chỉnh sửa không hợp lệ.','error');go('quantri.php');}
$image=null;
try{
  $image=upload_avatar('hinhanh',true);$sex=(int)$sex;
  if($image!==null){$stmt=$kn->prepare('UPDATE nguoi_dung SET hoten=?,gioitinh=?,quocgia=?,hinhdaidien=? WHERE username=?');$stmt->bind_param('sisss',$name,$sex,$country,$image,$user);}else{$stmt=$kn->prepare('UPDATE nguoi_dung SET hoten=?,gioitinh=?,quocgia=? WHERE username=?');$stmt->bind_param('siss',$name,$sex,$country,$user);} $stmt->execute();
  if($newPass!==''){$hash=password_hash($newPass,PASSWORD_DEFAULT);$stmt=$kn->prepare('UPDATE nguoi_dung SET password=? WHERE username=?');$stmt->bind_param('ss',$hash,$user);$stmt->execute();}
  flash('Đã cập nhật người dùng.');go('quantri.php');
}catch(Throwable $e){if($image&&is_file(APP_ROOT.'/'.$image))unlink(APP_ROOT.'/'.$image);flash('Không thể cập nhật: '.$e->getMessage(),'error');go('quantri.php');}
