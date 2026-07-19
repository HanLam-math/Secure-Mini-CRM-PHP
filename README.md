# Secure Mini CRM - Equipment Rental Portal

Hệ thống quản lý Khách thuê và Phiếu thuê thiết bị, được xây dựng bằng PHP thuần mô hình MVC, áp dụng các tiêu chuẩn bảo mật web chuyên nghiệp.

## 1. Yêu cầu hệ thống
- PHP 8.1 trở lên.
- MySQL / MariaDB (Khuyến nghị dùng XAMPP).

## 2. Cách thiết lập Database
1. Mở phpMyAdmin.
2. Tạo database mới tên là `crm_rental_final` (Collation: `utf8mb4_unicode_ci`).
3. Import file `schema.sql` (chứa sẵn cấu trúc bảng và dữ liệu mẫu) vào database vừa tạo.

## 3. Cách chạy Server
Mở Terminal tại thư mục gốc của dự án và chạy lệnh sau:
> php -S localhost:8000 -t public

Sau đó truy cập vào trình duyệt bằng đường dẫn: `http://localhost:8000`

## 4. Tài khoản Demo
- **Email:** admin@rental.com
- **Mật khẩu:** password
- **Quyền:** Admin (Được phép thêm, sửa và Xóa mềm dữ liệu).

## 5. Cấu trúc thư mục (Folder Structure)
- `/app/Controllers/`: Chứa các controller xử lý request.
- `/app/Services/`: Chứa logic nghiệp vụ và validation.
- `/app/Repositories/`: Tầng giao tiếp trực tiếp với database bằng PDO.
- `/app/Core/`: Chứa Router, Helper, Database Connection.
- `/views/`: Chứa HTML, layout và giao diện người dùng.
- `/public/`: Thư mục gốc chạy web, chứa file `index.php` (Front Controller).

## 6. Danh sách Route chính
- `GET /login`: Đăng nhập
- `GET /dashboard`: Bảng điều khiển trung tâm
- `GET/POST /renters`: Quản lý Khách Thuê (CRUD)
- `GET/POST /rentals`: Quản lý Phiếu Thuê (CRUD)

## 7. Lưu ý Debug/Production
- **Môi trường Dev:** Trong file `public/index.php`, các biến `display_errors`, `display_startup_errors` và `error_reporting(E_ALL)` đang được bật để dễ dàng debug lỗi.
- **Môi trường Prod:** Khi đưa lên hosting thực tế, BẮT BUỘC phải tắt các cấu hình `display_errors` này (chuyển thành `0`) để tránh lộ cấu trúc thư mục hoặc lỗi SQLSTATE cho người dùng (đảm bảo Production safe error).