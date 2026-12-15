# Quy tắc nền Torano-Shopp

- Môi trường chạy chính là XAMPP trên Windows: PHP 8.0.30, Apache cổng 8088, MySQL cổng 3306.
- Cả backend lẫn frontend đều viết bằng PHP; frontend view đặt trong `frontend/`.
- Chưa dùng framework PHP, React, Vite hoặc Composer làm đường chạy chính.
- Đọc README và tài liệu liên quan trước khi thay đổi; chỉ sửa phần thuộc task, không ghi đè dữ liệu sẵn có.
- Dùng PDO prepared statements khi truy vấn; không commit credentials/PII.
- Không chạy migration hoặc seed tự động. Import SQL thủ công vào database development đã tạo.
