# LIUX Social Network - Installation Guide

## Yêu cầu hệ thống
- PHP 7.4 hoặc cao hơn
- MySQL 5.7 hoặc cao hơn (hoặc MariaDB 10.3+)
- Apache với mod_rewrite enabled
- Tối thiểu 512MB RAM
- 1GB dung lượng lưu trữ

## Cài đặt

### Bước 1: Chuẩn bị Database
1. Mở phpMyAdmin hoặc MySQL terminal
2. Tạo database mới tên `liux_db`
3. Hoặc chạy file SQL: `database/schema.sql`

### Bước 2: Cấu hình
1. Mở file `config/config.php`
2. Điền thông tin database:
   - DB_HOST: thường là `localhost`
   - DB_NAME: `liux_db`
   - DB_USER: username MySQL của bạn
   - DB_PASS: mật khẩu MySQL

3. Cấu hình email (Gmail):
   - SMTP_EMAIL: địa chỉ Gmail của bạn
   - SMTP_PASSWORD: App Password từ Gmail

### Bước 3: Thiết lập quyền truy cập
```bash
chmod 755 /path/to/liux
chmod -R 777 /path/to/liux/uploads
chmod -R 777 /path/to/liux/logs
```

### Bước 4: Cấu hình Apache
Đảm bảo `.htaccess` được kích hoạt trong Apache config:
```apache
<Directory /var/www/html/liux>
    AllowOverride All
    Require all granted
</Directory>
```

### Bước 5: Truy cập và sử dụng
1. Mở trình duyệt, truy cập: `http://localhost/liux`
2. Đăng ký tài khoản mới
3. Xác thực email
4. Bắt đầu sử dụng!

### Bước 6: Tạo Admin Panel (Tùy chọn)
1. Truy cập `/admin-setup`
2. Tạo token và mật khẩu admin
3. Lưu thông tin này cẩn thận
4. File setup sẽ tự xóa sau khi tạo

## Các tính năng chính

### Người dùng
- ✅ Đăng ký/Đăng nhập
- ✅ Xác thực email
- ✅ Quên mật khẩu
- ✅ Hồ sơ cá nhân (avatar, cover photo)
- ✅ Đăng bài (text, ảnh, video, file)
- ✅ Bình luận, trả lời bình luận
- ✅ Like bài viết
- ✅ Kết bạn, quản lý bạn bè
- ✅ Nhắn tin riêng
- ✅ Thông báo thời gian thực
- ✅ Cài đặt tài khoản
- ✅ Đổi mật khẩu
- ✅ Tùy chọn hiển thị thông tin

### Admin
- ✅ Quản lý người dùng
- ✅ Quản lý bài viết
- ✅ Ban/Unban user
- ✅ Xem báo cáo
- ✅ Điều khiển tài khoản (admin thật sự)

### Giao diện
- ✅ Dark/Light theme
- ✅ Tự động theo thiết bị
- ✅ Responsive (mobile, tablet, desktop)
- ✅ Loading screen với logo
- ✅ Toast notifications
- ✅ Favicon với badge thông báo

## Xử lý lỗi thường gặp

### Lỗi không gửi được email
- Kiểm tra SMTP settings
- Sử dụng App Password thay vì mật khẩu thường
- Bật "Less secure app access" hoặc dùng OAuth2

### Lỗi upload file
- Kiểm tra quyền thư mục uploads
- Tăng `upload_max_filesize` và `post_max_size` trong php.ini

### Lỗi database
- Kiểm tra kết nối database
- Đảm bảo database đã được tạo
- Kiểm tra user có quyền truy cập

### Lỗi URL không hoạt động
- Đảm bảo mod_rewrite được bật
- Kiểm tra `.htaccess` có tồn tại
- Restart Apache server

## Bảo mật

- Mật khẩu được hash với bcrypt
- Prepared statements chống SQL injection
- XSS protection với htmlspecialchars
- CSRF protection tokens
- Session security
- File upload validation

## Hỗ trợ

Email: huopha3@gmail.com

---
**LIUX v1.0.0** - Powered by AI
