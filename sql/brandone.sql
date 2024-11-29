-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: 29-Nov-2024 às 14:55
-- Versão do servidor: 5.7.25
-- versão do PHP: 7.1.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `brandone`
--
CREATE DATABASE IF NOT EXISTS `brandone` DEFAULT CHARACTER SET utf8 COLLATE utf8_bin;
USE `brandone`;

-- --------------------------------------------------------

--
-- Estrutura da tabela `interesse`
--

CREATE TABLE `interesse` (
  `id_interesse` int(11) NOT NULL,
  `jogo` enum('minecraft','oneshot','thesims','hollownight','cuphead','stardewvalley','supermario','pokemon','tlou','ittwo') COLLATE utf8_bin NOT NULL,
  `nickname_usu` varchar(15) COLLATE utf8_bin NOT NULL,
  `status` enum('ativo','inativo') COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Extraindo dados da tabela `interesse`
--

INSERT INTO `interesse` (`id_interesse`, `jogo`, `nickname_usu`, `status`) VALUES
(99, 'stardewvalley', 'teste', 'inativo'),
(100, 'oneshot', 'teste', 'ativo'),
(101, 'supermario', 'teste', 'inativo'),
(102, 'minecraft', 'teste', 'inativo'),
(103, 'thesims', 'teste', 'inativo'),
(104, 'pokemon', 'teste', 'inativo'),
(105, 'tlou', 'teste', 'inativo'),
(106, 'hollownight', 'teste', 'inativo'),
(107, 'ittwo', 'teste', 'inativo'),
(108, 'cuphead', 'teste', 'inativo');

-- --------------------------------------------------------

--
-- Estrutura da tabela `timeline`
--

CREATE TABLE `timeline` (
  `id_timeline` int(11) NOT NULL,
  `id_interesse` int(11) NOT NULL,
  `coment_timeline` varchar(300) COLLATE utf8_bin NOT NULL,
  `respo_timeline` varchar(300) COLLATE utf8_bin NOT NULL,
  `datahora_timeline` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Extraindo dados da tabela `timeline`
--

INSERT INTO `timeline` (`id_timeline`, `id_interesse`, `coment_timeline`, `respo_timeline`, `datahora_timeline`) VALUES
(1, 101, 'oi oi ', 'teste', '2024-11-08 02:00:00'),
(2, 102, 'ola', 'hey hey', '2024-11-06 03:00:00'),
(3, 102, 'oi galerinha do canal', '', '2024-11-29 08:14:00');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuario`
--

CREATE TABLE `usuario` (
  `nickname_usu` varchar(15) COLLATE utf8_bin NOT NULL,
  `email_usu` varchar(50) COLLATE utf8_bin NOT NULL,
  `senha_usu` varchar(15) COLLATE utf8_bin NOT NULL,
  `telefone_usu` varchar(12) COLLATE utf8_bin NOT NULL,
  `foto` varchar(255) COLLATE utf8_bin NOT NULL DEFAULT 'perfil.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Extraindo dados da tabela `usuario`
--

INSERT INTO `usuario` (`nickname_usu`, `email_usu`, `senha_usu`, `telefone_usu`, `foto`) VALUES
('Anna', 'annalv022@gmail.comm', '1234', '56565656', 'perfil.png'),
('Anna34', 'd', 'Anna34', 'd', 'perfil.png'),
('teste', 'teste@gmail.com', 'teste', '9 9999 9999', '6749d5d34f0b6.png'),
('teste2', 'cassio12@corinthians.com', '1234', '9 9999 9999', 'perfil.png'),
('teste3', 'anna', 'teste3', 'anna', 'perfil.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `interesse`
--
ALTER TABLE `interesse`
  ADD PRIMARY KEY (`id_interesse`),
  ADD KEY `fk_nickname_usu` (`nickname_usu`);

--
-- Indexes for table `timeline`
--
ALTER TABLE `timeline`
  ADD PRIMARY KEY (`id_timeline`),
  ADD KEY `timeline_ibfk_1` (`id_interesse`);

--
-- Indexes for table `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`nickname_usu`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `interesse`
--
ALTER TABLE `interesse`
  MODIFY `id_interesse` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `timeline`
--
ALTER TABLE `timeline`
  MODIFY `id_timeline` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Limitadores para a tabela `interesse`
--
ALTER TABLE `interesse`
  ADD CONSTRAINT `fk_nickname_usu` FOREIGN KEY (`nickname_usu`) REFERENCES `usuario` (`nickname_usu`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `timeline`
--
ALTER TABLE `timeline`
  ADD CONSTRAINT `timeline_ibfk_1` FOREIGN KEY (`id_interesse`) REFERENCES `interesse` (`id_interesse`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
