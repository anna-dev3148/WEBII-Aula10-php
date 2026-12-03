-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 03/12/2026 às 23:51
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
-- Banco de dados: `barrefertas`
--
CREATE DATABASE IF NOT EXISTS `barrefertas` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `barrefertas`;

-- --------------------------------------------------------

--
-- Estrutura para tabela `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_oferta` int(11) NOT NULL,
  `comentario` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `comentarios`
--

INSERT INTO `comentarios` (`id`, `id_usuario`, `id_oferta`, `comentario`) VALUES
(1, 1, 1, 'Eu amei esse papel, muito bom !!!!11'),
(2, 1, 2, 'Gente, borracha simples, mas cumpre com o prometido :)'),
(3, 1, 3, 'Achei caro, mas depois vi quer era muitos 😂'),
(4, 2, 1, 'Não gostei, pessimas'),
(5, 2, 2, 'Boa!!!!'),
(6, 2, 3, 'Lapis de escrever');

-- --------------------------------------------------------

--
-- Estrutura para tabela `ofertas`
--

CREATE TABLE `ofertas` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `descricao` varchar(500) NOT NULL,
  `foto` varchar(200) NOT NULL,
  `link` varchar(300) NOT NULL,
  `valor` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `ofertas`
--

INSERT INTO `ofertas` (`id`, `id_usuario`, `nome`, `descricao`, `foto`, `link`, `valor`) VALUES
(1, 1, 'Papel Chamex', 'Chamex A4 75 garante excelente performance em equipamentos e impressoras de alta velocidade. O teste foi realizado em laboratórios da Chamex nos EUA. Nesse teste, são impressos, continuamente, 10.000 folhas de papel em impressoras de alto volume e é aceitável 1 atolamento a cada 10.000 cópias. Foram efetuados em equipamento multifuncional com velocidade de 180 páginas por minuto.  99% de não atolamento  Para excelência nos resultados, é necessário que o papel seja armazenado em local adequado, i', 'chamex.jpg', 'https://www.amazon.com.br/dp/B01CZXF4XW?lv=shuf&channelId=425&plpRedirect=mhFallback', 32.09),
(2, 1, 'Borracha Mercur', 'As borrachas de apagar naturais são produzidas a partir do látex das seringueiras, uma matéria-prima renovável, que se regenera na natureza. Elas têm em sua composição o fáctis, que proporciona maior maciez. Ele permite que fragmentos da borracha se soltem na hora de apagar e que não borre o grafite.   Macia,melhor apagabilidade Produzida em borracha natural Contém látex natural em sua composição, por isso, deve ser evitado por pessoas que apresentam sensibilidade ao material Manter em ambiente ', 'borracha.webp', 'https://www.mercadolivre.com.br/borracha-branca-n20-mercur-record-20-branca-a-unidade/up/MLBU3367484224?pdp_filters=item_id%3AMLB5586800576&from=gshop&matt_tool=26485351&matt_word=&matt_source=google&matt_campaign_id=22090354022&matt_ad_group_id=191786749321&matt_match_type=&matt_network=g&matt_devi', 10.57),
(3, 1, 'Lapis Generico', 'O Kit Lápis Preto Faber Castell Sextavado Nº2 Max Com 30 Unid é a escolha perfeita para quem busca qualidade e durabilidade. Este conjunto de lápis de grafite HB, da renomada marca Faber-Castell, é ideal para uso escolar, artístico ou profissional. O formato sextavado proporciona um manuseio confortável, enquanto a graduação HB oferece um traço consistente e de ótima visibilidade. Além disso, o modelo 1205SM Max é conhecido por sua resistência e longa vida útil. Com 30 unidades por embalagem, es', 'lapis.webp', 'https://www.mercadolivre.com.br/kit-lapis-preto-faber-castell-sextavado-n2-max-com-30-unid/p/MLB24376158?pdp_filters=item_id%3AMLB3445843139&from=gshop&matt_tool=19966905&matt_word=&matt_source=google&matt_campaign_id=22090193669&matt_ad_group_id=174661941324&matt_match_type=&matt_network=g&matt_dev', 57.63);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `senha` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`) VALUES
(1, 'Anna Silva', 'anna@gmail.com', '1234'),
(2, 'Leticia', 'leticia@gmail.com', '1234');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `ofertas`
--
ALTER TABLE `ofertas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `ofertas`
--
ALTER TABLE `ofertas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
