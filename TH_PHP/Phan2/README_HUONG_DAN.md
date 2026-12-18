# SachHay – Giỏ hàng & cấu trúc dễ sửa

## Cài đặt

1. Sao lưu **toàn bộ thư mục Phan2 đang chạy** và **Export database `online_shop`** trong phpMyAdmin.
2. Đổi tên `Phan2` cũ thành `Phan2_BACKUP` rồi chép nguyên thư mục `PHAN2` này vào `D:\xampp\htdocs\TH_PHP\Phan2`. Đừng chép từng file lẻ vào cấu trúc cũ.
3. **QUAN TRỌNG:** Chép ảnh đại diện đã tải lên từ `Phan2_BACKUP/HINHANH` (hoặc `hinhanh`) sang `Phan2/HINHANH` nếu bạn có ảnh mới chưa nằm trong ZIP. Không chép đè ảnh khác tên.
4. Bật Apache và MySQL trên XAMPP. Giữ database `online_shop`, không cần nhập lại SQL.
5. Truy cập `http://localhost/TH_PHP/Phan2/index.php`, nhấn Ctrl+Shift+R.

## Thư mục

- `index.php`, `chitietsach.php`, `giohang.php`, `dangky.php`, `trangtt_canhan.php`: trang cho người dùng.
- `admin/quantri.php`: bảng điều khiển quản trị; `admin/sach/`: quản lý sách; `admin/loai/`: quản lý loại sách; `admin/nguoidung/`: quản lý người dùng.
- `actions/`: đăng nhập chung, đăng ký, đăng xuất, xử lý giỏ hàng (chỉ POST với CSRF).
- `app/core/`: database, Session, quyền hạn, hàm dùng chung.
- `app/models/BookModel.php`: tìm sách và lọc sách từ MySQL.
- `app/models/CartModel.php`: giỏ hàng Session, tính tiền từ giá bảng `sach`.
- `app/views/`: header, footer (form đăng nhập chung ở cột phải).
- `assets/css/`: CSS giao diện.
- `hinhanh/`: ảnh bìa sách.
- `HINHANH/`: ảnh đại diện thành viên tải lên.
- `database/database.sql`: lược đồ và dữ liệu minh họa, **không nhập nếu đã có dữ liệu**.

## Hành vi giỏ hàng

- Khách chưa đăng nhập vẫn có thể cho sách vào giỏ hàng (Session).
- Thêm sách ở trang chủ hoặc trang chi tiết, nhấn Giỏ hàng ở thanh đầu trang.
- Thay số lượng → form tự lưu và tải lại tổng tiền. Nhập 0 để bỏ sản phẩm; có nút Xóa riêng.
- Giá được truy vấn lại từ `sach.gia` tại thời điểm hiển thị giỏ hàng, không lấy giá từ trình duyệt.
- Không có bảng đơn hàng, tồn kho hoặc cổng thanh toán; hiện chỉ có **giỏ hàng và tính tiền tự động**.

## Những điều cần nhớ khi sửa

- Tài khoản user lưu trong `nguoi_dung`, admin trong `admin`, phân quyền trong `$_SESSION['auth']`.
- Khi sửa giao diện chung: `app/views/header.php`, `app/views/footer.php`, `assets/css/sachhay-style.css`.
- Khi sửa logic giỏ hàng: `app/models/CartModel.php` (tính toán), `actions/giohang_xuly.php` (POST), `giohang.php` (giao diện).
- Khi sửa dữ liệu sách: `app/models/BookModel.php` và thư mục `admin/sach/`.
- 10 bài Phần 1 vẫn liên kết tới thư mục `../PHAN1/` (giữ nguyên bên ngoài PHAN2).
- Các URL quản trị cũ đã chuyển vào `/admin/` (ví dụ `/admin/quantri.php`).

## Kiểm thử kỹ thuật

- Trên máy có PHP CLI: `php tests/test_cart.php` kiểm tra thêm, sửa, xóa và tính tổng số lượng / giá.
- Chưa có thanh toán thực hoặc bảng `don_hang`.
