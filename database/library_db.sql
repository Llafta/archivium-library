-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2026 at 06:39 PM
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
-- Database: `library_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'Uncategorized',
  `stock` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `title`, `author`, `category`, `stock`) VALUES
(1, 'The Relational Data Model', 'RIKIP GINANJAR', 'Database System', 9),
(2, 'SQL Nested SubQueries', 'RIKIP GINANJAR', 'Database System', 7),
(3, 'Displaying Data from Multiple Tables', 'RIKIP GINANJAR', 'Database System', 5),
(4, 'SQL join practice', 'RIKIP GINANJAR', 'Database System', 2),
(5, 'Functional Dependency and Normal Form', 'RIKIP GINANJAR', 'Database System', 1),
(6, 'Basic structures of computer', 'ABDUL GHOFIR', 'Computer Organization and Architecture', 8),
(7, 'Basic IO', 'ABDUL GHOFIR', 'Computer Organization and Architecture', 6),
(8, 'Memory system', 'ABDUL GHOFIR', 'Computer Organization and Architecture', 4),
(9, 'Digital system - 1', 'ABDUL GHOFIR', 'Computer Organization and Architecture', 2),
(10, 'DIGITAL SYSTEM & BINARY NUMBERS', 'ABDUL GHOFIR', 'Computer Organization and Architecture', 8),
(11, 'Introduction to PHP, Setup, and Basics', 'WILLIEM', 'Web Application Development', 5),
(12, 'PHP Basics', 'WILLIEM', 'Web Application Development', 8),
(13, 'PHP Functions', 'WILLIEM', 'Web Application Development', 4),
(14, 'PHP Array', 'WILLIEM', 'Web Application Development', 9),
(15, 'Encapsulation', 'WILLIEM', 'Object Oriented and Visual Programming', 0),
(16, 'INHERITANCE', 'WILLIEM', 'Object Oriented and Visual Programming', 2),
(17, 'ABSTRACTION', 'WILLIEM', 'Object Oriented and Visual Programming', 0),
(18, 'Polymorphism', 'WILLIEM', 'Object Oriented and Visual Programming', 3),
(19, 'Matrices and Matrix Operation', 'Hendra Jayanto', 'Linear Algebra', 3),
(20, 'Inverses', 'Hendra Jayanto', 'Linear Algebra', 2),
(21, 'Euclidean Vector', 'Hendra Jayanto', 'Linear Algebra', 4);

-- --------------------------------------------------------

--
-- Table structure for table `borrowings`
--

CREATE TABLE `borrowings` (
  `transaction_id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `borrow_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('Active','Completed') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrowings`
--

INSERT INTO `borrowings` (`transaction_id`, `book_id`, `member_id`, `borrow_date`, `due_date`, `return_date`, `status`) VALUES
(1, 4, 3, '2026-04-26', '2026-05-10', NULL, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `member_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `student_id` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`member_id`, `full_name`, `student_id`) VALUES
(1, 'Husna', '001202500079'),
(3, 'Alafta Fahri Y', '001202500105'),
(4, 'Ennn', '001202500033');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`);

--
-- Indexes for table `borrowings`
--
ALTER TABLE `borrowings`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `borrowings`
--
ALTER TABLE `borrowings`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrowings`
--
ALTER TABLE `borrowings`
  ADD CONSTRAINT `borrowings_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`),
  ADD CONSTRAINT `borrowings_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
