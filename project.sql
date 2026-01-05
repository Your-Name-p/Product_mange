-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2025 at 06:17 PM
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
-- Database: `project_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `project`
--

CREATE TABLE `project` (
  `name` varchar(200) DEFAULT NULL,
  `username` varchar(200) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `phone_number` int(11) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project`
--

INSERT INTO `project` (`name`, `username`, `email`, `phone_number`, `password`) VALUES
('', '', '', 0, '$2y$10$1YyAZSiDNs/Qip.0g8Xhp.OT/eF3dlzYNhm0TrKAV44S5MzkDyiby'),
('', '', '', 0, '$2y$10$6YUiJy2jO7L0yXZ2tXt2zeDwf7FY/m0HWmIYRH/O4a71VDlgs/xVG'),
('varsha mahesh sharma', 'sa', 'SHARMAABHIK09@GMAIL.COM', 2147483647, '$2y$10$ptv/yUDuN4ZihBB4ThENhOrWwG0e.74vxwgx8KU9sIY4Uy0h4vXGa'),
('varsha mahesh sharma', 'sa', 'SHARMAABHIK09@GMAIL.COM', 2147483647, '$2y$10$h4rzR7L92f2c/llmvX8q8.NFjQpn3ufcN1oSymHVSecBpyWj5tl1a'),
('varsha mahesh sharma', 'sa', 'SHARMAABHIK09@GMAIL.COM', 2147483647, '$2y$10$IKQ9jAamCWY6wWXm25TTW.pc2x4tifSXMpoLsNdA50qEr7AppyJfm'),
('', '', '', 0, '$2y$10$lfLzbAAMGq3yeokveSE0Pu0uzw7mYZa3b3p9QYrUdtYzb3Iy2kgca'),
('priyanshu', 'pri', 'sharmapriyanka48451@gmail.com', 2147483647, '$2y$10$fsmcCJd/2/WUh.5ljewfWukJe1hmQmVxOLsUWkbnihDSDF8q2uCbS'),
('', '', '', 0, '$2y$10$eo1gZKFG2.GACob/AOWXn.6S.DjBke.nF5qaKlD8v.1.iMRWr7fQS'),
('sachi', 'sa', 'sharmapriyanka48451@gmail.com', 2147483647, '$2y$10$Ll.dj1oAzxDY9a6whwQNHOaE8waV7F5fBp8C2WfmxFZ/UjtegMQ.y'),
('sachi', 'um', 'SHARMAABHIK09@GMAIL.COM', 2147483647, '$2y$10$lAjke1RnrxVSx/Yo3OUqt.hc.PIZLNNvTeLpZqiLkug8RVmz/TkxG'),
('', '', '', 0, '$2y$10$ChyB966iOnlDkeaKhHFIIuQD.E5nl1Rqy3end.qE.tY7qcCUdGpca'),
('rupa', 'rupali', 'rupa@gmail.com', 32423234, '$2y$10$/5JLajH/3sMY1o9GkbKO.OqU90RwhHACh1.mJstqCZ8o.vCC/g0EG'),
('priyanshu singh', 'priyanshu', 'sharmapriyanka48451@gmail.com', 32423234, '$2y$10$koDD8TqT2Ye0HNGYhiQr9OlsXLe7tsPPlK3LKygFhahz7/knBhw.m'),
('priyanshu singh', 'priyanshu', 'sharmapriyanka48451@gmail.com', 32423234, '$2y$10$na8aEzJccd1NdLBaPKsIS.Disccr6/iu2bqrtTYyXQ/YkoCjHGj16'),
('', '', '', 0, '$2y$10$Gq3jNx5zqT8CNsdtxUxSEukSYHTForEheRI9Z/bA/v7Mmt6hj8p6e'),
('', '', '', 0, '$2y$10$lBbc6GkqmJ5CmbrpWJBoI.Nxf/zD6.GN078yKdutPDlEzdfx.EGDO'),
('varsha mahesh sharma', 'sa', 'SHARMAABHIK09@GMAIL.COM', 2147483647, '$2y$10$Y1VTspHyFexmYfsdWqUSf.LwbUdTXbplUCGtj5SpSBrQB6L2jvjGa');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
