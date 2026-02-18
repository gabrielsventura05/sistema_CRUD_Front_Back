-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 17/01/2026 às 15:20
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `sistema_crud`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `nome` varchar(40) NOT NULL,
  `email` varchar(40) NOT NULL,
  `senha` varchar(40) NOT NULL,
  `telefone` varchar(30) NOT NULL,
  `sexo` varchar(15) NOT NULL,
  `data_nasc` date NOT NULL,
  `endereco` varchar(40) NOT NULL,
  `cidade` varchar(30) NOT NULL,
  `estado` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`id`, `nome`, `email`, `senha`, `telefone`, `sexo`, `data_nasc`, `endereco`, `cidade`, `estado`) VALUES
(1, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '', '19992419361', 'masculino', '0000-00-00', 'Rua Coghi, 38', 'ARARAS', 'SP'),
(2, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '', '19992419361', 'masculino', '0000-00-00', 'Rua Coghi, 38', 'ARARAS', 'SP'),
(3, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '', '19992419362', 'masculino', '0000-00-00', 'Rua Coghi, 38', 'ARARAS', 'SP'),
(4, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '', '19992419361', 'masculino', '0000-00-00', 'Rua Coghi, 38', 'ARARAS', 'SP'),
(5, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '', '19992419361', 'masculino', '0000-00-00', 'Rua Coghi, 38', 'ARARAS', 'SP'),
(6, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '', '19992419361', 'masculino', '0000-00-00', 'Rua Coghi, 38', 'ARARAS', 'SP'),
(7, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '', '19992419361', 'masculino', '1995-05-15', 'Rua Coghi, 38', 'ARARAS', 'SP'),
(16, 'Gabriel  Ventura', 'gaventura-1995@gmail.com', '1234', '19992419361', 'masculino', '1995-05-15', 'Rua Coghi', 'ARARAS', '19992419361'),
(20, 'Silvio - du', 'silvio-du@hotmail.com', '123434', '19999999', 'masculino', '2026-01-10', 'Rua Vivaldi n 77', 'Araras', '19999999'),
(21, 'joao', 'joao@email.com', '81dc9bdb52d04dc20036dbd8313ed055', '2222222', 'masculino', '2002-02-02', 'rua das arvora, n24', 'ARARAS', 'SP'),
(22, 'fulano', 'fulano@hotmail.com', '6d408c0ebfcf946812674a13a0bf3cf2', '1111222', 'masculino', '1995-06-15', 'rua 2, n10', 'leme', 'sp'),
(24, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2005-11-17', 'Rua Coghi', 'ARARAS', 'SP'),
(25, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2005-11-17', 'Rua Coghi', 'ARARAS', 'SP'),
(26, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2026-01-20', 'Rua Coghi', 'ARARAS', 'SP'),
(27, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2026-01-20', 'Rua Coghi', 'ARARAS', 'SP'),
(28, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2026-01-20', 'Rua Coghi', 'ARARAS', 'SP'),
(29, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2026-01-20', 'Rua Coghi', 'ARARAS', 'SP'),
(30, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '81dc9bdb52d04dc20036dbd8313ed055', '19992419361', 'masculino', '2002-02-02', 'Rua Coghi', 'ARARAS', 'SP'),
(31, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2002-02-02', 'Rua Coghi', 'ARARAS', 'SP'),
(32, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2002-02-02', 'Rua Coghi', 'ARARAS', 'SP'),
(33, 'Gabriel  Simioni Ventu', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2002-02-02', 'Rua Coghi', 'ARARAS', '19992419361'),
(35, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '6d408c0ebfcf946812674a13a0bf3cf2', '19992419361', 'masculino', '2001-01-01', 'Rua Coghi', 'ARARAS', 'SP'),
(36, 'Gabriel  Simioni Ventu', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2001-01-01', 'Rua Coghi', 'ARARAS', '19992419361'),
(37, 'Gabriel  Simion', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2201-01-01', 'Rua Coghi', 'ARARAS', '19992419361'),
(38, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2002-02-14', 'Rua Coghi', 'ARARAS', 'SP'),
(39, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '107350ad07e17c348489df8f329bf3ac', '19992419361', 'masculino', '2002-02-14', 'Rua Coghi', 'ARARAS', 'SP'),
(40, 'amanda', 'amadinha@gmail.com', '0f4004e836509904e0005999a4fadc48', '66665555', 'feminino', '2001-01-01', 'Rua Coghi', 'ARARAS', 'SP'),
(41, 'Gabriel  Simioni Ventura', 'gaventura-1995@hotmail.com', '81dc9bdb52d04dc20036dbd8313ed055', '19992419361', 'masculino', '2001-01-01', 'Rua Coghi', 'ARARAS', '19992419361');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
