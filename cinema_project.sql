-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 03, 2023 at 03:04 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cinema_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `userid` int(11) NOT NULL,
  `username` varchar(50) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `email` varchar(50) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `password` varchar(20) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `role` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`userid`, `username`, `email`, `password`, `role`) VALUES
(1, 'samir haddad', 'samir@gmail.com', '123456', 1),
(2, 'lara ghsn', 'lara@gmail.com', '9519', 2),
(3, 'sami bashar', 'sami@gmail.com', '7554', 2),
(4, 'mariaya', 'mariaya@gmail.com', '123', 2),
(5, 'aya', 'aya@gmail.com', '333', 2),
(6, 'marie', 'marieclaudehayfa@gmail.com', '1541', 2),
(7, 'ma', 'ma@gmail.com', '888', 2),
(8, 'haru', 'haru@hotmail.com', 'haru', 2),
(9, 'f', 'f@gmail.com', '123', 2),
(10, 'f', 'f@gmail.com', '123', 2),
(11, 'f', 'f@gmail.com', '123', 2),
(12, 'fufu', 'f@gmail.com', '123', 2),
(13, 'user', 'user@gmail.com', '123', 2);

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `book_id` int(11) NOT NULL,
  `ticket_id` varchar(30) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `user_id` int(11) NOT NULL,
  `show_id` int(11) NOT NULL,
  `screen_id` int(11) NOT NULL,
  `no_seats` int(3) NOT NULL COMMENT 'number of seats',
  `amount` int(5) NOT NULL,
  `ticket_date` date NOT NULL,
  `date` date NOT NULL,
  `status` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`book_id`, `ticket_id`, `user_id`, `show_id`, `screen_id`, `no_seats`, `amount`, `ticket_date`, `date`, `status`) VALUES
(13, 'BKID2313964', 5, 21, 6, 4, 2400, '2023-04-12', '2023-08-17', 1),
(14, 'BKID1766021', 5, 22, 6, 2, 1200, '2023-08-16', '2023-08-16', 1),
(16, 'BKID7359272', 6, 21, 6, 2, 50, '2023-08-19', '2023-08-01', 1),
(17, 'BKID1361718', 7, 23, 2, 2, 40, '2023-08-16', '2023-08-01', 1),
(18, 'BKID8256436', 8, 24, 1, 1, 15, '2023-08-13', '2023-08-01', 1),
(19, 'BKID8597414', 4, 19, 5, 2, 30, '2023-08-16', '2023-08-01', 1);

-- --------------------------------------------------------

--
-- Table structure for table `genre`
--

CREATE TABLE `genre` (
  `id` int(11) NOT NULL,
  `genre` varchar(50) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genre`
--

INSERT INTO `genre` (`id`, `genre`) VALUES
(1, 'Action'),
(2, 'Adventure'),
(3, 'Comedy'),
(4, 'Crime'),
(5, 'Sci-fi & Fantasy'),
(6, 'Horror'),
(7, 'Romance'),
(8, 'Drama'),
(9, 'Thriller');

-- --------------------------------------------------------

--
-- Table structure for table `language`
--

CREATE TABLE `language` (
  `id` int(11) NOT NULL,
  `desc` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `language`
--

INSERT INTO `language` (`id`, `desc`) VALUES
(1, 'Arabic'),
(2, 'Thailand'),
(3, 'English'),
(4, 'Spanish'),
(5, 'Korean'),
(6, 'French');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `languageID` int(11) NOT NULL,
  `genreID` int(11) NOT NULL,
  `release_date` date NOT NULL,
  `cast` varchar(100) NOT NULL,
  `poster` text NOT NULL,
  `trailer` varchar(200) NOT NULL,
  `description` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `name`, `languageID`, `genreID`, `release_date`, `cast`, `poster`, `trailer`, `description`) VALUES
(45, 'Fast X', 3, 1, '2023-05-19', ' Vin Diesel, Gal Gadot, Ludacris, Daniela Melchior, Scott Eastwood', 'images/fastX.jpg', 'https://youtu.be/32RAq6JzY-w', 'Over many missions and against impossible odds, Dom Toretto and his family have outsmarted and outdriven every foe in their path. Now, they must confront the most lethal opponent they\'ve ever faced. Fueled by revenge, a terrifying threat emerges from the shadows of the past to shatter Dom\'s world and destroy everything -- and everyone -- he loves.'),
(46, 'Elemantal', 3, 3, '2023-06-14', ' Leah Lewis, Mamoudou Athie, Ronnie del Carmen, Shila Ommi, Wendi McLendon-Covey', 'images/elemantal.jpg', 'https://youtu.be/hXzcyx9V0xw', 'In a city where fire, water, land, and air residents live together, a fiery young woman and a go-with-the-flow guy discover something elemental: how much they actually have in common.'),
(47, 'Mission: Impossible Dead Reckonning ', 3, 2, '2023-07-08', ' tom cruise ,Esai Morales, Shea Whigham, Simon Pegg, Rebecca Ferguson, Vanessa Kirby', 'images/mission.jpg', 'https://youtu.be/HurjfO_TDlQ', 'Ethan Hunt and the IMF team must track down a terrifying new weapon that threatens all of humanity if it falls into the wrong hands. With control of the future and the fate of the world at stake, a deadly race around the globe begins. Confronted by a mysterious, all-powerful enemy, Ethan is forced to consider that nothing can matter more than the mission -- not even the lives of those he cares about most.'),
(48, 'space ', 3, 5, '2023-07-27', ' Myron Donley, Riley Madison Fuller, Elijah Green, Krista Kelley, Matt Kinback', 'images/space.jpg', 'https://youtu.be/hH97TkSCS2s', '.Two young children and their parents help a trio of aliens, transformed into friendly dogs, escape the clutches of a local UFO hunter and repair their ship.'),
(49, 'AkA', 6, 9, '2023-04-28', ' Alban Lenoir, Eric Cantona, Thibault de Montalembert, Sveva Alviti, saidou camara', 'images/aka.jpg', 'https://youtu.be/GUKuozNEl4Y', 'A steely special ops agent finds his morality put to the test when he infiltrates a crime syndicate and unexpectedly bonds with the boss\' young son'),
(50, 'Sanctuary', 6, 8, '2023-04-06', ' Christopher Abbott, Margaret Qualley, Francisco Castaneda, Katie Young, Dominick Defilips', 'images/snctuary.jpg', 'https://youtu.be/EaMahhnZMog', 'In the wake of inheriting his father\'s hotel chain, Hal tries to end his long and secret relationship with Rebecca, a dominatrix. A battle of wills ensues over the course of one fraught night, with Rebecca and Hal struggling to keep the upper hand.'),
(51, 'My Fault', 4, 7, '2023-06-08', ' Nicole Wallace, Gabriel Guevara, Marta Hazas, Víctor Varona, Ivan Massagué', 'images/myfault.jpg', 'https://youtu.be/PaB7cGBuCP0', 'Noah has to leave her town, boyfriend and friends behind and move into the mansion of her mother\'s new rich husband. There she meets Nick, her new stepbrother. She soon discovers that, behind the image of a model son, Nick is hiding something.'),
(52, 'Bird Box Barcelona', 4, 6, '2023-07-14', ' Mario Casas, Georgina Campbell, Diego Calva, Naila Schuberth, Alejandra Howard', 'images/birdbox.jpg', 'https://youtu.be/W5gSqnYAgeA', 'After a mysterious force decimates the world\'s population, Sebastian must navigate his own survival journey through the desolate streets of Barcelona.'),
(53, 'no traces', 4, 4, '2023-03-16', ' Carolina Yuste, Camila Sodi, Silvia Alonso, Leonardo Ortizgris, Adrian Grösser', 'images/no traces.jpg', 'https://youtu.be/XVTm3Zrcs4M', 'Two socially marginalized women end up as suspects of a murder whose crime scene they had just cleaned up.'),
(54, 'Forgotten', 5, 8, '2017-11-29', ' Kang Ha-neul, Kim Mu-yeol, Moon Sung-keun, Na Young-hee, Nam Myung-ryeol', 'images/forgotten.jpg', 'https://youtu.be/b4p92xc9r6g', 'When his abducted brother returns, seemingly a different man with no memory of the past 19 days, Jin-seok chases after the truth behind the mysterious kidnapping.'),
(55, 'Unlocked', 5, 9, '2023-02-17', ' Chun Woo-hee, Yim Si-wan, Kim Hee-won, Park Ho-san, Kim Ye-won\r\n', 'images/unlocked.jpg', 'https://youtu.be/k8qGElYoAoU', 'A woman\'s life is turned upside-down after a dangerous man gets a hold of her lost cell phone and uses it to track her every move.'),
(56, 'Kill boksoon', 5, 9, '2023-03-31', 'Jeon Do-yeon, Sol Kyung-gu, Kim Si-a, Esom, Koo Kyo-hwan', 'images/killboksoon.jpg', 'https://youtu.be/70e5RjgkHjU', 'At work, she\'s a renowned assassin. At home, she\'s a single mum to a teenage girl. Killing is easy. It\'s parenting that\'s the hard part.'),
(57, 'Kate', 2, 1, '2021-09-10', 'Woody Harrelson, Tadanobu Asano, Jun Kunimura, Mary Elizabeth Winstead, Miyavi', 'images/kate.jpg', 'https://youtu.be/MysGjRS9jFU', 'Slipped a fatal poison on her final job, a ruthless Tokyo assassin has less than 24 hours to find out who ordered the hit and exact revenge.');

-- --------------------------------------------------------

--
-- Table structure for table `screens`
--

CREATE TABLE `screens` (
  `screen_id` int(11) NOT NULL,
  `screen_name` varchar(110) NOT NULL,
  `seats` int(11) NOT NULL COMMENT 'number of seats',
  `charge` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `screens`
--

INSERT INTO `screens` (`screen_id`, `screen_name`, `seats`, `charge`) VALUES
(1, 'Screen 1', 100, 15),
(2, 'Screen 2', 150, 20),
(3, 'Screen 1', 200, 10),
(4, 'Screen1', 34, 15),
(5, 'Demo Screen', 150, 15),
(6, 'IMX Screen', 200, 25);

-- --------------------------------------------------------

--
-- Table structure for table `shows`
--

CREATE TABLE `shows` (
  `s_id` int(11) NOT NULL,
  `st_id` int(11) NOT NULL COMMENT 'show time id',
  `movie_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `status` int(11) NOT NULL COMMENT '1 means show available',
  `r_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `shows`
--

INSERT INTO `shows` (`s_id`, `st_id`, `movie_id`, `start_date`, `status`, `r_status`) VALUES
(4, 8, 46, '2023-08-15', 0, 1),
(19, 15, 47, '2023-08-17', 0, 1),
(20, 20, 48, '2023-08-16', 0, 1),
(21, 19, 49, '2023-08-19', 1, 1),
(22, 18, 50, '2023-08-23', 1, 1),
(23, 5, 45, '2023-08-17', 0, 1),
(24, 1, 51, '2023-08-14', 1, 1),
(25, 14, 52, '2023-08-10', 1, 1),
(26, 16, 53, '2023-09-13', 1, 0),
(27, 21, 54, '2023-09-11', 1, 1),
(28, 17, 56, '2023-09-09', 1, 1),
(29, 10, 56, '2023-08-15', 1, 0),
(30, 9, 57, '2023-08-31', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `show_time`
--

CREATE TABLE `show_time` (
  `st_id` int(11) NOT NULL,
  `screen_id` int(11) NOT NULL,
  `name` varchar(40) NOT NULL COMMENT 'noon,second,etc',
  `start_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `show_time`
--

INSERT INTO `show_time` (`st_id`, `screen_id`, `name`, `start_time`) VALUES
(1, 1, 'Noon', '10:00:00'),
(2, 1, 'Matinee', '14:00:00'),
(3, 1, 'First', '18:00:00'),
(4, 1, 'Second', '21:00:00'),
(5, 2, 'Noon', '10:00:00'),
(6, 2, 'Matinee', '14:00:00'),
(7, 2, 'First', '18:00:00'),
(8, 2, 'Second', '21:00:00'),
(9, 3, 'Noon', '10:00:00'),
(10, 3, 'Matinee', '14:00:00'),
(11, 3, 'First', '18:00:00'),
(12, 3, 'Second', '21:00:00'),
(14, 4, 'Noon', '12:03:00'),
(15, 5, 'First', '00:08:00'),
(16, 5, 'Second', '15:10:00'),
(17, 5, 'Others', '18:10:00'),
(18, 6, 'Noon', '00:02:00'),
(19, 6, 'First', '06:35:00'),
(20, 6, 'Second', '09:18:00'),
(21, 5, 'Matinee', '20:04:00');

-- --------------------------------------------------------

--
-- Table structure for table `upcoming`
--

CREATE TABLE `upcoming` (
  `news_id` int(11) NOT NULL,
  `name` varchar(100) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `cast` varchar(100) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `news_date` date NOT NULL,
  `description` varchar(200) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `attachment` varchar(200) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `upcoming`
--

INSERT INTO `upcoming` (`news_id`, `name`, `cast`, `news_date`, `description`, `attachment`) VALUES
(3, 'Barby', ' Margot Robbie, Rhea Perlman, America Ferrera, Ncuti Gatwa, Scott Evans', '2023-07-19', 'A doll living in \'Barbieland\' is expelled for not being perfect enough and sets off on an adventure in the real world. A Live-action feature film based on the popular line of Barbie toys.', 'news_images/barbi.jpg'),
(9, 'oppenheimer', 'Cillian Murphy, Emily Blunt, Matt Damon, Robert Downey Jr., Florence Pugh', '2023-07-19', 'The story of J. Robert Oppenheimer?s role in the development of the atomic bomb during World War II.', 'news_images/oph.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`userid`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`book_id`);

--
-- Indexes for table `genre`
--
ALTER TABLE `genre`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `language`
--
ALTER TABLE `language`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `languageID` (`languageID`),
  ADD KEY `genre` (`genreID`),
  ADD KEY `genreID` (`genreID`);

--
-- Indexes for table `screens`
--
ALTER TABLE `screens`
  ADD PRIMARY KEY (`screen_id`);

--
-- Indexes for table `shows`
--
ALTER TABLE `shows`
  ADD PRIMARY KEY (`s_id`);

--
-- Indexes for table `show_time`
--
ALTER TABLE `show_time`
  ADD PRIMARY KEY (`st_id`);

--
-- Indexes for table `upcoming`
--
ALTER TABLE `upcoming`
  ADD PRIMARY KEY (`news_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `genre`
--
ALTER TABLE `genre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `language`
--
ALTER TABLE `language`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `screens`
--
ALTER TABLE `screens`
  MODIFY `screen_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `shows`
--
ALTER TABLE `shows`
  MODIFY `s_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `show_time`
--
ALTER TABLE `show_time`
  MODIFY `st_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `upcoming`
--
ALTER TABLE `upcoming`
  MODIFY `news_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `movies`
--
ALTER TABLE `movies`
  ADD CONSTRAINT `movies_ibfk_1` FOREIGN KEY (`languageID`) REFERENCES `language` (`id`),
  ADD CONSTRAINT `movies_ibfk_2` FOREIGN KEY (`genreID`) REFERENCES `genre` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
