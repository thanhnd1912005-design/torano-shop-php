# Ghi chú khảo sát nguồn

Nguồn tham khảo chỉ đọc: `D:\KY7\DoAnChuyenNganh\toranosrc\Torano-Shop`; không chỉnh sửa nguồn.

Project nguồn là Java/Spring Boot + React/Vite và MySQL. Người dùng đã xác nhận project mới phải chạy trên XAMPP có PHP 8.0.30, Apache 8088, MySQL 3306; giao diện cũng phải là PHP. Vì Laravel 12 yêu cầu PHP mới hơn runtime XAMPP hiện tại, bộ khung mới dùng PHP thuần + PDO, không mang code React/module nghiệp vụ sang.

Schema SQL 19 bảng và file seed demo đã được tách riêng trước đó. Seed có dữ liệu tài khoản/mật khẩu demo và hồ sơ mẫu; chỉ dùng local. Không tự chạy SQL khi khởi động ứng dụng.
