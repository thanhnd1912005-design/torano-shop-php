# Database

Project sử dụng MySQL trong XAMPP. Tạo database `torano_shopp` với collation `utf8mb4_unicode_ci`, sau đó import các file theo thứ tự:

1. `schema/001_initial_schema.sql` — tạo cấu trúc 19 bảng.
2. `seed/001_source_demo_data.sql` — thêm dữ liệu mẫu cho các bảng.

Seed chứa tài khoản và hồ sơ demo, bao gồm mật khẩu mẫu `123456` ở dạng văn bản thường. Chỉ dùng dữ liệu này trong môi trường phát triển; không dùng làm dữ liệu tài khoản thật. Nếu chia sẻ repository công khai hoặc ngoài nhóm, hãy rà soát và thay thông tin liên hệ trong seed bằng dữ liệu giả.

Ứng dụng kết nối tới MySQL qua PDO. Cấu hình mặc định của XAMPP được ghi trong `.env.example`; hướng dẫn chạy chi tiết ở [docs/SETUP.md](../docs/SETUP.md).
