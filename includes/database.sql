-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql_db
-- Gegenereerd op: 04 dec 2026 om 18:22
-- Serverversie: 26.10.0
-- PHP-versie: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mijn_webshop`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `producten`
--

CREATE TABLE `producten` (
  `id` int NOT NULL,
  `naam` varchar(100) NOT NULL,
  `prijs` decimal(6,2) NOT NULL,
  `omschrijving` text,
  `grootte` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '''medium''',
  `afbeelding` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Gegevens worden geëxporteerd voor tabel `producten`
--

INSERT INTO `producten` (`id`, `naam`, `prijs`, `omschrijving`, `grootte`, `afbeelding`) VALUES
(1, 'Clownfish', 26.00, 'Clownfish (8-10 cm). Keep in a medium aquarium in warmer temperatures', 'small', 'fih.jpg'),
(2, 'Red fish', 24.00, 'Red fish (11-14 cm). Keep in a medium aquarium in average temperatures', 'medium', 'fihh.jpg'),
(3, 'Blue fish', 38.00, 'Blue fish (12-18 cm). Keep in a larger aquarium in cooler temperatures', 'medium', 'fihhh.jpg'),
(4, 'Yellow fish', 23.00, 'yellow fish (10-12 cm). Keep in a smaller aquarium in average temperatures', 'small', 'fihhhh.jpg'),
(5, 'Rainbow fish', 42.00, 'Rainbow fish (22-26 cm). Keep in a large aquarium in warm temperatures', 'large', 'fihhhhh.jpg'),
(6, 'Striped fish', 33.00, 'Striped fish (15-19 cm). Keep in a large aquarium in colder temperatures', 'large', 'fihhhhhh.jpg');

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `producten`
--
ALTER TABLE `producten`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `producten`
--
ALTER TABLE `producten`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
