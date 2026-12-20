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

-- CREATE TABLE IF NOT EXISTS `the_loai` (
--     `id` INT AUTO_INCREMENT PRIMARY KEY,
--     `ten_the_loai` VARCHAR(255)
-- );

-- CREATE TABLE IF NOT EXISTS `nhan_vat` (
--     `id` INT AUTO_INCREMENT PRIMARY KEY,
--     `ho_ten` VARCHAR(100),
--     `ngay_sinh` DATE,
--     `gioi_tinh` BOOLEAN NOT NULL
-- );

CREATE TABLE IF NOT EXISTS `sinh_vien` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ho_ten` VARCHAR(100),
    `ngay_sinh` DATE,
    `gioi_tinh` BOOLEAN NOT NULL
);

CREATE TABLE IF NOT EXISTS `nganh` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ten_nganh` VARCHAR(255),
    `sinh_vien_id` INT,
    `nam` DATETIME,
    `do_tuoi` INT,
    `mo_ta` VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS `nganh_the_loai` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nganh_id` INT,
    `the_loai_id` INT
);

CREATE TABLE IF NOT EXISTS `nganh_sinh_vien` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nganh_id` INT,
    `nhan_vat_id` INT
);

-- Dữ liệu mẫu bảng the_loai (bổ sung để khớp với the_loai_id 1, 3 ở dưới)
INSERT INTO `the_loai` (`ten_the_loai`) VALUES 
('giáo viên'),
('kĩ sư'),
('bác sĩ ');

-- -- Dữ liệu mẫu bảng nhan_vat (bổ sung để khớp với nhan_vat_id 1, 2, 3 ở dưới)
-- INSERT INTO `nhan_vat` (`ho_ten`, `ngay_sinh`, `gioi_tinh`) VALUES 
-- ('Chí Phèo', '1910-01-01', 1),
-- ('Lão Hạc', '1880-05-10', 1),
-- ('Vito Corleone', '1891-12-07', 1);

-- Dữ liệu mẫu bảng tac_giai (đã bổ sung giá trị gioi_tinh = 0)
INSERT INTO `sinh_vien` (`ho_ten`, `ngay_sinh`, `gioi_tinh`) VALUES 
('Nguyễn Thị Nhung', '2006-07-17', 0),
('Nguyễn Thị Dung', '2006-06-12', 0),
('Trần Thị Yến Nhi', '2006-06-23', 0);

-- Dữ liệu mẫu bảng sach
INSERT INTO `nganh` (`ten_nganh`, `sinh_vien_id`, `nam`, `do_tuoi`) VALUES 
('giáo viên', 1, '2018-01-01 00:00:00', 8),
('kĩ sư', 2, '2026-02-04 00:00:00', 1),
('bác sĩ', 3, '2017-05-06 00:00:00', 9);

-- Dữ liệu mẫu bảng sach_the_loai
INSERT INTO `nganh_the_loai` (`nganh_id`, `the_loai_id`) VALUES 
(1, 1),
(1, 3),
(2, 1),
(2, 3),
(3, 1);

-- -- Dữ liệu mẫu bảng sach_nhan_vat
-- INSERT INTO `sach_nhan_vat` (`sach_id`, `nhan_vat_id`) VALUES 
-- (1, 1),
-- (2, 2),
-- (3, 3);

-- Dữ liệu mẫu bảng nguoidung
INSERT INTO `nguoidung` (`ten_dang_nhap`, `mat_khau`, `email`, `ho_ten`, `ngay_sinh`, `so_dien_thoai`, `gioi_tinh`) VALUES
('Nhi', 'acb', 'admin@gmail.com', 'Trần Thị Yến Nhi', '2006-06-23', '0123456789', 1);