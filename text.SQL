-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 07:16 AM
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
-- Database: `oficina_preparacao`
--

-- --------------------------------------------------------

--
-- Table structure for table `carros`
--

CREATE TABLE `carros` (
  `id_carro` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `modelo` varchar(50) NOT NULL,
  `ano_fabricacao` int(4) DEFAULT NULL,
  `ano_modelo` int(4) DEFAULT NULL,
  `cor` varchar(30) DEFAULT NULL,
  `placa` varchar(10) NOT NULL,
  `vin` varchar(30) DEFAULT NULL,
  `motorizacao` varchar(50) DEFAULT NULL,
  `combustivel` enum('Gasolina','Etanol','Flex','Diesel','Metanol') DEFAULT 'Gasolina',
  `observacoes` text DEFAULT NULL,
  `foto_carro` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carros`
--

INSERT INTO `carros` (`id_carro`, `id_cliente`, `marca`, `modelo`, `ano_fabricacao`, `ano_modelo`, `cor`, `placa`, `vin`, `motorizacao`, `combustivel`, `observacoes`, `foto_carro`) VALUES
(2, 1, 'GM', 'ASTRA', NULL, 2007, NULL, 'ABC7K897', NULL, '2.2 Turbo', 'Gasolina', NULL, NULL),
(3, 1, 'volkswagen', 'voyage', NULL, 1985, NULL, 'ABC7K896', NULL, '1.8 TURBO ', 'Gasolina', NULL, 'uploads/ab4549488a554261052e3dc32be5bcb8.jpg'),
(4, 1, 'HONDA', 'CIVIC', NULL, 2006, NULL, 'ABC7K895', NULL, 'K24 ASPIRADO ', 'Gasolina', NULL, 'uploads/305d53d84164f58b7cc8bead870b9a5a.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cpf_cnpj` varchar(20) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `endereco` text DEFAULT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nome`, `cpf_cnpj`, `telefone`, `email`, `endereco`, `data_cadastro`) VALUES
(1, 'Lucas Matias Fontoura', '05342690417', '61 982376870', 'lucas.matias.fontoura@gmail.com', 'Paranoa, perto do restaurante comunitario.', '2025-11-19 03:55:21');

-- --------------------------------------------------------

--
-- Table structure for table `itens_projeto_pecas`
--

CREATE TABLE `itens_projeto_pecas` (
  `id_item_peca` int(11) NOT NULL,
  `id_projeto` int(11) NOT NULL,
  `id_peca` int(11) NOT NULL,
  `quantidade` int(11) DEFAULT 1,
  `valor_unitario_cobrado` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `itens_projeto_servicos`
--

CREATE TABLE `itens_projeto_servicos` (
  `id_item_servico` int(11) NOT NULL,
  `id_projeto` int(11) NOT NULL,
  `id_servico` int(11) NOT NULL,
  `qtd_horas` decimal(5,2) DEFAULT 1.00,
  `valor_cobrado` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pecas`
--

CREATE TABLE `pecas` (
  `id_peca` int(11) NOT NULL,
  `nome_peca` varchar(100) NOT NULL,
  `fabricante` varchar(50) DEFAULT NULL,
  `codigo_partnumber` varchar(50) DEFAULT NULL,
  `quantidade_estoque` int(11) DEFAULT 0,
  `preco_custo` decimal(10,2) DEFAULT NULL,
  `preco_venda` decimal(10,2) NOT NULL,
  `localizacao_estoque` varchar(50) DEFAULT NULL,
  `foto_peca` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pecas`
--

INSERT INTO `pecas` (`id_peca`, `nome_peca`, `fabricante`, `codigo_partnumber`, `quantidade_estoque`, `preco_custo`, `preco_venda`, `localizacao_estoque`, `foto_peca`) VALUES
(1, 'FT 300', 'fuel tech', NULL, 1, NULL, 3750.00, NULL, NULL),
(2, 'TURBO .40', 'GARRET', NULL, 10, NULL, 1500.00, NULL, NULL),
(3, 'TURBO .50', 'ZR', NULL, 10, NULL, 1750.00, NULL, 'uploads/4a42f3ca2779d5bcfffb262e9183eb69.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `projetos`
--

CREATE TABLE `projetos` (
  `id_projeto` int(11) NOT NULL,
  `id_carro` int(11) NOT NULL,
  `titulo_projeto` varchar(150) NOT NULL,
  `descricao_detalhada` text DEFAULT NULL,
  `data_inicio` date NOT NULL,
  `data_previsao_fim` date DEFAULT NULL,
  `data_conclusao` date DEFAULT NULL,
  `status` enum('orcamento','aguardando_pecas','em_execucao','dyno_tuning','finalizado') DEFAULT 'orcamento',
  `valor_total_projeto` decimal(10,2) DEFAULT 0.00,
  `foto_projetos` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projetos`
--

INSERT INTO `projetos` (`id_projeto`, `id_carro`, `titulo_projeto`, `descricao_detalhada`, `data_inicio`, `data_previsao_fim`, `data_conclusao`, `status`, `valor_total_projeto`, `foto_projetos`) VALUES
(2, 2, 'forjar', 'forjar miolo (biela e biela)', '2025-08-19', '2025-11-18', NULL, 'orcamento', 0.00, NULL),
(3, 3, 'stage 3, down pipe', 'escape dimensionado, turbo, velas, bicos, filtros', '2025-09-17', '2025-11-20', NULL, 'orcamento', 0.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `servicos`
--

CREATE TABLE `servicos` (
  `id_servico` int(11) NOT NULL,
  `nome_servico` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `valor_hora_base` decimal(10,2) NOT NULL,
  `tempo_estimado_padrao` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `servicos`
--

INSERT INTO `servicos` (`id_servico`, `nome_servico`, `descricao`, `valor_hora_base`, `tempo_estimado_padrao`) VALUES
(1, 'instalação de ft 300 + chicote', NULL, 345.50, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `nivel_acesso` enum('admin','preparador','vendedor') DEFAULT 'preparador',
  `status_ativo` tinyint(1) DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de login e controle de acesso';

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nome`, `email`, `senha`, `nivel_acesso`, `status_ativo`, `data_criacao`) VALUES
(1, 'Administrador', 'admin@oficina.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin', 1, '2025-11-19 03:36:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carros`
--
ALTER TABLE `carros`
  ADD PRIMARY KEY (`id_carro`),
  ADD UNIQUE KEY `placa` (`placa`),
  ADD KEY `fk_carro_cliente` (`id_cliente`);

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `cpf_cnpj` (`cpf_cnpj`);

--
-- Indexes for table `itens_projeto_pecas`
--
ALTER TABLE `itens_projeto_pecas`
  ADD PRIMARY KEY (`id_item_peca`),
  ADD KEY `fk_ipp_projeto` (`id_projeto`),
  ADD KEY `fk_ipp_peca` (`id_peca`);

--
-- Indexes for table `itens_projeto_servicos`
--
ALTER TABLE `itens_projeto_servicos`
  ADD PRIMARY KEY (`id_item_servico`),
  ADD KEY `fk_ips_projeto` (`id_projeto`),
  ADD KEY `fk_ips_servico` (`id_servico`);

--
-- Indexes for table `pecas`
--
ALTER TABLE `pecas`
  ADD PRIMARY KEY (`id_peca`);

--
-- Indexes for table `projetos`
--
ALTER TABLE `projetos`
  ADD PRIMARY KEY (`id_projeto`),
  ADD KEY `fk_projeto_carro` (`id_carro`);

--
-- Indexes for table `servicos`
--
ALTER TABLE `servicos`
  ADD PRIMARY KEY (`id_servico`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carros`
--
ALTER TABLE `carros`
  MODIFY `id_carro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `itens_projeto_pecas`
--
ALTER TABLE `itens_projeto_pecas`
  MODIFY `id_item_peca` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `itens_projeto_servicos`
--
ALTER TABLE `itens_projeto_servicos`
  MODIFY `id_item_servico` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pecas`
--
ALTER TABLE `pecas`
  MODIFY `id_peca` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `projetos`
--
ALTER TABLE `projetos`
  MODIFY `id_projeto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `servicos`
--
ALTER TABLE `servicos`
  MODIFY `id_servico` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carros`
--
ALTER TABLE `carros`
  ADD CONSTRAINT `fk_carro_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `itens_projeto_pecas`
--
ALTER TABLE `itens_projeto_pecas`
  ADD CONSTRAINT `fk_ipp_peca` FOREIGN KEY (`id_peca`) REFERENCES `pecas` (`id_peca`),
  ADD CONSTRAINT `fk_ipp_projeto` FOREIGN KEY (`id_projeto`) REFERENCES `projetos` (`id_projeto`) ON DELETE CASCADE;

--
-- Constraints for table `itens_projeto_servicos`
--
ALTER TABLE `itens_projeto_servicos`
  ADD CONSTRAINT `fk_ips_projeto` FOREIGN KEY (`id_projeto`) REFERENCES `projetos` (`id_projeto`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ips_servico` FOREIGN KEY (`id_servico`) REFERENCES `servicos` (`id_servico`);

--
-- Constraints for table `projetos`
--
ALTER TABLE `projetos`
  ADD CONSTRAINT `fk_projeto_carro` FOREIGN KEY (`id_carro`) REFERENCES `carros` (`id_carro`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
