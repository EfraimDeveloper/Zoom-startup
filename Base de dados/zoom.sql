-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 04-Out-2022 às 12:58
-- Versão do servidor: 10.4.22-MariaDB
-- versão do PHP: 8.1.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `zoom`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `cadastro`
--

CREATE TABLE `cadastro` (
  `id` int(11) NOT NULL,
  `Nome` varchar(50) DEFAULT NULL,
  `Email` varchar(50) DEFAULT NULL,
  `senha` varchar(32) NOT NULL,
  `DATA` date DEFAULT NULL,
  `Aceito` varchar(50) DEFAULT NULL,
  `Sexo` enum('M','F','E') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `cadastro`
--

INSERT INTO `cadastro` (`id`, `Nome`, `Email`, `senha`, `DATA`, `Aceito`, `Sexo`) VALUES
(1, 'efraim luis marcelino', 'efraim@gmail.com', 'b59c67bf196a4758191e42f76670ceba', '2022-09-21', 'on', 'M'),
(2, 'Alice', 'alice@gmail.com', 'd46e1fcf4c07ce4a69ee07e4134bcef1', '2022-09-13', 'on', 'M');

-- --------------------------------------------------------

--
-- Estrutura da tabela `chat`
--

CREATE TABLE `chat` (
  `id` int(11) NOT NULL,
  `Usuario` varchar(50) DEFAULT NULL,
  `msg` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `chat`
--

INSERT INTO `chat` (`id`, `Usuario`, `msg`) VALUES
(1, 'maria@gmail.com', ''),
(2, 'maria@gmail.com', 'ddd'),
(3, 'maria@gmail.com', 'ddddddddd'),
(4, 'maria@gmail.com', 'aaaaaaaaaaaaaaaaa'),
(5, 'maria@gmail.com', 'Aleluia'),
(6, 'maria@gmail.com', 'Amém'),
(7, 'efraim@gmail.com', 'falai'),
(8, 'maria@gmail.com', 'kkkkk estou muito feliz'),
(9, 'efraim@gmail.com', 'eu tambem'),
(10, 'maria@gmail.com', 'kkkkkkk'),
(11, 'efraim@gmail.com', 'Pode falar wy'),
(12, 'efraim@gmail.com', 'Voce eu sou efraim.\r\n'),
(13, 'maria@gmail.com', 'Isso não é meu problema...'),
(14, 'maria@gmail.com', 'sssssssssss');

-- --------------------------------------------------------

--
-- Estrutura da tabela `compra`
--

CREATE TABLE `compra` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `Data_comp` date NOT NULL,
  `Kms_comp` float DEFAULT NULL,
  `Estado_comp` varchar(20) NOT NULL,
  `Valor_aqui` int(11) NOT NULL,
  `Valor_entrada` int(11) NOT NULL,
  `Tipo_aqui` varchar(30) DEFAULT NULL,
  `Data_in` date DEFAULT NULL,
  `data_fi` date DEFAULT NULL,
  `Valor_prest` int(11) DEFAULT NULL,
  `Data_un` date DEFAULT NULL,
  `Data_pr` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `compra`
--

INSERT INTO `compra` (`id`, `id_usuario`, `Data_comp`, `Kms_comp`, `Estado_comp`, `Valor_aqui`, `Valor_entrada`, `Tipo_aqui`, `Data_in`, `data_fi`, `Valor_prest`, `Data_un`, `Data_pr`) VALUES
(1, 1, '2022-10-12', 5234, 'Usado', 456, 666, '1', '2022-10-20', '2022-10-20', 546456, '2022-10-07', '2022-10-27'),
(2, 1, '2022-10-12', 5234, 'Usado', 456, 666, '1', '2022-10-20', '2022-10-20', 546456, '2022-10-07', '2022-10-27'),
(3, 1, '2022-10-03', 65, 'Usado', 456, 666, 'Crédito', '2022-10-06', '2022-10-05', 0, '2022-10-05', '2022-10-15'),
(4, 1, '2022-10-03', 65, 'Usado', 456, 666, 'Crédito', '2022-10-06', '2022-10-05', 0, '2022-10-05', '2022-10-15'),
(5, 1, '2022-10-05', 0, 'Usado', 456, 780, 'Crédito', '2022-10-19', '0000-00-00', 2147483647, '0000-00-00', '2022-10-06'),
(6, 1, '2022-10-05', 0, 'Usado', 456, 780, 'Crédito', '2022-10-19', '0000-00-00', 2147483647, '0000-00-00', '2022-10-06');

-- --------------------------------------------------------

--
-- Estrutura da tabela `condutor`
--

CREATE TABLE `condutor` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `nome` varchar(50) DEFAULT NULL,
  `morada` varchar(50) DEFAULT NULL,
  `codigo` int(11) DEFAULT NULL,
  `telefone` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `condutor`
--

INSERT INTO `condutor` (`id`, `id_usuario`, `nome`, `morada`, `codigo`, `telefone`) VALUES
(1, 1, 'efraim ', 'kilamba', 44, 945104361),
(2, 1, '', '', 0, 0),
(3, 1, '', '', 0, 0),
(4, 1, '', '', 0, 0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `documento`
--

CREATE TABLE `documento` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `Bi` date DEFAULT NULL,
  `Livrete` date DEFAULT NULL,
  `Carta` date DEFAULT NULL,
  `Seguro` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `estacionamento`
--

CREATE TABLE `estacionamento` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `Posicao` varchar(50) DEFAULT NULL,
  `matricula` varchar(10) DEFAULT NULL,
  `est_data` date DEFAULT NULL,
  `tempo` time DEFAULT NULL,
  `valor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `financiamento`
--

CREATE TABLE `financiamento` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `data_fi` date DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `motivo` varchar(50) DEFAULT NULL,
  `valor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `frotas`
--

CREATE TABLE `frotas` (
  `id` int(11) NOT NULL,
  `Frotas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `multa`
--

CREATE TABLE `multa` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `data_m` date DEFAULT NULL,
  `matricula` varchar(10) DEFAULT NULL,
  `acausa` varchar(50) DEFAULT NULL,
  `valor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `pagamento`
--

CREATE TABLE `pagamento` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `data_p` date DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `motivo` varchar(50) DEFAULT NULL,
  `valor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `receita`
--

CREATE TABLE `receita` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `data_g` date DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `descricao` varchar(50) DEFAULT NULL,
  `valor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `reembolso`
--

CREATE TABLE `reembolso` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `data_r` date DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `motivo` varchar(50) DEFAULT NULL,
  `valor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `seguro`
--

CREATE TABLE `seguro` (
  `id_usuario` int(11) DEFAULT NULL,
  `matricula` varchar(10) DEFAULT NULL,
  `marca` varchar(50) DEFAULT NULL,
  `modelo` varchar(50) DEFAULT NULL,
  `Seguradora` varchar(50) DEFAULT NULL,
  `Nome` varchar(50) NOT NULL,
  `telefone` int(11) NOT NULL,
  `senha` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `seguro`
--

INSERT INTO `seguro` (`id_usuario`, `matricula`, `marca`, `modelo`, `Seguradora`, `Nome`, `telefone`, `senha`) VALUES
(1, NULL, 'Austin', 'California', 'Ensa Seguros', 't', 2147483647, '356a192b791'),
(1, NULL, 'Austin', 'California', 'Ensa Seguros', 't', 2147483647, '356a192b791');

-- --------------------------------------------------------

--
-- Estrutura da tabela `veiculo`
--

CREATE TABLE `veiculo` (
  `id` int(11) NOT NULL,
  `veiculo` varchar(50) DEFAULT NULL,
  `id_usuario` int(11) NOT NULL,
  `Nome` varchar(50) DEFAULT NULL,
  `Marca` varchar(50) DEFAULT NULL,
  `Modelo` varchar(50) DEFAULT NULL,
  `Matricula` varchar(50) DEFAULT NULL,
  `Ano` year(4) DEFAULT NULL,
  `Chassi` varchar(50) DEFAULT NULL,
  `Documento` varchar(50) DEFAULT NULL,
  `Tipo_comb` varchar(50) DEFAULT NULL,
  `cap_dep` varchar(50) DEFAULT NULL,
  `Unidade` varchar(50) DEFAULT NULL,
  `Obs` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `veiculo`
--

INSERT INTO `veiculo` (`id`, `veiculo`, `id_usuario`, `Nome`, `Marca`, `Modelo`, `Matricula`, `Ano`, `Chassi`, `Documento`, `Tipo_comb`, `cap_dep`, `Unidade`, `Obs`) VALUES
(1, 'Ensa Seguros', 1, 'efraim ', 'Acura', 'Corolla', 'LD 20-45-fm', 2002, 'ccccc', 'livrete', 'gasolina', '90', 'Quilómetros(kms)', '');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `cadastro`
--
ALTER TABLE `cadastro`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `compra`
--
ALTER TABLE `compra`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `condutor`
--
ALTER TABLE `condutor`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `documento`
--
ALTER TABLE `documento`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `estacionamento`
--
ALTER TABLE `estacionamento`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `financiamento`
--
ALTER TABLE `financiamento`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `frotas`
--
ALTER TABLE `frotas`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `multa`
--
ALTER TABLE `multa`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `pagamento`
--
ALTER TABLE `pagamento`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `receita`
--
ALTER TABLE `receita`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `reembolso`
--
ALTER TABLE `reembolso`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `veiculo`
--
ALTER TABLE `veiculo`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `cadastro`
--
ALTER TABLE `cadastro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `chat`
--
ALTER TABLE `chat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `compra`
--
ALTER TABLE `compra`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `condutor`
--
ALTER TABLE `condutor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `documento`
--
ALTER TABLE `documento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de tabela `estacionamento`
--
ALTER TABLE `estacionamento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `financiamento`
--
ALTER TABLE `financiamento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `frotas`
--
ALTER TABLE `frotas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `multa`
--
ALTER TABLE `multa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pagamento`
--
ALTER TABLE `pagamento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `receita`
--
ALTER TABLE `receita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `reembolso`
--
ALTER TABLE `reembolso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `veiculo`
--
ALTER TABLE `veiculo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
