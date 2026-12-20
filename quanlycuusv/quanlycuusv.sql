CREATE TABLE IF NOT EXISTS `nguoidung` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ten_dang_nhap` VARCHAR(30) NOT NULL,
    `mat_khau` VARCHAR(30) NOT NULL,
    `email` VARCHAR(30) NOT NULL,
    `ho_ten` VARCHAR(50) NOT NULL,
    `ngay_sinh` DATE NOT NULL,
    `so_dien_thoai` VARCHAR(10) NOT NULL,
    `gioi_tinh` BOOLEAN NOT NULL
);

CREATE TABLE IF NOT EXISTS `the_loai` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ten_the_loai` VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS `sinh_vien` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ho_ten` VARCHAR(100),
    `ngay_sinh` DATE,
    `gioi_tinh` BOOLEAN NOT NULL
);

-- CREATE TABLE IF NOT EXISTS `tac_giai` (
--     `id` INT AUTO_INCREMENT PRIMARY KEY,
--     `ho_ten` VARCHAR(100),
--     `ngay_sinh` DATE,
--     `gioi_tinh` BOOLEAN NOT NULL
-- );

CREATE TABLE IF NOT EXISTS `nganh` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ten_nganh` VARCHAR(255),
    
    `mo_ta` VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS `nganh_the_loai` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nganh_id` INT,
    `the_loai_id` INT
);

CREATE TABLE IF NOT EXISTS `nganh_sanh_vien` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nganh_id` INT,
    `sinh_vien_id` INT
);

-- Dữ liệu mẫu bảng the_loai (bổ sung để khớp với the_loai_id 1, 3 ở dưới)
-- INSERT INTO `the_loai` (`ten_the_loai`) VALUES 
-- ('marketing'),
-- ('ngân hang'),
-- ('giáo viên');

-- Dữ liệu mẫu bảng nhan_vat (bổ sung để khớp với nhan_vat_id 1, 2, 3 ở dưới)
INSERT INTO `sinh_vien` (`ho_ten`, `ngay_sinh`) VALUES 
('nhi', '1910-01-01'),
('nhung', '1880-05-10'),
('dung', '1891-12-07');

-- Dữ liệu mẫu bảng tac_giai (đã bổ sung giá trị gioi_tinh = 0)
-- INSERT INTO `tac_giai` (`ho_ten`, `ngay_sinh`, `gioi_tinh`) VALUES 
-- ('Nguyễn Thị Nhung', '2006-07-17', 0),
-- ('Nguyễn Thị Dung', '2006-06-12', 0),
-- ('Trần Thị Yến Nhi', '2006-06-23', 0);

-- Dữ liệu mẫu bảng sach
INSERT INTO `nganh`  VALUES 
('marketing'),
('ngân hang'),
('giáo viên');

-- Dữ liệu mẫu bảng sach_the_loai



-- Dữ liệu mẫu bảng nguoidung
INSERT INTO `nguoidung` (`ten_dang_nhap`, `mat_khau`, `email`, `ho_ten`, `ngay_sinh`, `so_dien_thoai`, `gioi_tinh`) VALUES
('Nhi', 'acb', 'admin@gmail.com', 'Trần Thị Yến Nhi', '2006-06-23', '0123456789', 1);