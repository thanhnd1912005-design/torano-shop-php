# Chạy project bằng XAMPP

## Cách nhanh: PHP tích hợp của XAMPP

Trong XAMPP Control Panel, Start **MySQL**. Mở PowerShell tại thư mục gốc project và chạy:

```powershell
& 'C:\xampp\php\php.exe' -S localhost:8088 -t backend/public
```

Giữ terminal này mở, rồi truy cập `http://localhost:8088/`. Endpoint kiểm tra là `http://localhost:8088/health`. Với cách này, không truy cập `/torano-shopp/` và không cần tạo junction.

Nếu PHP XAMPP ở vị trí khác, thay `C:\xampp\php\php.exe`. Nếu cổng 8088 bận, dùng cổng khác trong cả lệnh và URL.

## Chạy qua Apache XAMPP

1. Trong XAMPP Control Panel, Start Apache và MySQL. Apache hiện được cấu hình dùng cổng `8088`; MySQL dùng cổng `3306`.
2. Kiểm tra `C:\xampp\htdocs\torano-shopp` trước khi tạo junction. Lệnh tạo junction không thể ghi đè thư mục đã có file bên trong. Nếu đường dẫn đã là junction, xem target bằng:

   ```powershell
   Get-Item 'C:\xampp\htdocs\torano-shopp' | Format-List FullName,Attributes,Target
   ```

   Nếu đây là thư mục thường có dữ liệu, giữ nguyên nó và chọn tên junction khác, chẳng hạn `torano-app`. Nếu chưa tồn tại, tạo junction bằng:

   ```powershell
   New-Item -ItemType Junction -Path 'C:\xampp\htdocs\torano-shopp' -Target 'D:\KY7\PhatTrienThuongMaiDienTu\Torano-Shopp\backend\public'
   ```

3. Mở `http://localhost:8088/torano-shopp/` (hoặc tên junction bạn đã chọn). Endpoint health nằm ở `/health` bên dưới đường dẫn đó.

## Database

Ứng dụng cần MySQL chạy và database `torano_shopp` có bảng `sanpham`.

1. Mở phpMyAdmin tại `http://localhost:8088/phpmyadmin`.
2. Tạo database `torano_shopp` với collation `utf8mb4_unicode_ci` nếu chưa có.
3. Chọn database và import `database/schema/001_initial_schema.sql`.
4. Import `database/seed/001_source_demo_data.sql` nếu muốn có dữ liệu mẫu.

Ứng dụng đọc `.env` ở thư mục gốc nếu có. XAMPP MySQL mặc định thường dùng user `root` không mật khẩu. Nếu thông tin kết nối khác, sao chép `.env.example` thành `.env` và cập nhật các giá trị.

Trang chủ báo trạng thái kết nối MySQL và số bản ghi `sanpham`; `/health` chỉ xác nhận PHP server đang phản hồi, không kiểm tra MySQL. Khung dùng PHP 8.0 và PDO MySQL từ XAMPP; không cần Composer hay Node.js để chạy PHP.
