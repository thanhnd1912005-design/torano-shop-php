# Kiến trúc

- `frontend/`: các view PHP cho storefront, xác thực và khu vực quản trị.
- `backend/public/index.php`: front controller và router PHP được Apache/XAMPP gọi.
- `backend/config/database.php`: đọc `.env` tùy chọn và cấu hình PDO MySQL.
- `backend/src/Database/Connection.php`: tạo kết nối PDO MySQL.
- `backend/src/Product/AdminProductRepository.php`: truy vấn danh sách, chi tiết và lưu sản phẩm cùng biến thể/ảnh trong transaction.
- `frontend/admin/products/`: danh sách, form tạo/sửa, chi tiết sản phẩm; route bắt đầu tại `/admin/san-pham` và yêu cầu vai trò nhân viên hoặc quản trị viên.
- `database/schema/`: schema MySQL tham khảo.
- `database/seed/`: dữ liệu mẫu SQL.

XAMPP Apache phục vụ `backend/public` qua junction trong `C:\xampp\htdocs`; MySQL XAMPP lắng nghe `127.0.0.1:3306`.
