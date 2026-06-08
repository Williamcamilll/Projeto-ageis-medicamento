-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: saude_plus
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `saude_plus`
--

/*!40000 DROP DATABASE IF EXISTS `saude_plus`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `saude_plus` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `saude_plus`;

--
-- Table structure for table `alertas`
--

DROP TABLE IF EXISTS `alertas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `alertas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `medicamento_id` int(10) unsigned NOT NULL,
  `tipo` enum('ESTOQUE','VALIDADE','VENCIDO','CONTROLADO') NOT NULL,
  `mensagem` varchar(255) NOT NULL,
  `resolvido` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_alertas_tipo` (`tipo`),
  KEY `idx_alertas_resolvido` (`resolvido`),
  KEY `fk_alertas_medicamento` (`medicamento_id`),
  CONSTRAINT `fk_alertas_medicamento` FOREIGN KEY (`medicamento_id`) REFERENCES `medicamentos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alertas`
--

LOCK TABLES `alertas` WRITE;
/*!40000 ALTER TABLE `alertas` DISABLE KEYS */;
INSERT INTO `alertas` VALUES (11,2,'VALIDADE','Omeprazol vence em 87 dias.',0,'2026-05-19 23:14:48','2026-05-19 23:14:48'),(12,3,'VALIDADE','Amoxicilina vence em 1 dias.',0,'2026-05-19 23:14:48','2026-05-19 23:14:48'),(13,3,'ESTOQUE','Amoxicilina esta abaixo do estoque minimo.',0,'2026-05-19 23:14:48','2026-05-19 23:14:48'),(14,4,'VALIDADE','Rivotril vence em 53 dias.',0,'2026-05-19 23:14:48','2026-05-19 23:14:48'),(15,4,'CONTROLADO','Rivotril exige acompanhamento especial.',0,'2026-05-19 23:14:48','2026-05-19 23:14:48');
/*!40000 ALTER TABLE `alertas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categorias` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(80) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `controlado` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES (1,'Analgesico','Medicamentos para dor e febre',0,'2026-05-19 23:11:52'),(2,'Gastro','Medicamentos gastricos',0,'2026-05-19 23:11:52'),(3,'Antibiotico','Tratamentos com antimicrobianos',0,'2026-05-19 23:11:52'),(4,'Controlado','Itens com rastreabilidade especial',1,'2026-05-19 23:11:52'),(5,'Suplemento','Vitaminas e suplementos',0,'2026-05-19 23:11:52'),(6,'Medicamento Geral','Categoria padrao para novos cadastros',0,'2026-05-19 23:11:52');
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fornecedores`
--

DROP TABLE IF EXISTS `fornecedores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fornecedores` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  `cnpj` varchar(18) DEFAULT NULL,
  `contato` varchar(120) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `cidade` varchar(80) DEFAULT NULL,
  `uf` char(2) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fornecedores`
--

LOCK TABLES `fornecedores` WRITE;
/*!40000 ALTER TABLE `fornecedores` DISABLE KEYS */;
INSERT INTO `fornecedores` VALUES (1,'Distribuidora Vida','11.111.111/0001-11','Julia Martins','(11) 4000-1000','comercial@vida.com','Sao Paulo','SP',1,'2026-05-19 23:11:52'),(2,'Central Pharma','22.222.222/0001-22','Carlos Lima','(21) 3000-2000','vendas@centralpharma.com','Rio de Janeiro','RJ',1,'2026-05-19 23:11:52'),(3,'Bio Distribuicao','33.333.333/0001-33','Renata Souza','(31) 3500-3000','contato@biodistribuicao.com','Belo Horizonte','MG',1,'2026-05-19 23:11:52'),(4,'ControlMed','44.444.444/0001-44','Patricia Alves','(41) 3600-4000','controlados@controlmed.com','Curitiba','PR',1,'2026-05-19 23:11:52');
/*!40000 ALTER TABLE `fornecedores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `medicamentos`
--

DROP TABLE IF EXISTS `medicamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `medicamentos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `categoria_id` int(10) unsigned DEFAULT NULL,
  `fornecedor_id` int(10) unsigned DEFAULT NULL,
  `nome` varchar(150) NOT NULL,
  `principio_ativo` varchar(150) NOT NULL,
  `dosagem` varchar(60) DEFAULT NULL,
  `apresentacao` varchar(60) DEFAULT NULL,
  `fabricante` varchar(120) DEFAULT NULL,
  `lote` varchar(60) DEFAULT NULL,
  `registro_anvisa` varchar(30) DEFAULT NULL,
  `validade` date DEFAULT NULL,
  `estoque_atual` int(11) NOT NULL DEFAULT 0,
  `estoque_minimo` int(11) NOT NULL DEFAULT 0,
  `preco_unitario` decimal(10,2) NOT NULL DEFAULT 0.00,
  `controlado` tinyint(1) NOT NULL DEFAULT 0,
  `uso_regular` tinyint(1) NOT NULL DEFAULT 0,
  `localizacao` varchar(120) DEFAULT NULL,
  `status` enum('ATIVO','EM FALTA','INATIVO') NOT NULL DEFAULT 'ATIVO',
  `descricao` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_medicamentos_nome` (`nome`),
  KEY `idx_medicamentos_status` (`status`),
  KEY `idx_medicamentos_validade` (`validade`),
  KEY `fk_medicamentos_categoria` (`categoria_id`),
  KEY `fk_medicamentos_fornecedor` (`fornecedor_id`),
  CONSTRAINT `fk_medicamentos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  CONSTRAINT `fk_medicamentos_fornecedor` FOREIGN KEY (`fornecedor_id`) REFERENCES `fornecedores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `medicamentos`
--

LOCK TABLES `medicamentos` WRITE;
/*!40000 ALTER TABLE `medicamentos` DISABLE KEYS */;
INSERT INTO `medicamentos` VALUES (1,1,1,'Dipirona','Metamizol sodico','500 mg','Comprimido','Neo Quimica','DIP-2026-001','123456789001','2026-11-30',180,50,12.90,0,1,'Prateleira A1','ATIVO','Medicamento para controle de dor e febre.','2026-05-19 23:11:52','2026-05-19 23:11:52'),(2,2,2,'Omeprazol','Omeprazol','20 mg','Capsula','Medley','OME-2026-114','223456789001','2026-08-15',64,30,18.50,0,1,'Prateleira B2','ATIVO','Protecao gastrica e tratamento de refluxo.','2026-05-19 23:11:52','2026-05-19 23:11:52'),(3,3,3,'Amoxicilina','Amoxicilina tri-hidratada','500 mg','Capsula','EMS','AMO-2026-332','323456789001','2026-05-21',22,25,27.40,0,0,'Geladeira Farmaceutica 01','EM FALTA','Antibiotico oral com estoque abaixo do minimo.','2026-05-19 23:11:52','2026-05-19 23:11:52'),(4,4,4,'Rivotril','Clonazepam','2 mg','Comprimido','Roche','RIV-2026-090','423456789001','2026-07-12',16,10,32.80,1,0,'Armario Controlados C3','ATIVO','Medicamento controlado com acesso restrito.','2026-05-19 23:11:52','2026-05-19 23:11:52'),(5,5,1,'Vitamina C','Acido ascorbico','1 g','Envelope','Cimed','VTC-2026-441','523456789001','2027-02-28',210,80,9.70,0,1,'Prateleira D4','ATIVO','Suplemento vitaminico de alta rotatividade.','2026-05-19 23:11:52','2026-05-19 23:11:52');
/*!40000 ALTER TABLE `medicamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimentacoes_estoque`
--

DROP TABLE IF EXISTS `movimentacoes_estoque`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `movimentacoes_estoque` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `medicamento_id` int(10) unsigned NOT NULL,
  `usuario_id` int(10) unsigned NOT NULL,
  `tipo` enum('ENTRADA','SAIDA','AJUSTE') NOT NULL,
  `quantidade` int(11) NOT NULL,
  `motivo` varchar(150) DEFAULT NULL,
  `observacao` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_movimentacoes_tipo` (`tipo`),
  KEY `fk_movimentacoes_medicamento` (`medicamento_id`),
  KEY `fk_movimentacoes_usuario` (`usuario_id`),
  CONSTRAINT `fk_movimentacoes_medicamento` FOREIGN KEY (`medicamento_id`) REFERENCES `medicamentos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_movimentacoes_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimentacoes_estoque`
--

LOCK TABLES `movimentacoes_estoque` WRITE;
/*!40000 ALTER TABLE `movimentacoes_estoque` DISABLE KEYS */;
INSERT INTO `movimentacoes_estoque` VALUES (1,1,1,'ENTRADA',210,'Carga inicial','Entrada inicial de Dipirona','2026-04-26 02:11:52'),(2,1,2,'SAIDA',-30,'Dispensacao','Consumo registrado para previsao','2026-05-14 02:11:52'),(3,2,1,'ENTRADA',80,'Carga inicial','Entrada inicial de Omeprazol','2026-04-28 02:11:52'),(4,2,2,'SAIDA',-16,'Dispensacao','Consumo registrado para previsao','2026-05-12 02:11:52'),(5,3,1,'ENTRADA',30,'Carga inicial','Entrada inicial de Amoxicilina','2026-05-02 02:11:52'),(6,3,2,'SAIDA',-8,'Dispensacao','Consumo registrado para previsao','2026-05-16 02:11:52'),(7,4,1,'ENTRADA',16,'Controle especial','Entrada de medicamento controlado','2026-05-04 02:11:52'),(8,5,1,'ENTRADA',240,'Reposicao','Entrada inicial de suplemento','2026-04-30 02:11:52'),(9,5,2,'SAIDA',-30,'Dispensacao','Consumo registrado para previsao','2026-05-13 02:11:52');
/*!40000 ALTER TABLE `movimentacoes_estoque` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuarios` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  `username` varchar(60) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `perfil` enum('Gestor','Atendente','Farmaceutico') NOT NULL DEFAULT 'Atendente',
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'Administrador','admin','$2y$12$lhiJGPrWBqa/5sDAo4tx8.Tp7Dx9MaBopWEuz7GPi3wEarM17dEi2','Gestor',1,'2026-05-19 23:11:52','2026-05-19 23:11:52'),(2,'Equipe da Unidade','farmacia','$2y$12$uyg4723LrvNFmGFSGKToyuS75DkkrruHdmJIMF4.N1myGkC95XSRW','Atendente',1,'2026-05-19 23:11:52','2026-05-19 23:11:52');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'saude_plus'
--

--
-- Dumping routines for database 'saude_plus'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-19 20:15:17
