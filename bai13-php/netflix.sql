-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 30, 2026 at 01:58 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `netflix`
--

-- --------------------------------------------------------

--
-- Table structure for table `dao_dien`
--

CREATE TABLE `dao_dien` (
  `id` int NOT NULL,
  `ho_ten` varchar(100) DEFAULT NULL,
  `ngay_sinh` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dao_dien`
--

INSERT INTO `dao_dien` (`id`, `ho_ten`, `ngay_sinh`) VALUES
(1, 'Nguyễn Thị Nhung', '2024-07-17'),
(2, 'Nguyễn Thị Dung', '2006-06-12'),
(3, 'Trần Thị Yến Nhi', '2006-06-23'),
(4, 'vu cong anh', '2006-02-03'),
(5, 'trân kieu duyen', '2008-02-03');

-- --------------------------------------------------------

--
-- Table structure for table `dien_vien`
--

CREATE TABLE `dien_vien` (
  `id` int NOT NULL,
  `ho_ten` varchar(100) DEFAULT NULL,
  `ngay_sinh` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dien_vien`
--

INSERT INTO `dien_vien` (`id`, `ho_ten`, `ngay_sinh`) VALUES
(1, 'Nguyễn Thị Nhung', '2006-07-17'),
(2, 'Nguyễn Thị Dung', '2006-06-12'),
(3, 'Trần Thị Yến Nhi', '2006-06-23');

-- --------------------------------------------------------

--
-- Table structure for table `nguoidung`
--

CREATE TABLE `nguoidung` (
  `id` int NOT NULL,
  `Ten_dang_nhap` varchar(30) NOT NULL,
  `Mat_khau` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `Ho_ten` varchar(50) NOT NULL,
  `NGAY_SINH` date NOT NULL,
  `So_dien_thoai` varchar(10) NOT NULL,
  `Gioi_tinh` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `nguoidung`
--

INSERT INTO `nguoidung` (`id`, `Ten_dang_nhap`, `Mat_khau`, `email`, `Ho_ten`, `NGAY_SINH`, `So_dien_thoai`, `Gioi_tinh`) VALUES
(12, 'dung', '234', 'dung@gmail.com', 'nguyen thi dung', '2006-03-02', '0398765431', 1),
(13, 'nhung', '123', 'nhung@gmail.com', 'nguyễn thị nhung', '2006-12-07', '0398765132', 0),
(16, 'hunhdg', '123', 'nahinhi171@gmail.com', 'vu cong anh', '2026-11-09', '0385784956', 1);

-- --------------------------------------------------------

--
-- Table structure for table `phim`
--

CREATE TABLE `phim` (
  `id` int NOT NULL,
  `ten_phim` varchar(255) DEFAULT NULL,
  `quoc_gia` varchar(100) DEFAULT NULL,
  `dao_dien_id` int DEFAULT NULL,
  `nam` year DEFAULT NULL,
  `do_tuoi` int DEFAULT NULL,
  `mo_ta` varchar(255) DEFAULT NULL,
  `trailer` varchar(255) DEFAULT NULL,
  `poster` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `phim`
--

INSERT INTO `phim` (`id`, `ten_phim`, `quoc_gia`, `dao_dien_id`, `nam`, `do_tuoi`, `mo_ta`, `trailer`, `poster`) VALUES
(29, 'Doremon', 'Nhật Bản', 2, '2026', 12, 'd', 'https://www.youtube.com/embed/ghjF37V1cW0', 'upload/doremon.jpg'),
(30, 'bố già ', 'việt nam', 3, '2026', 10, '5', 'https://www.youtube.com/embed/jluSu8Rw6YE', 'upload/BỐ GIÀ.jpg'),
(32, 'shin-cậu bé bút chì', 'Nhật Bản', 3, '2026', 10, 'hoạt hình trẻ em', 'https://www.youtube.com/embed/unbiTMy7WAY', 'upload/Shin - Cậu Bé Bút Chì-hoathinh.jpg'),
(33, 'công chúa ori', 'hán quốc', 5, '2026', 10, NULL, 'https://www.youtube.com/embed/Bh5c9cgEWiw', 'upload/CÔNG CHÚA ORI.jpg'),
(35, 'yêu em', 'hán quốc', 1, '2026', 10, NULL, 'https://www.youtube.com/embed/Fp3T1mxpyqI', 'upload/Yêu Em.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `phim_dien_vien`
--

CREATE TABLE `phim_dien_vien` (
  `id` int NOT NULL,
  `phim_id` int DEFAULT NULL,
  `dien_vien_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phim_the_loai`
--

CREATE TABLE `phim_the_loai` (
  `id` int NOT NULL,
  `phim_id` int DEFAULT NULL,
  `the_loai_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `phim_the_loai`
--

INSERT INTO `phim_the_loai` (`id`, `phim_id`, `the_loai_id`) VALUES
(25, 29, 1),
(26, 30, 3),
(28, 32, 1),
(29, 33, 1),
(31, 35, 3);

-- --------------------------------------------------------

--
-- Table structure for table `the_loai`
--

CREATE TABLE `the_loai` (
  `id` int NOT NULL,
  `ten_the_loai` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `the_loai`
--

INSERT INTO `the_loai` (`id`, `ten_the_loai`) VALUES
(1, 'Hành động'),
(3, 'Tình cảm'),
(4, 'kịch'),
(6, 'Hành động'),
(7, 'kinh dị'),
(8, ' khoa học viễn tưởng');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dao_dien`
--
ALTER TABLE `dao_dien`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dien_vien`
--
ALTER TABLE `dien_vien`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `phim`
--
ALTER TABLE `phim`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dao_dien_id` (`dao_dien_id`);

--
-- Indexes for table `phim_dien_vien`
--
ALTER TABLE `phim_dien_vien`
  ADD PRIMARY KEY (`id`),
  ADD KEY `phim_id` (`phim_id`),
  ADD KEY `dien_vien_id` (`dien_vien_id`);

--
-- Indexes for table `phim_the_loai`
--
ALTER TABLE `phim_the_loai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `phim_id` (`phim_id`),
  ADD KEY `the_loai_id` (`the_loai_id`);

--
-- Indexes for table `the_loai`
--
ALTER TABLE `the_loai`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dao_dien`
--
ALTER TABLE `dao_dien`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `dien_vien`
--
ALTER TABLE `dien_vien`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `nguoidung`
--
ALTER TABLE `nguoidung`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `phim`
--
ALTER TABLE `phim`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `phim_dien_vien`
--
ALTER TABLE `phim_dien_vien`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `phim_the_loai`
--
ALTER TABLE `phim_the_loai`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `the_loai`
--
ALTER TABLE `the_loai`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `phim`
--
ALTER TABLE `phim`
  ADD CONSTRAINT `phim_ibfk_1` FOREIGN KEY (`dao_dien_id`) REFERENCES `dao_dien` (`id`);

--
-- Constraints for table `phim_dien_vien`
--
ALTER TABLE `phim_dien_vien`
  ADD CONSTRAINT `phim_dien_vien_ibfk_1` FOREIGN KEY (`phim_id`) REFERENCES `phim` (`id`),
  ADD CONSTRAINT `phim_dien_vien_ibfk_2` FOREIGN KEY (`dien_vien_id`) REFERENCES `dien_vien` (`id`);

--
-- Constraints for table `phim_the_loai`
--
ALTER TABLE `phim_the_loai`
  ADD CONSTRAINT `phim_the_loai_ibfk_1` FOREIGN KEY (`phim_id`) REFERENCES `phim` (`id`),
  ADD CONSTRAINT `phim_the_loai_ibfk_2` FOREIGN KEY (`the_loai_id`) REFERENCES `the_loai` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
