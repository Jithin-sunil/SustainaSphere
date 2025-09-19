-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 19, 2025 at 06:50 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sustainasphere`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(50) NOT NULL,
  `admin_email` varchar(50) NOT NULL,
  `admin_password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(2, 'Sooraj', 'sooraj@6282', '6282'),
(5, 'Amrutha', 'amrutha@12345', 'amrutha123');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(8, 'Organic Store'),
(9, 'SuperMarket'),
(10, 'Restaurants'),
(11, 'Cafe');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(200) NOT NULL,
  `complaint_reply` varchar(300) NOT NULL,
  `complaint_content` varchar(400) NOT NULL,
  `user_id` int(11) NOT NULL,
  `complaint_date` varchar(50) NOT NULL,
  `complaint_status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_reply`, `complaint_content`, `user_id`, `complaint_date`, `complaint_status`) VALUES
(1, 'yuyiohi', '', 'jkkrrhj', 0, '', 0),
(2, 'hjkl,', '', 'ghj', 0, '', 0),
(3, 'gfjh', 'yup', 'tgriiir', 3, '', 0),
(4, 'ftghgitr', 'y78y6utyjt', 'u8uyj75j', 4, '', 0),
(5, 'hhuh', '', 'hyh', 3, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(9, 'Thiruvananthapuram'),
(11, 'Pathanamthitta'),
(12, 'Alappuzha'),
(13, 'Kottayam'),
(14, 'idukki'),
(15, 'Kollam'),
(16, 'Thrissur'),
(17, 'Palakkad'),
(18, 'Malappuram'),
(19, 'Kozhikode'),
(20, 'Wayanad'),
(22, 'Kasargod'),
(23, 'Ernakulam'),
(24, 'Kannur');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(200) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `feedback_content`, `user_id`) VALUES
(1, 'ghigjt', 3),
(2, 'jjuju', 0),
(3, 'ikjju66fgh', 4),
(4, 'ghvggv', 3),
(5, 'jkto;yk', 5),
(6, 'ghguhjjjiu', 5),
(7, 'mmmmmmmmmmmm', 8);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_items`
--

CREATE TABLE `tbl_items` (
  `item_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `item_photo` varchar(200) NOT NULL,
  `item_details` varchar(100) NOT NULL,
  `shop_id` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_items`
--

INSERT INTO `tbl_items` (`item_id`, `item_name`, `item_photo`, `item_details`, `shop_id`) VALUES
(2, 'Prajith.P', 'download.jpg', 'ujyrhrt', ''),
(3, 'Sooraj', 'download.jpg', 'gyfhjhjhj', ''),
(5, 'hhgitnj', 'download.jpg', 'nnngbun', ''),
(6, 'gijt9gjrigj', 'download.jpg', 'gjguiggjug', ''),
(7, 'rtgrgy', 'download.jpg', 'tgthy', ''),
(8, 'hhhhh', 'download.jpg', 'grrrr', '1'),
(9, 'cup', 'download.jpg', 'rfgrr', '6'),
(10, 'Straw', 'download.jpg', 'ppppppp', '7');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(60) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(13, 'Harippad', 0),
(14, 'Varkala', 0),
(19, 'kayamkulam', 0),
(20, 'Kochi', 23),
(21, 'kayamkulam', 12),
(22, 'Kuttanad', 12),
(23, 'Varkala', 9),
(24, 'Aattingal', 9),
(25, 'ochira', 15),
(26, 'Karunagapalli', 15);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_point`
--

CREATE TABLE `tbl_point` (
  `point_id` int(11) NOT NULL,
  `point_value` int(50) NOT NULL DEFAULT 10,
  `user_id` int(11) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `point_status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_point`
--

INSERT INTO `tbl_point` (`point_id`, `point_value`, `user_id`, `shop_id`, `point_status`) VALUES
(1, 0, 3, 1, 0),
(2, 10, 3, 1, 0),
(3, 10, 3, 1, 0),
(4, 10, 3, 1, 1),
(5, 10, 3, 1, 1),
(6, 10, 3, 1, 1),
(7, 10, 3, 1, 1),
(8, 10, 3, 1, 1),
(9, 10, 3, 1, 1),
(10, 10, 3, 1, 1),
(11, 10, 3, 4, 1),
(12, 10, 3, 4, 1),
(13, 10, 3, 4, 1),
(14, 10, 3, 0, 1),
(15, 10, 3, 0, 1),
(16, 10, 3, 0, 1),
(17, 10, 3, 0, 1),
(18, 10, 3, 4, 1),
(19, 10, 0, 0, 1),
(20, 10, 0, 0, 1),
(21, 10, 4, 1, 0),
(22, 10, 4, 1, 0),
(23, 10, 4, 0, 0),
(24, 10, 4, 0, 0),
(25, 10, 4, 0, 0),
(26, 10, 4, 0, 0),
(27, 10, 4, 0, 0),
(28, 10, 4, 1, 0),
(29, 10, 4, 1, 0),
(30, 10, 4, 0, 0),
(31, 10, 4, 0, 0),
(32, 10, 4, 0, 0),
(33, 10, 4, 0, 1),
(34, 10, 4, 0, 1),
(35, 10, 4, 1, 1),
(36, 10, 4, 1, 1),
(37, 10, 4, 1, 1),
(38, 10, 4, 1, 1),
(39, 10, 4, 1, 1),
(40, 10, 4, 4, 1),
(41, 10, 4, 4, 1),
(42, 10, 4, 4, 1),
(43, 10, 4, 4, 1),
(44, 10, 0, 0, 1),
(45, 10, 5, 0, 0),
(46, 10, 5, 0, 0),
(47, 10, 5, 0, 0),
(48, 10, 5, 0, 0),
(49, 10, 5, 0, 0),
(50, 10, 5, 0, 0),
(51, 10, 5, 0, 0),
(52, 10, 5, 0, 0),
(53, 10, 5, 3, 0),
(54, 10, 5, 3, 0),
(55, 10, 5, 3, 0),
(56, 10, 5, 3, 0),
(57, 10, 5, 3, 0),
(58, 10, 5, 3, 0),
(59, 10, 5, 3, 0),
(60, 10, 5, 3, 0),
(61, 10, 5, 3, 0),
(62, 10, 5, 6, 1),
(63, 10, 5, 6, 1),
(64, 10, 7, 9, 1),
(65, 10, 7, 9, 1),
(66, 10, 7, 9, 1),
(67, 10, 7, 9, 1),
(68, 10, 8, 6, 0),
(69, 10, 8, 6, 0),
(70, 10, 8, 6, 0),
(71, 10, 8, 6, 0),
(72, 10, 9, 6, 1),
(73, 10, 9, 6, 1),
(74, 10, 9, 6, 1),
(75, 10, 9, 6, 1),
(76, 10, 10, 6, 1),
(77, 10, 10, 6, 1),
(78, 10, 10, 6, 1),
(79, 10, 10, 6, 1),
(80, 10, 10, 6, 1),
(81, 10, 10, 6, 1),
(82, 10, 10, 6, 1),
(83, 10, 8, 9, 0),
(84, 10, 8, 6, 0),
(85, 10, 8, 6, 0),
(86, 10, 8, 6, 0),
(87, 10, 8, 7, 0),
(88, 10, 8, 7, 0),
(89, 10, 8, 6, 0),
(90, 10, 8, 9, 0),
(91, 10, 8, 6, 0),
(92, 10, 8, 10, 0),
(93, 10, 8, 10, 0),
(94, 10, 8, 6, 0),
(95, 10, 8, 6, 0),
(96, 10, 8, 6, 1),
(97, 10, 8, 7, 1),
(98, 10, 8, 7, 1),
(99, 10, 8, 6, 1),
(100, 10, 5, 6, 1),
(101, 10, 5, 6, 1),
(102, 10, 5, 6, 1),
(103, 10, 5, 6, 1),
(104, 10, 5, 6, 1),
(105, 10, 5, 6, 1),
(106, 10, 5, 6, 1),
(107, 10, 5, 6, 1),
(108, 10, 5, 6, 1),
(109, 10, 5, 6, 1),
(110, 10, 5, 6, 1),
(111, 10, 5, 6, 1),
(112, 10, 5, 6, 1),
(113, 10, 5, 6, 1),
(114, 10, 5, 6, 1),
(115, 10, 5, 6, 1),
(116, 10, 5, 6, 1),
(117, 10, 5, 6, 1),
(118, 10, 5, 9, 1),
(119, 10, 5, 9, 1),
(120, 10, 5, 9, 1),
(121, 10, 5, 9, 1),
(122, 10, 5, 9, 1),
(123, 10, 5, 9, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_productrating`
--

CREATE TABLE `tbl_productrating` (
  `productrating_id` int(11) NOT NULL,
  `productrating_count` int(11) NOT NULL,
  `productrating_content` varchar(100) NOT NULL,
  `productrating_datetime` varchar(50) NOT NULL,
  `item_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `productrating_image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_productrating`
--

INSERT INTO `tbl_productrating` (`productrating_id`, `productrating_count`, `productrating_content`, `productrating_datetime`, `item_id`, `user_id`, `productrating_image`) VALUES
(1, 5, 'a', '2025-08-04 15:07:30', 1, 3, ''),
(2, 5, 'sss', '2025-08-05 10:09:58', 4, 0, ''),
(3, 5, 'ss', '2025-08-05 10:11:11', 4, 3, ''),
(4, 0, 'sss', '2025-08-05 10:11:47', 4, 3, ''),
(5, 3, 'sssada', '2025-08-05 12:51:06', 4, 3, ''),
(6, 1, 'sssadaaadaf', '2025-08-05 12:52:13', 4, 3, ''),
(7, 5, 'aaa', '2025-08-05 12:53:13', 4, 3, ''),
(8, 0, 'ut8t', '2025-08-09 10:58:18', 0, 4, ''),
(9, 5, 'y575r7yio', '2025-08-09 11:06:50', 4, 4, ''),
(10, 5, 'kkkkkkkk\n', '2025-08-09 11:07:02', 4, 4, ''),
(11, 5, 'ssssssssssssssssssssss', '2025-08-09 11:07:13', 4, 4, ''),
(12, 5, 'lllllllll', '2025-09-18 12:18:01', 9, 7, ''),
(13, 5, 'lkjiuh', '2025-09-18 12:18:29', 9, 7, ''),
(14, 5, 'lljkhyh', '2025-09-18 14:33:12', 10, 8, ''),
(15, 3, 'ERDGSD', '2025-09-19 22:19:53', 9, 5, '68cd89b156490.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_count` int(11) NOT NULL,
  `rating_content` varchar(100) NOT NULL,
  `rating_datetime` varchar(50) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating_image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_count`, `rating_content`, `rating_datetime`, `shop_id`, `user_id`, `rating_image`) VALUES
(1, 5, 'ok', '2025-08-04 15:26:57', 1, 3, ''),
(2, 5, 'svhfsevf\n', '2025-08-04 15:28:47', 1, 3, ''),
(3, 5, 'okda', '2025-08-04 15:40:05', 1, 3, ''),
(4, 1, 'jhgiuh\n', '2025-08-04 15:49:50', 1, 3, ''),
(5, 0, 'aaa', '2025-08-05 10:11:33', 1, 3, ''),
(6, 4, 'yhrr', '2025-08-09 10:56:41', 1, 4, ''),
(7, 5, 'nnn', '2025-08-09 11:03:14', 1, 4, ''),
(8, 5, 'kkkkkk', '2025-08-09 11:04:52', 1, 4, ''),
(9, 5, 'aaaaaaaa', '2025-08-09 11:05:09', 1, 4, ''),
(10, 5, 'gyguhith', '2025-08-09 11:05:28', 1, 4, ''),
(11, 5, 'erhto5t40y', '2025-08-09 11:05:40', 1, 4, ''),
(12, 5, 'kjfvnjkvh', '2025-09-13 23:27:45', 3, 5, ''),
(13, 5, 'ijjjfirgtj', '2025-09-18 10:50:46', 6, 5, ''),
(14, 5, 'jkrnuknjufhgdnu', '2025-09-18 12:20:53', 6, 8, ''),
(15, 5, 'jkrnuknjufhgdnu', '2025-09-18 12:21:02', 6, 8, ''),
(16, 5, 'nghutrghjgiuyhbbvhrguh', '2025-09-18 12:22:54', 6, 9, ''),
(17, 5, 'nghutrghjgiuyhbbvhrguh', '2025-09-18 12:23:02', 6, 9, ''),
(18, 5, 'nghutrghjgiuyhbbvhrguh', '2025-09-18 12:23:07', 6, 9, ''),
(19, 4, 'jiiiiiiiiiiiiii', '2025-09-18 12:25:39', 6, 10, ''),
(20, 5, 'jiiiiiiiiiiiiii', '2025-09-18 12:25:48', 6, 10, ''),
(21, 5, 'jiiiiiiiiiiiiii', '2025-09-18 12:25:55', 6, 10, ''),
(22, 5, 'jiiiiiiiiiiiiii', '2025-09-18 12:26:00', 6, 10, ''),
(23, 5, 'kkkkkkkkkkkkkkkkkkk', '2025-09-18 12:26:29', 6, 10, ''),
(24, 5, 'jrkfhruigbhjvbuygfv', '2025-09-18 12:44:31', 6, 8, ''),
(25, 5, 'lll', '2025-09-18 13:57:42', 7, 8, ''),
(26, 4, 'Hdoi', '2025-09-19 22:16:18', 6, 5, '68cd88da78360.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_redeem`
--

CREATE TABLE `tbl_redeem` (
  `redeem_id` int(11) NOT NULL,
  `redeem_code` varchar(100) NOT NULL,
  `redeem_date` varchar(100) NOT NULL,
  `redeem_expirydate` varchar(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_redeem`
--

INSERT INTO `tbl_redeem` (`redeem_id`, `redeem_code`, `redeem_date`, `redeem_expirydate`, `user_id`) VALUES
(10, 'RD47221754377459', '2025-08-05', '2025-10-04', 3),
(11, 'RD78581754718063', '2025-08-09', '2025-10-08', 4),
(12, 'RD27571754718074', '2025-08-09', '2025-10-08', 4),
(13, 'RD25851757829279', '2025-09-14', '2025-11-13', 5),
(14, 'RD68291757842647', '2025-09-14', '2025-11-13', 5),
(15, 'RD31561757842753', '2025-09-14', '2025-11-13', 5),
(16, 'RD71001758179643', '2025-09-18', '2025-11-17', 8),
(17, 'RD66831758186151', '2025-09-18', '2025-11-17', 8),
(18, 'RD82671758187655', '2025-09-18', '2025-11-17', 8);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shop`
--

CREATE TABLE `tbl_shop` (
  `shop_id` int(100) NOT NULL,
  `shop_name` varchar(150) NOT NULL,
  `shop_email` varchar(100) NOT NULL,
  `shop_details` varchar(400) NOT NULL,
  `shop_logo` varchar(400) NOT NULL,
  `shop_bio` varchar(150) NOT NULL,
  `category_id` varchar(150) NOT NULL,
  `shop_status` int(11) NOT NULL DEFAULT 0,
  `place_id` varchar(150) NOT NULL,
  `shop_password` varchar(100) NOT NULL,
  `shop_proof` varchar(300) NOT NULL,
  `shop_contact` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_shop`
--

INSERT INTO `tbl_shop` (`shop_id`, `shop_name`, `shop_email`, `shop_details`, `shop_logo`, `shop_bio`, `category_id`, `shop_status`, `place_id`, `shop_password`, `shop_proof`, `shop_contact`) VALUES
(6, 'Abiya', 'abiya123@gmail.com', 'eeeeeeeeeeeeee', 'download.jpg', 'eeeee', '8', 0, '20', 'Abiya@12345', 'download.jpg', ''),
(7, 'One Little Earth', 'one@gmail.com', 'l', 'download.jpg', 'Indian grocery store', '8', 0, '23', 'Onelittle@123', 'download.jpg', '9497594426');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(80) NOT NULL,
  `user_email` varchar(110) NOT NULL,
  `user_contact` varchar(110) NOT NULL,
  `user_address` varchar(300) NOT NULL,
  `place_id` int(11) NOT NULL,
  `user_photo` varchar(700) NOT NULL,
  `user_proof` varchar(700) NOT NULL,
  `user_password` varchar(110) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_contact`, `user_address`, `place_id`, `user_photo`, `user_proof`, `user_password`) VALUES
(1, '0', '0', '987654321', '0', 8, '0', '0', '0'),
(2, '0', '0', '2147483647', '0', 5, '0', '0', '0'),
(3, 'sooraj ', 'soorajsuresh51836@gmail.com', '6282027119', 'vallukappalilthekathil,pullikanakku ', 5, 'download.jpg', 'download.jpg', '123'),
(4, 'Amrutha', 'amrutha@123', '8111869939', 'anizham,pullikanakku po kayamkulam', 5, 'download.jpg', 'download.jpg', '1234'),
(5, 'Sooraj S', 'soorajsuresh8891@gamil.com', '7282027119', 'vallukappalilthekathil,pullikanakku po kayamkulam', 5, 'download.jpg', 'download.jpg', 'Sooraj@321'),
(6, 'Amrutha', 'amrutha111@gmail.com', '8111869939', 'Anizham,kayamkulam', 21, 'download.jpg', 'download.jpg', 'Amrtha@4321'),
(7, 'Abiya', 'abiya1@gmail.com', '9626749087', 'aaaaaaa', 22, 'download.jpg', 'download.jpg', 'Abiya@098'),
(8, 'Prajith', 'prajith@gmail.com', '7648036787', 'ssssss', 23, 'download.jpg', 'download.jpg', 'Prajith@321'),
(9, 'Avani', 'avani@gmail.com', '8976546893', 'dddd', 21, 'download.jpg', 'download.jpg', 'Avani@321'),
(10, 'Farsana', 'sana@gmail.com', '9087654367', 'pp', 26, 'download.jpg', 'download.jpg', 'Farsana@321'),
(11, 'Nandhana', 'nandhu@gmail.com', '7865986534', 'oooooo', 21, 'download.jpg', 'download.jpg', 'nandhana@321');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_items`
--
ALTER TABLE `tbl_items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_point`
--
ALTER TABLE `tbl_point`
  ADD PRIMARY KEY (`point_id`);

--
-- Indexes for table `tbl_productrating`
--
ALTER TABLE `tbl_productrating`
  ADD PRIMARY KEY (`productrating_id`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rating_id`);

--
-- Indexes for table `tbl_redeem`
--
ALTER TABLE `tbl_redeem`
  ADD PRIMARY KEY (`redeem_id`);

--
-- Indexes for table `tbl_shop`
--
ALTER TABLE `tbl_shop`
  ADD PRIMARY KEY (`shop_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_items`
--
ALTER TABLE `tbl_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tbl_point`
--
ALTER TABLE `tbl_point`
  MODIFY `point_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT for table `tbl_productrating`
--
ALTER TABLE `tbl_productrating`
  MODIFY `productrating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tbl_redeem`
--
ALTER TABLE `tbl_redeem`
  MODIFY `redeem_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_shop`
--
ALTER TABLE `tbl_shop`
  MODIFY `shop_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
