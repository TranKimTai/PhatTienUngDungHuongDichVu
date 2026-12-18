<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
define('APP_ROOT', dirname(__DIR__, 2));
require_once __DIR__ . '/database.php';

// Tự xác định đường dẫn website từ DocumentRoot của Apache (XAMPP).
$project = str_replace('\\', '/', realpath(APP_ROOT));
$docroot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? APP_ROOT) ?: APP_ROOT);
$relative = strpos(strtolower($project), strtolower(rtrim($docroot, '/').'/')) === 0
    ? substr($project, strlen(rtrim($docroot, '/'))) : '';
define('APP_BASE_URL', rtrim($relative, '/') . '/');

function site_url(string $path = ''): string {
  return APP_BASE_URL . ltrim($path, '/');
}
function route(string $path): string {
  $map=[
    'quanlysach.php'=>'admin/sach/quanlysach.php',
    'sach_form.php'=>'admin/sach/sach_form.php',
    'sach_luu.php'=>'admin/sach/sach_luu.php',
    'sach_xoa.php'=>'admin/sach/sach_xoa.php',
    'quanlyloai.php'=>'admin/loai/quanlyloai.php',
    'loai_luu.php'=>'admin/loai/loai_luu.php',
    'loai_xoa.php'=>'admin/loai/loai_xoa.php',
    'sua.php'=>'admin/nguoidung/sua.php',
    'thuchien_sua.php'=>'admin/nguoidung/thuchien_sua.php',
    'xoa.php'=>'admin/nguoidung/xoa.php',
    'quantri.php'=>'admin/quantri.php',
    'xuly_dangnhap.php'=>'actions/xuly_dangnhap.php',
    'xlydangky.php'=>'actions/xlydangky.php',
    'thoat.php'=>'actions/thoat.php',
    'giohang_xuly.php'=>'actions/giohang_xuly.php'
  ];
  $name = explode('?', explode('#', $path)[0])[0];
  return isset($map[$name]) ? $map[$name] . substr($path,strlen($name)) : $path;
}

function render_header(): void {global $kn, $pageTitle; require APP_ROOT.'/app/views/header.php';}
function render_footer(): void {require APP_ROOT.'/app/views/footer.php';}

// Chỉ dùng $_SESSION['auth'] để xác thực, không sử dụng Session cũ.
function h($text): string { return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function go(string $path): never { header('Location: ' . site_url(route($path))); exit; }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24)); return $_SESSION['csrf']; }
function check_csrf(): void { if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Yêu cầu không hợp lệ. Hãy tải lại trang.'); } }
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function auth(): ?array {
  $a = $_SESSION['auth'] ?? null;
  return is_array($a) && in_array($a['role'] ?? '', ['user','admin'], true)
    && isset($a['username']) && is_string($a['username']) && $a['username'] !== '' ? $a : null;
}
function is_admin(): bool {return (auth()['role'] ?? '') === 'admin';}
function is_user(): bool {return (auth()['role'] ?? '') === 'user';}
function auth_name(): string {return auth()['username'] ?? '';}
function start_login(string $username, string $role): void {
  session_regenerate_id(true);
  unset($_SESSION['nguoidung'], $_SESSION['nguoiquantri']);
  $_SESSION['auth'] = ['username' => $username, 'role' => $role];
}
function require_user(): void {
  if (!is_user()) {
    if (is_admin()) go('quantri.php');
    flash('Vui lòng đăng nhập bằng tài khoản thành viên.','error');
    go('index.php#dang-nhap');
  }
}
function require_admin(): void {
  if (!is_admin()) {
    if (is_user()) { http_response_code(403); exit('403: Bạn không có quyền quản trị.'); }
    flash('Vui lòng đăng nhập để vào khu vực quản trị.','error'); go('index.php#dang-nhap');
  }
}
function country(string $code): string {return ['vn'=>'Việt Nam','cn'=>'Trung Quốc','jp'=>'Nhật Bản','k'=>'Khác'][$code] ?? 'Khác';}
function valid_image_path(string $path): string {return preg_match('~^(?:hinhanh|HINHANH)/[a-zA-Z0-9_. -]+\.(?:jpg|jpeg|png|gif|webp)$~i',$path) ? $path : '';}
function verify_password_and_upgrade(mysqli $db,string $table,string $userField,string $passField,string $username,string $password,string $stored): bool {
  if (password_verify($password,$stored)) {
    if(password_needs_rehash($stored,PASSWORD_DEFAULT)) {
      $hash=password_hash($password,PASSWORD_DEFAULT);
      $stmt=$db->prepare("UPDATE `$table` SET `$passField`=? WHERE `$userField`=?");$stmt->bind_param('ss',$hash,$username);$stmt->execute();
    }
    return true;
  }
  // Chỉ dùng để chuyển đổi tài khoản mẫu MD5 từ bài tập cũ sang hash an toàn.
  if (preg_match('/^[a-f0-9]{32}$/i',$stored) && hash_equals(strtolower($stored),md5($password))) {
    $hash=password_hash($password,PASSWORD_DEFAULT);
    $stmt=$db->prepare("UPDATE `$table` SET `$passField`=? WHERE `$userField`=?");$stmt->bind_param('ss',$hash,$username);$stmt->execute();
    return true;
  }
  return false;
}
function upload_avatar(string $field, bool $optional=false): ?string {
  if(!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE){if($optional)return null; throw new RuntimeException('Bạn chưa chọn ảnh.');}
  $f=$_FILES[$field]; if($f['error']!==UPLOAD_ERR_OK || $f['size']>2*1024*1024 || $f['size']<=0) throw new RuntimeException('Ảnh không hợp lệ hoặc vượt 2MB.');
  $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
  if(!$ext || @getimagesize($f['tmp_name'])===false) throw new RuntimeException('Chỉ nhận ảnh JPG, PNG, WebP hợp lệ.');
  $name=bin2hex(random_bytes(16)).'.'.$ext;
  $folder=APP_ROOT.'/HINHANH'; if(!is_dir($folder)) mkdir($folder,0755,true);
  if(!move_uploaded_file($f['tmp_name'],$folder.'/'.$name))throw new RuntimeException('Không thể lưu ảnh.');
  return 'HINHANH/'.$name;
}
require_once APP_ROOT.'/app/models/BookModel.php';
require_once APP_ROOT.'/app/models/CartModel.php';
?>
