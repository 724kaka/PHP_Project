-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2025 at 11:30 PM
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
-- Database: `db16`
--

-- --------------------------------------------------------

--
-- Table structure for table `受注明細表`
--

CREATE TABLE `受注明細表` (
  `顧客番号` varchar(4) NOT NULL,
  `伝票番号` int(11) NOT NULL,
  `順序番号` int(11) NOT NULL,
  `商品番号` varchar(3) DEFAULT NULL,
  `数量` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `受注明細表`
--

INSERT INTO `受注明細表` (`顧客番号`, `伝票番号`, `順序番号`, `商品番号`, `数量`) VALUES
('C005', 1, 1, 'PR1', 20),
('C005', 1, 2, 'PX0', 15),
('C005', 2, 1, 'Q91', 10),
('C005', 2, 2, 'S00', 5),
('D010', 1, 1, 'PX0', 30),
('D010', 1, 2, 'S00', 6),
('G001', 1, 1, 'PX0', 25);

-- --------------------------------------------------------

--
-- Table structure for table `受注表`
--

CREATE TABLE `受注表` (
  `顧客番号` varchar(4) NOT NULL,
  `伝票番号` int(11) NOT NULL,
  `受注年月` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `受注表`
--

INSERT INTO `受注表` (`顧客番号`, `伝票番号`, `受注年月`) VALUES
('C005', 1, '2015-08-07'),
('C005', 2, '2015-09-01'),
('D010', 1, '2015-07-28'),
('G001', 1, '2015-09-10');

-- --------------------------------------------------------

--
-- Table structure for table `商品表`
--

CREATE TABLE `商品表` (
  `商品番号` varchar(3) NOT NULL,
  `商品名` varchar(10) DEFAULT NULL,
  `単価` decimal(5,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `商品表`
--

INSERT INTO `商品表` (`商品番号`, `商品名`, `単価`) VALUES
('K01', 'LAN ケーブル', 700),
('PR1', 'プリンタ1型', 300),
('PX0', 'プリンタ3型', 250),
('Q91', 'ディスク1型', 910),
('S00', 'システム 型', 4500);

-- --------------------------------------------------------

--
-- Table structure for table `顧客表`
--

CREATE TABLE `顧客表` (
  `顧客番号` varchar(4) NOT NULL,
  `顧客名` varchar(10) DEFAULT NULL,
  `顧客住所` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `顧客表`
--

INSERT INTO `顧客表` (`顧客番号`, `顧客名`, `顧客住所`) VALUES
('C005', '東京商事', '東京都千代田区神田'),
('D010', '大阪商会', '大阪府大阪市東区北浜'),
('G001', '西中国商会', '山口県下関市竹先町');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `受注明細表`
--
ALTER TABLE `受注明細表`
  ADD PRIMARY KEY (`顧客番号`,`伝票番号`,`順序番号`),
  ADD KEY `fk_meisai_shouhin` (`商品番号`);

--
-- Indexes for table `受注表`
--
ALTER TABLE `受注表`
  ADD PRIMARY KEY (`顧客番号`,`伝票番号`);

--
-- Indexes for table `商品表`
--
ALTER TABLE `商品表`
  ADD PRIMARY KEY (`商品番号`);

--
-- Indexes for table `顧客表`
--
ALTER TABLE `顧客表`
  ADD PRIMARY KEY (`顧客番号`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `受注明細表`
--
ALTER TABLE `受注明細表`
  ADD CONSTRAINT `fk_meisai_juchu` FOREIGN KEY (`顧客番号`,`伝票番号`) REFERENCES `受注表` (`顧客番号`, `伝票番号`),
  ADD CONSTRAINT `fk_meisai_shouhin` FOREIGN KEY (`商品番号`) REFERENCES `商品表` (`商品番号`);

--
-- Constraints for table `受注表`
--
ALTER TABLE `受注表`
  ADD CONSTRAINT `fk_juchu_kokyaku` FOREIGN KEY (`顧客番号`) REFERENCES `顧客表` (`顧客番号`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
