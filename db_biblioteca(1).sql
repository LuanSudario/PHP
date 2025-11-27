-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 10, 2025 at 04:27 PM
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
-- Database: `db_biblioteca`
--

-- --------------------------------------------------------

--
-- Table structure for table `aluno`
--

CREATE TABLE `aluno` (
  `cod_Matricu_Aluno` int(11) NOT NULL,
  `Nome_Aluno` varchar(100) NOT NULL,
  `Email_Aluno` varchar(100) NOT NULL,
  `Telefo_Aluno` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aluno`
--

INSERT INTO `aluno` (`cod_Matricu_Aluno`, `Nome_Aluno`, `Email_Aluno`, `Telefo_Aluno`) VALUES
(1, 'João Miguel', 'joão.mimi@gmail.com', '17 99786 3502'),
(2, 'Ruan', 'ruanda18.ruru@gmail.com', '17 59686 3804'),
(3, 'Tarscicio', 'tarzin.zizi@gmail.com', '16 5769  5891'),
(4, 'Pedro', 'predon.pepe@gmail.com', '17 23786 9402'),
(5, 'Alexandre', 'theusa.lele@gmail.com', '19 45386 6493');

-- --------------------------------------------------------

--
-- Table structure for table `autores`
--

CREATE TABLE `autores` (
  `id_Autor` int(11) NOT NULL,
  `Nome_Autor` varchar(100) NOT NULL,
  `Nacio_Autor` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `autores`
--

INSERT INTO `autores` (`id_Autor`, `Nome_Autor`, `Nacio_Autor`) VALUES
(1, 'Patrick Rothfuss', 'USA'),
(2, 'Frances Hodgson', 'Inglaterra'),
(3, 'José de Alencar', 'Brasil'),
(4, 'Nietzsche', 'Alemanha'),
(5, 'J R Tolkien', 'Africa do Sul'),
(6, 'André Vianco', 'Brasil'),
(7, 'Júlio Verne', 'França'),
(8, 'George Orwell', 'Inglaterra'),
(9, 'Marco Túlio', 'Brasil'),
(10, 'Stephen King', 'USA'),
(11, 'Kafka', 'Austro-Hungria'),
(12, 'J.K. Rowling', 'Inglaterra'),
(13, 'Victor Hugo', 'França'),
(14, 'Machado de Assis', 'Brasil'),
(15, 'Miguel de Cervantes', 'Espanha');

-- --------------------------------------------------------

--
-- Table structure for table `editora`
--

CREATE TABLE `editora` (
  `id_Editora` int(11) NOT NULL,
  `Nome_Editora` varchar(100) NOT NULL,
  `Sede_Editora` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `editora`
--

INSERT INTO `editora` (`id_Editora`, `Nome_Editora`, `Sede_Editora`) VALUES
(1, 'Editora Moderna', 'Guarulhos'),
(2, 'Editora Melhoramentos', 'Cajamar'),
(3, 'Grupo Gen', 'Rio de Janeiro'),
(4, 'Editora 34', 'São Paulo'),
(5, 'Arqueiro', 'São Paulo');

-- --------------------------------------------------------

--
-- Table structure for table `emprestimo`
--

CREATE TABLE `emprestimo` (
  `cod_Matricu_Aluno` int(11) NOT NULL,
  `id_Livro` int(11) NOT NULL,
  `Data_Devolu_Livro` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emprestimo`
--

INSERT INTO `emprestimo` (`cod_Matricu_Aluno`, `id_Livro`, `Data_Devolu_Livro`) VALUES
(4, 4, NULL),
(5, 5, '2023-10-28'),
(1, 1, '2026-05-06'),
(2, 2, '2025-02-28'),
(3, 3, '2023-10-28');

-- --------------------------------------------------------

--
-- Table structure for table `livro`
--

CREATE TABLE `livro` (
  `id_Livro` int(11) NOT NULL,
  `Titul_Livro` varchar(100) NOT NULL,
  `Ano_Publi_Livro` date NOT NULL,
  `id_Autor` int(11) NOT NULL,
  `id_Editora` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `livro`
--

INSERT INTO `livro` (`id_Livro`, `Titul_Livro`, `Ano_Publi_Livro`, `id_Autor`, `id_Editora`) VALUES
(1, 'O Nome do Vento', '2009-07-23', 1, 1),
(2, 'O Temor do Sabio', '2011-11-24', 1, 1),
(3, 'A Música do Silêncio', '2015-01-05', 1, 1),
(4, 'O Nome do Vento-Edição de Luxo', '2021-08-11', 1, 1),
(5, 'O Estreito Caminho Entre Desejos', '2024-03-07', 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aluno`
--
ALTER TABLE `aluno`
  ADD PRIMARY KEY (`cod_Matricu_Aluno`);

--
-- Indexes for table `autores`
--
ALTER TABLE `autores`
  ADD PRIMARY KEY (`id_Autor`);

--
-- Indexes for table `editora`
--
ALTER TABLE `editora`
  ADD PRIMARY KEY (`id_Editora`),
  ADD UNIQUE KEY `Nome_Editora` (`Nome_Editora`);

--
-- Indexes for table `emprestimo`
--
ALTER TABLE `emprestimo`
  ADD KEY `cod_Matricu_Aluno` (`cod_Matricu_Aluno`),
  ADD KEY `id_Livro` (`id_Livro`);

--
-- Indexes for table `livro`
--
ALTER TABLE `livro`
  ADD PRIMARY KEY (`id_Livro`),
  ADD KEY `id_Autor` (`id_Autor`),
  ADD KEY `id_Editora` (`id_Editora`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aluno`
--
ALTER TABLE `aluno`
  MODIFY `cod_Matricu_Aluno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `autores`
--
ALTER TABLE `autores`
  MODIFY `id_Autor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `editora`
--
ALTER TABLE `editora`
  MODIFY `id_Editora` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `livro`
--
ALTER TABLE `livro`
  MODIFY `id_Livro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `emprestimo`
--
ALTER TABLE `emprestimo`
  ADD CONSTRAINT `emprestimo_ibfk_1` FOREIGN KEY (`cod_Matricu_Aluno`) REFERENCES `aluno` (`cod_Matricu_Aluno`),
  ADD CONSTRAINT `emprestimo_ibfk_2` FOREIGN KEY (`id_Livro`) REFERENCES `livro` (`id_Livro`);

--
-- Constraints for table `livro`
--
ALTER TABLE `livro`
  ADD CONSTRAINT `livro_ibfk_1` FOREIGN KEY (`id_Autor`) REFERENCES `autores` (`id_Autor`),
  ADD CONSTRAINT `livro_ibfk_2` FOREIGN KEY (`id_Editora`) REFERENCES `editora` (`id_Editora`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
