-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 22, 2025 at 03:05 PM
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
-- Database: `projekt`
--

-- --------------------------------------------------------

--
-- Table structure for table `Article`
--

CREATE TABLE `Article` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `is_hidden` tinyint(1) DEFAULT 0,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `Article`
--

INSERT INTO `Article` (`id`, `title`, `content`, `image_path`, `category_id`, `is_hidden`, `description`) VALUES
(10, 'Novo drvo', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Non sunt doloribus quibusdam repudiandae natus molestiae ex quo, repellat beatae porro, voluptatum tempore? Dicta repellendus temporibus omnis numquam velit necessitatibus. Labore.\r\nId veritatis explicabo autem dolores placeat pariatur totam porro! Ipsa distinctio, est delectus deserunt a facere debitis hic odit, molestias necessitatibus illum quaerat libero maxime reprehenderit nam, exercitationem quidem quasi?\r\nAspernatur placeat reprehenderit architecto voluptas impedit aut qui excepturi ex, sit hic quaerat corporis aliquam, reiciendis recusandae. Ad, unde fugit, velit nisi nostrum natus ratione, exercitationem accusantium voluptate eligendi voluptates.', 'assetes/images/treeee.jpeg', 3, 0, 'Izraslo je novo drvi'),
(11, 'Rucak za sutra', 'Brze spagete iz pecnic. U vatrostalnu posudu stavie malo maslinovog ulja i rajcice narezane na pola i spagete. Sol, papar, origana, 1 dcl vina i  vode da prekrije spagete. naribani sir  na kraju.\r\nStaviti u pecnicu na 180 C poal sata. I to je to. Dobar tek :)', 'assetes/images/spagete.png', 3, 0, 'Brzi ruca za sutra do namjernica koje sigurno imate doma'),
(17, 'Trump', '\r\nLorem ipsum dolor sit amet consectetur adipisicing elit. At unde dolore tenetur asperiores laudantium officia, aliquid autem molestiae. Autem odit dicta numquam sapiente incidunt recusandae, exercitationem magni! Quidem, praesentium nihil!\r\nNumquam hic temporibus obcaecati pariatur. Eius illo cumque laboriosam aperiam tempore ducimus, illum provident neque quas similique adipisci ipsam consequatur esse harum enim dolore distinctio deserunt! Error animi necessitatibus distinctio.\r\nEum ab, nulla consequatur doloribus saepe vero in nam inventore expedita pariatur fuga maiores, commodi, sit a tempora? Nemo, adipisci amet architecto mollitia illo a optio facere ut repudiandae cupiditate?\r\nImpedit tenetur nam doloremque consequuntur! Nostrum, cumque odio in incidunt, neque quasi omnis iste quia ad quibusdam tempora a facere earum molestiae veritatis laudantium praesentium eius doloribus, voluptates natus dicta.', 'assetes/images/trump.jpg', 1, 0, 'Tump najavljuje da'),
(18, 'Trump 2', '\r\nLorem ipsum dolor sit amet consectetur adipisicing elit. At unde dolore tenetur asperiores laudantium officia, aliquid autem molestiae. Autem odit dicta numquam sapiente incidunt recusandae, exercitationem magni! Quidem, praesentium nihil!\r\nNumquam hic temporibus obcaecati pariatur. Eius illo cumque laboriosam aperiam tempore ducimus, illum provident neque quas similique adipisci ipsam consequatur esse harum enim dolore distinctio deserunt! Error animi necessitatibus distinctio.\r\nEum ab, nulla consequatur doloribus saepe vero in nam inventore expedita pariatur fuga maiores, commodi, sit a tempora? Nemo, adipisci amet architecto mollitia illo a optio facere ut repudiandae cupiditate?\r\nImpedit tenetur nam doloremque consequuntur! Nostrum, cumque odio in incidunt, neque quasi omnis iste quia ad quibusdam tempora a facere earum molestiae veritatis laudantium praesentium eius doloribus, voluptates natus dicta.', 'assetes/images/trump.jpg', 1, 1, 'Trump opet najavljije'),
(19, 'Nogomet', '\r\nLorem ipsum dolor sit amet consectetur adipisicing elit. At unde dolore tenetur asperiores laudantium officia, aliquid autem molestiae. Autem odit dicta numquam sapiente incidunt recusandae, exercitationem magni! Quidem, praesentium nihil!\r\nNumquam hic temporibus obcaecati pariatur. Eius illo cumque laboriosam aperiam tempore ducimus, illum provident neque quas similique adipisci ipsam consequatur esse harum enim dolore distinctio deserunt! Error animi necessitatibus distinctio.\r\nEum ab, nulla consequatur doloribus saepe vero in nam inventore expedita pariatur fuga maiores, commodi, sit a tempora? Nemo, adipisci amet architecto mollitia illo a optio facere ut repudiandae cupiditate?\r\nImpedit tenetur nam doloremque consequuntur! Nostrum, cumque odio in incidunt, neque quasi omnis iste quia ad quibusdam tempora a facere earum molestiae veritatis laudantium praesentium eius doloribus, voluptates natus dicta.', 'assetes/images/nogomet.jpg', 2, 0, 'Common nogomet');

-- --------------------------------------------------------

--
-- Table structure for table `Kategorija`
--

CREATE TABLE `Kategorija` (
  `id` int(11) NOT NULL,
  `naziv` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `Kategorija`
--

INSERT INTO `Kategorija` (`id`, `naziv`) VALUES
(3, 'Nature'),
(1, 'Politics'),
(2, 'Sport');

-- --------------------------------------------------------

--
-- Table structure for table `User`
--

CREATE TABLE `User` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `User`
--

INSERT INTO `User` (`id`, `username`, `password`, `is_admin`) VALUES
(1, 'admin', '$2y$10$14VcNkum/N5cVM26vnmfmetl65nFtgOYfBtH7BaBEVokVGLLfTDmK', 0),
(2, 'Flanc', '$2y$10$PfmNKpVsuNpKLuFeHz7tYe/Vsql1QWmGLBTsqQgolqxpLorXkgJJm', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Article`
--
ALTER TABLE `Article`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `Kategorija`
--
ALTER TABLE `Kategorija`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `naziv` (`naziv`);

--
-- Indexes for table `User`
--
ALTER TABLE `User`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Article`
--
ALTER TABLE `Article`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `Kategorija`
--
ALTER TABLE `Kategorija`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `User`
--
ALTER TABLE `User`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Article`
--
ALTER TABLE `Article`
  ADD CONSTRAINT `Article_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `Kategorija` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
