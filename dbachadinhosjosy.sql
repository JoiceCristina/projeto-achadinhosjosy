-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `dbachadinhosjosy`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`) VALUES
(1, 'Beleza'),
(2, 'Moda'),
(3, 'Casa'),
(4, 'Tecnologia'),
(5, 'Acessórios'),
(6, 'Outros');

-- --------------------------------------------------------

--
-- Estrutura para tabela `favoritos`
--

DROP TABLE IF EXISTS `favoritos`;
CREATE TABLE IF NOT EXISTS `favoritos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int NOT NULL,
  `produto_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario_id` (`usuario_id`,`produto_id`),
  KEY `fk_favoritos_produtos` (`produto_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `favoritos`
--

INSERT INTO `favoritos` (`id`, `usuario_id`, `produto_id`) VALUES
(4, 1, 1),
(7, 3, 4),
(8, 4, 5);

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

DROP TABLE IF EXISTS `produtos`;
CREATE TABLE IF NOT EXISTS `produtos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(150) NOT NULL,
  `descricao` text,
  `preco` decimal(10,2) NOT NULL,
  `preco_outros` decimal(10,2) NOT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `loja` varchar(100) DEFAULT NULL,
  `link` varchar(500) DEFAULT NULL,
  `categoria_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_produtos_categorias` (`categoria_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `preco`, `preco_outros`, `imagem`, `loja`, `link`, `categoria_id`) VALUES
(1, 'SAMSUNG Celular Samsung Galaxy A57 5G 8GB RAM 6, 7\" Câm Tripla + Selfie 12MP', 'O Samsung Galaxy A57 lilás redefine a eficiência para quem busca um dispositivo ágil e moderno. Equipado com a tecnologia 5G e 8GB de RAM, este smartphone assegura uma navegação fluida e multitarefa sem interrupções. Seu armazenamento interno de 128GB\r\noferece o espaço ideal para fotos e aplicativos essenciais. O diferencial dele é a experiência visual na tela Super AMOLED+ de 6,7\", que entrega cores vibrantes e nitidez sob qualquer iluminação. Para capturas precisas, a câmera traseira tripla conta com sensor principal de 50MP, ultra wide de 12MP e macro de 5MP, além da frontal de 12MP. Potencializado por recursos Al que otimizam o uso diário, o aparelho garante longevidade com até 6 atualizações de sistema operacional e 6 anos de atualizações de segurança. O carregamento rápido completa o conjunto, mantendo você sempre conectado. Além disso, conta com recursos avançados de resolução da tela para proporcionar uma experiência completa.', 2065.39, 2344.98, '1797080985_c0bd2fa43f018648fee0.jpeg', 'Magalu', 'https://s.shopee.com.br/8KrmifNMSG', 4),
(2, 'KIT BODY SPLASH MASCULINO BARBARIUS E MIDTOWN 200ML - PRIMACIAL PERFUME FRESCO AMADEIRADO', 'Kit Body Splash Masculino Midtown + Barbarius 200ml\r\nPerfume Masculino Fresco | Perfume Masculino de\r\nPresença\r\nUma combinação que entrega o melhor da perfumaria masculina moderna: frescor, elegância e presença. Esse kit une duas fragrâncias que se complementam perfeitamente, uma mais limpa e sofisticada, outra mais intensa e marcante. Ideal para homens que querem estar sempre cheirosos, com aquele aroma de banho tomado + perfume de homem bem cuidado.', 80.66, 84.90, '1797268062_5b48896033acbdfe3815.jpeg', 'Primacial', 'https://s.shopee.com.br/BW99fBD6A', 1),
(3, 'Carrinho Rolimã Zig Zag Car Roda com Led Infantil - Castela', 'Carrinho Com Luz nas Rodinhas - Diversão e Aventura para Toda a Família!\r\nCom um design moderno e seguro, O Carrinho ajuda no desenvolvimento da coordenação motora e do equilíbrio das crianças enquanto elas se divertem a toda velocidade. O melhor de tudo? Não precisa de pilhas ou baterias! Basta girar o volante de um lado para o outro e pronto: o carrinho aceleração com a força do movimento, oferecendo diversão\r\nIdeal para crianças que adoram ação e desafios, é a forma perfeita\r\nEquipado com apoio antiderrapante para os pés e rodinhas com iluminação em LED, o Car oferece uma experiência de brincadeira segura e empolgante. Seu design anatômico proporciona conforto durante a condução.', 232.75, 249.99, '1797268393_77dfd9783974405de361.jpeg', 'Shantou Ecommerce', 'https://s.shopee.com.br/8fUhHKI3OD', 6),
(4, '350W Bicicleta Drift Elétrica Infantil 6,5\" E 8\" Bluetooth Com Kit De Proteção Bivolt', 'Duas opções de tamanho: 6,5 polegadas e 8\r\npolegadas\r\nDisplay de alta definição, visualização clara do nível\r\nde bateria\r\nKit com capacete e equipamentos de proteção\r\ninclusos\r\nPneus de borracha maciça, alta aderência e resistência anti-explosão\r\nAssento ergonômico com design anti-derrapante lateral\r\nBluetooth integrado para maior diversão no uso\r\nAlta manobrabilidade, permite realizar drifts com\r\nfacilidade\r\n7 Tempos de carregamento: Primeira carga--12 horas;\r\nRecarga após uso normal --3 a 5 horas', 1135.33, 1299.00, '1797268822_4d6f6f3bae111992fea9.jpeg', 'luckyfuturestoreltdaluck', 'https://s.shopee.com.br/70MTIIf7Xx', 6),
(5, 'Conjunto Mala De Viagem 10KG E Frasqueira Cadeado TSA Roda Dupla 360° PROMOÇÃO', 'O conjunto de mala de viagem de 10kg com frasqueira é perfeito para acompanhar você em viagens curtas, passeios e finais de semana.\r\n\r\nMala com capacidade de até 10kg.\r\nFrasqueira para organizar seus itens pessoais.\r\nCadeado TSA para mais segurança.\r\nRodas duplas com giro 360° para facilitar o transporte.\r\nDesign moderno e funcional.\r\n\r\nMais organização, praticidade e conforto para levar tudo o que você precisa!', 161.50, 169.99, '1797285362_17a653c97b4901e96541.jpeg', 'LYSSA BR', 'https://s.shopee.com.br/6q3363IHJ9', 5),
(6, 'Extensão Filtro De Linha Segurança 5 Tomadas', 'O produto é uma extensão filtro de linha segurança com 5 tomadas.\r\nEste item é destinado para uso relacionado a extensões de linha, oferecendo 5 tomadas para atender às necessidades de conexão.\r\nEste produto é exatamente como descrito, sem adições ou suposições extras. Utilize-o conforme suas necessidades de extensão de linha.', 32.00, 36.36, '1797285674_07d02fa76be949c111fc.jpeg', 'M&D Brasil Atacadista', 'https://vt.tiktok.com/ZS9aNdyvrubfc-9GASy/', 3);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `data_nascimento` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `usuario`, `senha`, `data_nascimento`) VALUES
(1, 'Joice C S Marques', 'joice', '$2y$10$LphXpEUAjUyfDye07kQb....PsUbGQoDR5R1a8FjMgL2SqvNagpK.', '2006-12-23'),
(2, 'admin', 'admin', '$2y$10$ZcAZGZVYgAZEa2H5KwPsqOzNvsWlT9rQYQeVpW2N7c.9VQ/8wEgRK', '2000-12-01'),
(3, 'Josy Soares', 'josy', '$2y$10$EtgR0WUmgoe2j9jaES6YV.mVDiluATNAOuftev5XuiJuCC0qRITXW', '1990-08-02'),
(4, 'Cleide Dantas Moreira', 'cleide', '$2y$10$Va86MkpssO9DjjXADzDMYuBWOnmaQ2b68zgFcdyoUuZbfY2.bv/Au', '1963-12-01');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
