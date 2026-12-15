# Quyết định công nghệ

| Chủ đề | Lựa chọn | Lý do/trạng thái |
|---|---|---|
| PHP | PHP 8.0.30 | Phiên bản có sẵn trong XAMPP của người dùng. |
| Framework | Chưa dùng framework | Khung trắng; tránh cài phiên bản framework không tương thích XAMPP hiện tại. Có thể xem xét sau khi nâng PHP. |
| Frontend | PHP template (`frontend/index.php`) | Giao diện cũng phải được viết bằng PHP; chưa có React/Vite. |
| Web server | Apache từ XAMPP, cổng 8088 | Theo cấu hình XAMPP hiện tại. |
| Database | MySQL từ XAMPP, cổng 3306 | Theo XAMPP hiện tại; DB mới tên `torano_shopp`. |
| Kết nối DB | PDO MySQL | Extension đã có trong XAMPP PHP. |
| Node/Composer | Không cần cho cách chạy chính | Có thể bổ sung nếu nhóm đổi môi trường sau. |
