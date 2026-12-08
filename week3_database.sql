-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 08, 2026 at 11:33 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250251`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `alt_text` varchar(150) NOT NULL,
  `duration_weeks` int(11) NOT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `level_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_code`, `title`, `description`, `image_url`, `alt_text`, `duration_weeks`, `is_featured`, `level_id`) VALUES
(1, '5CS045', 'Full Stack Web Development', 'Master semantic HTML5, modern CSS Grid & Flexbox layouts, PHP fundamentals, and server deployment workflows.', 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=80', 'Laptop displaying HTML and CSS source code on a desk', 6, 1, 1),
(2, '5CS019', 'Object-Oriented Design', 'Learn SOLID principles, UML class diagrams, design patterns, and clean software architecture practices.', 'https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=600&q=80', 'Screen showing object-oriented programming syntax', 8, 0, 2),
(3, '5CS037', 'Concepts of Technologies and AI', 'Explore the core foundations, tools, and real-world applications of artificial intelligence.', 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80', 'Close up of a computer processor circuit board', 5, 0, 1),
(4, '5CS021', 'Numerical Methods and Concurrency', 'Study multi-threaded programming, synchronization, and numerical algorithms.', 'https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=600&q=80', 'Mathematical formulas and code on a monitor', 6, 0, 3);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resource_catalog`
-- (See below for the actual view)
--
CREATE TABLE `course_resource_catalog` (
`course_code` varchar(20)
,`course_title` varchar(100)
,`difficulty_level` varchar(50)
,`duration_weeks` int(11)
,`resource_title` varchar(120)
,`resource_type` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhones`
--

CREATE TABLE `CustomerPhones` (
  `CustomerId` int(6) UNSIGNED NOT NULL,
  `CustomerName` varchar(30) NOT NULL,
  `CustomerPhone` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhones`
--

INSERT INTO `CustomerPhones` (`CustomerId`, `CustomerName`, `CustomerPhone`) VALUES
(1, 'Sunita Rai', '9841000001'),
(1, 'Sunita Rai', '9841000009'),
(2, 'Rajan Thapa', '9862000002');

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerId` int(6) UNSIGNED NOT NULL,
  `CustomerName` varchar(30) NOT NULL,
  `CustomerCity` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customers`
--

INSERT INTO `Customers` (`CustomerId`, `CustomerName`, `CustomerCity`) VALUES
(1, 'Sunita Rai', 'Kathmandu'),
(2, 'Rajan Thapa', 'Pokhara'),
(3, 'Anisha Gurung', 'Chitwan');

-- --------------------------------------------------------

--
-- Stand-in structure for view `KathmanduOrders`
-- (See below for the actual view)
--
CREATE TABLE `KathmanduOrders` (
`CustomerId` int(6) unsigned
,`CustomerName` varchar(30)
,`CustomerCity` varchar(30)
,`OrderId` int(6) unsigned
,`ProductName` varchar(30)
,`Price` int(10) unsigned
);

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `level_id` int(11) NOT NULL,
  `level_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`level_id`, `level_name`) VALUES
(3, 'Advanced'),
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderId` int(6) UNSIGNED NOT NULL,
  `CustomerId` int(6) UNSIGNED NOT NULL,
  `ProductId` int(6) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderId`, `CustomerId`, `ProductId`) VALUES
(107, 1, 1),
(108, 1, 2),
(109, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `Productid` int(6) UNSIGNED NOT NULL,
  `ProductName` varchar(30) NOT NULL,
  `Price` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`Productid`, `ProductName`, `Price`) VALUES
(1, 'Wireless mouse', 850),
(2, 'USB cable', 350),
(3, 'Wireless mouse', 850),
(4, 'USB cable', 350);

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `resource_id` int(11) NOT NULL,
  `title` varchar(120) NOT NULL,
  `resource_type` varchar(50) NOT NULL,
  `resource_url` varchar(255) NOT NULL,
  `course_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`resource_id`, `title`, `resource_type`, `resource_url`, `course_id`) VALUES
(1, 'HTML5 Semantic Tags Cheat Sheet', 'Study Guide', 'https://developer.mozilla.org/en-US/docs/Web/HTML/Element', 1),
(2, 'CSS Flexbox & Grid Visual Guide', 'Study Guide', 'https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_grid_layout', 1),
(3, 'Git Commit & Push Video Tutorial', 'Video Lecture', 'https://upload.wikimedia.org/wikipedia/commons/a/a3/How_to_git_commit_and_push_%28to_GitHub%29.webm', 1),
(4, 'SOLID Principles & UML Reference', 'Documentation', 'https://refactoring.guru/design-patterns', 2),
(5, 'AI Foundations Audio Summary', 'Audio Lecture', 'Why is an Information Technology degree so valuab.mp3', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `course_code` (`course_code`),
  ADD KEY `level_id` (`level_id`);

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`CustomerId`,`CustomerPhone`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerId`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`level_id`),
  ADD UNIQUE KEY `level_name` (`level_name`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderId`),
  ADD KEY `CustomerId` (`CustomerId`),
  ADD KEY `ProductId` (`ProductId`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`Productid`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`resource_id`),
  ADD KEY `course_id` (`course_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Customers`
--
ALTER TABLE `Customers`
  MODIFY `CustomerId` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `level_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Orders`
--
ALTER TABLE `Orders`
  MODIFY `OrderId` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `Productid` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

-- --------------------------------------------------------

--
-- Structure for view `course_resource_catalog`
--
DROP TABLE IF EXISTS `course_resource_catalog`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250251`@`localhost` SQL SECURITY DEFINER VIEW `course_resource_catalog`  AS SELECT `c`.`course_code` AS `course_code`, `c`.`title` AS `course_title`, `l`.`level_name` AS `difficulty_level`, `c`.`duration_weeks` AS `duration_weeks`, `r`.`title` AS `resource_title`, `r`.`resource_type` AS `resource_type` FROM ((`courses` `c` join `levels` `l` on(`c`.`level_id` = `l`.`level_id`)) join `resources` `r` on(`c`.`course_id` = `r`.`course_id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `KathmanduOrders`
--
DROP TABLE IF EXISTS `KathmanduOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250251`@`localhost` SQL SECURITY DEFINER VIEW `KathmanduOrders`  AS SELECT `c`.`CustomerId` AS `CustomerId`, `c`.`CustomerName` AS `CustomerName`, `c`.`CustomerCity` AS `CustomerCity`, `o`.`OrderId` AS `OrderId`, `p`.`ProductName` AS `ProductName`, `p`.`Price` AS `Price` FROM ((`Customers` `c` join `Orders` `o` on(`c`.`CustomerId` = `o`.`CustomerId`)) join `Products` `p` on(`o`.`ProductId` = `p`.`Productid`)) WHERE `c`.`CustomerCity` = 'Kathmandu' ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`level_id`) REFERENCES `levels` (`level_id`);

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerId`) REFERENCES `Customers` (`CustomerId`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerId`) REFERENCES `Customers` (`CustomerId`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductId`) REFERENCES `Products` (`Productid`);

--
-- Constraints for table `resources`
--
ALTER TABLE `resources`
  ADD CONSTRAINT `resources_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
