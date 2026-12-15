# Cơ sở dữ liệu

Project dùng MySQL do XAMPP chạy trên máy hiện tại, host `127.0.0.1`, cổng `3306`, database `torano_shopp`. XAMPP/phpMyAdmin truy cập tại `http://localhost:8088/phpmyadmin`.

Tạo database `torano_shopp` trước; import `schema/001_initial_schema.sql`, rồi import `seed/001_source_demo_data.sql`. Schema có 19 bảng. Seed có 788 câu `INSERT IGNORE`, nên import lại sau lần dở dang sẽ bỏ qua các khóa đã có.

Ứng dụng chưa tự chạy truy vấn hoặc migration. `backend/config/database.php` đọc DB settings từ `.env` tùy chọn; `backend/src/Database/Connection.php` tạo PDO khi được gọi. Cài XAMPP local thường dùng user `root`, mật khẩu rỗng.