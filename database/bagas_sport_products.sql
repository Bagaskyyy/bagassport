-- MySQL dump 10.13  Distrib 8.0.45, for Win64 (x86_64)
--
-- Host: localhost    Database: bagas_sport
-- ------------------------------------------------------
-- Server version	8.0.45

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id_produk` int NOT NULL AUTO_INCREMENT,
  `id_kategori` int DEFAULT NULL,
  `nama_barang` varchar(50) NOT NULL,
  `harga` decimal(20,0) DEFAULT NULL,
  `stok` int DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_produk`),
  KEY `id_kategori` (`id_kategori`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `categories` (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,'Jersey PSBS Biak 2026 Home',900000,100,'20260515_163215.jpg'),(2,1,'Jersey Semen Padang 2026 Home',850000,55,'20260515_163054.jpg'),(3,1,'Jersey Persis Solo 2026 Home',1150000,150,'20260515_162536.jpg'),(4,1,'Jersey Madura United FC 2026 Home',1000000,200,'20260515_161858.jpg'),(7,1,'Jersey Psm Makassar 2026 Home',1500000,25,'20260515_161136.jpg'),(8,1,'Jersey Persijap 2026 Home',950000,600,'20260515_151943.jpg'),(9,1,'Jersey Persik Kediri 2026 Away',1050000,300,'20260514_194143.jpg'),(10,1,'Jersey PSIM Jogja 2026 Home',1150000,50,'20260514_192954.jpg'),(11,1,'Jersey Arema 2026 Home',1250000,8,'20260514_191954.jpg'),(12,1,'Jersey Persita 2026 Home',1200000,160,'20260514_191417.jpg'),(14,1,'Jersey Bali United 2026 Home',1400000,300,'20260514_190540.jpg'),(15,1,'Jersey Bhayangkara Fc 2026 Home',1150000,25,'20260514_185949.jpg'),(16,1,'Jersey Malut United 2026 Away',950000,120,'20260514_185432.jpg'),(17,1,'Jersey Persebaya 2026 Home',1400000,20,'20260514_184118.jpg'),(18,1,'Jersey Dewa United 2026 Home',1250000,99,'20260514_175626.jpg'),(19,1,'Jersey Persija 2026 Home',1450000,9,'20260514_174836.jpg'),(20,1,'Jersey Borneo FC 2026 Home',1100000,60,'20260514_174105.jpg'),(21,1,'Jersey Persib 2026 Home',1500000,70,'20260515_212602.jpg'),(22,1,'Jersey Timnas Indonesia 2025 Home',1450000,19,'1001175665.jpg'),(23,1,'Jersey Timnas Indonesia 2025 Away',1450000,15,'1001175716.jpg'),(24,1,'Jersey Timnas Indonesia 2026 Home',1350000,500,'1001175717.jpg'),(25,1,'Jersey Timnas Indonesia 2026 Away',1350000,800,'1001175720.jpg'),(26,2,'Sepatu bola Adidas copa gloro ',1400000,90,'1001176111.jpg'),(27,2,'Sepatu bola Adidas copa pure2',1500000,155,'1001176115.jpg'),(28,2,'Sepatu Bola Adidas Copa Cyberpunk',960000,20,'1001176221.jpg'),(29,2,'Sepatu Bola Adidas F50 League',1120000,580,'1001176222.jpg'),(30,2,'Sepatu Bola Adidas Copa Pure White',875000,56,'1001176249.jpg'),(31,2,'Sepatu Bola Ortuseight Catalyst Red',599000,350,'1001176291.jpg'),(32,2,'Sepatu Bola Ortuseight Catalyst Grey',599000,90,'1001176292.jpg'),(33,2,'Sepatu Bola Ortuseight Catalyst Blue',699000,10,'id-11134207-7rbkd-m9snd2tslqam86b.jpeg'),(34,2,'Sepatu Bola Puma Future 7 Orange',1599000,25,'1001176295.jpg'),(35,2,'Sepatu Bola Puma Future 8 Purple',3499000,7,'1001176301.jpg'),(36,2,'Sepatu Bola Puma Future 7 Blue',1290000,357,'1001176302.jpg'),(37,2,'Sepatu Bola Puma Future 7 White ',1799000,42,'1001176303.jpg'),(38,2,'Sepatu Bola Puma Future 7 Yellow',1990000,33,'1001176313.jpg'),(39,2,'Sepatu Bola Puma Future 6 Orange',799000,111,'1001176314.jpg'),(40,3,'Bola Sepak Molten 5000 Blue ',590000,333,'1001176318.jpg'),(41,3,'Bola Sepak Mikasa',295000,749,'1001176320.jpg'),(42,3,'Bola Sepak Ortuseight Blue',150000,46,'1001176322.jpg'),(43,3,'Bola Sepak Molten F5A5000',255000,333,'1001176324.jpg'),(44,3,'Bola Sepak FIFA World Cup 26',2850000,22,'1001176335.jpg'),(45,3,'Bola Sepak Plastik Hitam Putih',10000,999,'1001176342.jpg'),(46,3,'Bola Sepak Plastik Merah Hitam',10000,696,'1001176351.jpg'),(47,3,'Bola Sepak FIFA World Cup 22',2500000,2,'1001176361.jpg'),(48,4,'Kaos Kaki Bola Gatra Hitam ',35000,100,'68b3590b-f057-4d4f-9906-94c022a31899p.jpg'),(49,4,'Kaos Kaki Bola Gatra Putih',35000,199,'1001176563.jpg'),(50,4,'Sepatu Bola Ortuseight Biru',50000,18,'1001176566.jpg'),(51,4,'Kaos Kaki Bola Ortuseight Merah',50000,43,'1001176567.jpg'),(52,4,'Sarung Tangan Kiper Viralto Biru',300000,126,'1778937448-picsay.jpg'),(53,4,'Sarung Tangan Kiper Viralto Jingga',300000,98,'1778937448-picsayc.jpg'),(54,4,'Dekker Sepak Bola Adidas Putih',330000,346,'1778937448-picsayj.jpg'),(55,4,'Dekker Sepak Bola Adidas Hitam',3350000,19,'1778937448-picsayn.jpg'),(56,4,'Mills Vest Chest Protector Bola',120000,42,'1001176587.jpg'),(57,4,'Rompi Sepak Bola Adidas',80000,553,'1001176590.jpg');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-30  8:46:36
