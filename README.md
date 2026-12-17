# PHPLab03 - Campus Lost & Found

Ứng dụng đăng tin nhặt được đồ thất lạc trong khuôn viên trường, viết bằng PHP thuần, PDO và MySQL, không dùng framework

- Sinh viên: Trần Minh Trí

- MSSV 23110119

- Lớp 23TTH1B

## Chức năng

- Khách: xem danh sách tin, tìm kiếm, lọc theo danh mục và trạng thái, phân trang (8 tin mỗi trang), xem chi tiết. Email người đăng chỉ hiện khi đã đăng nhập
- Người dùng: đăng ký, đăng nhập, đăng xuất, xem và sửa hồ sơ (có ảnh đại diện), đăng tin kèm ảnh, sửa, xoá, đổi trạng thái tin của mình, trang "Tin của tôi"
- Quản trị viên: sửa, xoá, đổi trạng thái mọi tin; trang quản lý người dùng để nâng hoặc hạ quyền

## Công nghệ

- PHP 8.1 trở lên, MySQL hoặc MariaDB (XAMPP), PDO, utf8mb4
- Không dùng framework hay thư viện ngoài

## Cài đặt trên XAMPP

1. Chép thư mục dự án vào `htdocs` (ví dụ `C:\xampp\htdocs\PHPLab03`), bật Apache và MySQL trong XAMPP Control Panel
2. Mở `http://localhost/phpmyadmin`, vào tab Import, chọn file `database/schema.sql` rồi bấm Import. File này tự tạo database `foundit` và hai bảng `users`, `items`
3. Chép `lib/config.example.php` thành `lib/config.php`. Sửa `user` và `pass` nếu MySQL của bạn khác mặc định (`root`, mật khẩu rỗng)
4. Mở `http://localhost/PHPLab03/` (đổi tên thư mục cho đúng với tên bạn đã chép).
5. Đăng ký một tài khoản. Tài khoản mới luôn có vai trò `user`. Muốn có admin, chạy lệnh sau trong phpMyAdmin (tab SQL, database `foundit`):

```sql
UPDATE users SET role = 'admin' WHERE username = 'ten_cua_ban';
```

Sau đó đăng nhập admin có thể nâng hoặc hạ quyền người khác tại trang Quản lý người dùng.

## Cấu trúc thư mục

```
database/schema.sql      Tạo database và bảng
lib/
  bootstrap.php          Khởi tạo session, cấu hình lỗi, nạp thư viện
  config.example.php     Mẫu cấu hình (config.php thật không đưa lên Git)
  db.php                 Kết nối PDO
  auth.php               Đăng nhập, vai trò, quyền sở hữu, guard
  functions.php          Hàm dùng chung: escape, CSRF, validate, layout
  upload.php             Kiểm tra và lưu ảnh upload
uploads/
  items/                 Ảnh tin đăng
  avatars/               Ảnh đại diện
index.php                Danh sách, tìm kiếm, lọc, phân trang
item.php                 Chi tiết tin
item_create.php          Đăng tin
item_edit.php            Sửa tin
item_status.php          Đổi trạng thái (POST)
item_delete.php          Xoá tin (POST)
my_items.php             Tin của tôi
register.php, login.php, logout.php, profile.php
admin_users.php          Quản lý người dùng (admin)
```

## Phân quyền

| Hành động | Khách | User | Chủ tin | Admin |
|---|---|---|---|---|
| Xem danh sách, chi tiết | có | có | có | có |
| Xem email người đăng | không | có | có | có |
| Đăng tin | không | có | có | có |
| Sửa, xoá, đổi trạng thái tin | không | không (403) | có | có |
| Quản lý người dùng | không | không (403) | không | có |

Mọi kiểm tra được làm ở server, không chỉ ẩn nút trên giao diện.

## Các biện pháp bảo mật chính

- Mọi câu SQL có dữ liệu người dùng đều dùng prepared statement. `category` và `status` được kiểm tra theo whitelist. `LIKE` được escape ký tự đặc biệt, `LIMIT` và `OFFSET` bind kiểu INT
- Mật khẩu lưu bằng `password_hash`, kiểm tra bằng `password_verify`. Đăng nhập gọi `session_regenerate_id(true)`. Thông báo lỗi đăng nhập là một câu chung cho cả sai tên và sai mật khẩu
- Đăng xuất, sửa, xoá, đổi trạng thái chỉ nhận POST kèm token CSRF. Thiếu token trả 403, sai phương thức trả 405
- Quyền sở hữu: `user_id` lấy từ session, không lấy từ form. Người không phải chủ tin và không phải admin nhận 403. Id không tồn tại trả 404
- Vai trò được đọc lại từ database ở mỗi request nên đổi quyền có hiệu lực ngay
- Upload ảnh kiểm tra năm lớp: không có lỗi upload, dung lượng tối đa 2 MB, kiểu thật bằng `finfo` (JPG, PNG, WEBP), tên file ngẫu nhiên bằng `random_bytes` với đuôi lấy từ kiểu thật, rồi `move_uploaded_file`. File ảnh cũ bị xoá khi thay ảnh hoặc xoá tin
- Thư mục `uploads` có `.htaccess` chặn thực thi PHP và tắt liệt kê thư mục. Thư mục `lib` có `.htaccess` chặn truy cập trực tiếp
- Mọi dữ liệu in ra HTML đều qua `htmlspecialchars`. Lỗi PDO được ghi log, người dùng chỉ thấy thông báo chung.
- File `lib/config.php` chứa mật khẩu database nên nằm trong `.gitignore`. Repository chỉ có `config.example.php`

## Kiểm thử

Bảng test T01 đến T16 (Input, Expected, Actual, Result) và ảnh minh chứng nằm trong report PDF. Các nhóm chính: khách xem và tìm kiếm, đăng nhập và đăng ký sai, truy cập không quyền (403), thay `user_id` bằng DevTools, upload file giả ảnh và file quá lớn, user B sửa hoặc xoá tin của user A, admin quản lý mọi tin

## Hạn chế còn lại

- Chưa giới hạn số lần đăng nhập sai liên tiếp
- Chưa có script dọn file ảnh mồ côi
- Tìm kiếm chưa phân biệt có dấu và không dấu
- Request vượt `post_max_size` sẽ báo lỗi CSRF thay vì báo file quá lớn