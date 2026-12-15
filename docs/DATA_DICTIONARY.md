# Từ điển dữ liệu tham khảo

Schema tham khảo có 19 bảng. Nhóm khái niệm dưới đây được suy ra từ tên bảng và cần xác nhận với nhóm.

| Nhóm | Bảng |
|---|---|
| Danh mục/sản phẩm | `danhmuc`, `sanpham`, `hinhanh`, `chitietsanpham` |
| Thuộc tính biến thể | `mau`, `kichthuoc` |
| Tài khoản/hồ sơ | `taikhoan`, `nhanvien`, `khachhang`, `diachi` |
| Ưu đãi | `giamgia`, `khuyenmai`, `chitietkhuyenmai` |
| Giỏ hàng | `giohang`, `chitietgiohang` |
| Đơn hàng | `donhang`, `chitietdonhang` |
| Thanh toán/vận chuyển | `phuongthucthanhtoan`, `phuongthucvanchuyen` |

Kiểu dữ liệu và khóa nằm trong `database/schema/001_initial_schema.sql`. Dữ liệu mẫu tương ứng nằm trong `database/seed/001_source_demo_data.sql`. Từ điển cột sẽ được bổ sung sau review schema.