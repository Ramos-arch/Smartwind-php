-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 02/12/2025 às 01:00
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `sistema_usuarios`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `conteudos_paginas`
--

CREATE TABLE `conteudos_paginas` (
  `id` int(11) NOT NULL,
  `pagina` varchar(50) NOT NULL,
  `secao` varchar(100) NOT NULL,
  `campo` varchar(100) NOT NULL,
  `conteudo` text NOT NULL,
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `conteudos_paginas`
--

INSERT INTO `conteudos_paginas` (`id`, `pagina`, `secao`, `campo`, `conteudo`, `data_atualizacao`) VALUES
(1, 'index', 'carousel', 'slide1_titulo', 'EFICIÊNCIA, SUSTENTABILIDADE E ECONOMIZAR!', '2025-12-01 21:54:03'),
(2, 'index', 'carousel', 'slide1_texto', 'A Smartwind oferece um plano completo de instalação e manutenção de ar-condicionado, garantindo conforto, eficiência e maior durabilidade dos equipamentos. Além disso, a empresa realiza a instalação de placas solares, permitindo reduzir significativamente a conta de energia enquanto promove práticas sustentáveis. Com soluções integradas e econômicas, a Smartwind ajuda você a aproveitar o máximo de eficiência energética no seu dia a dia.', '2025-12-01 22:04:59'),
(3, 'index', 'carousel', 'slide2_titulo', 'POR QUE DECIDIMOS REALIZAR ESSA AÇÃO?', '2025-12-01 20:58:01'),
(4, 'index', 'carousel', 'slide2_texto', 'Nossa proposta é promover uma transformação importante ao trocar a energia tradicional por uma alternativa mais eficiente e sustentável: a energia solar fotovoltaica. Essa mudança possibilita uma redução significativa de custos, além de oferecer maior independência energética. O investimento proporciona um retorno financeiro sustentável, simultaneamente produz benefícios ambientais de longa duração.', '2025-12-01 20:58:01'),
(5, 'index', 'sobre', 'titulo', 'Sobre Nós', '2025-12-01 20:58:01'),
(6, 'index', 'sobre', 'texto', 'A Smart Wind é uma empresa especializada na instalação e manutenção de sistemas de ar-condicionado movidos a energia solar. Empregamos energia limpa em nossos serviços para diminuir os custos dos nossos clientes, assegurar a sustentabilidade e o conforto térmico, além de proporcionar condições energéticas mais vantajosas.', '2025-12-01 20:58:01'),
(7, 'index', 'marcas', 'titulo', 'Marcas com qual TRABALHAMOS', '2025-12-01 20:58:01'),
(8, 'index', 'marcas', 'texto', 'Somos habilitados em todas as marcas de ar-condicionado e ESPECIALIZADAS nas PRINCIPAIS MARCAS do mercado.', '2025-12-01 20:58:01'),
(9, 'produtos', 'plano1', 'titulo', 'MANUTENÇÃO E INSTALAÇÃO', '2025-12-01 20:58:01'),
(10, 'produtos', 'plano1', 'texto', 'Nosso plano oferece INSTALAÇÃO E MANUTENÇÃO dos aparelhos em sua empresa, garantindo tudo que sua empresa precisa para que os ar-condicionados de sua corporação mantenha-se em pleno funcionamento, utilizando-se da energia solar. Entrgando:', '2025-12-01 20:58:01'),
(11, 'produtos', 'plano1', 'item1', 'instalação especializada', '2025-12-01 20:58:01'),
(12, 'produtos', 'plano1', 'item2', 'manutenção a cada dois meses', '2025-12-01 20:58:01'),
(13, 'produtos', 'plano1', 'item3', 'revisão anual com limpeza', '2025-12-01 20:58:01'),
(14, 'produtos', 'plano1', 'item4', 'manutenção preventiva', '2025-12-01 20:58:01'),
(15, 'produtos', 'plano2', 'titulo', 'PLACAS SOLARES', '2025-12-01 20:58:01'),
(16, 'produtos', 'plano2', 'texto', 'Além disso, o plano também inclui uma parceria da SmartWind com a empresa de eneriga solar de taubaté SOLAR FUTURO. Assim, empresas que assinarem nossos serviço, receberão descontos de até 30% na aquicisão de quaisquer placas solares com a empresa da SOLAR.', '2025-12-01 20:58:01'),
(17, 'produtos', 'plano2', 'item1', 'Parceria exclusiva com a SOLAR FUTURO', '2025-12-01 20:58:01'),
(18, 'produtos', 'plano2', 'item2', 'Descontos de até 30% na compra das placas', '2025-12-01 20:58:01'),
(19, 'produtos', 'plano2', 'item3', 'Atendimento especializado para empresas', '2025-12-01 20:58:01'),
(20, 'produtos', 'plano2', 'item4', 'Economia na implantação de energia solar', '2025-12-01 20:58:01'),
(21, 'produtos', 'plano3', 'titulo', 'COMPRA DE AR-CONDICIONADO', '2025-12-01 20:58:01'),
(22, 'produtos', 'plano3', 'texto', 'E por fim, o nosso serviço também oferece auxílio na COMPRA DE AR-CONDICIONADO, por meio de uma colaboração entre a SmartWind e a empresa TAUBATEAR. Assim, asqueles que assinarem o serviço receberão descontos exclusivos em todas as compras realizadas na TAUBATEAR.', '2025-12-01 20:58:01'),
(23, 'produtos', 'plano3', 'item1', 'Parceria oficial com a TAUBATEAR', '2025-12-01 20:58:01'),
(24, 'produtos', 'plano3', 'item2', 'Descontos exclusivos em todos os aparelhos', '2025-12-01 20:58:01'),
(25, 'produtos', 'plano3', 'item3', 'Facilidade na compra e suporte especializado', '2025-12-01 20:58:01'),
(26, 'produtos', 'plano3', 'item4', 'Ideal para empresas renovarem a climatização', '2025-12-01 20:58:01');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `cpf_cnpj` varchar(20) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `senha` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `cpf_cnpj`, `telefone`, `senha`, `is_admin`) VALUES
(1, 'ADM', 'smartwind.official@gmail.com', '12.345.678/0001-90', '(12) 2095-7000', '$2y$10$jUz473SFmpCThLWP5XhUbOK8t8Sbbmw.Gzid1TrIxK/.XndcQb/5S', 1),
(2, 'Teste', 'teste@gmail.com', '55.821.904/0001-63', '(31) 98722-5140', '$2y$10$fKenoo92eFF3bMoMVx8CHONb/7n1WlQrZRyUbYwZB9Mo9ROrHYv8.', 0),
(3, 'Teste1', 'teste1@gmail.com', '73.912.540/0001-87', '(21) 98230-4476', '$2y$10$/GIgzUvmomUcMdAbVk6lIufhMWIYh6rLJGCjKs0mxYIZ0fOdkeNEC', 0),
(4, 'Teste2', 'teste2@gmail.com', '28.456.901/0001-12', '(11) 97845-3201', '$2y$10$UmyOLdOJyTz28Kh4fEE4BumpKkSLGpz/McatBLSklx/5o9BhHnwA6', 0),
(5, 'Teste3', 'teste3@gmail.com', '19.304.768/0001-54', '(41) 98566-2094', '$2y$10$rlin4bMjPskeyPGGf1y5G.s4jk3huXC2xCmVc2n1v3tswXSP6tDcm', 0);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `conteudos_paginas`
--
ALTER TABLE `conteudos_paginas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pagina_secao_campo` (`pagina`,`secao`,`campo`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `cpf_cnpj` (`cpf_cnpj`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `conteudos_paginas`
--
ALTER TABLE `conteudos_paginas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
