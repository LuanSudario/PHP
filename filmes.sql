-- phpMyAdmin SQL Dump
-- version 4.0.4.2
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Dec 04, 2025 at 05:37 PM
-- Server version: 5.6.13
-- PHP Version: 5.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `filmes`
--


-- --------------------------------------------------------

--
-- Table structure for table `filmes`
--

CREATE TABLE IF NOT EXISTS `filmes` (
  `idFilme` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(50) NOT NULL,
  `genero` varchar(50) NOT NULL,
  `sinopse` varchar(1000) NOT NULL,
  `ano_lancamento` int(11) NOT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idFilme`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `filmes`
--

INSERT INTO `filmes` (`idFilme`, `titulo`, `genero`, `sinopse`, `ano_lancamento`, `data_criacao`) VALUES
(1, 'Castelo Animado', 'Drama Romance', 'A sinopse de "O Castelo Animado" gira em torno da jovem Sophie, que é amaldiçoada por uma bruxa e transformada em uma idosa de 90 anos. Fugindo de casa, ela encontra abrigo no castelo ambulante do misterioso Mago Howl e se torna a faxineira da casa. Para quebrar a maldição, ela faz um pacto com Calcifer, o demônio do fogo que move o castelo, para quebrar a maldição um do outro', 2004, '2025-12-04 12:01:57'),
(3, 'bonecos', 'boneco', 'boneco', 2008, '2025-12-04 16:58:32'),
(4, 'NTIGO', 'ANTIGO', 'ANTIGO', 1987, '2025-12-04 17:00:53');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
