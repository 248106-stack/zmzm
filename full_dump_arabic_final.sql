SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: zamzam_inventory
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
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `companies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `companies`
--

LOCK TABLES `companies` WRITE;
/*!40000 ALTER TABLE `companies` DISABLE KEYS */;
INSERT INTO `companies` VALUES (13,'Perfect','2026-02-06 15:10:59'),(14,'Golf','2026-02-06 16:14:14'),(15,'zmzm','2026-02-06 17:16:08'),(16,'┘è┘ê╪» ┘╪د┘à','2026-02-06 17:16:29'),(17,'╪┤┘┘è┘ ╪د┘╪╣╪د╪»┘è','2026-02-06 17:16:38'),(18,'╪┤┘┘è┘ ╪د┘â╪│╪ذ┘ê','2026-02-06 17:16:48'),(19,'╪▒╪د┘à┘è ┘┘è┘┘è','2026-02-06 17:16:58'),(20,'╪ز╪د╪▒╪د','2026-02-06 17:17:09'),(21,'╪د┘è┘┘ ┘ç┘ê┘à ┘â┘┘è┘','2026-02-06 17:17:19'),(22,'╪د┘ê╪▒╪┤┘┘è','2026-02-06 17:17:29'),(23,'╪┤╪د┘è┘┘è','2026-02-06 17:17:39'),(24,'╪│╪د┘ç╪▒ ╪د╪ذ┘ê ┘ê╪▒╪»╪ر','2026-02-06 17:17:48'),(25,'┘à┘ê╪┤┘╪د┘à','2026-02-06 17:18:00'),(26,'╪د┘è╪┤╪▒ ╪ذ╪ز╪│╪د╪»','2026-02-06 17:18:09'),(27,'╪┤┘à ╪ز┘ê┘','2026-02-06 17:18:18'),(28,'╪╡┘ê╪د┘╪╖╪ر','2026-02-06 17:18:25'),(29,'╪د┘╪╣┘ê╪»╪ر ╪ش╪▒┘ê╪ذ','2026-02-06 17:18:33'),(30,'╪╡╪د┘╪ص ┘┘ê╪د╪ذ┘è╪ز','2026-02-06 17:18:40'),(32,'smart','2026-02-08 18:04:44');
/*!40000 ALTER TABLE `companies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movements`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `barcode` varchar(50) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `min_quantity` int(11) DEFAULT 2500,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (2,'25/18┘à╪د╪▓┘ê┘ ╪╖╪▒┘è ╪ذ┘è╪▒┘┘â╪ز /╪┤┘┘è┘','6032',13,'1770391688_6986088861015.jpeg',900,2500,'2026-02-06 15:28:08'),(5,'65/52╪│╪▒┘ê╪«╪ز ╪د╪▓╪▒┘é ╪╣╪»╪د╪» 100 ╪╖╪▒┘è ╪ذ┘è╪▒┘┘â╪ز /╪┤┘┘è┘','7   290103707163',13,'1770399283_69862633bc3c3.jpeg',8000,2500,'2026-02-06 17:34:43'),(6,'25/35 ╪▒┘ê┘ ┘╪ص┘à╪ر 300 ┘╪د╪┤┘ ╪ذ┘è╪▒┘┘â╪ز /╪┤┘┘è┘','7  2901037071700',13,'1770406480_69864250edddd.jpeg',50000,2500,'2026-02-06 19:34:40'),(10,'90/75 ┘â┘ê╪ص╪د┘ ╪د╪▓╪▒┘é ╪╣╪»╪د╪» 50 ┘╪د╪┤┘ ╪ذ┘è╪▒┘┘â╪ز/ ╪┤┘┘è┘','7  290103707187',13,'1770446521_6986deb94540e.jpeg',50000,2500,'2026-02-07 06:42:01'),(11,'90/75 ┘â┘ê╪ص╪د┘ ╪د╪▓╪▒┘é ╪╣╪»╪د╪» 50 ┘╪د╪┤┘ ╪ذ┘è╪▒┘┘â╪ز/ ╪┤┘┘è┘','7  290103707194',13,'1770446843_6986dffb43684.jpeg',5000,2500,'2026-02-07 06:47:23'),(12,'65/52 ╪│╪▒┘ê╪«╪ز ╪د╪▓╪▒┘é ╪╣╪»╪د╪» 50 ╪╖╪▒┘è ╪ذ┘è╪▒┘┘â╪ز /╪┤┘┘è┘','7   290103707200',13,'1770447108_6986e104df04e.jpeg',5000,2500,'2026-02-07 06:51:48'),(13,'65/52 ╪│╪▒┘ê╪«╪ز ╪د╪ذ┘è╪╢ ╪╣╪»╪د╪» 40 ╪╖╪▒┘è ╪ذ┘è╪▒┘┘â╪ز /╪┤┘┘è┘','7   290103707217',13,'1770447300_6986e1c419015.jpeg',5000,2500,'2026-02-07 06:55:00'),(14,'90/75 ╪┤┘╪ز╪ر ╪│┘â┘┘è ╪╖╪▒┘è  ╪╣╪»╪د╪» 25 ┘â┘è╪│ ╪ذ┘è╪▒┘┘â╪ز ╪┤┘┘è┘','7    290103707231',13,'1770447480_6986e278c4ed1.jpeg',1000,2500,'2026-02-07 06:58:00'),(15,'65/52 ╪│╪▒┘ê╪«╪ز ╪د╪▓╪▒┘é ╪╣╪»╪د╪» 30 ╪╖╪▒┘è ╪ذ┘è╪▒┘┘â╪ز /╪┤┘┘è┘','7   290103707248',13,'1770447736_6986e3782a534.jpeg',50000,2500,'2026-02-07 07:02:16'),(16,'90/75 ╪┤┘╪ز╪ر ╪╖╪▒┘è ╪ذ╪▒╪ز┘é╪د┘┘è ╪╣╪»╪د╪» 20 ╪ذ┘è╪▒┘┘â╪ز ╪┤┘┘è┘','7   290103707262',13,'1770447878_6986e406d00ba.jpeg',1000,2500,'2026-02-07 07:04:38'),(17,'90/75 ╪│╪▒┘ê╪«╪ز ╪د╪ذ┘è╪╢ ╪╣╪»╪د╪» 20 ╪╖╪▒┘è ╪ذ┘è╪▒┘┘â╪ز /╪┤┘┘è┘','7    290103707255',13,'1770448077_6986e4cd39904.jpeg',50000,2500,'2026-02-07 07:07:57'),(18,'╪ث┘â┘è╪د╪│ ┘┘╪د┘è╪د╪ز ┘à╪╣ ╪▒╪ذ╪د╪╖  -Smart','6  253344    003693',32,'1770574174_6988d15e92bd8.jpeg',11500,2500,'2026-02-08 18:09:34'),(19,'╪┤┘╪ز╪ر ╪│┘à╪د╪▒╪ز ╪د┘╪ذ╪▒┘è┘é ╪┤┘╪د┘ ','6  253506   160547',32,'1770617421_69897a4d709c0.jpeg',59500,2500,'2026-02-09 06:10:21'),(20,'1','6  253506  160578',32,'1770706110_698ad4be8ad82.jpeg',60000,2500,'2026-02-10 06:48:30'),(21,'╪د┘â┘è╪د╪│ ╪ذ┘ê┘â╪│╪ر  ╪│┘à╪د╪▒╪ز','6    253506   160806',32,'1770706555_698ad67bc1418.jpeg',0,2500,'2026-02-10 06:55:55'),(22,'╪┤┘╪ز╪ر ╪ذ┘â╪│╪ر ╪│┘à╪د╪▒╪ز ╪د╪│┘ê╪»','6   253506   160592',32,'1770706854_698ad7a6cfd8d.jpeg',10000,5000,'2026-02-10 07:00:54'),(23,'╪┤┘╪ز╪ر ╪ذ┘â╪│╪ر ╪│┘à╪د╪▒╪ز ╪د╪│┘ê╪»','6   253506    160554',32,'1770707228_698ad91c80b8c.jpeg',10000,2500,'2026-02-10 07:07:08'),(24,'╪┤┘╪ز╪ر ┘è┘â╪│╪ر ╪│┘à╪د╪▒╪ز ┘à┘┘ê┘','6   253506  160585',32,'1770707424_698ad9e0d8b38.jpeg',10000,5000,'2026-02-10 07:10:24'),(25,'╪ث┘â┘è╪د╪│ ╪ص┘╪╕ ╪د┘╪╖╪╣╪د┘à   25*35  -╪│┘à╪د╪▒╪ز','6    253506    16444',32,'1770707752_698adb288b397.jpeg',5000,2500,'2026-02-10 07:15:52'),(26,'╪ث┘â┘è╪د╪│ ┘┘┘è╪د╪ز ╪│┘à╪د╪▒╪ز   75/90','6   253804   499141',32,'1770708012_698adc2c29c8b.jpeg',15000,5000,'2026-02-10 07:20:12'),(27,'╪ث┘â┘è╪د╪│ ┘┘╪د┘è╪د╪ز ╪│┘à╪د╪▒╪ز 75/90 ','6   253804   493026',32,'1770708290_698add423ec47.jpeg',10000,2500,'2026-02-10 07:24:50');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `movements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT NULL,
  `movement_type` enum('add','withdraw','edit') NOT NULL,
  `quantity` int(11) NOT NULL,
  `previous_quantity` int(11) DEFAULT NULL,
  `new_quantity` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `movements_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movements`
--

LOCK TABLES `movements` WRITE;
/*!40000 ALTER TABLE `movements` DISABLE KEYS */;
INSERT INTO `movements` VALUES (2,2,'add',40000,NULL,40000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-06 15:28:08'),(3,2,'withdraw',100,40000,39900,'','2026-02-06 15:31:26'),(4,2,'withdraw',15000,39900,24900,'','2026-02-06 15:32:47'),(5,2,'withdraw',20000,24900,4900,'','2026-02-06 15:33:16'),(6,2,'withdraw',4000,4900,900,'','2026-02-06 15:33:41'),(9,5,'add',8000,NULL,8000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-06 17:34:43'),(13,10,'add',50000,NULL,50000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-07 06:42:01'),(14,11,'add',5000,NULL,5000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-07 06:47:23'),(15,12,'add',5000,NULL,5000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-07 06:51:48'),(17,14,'add',5000,NULL,5000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-07 06:58:00'),(18,15,'add',50000,NULL,50000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-07 07:02:16'),(20,17,'add',50000,NULL,50000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-07 07:07:57'),(22,17,'withdraw',1000,48500,47500,'','2026-02-07 16:50:40'),(23,16,'add',1000,5000,6000,'','2026-02-08 07:37:20'),(24,16,'withdraw',5000,6000,1000,'','2026-02-08 07:37:30'),(25,18,'add',10000,NULL,10000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-08 18:09:34'),(26,19,'add',60000,NULL,60000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-09 06:10:21'),(27,19,'withdraw',500,60000,59500,'','2026-02-09 06:55:11'),(28,18,'add',1500,10000,11500,'','2026-02-09 06:55:34'),(29,20,'add',60000,NULL,60000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-10 06:48:30'),(30,22,'add',10000,NULL,10000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-10 07:00:54'),(31,23,'add',10000,NULL,10000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-10 07:07:08'),(32,24,'add',10000,NULL,10000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-10 07:10:24'),(33,25,'add',5000,NULL,5000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-10 07:15:52'),(34,26,'add',15000,NULL,15000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-10 07:20:12'),(35,27,'add',10000,NULL,10000,'╪د┘╪▒╪╡┘è╪» ╪د┘╪د┘╪ز╪ز╪د╪ص┘è','2026-02-10 07:24:50');
/*!40000 ALTER TABLE `movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Ibrahim','$2y$10$saMgllYHhG06hIX.Nb3Y/O6XffMrjDdfCO1v3rmmFkY1KmCPKHC.m','╪ح╪ذ╪▒╪د┘ç┘è┘à ┘à╪│┘ê╪»┘ç','admin','2026-02-06 15:26:11'),(2,'User1','$2y$10$/sy1.WiGresH2P.VLkboeulD.OZzwK4fkfevmB1B7dAaE8chJThr6','┘à╪│╪ز╪«╪»┘à ╪╣╪د╪»┘è','user','2026-02-06 19:24:47'),(3,'zmzm','$2y$10$8aK2jcOOTZeMCm8nErJiN.9gDRkyPY2VOnt9QMIM/qCnEfABrAKUC','┘à╪│╪ز╪«╪»┘à ╪╣╪د╪»┘è - ╪▓┘à╪▓┘à','user','2026-02-06 19:26:17');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-02-10 21:42:15



di.
SET FOREIGN_KEY_CHECKS = 1;
