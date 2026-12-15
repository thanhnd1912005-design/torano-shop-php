# Torano-Shopp

Dự án PHP + MySQL dành cho XAMPP trên Windows. Trang chủ PHP hiển thị banner, bộ sưu tập và sản phẩm từ MySQL; `/health` trả trạng thái JSON.

## Chạy nhanh bằng PHP XAMPP

1. Bật **MySQL** trong XAMPP Control Panel.
2. Mở PowerShell tại thư mục gốc project và chạy:

   ```powershell
   & 'C:\xampp\php\php.exe' -S localhost:8088 -t backend/public
   ```

3. Giữ terminal mở và truy cập **http://localhost:8088/**. Không thêm `/Torano-Shopp/backend/public/` vào URL.

Không cần Composer hoặc Node.js để chạy PHP. Xem [hướng dẫn XAMPP và database](docs/SETUP.md) để biết thêm chi tiết.

## Tài liệu

- [Cài đặt XAMPP và database](docs/SETUP.md)
- [Kiến trúc](docs/ARCHITECTURE.md)
- [Quyết định công nghệ](docs/DECISIONS.md)
- [Quy tắc agent](.agent/rules/torano-project-rules.md)
- [Ghi chú nguồn](docs/source-notes.md)
