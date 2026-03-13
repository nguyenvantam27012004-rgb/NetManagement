DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `maAdmin` char(10) NOT NULL,
  `hoTen` varchar(50) NOT NULL,
  `taiKhoan` varchar(50) NOT NULL,
  `matKhau` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `ngayTao` datetime DEFAULT CURRENT_TIMESTAMP,
  `trangThai` enum('ACTIVE','LOCKED') DEFAULT 'ACTIVE',
  PRIMARY KEY (`maAdmin`),
  UNIQUE KEY `taiKhoan` (`taiKhoan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`maAdmin`, `hoTen`, `taiKhoan`, `matKhau`, `email`, `ngayTao`, `trangThai`) VALUES
('AD001', 'Quản Trị Viên', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@net.com', '2025-11-28 12:35:27', 'ACTIVE'),
('AD2', 'thuy tien', 'ngtien1924', '$2y$12$LtWG6wECSPKTyJCVLcoAMu1yT0GFGNu4obd.n1J9ZbRy/DGwR0mbS', 'ngtien1924@gmail.com', '2025-11-28 12:35:27', 'ACTIVE');

-- --------------------------------------------------------

--
-- Table structure for table `baocao`
--

DROP TABLE IF EXISTS `baocao`;
CREATE TABLE IF NOT EXISTS `baocao` (
  `maBaoCao` char(10) NOT NULL,
  `maAdmin` char(10) DEFAULT NULL,
  `maNV` char(10) DEFAULT NULL,
  `ngayLap` date DEFAULT (curdate()),
  `tuNgay` date NOT NULL,
  `denNgay` date NOT NULL,
  `tongDoanhThu` decimal(12,2) DEFAULT '0.00',
  `tongDichVu` decimal(12,2) DEFAULT '0.00',
  `tongPhien` int DEFAULT '0',
  PRIMARY KEY (`maBaoCao`),
  KEY `maAdmin` (`maAdmin`),
  KEY `maNV` (`maNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cauhinh`
--

DROP TABLE IF EXISTS `cauhinh`;
CREATE TABLE IF NOT EXISTS `cauhinh` (
  `ten` varchar(50) NOT NULL,
  `giaTri` varchar(255) NOT NULL,
  PRIMARY KEY (`ten`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cauhinh`
--

INSERT INTO `cauhinh` (`ten`, `giaTri`) VALUES
('gio_dong_cua', '23:00'),
('gio_mo_cua', '08:00'),
('tich_diem_moi_10k', '6000');

-- --------------------------------------------------------

--
-- Table structure for table `dichvu`
--

DROP TABLE IF EXISTS `dichvu`;
CREATE TABLE IF NOT EXISTS `dichvu` (
  `maDV` char(10) NOT NULL,
  `tenDV` varchar(100) NOT NULL,
  `donGia` decimal(10,2) NOT NULL,
  `soLuongTon` int DEFAULT '0',
  `anhDV` varchar(255) DEFAULT NULL,
  `trangThai` enum('AVAILABLE','LOW_STOCK','OUT_OF_STOCK') DEFAULT 'OUT_OF_STOCK',
  PRIMARY KEY (`maDV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dichvu`
--

INSERT INTO `dichvu` (`maDV`, `tenDV`, `donGia`, `soLuongTon`, `anhDV`, `trangThai`) VALUES
('DV002', 'Milo Dầm Đà Lạt', 30000.00, 6, 'milo.jpg', 'LOW_STOCK'),
('DV003', 'Cà Phê Sữa Đá', 20000.00, 0, 'cafe.jpg', 'OUT_OF_STOCK'),
('DV004', 'Bánh Mì Ốp La', 22000.00, 30, 'banhmi.jpg', 'AVAILABLE'),
('DV005', 'Red Bull', 15000.00, 170, 'redbull.jpg', 'AVAILABLE');

-- --------------------------------------------------------

--
-- Table structure for table `khachhang`
--

DROP TABLE IF EXISTS `khachhang`;
CREATE TABLE IF NOT EXISTS `khachhang` (
  `maKH` char(10) NOT NULL,
  `hoTen` varchar(50) NOT NULL,
  `sdt` char(12) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `matKhau` varchar(255) NOT NULL,
  `ngayDangKy` datetime DEFAULT CURRENT_TIMESTAMP,
  `diemTichLuy` int DEFAULT '0',
  PRIMARY KEY (`maKH`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `khachhang`
--

INSERT INTO `khachhang` (`maKH`, `hoTen`, `sdt`, `email`, `matKhau`, `ngayDangKy`, `diemTichLuy`) VALUES
('KH00001', 'Nguyen Thanh Tien', '0787943168', 'tn942248@gmail.com', '$2y$12$d2tId/jTDR2Eu9CugfkV9O9OIkBOuctNdTouSU8jGsBhwgpu96dZe', '2025-12-03 00:00:00', 0),
('KH00005', 'nguyen thi le', NULL, 'lele@gmail.com', '$2y$12$TNA39Dr/Be7J0y27ThOamOmkQvi1xvlei7fUK9RTFyGReQlZwbCK6', '2025-12-05 00:00:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `khuyenmai`
--

DROP TABLE IF EXISTS `khuyenmai`;
CREATE TABLE IF NOT EXISTS `khuyenmai` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tenKM` varchar(100) NOT NULL,
  `loaiKM` enum('percent','cash') NOT NULL,
  `giaTri` int NOT NULL,
  `dieuKien` int DEFAULT '0',
  `ngayKetThuc` date NOT NULL,
  `trangThai` enum('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
  `ngayTao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `khuyenmai`
--

INSERT INTO `khuyenmai` (`id`, `tenKM`, `loaiKM`, `giaTri`, `dieuKien`, `ngayKetThuc`, `trangThai`, `ngayTao`) VALUES
(3, 'aaaaa', 'percent', 10, 20000, '2025-12-08', 'ACTIVE', '2025-12-07 00:00:00'),
(4, 'bbb', 'cash', 10000, 20000, '2025-12-09', 'ACTIVE', '2025-12-07 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `lichsunaptien`
--

DROP TABLE IF EXISTS `lichsunaptien`;
CREATE TABLE IF NOT EXISTS `lichsunaptien` (
  `id` int NOT NULL AUTO_INCREMENT,
  `maKH` char(10) DEFAULT NULL,
  `soTien` decimal(12,0) NOT NULL,
  `nguoiNhap` varchar(50) DEFAULT NULL,
  `thoiGian` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `maKH` (`maKH`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lichsunhapkho`
--

DROP TABLE IF EXISTS `lichsunhapkho`;
CREATE TABLE IF NOT EXISTS `lichsunhapkho` (
  `id` int NOT NULL AUTO_INCREMENT,
  `maDV` char(10) DEFAULT NULL,
  `soLuongNhap` int NOT NULL,
  `nguoiNhap` varchar(50) DEFAULT NULL,
  `thoiGian` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `maDV` (`maDV`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lichsunhapkho`
--

INSERT INTO `lichsunhapkho` (`id`, `maDV`, `soLuongNhap`, `nguoiNhap`, `thoiGian`) VALUES
(2, 'DV005', 50, '1', '2025-12-07 17:39:43');

-- --------------------------------------------------------

--
-- Table structure for table `lichsusudung`
--

DROP TABLE IF EXISTS `lichsusudung`;
CREATE TABLE IF NOT EXISTS `lichsusudung` (
  `id` int NOT NULL AUTO_INCREMENT,
  `maThe` char(10) DEFAULT NULL,
  `thoiGianBatDau` datetime DEFAULT NULL,
  `thoiGianKetThuc` datetime DEFAULT NULL,
  `phutSuDung` int DEFAULT '0',
  `tienTru` decimal(12,0) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `maThe` (`maThe`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lichsusudung`
--

INSERT INTO `lichsusudung` (`id`, `maThe`, `thoiGianBatDau`, `thoiGianKetThuc`, `phutSuDung`, `tienTru`) VALUES
(1, 'THE002', '2025-12-05 12:26:45', '2025-12-05 12:26:51', 419, 83800),
(2, 'THE002', '2025-12-05 12:26:53', '2025-12-05 12:27:03', 419, 83800),
(3, 'THE001', '2025-12-05 12:26:58', '2025-12-05 12:27:18', 419, 83800),
(4, 'THE002', '2025-12-05 12:27:14', '2025-12-05 12:27:16', 419, 83800);

-- --------------------------------------------------------

--
-- Table structure for table `may`
--

DROP TABLE IF EXISTS `may`;
CREATE TABLE IF NOT EXISTS `may` (
  `maMay` char(10) NOT NULL,
  `tenMay` varchar(100) DEFAULT NULL,
  `loaiMay` enum('SINGLE','COUPLE','RECLINER') DEFAULT 'SINGLE',
  `donGiaPhut` decimal(8,2) NOT NULL DEFAULT '5000.00',
  `trangThai` enum('EMPTY','IN_USE','MAINT') NOT NULL DEFAULT 'EMPTY',
  PRIMARY KEY (`maMay`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `may`
--

INSERT INTO `may` (`maMay`, `tenMay`, `loaiMay`, `donGiaPhut`, `trangThai`) VALUES
('MAY002', 'máy 02', 'COUPLE', 5000.00, 'EMPTY'),
('MAY003', 'máy 03', 'SINGLE', 5000.00, 'MAINT');

-- --------------------------------------------------------

--
-- Table structure for table `naptien`
--

DROP TABLE IF EXISTS `naptien`;
CREATE TABLE IF NOT EXISTS `naptien` (
  `id` int NOT NULL AUTO_INCREMENT,
  `maThe` char(10) DEFAULT NULL,
  `soTienNap` decimal(12,0) NOT NULL,
  `maPTTT` varchar(20) NOT NULL,
  `maNV` char(10) DEFAULT NULL,
  `thoiGianNap` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `maThe` (`maThe`),
  KEY `maPTTT` (`maPTTT`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `naptien`
--

INSERT INTO `naptien` (`id`, `maThe`, `soTienNap`, `maPTTT`, `maNV`, `thoiGianNap`) VALUES
(1, 'THE002', 1000000, 'BANK', '1', '2025-12-05 11:24:30'),
(2, 'THE001', 1000000, 'BANK', '1', '2025-12-05 11:30:33'),
(3, 'THE002', 100000, 'CASH', '1', '2025-12-05 11:31:02'),
(4, 'THE003', 1000000, 'THE', '1', '2025-12-05 23:47:22');

-- --------------------------------------------------------

--
-- Table structure for table `nhanvien`
--

DROP TABLE IF EXISTS `nhanvien`;
CREATE TABLE IF NOT EXISTS `nhanvien` (
  `maNV` char(10) NOT NULL,
  `hoTen` varchar(50) NOT NULL,
  `taiKhoan` varchar(50) NOT NULL,
  `matKhau` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `dangLamViec` tinyint(1) DEFAULT '1',
  `quyenQuanLyMay` tinyint(1) DEFAULT '1',
  `quyenQuanLyDichVu` tinyint(1) DEFAULT '1',
  `quyenThanhToan` tinyint(1) DEFAULT '1',
  `quyenXemBaoCao` tinyint(1) DEFAULT '0',
  `ngayTao` datetime DEFAULT CURRENT_TIMESTAMP,
  `quyenPhienChoi` tinyint(1) NOT NULL DEFAULT '1',
  `quyenTheThanhVien` tinyint(1) NOT NULL DEFAULT '1',
  `quyenQuanLyKhachHang` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`maNV`),
  UNIQUE KEY `taiKhoan` (`taiKhoan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nhanvien`
--

INSERT INTO `nhanvien` (`maNV`, `hoTen`, `taiKhoan`, `matKhau`, `email`, `dangLamViec`, `quyenQuanLyMay`, `quyenQuanLyDichVu`, `quyenThanhToan`, `quyenXemBaoCao`, `ngayTao`, `quyenPhienChoi`, `quyenTheThanhVien`, `quyenQuanLyKhachHang`) VALUES
('NV01', 'Tran Van C', 'nhanvien', '$2y$12$PP/LFjrF96VmK/jscmf0D.Jp.85S2qcGtG8LbDWAhyzFj8iSTQpHC', 'c@gmail.com', 1, 1, 0, 0, 1, '2025-12-03 00:00:00', 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`email`),
  KEY `idx_token` (`token`),
  KEY `idx_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `expires_at`, `created_at`) VALUES
('tn942248@gmail.com', '10aa3587a938420551d866a666bb9505c9f28ed0d6bf71010410e11f398b57c1', '2025-12-03 09:55:39', '2025-12-03 16:40:39');

-- --------------------------------------------------------

--
-- Table structure for table `phienchoi`
--

DROP TABLE IF EXISTS `phienchoi`;
CREATE TABLE IF NOT EXISTS `phienchoi` (
  `maPhien` char(10) NOT NULL,
  `maKH` char(10) DEFAULT NULL,
  `maMay` char(10) DEFAULT NULL,
  `maNV` char(10) DEFAULT NULL,
  `thoiGianBatDau` datetime NOT NULL,
  `thoiGianKetThuc` datetime DEFAULT NULL,
  `soPhutDaChoi` int DEFAULT '0',
  `tienDaTru` decimal(10,2) DEFAULT '0.00',
  `trangThaiPhien` enum('RUNNING','FINISHED') DEFAULT 'RUNNING',
  PRIMARY KEY (`maPhien`),
  KEY `maKH` (`maKH`),
  KEY `maMay` (`maMay`),
  KEY `maNV` (`maNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phuongthucthanhtoan`
--

DROP TABLE IF EXISTS `phuongthucthanhtoan`;
CREATE TABLE IF NOT EXISTS `phuongthucthanhtoan` (
  `maPTTT` varchar(20) NOT NULL,
  `tenPTTT` varchar(100) NOT NULL,
  `moTa` text,
  `trangThai` enum('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
  `thuTu` int DEFAULT '0',
  PRIMARY KEY (`maPTTT`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phuongthucthanhtoan`
--

INSERT INTO `phuongthucthanhtoan` (`maPTTT`, `tenPTTT`, `moTa`, `trangThai`, `thuTu`) VALUES
('ZALO', 'ZaloPay', 'Thanh toán qua ZaloPay', 'ACTIVE', 3),
('MOMO', 'Ví MoMo', 'Quét mã QR MoMo', 'ACTIVE', 2),
('CASH', 'Tiền mặt', 'Thanh toán trực tiếp tại quầy', 'ACTIVE', 1),
('BANK', 'Chuyển khoản ngân hàng', 'Vietcombank: 1234567890 - TÂM TIỀN NET', 'ACTIVE', 4);

-- --------------------------------------------------------

--
-- Table structure for table `qlkhachhang`
--

DROP TABLE IF EXISTS `qlkhachhang`;
CREATE TABLE IF NOT EXISTS `qlkhachhang` (
  `maKH` char(10) NOT NULL,
  `hoTen` varchar(100) NOT NULL,
  `soDienThoai` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `diemTichLuy` int DEFAULT '0',
  `tongNap` decimal(12,0) DEFAULT '0',
  `ngayDangKy` datetime DEFAULT CURRENT_TIMESTAMP,
  `trangThai` enum('ACTIVE','LOCKED') DEFAULT 'ACTIVE',
  PRIMARY KEY (`maKH`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `qlkhachhang`
--

INSERT INTO `qlkhachhang` (`maKH`, `hoTen`, `soDienThoai`, `email`, `diemTichLuy`, `tongNap`, `ngayDangKy`, `trangThai`) VALUES
('KH001', 'Nguyễn Văn An', '0901234567', 'an@gmail.com', 150, 500000, '2025-12-04 15:45:51', 'ACTIVE'),
('KH002', 'Trần Thị Bé', '0912345678', 'be@yahoo.com', 80, 300000, '2025-12-04 15:45:51', 'ACTIVE'),
('KH003', 'Lê Văn Cường', '0934567890', 'cuong@gmail.com', 320, 1200000, '2025-12-04 15:45:51', 'ACTIVE'),
('KH004', 'Phạm Thị Dung', '0987654321', 'dung@gmail.com', 20, 100000, '2025-12-04 15:45:51', 'ACTIVE'),
('KH005', 'Hoàng Văn Em', '0923456789', 'em@gmail.com', 500, 2500000, '2025-12-04 15:45:51', 'ACTIVE');

-- --------------------------------------------------------

--
-- Table structure for table `quatang`
--

DROP TABLE IF EXISTS `quatang`;
CREATE TABLE IF NOT EXISTS `quatang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tenQua` varchar(100) NOT NULL,
  `diemCan` int NOT NULL,
  `soLuongTon` int DEFAULT '999',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quatang`
--

INSERT INTO `quatang` (`id`, `tenQua`, `diemCan`, `soLuongTon`) VALUES
(1, 'Nước ngọt Pepsi', 20, 49),
(2, 'Gói mì xào', 30, 28),
(3, 'Bánh mì thịt nướng', 50, 20),
(4, 'Combo nước + mì', 70, 14),
(21, 'Tai nghe gaming', 800, 2),
(50, 'Nước ngọt Pepsi', 20, 50),
(51, 'Gói mì xào', 30, 30),
(52, 'Bánh mì thịt nướng', 50, 20),
(53, 'Combo nước + mì', 70, 15),
(54, 'Áo thun TÂM TIỀN NET', 200, 5),
(55, 'Chuột gaming', 500, 3),
(56, 'Tai nghe gaming', 800, 2);

-- --------------------------------------------------------

--
-- Table structure for table `thethanhvien`
--

DROP TABLE IF EXISTS `thethanhvien`;
CREATE TABLE IF NOT EXISTS `thethanhvien` (
  `phutConLai` int NOT NULL,
  `giaPhut` int NOT NULL,
  `maThe` char(10) NOT NULL,
  `maKH` char(10) NOT NULL,
  `soDu` decimal(12,2) DEFAULT '0.00',
  `diemTichLuy` int DEFAULT '0',
  `ngayPhatHanh` date DEFAULT (curdate()),
  `tinhThai` enum('ACTIVE','LOCKED') DEFAULT 'ACTIVE',
  `dangChoi` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`maThe`),
  KEY `maKH` (`maKH`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thethanhvien`
--

INSERT INTO `thethanhvien` (`phutConLai`, `giaPhut`, `maThe`, `maKH`, `soDu`, `diemTichLuy`, `ngayPhatHanh`, `tinhThai`, `dangChoi`) VALUES
(0, 0, 'THE001', 'KH00001', 1316200.00, 136, '2025-04-01', 'ACTIVE', 0),
(0, 0, 'THE003', 'KH00005', 1000000.00, 100, '2025-12-05', 'ACTIVE', 0);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `baocao`
--
ALTER TABLE `baocao`
  ADD CONSTRAINT `baocao_ibfk_1` FOREIGN KEY (`maAdmin`) REFERENCES `admin` (`maAdmin`) ON DELETE SET NULL,
  ADD CONSTRAINT `baocao_ibfk_2` FOREIGN KEY (`maNV`) REFERENCES `nhanvien` (`maNV`) ON DELETE SET NULL;

--
-- Constraints for table `lichsunaptien`
--
ALTER TABLE `lichsunaptien`
  ADD CONSTRAINT `lichsunaptien_ibfk_1` FOREIGN KEY (`maKH`) REFERENCES `khachhang` (`maKH`) ON DELETE CASCADE;

--
-- Constraints for table `lichsunhapkho`
--
ALTER TABLE `lichsunhapkho`
  ADD CONSTRAINT `lichsunhapkho_ibfk_1` FOREIGN KEY (`maDV`) REFERENCES `dichvu` (`maDV`) ON DELETE CASCADE;

--
-- Constraints for table `phienchoi`
--
ALTER TABLE `phienchoi`
  ADD CONSTRAINT `phienchoi_ibfk_1` FOREIGN KEY (`maKH`) REFERENCES `khachhang` (`maKH`),
  ADD CONSTRAINT `phienchoi_ibfk_2` FOREIGN KEY (`maMay`) REFERENCES `may` (`maMay`),
  ADD CONSTRAINT `phienchoi_ibfk_3` FOREIGN KEY (`maNV`) REFERENCES `nhanvien` (`maNV`);

--
-- Constraints for table `thethanhvien`
--
ALTER TABLE `thethanhvien`
  ADD CONSTRAINT `thethanhvien_ibfk_1` FOREIGN KEY (`maKH`) REFERENCES `khachhang` (`maKH`) ON DELETE CASCADE;
COMMIT;