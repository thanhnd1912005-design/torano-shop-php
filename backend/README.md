# Backend PHP

Backend dùng PHP thuần, tương thích PHP 8.0.30 trong XAMPP hiện tại. Chưa chọn framework để không yêu cầu nâng cấp PHP/XAMPP; không cần Composer để chạy khung.

Apache phục vụ `backend/public/index.php`, nơi định tuyến tới view PHP trong `frontend/`. `/health` là endpoint kiểm tra đơn giản. Kết nối PDO MySQL nằm trong `config/database.php` và `src/Database/Connection.php`.

## Quản lý sản phẩm

Nhân viên và quản trị viên đăng nhập có thể dùng `/admin/san-pham` để tìm kiếm, lọc, phân trang, xem chi tiết, tạo và sửa sản phẩm. Lưu sản phẩm cập nhật `sanpham`, `chitietsanpham` và `hinhanh` trong cùng transaction; danh mục, màu sắc và kích cỡ được đọc từ các bảng tương ứng. Ngừng kinh doanh dùng trạng thái `NGUNG_KINH_DOANH`, không xóa dữ liệu sản phẩm. Các thao tác ghi dùng POST, CSRF token và PDO prepared statements. Ảnh hiện được lưu bằng URL HTTP/HTTPS; form chưa tải file ảnh lên máy chủ.
