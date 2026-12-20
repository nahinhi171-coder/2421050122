-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 10, 2026 lúc 05:21 PM
-- Phiên bản máy phục vụ: 10.4.18-MariaDB
-- Phiên bản PHP: 7.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `quan_ly_diem_sv`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `diem`
--

CREATE TABLE `diem` (
  `id` int(11) NOT NULL,
  `sinh_vien_id` int(11) NOT NULL,
  `lop_hoc_phan_id` int(11) NOT NULL,
  `diem_cc` decimal(4,2) DEFAULT NULL CHECK (`diem_cc` between 0 and 10),
  `diem_gk` decimal(4,2) DEFAULT NULL CHECK (`diem_gk` between 0 and 10),
  `diem_ck` decimal(4,2) DEFAULT NULL CHECK (`diem_ck` between 0 and 10),
  `diem_tong_ket` decimal(4,2) DEFAULT NULL,
  `diem_chu` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `diem`
--

INSERT INTO `diem` (`id`, `sinh_vien_id`, `lop_hoc_phan_id`, `diem_cc`, `diem_gk`, `diem_ck`, `diem_tong_ket`, `diem_chu`) VALUES
(1, 1, 1, '10.00', '7.40', '8.00', '8.00', 'B+'),
(2, 2, 1, '8.00', '6.00', '5.00', '5.60', 'C'),
(3, 3, 1, '6.50', '3.20', '3.00', '3.40', 'F'),
(4, 4, 1, '9.00', '7.70', '7.50', '7.70', 'B'),
(5, 5, 1, '6.00', '4.70', '2.50', '3.50', 'F'),
(6, 6, 1, '5.50', '4.80', '3.50', '4.10', 'D'),
(7, 7, 1, '8.00', '6.40', '4.50', '5.40', 'D+'),
(8, 8, 1, '8.00', '5.80', '4.50', '5.20', 'D+'),
(9, 9, 1, '9.00', '7.60', '6.50', '7.10', 'B'),
(10, 10, 1, '6.50', '5.30', '5.00', '5.20', 'D+'),
(11, 11, 1, '8.00', '6.50', '6.50', '6.70', 'C+'),
(12, 12, 1, '10.00', '8.70', '7.50', '8.10', 'B+'),
(13, 1, 2, '10.00', '8.40', '9.50', '9.20', 'A'),
(14, 2, 2, '7.00', '5.00', '4.00', '4.60', 'D'),
(15, 3, 2, '6.50', '4.10', '3.50', '4.00', 'D'),
(16, 4, 2, '10.00', '7.00', '7.00', '7.30', 'B'),
(17, 5, 2, '5.00', '2.90', '5.50', '4.70', 'D'),
(18, 6, 2, '7.00', '4.00', '5.00', '4.90', 'D'),
(19, 7, 2, '7.00', '5.30', '7.00', '6.50', 'C+'),
(20, 8, 2, '8.50', '6.20', '5.00', '5.70', 'C'),
(21, 9, 2, '7.00', '6.60', '7.50', '7.20', 'B'),
(22, 10, 2, '6.50', '3.10', '4.00', '4.00', 'D'),
(23, 11, 2, '7.50', '5.60', '7.00', '6.60', 'C+'),
(24, 12, 2, '10.00', '8.90', '9.00', '9.10', 'A'),
(25, 1, 3, '10.00', '9.40', '9.00', '9.20', 'A'),
(26, 2, 3, '7.50', '6.20', '6.00', '6.20', 'C'),
(27, 3, 3, '5.50', '5.60', '5.00', '5.20', 'D+'),
(28, 4, 3, '10.00', '9.10', '7.50', '8.20', 'B+'),
(29, 5, 3, '5.00', '4.00', '3.50', '3.80', 'F'),
(30, 6, 3, '6.50', '4.80', '3.00', '3.90', 'F'),
(31, 7, 3, '8.00', '6.40', '5.00', '5.70', 'C'),
(32, 8, 3, '7.50', '5.20', '6.00', '5.90', 'C'),
(33, 9, 3, '7.50', '6.20', '7.50', '7.10', 'B'),
(34, 10, 3, '6.50', '3.00', '4.00', '4.00', 'D'),
(35, 11, 3, '7.50', '4.90', '5.50', '5.50', 'C'),
(36, 12, 3, '10.00', '9.60', '8.00', '8.70', 'A'),
(37, 1, 4, '10.00', '8.00', '7.50', '7.90', 'B'),
(38, 2, 4, '8.50', '5.80', '5.00', '5.60', 'C'),
(39, 3, 4, '5.50', '5.50', '5.50', '5.50', 'C'),
(40, 4, 4, '9.50', '8.80', '7.50', '8.10', 'B+'),
(41, 5, 4, '7.00', '5.90', '4.00', '4.90', 'D'),
(42, 6, 4, '6.00', '3.60', '3.50', '3.80', 'F'),
(43, 7, 4, '7.50', '5.90', '5.50', '5.80', 'C'),
(44, 8, 4, '8.00', '5.60', '6.00', '6.10', 'C'),
(45, 9, 4, '8.00', '6.10', '7.00', '6.80', 'C+'),
(46, 10, 4, '6.00', '6.30', '5.00', '5.50', 'C'),
(47, 11, 4, '8.50', '5.50', '7.00', '6.70', 'C+'),
(48, 12, 4, '10.00', '8.70', '8.00', '8.40', 'B+'),
(49, 1, 5, '10.00', '9.60', '9.50', '9.60', 'A'),
(50, 2, 5, '7.00', '5.70', '6.50', '6.30', 'C'),
(51, 3, 5, '7.00', '4.90', '4.50', '4.90', 'D'),
(52, 4, 5, '10.00', '9.10', '9.00', '9.10', 'A'),
(53, 5, 5, '5.50', '3.10', '4.50', '4.20', 'D'),
(54, 6, 5, '6.00', '5.90', '3.50', '4.50', 'D'),
(55, 7, 5, '7.50', '6.90', '7.50', '7.30', 'B'),
(56, 8, 5, '9.00', '6.50', '4.50', '5.60', 'C'),
(57, 9, 5, '8.50', '5.70', '8.00', '7.40', 'B'),
(58, 10, 5, '6.50', '5.60', '5.50', '5.60', 'C'),
(59, 11, 5, '7.50', '6.20', '6.50', '6.50', 'C+'),
(60, 12, 5, '9.50', '9.20', '8.50', '8.80', 'A'),
(61, 1, 6, '9.00', '7.30', '6.00', '6.70', 'C+'),
(62, 2, 6, '8.00', '5.50', '6.00', '6.10', 'C'),
(63, 3, 6, '6.50', '5.10', '5.00', '5.20', 'D+'),
(64, 4, 6, '9.00', '9.30', '6.00', '7.30', 'B'),
(65, 5, 6, '6.00', '4.30', '5.00', '4.90', 'D'),
(66, 6, 6, '5.50', '5.30', '5.50', '5.40', 'D+'),
(67, 7, 6, '8.00', '5.20', '5.50', '5.70', 'C'),
(68, 8, 6, '8.00', '7.10', '4.00', '5.30', 'D+'),
(69, 9, 6, '8.50', '5.90', '5.50', '5.90', 'C'),
(70, 10, 6, '6.00', '3.40', '2.50', '3.10', 'F'),
(71, 11, 6, '8.00', '6.90', '6.00', '6.50', 'C+'),
(72, 12, 6, '9.00', '7.20', '8.50', '8.20', 'B+'),
(73, 1, 7, '10.00', '7.10', NULL, NULL, NULL),
(74, 2, 7, '7.50', '6.50', NULL, NULL, NULL),
(75, 3, 7, '5.50', '4.70', NULL, NULL, NULL),
(76, 4, 7, '9.00', '7.80', NULL, NULL, NULL),
(77, 5, 7, '6.50', '3.50', NULL, NULL, NULL),
(78, 6, 7, '6.00', '4.70', NULL, NULL, NULL),
(79, 7, 7, '7.50', '6.50', NULL, NULL, NULL),
(80, 8, 7, '8.00', '6.30', NULL, NULL, NULL),
(81, 9, 7, '8.00', '5.20', NULL, NULL, NULL),
(82, 10, 7, '6.50', '3.90', NULL, NULL, NULL),
(83, 11, 7, '8.50', '5.10', NULL, NULL, NULL),
(84, 12, 7, '9.00', '8.00', NULL, NULL, NULL),
(85, 13, 8, '8.00', '6.20', '4.50', '5.40', 'D+'),
(86, 14, 8, '8.00', '7.80', '7.00', '7.30', 'B'),
(87, 15, 8, '7.50', '5.50', '7.00', '6.60', 'C+'),
(88, 16, 8, '9.00', '7.00', '9.50', '8.70', 'A'),
(89, 17, 8, '8.00', '6.10', '5.50', '5.90', 'C'),
(90, 18, 8, '8.00', '5.30', '6.00', '6.00', 'C'),
(91, 19, 8, '7.50', '5.60', '6.00', '6.00', 'C'),
(92, 20, 8, '9.50', '7.20', '9.50', '8.80', 'A'),
(93, 21, 8, '8.50', '7.40', '5.00', '6.10', 'C'),
(94, 22, 8, '7.50', '5.60', '7.50', '6.90', 'C+'),
(95, 23, 8, '6.50', '3.90', '4.50', '4.50', 'D'),
(96, 24, 8, '8.00', '5.50', '6.50', '6.40', 'C'),
(97, 13, 9, '8.50', '6.90', '5.50', '6.20', 'C'),
(98, 14, 9, '9.00', '9.20', '6.00', '7.30', 'B'),
(99, 15, 9, '10.00', '8.30', '7.50', '8.00', 'B+'),
(100, 16, 9, '9.50', '7.60', '7.50', '7.70', 'B'),
(101, 17, 9, '8.50', '6.70', '5.50', '6.20', 'C'),
(102, 18, 9, '9.00', '5.80', '8.00', '7.40', 'B'),
(103, 19, 9, '9.00', '7.50', '7.00', '7.40', 'B'),
(104, 20, 9, '10.00', '8.30', '8.00', '8.30', 'B+'),
(105, 21, 9, '8.00', '7.20', '8.50', '8.10', 'B+'),
(106, 22, 9, '9.00', '6.30', '7.00', '7.00', 'B'),
(107, 23, 9, '6.50', '4.60', '3.00', '3.80', 'F'),
(108, 24, 9, '7.00', '5.10', '7.00', '6.40', 'C'),
(109, 13, 10, '8.50', '4.80', '6.00', '5.90', 'C'),
(110, 14, 10, '9.50', '7.40', '8.50', '8.30', 'B+'),
(111, 15, 10, '8.00', '6.20', '7.00', '6.90', 'C+'),
(112, 16, 10, '10.00', '9.50', '6.50', '7.80', 'B'),
(113, 17, 10, '7.50', '5.80', '5.50', '5.80', 'C'),
(114, 18, 10, '8.50', '7.00', '4.50', '5.70', 'C'),
(115, 19, 10, '7.50', '7.00', '5.50', '6.20', 'C'),
(116, 20, 10, '9.50', '9.40', '7.50', '8.30', 'B+'),
(117, 21, 10, '7.50', '6.90', '5.50', '6.10', 'C'),
(118, 22, 10, '7.50', '5.00', '5.00', '5.30', 'D+'),
(119, 23, 10, '7.00', '6.00', '6.00', '6.10', 'C'),
(120, 24, 10, '8.50', '5.70', '5.50', '5.90', 'C'),
(121, 13, 11, '6.00', '5.10', '4.00', '4.50', 'D'),
(122, 14, 11, '9.50', '7.00', '5.50', '6.40', 'C'),
(123, 15, 11, '7.00', '7.30', '5.50', '6.20', 'C'),
(124, 16, 11, '10.00', '7.30', '7.50', '7.70', 'B'),
(125, 17, 11, '8.00', '4.20', '4.00', '4.50', 'D'),
(126, 18, 11, '8.50', '6.80', '4.00', '5.30', 'D+'),
(127, 19, 11, '8.00', '6.00', '4.50', '5.30', 'D+'),
(128, 20, 11, '8.50', '7.30', '6.00', '6.60', 'C+'),
(129, 21, 11, '7.50', '5.70', '4.50', '5.20', 'D+'),
(130, 22, 11, '8.00', '5.00', '4.50', '5.00', 'D+'),
(131, 23, 11, '5.00', '3.50', '5.00', '4.60', 'D'),
(132, 24, 11, '7.50', '5.40', '4.50', '5.10', 'D+'),
(133, 13, 12, '7.00', '6.40', '6.50', '6.50', 'C+'),
(134, 14, 12, '9.00', '7.50', '5.50', '6.50', 'C+'),
(135, 15, 12, '8.50', '7.30', '7.00', '7.20', 'B'),
(136, 16, 12, '9.00', '6.80', '8.00', '7.70', 'B'),
(137, 17, 12, '6.50', '5.50', '5.00', '5.30', 'D+'),
(138, 18, 12, '7.50', '5.90', '6.50', '6.40', 'C'),
(139, 19, 12, '8.50', '4.80', '4.00', '4.70', 'D'),
(140, 20, 12, '9.50', '9.20', '9.00', '9.10', 'A'),
(141, 21, 12, '7.50', '6.10', '7.00', '6.80', 'C+'),
(142, 22, 12, '7.00', '5.20', '6.00', '5.90', 'C'),
(143, 23, 12, '6.50', '5.50', '3.50', '4.40', 'D'),
(144, 24, 12, '6.50', '4.60', '5.00', '5.00', 'D+'),
(145, 13, 13, '7.00', '5.40', '6.50', '6.20', 'C'),
(146, 14, 13, '9.00', '7.10', '5.50', '6.30', 'C'),
(147, 15, 13, '7.50', '5.70', '6.50', '6.40', 'C'),
(148, 16, 13, '9.00', '7.00', '7.50', '7.50', 'B'),
(149, 17, 13, '7.50', '6.90', '7.00', '7.00', 'B'),
(150, 18, 13, '8.00', '5.80', '5.50', '5.80', 'C'),
(151, 19, 13, '7.50', '4.90', '6.50', '6.10', 'C'),
(152, 20, 13, '9.50', '9.50', '7.50', '8.30', 'B+'),
(153, 21, 13, '7.50', '5.60', '8.00', '7.20', 'B'),
(154, 22, 13, '7.00', '4.90', '4.50', '4.90', 'D'),
(155, 23, 13, '6.50', '4.60', '3.00', '3.80', 'F'),
(156, 24, 13, '8.00', '5.30', '7.00', '6.60', 'C+'),
(157, 13, 14, NULL, NULL, NULL, NULL, NULL),
(158, 14, 14, NULL, NULL, NULL, NULL, NULL),
(159, 15, 14, NULL, NULL, NULL, NULL, NULL),
(160, 16, 14, NULL, NULL, NULL, NULL, NULL),
(161, 17, 14, NULL, NULL, NULL, NULL, NULL),
(162, 18, 14, NULL, NULL, NULL, NULL, NULL),
(163, 19, 14, NULL, NULL, NULL, NULL, NULL),
(164, 20, 14, NULL, NULL, NULL, NULL, NULL),
(165, 21, 14, NULL, NULL, NULL, NULL, NULL),
(166, 22, 14, NULL, NULL, NULL, NULL, NULL),
(167, 23, 14, NULL, NULL, NULL, NULL, NULL),
(168, 24, 14, NULL, NULL, NULL, NULL, NULL),
(169, 25, 15, '7.00', '5.40', '5.00', '5.30', 'D+'),
(170, 26, 15, '10.00', '7.40', '7.50', '7.70', 'B'),
(171, 27, 15, '8.50', '6.10', '6.00', '6.30', 'C'),
(172, 28, 15, '6.50', '3.40', '3.50', '3.80', 'F'),
(173, 29, 15, '8.00', '6.30', '5.50', '6.00', 'C'),
(174, 30, 15, '7.00', '5.10', '4.00', '4.60', 'D'),
(175, 31, 15, '7.50', '6.80', '5.00', '5.80', 'C'),
(176, 32, 15, '10.00', '8.20', '5.50', '6.80', 'C+'),
(177, 33, 15, '7.50', '5.30', '6.50', '6.20', 'C'),
(178, 34, 15, '10.00', '8.00', '7.00', '7.60', 'B'),
(179, 25, 16, '8.00', '6.30', '6.50', '6.60', 'C+'),
(180, 26, 16, '10.00', '7.70', '9.00', '8.70', 'A'),
(181, 27, 16, '8.50', '7.50', '7.50', '7.60', 'B'),
(182, 28, 16, '6.50', '4.70', '3.00', '3.90', 'F'),
(183, 29, 16, '9.00', '8.20', '7.50', '7.90', 'B'),
(184, 30, 16, '6.00', '4.40', '6.00', '5.50', 'C'),
(185, 31, 16, '9.50', '6.60', '6.50', '6.80', 'C+'),
(186, 32, 16, '9.50', '6.80', '8.50', '8.10', 'B+'),
(187, 33, 16, '7.50', '4.90', '4.00', '4.60', 'D'),
(188, 34, 16, '10.00', '7.60', '9.00', '8.70', 'A'),
(189, 25, 17, '7.00', '5.90', '5.50', '5.80', 'C'),
(190, 26, 17, '10.00', '8.00', '7.50', '7.90', 'B'),
(191, 27, 17, '10.00', '6.30', '5.50', '6.20', 'C'),
(192, 28, 17, '6.00', '5.20', '5.50', '5.50', 'C'),
(193, 29, 17, '8.00', '6.10', '6.50', '6.50', 'C+'),
(194, 30, 17, '6.50', '6.20', '3.50', '4.60', 'D'),
(195, 31, 17, '8.00', '6.80', '6.50', '6.70', 'C+'),
(196, 32, 17, '10.00', '7.40', '8.00', '8.00', 'B+'),
(197, 33, 17, '8.00', '6.00', '4.50', '5.30', 'D+'),
(198, 34, 17, '10.00', '8.80', '7.00', '7.80', 'B'),
(199, 25, 18, '8.50', '7.10', '7.00', '7.20', 'B'),
(200, 26, 18, '10.00', '9.50', '9.00', '9.30', 'A'),
(201, 27, 18, '9.50', '9.10', '6.00', '7.30', 'B'),
(202, 28, 18, '6.00', '5.20', '3.00', '4.00', 'D'),
(203, 29, 18, '9.00', '7.60', '8.00', '8.00', 'B+'),
(204, 30, 18, '8.00', '6.00', '4.50', '5.30', 'D+'),
(205, 31, 18, '9.50', '8.80', '8.50', '8.70', 'A'),
(206, 32, 18, '10.00', '6.80', '7.00', '7.20', 'B'),
(207, 33, 18, '8.00', '5.30', '6.50', '6.30', 'C'),
(208, 34, 18, '10.00', '9.20', '9.00', '9.20', 'A'),
(209, 25, 19, '7.00', '7.20', NULL, NULL, NULL),
(210, 26, 19, '10.00', '8.70', NULL, NULL, NULL),
(211, 27, 19, '10.00', '7.00', NULL, NULL, NULL),
(212, 28, 19, '6.50', '4.50', NULL, NULL, NULL),
(213, 29, 19, '8.00', '7.00', NULL, NULL, NULL),
(214, 30, 19, '7.50', '7.00', NULL, NULL, NULL),
(215, 31, 19, '9.50', '7.80', NULL, NULL, NULL),
(216, 32, 19, '9.50', '8.50', NULL, NULL, NULL),
(217, 33, 19, '9.00', '5.90', NULL, NULL, NULL),
(218, 34, 19, '10.00', '9.20', NULL, NULL, NULL),
(219, 35, 20, '10.00', '7.70', '8.50', '8.40', 'B+'),
(220, 36, 20, '8.50', '7.10', '6.00', '6.60', 'C+'),
(221, 37, 20, '7.50', '7.30', '5.00', '5.90', 'C'),
(222, 38, 20, '7.00', '6.50', '6.00', '6.30', 'C'),
(223, 39, 20, '9.50', '8.60', '8.50', '8.60', 'A'),
(224, 40, 20, '9.50', '8.20', '8.00', '8.20', 'B+'),
(225, 41, 20, '7.50', '5.50', '6.00', '6.00', 'C'),
(226, 42, 20, '9.50', '9.80', '10.00', '9.90', 'A'),
(227, 43, 20, '9.00', '7.70', '8.00', '8.00', 'B+'),
(228, 44, 20, '10.00', '9.40', '8.00', '8.60', 'A'),
(229, 35, 21, '9.50', '7.90', '6.00', '6.90', 'C+'),
(230, 36, 21, '7.50', '6.00', '6.50', '6.50', 'C+'),
(231, 37, 21, '7.50', '5.80', '6.00', '6.10', 'C'),
(232, 38, 21, '6.50', '5.50', '5.00', '5.30', 'D+'),
(233, 39, 21, '9.50', '8.20', '6.00', '7.00', 'B'),
(234, 40, 21, '8.00', '7.50', '5.50', '6.40', 'C'),
(235, 41, 21, '5.50', '4.90', '4.50', '4.70', 'D'),
(236, 42, 21, '9.50', '8.20', '8.00', '8.20', 'B+'),
(237, 43, 21, '7.00', '4.30', '5.50', '5.30', 'D+'),
(238, 44, 21, '9.50', '7.40', '7.50', '7.70', 'B'),
(239, 35, 22, '9.50', '7.50', '9.00', '8.60', 'A'),
(240, 36, 22, '7.50', '5.70', '5.50', '5.80', 'C'),
(241, 37, 22, '8.50', '5.80', '6.00', '6.20', 'C'),
(242, 38, 22, '7.50', '4.60', '3.50', '4.20', 'D'),
(243, 39, 22, '8.50', '7.40', '6.00', '6.70', 'C+'),
(244, 40, 22, '8.50', '7.90', '8.50', '8.30', 'B+'),
(245, 41, 22, '6.00', '4.50', '5.00', '5.00', 'D+'),
(246, 42, 22, '10.00', '8.80', '7.00', '7.80', 'B'),
(247, 43, 22, '7.00', '6.00', '5.50', '5.80', 'C'),
(248, 44, 22, '10.00', '9.30', '9.00', '9.20', 'A'),
(249, 35, 23, '9.50', '6.70', '8.50', '8.10', 'B+'),
(250, 36, 23, '7.00', '5.60', '6.00', '6.00', 'C'),
(251, 37, 23, '8.50', '5.90', '5.00', '5.60', 'C'),
(252, 38, 23, '7.00', '5.80', '4.50', '5.10', 'D+'),
(253, 39, 23, '9.00', '6.60', '6.50', '6.80', 'C+'),
(254, 40, 23, '9.50', '8.00', '9.00', '8.80', 'A'),
(255, 41, 23, '6.00', '6.40', '6.50', '6.40', 'C'),
(256, 42, 23, '9.50', '7.50', '10.00', '9.20', 'A'),
(257, 43, 23, '8.50', '5.70', '5.50', '5.90', 'C'),
(258, 44, 23, '10.00', '8.90', '10.00', '9.70', 'A'),
(259, 35, 24, NULL, NULL, NULL, NULL, NULL),
(260, 36, 24, NULL, NULL, NULL, NULL, NULL),
(261, 37, 24, NULL, NULL, NULL, NULL, NULL),
(262, 38, 24, NULL, NULL, NULL, NULL, NULL),
(263, 39, 24, NULL, NULL, NULL, NULL, NULL),
(264, 40, 24, NULL, NULL, NULL, NULL, NULL),
(265, 41, 24, NULL, NULL, NULL, NULL, NULL),
(266, 42, 24, NULL, NULL, NULL, NULL, NULL),
(267, 43, 24, NULL, NULL, NULL, NULL, NULL),
(268, 44, 24, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giang_vien`
--

CREATE TABLE `giang_vien` (
  `id` int(11) NOT NULL,
  `ma_gv` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ho_ten` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gioi_tinh` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `so_dien_thoai` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `khoa_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `giang_vien`
--

INSERT INTO `giang_vien` (`id`, `ma_gv`, `ho_ten`, `gioi_tinh`, `email`, `so_dien_thoai`, `khoa_id`) VALUES
(1, 'GV001', 'Nguyễn Văn Hùng', 'Nam', 'gv001@truong.edu.vn', '0951917246', 1),
(2, 'GV002', 'Trần Thị Mai', 'Nữ', 'gv002@truong.edu.vn', '0986402014', 1),
(3, 'GV003', 'Lê Quang Minh', 'Nam', 'gv003@truong.edu.vn', '0943294034', 1),
(4, 'GV004', 'Phạm Thu Hà', 'Nữ', 'gv004@truong.edu.vn', '0936313566', 2),
(5, 'GV005', 'Hoàng Đức Thắng', 'Nam', 'gv005@truong.edu.vn', '0955510732', 2),
(6, 'GV006', 'Vũ Thị Lan', 'Nữ', 'gv006@truong.edu.vn', '0913344760', 3),
(7, 'GV007', 'Đặng Minh Tuấn', 'Nam', 'gv007@truong.edu.vn', '0933700675', 3),
(8, 'GV008', 'Bùi Thị Hương', 'Nữ', 'gv008@truong.edu.vn', '0991418707', 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoc_ky`
--

CREATE TABLE `hoc_ky` (
  `id` int(11) NOT NULL,
  `ten_hoc_ky` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nam_hoc` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `hoc_ky`
--

INSERT INTO `hoc_ky` (`id`, `ten_hoc_ky`, `nam_hoc`) VALUES
(1, 'Học kỳ 1', '2024-2025'),
(2, 'Học kỳ 2', '2024-2025'),
(3, 'Học kỳ 1', '2025-2026');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khoa`
--

CREATE TABLE `khoa` (
  `id` int(11) NOT NULL,
  `ma_khoa` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ten_khoa` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `khoa`
--

INSERT INTO `khoa` (`id`, `ma_khoa`, `ten_khoa`) VALUES
(1, 'CNTT', 'Công nghệ thông tin'),
(2, 'KT', 'Kinh tế'),
(3, 'DDT', 'Điện - Điện tử');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lop`
--

CREATE TABLE `lop` (
  `id` int(11) NOT NULL,
  `ma_lop` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ten_lop` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `khoa_id` int(11) NOT NULL,
  `khoa_hoc` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lop`
--

INSERT INTO `lop` (`id`, `ma_lop`, `ten_lop`, `khoa_id`, `khoa_hoc`) VALUES
(1, 'DHCNTT17A', 'Đại học CNTT 17A', 1, '2023-2027'),
(2, 'DHCNTT17B', 'Đại học CNTT 17B', 1, '2023-2027'),
(3, 'DHKT17A', 'Đại học Kế toán 17A', 2, '2023-2027'),
(4, 'DHDT17A', 'Đại học Điện tử 17A', 3, '2023-2027');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lop_hoc_phan`
--

CREATE TABLE `lop_hoc_phan` (
  `id` int(11) NOT NULL,
  `ma_lhp` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mon_hoc_id` int(11) NOT NULL,
  `giang_vien_id` int(11) NOT NULL,
  `hoc_ky_id` int(11) NOT NULL,
  `ghi_chu` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lop_hoc_phan`
--

INSERT INTO `lop_hoc_phan` (`id`, `ma_lhp`, `mon_hoc_id`, `giang_vien_id`, `hoc_ky_id`, `ghi_chu`) VALUES
(1, 'TCC.01-HK1', 1, 3, 1, 'Lớp DHCNTT17A'),
(2, 'TRH.01-HK1', 2, 8, 1, 'Lớp DHCNTT17A'),
(3, 'LTC.01-HK1', 4, 1, 1, 'Lớp DHCNTT17A'),
(4, 'CTDL.01-HK2', 5, 2, 2, 'Lớp DHCNTT17A'),
(5, 'CSDL.01-HK2', 6, 1, 2, 'Lớp DHCNTT17A'),
(6, 'TA1.01-HK2', 3, 4, 2, 'Lớp DHCNTT17A'),
(7, 'LTW.01-HK3', 7, 1, 3, 'Lớp DHCNTT17A'),
(8, 'TCC.02-HK1', 1, 3, 1, 'Lớp DHCNTT17B'),
(9, 'TRH.02-HK1', 2, 8, 1, 'Lớp DHCNTT17B'),
(10, 'LTC.02-HK1', 4, 2, 1, 'Lớp DHCNTT17B'),
(11, 'CTDL.02-HK2', 5, 2, 2, 'Lớp DHCNTT17B'),
(12, 'CSDL.02-HK2', 6, 3, 2, 'Lớp DHCNTT17B'),
(13, 'TA1.02-HK2', 3, 4, 2, 'Lớp DHCNTT17B'),
(14, 'LTW.02-HK3', 7, 1, 3, 'Lớp DHCNTT17B'),
(15, 'TCC.03-HK1', 1, 3, 1, 'Lớp DHKT17A'),
(16, 'TRH.03-HK1', 2, 8, 1, 'Lớp DHKT17A'),
(17, 'NLKT.01-HK2', 8, 4, 2, 'Lớp DHKT17A'),
(18, 'KTVM.01-HK2', 9, 5, 2, 'Lớp DHKT17A'),
(19, 'TA1.03-HK3', 3, 4, 3, 'Lớp DHKT17A'),
(20, 'TCC.04-HK1', 1, 7, 1, 'Lớp DHDT17A'),
(21, 'TRH.04-HK1', 2, 8, 1, 'Lớp DHDT17A'),
(22, 'MD.01-HK2', 10, 6, 2, 'Lớp DHDT17A'),
(23, 'LTC.03-HK2', 4, 7, 2, 'Lớp DHDT17A'),
(24, 'TA1.04-HK3', 3, 4, 3, 'Lớp DHDT17A');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mon_hoc`
--

CREATE TABLE `mon_hoc` (
  `id` int(11) NOT NULL,
  `ma_mon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ten_mon` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `so_tin_chi` int(11) NOT NULL DEFAULT 3 CHECK (`so_tin_chi` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `mon_hoc`
--

INSERT INTO `mon_hoc` (`id`, `ma_mon`, `ten_mon`, `so_tin_chi`) VALUES
(1, 'TCC', 'Toán cao cấp', 3),
(2, 'TRH', 'Triết học Mác - Lênin', 3),
(3, 'TA1', 'Tiếng Anh 1', 3),
(4, 'LTC', 'Lập trình C', 3),
(5, 'CTDL', 'Cấu trúc dữ liệu và giải thuật', 3),
(6, 'CSDL', 'Cơ sở dữ liệu', 3),
(7, 'LTW', 'Phát triển ứng dụng web', 3),
(8, 'NLKT', 'Nguyên lý kế toán', 3),
(9, 'KTVM', 'Kinh tế vi mô', 2),
(10, 'MD', 'Mạch điện', 3);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sinh_vien`
--

CREATE TABLE `sinh_vien` (
  `id` int(11) NOT NULL,
  `ma_sv` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ho_ten` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `gioi_tinh` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `so_dien_thoai` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dia_chi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sinh_vien`
--

INSERT INTO `sinh_vien` (`id`, `ma_sv`, `ho_ten`, `ngay_sinh`, `gioi_tinh`, `email`, `so_dien_thoai`, `dia_chi`, `lop_id`) VALUES
(1, '23010001', 'Nguyễn Hồng Linh', '2005-10-27', 'Nữ', '23010001@sv.truong.edu.vn', '0812920545', 'Ninh Bình', 1),
(2, '23010002', 'Huỳnh Quang Long', '2005-05-05', 'Nam', '23010002@sv.truong.edu.vn', '0729883907', 'Hà Nội', 1),
(3, '23010003', 'Nguyễn Minh Yến', '2005-10-17', 'Nữ', '23010003@sv.truong.edu.vn', '0376063265', 'Hải Dương', 1),
(4, '23010004', 'Phạm Phương Nhung', '2005-07-09', 'Nữ', '23010004@sv.truong.edu.vn', '0389515242', 'Vĩnh Phúc', 1),
(5, '23010005', 'Huỳnh Thành Long', '2005-12-09', 'Nam', '23010005@sv.truong.edu.vn', '0944624713', 'Hưng Yên', 1),
(6, '23010006', 'Hồ Thanh Huyền', '2005-06-03', 'Nữ', '23010006@sv.truong.edu.vn', '0384520120', 'Vĩnh Phúc', 1),
(7, '23010007', 'Ngô Văn Dũng', '2005-11-21', 'Nam', '23010007@sv.truong.edu.vn', '0812587407', 'Hưng Yên', 1),
(8, '23010008', 'Ngô Gia Hiếu', '2005-09-19', 'Nam', '23010008@sv.truong.edu.vn', '0780782244', 'Hà Nội', 1),
(9, '23010009', 'Nguyễn Thu Giang', '2005-03-15', 'Nữ', '23010009@sv.truong.edu.vn', '0311291996', 'Hà Nội', 1),
(10, '23010010', 'Phan Minh Huyền', '2005-12-15', 'Nữ', '23010010@sv.truong.edu.vn', '0388933211', 'Bắc Ninh', 1),
(11, '23010011', 'Hoàng Thu Hà', '2005-02-14', 'Nữ', '23010011@sv.truong.edu.vn', '0857489600', 'Ninh Bình', 1),
(12, '23010012', 'Phan Hoàng Kiên', '2005-12-26', 'Nam', '23010012@sv.truong.edu.vn', '0835266855', 'Phú Thọ', 1),
(13, '23020001', 'Dương Công Vinh', '2005-03-01', 'Nam', '23020001@sv.truong.edu.vn', '0945490526', 'Ninh Bình', 2),
(14, '23020002', 'Dương Công Long', '2005-08-01', 'Nam', '23020002@sv.truong.edu.vn', '0821732862', 'Hưng Yên', 2),
(15, '23020003', 'Lý Minh Nhung', '2005-03-05', 'Nữ', '23020003@sv.truong.edu.vn', '0725570472', 'Vĩnh Phúc', 2),
(16, '23020004', 'Đỗ Gia Nam', '2005-06-23', 'Nam', '23020004@sv.truong.edu.vn', '0953762717', 'Thanh Hóa', 2),
(17, '23020005', 'Phạm Minh Mai', '2005-01-11', 'Nữ', '23020005@sv.truong.edu.vn', '0322904819', 'Ninh Bình', 2),
(18, '23020006', 'Bùi Hồng Phương', '2005-12-23', 'Nữ', '23020006@sv.truong.edu.vn', '0972035222', 'Hải Phòng', 2),
(19, '23020007', 'Vũ Phương Vân', '2005-12-18', 'Nữ', '23020007@sv.truong.edu.vn', '0320803163', 'Hưng Yên', 2),
(20, '23020008', 'Võ Thanh Hạnh', '2005-11-06', 'Nữ', '23020008@sv.truong.edu.vn', '0850764996', 'Hải Dương', 2),
(21, '23020009', 'Phan Công Việt', '2005-08-05', 'Nam', '23020009@sv.truong.edu.vn', '0732343101', 'Ninh Bình', 2),
(22, '23020010', 'Hoàng Minh Ngân', '2005-08-10', 'Nữ', '23020010@sv.truong.edu.vn', '0969072055', 'Nam Định', 2),
(23, '23020011', 'Võ Khánh Chi', '2005-02-22', 'Nữ', '23020011@sv.truong.edu.vn', '0988809851', 'Hải Phòng', 2),
(24, '23020012', 'Đặng Thị Yến', '2005-04-12', 'Nữ', '23020012@sv.truong.edu.vn', '0741511636', 'Hải Dương', 2),
(25, '23030001', 'Võ Thanh Anh', '2005-11-07', 'Nữ', '23030001@sv.truong.edu.vn', '0836956156', 'Phú Thọ', 3),
(26, '23030002', 'Đặng Khánh Yến', '2005-08-07', 'Nữ', '23030002@sv.truong.edu.vn', '0772875914', 'Ninh Bình', 3),
(27, '23030003', 'Vũ Thị Phương', '2005-01-14', 'Nữ', '23030003@sv.truong.edu.vn', '0730417236', 'Hải Dương', 3),
(28, '23030004', 'Lý Thị Nhung', '2005-07-27', 'Nữ', '23030004@sv.truong.edu.vn', '0377592868', 'Bắc Ninh', 3),
(29, '23030005', 'Nguyễn Hữu Bình', '2005-12-11', 'Nam', '23030005@sv.truong.edu.vn', '0971278759', 'Ninh Bình', 3),
(30, '23030006', 'Hoàng Khánh Yến', '2005-07-12', 'Nữ', '23030006@sv.truong.edu.vn', '0328645424', 'Nghệ An', 3),
(31, '23030007', 'Nguyễn Thị Anh', '2005-12-13', 'Nữ', '23030007@sv.truong.edu.vn', '0855472553', 'Nghệ An', 3),
(32, '23030008', 'Lê Công Trung', '2005-10-19', 'Nam', '23030008@sv.truong.edu.vn', '0354142765', 'Thái Bình', 3),
(33, '23030009', 'Đỗ Hồng Hoa', '2005-05-05', 'Nữ', '23030009@sv.truong.edu.vn', '0746343725', 'Bắc Ninh', 3),
(34, '23030010', 'Nguyễn Khánh Dung', '2005-11-19', 'Nữ', '23030010@sv.truong.edu.vn', '0841857223', 'Thanh Hóa', 3),
(35, '23040001', 'Ngô Quang Vinh', '2005-08-15', 'Nam', '23040001@sv.truong.edu.vn', '0735204327', 'Nghệ An', 4),
(36, '23040002', 'Bùi Hoàng An', '2005-11-17', 'Nam', '23040002@sv.truong.edu.vn', '0940734346', 'Ninh Bình', 4),
(37, '23040003', 'Bùi Phương Huyền', '2005-10-01', 'Nữ', '23040003@sv.truong.edu.vn', '0834939943', 'Ninh Bình', 4),
(38, '23040004', 'Đỗ Thành Huy', '2005-11-27', 'Nam', '23040004@sv.truong.edu.vn', '0885193675', 'Bắc Ninh', 4),
(39, '23040005', 'Lê Đức Thịnh', '2005-12-05', 'Nam', '23040005@sv.truong.edu.vn', '0770782918', 'Thanh Hóa', 4),
(40, '23040006', 'Phan Tuấn Thịnh', '2005-07-14', 'Nam', '23040006@sv.truong.edu.vn', '0384554959', 'Hưng Yên', 4),
(41, '23040007', 'Đặng Gia Long', '2005-02-05', 'Nam', '23040007@sv.truong.edu.vn', '0731690007', 'Nghệ An', 4),
(42, '23040008', 'Lê Hoàng Hải', '2005-10-18', 'Nam', '23040008@sv.truong.edu.vn', '0880944578', 'Ninh Bình', 4),
(43, '23040009', 'Võ Hữu Kiên', '2005-08-06', 'Nam', '23040009@sv.truong.edu.vn', '0372938736', 'Hưng Yên', 4),
(44, '23040010', 'Lý Quang Hiếu', '2005-02-16', 'Nam', '23040010@sv.truong.edu.vn', '0739293743', 'Hải Phòng', 4);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tai_khoan`
--

CREATE TABLE `tai_khoan` (
  `id` int(11) NOT NULL,
  `ten_dang_nhap` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mat_khau` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vai_tro` enum('admin','giang_vien','sinh_vien') COLLATE utf8mb4_unicode_ci NOT NULL,
  `sinh_vien_id` int(11) DEFAULT NULL,
  `giang_vien_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tai_khoan`
--

INSERT INTO `tai_khoan` (`id`, `ten_dang_nhap`, `mat_khau`, `vai_tro`, `sinh_vien_id`, `giang_vien_id`) VALUES
(1, 'admin', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'admin', NULL, NULL),
(2, 'gv001', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'giang_vien', NULL, 1),
(3, 'gv002', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'giang_vien', NULL, 2),
(4, 'gv003', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'giang_vien', NULL, 3),
(5, 'gv004', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'giang_vien', NULL, 4),
(6, 'gv005', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'giang_vien', NULL, 5),
(7, 'gv006', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'giang_vien', NULL, 6),
(8, 'gv007', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'giang_vien', NULL, 7),
(9, 'gv008', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'giang_vien', NULL, 8),
(10, '23010001', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 1, NULL),
(11, '23010002', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 2, NULL),
(12, '23010003', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 3, NULL),
(13, '23010004', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 4, NULL),
(14, '23010005', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 5, NULL),
(15, '23010006', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 6, NULL),
(16, '23010007', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 7, NULL),
(17, '23010008', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 8, NULL),
(18, '23010009', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 9, NULL),
(19, '23010010', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 10, NULL),
(20, '23010011', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 11, NULL),
(21, '23010012', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 12, NULL),
(22, '23020001', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 13, NULL),
(23, '23020002', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 14, NULL),
(24, '23020003', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 15, NULL),
(25, '23020004', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 16, NULL),
(26, '23020005', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 17, NULL),
(27, '23020006', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 18, NULL),
(28, '23020007', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 19, NULL),
(29, '23020008', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 20, NULL),
(30, '23020009', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 21, NULL),
(31, '23020010', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 22, NULL),
(32, '23020011', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 23, NULL),
(33, '23020012', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 24, NULL),
(34, '23030001', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 25, NULL),
(35, '23030002', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 26, NULL),
(36, '23030003', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 27, NULL),
(37, '23030004', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 28, NULL),
(38, '23030005', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 29, NULL),
(39, '23030006', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 30, NULL),
(40, '23030007', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 31, NULL),
(41, '23030008', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 32, NULL),
(42, '23030009', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 33, NULL),
(43, '23030010', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 34, NULL),
(44, '23040001', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 35, NULL),
(45, '23040002', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 36, NULL),
(46, '23040003', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 37, NULL),
(47, '23040004', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 38, NULL),
(48, '23040005', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 39, NULL),
(49, '23040006', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 40, NULL),
(50, '23040007', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 41, NULL),
(51, '23040008', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 42, NULL),
(52, '23040009', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 43, NULL),
(53, '23040010', '$2y$10$sVQQ6A8GX5odEJefPpYU6.TKkc0p8OZXnKLAlqaXJaF6XO5Et8cjK', 'sinh_vien', 44, NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `diem`
--
ALTER TABLE `diem`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sinh_vien_id` (`sinh_vien_id`,`lop_hoc_phan_id`),
  ADD KEY `lop_hoc_phan_id` (`lop_hoc_phan_id`);

--
-- Chỉ mục cho bảng `giang_vien`
--
ALTER TABLE `giang_vien`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_gv` (`ma_gv`),
  ADD KEY `khoa_id` (`khoa_id`);

--
-- Chỉ mục cho bảng `hoc_ky`
--
ALTER TABLE `hoc_ky`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `khoa`
--
ALTER TABLE `khoa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_khoa` (`ma_khoa`);

--
-- Chỉ mục cho bảng `lop`
--
ALTER TABLE `lop`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_lop` (`ma_lop`),
  ADD KEY `khoa_id` (`khoa_id`);

--
-- Chỉ mục cho bảng `lop_hoc_phan`
--
ALTER TABLE `lop_hoc_phan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_lhp` (`ma_lhp`),
  ADD KEY `mon_hoc_id` (`mon_hoc_id`),
  ADD KEY `giang_vien_id` (`giang_vien_id`),
  ADD KEY `hoc_ky_id` (`hoc_ky_id`);

--
-- Chỉ mục cho bảng `mon_hoc`
--
ALTER TABLE `mon_hoc`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_mon` (`ma_mon`);

--
-- Chỉ mục cho bảng `sinh_vien`
--
ALTER TABLE `sinh_vien`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_sv` (`ma_sv`),
  ADD KEY `lop_id` (`lop_id`);

--
-- Chỉ mục cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`),
  ADD KEY `sinh_vien_id` (`sinh_vien_id`),
  ADD KEY `giang_vien_id` (`giang_vien_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `diem`
--
ALTER TABLE `diem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=269;

--
-- AUTO_INCREMENT cho bảng `giang_vien`
--
ALTER TABLE `giang_vien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `hoc_ky`
--
ALTER TABLE `hoc_ky`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `khoa`
--
ALTER TABLE `khoa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `lop`
--
ALTER TABLE `lop`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `lop_hoc_phan`
--
ALTER TABLE `lop_hoc_phan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT cho bảng `mon_hoc`
--
ALTER TABLE `mon_hoc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `sinh_vien`
--
ALTER TABLE `sinh_vien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `diem`
--
ALTER TABLE `diem`
  ADD CONSTRAINT `diem_ibfk_1` FOREIGN KEY (`sinh_vien_id`) REFERENCES `sinh_vien` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `diem_ibfk_2` FOREIGN KEY (`lop_hoc_phan_id`) REFERENCES `lop_hoc_phan` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `giang_vien`
--
ALTER TABLE `giang_vien`
  ADD CONSTRAINT `giang_vien_ibfk_1` FOREIGN KEY (`khoa_id`) REFERENCES `khoa` (`id`);

--
-- Các ràng buộc cho bảng `lop`
--
ALTER TABLE `lop`
  ADD CONSTRAINT `lop_ibfk_1` FOREIGN KEY (`khoa_id`) REFERENCES `khoa` (`id`);

--
-- Các ràng buộc cho bảng `lop_hoc_phan`
--
ALTER TABLE `lop_hoc_phan`
  ADD CONSTRAINT `lop_hoc_phan_ibfk_1` FOREIGN KEY (`mon_hoc_id`) REFERENCES `mon_hoc` (`id`),
  ADD CONSTRAINT `lop_hoc_phan_ibfk_2` FOREIGN KEY (`giang_vien_id`) REFERENCES `giang_vien` (`id`),
  ADD CONSTRAINT `lop_hoc_phan_ibfk_3` FOREIGN KEY (`hoc_ky_id`) REFERENCES `hoc_ky` (`id`);

--
-- Các ràng buộc cho bảng `sinh_vien`
--
ALTER TABLE `sinh_vien`
  ADD CONSTRAINT `sinh_vien_ibfk_1` FOREIGN KEY (`lop_id`) REFERENCES `lop` (`id`);

--
-- Các ràng buộc cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD CONSTRAINT `tai_khoan_ibfk_1` FOREIGN KEY (`sinh_vien_id`) REFERENCES `sinh_vien` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tai_khoan_ibfk_2` FOREIGN KEY (`giang_vien_id`) REFERENCES `giang_vien` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
