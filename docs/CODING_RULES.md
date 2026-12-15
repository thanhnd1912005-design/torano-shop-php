# Quy tắc code

- Dùng PHP tương thích PHP 8.0 hiện có trong XAMPP; tránh cú pháp chỉ có ở phiên bản mới hơn.
- Viết giao diện bằng PHP templates trong `frontend/`; backend PHP trong `backend/`.
- Dùng PDO prepared statements khi thêm truy vấn; không nối input người dùng trực tiếp vào SQL.
- Đọc cấu hình database từ environment/config, không commit mật khẩu môi trường thật.
- Kiểm tra/validate input, kiểm tra quyền phía server khi có chức năng; lỗi/log không để lộ secrets.
- Chưa thêm module, framework, API hay migration cho đến khi task yêu cầu và nhóm thống nhất.