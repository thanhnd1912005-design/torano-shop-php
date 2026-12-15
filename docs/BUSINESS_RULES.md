# Quy tắc nghiệp vụ tham khảo

Các mục được nhận diện từ schema, enum và testcase nguồn; cần nhóm xác nhận trước khi triển khai. Không có code module nghiệp vụ được sao chép.

- Tài khoản phân loại người dùng, nhân viên và quản trị.
- Sản phẩm liên kết danh mục và ảnh; biến thể có màu, kích thước, giá, tồn kho và tình trạng.
- Đơn hàng liên kết khách hàng, địa chỉ, nhân viên xử lý, phương thức thanh toán/vận chuyển, voucher và dòng hàng.
- Trạng thái đơn nguồn: `CHO_XAC_NHAN`, `DANG_XU_LY`, `DANG_GIAO`, `HOAN_THANH`, `DA_HUY`; thanh toán: `CHUA_THANH_TOAN`, `DA_THANH_TOAN`, `HOAN_TIEN`.
- Nguồn có khuyến mãi gắn sản phẩm và khoảng thời gian hiệu lực.

SQL nguồn trộn dữ liệu demo/thực tế và bản ghi cá nhân. Chỉ schema đã được tách riêng; seed nguồn không được dùng.