# Tổng quan dự án

Torano-Shopp là bộ khung khởi đầu cho XAMPP: Apache + PHP + MySQL. Backend và giao diện đều được viết bằng PHP; hiện trang trắng, chưa có module nghiệp vụ.

Project XAMPP hiện tại chạy PHP 8.0.30, Apache cổng 8088 và MySQL cổng 3306. Bộ khung dùng PHP thuần/PDO để tương thích môi trường này, không dùng React/Vite hoặc framework PHP.

Schema và seed tham khảo nằm trong thư mục `database`; dữ liệu demo chỉ dành cho local.