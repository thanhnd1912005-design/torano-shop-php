-- Schema-only reference extracted from the source SQL.
-- No database selection, destructive statements, or seed records are included.
-- Review before applying; this is not a framework migration.

CREATE TABLE IF NOT EXISTS `danhmuc` (
  `ma_danh_muc` bigint NOT NULL AUTO_INCREMENT,
  `ten_danh_muc` varchar(255) NOT NULL,
  PRIMARY KEY (`ma_danh_muc`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `mau` (
  `ma_mau` bigint NOT NULL AUTO_INCREMENT,
  `ten_mau` varchar(255) NOT NULL,
  PRIMARY KEY (`ma_mau`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `kichthuoc` (
  `ma_kich_thuoc` bigint NOT NULL AUTO_INCREMENT,
  `ten_kich_thuoc` varchar(255) NOT NULL,
  PRIMARY KEY (`ma_kich_thuoc`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sanpham` (
  `ma_san_pham` bigint NOT NULL AUTO_INCREMENT,
  `mo_ta` longtext,
  `ten_san_pham` varchar(255) NOT NULL,
  `thuong_hieu` varchar(255) DEFAULT NULL,
  `tinh_trang` enum('DANG_BAN','NGUNG_KINH_DOANH') DEFAULT NULL,
  `ma_danh_muc` bigint NOT NULL,
  PRIMARY KEY (`ma_san_pham`),
  KEY `FK_sanpham_danhmuc` (`ma_danh_muc`),
  CONSTRAINT `FK_sanpham_danhmuc` FOREIGN KEY (`ma_danh_muc`) REFERENCES `danhmuc` (`ma_danh_muc`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hinhanh` (
  `ma_anh` bigint NOT NULL AUTO_INCREMENT,
  `duong_dan` varchar(500) NOT NULL,
  `ten_anh` varchar(255) DEFAULT NULL,
  `ma_san_pham` bigint NOT NULL,
  PRIMARY KEY (`ma_anh`),
  KEY `FK_hinhanh_sanpham` (`ma_san_pham`),
  CONSTRAINT `FK_hinhanh_sanpham` FOREIGN KEY (`ma_san_pham`) REFERENCES `sanpham` (`ma_san_pham`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `chitietsanpham` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `don_gia` decimal(38,2) DEFAULT NULL,
  `so_luong_ton` int DEFAULT NULL,
  `tinh_trang` enum('DANG_BAN','NGUNG_KINH_DOANH') DEFAULT NULL,
  `ma_kich_thuoc` bigint NOT NULL,
  `ma_mau` bigint NOT NULL,
  `ma_san_pham` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_ctsp_kichthuoc` (`ma_kich_thuoc`),
  KEY `FK_ctsp_mau` (`ma_mau`),
  KEY `FK_ctsp_sanpham` (`ma_san_pham`),
  CONSTRAINT `FK_ctsp_kichthuoc` FOREIGN KEY (`ma_kich_thuoc`) REFERENCES `kichthuoc` (`ma_kich_thuoc`),
  CONSTRAINT `FK_ctsp_mau` FOREIGN KEY (`ma_mau`) REFERENCES `mau` (`ma_mau`),
  CONSTRAINT `FK_ctsp_sanpham` FOREIGN KEY (`ma_san_pham`) REFERENCES `sanpham` (`ma_san_pham`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `taikhoan` (
  `ma_tai_khoan` bigint NOT NULL AUTO_INCREMENT,
  `email` varchar(255) DEFAULT NULL,
  `loai_tai_khoan` enum('NGUOI_DUNG','NHAN_VIEN','QUAN_TRI') DEFAULT NULL,
  `mat_khau` varchar(255) NOT NULL,
  PRIMARY KEY (`ma_tai_khoan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nhanvien` (
  `ma_nhan_vien` bigint NOT NULL AUTO_INCREMENT,
  `luong` decimal(38,2) DEFAULT NULL,
  `ten_nhan_vien` varchar(100) DEFAULT NULL,
  `ma_quan_ly` bigint DEFAULT NULL,
  `ma_tai_khoan` bigint DEFAULT NULL,
  PRIMARY KEY (`ma_nhan_vien`),
  KEY `FK_nhanvien_quanly` (`ma_quan_ly`),
  KEY `FK_nhanvien_taikhoan` (`ma_tai_khoan`),
  CONSTRAINT `FK_nhanvien_quanly` FOREIGN KEY (`ma_quan_ly`) REFERENCES `nhanvien` (`ma_nhan_vien`),
  CONSTRAINT `FK_nhanvien_taikhoan` FOREIGN KEY (`ma_tai_khoan`) REFERENCES `taikhoan` (`ma_tai_khoan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `khachhang` (
  `ma_khach_hang` bigint NOT NULL AUTO_INCREMENT,
  `email` varchar(255) DEFAULT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `so_dien_thoai` varchar(255) DEFAULT NULL,
  `ten_khach_hang` varchar(255) DEFAULT NULL,
  `ma_tai_khoan` bigint DEFAULT NULL,
  PRIMARY KEY (`ma_khach_hang`),
  KEY `FK_khachhang_taikhoan` (`ma_tai_khoan`),
  CONSTRAINT `FK_khachhang_taikhoan` FOREIGN KEY (`ma_tai_khoan`) REFERENCES `taikhoan` (`ma_tai_khoan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `diachi` (
  `ma_dia_chi` bigint NOT NULL AUTO_INCREMENT,
  `dia_chi_cu_the` varchar(500) NOT NULL,
  `ma_khach_hang` bigint NOT NULL,
  PRIMARY KEY (`ma_dia_chi`),
  KEY `FK_diachi_khachhang` (`ma_khach_hang`),
  CONSTRAINT `FK_diachi_khachhang` FOREIGN KEY (`ma_khach_hang`) REFERENCES `khachhang` (`ma_khach_hang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `phuongthucthanhtoan` (
  `ma_phuong_thuc_thanh_toan` bigint NOT NULL AUTO_INCREMENT,
  `ten_phuong_thuc_thanh_toan` varchar(255) NOT NULL,
  PRIMARY KEY (`ma_phuong_thuc_thanh_toan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `phuongthucvanchuyen` (
  `ma_phuong_thuc_van_chuyen` bigint NOT NULL AUTO_INCREMENT,
  `phi_van_chuyen` decimal(38,2) NOT NULL,
  `ten_phuong_thuc_van_chuyen` varchar(255) NOT NULL,
  PRIMARY KEY (`ma_phuong_thuc_van_chuyen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `giamgia` (
  `ma_giam_gia` bigint NOT NULL AUTO_INCREMENT,
  `ma_code` varchar(50) DEFAULT NULL,
  `gia_tri_giam` decimal(38,2) DEFAULT NULL,
  `loai_hinh_giam_gia` enum('GIA_TRI','PHAN_TRAM') DEFAULT NULL,
  `so_luong` int DEFAULT 100,
  `don_hang_toi_thieu` decimal(38,2) DEFAULT 0.00,
  `ngay_bat_dau` datetime(6) DEFAULT NULL,
  `ngay_ket_thuc` datetime(6) DEFAULT NULL,
  PRIMARY KEY (`ma_giam_gia`),
  UNIQUE KEY `UK_giamgia_macode` (`ma_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `khuyenmai` (
  `ma_khuyen_mai` bigint NOT NULL AUTO_INCREMENT,
  `ngay_bat_dau` datetime(6) DEFAULT NULL,
  `ngay_ket_thuc` datetime(6) DEFAULT NULL,
  `ten_khuyen_mai` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`ma_khuyen_mai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `chitietkhuyenmai` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `sale` decimal(38,2) DEFAULT NULL,
  `ma_khuyen_mai` bigint NOT NULL,
  `ma_san_pham` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_ctkm_khuyenmai` (`ma_khuyen_mai`),
  KEY `FK_ctkm_sanpham` (`ma_san_pham`),
  CONSTRAINT `FK_ctkm_khuyenmai` FOREIGN KEY (`ma_khuyen_mai`) REFERENCES `khuyenmai` (`ma_khuyen_mai`),
  CONSTRAINT `FK_ctkm_sanpham` FOREIGN KEY (`ma_san_pham`) REFERENCES `sanpham` (`ma_san_pham`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `giohang` (
  `ma_gio_hang` bigint NOT NULL AUTO_INCREMENT,
  `tong_tien` decimal(38,2) NOT NULL,
  `ma_khach_hang` bigint NOT NULL,
  PRIMARY KEY (`ma_gio_hang`),
  KEY `FK_giohang_khachhang` (`ma_khach_hang`),
  CONSTRAINT `FK_giohang_khachhang` FOREIGN KEY (`ma_khach_hang`) REFERENCES `khachhang` (`ma_khach_hang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `chitietgiohang` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `so_luong_mua` int NOT NULL,
  `chi_tiet_san_pham_id` bigint NOT NULL,
  `ma_gio_hang` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_ctgh_ctsp` (`chi_tiet_san_pham_id`),
  KEY `FK_ctgh_giohang` (`ma_gio_hang`),
  CONSTRAINT `FK_ctgh_ctsp` FOREIGN KEY (`chi_tiet_san_pham_id`) REFERENCES `chitietsanpham` (`id`),
  CONSTRAINT `FK_ctgh_giohang` FOREIGN KEY (`ma_gio_hang`) REFERENCES `giohang` (`ma_gio_hang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `donhang` (
  `ma_don_hang` bigint NOT NULL AUTO_INCREMENT,
  `ghi_chu` varchar(255) DEFAULT NULL,
  `ngay_lap` datetime(6) NOT NULL,
  `thanh_tien` decimal(38,2) NOT NULL,
  `trang_thai` enum('CHO_XAC_NHAN','DANG_GIAO','DANG_XU_LY','DA_HUY','HOAN_THANH') DEFAULT NULL,
  `trang_thai_thanh_toan` enum('CHUA_THANH_TOAN','DA_THANH_TOAN','HOAN_TIEN') DEFAULT NULL,
  `ma_dia_chi` bigint NOT NULL,
  `ma_giam_gia` bigint DEFAULT NULL,
  `ma_khach_hang` bigint NOT NULL,
  `ma_nhan_vien` bigint DEFAULT NULL,
  `ma_phuong_thuc_thanh_toan` bigint NOT NULL,
  `ma_phuong_thuc_van_chuyen` bigint NOT NULL,
  PRIMARY KEY (`ma_don_hang`),
  KEY `FK_donhang_diachi` (`ma_dia_chi`),
  KEY `FK_donhang_giamgia` (`ma_giam_gia`),
  KEY `FK_donhang_khachhang` (`ma_khach_hang`),
  KEY `FK_donhang_nhanvien` (`ma_nhan_vien`),
  KEY `FK_donhang_pttt` (`ma_phuong_thuc_thanh_toan`),
  KEY `FK_donhang_ptvc` (`ma_phuong_thuc_van_chuyen`),
  CONSTRAINT `FK_donhang_diachi` FOREIGN KEY (`ma_dia_chi`) REFERENCES `diachi` (`ma_dia_chi`),
  CONSTRAINT `FK_donhang_giamgia` FOREIGN KEY (`ma_giam_gia`) REFERENCES `giamgia` (`ma_giam_gia`),
  CONSTRAINT `FK_donhang_khachhang` FOREIGN KEY (`ma_khach_hang`) REFERENCES `khachhang` (`ma_khach_hang`),
  CONSTRAINT `FK_donhang_nhanvien` FOREIGN KEY (`ma_nhan_vien`) REFERENCES `nhanvien` (`ma_nhan_vien`),
  CONSTRAINT `FK_donhang_pttt` FOREIGN KEY (`ma_phuong_thuc_thanh_toan`) REFERENCES `phuongthucthanhtoan` (`ma_phuong_thuc_thanh_toan`),
  CONSTRAINT `FK_donhang_ptvc` FOREIGN KEY (`ma_phuong_thuc_van_chuyen`) REFERENCES `phuongthucvanchuyen` (`ma_phuong_thuc_van_chuyen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `chitietdonhang` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `gia_ban` decimal(38,2) NOT NULL,
  `so_luong` int NOT NULL,
  `chi_tiet_san_pham_id` bigint NOT NULL,
  `ma_don_hang` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_ctdh_ctsp` (`chi_tiet_san_pham_id`),
  KEY `FK_ctdh_donhang` (`ma_don_hang`),
  CONSTRAINT `FK_ctdh_ctsp` FOREIGN KEY (`chi_tiet_san_pham_id`) REFERENCES `chitietsanpham` (`id`),
  CONSTRAINT `FK_ctdh_donhang` FOREIGN KEY (`ma_don_hang`) REFERENCES `donhang` (`ma_don_hang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

