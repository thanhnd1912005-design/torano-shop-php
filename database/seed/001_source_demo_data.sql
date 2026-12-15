-- Development demo data copied from the source project at the user's request.
-- Import after database/schema/001_initial_schema.sql.
-- Includes local demo accounts and customer/order records; do not use outside development.
-- INSERT IGNORE makes retrying a partial import safe for rows already inserted.

INSERT IGNORE INTO `danhmuc` (`ma_danh_muc`, `ten_danh_muc`) VALUES (1, 'Áo Polo');
INSERT IGNORE INTO `danhmuc` (`ma_danh_muc`, `ten_danh_muc`) VALUES (2, 'Áo Sơ Mi');
INSERT IGNORE INTO `danhmuc` (`ma_danh_muc`, `ten_danh_muc`) VALUES (3, 'Áo Thun');
INSERT IGNORE INTO `danhmuc` (`ma_danh_muc`, `ten_danh_muc`) VALUES (4, 'Quần Âu');
INSERT IGNORE INTO `danhmuc` (`ma_danh_muc`, `ten_danh_muc`) VALUES (5, 'Quần Kaki & Khác');
INSERT IGNORE INTO `danhmuc` (`ma_danh_muc`, `ten_danh_muc`) VALUES (6, 'Quần Jeans');
INSERT IGNORE INTO `danhmuc` (`ma_danh_muc`, `ten_danh_muc`) VALUES (7, 'Quần Shorts');
INSERT IGNORE INTO `danhmuc` (`ma_danh_muc`, `ten_danh_muc`) VALUES (8, 'Áo Khoác & Áo Thu Đông');
INSERT IGNORE INTO `danhmuc` (`ma_danh_muc`, `ten_danh_muc`) VALUES (9, 'Phụ Kiện');
INSERT IGNORE INTO `danhmuc` (`ma_danh_muc`, `ten_danh_muc`) VALUES (10, 'Thời Trang Nam');

INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (1, 'Xám nhạt');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (2, 'Đen');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (3, 'DarkNavy');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (4, 'Trắng');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (5, 'Trắng kem');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (6, 'Xám cát nhạt');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (7, 'Xám đậm');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (8, 'Hồng đất');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (9, 'Xanh da trời');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (10, 'Nâu nhạt');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (11, 'Trắng kem đậm');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (12, 'Xám rêu nhạt');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (13, 'Xám rêu');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (14, 'Phối Trắng - Xanh Navy');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (15, 'Phối đen - trắng');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (16, 'Nâu');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (17, 'Xám');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (18, 'Xanh navy');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (19, 'Xanh đá đậm');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (20, 'Dark Navy');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (21, 'Xanh rêu đậm');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (22, 'Xanh rêu');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (23, 'Dusty Blue');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (24, 'Grey Sand');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (25, 'Xanh da trời phai');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (26, 'Dark  Navy');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (27, 'Be');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (28, 'Xanh đá 2');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (29, 'Xanh đá 1');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (30, 'Nâu rêu nhạt');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (31, 'Nâu nhạt 2');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (32, 'Xám be');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (33, 'Nâu đậm');
INSERT IGNORE INTO `mau` (`ma_mau`, `ten_mau`) VALUES (34, 'Phối nâu nhạt - đen');

INSERT IGNORE INTO `kichthuoc` (`ma_kich_thuoc`, `ten_kich_thuoc`) VALUES (1, 'S');
INSERT IGNORE INTO `kichthuoc` (`ma_kich_thuoc`, `ten_kich_thuoc`) VALUES (2, 'M');
INSERT IGNORE INTO `kichthuoc` (`ma_kich_thuoc`, `ten_kich_thuoc`) VALUES (3, 'L');
INSERT IGNORE INTO `kichthuoc` (`ma_kich_thuoc`, `ten_kich_thuoc`) VALUES (4, 'XL');
INSERT IGNORE INTO `kichthuoc` (`ma_kich_thuoc`, `ten_kich_thuoc`) VALUES (5, 'XXL');
INSERT IGNORE INTO `kichthuoc` (`ma_kich_thuoc`, `ten_kich_thuoc`) VALUES (6, '29');
INSERT IGNORE INTO `kichthuoc` (`ma_kich_thuoc`, `ten_kich_thuoc`) VALUES (7, '30');
INSERT IGNORE INTO `kichthuoc` (`ma_kich_thuoc`, `ten_kich_thuoc`) VALUES (8, '31');
INSERT IGNORE INTO `kichthuoc` (`ma_kich_thuoc`, `ten_kich_thuoc`) VALUES (9, '32');
INSERT IGNORE INTO `kichthuoc` (`ma_kich_thuoc`, `ten_kich_thuoc`) VALUES (10, '33');
INSERT IGNORE INTO `kichthuoc` (`ma_kich_thuoc`, `ten_kich_thuoc`) VALUES (11, '35');

INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (1, 'Áo polo trơn bo kẻ HSTP904', 'SMART SIGNATURE POLO - Lựa chọn thông minh cho lối sống hiện đại Mẫu Polo trơn bo kẻ HSTP903 mới nhà Torano đã cập bến với nhưng ưu điểm nổi bật:
Smart Fabric — Chất liệu cao cấp thoáng mát, co giãn linh hoạt và bền form vượt trội.
 Form Smart — Phom dáng tinh gọn, tôn dáng vừa vặn, tạo vẻ ngoài sang trọng và lịch lãm.
Smart Choice — Chất lượng cao cấp với mức giá hợp lý, dễ dàng đầu tư cho phong cách mỗi ngày.
Dù đi làm, gặp gỡ đối tác hay di chuyển cả ngày dài, chỉ với một chiếc polo đủ đẹp và đủ thoải mái để đồng hành suốt hành trình cùng anh.

 Phong cách lịch lãm, tinh tế, không phô trương
 Chất áo nhẹ, mềm mịn, không nhăn nhàu, nhanh khô
 Form slimfit vừa vặn, khỏe khoắn, co giãn, vận động thoải mái
 Sản phẩm tuyệt vời để mặc hoặc làm quà tặng cho người thân yêu
📍
Mix:
+ Quần vải (Đen/ Xanh tím than)
+ Giày lười/Giày thể thao.
+ Quần kaki (Đen/ Trắng/ Xanh tím than)
+ Giày lười/Giày thể thao.
+ Jeans
+ Giày lười/Giày thể thao
📍
Hướng dẫn sử dụng:
+ Giặt máy với chu kỳ trung bình và vòng quay ngắn
+ Giặt với nhiệt độ tối đa 30 độ C
+ Sấy nhẹ ở nhiệt độ thường
+ Là ủi không quá 110 độ C
+ Phơi bằng móc dưới bóng râm
+ Không sử dụng chất tẩy
📍
Lưu ý nhỏ:
+ Không giặt chung với đồ dễ xước
+ Cẩn thận vướng mắc khi phơi
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 1);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (1, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052318/torano_products/f1f9ptpvb4bgrzvfnd2r.png', 'Áo polo trơn bo kẻ HSTP904', 1);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (2, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052320/torano_products/wcccajo0xv5yb9pn5xeo.jpg', 'Áo polo trơn bo kẻ HSTP904', 1);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (3, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052320/torano_products/vn5t1xa6xvozhlmot4c3.jpg', 'Áo polo trơn bo kẻ HSTP904', 1);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (4, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052319/torano_products/wuy8nfymdmgk1qoauuni.jpg', 'Áo polo trơn bo kẻ HSTP904', 1);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (5, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052319/torano_products/pqcydre9uaektekx5wyw.jpg', 'Áo polo trơn bo kẻ HSTP904', 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (1, 449000, 79, 'DANG_BAN', 1, 1, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (2, 449000, 193, 'DANG_BAN', 2, 1, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (3, 449000, 239, 'DANG_BAN', 3, 1, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (4, 449000, 96, 'DANG_BAN', 4, 1, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (5, 449000, 36, 'DANG_BAN', 5, 1, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (6, 449000, 181, 'DANG_BAN', 1, 2, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (7, 449000, 377, 'DANG_BAN', 2, 2, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (8, 449000, 413, 'DANG_BAN', 3, 2, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (9, 449000, 347, 'DANG_BAN', 4, 2, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (10, 449000, 169, 'DANG_BAN', 5, 2, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (11, 449000, 137, 'DANG_BAN', 1, 3, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (12, 449000, 302, 'DANG_BAN', 2, 3, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (13, 449000, 291, 'DANG_BAN', 3, 3, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (14, 449000, 298, 'DANG_BAN', 4, 3, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (15, 449000, 117, 'DANG_BAN', 5, 3, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (16, 449000, 237, 'DANG_BAN', 1, 4, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (17, 449000, 430, 'DANG_BAN', 2, 4, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (18, 449000, 496, 'DANG_BAN', 3, 4, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (19, 449000, 164, 'DANG_BAN', 4, 4, 1);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (20, 449000, 43, 'DANG_BAN', 5, 4, 1);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (2, 'Áo polo dán seamless HSTP391', 'Chọn Smart, mặc Smart cùng SMART EASE POLO HSTP391 nhà Torano. Ứng dụng công nghệ SMART FABRIC với 3 ưu điểm nổi bật:
 Mát lạnh dễ chịu
 Thoáng khí suốt ngày dài
 Chống UV hiệu quả dưới nắng hè
 Công nghệ KHÔNG ĐƯỜNG MAY, thoải mái vận động

Thiết kế tối giản, hiện đại cùng phom
Smart Fit tôn dáng giúp SMART EASE POLO trở thành lựa chọn linh hoạt cho mọi hoạt động từ đi làm đến dạo phố, du lịch.
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 1);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (6, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052318/torano_products/nkrb8v6wtyoivuc4agdd.png', 'Áo polo dán seamless HSTP391', 2);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (7, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052321/torano_products/qqr88ho9pm2rqdj2d7ia.png', 'Áo polo dán seamless HSTP391', 2);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (8, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052321/torano_products/uobmmlubyudzcjrj84dz.jpg', 'Áo polo dán seamless HSTP391', 2);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (9, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052321/torano_products/viw9xes1gtjkdzrupesh.jpg', 'Áo polo dán seamless HSTP391', 2);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (10, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052322/torano_products/rwo8umvj24qd3vl9lyl1.jpg', 'Áo polo dán seamless HSTP391', 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (21, 449000, 36, 'DANG_BAN', 1, 5, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (22, 449000, 15, 'DANG_BAN', 2, 5, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (23, 449000, 10, 'DANG_BAN', 3, 5, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (24, 449000, 24, 'DANG_BAN', 4, 5, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (25, 449000, 10, 'DANG_BAN', 5, 5, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (26, 449000, 38, 'DANG_BAN', 1, 6, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (27, 449000, 32, 'DANG_BAN', 2, 6, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (28, 449000, 19, 'DANG_BAN', 3, 6, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (29, 449000, 5, 'DANG_BAN', 4, 6, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (30, 449000, 1, 'DANG_BAN', 5, 6, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (31, 449000, 25, 'DANG_BAN', 1, 4, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (32, 449000, 18, 'DANG_BAN', 2, 4, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (33, 449000, 38, 'DANG_BAN', 3, 4, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (34, 449000, 1, 'DANG_BAN', 4, 4, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (35, 449000, 1, 'DANG_BAN', 5, 4, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (36, 449000, 18, 'DANG_BAN', 1, 3, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (37, 449000, 32, 'DANG_BAN', 2, 3, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (38, 449000, 17, 'DANG_BAN', 3, 3, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (39, 449000, 30, 'DANG_BAN', 4, 3, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (40, 449000, 4, 'DANG_BAN', 5, 3, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (41, 449000, 68, 'DANG_BAN', 1, 2, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (42, 449000, 17, 'DANG_BAN', 2, 2, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (43, 449000, 72, 'DANG_BAN', 3, 2, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (44, 449000, 30, 'DANG_BAN', 4, 2, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (45, 449000, 18, 'DANG_BAN', 5, 2, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (46, 449000, 58, 'DANG_BAN', 1, 7, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (47, 449000, 53, 'DANG_BAN', 2, 7, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (48, 449000, 50, 'DANG_BAN', 3, 7, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (49, 449000, 72, 'DANG_BAN', 4, 7, 2);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (50, 449000, 12, 'DANG_BAN', 5, 7, 2);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (3, 'Áo polo dán seamless HSTP305', 'Mặc nhẹ hơn, di chuyển thoải mái hơn cùng SMART AIRY POLO. Thiết kế tối giản kết hợp SMART FABRIC mỏng nhẹ, thoáng mát và hạn chế nhăn, phù hợp cho nhịp sống linh hoạt từ công sở đến du lịch hè.
Smart Fabric: Mát lạnh, mỏng nhẹ và thoáng khí
Smart Fit: Gọn gàng, tôn dáng dễ mặc
Smart Choice: Tiện lợi, dễ phối cho mọi dịp
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 1);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (11, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052322/torano_products/gflscibbo0jw8lkkycv4.png', 'Áo polo dán seamless HSTP305', 3);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (12, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052324/torano_products/hgfskj5jipuaktznnqwl.jpg', 'Áo polo dán seamless HSTP305', 3);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (13, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052324/torano_products/dkehrsdgy0kuo6lg7rph.jpg', 'Áo polo dán seamless HSTP305', 3);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (14, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052325/torano_products/xwwlt200t2klkpr060e1.jpg', 'Áo polo dán seamless HSTP305', 3);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (15, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052326/torano_products/mzlzhjbuaaaq4ltou0hl.jpg', 'Áo polo dán seamless HSTP305', 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (51, 650000, 2, 'DANG_BAN', 1, 8, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (52, 650000, 2, 'DANG_BAN', 2, 8, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (53, 650000, 1, 'DANG_BAN', 3, 8, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (54, 650000, 25, 'DANG_BAN', 4, 8, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (55, 650000, 9, 'DANG_BAN', 1, 2, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (56, 650000, 17, 'DANG_BAN', 2, 2, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (57, 650000, 17, 'DANG_BAN', 3, 2, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (58, 650000, 11, 'DANG_BAN', 4, 2, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (59, 650000, 8, 'DANG_BAN', 1, 9, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (60, 650000, 19, 'DANG_BAN', 2, 9, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (61, 650000, 17, 'DANG_BAN', 3, 9, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (62, 650000, 12, 'DANG_BAN', 4, 9, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (63, 650000, 1, 'DANG_BAN', 1, 10, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (64, 650000, 1, 'DANG_BAN', 2, 10, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (65, 650000, 1, 'DANG_BAN', 3, 10, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (66, 650000, 1, 'DANG_BAN', 4, 10, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (67, 650000, 7, 'DANG_BAN', 1, 3, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (68, 650000, 17, 'DANG_BAN', 2, 3, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (69, 650000, 15, 'DANG_BAN', 3, 3, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (70, 650000, 9, 'DANG_BAN', 4, 3, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (71, 650000, 12, 'DANG_BAN', 1, 4, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (72, 650000, 25, 'DANG_BAN', 2, 4, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (73, 650000, 13, 'DANG_BAN', 3, 4, 3);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (74, 650000, 7, 'DANG_BAN', 4, 4, 3);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (4, 'Áo polo dán seamless HSTP307', 'Bộ ba giá trị tạo nên một chiếc polo dành cho nhịp sống hiện đại:
Smart Fabric: Mang lại cảm giác mềm mịn, co giãn 4 chiều và ít nhăn trong suốt quá trình mặc. Công nghệ IceMax hỗ trợ giảm cảm giác nóng và thoát ẩm nhanh.
Smart Fit: Phom áo gọn gàng, tạo sự thoải mái trong từng chuyển động nhờ độ đàn hồi đa chiều của Spandex.
Smart Choice: Nằm ở một thiết kế dễ ứng dụng, đủ linh hoạt để đồng hành từ công việc, gặp gỡ đến những hoạt động thường ngày.
Đôi khi cảm giác thoải mái và tự tin chính là khi mặc đúng một chiếc áo phù hợp.
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 1);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (16, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052324/torano_products/thpkyu9xzz5emsk8u5nf.png', 'Áo polo dán seamless HSTP307', 4);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (17, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052325/torano_products/wdrdbwawoqmwgittpper.jpg', 'Áo polo dán seamless HSTP307', 4);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (18, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052327/torano_products/uinkf0rmnfdvja3pze2a.jpg', 'Áo polo dán seamless HSTP307', 4);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (19, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052327/torano_products/if7y4ssy0mbnbdaw7vak.jpg', 'Áo polo dán seamless HSTP307', 4);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (20, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052328/torano_products/d53mz3v7r1v7xtl9bfqo.jpg', 'Áo polo dán seamless HSTP307', 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (75, 690000, 4, 'DANG_BAN', 1, 3, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (76, 690000, 25, 'DANG_BAN', 2, 3, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (77, 690000, 7, 'DANG_BAN', 3, 3, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (78, 690000, 2, 'DANG_BAN', 4, 3, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (79, 690000, 3, 'DANG_BAN', 1, 2, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (80, 690000, 14, 'DANG_BAN', 2, 2, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (81, 690000, 5, 'DANG_BAN', 3, 2, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (82, 690000, 2, 'DANG_BAN', 4, 2, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (83, 690000, 25, 'DANG_BAN', 1, 11, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (84, 690000, 3, 'DANG_BAN', 2, 11, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (85, 690000, 2, 'DANG_BAN', 3, 11, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (86, 690000, 2, 'DANG_BAN', 4, 11, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (87, 690000, 3, 'DANG_BAN', 1, 4, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (88, 690000, 20, 'DANG_BAN', 2, 4, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (89, 690000, 22, 'DANG_BAN', 3, 4, 4);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (90, 690000, 5, 'DANG_BAN', 4, 4, 4);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (5, 'Sơ mi ngắn tay trơn HSTB301', 'Cảm nhận sự dễ chịu ngay khi chạm vào da cùng chiếc sơ mi chuẩn SMART FABRIC với sự kết hợp hoàn hảo giữa Cotton và Linen.

Cotton sẽ mang lại cảm giác êm ái và chịu mài mòn tốt, trong khi Linen giúp thấm hút mồ hôi tốt và giữ cơ thể luôn khô thoáng. Một chất liệu thông minh dành cho nhịp sống hiện đại - thoải mái khi đi làm, gọn gàng khi xuống phố.
Các anh nhanh tay bổ sung vào tủ đồ hè thôi nào!
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%', 'TORANO', 'DANG_BAN', 2);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (21, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052327/torano_products/eumg7jtq4pzvpcckzbjv.png', 'Sơ mi ngắn tay trơn HSTB301', 5);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (22, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052328/torano_products/b23gcfkwmbp8dkn7elvi.jpg', 'Sơ mi ngắn tay trơn HSTB301', 5);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (23, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052328/torano_products/mfug4krppo35lmwvqljs.jpg', 'Sơ mi ngắn tay trơn HSTB301', 5);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (24, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052329/torano_products/fvl5wlgt6boxmh1agdis.jpg', 'Sơ mi ngắn tay trơn HSTB301', 5);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (25, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052329/torano_products/kyadeuorw2ulqe3e9d0r.jpg', 'Sơ mi ngắn tay trơn HSTB301', 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (91, 650000, 2, 'DANG_BAN', 1, 12, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (92, 650000, 1, 'DANG_BAN', 2, 12, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (93, 650000, 25, 'DANG_BAN', 3, 12, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (94, 650000, 25, 'DANG_BAN', 4, 12, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (95, 650000, 2, 'DANG_BAN', 5, 12, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (96, 650000, 1, 'DANG_BAN', 1, 1, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (97, 650000, 1, 'DANG_BAN', 2, 1, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (98, 650000, 1, 'DANG_BAN', 3, 1, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (99, 650000, 25, 'DANG_BAN', 4, 1, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (100, 650000, 2, 'DANG_BAN', 5, 1, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (101, 650000, 1, 'DANG_BAN', 1, 9, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (102, 650000, 1, 'DANG_BAN', 2, 9, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (103, 650000, 1, 'DANG_BAN', 3, 9, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (104, 650000, 25, 'DANG_BAN', 4, 9, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (105, 650000, 3, 'DANG_BAN', 5, 9, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (106, 650000, 1, 'DANG_BAN', 1, 4, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (107, 650000, 3, 'DANG_BAN', 2, 4, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (108, 650000, 25, 'DANG_BAN', 3, 4, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (109, 650000, 2, 'DANG_BAN', 4, 4, 5);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (110, 650000, 7, 'DANG_BAN', 5, 4, 5);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (6, 'Sơ mi dài tay trơn HATB301', 'Nâng cấp diện mạo chỉn chu, bảnh bao với thiết kế sơ mi dài tay SMART LINEN HATB301 mới ra mắt của TORANO. Với thiết kế Smart fit vừa vặn, tôn dáng, item còn tối ưu trải nghiệm mặc linh hoạt suốt cả ngày dài từ 8 tiếng nơi công sở đến những buổi hẹn hò sau giờ làm nhờ công nghệ
Smart Fabric kết hợp giữa Cotton và Linen thoáng mát.
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%', 'TORANO', 'DANG_BAN', 2);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (26, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052330/torano_products/ortpxkwc83haccaim2hu.png', 'Sơ mi dài tay trơn HATB301', 6);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (27, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052331/torano_products/daagdagmojnzl97aggw7.jpg', 'Sơ mi dài tay trơn HATB301', 6);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (28, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052331/torano_products/r2eme3kajuwo3vnaiygn.jpg', 'Sơ mi dài tay trơn HATB301', 6);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (29, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052330/torano_products/epz6hj84wmwomupiswjz.jpg', 'Sơ mi dài tay trơn HATB301', 6);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (30, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052332/torano_products/cheti6s86jjtzhro1wyw.jpg', 'Sơ mi dài tay trơn HATB301', 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (111, 690000, 1, 'DANG_BAN', 1, 13, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (112, 690000, 4, 'DANG_BAN', 2, 13, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (113, 690000, 6, 'DANG_BAN', 3, 13, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (114, 690000, 9, 'DANG_BAN', 4, 13, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (115, 690000, 3, 'DANG_BAN', 5, 13, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (116, 690000, 2, 'DANG_BAN', 1, 12, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (117, 690000, 3, 'DANG_BAN', 2, 12, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (118, 690000, 8, 'DANG_BAN', 3, 12, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (119, 690000, 6, 'DANG_BAN', 4, 12, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (120, 690000, 3, 'DANG_BAN', 5, 12, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (121, 690000, 2, 'DANG_BAN', 1, 1, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (122, 690000, 3, 'DANG_BAN', 2, 1, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (123, 690000, 7, 'DANG_BAN', 3, 1, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (124, 690000, 10, 'DANG_BAN', 4, 1, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (125, 690000, 6, 'DANG_BAN', 5, 1, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (126, 690000, 1, 'DANG_BAN', 1, 9, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (127, 690000, 3, 'DANG_BAN', 2, 9, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (128, 690000, 1, 'DANG_BAN', 3, 9, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (129, 690000, 7, 'DANG_BAN', 4, 9, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (130, 690000, 4, 'DANG_BAN', 5, 9, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (131, 690000, 25, 'DANG_BAN', 1, 4, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (132, 690000, 15, 'DANG_BAN', 2, 4, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (133, 690000, 11, 'DANG_BAN', 3, 4, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (134, 690000, 13, 'DANG_BAN', 4, 4, 6);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (135, 690000, 8, 'DANG_BAN', 5, 4, 6);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (7, 'Sơ mi ngắn tay họa tiết HSTB808', 'Người đàn ông hiện đại không cần quá nhiều lựa chọn, họ cần một lựa chọn đúng cho mọi hoàn cảnh.
Smart Fabric: không chỉ là chất vải mềm hay mát, đó là cảm giác mặc nhẹ từ lúc bước ra đường đến cuối ngày vẫn không bí bách, không cộm ngứa và không mất đi độ chỉn chu vốn có.
Smart Fit: một phom dáng được tính toán để người mặc luôn trông gọn gàng, dù là ở đâu vẫn thể hiện được diện mạo có điểm nhấn.
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%', 'TORANO', 'DANG_BAN', 2);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (31, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052332/torano_products/rwc8xidvxbjdzm2uendr.png', 'Sơ mi ngắn tay họa tiết HSTB808', 7);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (32, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052333/torano_products/aig8689iw3wyc6kgynv2.jpg', 'Sơ mi ngắn tay họa tiết HSTB808', 7);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (33, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052333/torano_products/tjckvh3wk2wqltttuuly.jpg', 'Sơ mi ngắn tay họa tiết HSTB808', 7);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (34, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052334/torano_products/obnxnkq2fakvlye85wnj.jpg', 'Sơ mi ngắn tay họa tiết HSTB808', 7);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (35, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052334/torano_products/ctkegsv0ul4n4n0mjdgy.jpg', 'Sơ mi ngắn tay họa tiết HSTB808', 7);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (136, 550000, 1, 'DANG_BAN', 1, 14, 7);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (137, 550000, 25, 'DANG_BAN', 2, 14, 7);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (138, 550000, 2, 'DANG_BAN', 3, 14, 7);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (139, 550000, 1, 'DANG_BAN', 4, 14, 7);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (140, 550000, 1, 'DANG_BAN', 5, 14, 7);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (8, 'Sơ mi ngắn tay họa tiết HSTB803', 'Lần đầu TORANO ứng dụng Smart Frabic - Rayon Cotton mỏng nhẹ, thoáng mát và nhanh khô vào sản phẩm hè SS
26. Thiết kế sơ mi Smart fit ngắn tay hiện đại, vừa thoải mái lại tôn dáng người mặc cùng họa tiết mới lạ. Một Smart choice không thể thiếu trong vali mùa du lịch này của anh.
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%', 'TORANO', 'DANG_BAN', 2);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (36, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052334/torano_products/cdrmovmnuqq6pb1eq8jo.png', 'Sơ mi ngắn tay họa tiết HSTB803', 8);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (37, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052336/torano_products/yqhcxjlkjifnscccijvu.jpg', 'Sơ mi ngắn tay họa tiết HSTB803', 8);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (38, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052336/torano_products/lhquniifpkkgya0y2xfx.jpg', 'Sơ mi ngắn tay họa tiết HSTB803', 8);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (39, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052337/torano_products/wm2qih4iznf3mj6icdmc.jpg', 'Sơ mi ngắn tay họa tiết HSTB803', 8);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (40, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052337/torano_products/hdvwx7yquoskwzqkzzlz.jpg', 'Sơ mi ngắn tay họa tiết HSTB803', 8);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (141, 550000, 1, 'DANG_BAN', 1, 15, 8);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (142, 550000, 25, 'DANG_BAN', 2, 15, 8);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (143, 550000, 25, 'DANG_BAN', 3, 15, 8);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (144, 550000, 2, 'DANG_BAN', 4, 15, 8);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (145, 550000, 1, 'DANG_BAN', 5, 15, 8);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (9, 'Áo Tshirt active HSTS902', 'Sinh ra để đồng hành cùng mọi chuyển động, SMART PACE TEE HSTS902 nhà Torano sở hữu chất liệu siêu nhẹ, co giãn 4 chiều linh hoạt và khả năng nhanh khô vượt trội, giúp anh luôn thoải mái từ phòng tập đến những hoạt động thường ngày.
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 3);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (41, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052336/torano_products/nweb4rvxbh4shhm8wvwv.png', 'Áo Tshirt active HSTS902', 9);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (42, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052338/torano_products/du3z0lnonbie6idvld7m.jpg', 'Áo Tshirt active HSTS902', 9);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (43, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052340/torano_products/zg6sndplpr1pmkbemdqo.jpg', 'Áo Tshirt active HSTS902', 9);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (44, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052340/torano_products/naxsx0fv3x8opuxcaulq.jpg', 'Áo Tshirt active HSTS902', 9);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (45, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052340/torano_products/to54smmtrzvsz00honrk.jpg', 'Áo Tshirt active HSTS902', 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (146, 279000, 31, 'DANG_BAN', 1, 7, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (147, 279000, 87, 'DANG_BAN', 2, 7, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (148, 279000, 119, 'DANG_BAN', 3, 7, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (149, 279000, 108, 'DANG_BAN', 4, 7, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (150, 279000, 71, 'DANG_BAN', 5, 7, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (151, 279000, 63, 'DANG_BAN', 1, 16, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (152, 279000, 157, 'DANG_BAN', 2, 16, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (153, 279000, 145, 'DANG_BAN', 3, 16, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (154, 279000, 73, 'DANG_BAN', 4, 16, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (155, 279000, 56, 'DANG_BAN', 5, 16, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (156, 279000, 11, 'DANG_BAN', 1, 1, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (157, 279000, 15, 'DANG_BAN', 2, 1, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (158, 279000, 66, 'DANG_BAN', 3, 1, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (159, 279000, 8, 'DANG_BAN', 4, 1, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (160, 279000, 31, 'DANG_BAN', 5, 1, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (161, 279000, 42, 'DANG_BAN', 1, 3, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (162, 279000, 80, 'DANG_BAN', 2, 3, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (163, 279000, 102, 'DANG_BAN', 3, 3, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (164, 279000, 113, 'DANG_BAN', 4, 3, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (165, 279000, 71, 'DANG_BAN', 5, 3, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (166, 279000, 76, 'DANG_BAN', 1, 2, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (167, 279000, 295, 'DANG_BAN', 2, 2, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (168, 279000, 274, 'DANG_BAN', 3, 2, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (169, 279000, 222, 'DANG_BAN', 4, 2, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (170, 279000, 155, 'DANG_BAN', 5, 2, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (171, 279000, 23, 'DANG_BAN', 1, 4, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (172, 279000, 222, 'DANG_BAN', 2, 4, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (173, 279000, 225, 'DANG_BAN', 3, 4, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (174, 279000, 62, 'DANG_BAN', 4, 4, 9);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (175, 279000, 66, 'DANG_BAN', 5, 4, 9);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (10, 'Áo Tshirt dán seamless HSTS301', 'Phiên bản áo thun active 2026 được update công nghệ dệt ICEMAX mát lạnh, thoát nhiệt và nhanh khô để anh luôn thoải mái trong mọi hoạt động. Thiết kế tối giản, dễ phối giúp anh dễ dàng "cân" mọi outfit từ sân tập cho đến những buổi hẹn cafe hằng ngày.
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 3);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (46, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052339/torano_products/vos8oozx95bnm1liyuf3.png', 'Áo Tshirt dán seamless HSTS301', 10);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (47, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052339/torano_products/xccb7u02fnmjbvq1fq9p.jpg', 'Áo Tshirt dán seamless HSTS301', 10);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (48, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052342/torano_products/ba5mwshdzzxtwlf6xh42.jpg', 'Áo Tshirt dán seamless HSTS301', 10);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (49, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052342/torano_products/hzahuubarowlqoeobey6.jpg', 'Áo Tshirt dán seamless HSTS301', 10);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (50, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052343/torano_products/gssy7ic3naf6d6dpghqq.jpg', 'Áo Tshirt dán seamless HSTS301', 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (176, 590000, 3, 'DANG_BAN', 1, 1, 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (177, 590000, 7, 'DANG_BAN', 2, 1, 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (178, 590000, 4, 'DANG_BAN', 3, 1, 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (179, 590000, 5, 'DANG_BAN', 4, 1, 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (180, 590000, 10, 'DANG_BAN', 1, 2, 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (181, 590000, 21, 'DANG_BAN', 2, 2, 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (182, 590000, 9, 'DANG_BAN', 3, 2, 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (183, 590000, 14, 'DANG_BAN', 4, 2, 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (184, 590000, 2, 'DANG_BAN', 1, 4, 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (185, 590000, 3, 'DANG_BAN', 2, 4, 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (186, 590000, 2, 'DANG_BAN', 3, 4, 10);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (187, 590000, 7, 'DANG_BAN', 4, 4, 10);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (11, 'Quần âu smart HABF801', 'Chiếc quần âu smart HABF801 nhà Torano được tạo ra cho mùa hè, nơi sự thoải mái và vẻ ngoài chỉn chu cần song hành. Bề mặt vải phẳng phiu, hạn chế nhăn nhàu và co giãn cực thoải mái. Dù anh di chuyển nhiều hay ngồi lâu vẫn giữ được vẻ lịch sự, gọn gàng – đúng tinh thần “smooth” hiện đại.

Chiếc quần chinh phục bằng cảm giác “đúng” ngay từ lần mặc đầu tiên. Bề mặt vải mịn, phẳng và gần như miễn nhiễm với nếp nhăn giúp anh luôn giữ được vẻ ngoài chỉn chu mà không cần bận tâm chỉnh sửa.
📌
CHÍNH SÁCH ĐỔI:
▪️ Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm nhầm size, nhầm màu; sản phẩm có lỗi của nhà sản xuất.
▪️ Sản phẩm đổi phải đạt điều kiện:
- Còn nguyên tem mác
- Chưa qua sử dụng, giặt tẩy
- Không có vết bẩn, rách
▪️ Thời gian đổi trả: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.', 'TORANO', 'DANG_BAN', 4);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (51, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052343/torano_products/ji9nyvfbiorhjcoqdvda.png', 'Quần âu smart HABF801', 11);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (52, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052342/torano_products/ydnzolqsvfkgjjirqdza.jpg', 'Quần âu smart HABF801', 11);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (53, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052342/torano_products/erjagregrkh8thgi6hmh.jpg', 'Quần âu smart HABF801', 11);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (54, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052344/torano_products/cnn5drp0ybyjeqv3aa7z.jpg', 'Quần âu smart HABF801', 11);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (55, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052345/torano_products/uiz0vqwriphxv8nfbdpg.jpg', 'Quần âu smart HABF801', 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (188, 699000, 6, 'DANG_BAN', 6, 17, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (189, 699000, 2, 'DANG_BAN', 7, 17, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (190, 699000, 3, 'DANG_BAN', 8, 17, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (191, 699000, 2, 'DANG_BAN', 9, 17, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (192, 699000, 5, 'DANG_BAN', 10, 17, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (193, 699000, 3, 'DANG_BAN', 6, 2, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (194, 699000, 11, 'DANG_BAN', 7, 2, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (195, 699000, 4, 'DANG_BAN', 8, 2, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (196, 699000, 28, 'DANG_BAN', 9, 2, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (197, 699000, 8, 'DANG_BAN', 10, 2, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (198, 699000, 3, 'DANG_BAN', 6, 18, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (199, 699000, 5, 'DANG_BAN', 7, 18, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (200, 699000, 4, 'DANG_BAN', 8, 18, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (201, 699000, 24, 'DANG_BAN', 9, 18, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (202, 699000, 3, 'DANG_BAN', 10, 18, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (203, 699000, 10, 'DANG_BAN', 6, 19, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (204, 699000, 10, 'DANG_BAN', 7, 19, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (205, 699000, 21, 'DANG_BAN', 8, 19, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (206, 699000, 19, 'DANG_BAN', 9, 19, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (207, 699000, 6, 'DANG_BAN', 10, 19, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (208, 699000, 5, 'DANG_BAN', 6, 1, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (209, 699000, 9, 'DANG_BAN', 7, 1, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (210, 699000, 16, 'DANG_BAN', 8, 1, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (211, 699000, 28, 'DANG_BAN', 9, 1, 11);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (212, 699000, 9, 'DANG_BAN', 10, 1, 11);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (12, 'Quần âu smart HABF802', 'Quần âu smart HABF802 với form dáng slimfit cạp lót họa tiết chuẩn chỉnh, kết hợp điểm nhấn tinh tế và hack dáng một cách tự nhiên. Quần âu mới nhà TORANO mang lại một vẻ ngoài lịch thiệp, bảnh bao cho những anh chàng công sở.
Chiếc quần âu không thể thiếu cho mùa hè này với chất vải Tech Fabric co giãn 4 chiều với 18% Spandex, linh hoạt tối đa khi di chuyển. Form Slim tôn dáng, kết hợp cùng hiệu ứng bóng nhẹ tạo vẻ ngoài tự tin trong mọi hoạt động thường ngày.
📌
CHÍNH SÁCH ĐỔI:
▪️ Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm nhầm size, nhầm màu; sản phẩm có lỗi của nhà sản xuất.
▪️ Sản phẩm đổi phải đạt điều kiện:
- Còn nguyên tem mác
- Chưa qua sử dụng, giặt tẩy
- Không có vết bẩn, rách
▪️ Thời gian đổi trả: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.', 'TORANO', 'DANG_BAN', 4);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (56, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052345/torano_products/u8p2ous7o5iivzjqvmgx.png', 'Quần âu smart HABF802', 12);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (57, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052345/torano_products/g1icjxqn4melo0nogdwo.jpg', 'Quần âu smart HABF802', 12);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (58, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052345/torano_products/pqwme0b5m1tqlqpbvucy.jpg', 'Quần âu smart HABF802', 12);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (59, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052346/torano_products/t1khtxwirgmrbkenex9q.jpg', 'Quần âu smart HABF802', 12);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (60, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052347/torano_products/hf2xcdphdsxan8ppqyrh.jpg', 'Quần âu smart HABF802', 12);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (213, 799000, 17, 'DANG_BAN', 6, 20, 12);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (214, 799000, 17, 'DANG_BAN', 7, 20, 12);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (215, 799000, 25, 'DANG_BAN', 8, 20, 12);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (216, 799000, 18, 'DANG_BAN', 9, 20, 12);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (217, 799000, 15, 'DANG_BAN', 10, 20, 12);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (218, 799000, 13, 'DANG_BAN', 6, 2, 12);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (219, 799000, 15, 'DANG_BAN', 7, 2, 12);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (220, 799000, 21, 'DANG_BAN', 8, 2, 12);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (221, 799000, 16, 'DANG_BAN', 9, 2, 12);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (222, 799000, 12, 'DANG_BAN', 10, 2, 12);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (13, 'Quần âu sidetab HABT808', 'Quần âu sidetab HABT808 là mẫu quần âu nam cao cấp chính hãng Torano. Chất vải dày dặn, mềm mịn và không nhăn nhàu lại cực thì thoáng mát.
Anh đang tìm kiếm chiếc quần âu lịch lãm hack chân dài? Khám phá ngay thiết kế quần âu kẻ Slimfit mới nhất vừa lên kệ của TORANO
Họa tiết kẻ sọc mảnh ăn gian chiều cao cực đỉnh
Phom Slimfit tôn dáng
Phù hợp đi làm, đi tiệc hoặc đi hẹn hò
📌
CHÍNH SÁCH ĐỔI:
▪️ Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm nhầm size, nhầm màu; sản phẩm có lỗi của nhà sản xuất.
▪️ Sản phẩm đổi phải đạt điều kiện:
- Còn nguyên tem mác
- Chưa qua sử dụng, giặt tẩy
- Không có vết bẩn, rách
▪️ Thời gian đổi trả: trong vòng 7 NGÀY kể từ ngày khách nhận hàng', 'TORANO', 'DANG_BAN', 4);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (61, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052348/torano_products/wcmzteidx4atdasehcbk.png', 'Quần âu sidetab HABT808', 13);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (62, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052348/torano_products/murw9iiiz2k13zeee7q5.jpg', 'Quần âu sidetab HABT808', 13);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (63, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052348/torano_products/gajbvuuj5oskpz6pxgkb.jpg', 'Quần âu sidetab HABT808', 13);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (64, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052347/torano_products/l7youezvzptufatphiy8.jpg', 'Quần âu sidetab HABT808', 13);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (65, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052350/torano_products/ak5rbp8q7hunagzlaszp.jpg', 'Quần âu sidetab HABT808', 13);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (223, 749000, 8, 'DANG_BAN', 6, 20, 13);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (224, 749000, 14, 'DANG_BAN', 7, 20, 13);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (225, 749000, 11, 'DANG_BAN', 8, 20, 13);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (226, 749000, 5, 'DANG_BAN', 9, 20, 13);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (227, 749000, 2, 'DANG_BAN', 10, 20, 13);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (228, 749000, 9, 'DANG_BAN', 6, 2, 13);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (229, 749000, 12, 'DANG_BAN', 7, 2, 13);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (230, 749000, 18, 'DANG_BAN', 8, 2, 13);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (231, 749000, 16, 'DANG_BAN', 9, 2, 13);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (232, 749000, 9, 'DANG_BAN', 10, 2, 13);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (14, 'Quần đũi basic HABI801', 'Đi chơi mùa hè, cứ chọn outfit nhẹ nhàng mà vẫn đủ lịch lãm cùng quần linen HABI801 từ TORANO. Thiết kế trẻ trung, phom relaxed fit thoải mái cùng bảng màu dễ phối giúp các anh thoải mái lên đồ cho mọi cuộc hẹn.
📌
CHÍNH SÁCH ĐỔI:
▪️ Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm nhầm size, nhầm màu; sản phẩm có lỗi của nhà sản xuất.
▪️ Sản phẩm đổi phải đạt điều kiện:
- Còn nguyên tem mác
- Chưa qua sử dụng, giặt tẩy
- Không có vết bẩn, rách
▪️ Thời gian đổi trả: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.', 'TORANO', 'DANG_BAN', 5);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (66, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052350/torano_products/aqnra6gnstdqddgcfs50.png', 'Quần đũi basic HABI801', 14);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (67, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052350/torano_products/yvxqtp9kki4voqqpjpo0.jpg', 'Quần đũi basic HABI801', 14);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (68, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052350/torano_products/ayedlyfkijrxivhii1dp.jpg', 'Quần đũi basic HABI801', 14);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (69, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052351/torano_products/hm1mjjzzxvnkwprn3vhn.jpg', 'Quần đũi basic HABI801', 14);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (70, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052351/torano_products/isg63h1f0qizxncntyz1.jpg', 'Quần đũi basic HABI801', 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (233, 599000, 1, 'DANG_BAN', 6, 21, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (234, 599000, 6, 'DANG_BAN', 7, 21, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (235, 599000, 2, 'DANG_BAN', 8, 21, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (236, 599000, 4, 'DANG_BAN', 9, 21, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (237, 599000, 1, 'DANG_BAN', 10, 21, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (238, 599000, 25, 'DANG_BAN', 6, 2, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (239, 599000, 2, 'DANG_BAN', 7, 2, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (240, 599000, 1, 'DANG_BAN', 8, 2, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (241, 599000, 4, 'DANG_BAN', 9, 2, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (242, 599000, 25, 'DANG_BAN', 10, 2, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (243, 599000, 1, 'DANG_BAN', 6, 5, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (244, 599000, 25, 'DANG_BAN', 7, 5, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (245, 599000, 1, 'DANG_BAN', 8, 5, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (246, 599000, 3, 'DANG_BAN', 9, 5, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (247, 599000, 1, 'DANG_BAN', 10, 5, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (248, 599000, 2, 'DANG_BAN', 6, 4, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (249, 599000, 5, 'DANG_BAN', 7, 4, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (250, 599000, 14, 'DANG_BAN', 8, 4, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (251, 599000, 7, 'DANG_BAN', 9, 4, 14);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (252, 599000, 1, 'DANG_BAN', 10, 4, 14);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (15, 'Quần đũi basic HABI800', 'Khẳng định phong cách thanh lịch và chỉn chu qua thiết kế quần đũi linen relaxed fit HABI800 trẻ trung từ TORANO. Chi tiết phối chun lưng vừa giúp anh di chuyển thoải mái mà vẫn có thể sơ-vin lịch sự khi cần. Một item đa dụng vừa đi làm, vừa đi chơi rất đáng để đầu tư lúc này.
📌
CHÍNH SÁCH ĐỔI:
▪️ Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm nhầm size, nhầm màu; sản phẩm có lỗi của nhà sản xuất.
▪️ Sản phẩm đổi phải đạt điều kiện:
- Còn nguyên tem mác
- Chưa qua sử dụng, giặt tẩy
- Không có vết bẩn, rách
▪️ Thời gian đổi trả: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.', 'TORANO', 'DANG_BAN', 5);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (71, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052352/torano_products/kuvc1yrjwckhkltyf2uu.png', 'Quần đũi basic HABI800', 15);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (72, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052352/torano_products/n3pbxxk3ez7kvtgyky1k.jpg', 'Quần đũi basic HABI800', 15);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (73, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052353/torano_products/dd5ldjop98jfagruxqgn.jpg', 'Quần đũi basic HABI800', 15);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (74, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052354/torano_products/z8xcsvtjdpa2bee5zhga.jpg', 'Quần đũi basic HABI800', 15);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (75, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052354/torano_products/ydg2nibfxbnhe5s7d3vh.jpg', 'Quần đũi basic HABI800', 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (253, 749000, 17, 'DANG_BAN', 6, 5, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (254, 749000, 24, 'DANG_BAN', 7, 5, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (255, 749000, 20, 'DANG_BAN', 8, 5, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (256, 749000, 22, 'DANG_BAN', 9, 5, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (257, 749000, 15, 'DANG_BAN', 10, 5, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (258, 749000, 16, 'DANG_BAN', 6, 20, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (259, 749000, 18, 'DANG_BAN', 7, 20, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (260, 749000, 29, 'DANG_BAN', 8, 20, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (261, 749000, 21, 'DANG_BAN', 9, 20, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (262, 749000, 12, 'DANG_BAN', 10, 20, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (263, 749000, 11, 'DANG_BAN', 6, 22, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (264, 749000, 8, 'DANG_BAN', 7, 22, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (265, 749000, 19, 'DANG_BAN', 8, 22, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (266, 749000, 16, 'DANG_BAN', 9, 22, 15);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (267, 749000, 14, 'DANG_BAN', 10, 22, 15);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (16, 'Quần gió bộ can phối cạp chun GWCW203 - GWBW203', '', 'TORANO', 'DANG_BAN', 5);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (76, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052354/torano_products/s5ur0wxh5h6wip0rvmqo.png', 'Quần gió bộ can phối cạp chun GWCW203 - GWBW203', 16);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (77, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052355/torano_products/ny69n370ajqrdqiqozvh.jpg', 'Quần gió bộ can phối cạp chun GWCW203 - GWBW203', 16);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (78, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052355/torano_products/sbrq0xpirjcpp87mufdw.jpg', 'Quần gió bộ can phối cạp chun GWCW203 - GWBW203', 16);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (79, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052355/torano_products/z8iy9mcll282xbfmf2ww.jpg', 'Quần gió bộ can phối cạp chun GWCW203 - GWBW203', 16);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (80, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052356/torano_products/cqeampjc044b7yweipzw.jpg', 'Quần gió bộ can phối cạp chun GWCW203 - GWBW203', 16);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (268, 499000, 38, 'DANG_BAN', 1, 17, 16);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (269, 499000, 30, 'DANG_BAN', 2, 17, 16);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (270, 499000, 25, 'DANG_BAN', 3, 17, 16);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (271, 499000, 1, 'DANG_BAN', 4, 17, 16);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (272, 499000, 32, 'DANG_BAN', 1, 2, 16);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (273, 499000, 22, 'DANG_BAN', 2, 2, 16);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (274, 499000, 25, 'DANG_BAN', 3, 2, 16);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (275, 499000, 1, 'DANG_BAN', 4, 2, 16);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (17, 'Quần Jeans basic slimfit GABJ301', '📌THÔNG TIN SẢN PHẨM:
📍Tên sản phẩm: Quần Jeans basic slimfit GABJ301
📍 Chất liệu: Jeans dày dặn, siêu bền, không phai màu
📍 Form dáng: basic hơi ôm
📍 Size: 29-30-31-32-33
📍 Xuất xứ: Việt Nam
📍Tính năng nổi bật:
+ Thấm hút tốt
+ Co giãn, mềm mại, đàn hồi tốt
+ Bền màu, không bai xù sau nhiều lần giặt
+ Phom dáng trẻ trung, năng động
+ Túi trước sâu rộng, thêm hai túi hậu thời trang, tiện lợi để được nhiều đồ như ví, điện thoại,...
+ Đường may nổi chắc chắn, tinh tế
📍 Hướng dẫn bảo quản quần jean:
+ Sau khi mua về bạn nên ngâm chiếc quần jean của mình với nước lạnh pha muối đậm, giấm ăn hoặc phèn chua ít nhất 12 tiếng đồng hồ. Sau đó, đem xả lại bằng nước sạch. Bạn chú ý là không sử dụng xà phòng để giặt quần trong lần đầu tiên.
+ Nên phơi quần jean trong bóng râm
+ Giặt bằng nước lạnh
+ Không ngâm quần jean quá lâu, chỉ ngâm 3-5 phút
+ Nên giặt tay để quần bền màu lâu hơn.
📍
Hướng dẫn sử dụng:
+ Giặt máy với chu kỳ trung bình và vòng quay ngắn
+ Giặt với nhiệt độ tối đa 30 độ C
+ Sấy nhẹ ở nhiệt độ thường
+ Là ủi không quá 110 độ C
+ Phơi bằng móc dưới bóng râm
+ Không sử dụng chất tẩy
📍
Lưu ý nhỏ:
+ Không giặt chung với đồ dễ xước
+ Cẩn thận vướng mắc khi phơi
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 6);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (81, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052358/torano_products/xpbpmkbtqtafekfp3kix.png', 'Quần Jeans basic slimfit GABJ301', 17);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (82, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052357/torano_products/hkuzmfhy0tok7zfcuzuq.jpg', 'Quần Jeans basic slimfit GABJ301', 17);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (83, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052358/torano_products/j0n27gw0hjltdh7bd53n.jpg', 'Quần Jeans basic slimfit GABJ301', 17);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (84, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052358/torano_products/hupgj6jxhgqu5kwteriy.jpg', 'Quần Jeans basic slimfit GABJ301', 17);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (85, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052358/torano_products/l5thexcup8aptfkdroth.jpg', 'Quần Jeans basic slimfit GABJ301', 17);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (276, 699000, 25, 'DANG_BAN', 6, 23, 17);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (277, 699000, 45, 'DANG_BAN', 7, 23, 17);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (278, 699000, 25, 'DANG_BAN', 8, 23, 17);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (279, 699000, 6, 'DANG_BAN', 9, 23, 17);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (280, 699000, 1, 'DANG_BAN', 10, 23, 17);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (18, 'Quần Jeans basic relaxedfit GABJ302', '📌THÔNG TIN SẢN PHẨM:
📍Tên sản phẩm: Quần Jeans basic relaxedfit GABJ302
📍 Chất liệu: Jeans dày dặn, siêu bền, không phai màu
📍 Form dáng: Relaxed fit > Regular fit
📍 Size: 29-30-31-32-33
📍 Xuất xứ: Việt Nam
📍Tính năng nổi bật:
+ Phom dáng thoải mái, che khuyết điểm tốt, trẻ trung, năng động
+ Co giãn 4 chiều, mềm mại, đàn hồi tốt
+ Bền màu, không bai xù sau nhiều lần giặt
+ Túi trước sâu rộng, thêm hai túi hậu thời trang, tiện lợi để được nhiều đồ như ví, điện thoại,...
+ Đường may nổi chắc chắn, tinh tế
📍 Hướng dẫn bảo quản quần jean:
+ Sau khi mua về bạn nên ngâm chiếc quần jean của mình với nước lạnh pha muối đậm, giấm ăn hoặc phèn chua ít nhất 12 tiếng đồng hồ. Sau đó, đem xả lại bằng nước sạch. Bạn chú ý là không sử dụng xà phòng để giặt quần trong lần đầu tiên.
+ Nên phơi quần jean trong bóng râm
+ Giặt bằng nước lạnh
+ Không ngâm quần jean quá lâu, chỉ ngâm 3-5 phút
+ Nên giặt tay để quần bền màu lâu hơn.
📍
Hướng dẫn sử dụng:
+ Giặt máy với chu kỳ trung bình và vòng quay ngắn
+ Giặt với nhiệt độ tối đa 30 độ C
+ Sấy nhẹ ở nhiệt độ thường
+ Là ủi không quá 110 độ C
+ Phơi bằng móc dưới bóng râm
+ Không sử dụng chất tẩy
📍
Lưu ý nhỏ:
+ Không giặt chung với đồ dễ xước
+ Cẩn thận vướng mắc khi phơi
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 6);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (86, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052360/torano_products/pwjwjhvkslqnet9azojz.png', 'Quần Jeans basic relaxedfit GABJ302', 18);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (87, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052360/torano_products/cbryzrsxpesqarmhsq9s.jpg', 'Quần Jeans basic relaxedfit GABJ302', 18);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (88, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052361/torano_products/dq6cnt2g3fwwytcg0v3y.jpg', 'Quần Jeans basic relaxedfit GABJ302', 18);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (89, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052360/torano_products/mtj7dleetkq6mpdqqcpn.jpg', 'Quần Jeans basic relaxedfit GABJ302', 18);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (90, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052361/torano_products/llynyhwigivtc1okmqsi.jpg', 'Quần Jeans basic relaxedfit GABJ302', 18);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (281, 699000, 25, 'DANG_BAN', 6, 24, 18);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (282, 699000, 3, 'DANG_BAN', 7, 24, 18);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (283, 699000, 6, 'DANG_BAN', 8, 24, 18);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (284, 699000, 17, 'DANG_BAN', 9, 24, 18);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (285, 699000, 2, 'DANG_BAN', 10, 24, 18);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (19, 'Quần Jeans xước regularfit GABJ593', '📌THÔNG TIN SẢN PHẨM:
📍Tên sản phẩm: Quần Jeans xước regularfit GABJ593
📍 Chất liệu: Jeans dày dặn, siêu bền, không phai màu
📍 Form dáng: Regularfit > Slimfit
📍 Size: 29-30-31-32-33
📍 Xuất xứ: Việt Nam
📍Tính năng nổi bật:
+ Phom dáng thoải mái, che khuyết điểm tốt, trẻ trung, năng động
+ Co giãn 4 chiều, mềm mại, đàn hồi tốt
+ Bền màu, không bai xù sau nhiều lần giặt
+ Túi trước sâu rộng, thêm hai túi hậu thời trang, tiện lợi để được nhiều đồ như ví, điện thoại,...
+ Đường may nổi chắc chắn, tinh tế
📍 Hướng dẫn bảo quản quần jean:
+ Sau khi mua về bạn nên ngâm chiếc quần jean của mình với nước lạnh pha muối đậm, giấm ăn hoặc phèn chua ít nhất 12 tiếng đồng hồ. Sau đó, đem xả lại bằng nước sạch. Bạn chú ý là không sử dụng xà phòng để giặt quần trong lần đầu tiên.
+ Nên phơi quần jean trong bóng râm
+ Giặt bằng nước lạnh
+ Không ngâm quần jean quá lâu, chỉ ngâm 3-5 phút
+ Nên giặt tay để quần bền màu lâu hơn.
📍
Hướng dẫn sử dụng:
+ Giặt máy với chu kỳ trung bình và vòng quay ngắn
+ Giặt với nhiệt độ tối đa 30 độ C
+ Sấy nhẹ ở nhiệt độ thường
+ Là ủi không quá 110 độ C
+ Phơi bằng móc dưới bóng râm
+ Không sử dụng chất tẩy
📍
Lưu ý nhỏ:
+ Không giặt chung với đồ dễ xước
+ Cẩn thận vướng mắc khi phơi
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý:     
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 6);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (91, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052362/torano_products/b5apufpq1ak0chneks52.png', 'Quần Jeans xước regularfit GABJ593', 19);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (92, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052362/torano_products/vz0tnyd1vlvfbhb9sosg.jpg', 'Quần Jeans xước regularfit GABJ593', 19);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (93, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052363/torano_products/q7zknr2vhy26me8ckydu.jpg', 'Quần Jeans xước regularfit GABJ593', 19);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (94, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052364/torano_products/kv0asx99l3jgzsmykoa2.jpg', 'Quần Jeans xước regularfit GABJ593', 19);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (95, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052363/torano_products/cmb6x2mntn60rx3eosqk.jpg', 'Quần Jeans xước regularfit GABJ593', 19);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (286, 599000, 3, 'DANG_BAN', 6, 25, 19);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (287, 599000, 2, 'DANG_BAN', 7, 25, 19);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (288, 599000, 8, 'DANG_BAN', 8, 25, 19);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (289, 599000, 7, 'DANG_BAN', 9, 25, 19);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (290, 599000, 12, 'DANG_BAN', 10, 25, 19);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (20, 'Quần short gió HSSB901', '📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý: 
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 7);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (96, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052364/torano_products/au2d2lxgonra9uxr5wvj.png', 'Quần short gió HSSB901', 20);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (97, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052364/torano_products/rjy7jli5leyxvfhvvw9i.jpg', 'Quần short gió HSSB901', 20);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (98, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052365/torano_products/rcmqqtxqpy1ghapkdqnm.jpg', 'Quần short gió HSSB901', 20);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (99, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052365/torano_products/j1nieqepedhsks6ri9iv.jpg', 'Quần short gió HSSB901', 20);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (100, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052366/torano_products/o3yc07iepzcmp8w23nub.jpg', 'Quần short gió HSSB901', 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (291, 269000, 38, 'DANG_BAN', 1, 2, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (292, 269000, 166, 'DANG_BAN', 2, 2, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (293, 269000, 226, 'DANG_BAN', 3, 2, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (294, 269000, 126, 'DANG_BAN', 4, 2, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (295, 269000, 77, 'DANG_BAN', 1, 13, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (296, 269000, 316, 'DANG_BAN', 2, 13, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (297, 269000, 355, 'DANG_BAN', 3, 13, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (298, 269000, 197, 'DANG_BAN', 4, 13, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (299, 269000, 175, 'DANG_BAN', 1, 3, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (300, 269000, 702, 'DANG_BAN', 2, 3, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (301, 269000, 815, 'DANG_BAN', 3, 3, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (302, 269000, 415, 'DANG_BAN', 4, 3, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (303, 269000, 419, 'DANG_BAN', 1, 1, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (304, 269000, 1230, 'DANG_BAN', 2, 1, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (305, 269000, 1227, 'DANG_BAN', 3, 1, 20);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (306, 269000, 619, 'DANG_BAN', 4, 1, 20);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (21, 'Quần short gió cạp lót chun GSBW005', 'Quần short gió cạp lót chun GSBW005 HOT HIT cả về chất lượng lẫn thiết kế. Đây là một trong những mẫu short nam được ưa chuộng nhất hiện nay. TORANO luôn mong muốn mang đến sản phẩm tốt nhất tới khách hàng.
📌THÔNG TIN SẢN PHẨM:
📍Tên sản phẩm: Quần short gió cạp lót chun GSBW005
📍Chất liệu: Gió
📍Màu sắc: Xám nhạt, Dark Navy, Đen
📍Phom dáng: Slimfit hơi ôm
📍Size: S-M-L-XL
📍Xuất xứ: Việt Nam
📍Tính năng nổi bật:
- Quần short nam TORANO được may từ chất liệu vải cao cấp, thấm hút mồ hôi cực tốt và co giãn vừa phải, không bai không xù sau một thời gian dài sử dụng.
📍
Hướng dẫn sử dụng:
+ Giặt máy với chu kỳ trung bình và vòng quay ngắn
+ Giặt với nhiệt độ tối đa 30 độ C
+ Sấy nhẹ ở nhiệt độ thường
+ Là ủi không quá 110 độ C
+ Phơi bằng móc dưới bóng râm
+ Không sử dụng chất tẩy
📍
Lưu ý nhỏ:
+ Không giặt chung với đồ dễ xước
+ Cẩn thận vướng mắc khi phơi
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý: 
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 7);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (101, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052366/torano_products/w3rw22twyhjliwsahcwb.png', 'Quần short gió cạp lót chun GSBW005', 21);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (102, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052366/torano_products/th6pco25xwkhsu6qykno.jpg', 'Quần short gió cạp lót chun GSBW005', 21);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (103, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052366/torano_products/e0dga8j2bkabupdlr8ni.jpg', 'Quần short gió cạp lót chun GSBW005', 21);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (104, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052367/torano_products/jwdqppl4ogfuje7eph7y.jpg', 'Quần short gió cạp lót chun GSBW005', 21);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (105, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052368/torano_products/hchbmxjaxdmz6z7irkep.jpg', 'Quần short gió cạp lót chun GSBW005', 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (307, 299000, 25, 'DANG_BAN', 1, 1, 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (308, 299000, 25, 'DANG_BAN', 2, 1, 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (309, 299000, 25, 'DANG_BAN', 3, 1, 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (310, 299000, 25, 'DANG_BAN', 4, 1, 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (311, 299000, 25, 'DANG_BAN', 1, 2, 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (312, 299000, 25, 'DANG_BAN', 2, 2, 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (313, 299000, 25, 'DANG_BAN', 3, 2, 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (314, 299000, 25, 'DANG_BAN', 4, 2, 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (315, 299000, 4, 'DANG_BAN', 1, 26, 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (316, 299000, 25, 'DANG_BAN', 2, 26, 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (317, 299000, 25, 'DANG_BAN', 3, 26, 21);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (318, 299000, 25, 'DANG_BAN', 4, 26, 21);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (22, 'Quần short Khaki chiết eo gấu LV FSBK015', 'Quần short Khaki chiết eo gấu LV FSBK015 HOT HIT cả về chất lượng lẫn thiết kế. Đây là một trong những mẫu short nam được ưa chuộng nhất hiện nay. TORANO luôn mong muốn mang đến sản phẩm tốt nhất tới khách hàng.
📌THÔNG TIN SẢN PHẨM:
📍Tên sản phẩm: Quần short Khaki chiết eo gấu LV FSBK015
📍Chất liệu: Kaki
📍Màu sắc: Đen, Trắng kem
📍Phom dáng: Slimfit hơi ôm
📍Size: 29-30-31-32-33
📍Xuất xứ: Việt Nam
📍Tính năng nổi bật:
- Quần short nam TORANO được may từ chất liệu vải cao cấp, thấm hút mồ hôi cực tốt và co giãn vừa phải, không bai không xù sau một thời gian dài sử dụng.
📍
Hướng dẫn sử dụng:
+ Giặt máy với chu kỳ trung bình và vòng quay ngắn
+ Giặt với nhiệt độ tối đa 30 độ C
+ Sấy nhẹ ở nhiệt độ thường
+ Là ủi không quá 110 độ C
+ Phơi bằng móc dưới bóng râm
+ Không sử dụng chất tẩy
📍
Lưu ý nhỏ:
+ Không giặt chung với đồ dễ xước
+ Cẩn thận vướng mắc khi phơi
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý: 
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 7);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (106, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052368/torano_products/fyizm8wrgxjxwy4dfkjm.png', 'Quần short Khaki chiết eo gấu LV FSBK015', 22);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (107, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052369/torano_products/ve8ikrbbnyapuuwhn5tq.jpg', 'Quần short Khaki chiết eo gấu LV FSBK015', 22);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (108, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052370/torano_products/f7mfrjqxjihutgnskwwo.jpg', 'Quần short Khaki chiết eo gấu LV FSBK015', 22);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (109, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052371/torano_products/dtff1cajzg9l8r7wprnj.jpg', 'Quần short Khaki chiết eo gấu LV FSBK015', 22);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (110, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052370/torano_products/fvchj3uiimzarcjd2qla.jpg', 'Quần short Khaki chiết eo gấu LV FSBK015', 22);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (319, 350000, 25, 'DANG_BAN', 6, 5, 22);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (320, 350000, 25, 'DANG_BAN', 7, 5, 22);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (321, 350000, 25, 'DANG_BAN', 8, 5, 22);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (322, 350000, 25, 'DANG_BAN', 9, 5, 22);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (323, 350000, 25, 'DANG_BAN', 10, 5, 22);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (324, 350000, 14, 'DANG_BAN', 6, 2, 22);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (325, 350000, 22, 'DANG_BAN', 7, 2, 22);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (326, 350000, 16, 'DANG_BAN', 8, 2, 22);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (327, 350000, 1, 'DANG_BAN', 9, 2, 22);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (328, 350000, 25, 'DANG_BAN', 10, 2, 22);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (23, 'Áo khoác 3 lớp lót bông mũ rời nhám dính cổ tay GWCP303', 'Miền Bắc chuyển rét, anh em đã tự tin đón gió lạnh với phao béo vừa ấm áp, vừa trẻ trung và nổi bật từ TORANO chưa? Diện ngay áo phao chần bông 3 lớp giữ nhiệt tối ưu tại TORANO ngay! Giữ nhiệt dày dặn với thiết kế chần bông 3 lớp, khóa nhiệt bên trong, cản gió tối ưu. Chỉ cần phối cùng áo nỉ và quần jeans là anh đã có outfit ấm áp, phóng khoáng để bắt đầu ngày mới.

Áo khoác 3 lớp lót bông mũ rời nhám dính cổ tay GWCP303▪️ Theo đúng form chuẩn của nam giới Việt Nam
▪️ Sản phẩm thuộc dòng áo khoác 3 lớp chần bông cao cấp thương hiệu TORANO
▪️ Thiết kế chần bông 3 lớp nhẹ hơn, ấm hơn, giữ nhiệt tối đa
▪️ Bo tay nhàm dính tùy chỉnh, mũ có thể tháo rời theo sở thích
📌 HƯỚNG DẪN SỬ DỤNG
▪️ Giặt máy chế độ nhẹ ở điều kiện thường
▪️ Là ủi không quá 110 độ C
▪️ Không ngâm lâu với bột giặt các sản phẩm có tính tẩy rửa
▪️ Khi giặt nên lộn mặt trái ra để đảm bảo độ bền của lớp kháng nước Hyper Tex
▪️ Không giặt chung với vật sắc nhọn
📌
CHÍNH SÁCH ĐỔI:
▪️ Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm nhầm size, nhầm màu; sản phẩm có lỗi của nhà sản xuất.
▪️ Sản phẩm đổi phải đạt điều kiện:
- Còn nguyên tem mác
- Chưa qua sử dụng, giặt tẩy
- Không có vết bẩn, rách
▪️ Thời gian đổi trả: trong vòng 7 NGÀY kể từ ngày khách nhận hàng', 'TORANO', 'DANG_BAN', 8);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (111, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052370/torano_products/me77iypivek1zselkehf.png', 'Áo khoác 3 lớp lót bông mũ rời nhám dính cổ tay GWCP303', 23);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (112, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052371/torano_products/f1og87tqn6k3quqgrenh.jpg', 'Áo khoác 3 lớp lót bông mũ rời nhám dính cổ tay GWCP303', 23);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (113, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052372/torano_products/shd07mggcug7gr6kwvbu.jpg', 'Áo khoác 3 lớp lót bông mũ rời nhám dính cổ tay GWCP303', 23);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (114, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052372/torano_products/g9hcmqolcpm14jbfdzgl.jpg', 'Áo khoác 3 lớp lót bông mũ rời nhám dính cổ tay GWCP303', 23);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (115, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052372/torano_products/elpfgmhtzgqeuh9sfjqs.jpg', 'Áo khoác 3 lớp lót bông mũ rời nhám dính cổ tay GWCP303', 23);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (329, 1399000, 25, 'DANG_BAN', 1, 2, 23);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (330, 1399000, 25, 'DANG_BAN', 2, 2, 23);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (331, 1399000, 1, 'DANG_BAN', 3, 2, 23);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (332, 1399000, 1, 'DANG_BAN', 4, 2, 23);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (333, 1399000, 5, 'DANG_BAN', 1, 22, 23);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (334, 1399000, 10, 'DANG_BAN', 2, 22, 23);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (335, 1399000, 1, 'DANG_BAN', 3, 22, 23);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (336, 1399000, 3, 'DANG_BAN', 4, 22, 23);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (24, 'Áo khoác phao 3 lớp lót bông GWCF901', '', 'TORANO', 'DANG_BAN', 8);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (116, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052373/torano_products/n8d97ewowuvfsc0xtigt.jpg', 'Áo khoác phao 3 lớp lót bông GWCF901', 24);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (117, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052373/torano_products/kmllxikiipthzwt32p17.jpg', 'Áo khoác phao 3 lớp lót bông GWCF901', 24);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (118, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052373/torano_products/f1diaxnp1flqusk9z1ox.jpg', 'Áo khoác phao 3 lớp lót bông GWCF901', 24);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (119, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052374/torano_products/dikghtc0znszd8urvw3a.jpg', 'Áo khoác phao 3 lớp lót bông GWCF901', 24);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (120, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052374/torano_products/epdporbswdanbblfcjne.jpg', 'Áo khoác phao 3 lớp lót bông GWCF901', 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (337, 1299000, 144, 'DANG_BAN', 1, 20, 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (338, 1299000, 255, 'DANG_BAN', 2, 20, 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (339, 1299000, 194, 'DANG_BAN', 3, 20, 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (340, 1299000, 135, 'DANG_BAN', 4, 20, 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (341, 1299000, 533, 'DANG_BAN', 1, 2, 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (342, 1299000, 923, 'DANG_BAN', 2, 2, 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (343, 1299000, 754, 'DANG_BAN', 3, 2, 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (344, 1299000, 420, 'DANG_BAN', 4, 2, 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (345, 1299000, 373, 'DANG_BAN', 1, 27, 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (346, 1299000, 424, 'DANG_BAN', 2, 27, 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (347, 1299000, 422, 'DANG_BAN', 3, 27, 24);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (348, 1299000, 240, 'DANG_BAN', 4, 27, 24);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (25, 'Áo khoác 2 lớp lót lông GWCU055', '', 'TORANO', 'DANG_BAN', 8);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (121, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052374/torano_products/aqyt6mkhayxc8oer0hac.png', 'Áo khoác 2 lớp lót lông GWCU055', 25);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (122, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052375/torano_products/xgowcxxx6sxjagyykpyo.jpg', 'Áo khoác 2 lớp lót lông GWCU055', 25);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (123, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052375/torano_products/twrnkvtcipmfcevfuy4v.jpg', 'Áo khoác 2 lớp lót lông GWCU055', 25);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (124, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052376/torano_products/xm3dqv8i6cxceinpc7nx.jpg', 'Áo khoác 2 lớp lót lông GWCU055', 25);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (125, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052377/torano_products/trjdxymk5qb93naiezuu.jpg', 'Áo khoác 2 lớp lót lông GWCU055', 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (349, 599000, 8, 'DANG_BAN', 1, 28, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (350, 599000, 25, 'DANG_BAN', 1, 3, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (351, 599000, 19, 'DANG_BAN', 2, 28, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (352, 599000, 25, 'DANG_BAN', 2, 3, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (353, 599000, 73, 'DANG_BAN', 3, 28, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (354, 599000, 25, 'DANG_BAN', 3, 3, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (355, 599000, 87, 'DANG_BAN', 4, 28, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (356, 599000, 25, 'DANG_BAN', 4, 3, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (357, 599000, 8, 'DANG_BAN', 1, 29, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (358, 599000, 25, 'DANG_BAN', 1, 30, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (359, 599000, 25, 'DANG_BAN', 2, 29, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (360, 599000, 25, 'DANG_BAN', 2, 30, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (361, 599000, 25, 'DANG_BAN', 3, 29, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (362, 599000, 25, 'DANG_BAN', 3, 30, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (363, 599000, 20, 'DANG_BAN', 4, 29, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (364, 599000, 25, 'DANG_BAN', 4, 30, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (365, 599000, 149, 'DANG_BAN', 1, 31, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (366, 599000, 25, 'DANG_BAN', 1, 32, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (367, 599000, 236, 'DANG_BAN', 2, 31, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (368, 599000, 25, 'DANG_BAN', 2, 32, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (369, 599000, 291, 'DANG_BAN', 3, 31, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (370, 599000, 25, 'DANG_BAN', 3, 32, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (371, 599000, 136, 'DANG_BAN', 4, 31, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (372, 599000, 25, 'DANG_BAN', 4, 32, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (373, 599000, 4, 'DANG_BAN', 1, 27, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (374, 599000, 5, 'DANG_BAN', 2, 27, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (375, 599000, 28, 'DANG_BAN', 3, 27, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (376, 599000, 32, 'DANG_BAN', 4, 27, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (377, 599000, 24, 'DANG_BAN', 1, 2, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (378, 599000, 61, 'DANG_BAN', 2, 2, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (379, 599000, 273, 'DANG_BAN', 3, 2, 25);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (380, 599000, 249, 'DANG_BAN', 4, 2, 25);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (26, 'Áo khoác phao 3 lớp chần bông mũ liền GWCF303', 'Miền Bắc chuyển rét, anh em đã tự tin đón gió lạnh với phao béo vừa ấm áp, vừa trẻ trung và nổi bật từ TORANO chưa? Diện ngay áo phao chần bông 3 lớp giữ nhiệt tối ưu tại TORANO ngay! Với thiết kế túi hộp thuận tiện và chất liệu cao cấp, sản phẩm này không chỉ giữ ấm hiệu quả mà còn đảm bảo sự thoải mái tối đa.

Áo khoác phao 3 lớp trơn chần bông cổ cao GWCF302▪️ Theo đúng form chuẩn của nam giới Việt Nam
▪️ Sản phẩm thuộc dòng áo khoác 3 lớp chần bông cao cấp thương hiệu TORANO
▪️ Thiết kế chần bông 3 lớp nhẹ hơn, ấm hơn, giữ nhiệt tối đa
▪️ Kiểu dáng phao béo phóng khoáng, trẻ trung.
📌 HƯỚNG DẪN SỬ DỤNG
▪️ Giặt máy chế độ nhẹ ở điều kiện thường
▪️ Là ủi không quá 110 độ C
▪️ Không ngâm lâu với bột giặt các sản phẩm có tính tẩy rửa
▪️ Khi giặt nên lộn mặt trái ra để đảm bảo độ bền của lớp kháng nước Hyper Tex
▪️ Không giặt chung với vật sắc nhọn
📌
CHÍNH SÁCH ĐỔI:
▪️ Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm nhầm size, nhầm màu; sản phẩm có lỗi của nhà sản xuất.
▪️ Sản phẩm đổi phải đạt điều kiện:
- Còn nguyên tem mác
- Chưa qua sử dụng, giặt tẩy
- Không có vết bẩn, rách
▪️ Thời gian đổi trả: trong vòng 7 NGÀY kể từ ngày khách nhận hàng', 'TORANO', 'DANG_BAN', 8);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (126, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052376/torano_products/idnthust0tvtgdlygru3.png', 'Áo khoác phao 3 lớp chần bông mũ liền GWCF303', 26);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (127, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052377/torano_products/wmhlkr1xtcnzzpuydcs1.jpg', 'Áo khoác phao 3 lớp chần bông mũ liền GWCF303', 26);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (128, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052378/torano_products/ujljnqgtkpk3mkabthvx.jpg', 'Áo khoác phao 3 lớp chần bông mũ liền GWCF303', 26);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (129, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052378/torano_products/phieklmtnw1sys5cqwti.jpg', 'Áo khoác phao 3 lớp chần bông mũ liền GWCF303', 26);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (130, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052379/torano_products/vi8cmnuh0xfez6xlsgfo.jpg', 'Áo khoác phao 3 lớp chần bông mũ liền GWCF303', 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (381, 1399000, 19, 'DANG_BAN', 1, 1, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (382, 1399000, 32, 'DANG_BAN', 2, 1, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (383, 1399000, 33, 'DANG_BAN', 3, 1, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (384, 1399000, 15, 'DANG_BAN', 4, 1, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (385, 1399000, 1, 'DANG_BAN', 1, 2, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (386, 1399000, 3, 'DANG_BAN', 2, 2, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (387, 1399000, 25, 'DANG_BAN', 3, 2, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (388, 1399000, 4, 'DANG_BAN', 4, 2, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (389, 1399000, 5, 'DANG_BAN', 1, 20, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (390, 1399000, 4, 'DANG_BAN', 2, 20, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (391, 1399000, 15, 'DANG_BAN', 3, 20, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (392, 1399000, 1, 'DANG_BAN', 4, 20, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (393, 1399000, 3, 'DANG_BAN', 1, 33, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (394, 1399000, 7, 'DANG_BAN', 2, 33, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (395, 1399000, 12, 'DANG_BAN', 3, 33, 26);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (396, 1399000, 2, 'DANG_BAN', 4, 33, 26);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (27, 'Thắt lưng đầu xoay 2 màu Torano GAAL003', 'HOÀN THIỆN PHONG ĐỘ VỚI THẮT LƯNG DA
Đừng quên, TORANO không chỉ mang đến những thiết kế thời trang chỉn chu, mà còn có những phụ kiện cao cấp dành riêng cho người đàn ông tinh tế.
Được chế tác từ da bò tỉ mỉ đến từng đường cắt, khóa kim loại xử lý tinh tế, tạo điểm nhấn vừa đủ cho tổng thể outfit.
Sở hữu mẫu thắt lưng mới nhất tại TORANO ngay thôi!', 'TORANO', 'DANG_BAN', 9);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (131, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052380/torano_products/nnuhwpnsyfsgydjcyn7k.png', 'Thắt lưng đầu xoay 2 màu Torano GAAL003', 27);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (132, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052379/torano_products/eyu0dht41p0vh0jsmazg.jpg', 'Thắt lưng đầu xoay 2 màu Torano GAAL003', 27);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (133, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052379/torano_products/ewzikcjmehc02qyz8xg8.jpg', 'Thắt lưng đầu xoay 2 màu Torano GAAL003', 27);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (134, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052380/torano_products/oaggbho5pzlyesjpysxw.jpg', 'Thắt lưng đầu xoay 2 màu Torano GAAL003', 27);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (135, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052381/torano_products/nhxi0uzwrxliw7nmh2f0.jpg', 'Thắt lưng đầu xoay 2 màu Torano GAAL003', 27);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (397, 599000, 6, 'DANG_BAN', 11, 34, 27);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (28, 'Thắt lưng đầu xoay 2 hiệu ứng Torano GAAL007', 'HOÀN THIỆN PHONG ĐỘ VỚI THẮT LƯNG DA
Đừng quên, TORANO không chỉ mang đến những thiết kế thời trang chỉn chu, mà còn có những phụ kiện cao cấp dành riêng cho người đàn ông tinh tế.
Được chế tác từ da bò tỉ mỉ đến từng đường cắt, khóa kim loại xử lý tinh tế, tạo điểm nhấn vừa đủ cho tổng thể outfit.
Sở hữu mẫu thắt lưng mới nhất tại TORANO ngay thôi!', 'TORANO', 'DANG_BAN', 9);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (136, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052382/torano_products/dicjta5yexneslbysb2v.png', 'Thắt lưng đầu xoay 2 hiệu ứng Torano GAAL007', 28);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (137, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052382/torano_products/oti2lomrbdoovnj7qet8.jpg', 'Thắt lưng đầu xoay 2 hiệu ứng Torano GAAL007', 28);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (138, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052382/torano_products/xu1itwlw2rpztaoz4h5x.jpg', 'Thắt lưng đầu xoay 2 hiệu ứng Torano GAAL007', 28);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (139, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052382/torano_products/d0tulx08sdudwewpqn4i.jpg', 'Thắt lưng đầu xoay 2 hiệu ứng Torano GAAL007', 28);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (140, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052383/torano_products/zqxmqnmasnuajyzniq0r.jpg', 'Thắt lưng đầu xoay 2 hiệu ứng Torano GAAL007', 28);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (398, 699000, 8, 'DANG_BAN', 11, 2, 28);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (29, 'Short khaki HSBK800', '📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý: 
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 10);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (141, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052384/torano_products/beskpibb6fqnxgxcnb7t.png', 'Short khaki HSBK800', 29);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (142, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052385/torano_products/eoztjtnh55wul4teo73h.jpg', 'Short khaki HSBK800', 29);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (143, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052384/torano_products/rfctjktfn4dhklh74tii.jpg', 'Short khaki HSBK800', 29);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (144, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052385/torano_products/dlt2d67nwvpjqaw6txvm.jpg', 'Short khaki HSBK800', 29);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (145, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052386/torano_products/mbcha14vtnvoyjphav0x.jpg', 'Short khaki HSBK800', 29);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (399, 490000, 15, 'DANG_BAN', 6, 3, 29);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (400, 490000, 16, 'DANG_BAN', 7, 3, 29);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (401, 490000, 26, 'DANG_BAN', 8, 3, 29);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (402, 490000, 10, 'DANG_BAN', 9, 3, 29);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (403, 490000, 12, 'DANG_BAN', 10, 3, 29);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (404, 490000, 15, 'DANG_BAN', 6, 7, 29);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (405, 490000, 19, 'DANG_BAN', 7, 7, 29);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (406, 490000, 29, 'DANG_BAN', 8, 7, 29);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (407, 490000, 19, 'DANG_BAN', 9, 7, 29);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (408, 490000, 12, 'DANG_BAN', 10, 7, 29);
INSERT IGNORE INTO `sanpham` (`ma_san_pham`, `ten_san_pham`, `mo_ta`, `thuong_hieu`, `tinh_trang`, `ma_danh_muc`) VALUES (30, 'Short khaki HSBK801', 'Short kaki HSBK801 nhà Torano với dòng chất liệu mới mang đến sự cân bằng giữa vẻ ngoài chỉn chu và cảm giác thoải mái, SMART COMFORT SHORTS giúp anh tự tin trong mọi hoàn cảnh và thoải mái trong từng bước chân.
Smart Fabric: Chất liệu kaki mềm mại, thoáng mát, co giãn nhẹ
Smart Fit: Form dáng rộng rãi mà vẫn tôn dáng dễ mặc
Smart Choice: Dễ phối cùng polo hay t-shirt
Một chiếc short cho mọi kế hoạch mùa hè.
📌
CHÍNH SÁCH ĐỔI:
• Torano hỗ trợ đổi hàng trong trường hợp: sản phẩm mặc không vừa, khách không ưng sản phẩm đã đặt, sản phẩm có lỗi của nhà sản xuất.
• Sản phẩm đổi phải đạt điều kiện: còn nguyên tem mác, chưa qua sử dụng, không có vết bẩn, rách…
• Thời gian đổi: trong vòng 7 NGÀY kể từ ngày khách nhận hàng.
• LƯU Ý: 
- Nếu có khiếu nại cần hỗ trợ, quý khách CẦN CÓ VIDEO QUAY LẠI QUÁ TRÌNH MỞ HÀNG để đảm bảo vấn đề sẽ được giải quyết 100%.', 'TORANO', 'DANG_BAN', 10);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (146, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052386/torano_products/p5ydwoqaltnia6sfodu0.png', 'Short khaki HSBK801', 30);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (147, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052386/torano_products/yxa2wgksbepyixwicgk9.jpg', 'Short khaki HSBK801', 30);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (148, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052386/torano_products/lrx9xsxfn1tahpnuijli.jpg', 'Short khaki HSBK801', 30);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (149, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052388/torano_products/ngxqcxf1toqyt623cxb7.jpg', 'Short khaki HSBK801', 30);
INSERT IGNORE INTO `hinhanh` (`ma_anh`, `duong_dan`, `ten_anh`, `ma_san_pham`) VALUES (150, 'https://res.cloudinary.com/pbhco4hv/image/upload/v1794052389/torano_products/jdthdhp2dh5faybsqmw2.jpg', 'Short khaki HSBK801', 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (409, 449000, 11, 'DANG_BAN', 6, 2, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (410, 449000, 18, 'DANG_BAN', 7, 2, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (411, 449000, 18, 'DANG_BAN', 8, 2, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (412, 449000, 18, 'DANG_BAN', 9, 2, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (413, 449000, 10, 'DANG_BAN', 10, 2, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (414, 449000, 8, 'DANG_BAN', 6, 13, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (415, 449000, 5, 'DANG_BAN', 7, 13, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (416, 449000, 5, 'DANG_BAN', 8, 13, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (417, 449000, 10, 'DANG_BAN', 9, 13, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (418, 449000, 2, 'DANG_BAN', 10, 13, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (419, 449000, 17, 'DANG_BAN', 6, 10, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (420, 449000, 24, 'DANG_BAN', 7, 10, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (421, 449000, 17, 'DANG_BAN', 8, 10, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (422, 449000, 15, 'DANG_BAN', 9, 10, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (423, 449000, 9, 'DANG_BAN', 10, 10, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (424, 449000, 7, 'DANG_BAN', 6, 27, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (425, 449000, 15, 'DANG_BAN', 7, 27, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (426, 449000, 7, 'DANG_BAN', 8, 27, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (427, 449000, 16, 'DANG_BAN', 9, 27, 30);
INSERT IGNORE INTO `chitietsanpham` (`id`, `don_gia`, `so_luong_ton`, `tinh_trang`, `ma_kich_thuoc`, `ma_mau`, `ma_san_pham`) VALUES (428, 449000, 11, 'DANG_BAN', 10, 27, 30);


-- 3. KHỐI TÀI KHOẢN NGƯỜI DÙNG (MẬT KHẨU MẶC ĐỊNH CHO TẤT CẢ: 123456)
INSERT IGNORE INTO `taikhoan` (`ma_tai_khoan`, `email`, `mat_khau`, `loai_tai_khoan`) VALUES (1, 'admin@torano.vn', '123456', 'QUAN_TRI');
INSERT IGNORE INTO `taikhoan` (`ma_tai_khoan`, `email`, `mat_khau`, `loai_tai_khoan`) VALUES (2, 'canhquy2005@gmail.com', '123456', 'QUAN_TRI');
INSERT IGNORE INTO `taikhoan` (`ma_tai_khoan`, `email`, `mat_khau`, `loai_tai_khoan`) VALUES (3, 'nv.nam@torano.vn', '123456', 'NHAN_VIEN');
INSERT IGNORE INTO `taikhoan` (`ma_tai_khoan`, `email`, `mat_khau`, `loai_tai_khoan`) VALUES (4, 'nv.linh@torano.vn', '123456', 'NHAN_VIEN');
INSERT IGNORE INTO `taikhoan` (`ma_tai_khoan`, `email`, `mat_khau`, `loai_tai_khoan`) VALUES (5, 'hoangnam.hn@gmail.com', '123456', 'NGUOI_DUNG');
INSERT IGNORE INTO `taikhoan` (`ma_tai_khoan`, `email`, `mat_khau`, `loai_tai_khoan`) VALUES (6, 'minhduc.le@gmail.com', '123456', 'NGUOI_DUNG');
INSERT IGNORE INTO `taikhoan` (`ma_tai_khoan`, `email`, `mat_khau`, `loai_tai_khoan`) VALUES (7, 'quocanh.tran@gmail.com', '123456', 'NGUOI_DUNG');
INSERT IGNORE INTO `taikhoan` (`ma_tai_khoan`, `email`, `mat_khau`, `loai_tai_khoan`) VALUES (8, 'thanhhang.pham@gmail.com', '123456', 'NGUOI_DUNG');
INSERT IGNORE INTO `taikhoan` (`ma_tai_khoan`, `email`, `mat_khau`, `loai_tai_khoan`) VALUES (9, 'ducthang.nguyen@gmail.com', '123456', 'NGUOI_DUNG');
INSERT IGNORE INTO `taikhoan` (`ma_tai_khoan`, `email`, `mat_khau`, `loai_tai_khoan`) VALUES (10, 'vietanh.do@gmail.com', '123456', 'NGUOI_DUNG');

-- 4. KHỐI NHÂN VIÊN HỆ THỐNG
INSERT IGNORE INTO `nhanvien` (`ma_nhan_vien`, `ten_nhan_vien`, `luong`, `ma_quan_ly`, `ma_tai_khoan`) VALUES (1, 'Trần Hoàng Nam', 12000000.0, NULL, 3);
INSERT IGNORE INTO `nhanvien` (`ma_nhan_vien`, `ten_nhan_vien`, `luong`, `ma_quan_ly`, `ma_tai_khoan`) VALUES (2, 'Nguyễn Mỹ Linh', 9500000.0, 1, 4);

-- 5. KHỐI KHÁCH HÀNG THÂN THIẾT
INSERT IGNORE INTO `khachhang` (`ma_khach_hang`, `ten_khach_hang`, `email`, `so_dien_thoai`, `ngay_sinh`, `ma_tai_khoan`) VALUES (1, 'Nguyễn Hoàng Nam', 'hoangnam.hn@gmail.com', '0987654321', '1995-04-12', 5);
INSERT IGNORE INTO `khachhang` (`ma_khach_hang`, `ten_khach_hang`, `email`, `so_dien_thoai`, `ngay_sinh`, `ma_tai_khoan`) VALUES (2, 'Lê Minh Đức', 'minhduc.le@gmail.com', '0912345678', '1998-08-20', 6);
INSERT IGNORE INTO `khachhang` (`ma_khach_hang`, `ten_khach_hang`, `email`, `so_dien_thoai`, `ngay_sinh`, `ma_tai_khoan`) VALUES (3, 'Trần Quốc Anh', 'quocanh.tran@gmail.com', '0905123987', '2001-11-05', 7);
INSERT IGNORE INTO `khachhang` (`ma_khach_hang`, `ten_khach_hang`, `email`, `so_dien_thoai`, `ngay_sinh`, `ma_tai_khoan`) VALUES (4, 'Phạm Thanh Hằng', 'thanhhang.pham@gmail.com', '0934567890', '1997-02-18', 8);
INSERT IGNORE INTO `khachhang` (`ma_khach_hang`, `ten_khach_hang`, `email`, `so_dien_thoai`, `ngay_sinh`, `ma_tai_khoan`) VALUES (5, 'Nguyễn Đức Thắng', 'ducthang.nguyen@gmail.com', '0978112233', '2002-09-30', 9);
INSERT IGNORE INTO `khachhang` (`ma_khach_hang`, `ten_khach_hang`, `email`, `so_dien_thoai`, `ngay_sinh`, `ma_tai_khoan`) VALUES (6, 'Đỗ Việt Anh', 'vietanh.do@gmail.com', '0966445566', '1999-06-15', 10);

-- 6. SỔ ĐỊA CHỈ NHẬN HÀNG THỰC TẾ VIỆT NAM
INSERT IGNORE INTO `diachi` (`ma_dia_chi`, `dia_chi_cu_the`, `ma_khach_hang`) VALUES (1, 'Số 18 Phố Tràng Tiền, Phường Tràng Tiền, Quận Hoàn Kiếm, Hà Nội', 1);
INSERT IGNORE INTO `diachi` (`ma_dia_chi`, `dia_chi_cu_the`, `ma_khach_hang`) VALUES (2, 'Tòa Charmvit Tower, 117 Trần Duy Hưng, Phường Trung Hòa, Quận Cầu Giấy, Hà Nội', 1);
INSERT IGNORE INTO `diachi` (`ma_dia_chi`, `dia_chi_cu_the`, `ma_khach_hang`) VALUES (3, 'Số 45 Lê Duẩn, Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh', 2);
INSERT IGNORE INTO `diachi` (`ma_dia_chi`, `dia_chi_cu_the`, `ma_khach_hang`) VALUES (4, 'Chung cư Landmark 81, 720A Điện Biên Phủ, Phường 22, Quận Bình Thạnh, TP. Hồ Chí Minh', 2);
INSERT IGNORE INTO `diachi` (`ma_dia_chi`, `dia_chi_cu_the`, `ma_khach_hang`) VALUES (5, 'Số 120 Nguyễn Văn Linh, Phường Nam Dương, Quận Hải Châu, Đà Nẵng', 3);
INSERT IGNORE INTO `diachi` (`ma_dia_chi`, `dia_chi_cu_the`, `ma_khach_hang`) VALUES (6, 'Số 88 Cầu Giấy, Phường Quan Hoa, Quận Cầu Giấy, Hà Nội', 4);
INSERT IGNORE INTO `diachi` (`ma_dia_chi`, `dia_chi_cu_the`, `ma_khach_hang`) VALUES (7, 'Số 250 Nguyễn Thị Minh Khai, Phường 6, Quận 3, TP. Hồ Chí Minh', 5);
INSERT IGNORE INTO `diachi` (`ma_dia_chi`, `dia_chi_cu_the`, `ma_khach_hang`) VALUES (8, 'Số 68 Bạch Đằng, Phường Thạch Thang, Quận Hải Châu, Đà Nẵng', 6);

-- 7. PHƯƠNG THỨC THANH TOÁN & VẬN CHUYỂN
INSERT IGNORE INTO `phuongthucthanhtoan` (`ma_phuong_thuc_thanh_toan`, `ten_phuong_thuc_thanh_toan`) VALUES (1, 'Thanh toán khi nhận hàng (COD)');
INSERT IGNORE INTO `phuongthucthanhtoan` (`ma_phuong_thuc_thanh_toan`, `ten_phuong_thuc_thanh_toan`) VALUES (2, 'Chuyển khoản Ngân hàng (VietQR)');
INSERT IGNORE INTO `phuongthucthanhtoan` (`ma_phuong_thuc_thanh_toan`, `ten_phuong_thuc_thanh_toan`) VALUES (3, 'Ví điện tử VNPAY');
INSERT IGNORE INTO `phuongthucthanhtoan` (`ma_phuong_thuc_thanh_toan`, `ten_phuong_thuc_thanh_toan`) VALUES (4, 'Thẻ Quốc Tế (Visa / Mastercard)');

INSERT IGNORE INTO `phuongthucvanchuyen` (`ma_phuong_thuc_van_chuyen`, `ten_phuong_thuc_van_chuyen`, `phi_van_chuyen`) VALUES (1, 'Giao hàng tiêu chuẩn (2-4 ngày)', 30000.0);
INSERT IGNORE INTO `phuongthucvanchuyen` (`ma_phuong_thuc_van_chuyen`, `ten_phuong_thuc_van_chuyen`, `phi_van_chuyen`) VALUES (2, 'Giao hàng hỏa tốc nội thành (2-4 giờ)', 50000.0);
INSERT IGNORE INTO `phuongthucvanchuyen` (`ma_phuong_thuc_van_chuyen`, `ten_phuong_thuc_van_chuyen`, `phi_van_chuyen`) VALUES (3, 'Giao hàng tiết kiệm ViettelPost (3-5 ngày)', 25000.0);

-- 8. MÃ GIẢM GIÁ (VOUCHER) & CHƯƠNG TRÌNH KHUYẾN MÃI
-- 8. MÃ GIẢM GIÁ (VOUCHER THEO QUY TẮC: ma_giam_gia là số 1->n; ma_code là mã giảm giá)
INSERT IGNORE INTO `giamgia` (`ma_giam_gia`, `ma_code`, `gia_tri_giam`, `loai_hinh_giam_gia`, `so_luong`, `don_hang_toi_thieu`, `ngay_bat_dau`, `ngay_ket_thuc`) VALUES (1, 'GIAM10', 10.0, 'PHAN_TRAM', 50, 1000000.0, '2026-01-01 00:00:00', '2026-12-31 23:59:59');
INSERT IGNORE INTO `giamgia` (`ma_giam_gia`, `ma_code`, `gia_tri_giam`, `loai_hinh_giam_gia`, `so_luong`, `don_hang_toi_thieu`, `ngay_bat_dau`, `ngay_ket_thuc`) VALUES (2, 'TORANO50K', 50000.0, 'GIA_TRI', 100, 400000.0, '2026-01-01 00:00:00', '2026-12-31 23:59:59');
INSERT IGNORE INTO `giamgia` (`ma_giam_gia`, `ma_code`, `gia_tri_giam`, `loai_hinh_giam_gia`, `so_luong`, `don_hang_toi_thieu`, `ngay_bat_dau`, `ngay_ket_thuc`) VALUES (3, 'TORANO30K', 30000.0, 'GIA_TRI', 100, 300000.0, '2026-01-01 00:00:00', '2026-12-31 23:59:59');
INSERT IGNORE INTO `giamgia` (`ma_giam_gia`, `ma_code`, `gia_tri_giam`, `loai_hinh_giam_gia`, `so_luong`, `don_hang_toi_thieu`, `ngay_bat_dau`, `ngay_ket_thuc`) VALUES (4, 'TORANO100K', 100000.0, 'GIA_TRI', 30, 800000.0, '2026-01-01 00:00:00', '2026-12-31 23:59:59');
INSERT IGNORE INTO `giamgia` (`ma_giam_gia`, `ma_code`, `gia_tri_giam`, `loai_hinh_giam_gia`, `so_luong`, `don_hang_toi_thieu`, `ngay_bat_dau`, `ngay_ket_thuc`) VALUES (5, 'TORANO20K', 20000.0, 'GIA_TRI', 100, 300000.0, '2026-01-01 00:00:00', '2026-12-31 23:59:59');
INSERT IGNORE INTO `giamgia` (`ma_giam_gia`, `ma_code`, `gia_tri_giam`, `loai_hinh_giam_gia`, `so_luong`, `don_hang_toi_thieu`, `ngay_bat_dau`, `ngay_ket_thuc`) VALUES (6, 'TORANO30PT', 30.0, 'PHAN_TRAM', 20, 500000.0, '2026-01-01 00:00:00', '2026-12-31 23:59:59');
INSERT IGNORE INTO `giamgia` (`ma_giam_gia`, `ma_code`, `gia_tri_giam`, `loai_hinh_giam_gia`, `so_luong`, `don_hang_toi_thieu`, `ngay_bat_dau`, `ngay_ket_thuc`) VALUES (7, 'TORANOGIAMGIA50', 50.0, 'PHAN_TRAM', 1, 600000.0, '2026-01-01 00:00:00', '2026-12-31 23:59:59');
INSERT IGNORE INTO `giamgia` (`ma_giam_gia`, `ma_code`, `gia_tri_giam`, `loai_hinh_giam_gia`, `so_luong`, `don_hang_toi_thieu`, `ngay_bat_dau`, `ngay_ket_thuc`) VALUES (8, 'TORANO2027', 20000.0, 'GIA_TRI', 100, 200000.0, '2027-01-01 00:00:00', '2027-12-31 23:59:59');
INSERT IGNORE INTO `giamgia` (`ma_giam_gia`, `ma_code`, `gia_tri_giam`, `loai_hinh_giam_gia`, `so_luong`, `don_hang_toi_thieu`, `ngay_bat_dau`, `ngay_ket_thuc`) VALUES (9, 'TORANOHETHAN', 20000.0, 'GIA_TRI', 100, 200000.0, '2026-01-01 00:00:00', '2026-10-31 23:59:59');

INSERT IGNORE INTO `khuyenmai` (`ma_khuyen_mai`, `ten_khuyen_mai`, `ngay_bat_dau`, `ngay_ket_thuc`) VALUES (1, 'SIÊU SALE MÙA HÈ - GIẢM 20% TOÀN BỘ POLO & SƠ MI', '2026-05-01 00:00:00', '2026-12-31 23:59:59');
INSERT IGNORE INTO `khuyenmai` (`ma_khuyen_mai`, `ten_khuyen_mai`, `ngay_bat_dau`, `ngay_ket_thuc`) VALUES (2, 'ƯU ĐÃI QUẦN ÂU & KHAKI CÔNG SỞ - GIẢM 15%', '2026-06-01 00:00:00', '2026-12-31 23:59:59');

INSERT IGNORE INTO `chitietkhuyenmai` (`id`, `sale`, `ma_khuyen_mai`, `ma_san_pham`) VALUES (1, 20.0, 1, 1);
INSERT IGNORE INTO `chitietkhuyenmai` (`id`, `sale`, `ma_khuyen_mai`, `ma_san_pham`) VALUES (2, 20.0, 1, 2);
INSERT IGNORE INTO `chitietkhuyenmai` (`id`, `sale`, `ma_khuyen_mai`, `ma_san_pham`) VALUES (3, 20.0, 1, 3);
INSERT IGNORE INTO `chitietkhuyenmai` (`id`, `sale`, `ma_khuyen_mai`, `ma_san_pham`) VALUES (4, 20.0, 1, 4);
INSERT IGNORE INTO `chitietkhuyenmai` (`id`, `sale`, `ma_khuyen_mai`, `ma_san_pham`) VALUES (5, 20.0, 1, 5);
INSERT IGNORE INTO `chitietkhuyenmai` (`id`, `sale`, `ma_khuyen_mai`, `ma_san_pham`) VALUES (6, 15.0, 2, 6);
INSERT IGNORE INTO `chitietkhuyenmai` (`id`, `sale`, `ma_khuyen_mai`, `ma_san_pham`) VALUES (7, 15.0, 2, 7);
INSERT IGNORE INTO `chitietkhuyenmai` (`id`, `sale`, `ma_khuyen_mai`, `ma_san_pham`) VALUES (8, 15.0, 2, 8);
INSERT IGNORE INTO `chitietkhuyenmai` (`id`, `sale`, `ma_khuyen_mai`, `ma_san_pham`) VALUES (9, 15.0, 2, 9);
INSERT IGNORE INTO `chitietkhuyenmai` (`id`, `sale`, `ma_khuyen_mai`, `ma_san_pham`) VALUES (10, 15.0, 2, 10);

-- 9. GIỎ HÀNG MẪU CHO KHÁCH HÀNG
INSERT IGNORE INTO `giohang` (`ma_gio_hang`, `tong_tien`, `ma_khach_hang`) VALUES (1, 1077000.0, 1);
INSERT IGNORE INTO `giohang` (`ma_gio_hang`, `tong_tien`, `ma_khach_hang`) VALUES (2, 450000.0, 2);
INSERT IGNORE INTO `giohang` (`ma_gio_hang`, `tong_tien`, `ma_khach_hang`) VALUES (3, 850000.0, 3);
INSERT IGNORE INTO `giohang` (`ma_gio_hang`, `tong_tien`, `ma_khach_hang`) VALUES (4, 380000.0, 4);
INSERT IGNORE INTO `giohang` (`ma_gio_hang`, `tong_tien`, `ma_khach_hang`) VALUES (5, 550000.0, 5);
INSERT IGNORE INTO `giohang` (`ma_gio_hang`, `tong_tien`, `ma_khach_hang`) VALUES (6, 420000.0, 6);

INSERT IGNORE INTO `chitietgiohang` (`id`, `so_luong_mua`, `chi_tiet_san_pham_id`, `ma_gio_hang`) VALUES (1, 2, 1, 1);
INSERT IGNORE INTO `chitietgiohang` (`id`, `so_luong_mua`, `chi_tiet_san_pham_id`, `ma_gio_hang`) VALUES (2, 1, 15, 1);
INSERT IGNORE INTO `chitietgiohang` (`id`, `so_luong_mua`, `chi_tiet_san_pham_id`, `ma_gio_hang`) VALUES (3, 1, 22, 2);
INSERT IGNORE INTO `chitietgiohang` (`id`, `so_luong_mua`, `chi_tiet_san_pham_id`, `ma_gio_hang`) VALUES (4, 2, 35, 3);
INSERT IGNORE INTO `chitietgiohang` (`id`, `so_luong_mua`, `chi_tiet_san_pham_id`, `ma_gio_hang`) VALUES (5, 1, 50, 4);
INSERT IGNORE INTO `chitietgiohang` (`id`, `so_luong_mua`, `chi_tiet_san_pham_id`, `ma_gio_hang`) VALUES (6, 1, 68, 5);
INSERT IGNORE INTO `chitietgiohang` (`id`, `so_luong_mua`, `chi_tiet_san_pham_id`, `ma_gio_hang`) VALUES (7, 1, 85, 6);

-- 10. ĐƠN HÀNG THỰC TẾ & CHI TIẾT ĐƠN HÀNG (25 ĐƠN HÀNG ĐỦ TRẠNG THÁI)
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (1, 'Giao giờ hành chính', '2026-10-12 09:15:20', 1198000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 1, NULL, 1, 1, 1, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (1, 359000.00, 2, 1, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (2, 450000.00, 1, 15, 1);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (2, 'Giao lên lễ tân', '2026-10-14 14:22:10', 545000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 3, 1, 2, 2, 2, 2);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (3, 550000.00, 1, 20, 2);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (3, 'Gọi trước khi giao', '2026-10-17 11:05:45', 1198000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 5, 2, 3, 1, 3, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (4, 399000.00, 2, 30, 3);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (5, 420000.00, 1, 45, 3);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (4, 'Đóng gói cẩn thận', '2026-10-19 16:40:00', 375000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 6, NULL, 4, 2, 1, 3);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (6, 350000.00, 1, 55, 4);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (5, 'Giao buổi sáng', '2026-10-22 08:30:15', 897000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 7, 3, 5, 1, 2, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (7, 299000.00, 3, 65, 5);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (6, 'Khách nhận tại nhà', '2026-10-25 10:18:22', 1180000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 8, NULL, 6, 2, 4, 2);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (8, 650000.00, 1, 75, 6);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (9, 480000.00, 1, 80, 6);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (7, 'Giao tầng 5', '2026-10-27 15:55:30', 840000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 2, 1, 1, 1, 1, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (10, 450000.00, 2, 90, 7);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (8, 'Kiểm tra hàng trước khi nhận', '2026-10-29 19:20:10', 550000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 4, NULL, 2, 2, 3, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (11, 520000.00, 1, 105, 8);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (9, 'Hàng dễ xước', '2026-10-31 13:45:00', 705000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 5, 2, 3, 1, 2, 3);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (12, 380000.00, 1, 115, 9);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (13, 350000.00, 1, 120, 9);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (10, 'Để trước cửa nếu vắng nhà', '2026-11-01 09:10:00', 1028000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 6, NULL, 4, 2, 1, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (14, 499000.00, 2, 130, 10);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (11, 'Đơn quà tặng', '2026-11-02 11:35:18', 650000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 7, 6, 5, 1, 4, 2);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (15, 750000.00, 1, 140, 11);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (12, 'Giao trong tuần', '2026-11-03 14:50:40', 900000.00, 'HOAN_THANH', 'DA_THANH_TOAN', 8, NULL, 6, 2, 2, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (16, 420000.00, 1, 150, 12);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (17, 450000.00, 1, 160, 12);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (13, 'Đang vận chuyển từ kho HN', '2026-11-04 10:05:00', 748200.00, 'DANG_GIAO', 'DA_THANH_TOAN', 1, 1, 1, 1, 2, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (18, 399000.00, 2, 170, 13);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (14, 'Shipper thu hộ COD', '2026-11-05 16:15:30', 580000.00, 'DANG_GIAO', 'CHUA_THANH_TOAN', 3, NULL, 2, 2, 1, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (19, 550000.00, 1, 180, 14);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (15, 'Giao hỏa tốc trong ngày', '2026-11-06 08:45:12', 990000.00, 'DANG_GIAO', 'DA_THANH_TOAN', 5, 3, 3, 1, 3, 2);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (20, 620000.00, 1, 190, 15);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (21, 350000.00, 1, 195, 15);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (16, 'Giao giờ hành chính', '2026-11-06 17:30:00', 475000.00, 'DANG_GIAO', 'CHUA_THANH_TOAN', 6, NULL, 4, 2, 1, 3);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (22, 450000.00, 1, 210, 16);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (17, 'Giao trước 17h', '2026-11-07 10:20:45', 680000.00, 'DANG_GIAO', 'DA_THANH_TOAN', 7, 2, 5, 1, 2, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (23, 350000.00, 2, 220, 17);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (18, 'Đang đóng gói tại kho', '2026-11-07 15:10:00', 960000.00, 'DANG_XU_LY', 'DA_THANH_TOAN', 8, NULL, 6, 2, 3, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (24, 480000.00, 1, 230, 18);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (25, 450000.00, 1, 235, 18);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (19, 'Chờ in phiếu gửi', '2026-11-08 09:00:15', 1040000.00, 'DANG_XU_LY', 'DA_THANH_TOAN', 2, 1, 1, 1, 4, 2);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (26, 550000.00, 2, 250, 19);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (20, 'Khách đặt qua web', '2026-11-08 14:40:20', 429000.00, 'CHO_XAC_NHAN', 'CHUA_THANH_TOAN', 3, NULL, 2, NULL, 1, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (27, 399000.00, 1, 260, 20);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (21, 'Cần gọi xác nhận size', '2026-11-09 08:25:30', 930000.00, 'CHO_XAC_NHAN', 'CHUA_THANH_TOAN', 5, NULL, 3, NULL, 1, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (28, 450000.00, 2, 270, 21);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (22, 'Đơn mới đặt chiều nay', '2026-11-09 16:50:10', 515000.00, 'CHO_XAC_NHAN', 'CHUA_THANH_TOAN', 6, 3, 4, NULL, 1, 3);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (29, 520000.00, 1, 285, 22);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (23, 'Đơn mới phát sinh sáng nay', '2026-11-10 10:15:00', 800000.00, 'CHO_XAC_NHAN', 'CHUA_THANH_TOAN', 7, NULL, 5, NULL, 1, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (30, 350000.00, 1, 300, 23);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (31, 420000.00, 1, 305, 23);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (24, 'Khách đổi ý không lấy nữa', '2026-11-11 11:20:00', 480000.00, 'DA_HUY', 'CHUA_THANH_TOAN', 8, NULL, 6, 1, 1, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (32, 450000.00, 1, 320, 24);
INSERT IGNORE INTO `donhang` (`ma_don_hang`, `ghi_chu`, `ngay_lap`, `thanh_tien`, `trang_thai`, `trang_thai_thanh_toan`, `ma_dia_chi`, `ma_giam_gia`, `ma_khach_hang`, `ma_nhan_vien`, `ma_phuong_thuc_thanh_toan`, `ma_phuong_thuc_van_chuyen`) VALUES (25, 'Hết size quần khách yêu cầu - đã hoàn tiền', '2026-11-12 15:30:00', 940000.00, 'DA_HUY', 'HOAN_TIEN', 1, 2, 1, 2, 3, 1);
INSERT IGNORE INTO `chitietdonhang` (`id`, `gia_ban`, `so_luong`, `chi_tiet_san_pham_id`, `ma_don_hang`) VALUES (33, 480000.00, 2, 340, 25);

