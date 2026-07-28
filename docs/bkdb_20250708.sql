-- MySQL dump 10.13  Distrib 8.0.41, for Win64 (x86_64)
--
-- Host: localhost    Database: ecommerce
-- ------------------------------------------------------
-- Server version	8.0.41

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
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `address_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `firstname` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `lastname` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `document_id` bigint unsigned DEFAULT NULL,
  `numberdocument` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `parts` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `lat` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `lng` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `city_id` bigint unsigned NOT NULL,
  `location_id` bigint unsigned DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `mobile` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `is_billing` int DEFAULT NULL,
  `is_shipping` int DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`address_id`),
  KEY `addresses_document_id_foreign` (`document_id`),
  KEY `addresses_city_id_foreign` (`city_id`),
  KEY `addresses_location_id_foreign` (`location_id`),
  CONSTRAINT `addresses_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`),
  CONSTRAINT `addresses_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`document_id`),
  CONSTRAINT `addresses_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`location_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES (1,'Julian','Rodriguez',NULL,NULL,'Ciudad Verde - Conjunto Manzano TO11-301','CRA 32 # 17 - 198',NULL,'Ciudad Verde - Conjunto Manzano TO11-301',NULL,NULL,1,NULL,'3028626889',NULL,NULL,NULL,'0','2025-06-14 09:00:17','2025-06-14 09:00:17'),(2,'Julian','Rodriguez',NULL,NULL,'Ciudad Verde - Conjunto Manzano TO11-301','CRA 32 # 17 - 198',NULL,'Ciudad Verde - Conjunto Manzano TO11-301',NULL,NULL,1,NULL,'3028626889',NULL,NULL,NULL,'0','2025-06-14 09:03:24','2025-06-14 09:03:24');
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `cart_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `bridge` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `confirm` timestamp NULL DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `bill_address_id` bigint unsigned DEFAULT NULL,
  `ship_address_id` bigint unsigned DEFAULT NULL,
  `payment_method_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`cart_id`),
  KEY `carts_user_id_foreign` (`user_id`),
  KEY `carts_bill_address_id_foreign` (`bill_address_id`),
  KEY `carts_ship_address_id_foreign` (`ship_address_id`),
  KEY `carts_payment_method_id_foreign` (`payment_method_id`),
  CONSTRAINT `carts_bill_address_id_foreign` FOREIGN KEY (`bill_address_id`) REFERENCES `addresses` (`address_id`),
  CONSTRAINT `carts_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payments_methods` (`payment_method_id`),
  CONSTRAINT `carts_ship_address_id_foreign` FOREIGN KEY (`ship_address_id`) REFERENCES `addresses` (`address_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
INSERT INTO `carts` VALUES (1,'$2y$12$ELJsQb4A36K1dFwnwSqEYe2EzpybypfVVtXATBABlPvuKMYYMrH.W','2025-07-09 07:38:35',8,NULL,NULL,NULL,'2025-05-01 01:44:13','2025-07-09 07:38:35');
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts_items`
--

DROP TABLE IF EXISTS `carts_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts_items` (
  `cart_item_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint unsigned DEFAULT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `quantity` int NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`cart_item_id`),
  KEY `carts_items_cart_id_foreign` (`cart_id`),
  KEY `carts_items_product_id_foreign` (`product_id`),
  CONSTRAINT `carts_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`),
  CONSTRAINT `carts_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts_items`
--

LOCK TABLES `carts_items` WRITE;
/*!40000 ALTER TABLE `carts_items` DISABLE KEYS */;
INSERT INTO `carts_items` VALUES (1,1,3,0,'0'),(2,1,4,1,'1'),(3,1,6,0,'0'),(4,1,7,0,'0'),(5,1,8,1,'1');
/*!40000 ALTER TABLE `carts_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts_items_discounts`
--

DROP TABLE IF EXISTS `carts_items_discounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts_items_discounts` (
  `cart_item_discounts_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cart_item_id` bigint unsigned DEFAULT NULL,
  `discount_id` bigint unsigned DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`cart_item_discounts_id`),
  KEY `carts_items_discounts_cart_item_id_foreign` (`cart_item_id`),
  KEY `carts_items_discounts_discount_id_foreign` (`discount_id`),
  CONSTRAINT `carts_items_discounts_cart_item_id_foreign` FOREIGN KEY (`cart_item_id`) REFERENCES `carts_items` (`cart_item_id`),
  CONSTRAINT `carts_items_discounts_discount_id_foreign` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`discount_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts_items_discounts`
--

LOCK TABLES `carts_items_discounts` WRITE;
/*!40000 ALTER TABLE `carts_items_discounts` DISABLE KEYS */;
/*!40000 ALTER TABLE `carts_items_discounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts_items_taxes`
--

DROP TABLE IF EXISTS `carts_items_taxes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts_items_taxes` (
  `cart_item_tax_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cart_item_id` bigint unsigned DEFAULT NULL,
  `tax_id` bigint unsigned DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`cart_item_tax_id`),
  KEY `carts_items_taxes_cart_item_id_foreign` (`cart_item_id`),
  KEY `carts_items_taxes_tax_id_foreign` (`tax_id`),
  CONSTRAINT `carts_items_taxes_cart_item_id_foreign` FOREIGN KEY (`cart_item_id`) REFERENCES `carts_items` (`cart_item_id`),
  CONSTRAINT `carts_items_taxes_tax_id_foreign` FOREIGN KEY (`tax_id`) REFERENCES `taxes` (`tax_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts_items_taxes`
--

LOCK TABLES `carts_items_taxes` WRITE;
/*!40000 ALTER TABLE `carts_items_taxes` DISABLE KEYS */;
/*!40000 ALTER TABLE `carts_items_taxes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `category_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `belongs_to` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Tecnologia',NULL,'1'),(2,'Supermercado',NULL,'1'),(3,'Ropa y moda',NULL,'1'),(4,'Vehiculos',NULL,'1'),(5,'Bebé',NULL,'1'),(6,'Infantil',NULL,'1'),(7,'Hogar',NULL,'1'),(8,'Cocina',NULL,'1'),(9,'Muebles',NULL,'1'),(10,'Ferreteria',NULL,'1'),(11,'Deportes',NULL,'1'),(12,'Relojes y Accesorios',NULL,'1'),(13,'Salud y bienestar',NULL,'1'),(14,'Adultos',NULL,'1'),(15,'Papeleria y Oficina',NULL,'1'),(16,'Mascotas',NULL,'1'),(17,'Farmacia',NULL,'1'),(18,'Halloween',NULL,'1'),(19,'Navidad',NULL,'1'),(20,'Muebles y Decoración','7','1'),(21,'Alimentos y Bebidas','2','1'),(22,'Aseo','2','1');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cities` (
  `city_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `zip` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `indicative` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `department_id` bigint unsigned NOT NULL,
  `country_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`city_id`),
  KEY `cities_department_id_foreign` (`department_id`),
  KEY `cities_country_id_foreign` (`country_id`),
  CONSTRAINT `cities_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`),
  CONSTRAINT `cities_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`)
) ENGINE=InnoDB AUTO_INCREMENT=123 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cities`
--

LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
INSERT INTO `cities` VALUES (1,'Bogotá',NULL,NULL,14,26,'1'),(2,'Soacha',NULL,NULL,14,26,'1'),(3,'Madrid',NULL,NULL,14,26,'1'),(4,'Facatativá',NULL,NULL,14,26,'1'),(5,'Fusagasugá',NULL,NULL,14,26,'1'),(6,'Zipaquirá',NULL,NULL,14,26,'1'),(7,'Chía',NULL,NULL,14,26,'1'),(8,'Girardot',NULL,NULL,14,26,'1'),(9,'Mosquera',NULL,NULL,14,26,'1'),(10,'Funza',NULL,NULL,14,26,'1'),(11,'Cajicá',NULL,NULL,14,26,'1'),(12,'Ubaté',NULL,NULL,14,26,'1'),(13,'Guaduas',NULL,NULL,14,26,'1'),(14,'Sibaté',NULL,NULL,14,26,'1'),(15,'La Mesa',NULL,NULL,14,26,'1'),(16,'Pacho',NULL,NULL,14,26,'1'),(17,'Tocancipá',NULL,NULL,14,26,'1'),(18,'Villeta',NULL,NULL,14,26,'1'),(19,'La Calera',NULL,NULL,14,26,'1'),(20,'Sopó',NULL,NULL,14,26,'1'),(21,'Silvania',NULL,NULL,14,26,'1'),(22,'Tabio',NULL,NULL,14,26,'1'),(23,'El Colegio',NULL,NULL,14,26,'1'),(24,'Cota',NULL,NULL,14,26,'1'),(25,'Chocontá',NULL,NULL,14,26,'1'),(26,'Cogua',NULL,NULL,14,26,'1'),(27,'Tenjo',NULL,NULL,14,26,'1'),(28,'Villapinzón',NULL,NULL,14,26,'1'),(29,'Tocaima',NULL,NULL,14,26,'1'),(30,'Cáqueza',NULL,NULL,14,26,'1'),(31,'Yacopí',NULL,NULL,14,26,'1'),(32,'Puerto Salgar',NULL,NULL,14,26,'1'),(33,'Nilo',NULL,NULL,14,26,'1'),(34,'Suesca',NULL,NULL,14,26,'1'),(35,'Caparrapí',NULL,NULL,14,26,'1'),(36,'El Rosal',NULL,NULL,14,26,'1'),(37,'Viotá',NULL,NULL,14,26,'1'),(38,'La Vega',NULL,NULL,14,26,'1'),(39,'Subachoque',NULL,NULL,14,26,'1'),(40,'Anolaima',NULL,NULL,14,26,'1'),(41,'Guasca',NULL,NULL,14,26,'1'),(42,'Fómeque',NULL,NULL,14,26,'1'),(43,'Ubalá',NULL,NULL,14,26,'1'),(44,'Agua de Dios',NULL,NULL,14,26,'1'),(45,'Arbeláez',NULL,NULL,14,26,'1'),(46,'Anapoima',NULL,NULL,14,26,'1'),(47,'Guachetá',NULL,NULL,14,26,'1'),(48,'Nemocón',NULL,NULL,14,26,'1'),(49,'Pasca',NULL,NULL,14,26,'1'),(50,'Choachí',NULL,NULL,14,26,'1'),(51,'Simijaca',NULL,NULL,14,26,'1'),(52,'Gachancipá',NULL,NULL,14,26,'1'),(53,'San Antonio del Tequendama',NULL,NULL,14,26,'1'),(54,'Gachetá',NULL,NULL,14,26,'1'),(55,'Sasaima',NULL,NULL,14,26,'1'),(56,'San Bernardo',NULL,NULL,14,26,'1'),(57,'Susa',NULL,NULL,14,26,'1'),(58,'Cachipay',NULL,NULL,14,26,'1'),(59,'Sesquilé',NULL,NULL,14,26,'1'),(60,'Lenguazaque',NULL,NULL,14,26,'1'),(61,'Medina',NULL,NULL,14,26,'1'),(62,'San Juan de Rioseco',NULL,NULL,14,26,'1'),(63,'La Palma',NULL,NULL,14,26,'1'),(64,'Bojacá',NULL,NULL,14,26,'1'),(65,'Carmen de Carupa',NULL,NULL,14,26,'1'),(66,'Chipaque',NULL,NULL,14,26,'1'),(67,'San Francisco',NULL,NULL,14,26,'1'),(68,'Junín',NULL,NULL,14,26,'1'),(69,'Ricaurte',NULL,NULL,14,26,'1'),(70,'Quipile',NULL,NULL,14,26,'1'),(71,'Une',NULL,NULL,14,26,'1'),(72,'Apulo',NULL,NULL,14,26,'1'),(73,'Tena',NULL,NULL,14,26,'1'),(74,'Vergara',NULL,NULL,14,26,'1'),(75,'Paratebueno',NULL,NULL,14,26,'1'),(76,'Granada',NULL,NULL,14,26,'1'),(77,'La Peña',NULL,NULL,14,26,'1'),(78,'Cucunubá',NULL,NULL,14,26,'1'),(79,'Ubaque',NULL,NULL,14,26,'1'),(80,'Machetá',NULL,NULL,14,26,'1'),(81,'Fosca',NULL,NULL,14,26,'1'),(82,'Quetame',NULL,NULL,14,26,'1'),(83,'Albán',NULL,NULL,14,26,'1'),(84,'Gachalá',NULL,NULL,14,26,'1'),(85,'Guatavita',NULL,NULL,14,26,'1'),(86,'Nimaima',NULL,NULL,14,26,'1'),(87,'Pandi',NULL,NULL,14,26,'1'),(88,'Nocaima',NULL,NULL,14,26,'1'),(89,'Paime',NULL,NULL,14,26,'1'),(90,'San Cayetano',NULL,NULL,14,26,'1'),(91,'Fúquene',NULL,NULL,14,26,'1'),(92,'Zipacón',NULL,NULL,14,26,'1'),(93,'El Peñón',NULL,NULL,14,26,'1'),(94,'Supatá',NULL,NULL,14,26,'1'),(95,'Tibacuy',NULL,NULL,14,26,'1'),(96,'Sutatausa',NULL,NULL,14,26,'1'),(97,'Tausa',NULL,NULL,14,26,'1'),(98,'Guayabetal',NULL,NULL,14,26,'1'),(99,'Topaipí',NULL,NULL,14,26,'1'),(100,'Cabrera',NULL,NULL,14,26,'1'),(101,'Quebradanegra',NULL,NULL,14,26,'1'),(102,'Manta',NULL,NULL,14,26,'1'),(103,'Útica',NULL,NULL,14,26,'1'),(104,'Vianí',NULL,NULL,14,26,'1'),(105,'Chaguaní',NULL,NULL,14,26,'1'),(106,'Venecia',NULL,NULL,14,26,'1'),(107,'Gama',NULL,NULL,14,26,'1'),(108,'Guayabal de Síquima',NULL,NULL,14,26,'1'),(109,'Gutiérrez',NULL,NULL,14,26,'1'),(110,'Tibirita',NULL,NULL,14,26,'1'),(111,'Jerusalén',NULL,NULL,14,26,'1'),(112,'Bituima',NULL,NULL,14,26,'1'),(113,'Guataquí',NULL,NULL,14,26,'1'),(114,'Villagómez',NULL,NULL,14,26,'1'),(115,'Nariño',NULL,NULL,14,26,'1'),(116,'Beltrán',NULL,NULL,14,26,'1'),(117,'Leticia',NULL,NULL,1,26,'1'),(118,'Medellín',NULL,NULL,2,26,'1'),(119,'Arauca',NULL,NULL,3,26,'1'),(120,'Barranquilla',NULL,NULL,4,26,'1'),(121,'Cartagena de Indias',NULL,NULL,5,26,'1'),(122,'Tunja',NULL,NULL,6,26,'1');
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `continents`
--

DROP TABLE IF EXISTS `continents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `continents` (
  `continent_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  PRIMARY KEY (`continent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `continents`
--

LOCK TABLES `continents` WRITE;
/*!40000 ALTER TABLE `continents` DISABLE KEYS */;
INSERT INTO `continents` VALUES (1,'Ásia'),(2,'África'),(3,'América del norte'),(4,'América central'),(5,'América del sur'),(6,'Antártida'),(7,'Europa'),(8,'Oceanía');
/*!40000 ALTER TABLE `continents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `countries` (
  `country_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `zip` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `indicative` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `continent_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`country_id`),
  KEY `countries_continent_id_foreign` (`continent_id`),
  CONSTRAINT `countries_continent_id_foreign` FOREIGN KEY (`continent_id`) REFERENCES `continents` (`continent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `countries`
--

LOCK TABLES `countries` WRITE;
/*!40000 ALTER TABLE `countries` DISABLE KEYS */;
INSERT INTO `countries` VALUES (1,'Antigua y Barbuda',NULL,NULL,5,'1'),(2,'Aruba',NULL,NULL,5,'1'),(3,'Bahamas',NULL,NULL,5,'1'),(4,'Barbados',NULL,NULL,5,'1'),(5,'Cuba',NULL,NULL,5,'1'),(6,'Dominica',NULL,NULL,5,'1'),(7,'Grenada',NULL,NULL,5,'1'),(8,'Guadalupe',NULL,NULL,5,'1'),(9,'Haití',NULL,NULL,5,'1'),(10,'Islas Caimán',NULL,NULL,5,'1'),(11,'Islas Turcas y Caicos',NULL,NULL,5,'1'),(12,'Islas Vírgenes',NULL,NULL,5,'1'),(13,'Jamaica',NULL,NULL,5,'1'),(14,'Martinica',NULL,NULL,5,'1'),(15,'Puerto Rico',NULL,NULL,5,'1'),(16,'República Dominicana',NULL,NULL,5,'1'),(17,'San Bartolomé',NULL,NULL,5,'1'),(18,'San Cristóbal y Nieves',NULL,NULL,5,'1'),(19,'San Vicente y las Granadinas',NULL,NULL,5,'1'),(20,'Santa Lucía',NULL,NULL,5,'1'),(21,'Trinidad y Tobago',NULL,NULL,5,'1'),(22,'Argentina',NULL,NULL,5,'1'),(23,'Bolivia',NULL,NULL,5,'1'),(24,'Brasil',NULL,NULL,5,'1'),(25,'Chile',NULL,NULL,5,'1'),(26,'Colombia',NULL,NULL,5,'1'),(27,'Ecuador',NULL,NULL,5,'1'),(28,'Guyana',NULL,NULL,5,'1'),(29,'Guyana Francesa',NULL,NULL,5,'1'),(30,'Paraguay',NULL,NULL,5,'1'),(31,'Perú',NULL,NULL,5,'1'),(32,'Suriname',NULL,NULL,5,'1'),(33,'Uruguay',NULL,NULL,5,'1'),(34,'Venezuela',NULL,NULL,5,'1'),(35,'Belice',NULL,NULL,4,'1'),(36,'Costa Rica',NULL,NULL,4,'1'),(37,'El Salvador',NULL,NULL,4,'1'),(38,'Guatemala',NULL,NULL,4,'1'),(39,'Honduras',NULL,NULL,4,'1'),(40,'Nicaragua',NULL,NULL,4,'1'),(41,'Panamá',NULL,NULL,4,'1'),(42,'México',NULL,NULL,3,'1'),(43,'Rusia',NULL,NULL,7,'1'),(44,'Alemania',NULL,NULL,7,'1'),(45,'Reino Unido',NULL,NULL,7,'1'),(46,'Francia',NULL,NULL,7,'1'),(47,'Italia',NULL,NULL,7,'1'),(48,'España',NULL,NULL,7,'1'),(49,'Ucrania',NULL,NULL,7,'1'),(50,'Polonia',NULL,NULL,7,'1'),(51,'Rumania',NULL,NULL,7,'1'),(52,'Países Bajos',NULL,NULL,7,'1');
/*!40000 ALTER TABLE `countries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `currencies`
--

DROP TABLE IF EXISTS `currencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `currencies` (
  `currency_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `prefix` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`currency_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `currencies`
--

LOCK TABLES `currencies` WRITE;
/*!40000 ALTER TABLE `currencies` DISABLE KEYS */;
INSERT INTO `currencies` VALUES (1,'COP','Pesos Colombianos','Moneda Colombiana','1'),(2,'USD','Dolar americano','Moneda de Estados unidos','1');
/*!40000 ALTER TABLE `currencies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `currencies_countries`
--

DROP TABLE IF EXISTS `currencies_countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `currencies_countries` (
  `currency_country_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `currency_id` bigint unsigned NOT NULL,
  `country_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`currency_country_id`),
  KEY `currencies_countries_currency_id_foreign` (`currency_id`),
  KEY `currencies_countries_country_id_foreign` (`country_id`),
  CONSTRAINT `currencies_countries_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`),
  CONSTRAINT `currencies_countries_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`currency_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `currencies_countries`
--

LOCK TABLES `currencies_countries` WRITE;
/*!40000 ALTER TABLE `currencies_countries` DISABLE KEYS */;
/*!40000 ALTER TABLE `currencies_countries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `departments` (
  `department_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `zip` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `indicative` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `country_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`department_id`),
  KEY `departments_country_id_foreign` (`country_id`),
  CONSTRAINT `departments_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES (1,'Amazonas',NULL,NULL,26,'1'),(2,'Antioquia',NULL,NULL,26,'1'),(3,'Arauca',NULL,NULL,26,'1'),(4,'Atlántico',NULL,NULL,26,'1'),(5,'Bolívar',NULL,NULL,26,'1'),(6,'Boyacá',NULL,NULL,26,'1'),(7,'Caldas',NULL,NULL,26,'1'),(8,'Caquetá',NULL,NULL,26,'1'),(9,'Casanare',NULL,NULL,26,'1'),(10,'Cauca',NULL,NULL,26,'1'),(11,'Cesar',NULL,NULL,26,'1'),(12,'Chocó',NULL,NULL,26,'1'),(13,'Córdoba',NULL,NULL,26,'1'),(14,'Cundinamarca',NULL,NULL,26,'1'),(15,'Guainía',NULL,NULL,26,'1'),(16,'Guaviare',NULL,NULL,26,'1'),(17,'Huila',NULL,NULL,26,'1'),(18,'La Guajira',NULL,NULL,26,'1'),(19,'Magdalena',NULL,NULL,26,'1'),(20,'Meta',NULL,NULL,26,'1'),(21,'Nariño',NULL,NULL,26,'1'),(22,'Norte de Santander',NULL,NULL,26,'1'),(23,'Putumayo',NULL,NULL,26,'1'),(24,'Quindío',NULL,NULL,26,'1'),(25,'Risaralda',NULL,NULL,26,'1'),(26,'San Andrés y Providencia',NULL,NULL,26,'1'),(27,'Santander',NULL,NULL,26,'1'),(28,'Sucre',NULL,NULL,26,'1'),(29,'Tolima',NULL,NULL,26,'1'),(30,'Valle del Cauca',NULL,NULL,26,'1'),(31,'Vaupés',NULL,NULL,26,'1'),(32,'Vichada',NULL,NULL,26,'1');
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `discounts`
--

DROP TABLE IF EXISTS `discounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `discounts` (
  `discount_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `date_start` timestamp NOT NULL,
  `date_end` timestamp NULL DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `percentage` int NOT NULL DEFAULT '0',
  `price` float DEFAULT NULL,
  `column_apply_for` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `is_combinable` int NOT NULL DEFAULT '0',
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`discount_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discounts`
--

LOCK TABLES `discounts` WRITE;
/*!40000 ALTER TABLE `discounts` DISABLE KEYS */;
/*!40000 ALTER TABLE `discounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `discounts_categories`
--

DROP TABLE IF EXISTS `discounts_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `discounts_categories` (
  `discount_category_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `discount_id` bigint unsigned DEFAULT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL,
  PRIMARY KEY (`discount_category_id`),
  KEY `discounts_categories_discount_id_foreign` (`discount_id`),
  KEY `discounts_categories_category_id_foreign` (`category_id`),
  CONSTRAINT `discounts_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  CONSTRAINT `discounts_categories_discount_id_foreign` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`discount_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discounts_categories`
--

LOCK TABLES `discounts_categories` WRITE;
/*!40000 ALTER TABLE `discounts_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `discounts_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `discounts_products`
--

DROP TABLE IF EXISTS `discounts_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `discounts_products` (
  `discount_product_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `discount_id` bigint unsigned DEFAULT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL,
  PRIMARY KEY (`discount_product_id`),
  KEY `discounts_products_discount_id_foreign` (`discount_id`),
  KEY `discounts_products_product_id_foreign` (`product_id`),
  CONSTRAINT `discounts_products_discount_id_foreign` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`discount_id`),
  CONSTRAINT `discounts_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discounts_products`
--

LOCK TABLES `discounts_products` WRITE;
/*!40000 ALTER TABLE `discounts_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `discounts_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `discounts_specifications`
--

DROP TABLE IF EXISTS `discounts_specifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `discounts_specifications` (
  `discount_specification_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `discount_id` bigint unsigned DEFAULT NULL,
  `specification_id` bigint unsigned DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL,
  PRIMARY KEY (`discount_specification_id`),
  KEY `discounts_specifications_discount_id_foreign` (`discount_id`),
  KEY `discounts_specifications_specification_id_foreign` (`specification_id`),
  CONSTRAINT `discounts_specifications_discount_id_foreign` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`discount_id`),
  CONSTRAINT `discounts_specifications_specification_id_foreign` FOREIGN KEY (`specification_id`) REFERENCES `specifications` (`specification_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discounts_specifications`
--

LOCK TABLES `discounts_specifications` WRITE;
/*!40000 ALTER TABLE `discounts_specifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `discounts_specifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documents`
--

DROP TABLE IF EXISTS `documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documents` (
  `document_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`document_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents`
--

LOCK TABLES `documents` WRITE;
/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
INSERT INTO `documents` VALUES (1,'CC','Cédula','1'),(2,'CE','Cédula de Extranjería','1'),(3,'NIT','Número de Identificación Tributaria','1'),(4,'NUIP','Número Único de Identificación Personal','1'),(5,'PAP','Pasaporte','1'),(6,'TI','Tarjeta de identidad','1'),(7,'NIF','Número de Identificación Fiscal','1'),(8,'NIE','Número de Identificación de Extranjería','1'),(9,'DNI','Documento de Identidad','1'),(10,'DNIe','Documento de Identidad Electrónico','1');
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documents_countries`
--

DROP TABLE IF EXISTS `documents_countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documents_countries` (
  `document_country_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_id` bigint unsigned NOT NULL,
  `country_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`document_country_id`),
  KEY `documents_countries_document_id_foreign` (`document_id`),
  KEY `documents_countries_country_id_foreign` (`country_id`),
  CONSTRAINT `documents_countries_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`),
  CONSTRAINT `documents_countries_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents_countries`
--

LOCK TABLES `documents_countries` WRITE;
/*!40000 ALTER TABLE `documents_countries` DISABLE KEYS */;
/*!40000 ALTER TABLE `documents_countries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `failed_job_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `connection` text COLLATE utf8mb3_spanish_ci NOT NULL,
  `queue` text COLLATE utf8mb3_spanish_ci NOT NULL,
  `payload` longtext COLLATE utf8mb3_spanish_ci NOT NULL,
  `exception` longtext COLLATE utf8mb3_spanish_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`failed_job_id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `informations`
--

DROP TABLE IF EXISTS `informations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `informations` (
  `information_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `firstname` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `lastname` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `document_id` bigint unsigned NOT NULL,
  `numberdocument` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `mobile` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `birthdate` timestamp NULL DEFAULT NULL,
  `gender` enum('F','M','I') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT 'I',
  `language_id` bigint unsigned NOT NULL,
  `country_id` bigint unsigned NOT NULL,
  `city_id` bigint unsigned NOT NULL,
  `currency_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`information_id`),
  KEY `informations_user_id_foreign` (`user_id`),
  KEY `informations_document_id_foreign` (`document_id`),
  KEY `informations_language_id_foreign` (`language_id`),
  KEY `informations_country_id_foreign` (`country_id`),
  KEY `informations_city_id_foreign` (`city_id`),
  KEY `informations_currency_id_foreign` (`currency_id`),
  CONSTRAINT `informations_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`),
  CONSTRAINT `informations_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`),
  CONSTRAINT `informations_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`currency_id`),
  CONSTRAINT `informations_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`document_id`),
  CONSTRAINT `informations_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`language_id`),
  CONSTRAINT `informations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `informations`
--

LOCK TABLES `informations` WRITE;
/*!40000 ALTER TABLE `informations` DISABLE KEYS */;
INSERT INTO `informations` VALUES (1,1,'Client','Test',1,'1010101010','default.png','1111111','1111111111','2024-05-20 21:30:00','I',1,26,1,1,'2025-05-01 01:33:13','2025-05-01 01:33:13'),(2,2,'Administrator','Store',1,'1111111111','default.png','1111111','2222222222','2024-05-20 21:35:00','I',1,26,1,1,'2025-05-01 01:33:13','2025-05-01 01:33:13'),(3,3,'Dev','System',1,'1313131313','default.png','3333333','3333333333','2024-05-20 21:40:00','I',1,26,1,1,'2025-05-01 01:33:13','2025-05-01 01:33:13');
/*!40000 ALTER TABLE `informations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `informations_addresses`
--

DROP TABLE IF EXISTS `informations_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `informations_addresses` (
  `information_address_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `information_id` bigint unsigned NOT NULL,
  `address_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`information_address_id`),
  KEY `informations_addresses_information_id_foreign` (`information_id`),
  KEY `informations_addresses_address_id_foreign` (`address_id`),
  CONSTRAINT `informations_addresses_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`address_id`),
  CONSTRAINT `informations_addresses_information_id_foreign` FOREIGN KEY (`information_id`) REFERENCES `informations` (`information_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `informations_addresses`
--

LOCK TABLES `informations_addresses` WRITE;
/*!40000 ALTER TABLE `informations_addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `informations_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kardex`
--

DROP TABLE IF EXISTS `kardex`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kardex` (
  `kardex_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `section_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL,
  `add` tinyint(1) DEFAULT NULL,
  `price_by_unit` float NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`kardex_id`),
  KEY `kardex_product_id_foreign` (`product_id`),
  KEY `kardex_section_id_foreign` (`section_id`),
  CONSTRAINT `kardex_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  CONSTRAINT `kardex_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`section_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kardex`
--

LOCK TABLES `kardex` WRITE;
/*!40000 ALTER TABLE `kardex` DISABLE KEYS */;
/*!40000 ALTER TABLE `kardex` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `languages`
--

DROP TABLE IF EXISTS `languages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `languages` (
  `language_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `prefix` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`language_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `languages`
--

LOCK TABLES `languages` WRITE;
/*!40000 ALTER TABLE `languages` DISABLE KEYS */;
INSERT INTO `languages` VALUES (1,'es','Spanish','1'),(2,'en','English','1');
/*!40000 ALTER TABLE `languages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `languages_countries`
--

DROP TABLE IF EXISTS `languages_countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `languages_countries` (
  `language_country_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `language_id` bigint unsigned NOT NULL,
  `country_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`language_country_id`),
  KEY `languages_countries_language_id_foreign` (`language_id`),
  KEY `languages_countries_country_id_foreign` (`country_id`),
  CONSTRAINT `languages_countries_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`),
  CONSTRAINT `languages_countries_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`language_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `languages_countries`
--

LOCK TABLES `languages_countries` WRITE;
/*!40000 ALTER TABLE `languages_countries` DISABLE KEYS */;
/*!40000 ALTER TABLE `languages_countries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `locations`
--

DROP TABLE IF EXISTS `locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `locations` (
  `location_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `zip` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `city_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`location_id`),
  KEY `locations_city_id_foreign` (`city_id`),
  CONSTRAINT `locations_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `locations`
--

LOCK TABLES `locations` WRITE;
/*!40000 ALTER TABLE `locations` DISABLE KEYS */;
INSERT INTO `locations` VALUES (1,'Usaquén',NULL,1,'1'),(2,'Chapinero',NULL,1,'1'),(3,'Santa fé',NULL,1,'1'),(4,'San cristobal',NULL,1,'1'),(5,'Usme',NULL,1,'1'),(6,'Tunjuelito',NULL,1,'1'),(7,'Bosa',NULL,1,'1'),(8,'Kennedy',NULL,1,'1'),(9,'Fontibón',NULL,1,'1'),(10,'Engativa',NULL,1,'1'),(11,'Suba',NULL,1,'1'),(12,'Barrios Unidos',NULL,1,'1'),(13,'Teusaquillo',NULL,1,'1'),(14,'Los Mártires',NULL,1,'1'),(15,'Antonio Nariño',NULL,1,'1'),(16,'Puente Aranda',NULL,1,'1'),(17,'La Candelaria',NULL,1,'1'),(18,'Rafael Uribe Uribe',NULL,1,'1'),(19,'Ciudad Bolívar',NULL,1,'1'),(20,'Sumapaz',NULL,1,'1');
/*!40000 ALTER TABLE `locations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `measures`
--

DROP TABLE IF EXISTS `measures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `measures` (
  `measure_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `symbol` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  PRIMARY KEY (`measure_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `measures`
--

LOCK TABLES `measures` WRITE;
/*!40000 ALTER TABLE `measures` DISABLE KEYS */;
INSERT INTO `measures` VALUES (1,'t','Tonelada'),(2,'g','Gramo'),(3,'mg','Miligramo'),(4,'µg','Microgramo'),(5,'kg','Kilogramo'),(6,'k','Kilo'),(7,'l','Litro'),(8,'mm','Milimetro'),(9,'cm','Centimetro'),(10,'p','Pulgada'),(11,'m','Metro'),(12,'km','Kilometro'),(13,'km','Kilometro');
/*!40000 ALTER TABLE `measures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2024_01_19_000001_create_failed_jobs_table',1),(2,'2024_01_19_000002_create_users_table',1),(3,'2024_01_19_000003_create_tokens_table',1),(4,'2024_01_19_000004_create_profiles_table',1),(5,'2024_01_19_000005_create_users_profiles_table',1),(6,'2024_01_19_024218_create_modules_table',1),(7,'2024_01_19_024346_create_submodules_table',1),(8,'2024_01_19_024510_create_users_modules_table',1),(9,'2024_01_19_024622_create_users_submodules_table',1),(10,'2024_01_19_024710_create_profiles_modules_table',1),(11,'2024_01_19_024802_create_profiles_submodules_table',1),(12,'2024_01_21_130539_create_languages_table',1),(13,'2024_01_21_130747_create_currencies_table',1),(14,'2024_01_21_130851_create_documents_table',1),(15,'2024_01_21_131105_create_continents_table',1),(16,'2024_01_21_131134_create_countries_table',1),(17,'2024_01_21_131500_create_departments_table',1),(18,'2024_01_21_131606_create_cities_table',1),(19,'2024_01_21_131739_create_locations_table',1),(20,'2024_01_21_132145_create_addresses_table',1),(21,'2024_01_21_132556_create_informations_table',1),(22,'2024_01_21_133320_create_informations_addresses_table',1),(23,'2024_01_21_133447_create_languages_countries_table',1),(24,'2024_01_21_133635_create_currencies_countries_table',1),(25,'2024_01_21_133821_create_documents_countries_table',1),(26,'2024_05_10_031403_create_providers_table',1),(27,'2024_05_10_040632_create_warehouses_table',1),(28,'2024_05_10_041344_create_categories_table',1),(29,'2024_05_10_041650_create_measures_table',1),(30,'2024_05_10_041951_create_specifications_table',1),(31,'2024_05_10_042559_create_products_table',1),(32,'2024_05_10_044847_create_discounts_table',1),(33,'2024_05_10_044848_create_taxes_table',1),(34,'2024_05_10_045124_create_specifications_products_table',1),(35,'2024_05_11_001856_create_sections_table',1),(36,'2024_05_11_002820_create_kardex_table',1),(37,'2024_05_11_015653_create_orders_table',1),(38,'2024_05_11_021652_create_payments_methods_table',1),(39,'2024_05_11_022216_create_orders_payments_table',1),(40,'2024_05_11_023045_create_orders_items_table',1),(41,'2024_05_11_023046_create_orders_items_taxes_table',1),(42,'2024_05_11_023047_create_orders_items_discounts_table',1),(43,'2024_05_11_024105_create_orders_movements_table',1),(44,'2024_05_13_163109_create_discounts_products_table',1),(45,'2024_05_13_163318_create_discounts_categories_table',1),(46,'2024_05_13_163441_create_discounts_specifications_table',1),(47,'2024_05_13_163442_create_carts_table',1),(48,'2024_05_13_211310_create_carts_items_table',1),(49,'2024_05_13_211525_create_carts_items_taxes_table',1),(50,'2024_05_13_211742_create_carts_items_discounts_table',1),(51,'2024_05_13_212728_create_settings_table',1),(52,'2024_06_05_041135_create_oauth_clients_table',1),(53,'2024_06_05_041136_create_oauth_refresh_tokens_table',1),(54,'2024_06_05_041137_create_oauth_access_tokens_table',1),(55,'2024_06_05_041138_create_oauth_auth_codes_table',1),(56,'2024_06_05_041139_create_oauth_personal_access_clients_table',1),(57,'2024_06_05_041831_create_personal_access_tokens_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modules`
--

DROP TABLE IF EXISTS `modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `modules` (
  `module_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `position` int NOT NULL,
  `icon` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `route` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`module_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modules`
--

LOCK TABLES `modules` WRITE;
/*!40000 ALTER TABLE `modules` DISABLE KEYS */;
/*!40000 ALTER TABLE `modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oauth_access_tokens`
--

DROP TABLE IF EXISTS `oauth_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `client_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `scopes` text COLLATE utf8mb3_spanish_ci,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_access_tokens_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oauth_access_tokens`
--

LOCK TABLES `oauth_access_tokens` WRITE;
/*!40000 ALTER TABLE `oauth_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `oauth_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oauth_auth_codes`
--

DROP TABLE IF EXISTS `oauth_auth_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `client_id` bigint unsigned NOT NULL,
  `scopes` text COLLATE utf8mb3_spanish_ci,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_auth_codes_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oauth_auth_codes`
--

LOCK TABLES `oauth_auth_codes` WRITE;
/*!40000 ALTER TABLE `oauth_auth_codes` DISABLE KEYS */;
/*!40000 ALTER TABLE `oauth_auth_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oauth_clients`
--

DROP TABLE IF EXISTS `oauth_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `secret` varchar(100) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `provider` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `redirect` text COLLATE utf8mb3_spanish_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_clients_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oauth_clients`
--

LOCK TABLES `oauth_clients` WRITE;
/*!40000 ALTER TABLE `oauth_clients` DISABLE KEYS */;
/*!40000 ALTER TABLE `oauth_clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oauth_personal_access_clients`
--

DROP TABLE IF EXISTS `oauth_personal_access_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oauth_personal_access_clients`
--

LOCK TABLES `oauth_personal_access_clients` WRITE;
/*!40000 ALTER TABLE `oauth_personal_access_clients` DISABLE KEYS */;
/*!40000 ALTER TABLE `oauth_personal_access_clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oauth_refresh_tokens`
--

DROP TABLE IF EXISTS `oauth_refresh_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `access_token_id` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oauth_refresh_tokens`
--

LOCK TABLES `oauth_refresh_tokens` WRITE;
/*!40000 ALTER TABLE `oauth_refresh_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `oauth_refresh_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `order_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `payment_at` timestamp NULL DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `packed_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `finished_at` timestamp NULL DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `bill_firstname` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `bill_lastname` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `bill_typedocument` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `bill_numberdocument` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `bill_address` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `bill_country` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `bill_state` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `bill_city` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `bill_location` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `bill_phone` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `ship_firstname` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `ship_lastname` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `ship_address` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `ship_country` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `ship_state` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `ship_city` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `ship_location` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `ship_phone` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  PRIMARY KEY (`order_id`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders_items`
--

DROP TABLE IF EXISTS `orders_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders_items` (
  `order_item_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL,
  `price_by_unit` float NOT NULL,
  `percentage_tax` int NOT NULL,
  `price_discount` float NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`order_item_id`),
  KEY `orders_items_order_id_foreign` (`order_id`),
  KEY `orders_items_product_id_foreign` (`product_id`),
  CONSTRAINT `orders_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  CONSTRAINT `orders_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders_items`
--

LOCK TABLES `orders_items` WRITE;
/*!40000 ALTER TABLE `orders_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders_items_discounts`
--

DROP TABLE IF EXISTS `orders_items_discounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders_items_discounts` (
  `order_item_discount_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_item_id` bigint unsigned DEFAULT NULL,
  `discount_id` bigint unsigned DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL,
  PRIMARY KEY (`order_item_discount_id`),
  KEY `orders_items_discounts_order_item_id_foreign` (`order_item_id`),
  KEY `orders_items_discounts_discount_id_foreign` (`discount_id`),
  CONSTRAINT `orders_items_discounts_discount_id_foreign` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`discount_id`),
  CONSTRAINT `orders_items_discounts_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `orders_items` (`order_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders_items_discounts`
--

LOCK TABLES `orders_items_discounts` WRITE;
/*!40000 ALTER TABLE `orders_items_discounts` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders_items_discounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders_items_taxes`
--

DROP TABLE IF EXISTS `orders_items_taxes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders_items_taxes` (
  `order_item_tax_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_item_id` bigint unsigned DEFAULT NULL,
  `tax_id` bigint unsigned DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`order_item_tax_id`),
  KEY `orders_items_taxes_order_item_id_foreign` (`order_item_id`),
  KEY `orders_items_taxes_tax_id_foreign` (`tax_id`),
  CONSTRAINT `orders_items_taxes_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `orders_items` (`order_item_id`),
  CONSTRAINT `orders_items_taxes_tax_id_foreign` FOREIGN KEY (`tax_id`) REFERENCES `taxes` (`tax_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders_items_taxes`
--

LOCK TABLES `orders_items_taxes` WRITE;
/*!40000 ALTER TABLE `orders_items_taxes` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders_items_taxes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders_movements`
--

DROP TABLE IF EXISTS `orders_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders_movements` (
  `order_movement_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_item_id` bigint unsigned NOT NULL,
  `reason` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`order_movement_id`),
  KEY `orders_movements_order_item_id_foreign` (`order_item_id`),
  CONSTRAINT `orders_movements_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `orders_items` (`order_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders_movements`
--

LOCK TABLES `orders_movements` WRITE;
/*!40000 ALTER TABLE `orders_movements` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders_payments`
--

DROP TABLE IF EXISTS `orders_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders_payments` (
  `order_payment_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pay_price` double NOT NULL,
  `pay_confirmed` timestamp NULL DEFAULT NULL,
  `pay_canceled` timestamp NULL DEFAULT NULL,
  `order_id` bigint unsigned NOT NULL,
  `payment_method_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`order_payment_id`),
  KEY `orders_payments_order_id_foreign` (`order_id`),
  KEY `orders_payments_payment_method_id_foreign` (`payment_method_id`),
  CONSTRAINT `orders_payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  CONSTRAINT `orders_payments_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payments_methods` (`payment_method_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders_payments`
--

LOCK TABLES `orders_payments` WRITE;
/*!40000 ALTER TABLE `orders_payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments_methods`
--

DROP TABLE IF EXISTS `payments_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments_methods` (
  `payment_method_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`payment_method_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments_methods`
--

LOCK TABLES `payments_methods` WRITE;
/*!40000 ALTER TABLE `payments_methods` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments_methods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb3_spanish_ci NOT NULL,
  `abilities` text COLLATE utf8mb3_spanish_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES (1,'App\\Models\\User',1,'auth_token','4ad80f93ca7a7f67ffde8672435c1b1f442801f69ae0e29e8c681263d4255e4b','[\"*\"]',NULL,NULL,'2025-05-30 20:25:31','2025-05-30 20:25:31'),(2,'App\\Models\\User',4,'auth_token','e0030c4f0d7a8b68bed17e0f6438176adb681bbc6a426993dd4935f17b893b33','[\"*\"]',NULL,NULL,'2025-05-31 03:49:32','2025-05-31 03:49:32'),(3,'App\\Models\\User',5,'auth_token','f5d9f2c990d42334cbc35841e296d61f3e7152f4f1ca35099169a43dc5638df2','[\"*\"]',NULL,NULL,'2025-05-31 04:17:03','2025-05-31 04:17:03'),(4,'App\\Models\\User',6,'auth_token','bba8ab617b4e8168c95a6959566e33ebaea84dabecba8f6f6e8c049fae612986','[\"*\"]',NULL,NULL,'2025-05-31 04:22:29','2025-05-31 04:22:29'),(5,'App\\Models\\User',7,'auth_token','6bbfdb8b1745e2f00f03a863d0b89e4dc0c54f7444d2874241f413ac170c4061','[\"*\"]',NULL,NULL,'2025-06-14 02:10:05','2025-06-14 02:10:05'),(6,'App\\Models\\User',8,'auth_token','e6a84490074b637f95a418c77762c7fdb28644e3f34cb6b547c0222879ecdce0','[\"*\"]',NULL,NULL,'2025-06-14 02:37:52','2025-06-14 02:37:52'),(7,'App\\Models\\User',8,'auth_token','62da7c2c085a73b022968c6ee7d218e26cd51ba9fef237dc9c8188748ccecd36','[\"*\"]',NULL,NULL,'2025-06-18 08:10:10','2025-06-18 08:10:10'),(8,'App\\Models\\User',9,'auth_token','ef22efda6df07ee5ae3bb5dc50ccf302a807d92560fc6cbc4bd7a63d41053be3','[\"*\"]',NULL,NULL,'2025-06-19 07:49:05','2025-06-19 07:49:05'),(9,'App\\Models\\User',10,'auth_token','3ad985189f2828668a5afcb0c97d73c5edca41bf5709caacf5452106f39a1b1c','[\"*\"]',NULL,NULL,'2025-06-19 07:49:41','2025-06-19 07:49:41'),(10,'App\\Models\\User',11,'auth_token','288de60c4c5fd6e43d954cb4cb8ee1f71208643b2cb65e785ea5529f9b2ecb9a','[\"*\"]',NULL,NULL,'2025-06-19 07:52:05','2025-06-19 07:52:05'),(11,'App\\Models\\User',12,'auth_token','cc7a54819db53be7e37cf36154c755dea73b153cd5ff76f75bddb1a925b2fccc','[\"*\"]',NULL,NULL,'2025-06-19 17:13:17','2025-06-19 17:13:17'),(12,'App\\Models\\User',13,'auth_token','589626c1f021e5e4937c8782a24f56cf09a163ae721c422b7919bebd1ac7f4a1','[\"*\"]',NULL,NULL,'2025-06-19 17:45:50','2025-06-19 17:45:50'),(13,'App\\Models\\User',14,'auth_token','c317cd42c394e1864c32dec4cdf8575380cd234b6242418f3e05749e4bd061b0','[\"*\"]',NULL,NULL,'2025-06-19 17:49:55','2025-06-19 17:49:55'),(14,'App\\Models\\User',15,'auth_token','ee0388bbd90d057be02f3670962da48ffc8b9b06802aca8790a4aa4fb372a006','[\"*\"]',NULL,NULL,'2025-06-19 17:54:19','2025-06-19 17:54:19'),(15,'App\\Models\\User',16,'auth_token','a60334cad1bde71bb31ccb18035a95926004f4d4a75681fc732daab2e13d8b13','[\"*\"]',NULL,NULL,'2025-06-19 17:54:59','2025-06-19 17:54:59'),(16,'App\\Models\\User',8,'auth_token','745a4ea140c87422a8ff6b10cf8ff5ad27a6532e4e0fe83f90eb1f70a33d0ee1','[\"*\"]',NULL,NULL,'2025-07-03 04:46:57','2025-07-03 04:46:57'),(17,'App\\Models\\User',8,'auth_token','ec8c371e628a61f25bcdafe73bf420cc9e69c003e726382d997007446a2ca619','[\"*\"]',NULL,NULL,'2025-07-04 07:16:24','2025-07-04 07:16:24'),(18,'App\\Models\\User',8,'auth_token','8c6ff22861ab5bd7b60a4b222fc18e555448bd2c34f2a38c6d5af19b95c64a12','[\"*\"]',NULL,NULL,'2025-07-09 07:38:48','2025-07-09 07:38:48');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `product_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `sku` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `upc` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `type` int NOT NULL DEFAULT '0',
  `measure_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `description` text COLLATE utf8mb3_spanish_ci NOT NULL,
  `units` int NOT NULL,
  `width` float NOT NULL,
  `height` float NOT NULL,
  `long` float NOT NULL,
  `weight` float NOT NULL,
  `price` float NOT NULL,
  `tax` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '0',
  `images` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`product_id`),
  KEY `products_measure_id_foreign` (`measure_id`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  CONSTRAINT `products_measure_id_foreign` FOREIGN KEY (`measure_id`) REFERENCES `measures` (`measure_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Cactus bailarín recargable con música','10000713','10000713',0,9,6,'¡EL CACTUS BAILARÍN DEL QUE HABLA TODO EL MUNDO! -\n                \n¡EL CACTUS MÁS FAMOSO DE TIKTOK! - ¡IMITA LA VOZ!\n                \nRECARGABLE\n                \nEs un juguete diseñado especialmente para desarrollar las habilidades motrices y de comunicación de los niños, por que sabemos que estos aprenden imitando; ahora se podrán entretener, reír, bailar, aprender a hablar y pasar un buen momento familiar en la compañía del CACTUS DANCING.\n                \nLO MEJOR DE TENER EL CACTUS BAILARÍN\n                \n\nFácil de usar.\n                \nVersión exclusiva que imita cualquier sonido.\n                \nContiene canciones diferentes\n                \nRespetuoso con el medio ambiente, de material no tóxico y resistente al desgaste.\n                \nEl accesorio perfecto para decoración del hogar.\n                \nSonidos de calidad\n                \n\nNuestro encantador juguete de peluche de cactus, será el regalo perfecto para dar alegría a las personas. \n                \nEl peluche bailará en una forma divertida y cantará canciones alegres, creando un animado ambiente cálido en tu hogar.\n                \n\nEL REGALO PERFECTO\n                \nEs un regalo original para bebés, niños y niñas, hombre o mujer, madres, padres, hermanos, hermanas, novia, novio, parejas, amigos y amigas.\n                \nPara el día de su cumpleaños, navidad, día de san Valentín, aniversarios, día de la madre, fiestas o cualquier ocasión o evento especial.',1,12,32,12,1,36800,'0',NULL,'1'),(2,'Tableta de Dibujo con Luz LED Magic Pad 3 Marcadores','1630445161850','1630445161850',0,9,6,'Descubre el fascinante mundo de la creatividad con nuestra Tableta de Dibujo con Luz LED Magic Pad, un dispositivo innovador que combina tecnología avanzada con la magia del arte. Este conjunto incluye además tres marcadores, llevando la experiencia de dibujo a un nivel superior.\n                \nTableta De Dibujo Con Luz Led Magic Pad 3 Marcadores Gratis\n                \nEl juego incluye 3 marcadores laterales dobles, borrador en seco, tarjeta de refuerzo brillante, guía divertida 30 plantillas.\n                \nPulsa el botón para hacer que tu arte brille súper brillante.\n                \nPantalla única y transparente para rastrear tus diseños favoritos.\n                \nReutilizable: solo tienes que limpiarlo y hacerlo de nuevo.\n                \n\nIncluye: 8 efectos de luz diferentes y coloridos, 3 marcadores de doble cara, 30 plantillas para localizar, jugar y aprender.\n                \nVIDEO: https://drive.google.com/file/d/1OLs68OqESJSB8I_dqjSz80HXhIkwdUZd/view?usp=sharing',1,19,25,2,1,24500,'0',NULL,'1'),(3,'Silla De Oficina Ergonómica Color Negro Espaldar de Malla Transpirable Stay Elit','10002362','10002362',0,5,9,'Tanto si trabajas en tu negocio, en oficina o de Homeoffice, esta Silla de oficina Ergonómica de Stay Elit será perfecta para ti.\n                \nCon su asiento en material de espuma tendrás toda la comodidad para esas largas jornadas de trabajo.\n                \nTu espalda te agradecerá gracias a su diseño de respaldo ergonómico y malla transpirable para mantenerte fresco hasta en los días más calurosos. Ajusta tu silla a una altura cómoda para ti gracias a su ascensor de gas de clase 2.\n                \nCARACTERÍSTICAS TÉCNICAS\n                \n**Hermoso diseño: **Contemporáneo.\n                \n**Alta calidad: **Gracias a sus materiales tiene una gran resistencia.\n                \n**Versatilidad: **Ideal no solo para el hogar, también para la oficina o negocio.\n                \nVer medidas en la imagen, soporta hasta 130Kg\n                \nMATERIALES: \n                · Espuma.\n                · Tela de malla.\n                · Acero.\n                · Plástico.\n                \nLista para ensamblar, facil armado',1,70,100,70,130,161100,'0',NULL,'1'),(4,'Silla De Oficina Ergonómica Color Negro Espaldar de Malla Transpirable Stay Elit','10002362','10002362',0,5,9,'Tanto si trabajas en tu negocio, en oficina o de Homeoffice, esta Silla de oficina Ergonómica de Stay Elit será perfecta para ti.\n                \nCon su asiento en material de espuma tendrás toda la comodidad para esas largas jornadas de trabajo.\n                \nTu espalda te agradecerá gracias a su diseño de respaldo ergonómico y malla transpirable para mantenerte fresco hasta en los días más calurosos. Ajusta tu silla a una altura cómoda para ti gracias a su ascensor de gas de clase 2.\n                \nCARACTERÍSTICAS TÉCNICAS\n                \n**Hermoso diseño: **Contemporáneo.\n                \n**Alta calidad: **Gracias a sus materiales tiene una gran resistencia.\n                \n**Versatilidad: **Ideal no solo para el hogar, también para la oficina o negocio.\n                \nVer medidas en la imagen, soporta hasta 130Kg\n                \nMATERIALES: \n                · Espuma.\n                · Tela de malla.\n                · Acero.\n                · Plástico.\n                \nLista para ensamblar, facil armado',1,70,100,70,130,161100,'0','1','1'),(5,'Mesa para TV Tunez, Blanco y Café Claro, para televisor de hasta 70 pulgadas','10000263','10000263',0,5,9,'**Mesa para Televisor de hasta ** 70.\n                \nElaborado en Madera aglomerada MDP, recubierta con láminas melamínicas de excelente calidad, en color Blanco y Café Claro.\n                \nTransforma tu espacio de entretenimiento con esta imponente Mesa para Televisor diseñada para ofrecer un equilibrio perfecto entre estilo y funcionalidad. Elaborada en madera aglomerada MDP y recubierta con láminas melamínicas de excelente calidad, esta mesa destaca por su elegante combinación de colores Blanco y Café Claro.\n                \nImportante: Este producto no incluye elementos decorativos ni ambientación.\n                \n* Información Importante: * Este producto llega desarmado, Incluye instructivo de fácil armado con todas las instrucciones, el cliente debe armarlo siguiendo el manual paso a paso (No incluye destornilladores ni herramientas caseras básicas necesarias para armar. *Por favor tenga cuidado al armar y no fuerce las piezas.*Las imágenes son ambientadas, su compra no incluye: accesorios, electrodomésticos, objetos decorativos, aparatos electrónicos, instalación, grifería, ni ningún otro producto. Producto de fabricación nacional, excelente calidad.',1,160,47,35,1300,240500,'0','1|2|3|4|5|6|7|8|9','1'),(6,'Sillas Acolchadas Tipo Bar','10000233','10000233',0,5,9,'Silla Acolchada Tipo Bar. \n                \nSilla Tapizada en Eco cuero de mayor resistencia que el cuero ecológico y que recubre una espuma de alta densidad haciendo su asiento y espaldar cómodo y confortable. \n                \nCon base cromada Hidráulica para graduar su altura a tu necesidad. \n                \nCaucho macizo antideslizante en la parte inferior de la base para evitar rayar los pisos.\n                \n\nIMPORTANTE\n                \nHidráulico trae un tapón que se debe retirar al momento de ensamblar (retirar y Botar)\n                \nRecomendaciones de limpieza\n                \nLimpiar la silla regularmente con un trapo húmedo para mantenerla libre de polvo o mugre en general, no usar esponjillas, detergentes, solventes, hipoclorito o sustancias que puedan deteriorar la silla.\n                \nNo se siente en los brazos o el espaldar de la silla.\n                \nUso interior, no exterior.\n                \nRecuerda que por ser una pieza de ensamble se debe de hacer un ajuste periódicamente.\n                \n\n*EL DESPACHO SE REALIZARÁ EN 5 DÍAS HÁBILES A PARTIR DEL MOMENTO DE LA COMPRA*',2,41,113,35,13,397000,'0','1|2|3|4|5|6|7','1'),(7,'Silla Plegable Playa Camping Incluye Funda Y Portavaso Rojo','10002363','10002363',0,5,9,'GARDECOR BY STAY ELIT SILLA PLEGABLE DE CAMPISMO \n                \n¡Complementa tus viajes en todo momento con la nueva silla plegable para camping, playa o paseos de Stay Elit! La silla cuenta con un hueco para vaso en uno de los reposabrazos. ¡Ideal para llevarla a donde sea! Al ser una silla plegable es fácil de transportar ocupando el menor espacio posible, además incluye una bolsa con asa para guardarla. ¡Calidad garantizada! Sus materiales son altamente resistentes, su estructura es de acero y tela tipo poliéster. \n                \nBENEFICIOS · Cómoda gracias a su diseño ergonómico. · Ideal para actividades en el exterior y el hogar. \n                \nCONTENIDO 1 Silla plegable de campismo. \n                \nCARACTERÍSTICAS TÉCNICAS Hermoso diseño: \nContemporáneo. Alta calidad: Gracias a sus materiales tiene una gran resistencia. \nVersatilidad: Ideal no solo para actividades en el exterior, si no también para el hogar.',1,50,80,50,1.8,65600,'0','1|2|3|4|5|6','1'),(8,'Escritorio Mesa de Computador Bertolini','10000189','10000189',0,5,9,'Escritorio Pixel Bertolini 3360 - Color Blanco',1,50,80,50,1.8,166100,'0','1|2|3|4','1');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profiles`
--

DROP TABLE IF EXISTS `profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profiles` (
  `profile_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `permissions` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`profile_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profiles`
--

LOCK TABLES `profiles` WRITE;
/*!40000 ALTER TABLE `profiles` DISABLE KEYS */;
INSERT INTO `profiles` VALUES (1,'Buyer','W','1'),(2,'Administrador','A','1'),(3,'System','*','1');
/*!40000 ALTER TABLE `profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profiles_modules`
--

DROP TABLE IF EXISTS `profiles_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profiles_modules` (
  `profile_module_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `profile_id` bigint unsigned NOT NULL,
  `module_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`profile_module_id`),
  KEY `profiles_modules_profile_id_foreign` (`profile_id`),
  KEY `profiles_modules_module_id_foreign` (`module_id`),
  CONSTRAINT `profiles_modules_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`),
  CONSTRAINT `profiles_modules_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`profile_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profiles_modules`
--

LOCK TABLES `profiles_modules` WRITE;
/*!40000 ALTER TABLE `profiles_modules` DISABLE KEYS */;
/*!40000 ALTER TABLE `profiles_modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profiles_submodules`
--

DROP TABLE IF EXISTS `profiles_submodules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profiles_submodules` (
  `profile_submodule_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `profile_id` bigint unsigned NOT NULL,
  `submodule_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`profile_submodule_id`),
  KEY `profiles_submodules_profile_id_foreign` (`profile_id`),
  KEY `profiles_submodules_submodule_id_foreign` (`submodule_id`),
  CONSTRAINT `profiles_submodules_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`profile_id`),
  CONSTRAINT `profiles_submodules_submodule_id_foreign` FOREIGN KEY (`submodule_id`) REFERENCES `submodules` (`submodule_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profiles_submodules`
--

LOCK TABLES `profiles_submodules` WRITE;
/*!40000 ALTER TABLE `profiles_submodules` DISABLE KEYS */;
/*!40000 ALTER TABLE `profiles_submodules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `providers`
--

DROP TABLE IF EXISTS `providers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `providers` (
  `provider_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `nit` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`provider_id`),
  KEY `providers_user_id_foreign` (`user_id`),
  CONSTRAINT `providers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `providers`
--

LOCK TABLES `providers` WRITE;
/*!40000 ALTER TABLE `providers` DISABLE KEYS */;
/*!40000 ALTER TABLE `providers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sections`
--

DROP TABLE IF EXISTS `sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sections` (
  `section_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `warehouse_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `capacity` int NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`section_id`),
  KEY `sections_warehouse_id_foreign` (`warehouse_id`),
  CONSTRAINT `sections_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`warehouse_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sections`
--

LOCK TABLES `sections` WRITE;
/*!40000 ALTER TABLE `sections` DISABLE KEYS */;
/*!40000 ALTER TABLE `sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `setting_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name_store` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `logo_store` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `language_id` bigint unsigned NOT NULL,
  `currency_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`setting_id`),
  KEY `settings_language_id_foreign` (`language_id`),
  KEY `settings_currency_id_foreign` (`currency_id`),
  CONSTRAINT `settings_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`currency_id`),
  CONSTRAINT `settings_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`language_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `specifications`
--

DROP TABLE IF EXISTS `specifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `specifications` (
  `specification_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`specification_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specifications`
--

LOCK TABLES `specifications` WRITE;
/*!40000 ALTER TABLE `specifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `specifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `specifications_products`
--

DROP TABLE IF EXISTS `specifications_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `specifications_products` (
  `specification_product_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `specification_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `value` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`specification_product_id`),
  KEY `specifications_products_specification_id_foreign` (`specification_id`),
  KEY `specifications_products_product_id_foreign` (`product_id`),
  CONSTRAINT `specifications_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  CONSTRAINT `specifications_products_specification_id_foreign` FOREIGN KEY (`specification_id`) REFERENCES `specifications` (`specification_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specifications_products`
--

LOCK TABLES `specifications_products` WRITE;
/*!40000 ALTER TABLE `specifications_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `specifications_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `submodules`
--

DROP TABLE IF EXISTS `submodules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `submodules` (
  `submodule_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `position` int NOT NULL,
  `icon` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `route` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `module_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`submodule_id`),
  KEY `submodules_module_id_foreign` (`module_id`),
  CONSTRAINT `submodules_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `submodules`
--

LOCK TABLES `submodules` WRITE;
/*!40000 ALTER TABLE `submodules` DISABLE KEYS */;
/*!40000 ALTER TABLE `submodules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `taxes`
--

DROP TABLE IF EXISTS `taxes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `taxes` (
  `tax_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `percentage` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`tax_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `taxes`
--

LOCK TABLES `taxes` WRITE;
/*!40000 ALTER TABLE `taxes` DISABLE KEYS */;
/*!40000 ALTER TABLE `taxes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tokens`
--

DROP TABLE IF EXISTS `tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tokens` (
  `token_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `token` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`token_id`),
  KEY `tokens_user_id_foreign` (`user_id`),
  CONSTRAINT `tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tokens`
--

LOCK TABLES `tokens` WRITE;
/*!40000 ALTER TABLE `tokens` DISABLE KEYS */;
INSERT INTO `tokens` VALUES (1,1,'1|eMOYXn0jnUvRrBggHVArw9ptlZodpsY1X1L9kp0Pb19d9411','2025-06-01 03:48:46','2025-05-30 20:25:31','2025-05-31 03:48:46'),(2,4,'2|oFWeUBqnyuuWLlmcHozayKNy3qsndK4ryGrt1XZI645304d8','2025-06-01 03:50:09','2025-05-31 03:49:32','2025-05-31 03:50:09'),(3,5,'3|zYEqLGZrNTW4QKg9Z87SABRarcNAdqIdQPc7HIJNcce24151','2025-06-01 04:17:03','2025-05-31 04:17:03','2025-05-31 04:17:03'),(4,6,'4|J24Z6Z4NEorNhmc7ktBGz8Skp3scjtBe2OV2912p4773f915','2025-06-01 04:22:29','2025-05-31 04:22:29','2025-05-31 04:22:29'),(5,7,'5|qMXuazKG1jZxVhHfnRddtsjGTwvd8w2mqJ9wSYI35e7b5fca','2025-06-15 02:33:54','2025-06-14 02:10:05','2025-06-14 02:33:54'),(6,8,'6|5UJy1utihEJ0Mf2h8ZHe0TiNiH45vkj8vjfzgNuk0b4529f2','2025-06-15 08:42:27','2025-06-14 02:37:52','2025-06-14 08:42:27'),(7,8,'7|hc2cGdFv3sNcewB50IgWpOK9pcLOzVkutVrur9vj0e5cc579','2025-06-20 07:44:27','2025-06-18 08:10:10','2025-06-19 07:44:27'),(8,9,'8|LJEjSKzE2bOoqvRHVKGTsn6KnLdIHw3WwQzqYVo84557d305','2025-06-20 07:49:05','2025-06-19 07:49:05','2025-06-19 07:49:05'),(9,10,'9|5wkJfaX3oV6zBUGF5n7iDQXW644rEQwHKKZgxuQ924135dc0','2025-06-20 07:49:41','2025-06-19 07:49:41','2025-06-19 07:49:41'),(10,11,'10|x8dsFiOVOvk3Jy4LjPya96JDcwrw7GZ9riP3cY8W5e335d1e','2025-06-20 07:52:05','2025-06-19 07:52:05','2025-06-19 07:52:05'),(11,12,'11|c25wVUWderJTzGDDgntMEuUQp9Fx7iKPR29APEud68655004','2025-06-20 17:13:17','2025-06-19 17:13:17','2025-06-19 17:13:17'),(12,13,'12|swKai35A93XqK46z6s3jfABE9q9mH7Uf3Acf0x6haee65a3f','2025-06-20 17:45:50','2025-06-19 17:45:50','2025-06-19 17:45:50'),(13,14,'13|Px4vE9RVHqIIDcrLzCHtp7NUWFec02ObYTwzET8i94618789','2025-06-20 17:49:55','2025-06-19 17:49:55','2025-06-19 17:49:55'),(14,15,'14|1DXX5CpgSs430F1fIeqdLuHSnX22hNOPPnusU5Kje978b9a3','2025-06-20 17:54:19','2025-06-19 17:54:19','2025-06-19 17:54:19'),(15,16,'15|0ZIAGjkXUA3qNGDAhv0A6OyfdWlohmItno1jWXqO5a7bfe7f','2025-06-20 17:54:59','2025-06-19 17:54:59','2025-06-19 17:54:59'),(16,8,'16|J7KSGwJcmohHd0xttLnWwFXXdTsxSXoehpM7B8wu15099e6a','2025-07-04 04:46:57','2025-07-03 04:46:57','2025-07-03 04:46:57'),(17,8,'17|JslNC7MlGaysRZFgJt7s7a7PR1K3Ci1Zk7S6rBZAa84e7be2','2025-07-05 07:16:24','2025-07-04 07:16:24','2025-07-04 07:16:24'),(18,8,'18|RYESGSJGRCQCYVLIJwYW9l7vyyMu6HrjaapnCJNO66e1d831','2025-07-10 07:38:48','2025-07-09 07:38:48','2025-07-09 07:38:48');
/*!40000 ALTER TABLE `tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Buyer Client Test','client2024@web.co',NULL,'$2y$12$5OnUBg0tuumQGf5EkWYxBOVuKddHmkqrmAE/n4UeNboRGLSwqRVg.','1',NULL,'2025-05-01 01:33:12','2025-05-01 01:33:12'),(2,'Admin','admin2024@ecommerce.co',NULL,'$2y$12$GXH.P.As.u1OE/gfzuKIv.9DW0jBc5gMga5p4tmTd/lwPr6BR2nnO','1',NULL,'2025-05-01 01:33:12','2025-05-01 01:33:12'),(3,'System','system2024@ecommerce.co',NULL,'$2y$12$8jIOi1iQ7YfhCGZLvUHr2.1pRkwH/nHhdYNydy/S4hCW7jKWewR4a','1',NULL,'2025-05-01 01:33:12','2025-05-01 01:33:12'),(4,NULL,'client2025@web.co',NULL,'$2y$12$NQhHScTrj2cSz1ctCKEaCeRcR15q8NdGaLZvVQrIggU4MIZGcMjU2','1',NULL,'2025-05-31 03:49:32','2025-05-31 03:49:32'),(5,NULL,'client20@web.co',NULL,'$2y$12$DDtAXZx/s91UdC5zIUGLsO.x5q.HDc8CHMW54GycPXrM7xqm1Er4q','1',NULL,'2025-05-31 04:17:03','2025-05-31 04:17:03'),(6,NULL,'client19@web.co',NULL,'$2y$12$NZ3nG7zzugtSHmPh2lJpQO0Z4WDYT2tIqTudA45c.WLR5ja14ebZq','1',NULL,'2025-05-31 04:22:29','2025-05-31 04:22:29'),(7,NULL,'buy25@gmail.com',NULL,'$2y$12$BksZJLbqsQEkI7Qq7JHO7.KhE2Y6A73LM.26MZljmlSfLuMNcwDzu','1',NULL,'2025-06-14 02:10:05','2025-06-14 02:10:05'),(8,NULL,'buy27@gmail.com',NULL,'$2y$12$U53cfARNdeVqBXDfK97nWegg1/59GX/mRIRTetAFaf5tajCRiRCaW','1',NULL,'2025-06-14 02:37:52','2025-06-14 02:37:52'),(9,NULL,'buy28@gmail.com',NULL,'$2y$12$370Y.BYqjm7t4xfgvIWGuuytYkRaUCFEKhc5KwYxZtW4iaIoOhMCm','1',NULL,'2025-06-19 07:49:05','2025-06-19 07:49:05'),(10,NULL,'buy29@gmail.com',NULL,'$2y$12$l3H7jTrtIEjmlWs2VnV.VuI4QJCEX8oPhGxOSCQBKnKI1/W/XaBjm','1',NULL,'2025-06-19 07:49:41','2025-06-19 07:49:41'),(11,NULL,'buy30@gmail.com',NULL,'$2y$12$xExCEEVpWyzAvdPTFw360O.JORmzQMgpiFmFduUVgF4wFRQhlLKWe','1',NULL,'2025-06-19 07:52:05','2025-06-19 07:52:05'),(12,NULL,'Buy40@gmail.com',NULL,'$2y$12$qzgTlpTB4TPPVGLu68u0pOzdVPPSz5cL/73PsksMc7sOhlJ/RtJLC','1',NULL,'2025-06-19 17:13:17','2025-06-19 17:13:17'),(13,NULL,'buy41@gmail.com',NULL,'$2y$12$I.Rnkpv8klWJX1lAt.fz.uiFQLLTqE8PpZ5r8F8dsHod/lO9dshYW','1',NULL,'2025-06-19 17:45:50','2025-06-19 17:45:50'),(14,NULL,'buy42@gmail.com',NULL,'$2y$12$3/ICt8bsyOpeLxAhAAgEh.J.30HgIiwjHyfFiPUEUFZ/sc33aaoDy','1',NULL,'2025-06-19 17:49:55','2025-06-19 17:49:55'),(15,NULL,'buy43@gmail.com',NULL,'$2y$12$kLbqKxs.wpeW7If9WdVFPeYUyZKLIxD2faSjvY5aOSQKOc3gUIDta','1',NULL,'2025-06-19 17:54:19','2025-06-19 17:54:19'),(16,NULL,'buy44@gmail.com',NULL,'$2y$12$/qKoLcIFiMr0wUQpPgb2.O6QVCzCbTgncHC5Ar5MYn5GT50hIGNJG','1',NULL,'2025-06-19 17:54:59','2025-06-19 17:54:59');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users_modules`
--

DROP TABLE IF EXISTS `users_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_modules` (
  `user_module_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `module_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`user_module_id`),
  KEY `users_modules_user_id_foreign` (`user_id`),
  KEY `users_modules_module_id_foreign` (`module_id`),
  CONSTRAINT `users_modules_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`),
  CONSTRAINT `users_modules_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users_modules`
--

LOCK TABLES `users_modules` WRITE;
/*!40000 ALTER TABLE `users_modules` DISABLE KEYS */;
/*!40000 ALTER TABLE `users_modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users_profiles`
--

DROP TABLE IF EXISTS `users_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_profiles` (
  `user_profile_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `profile_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`user_profile_id`),
  KEY `users_profiles_user_id_foreign` (`user_id`),
  KEY `users_profiles_profile_id_foreign` (`profile_id`),
  CONSTRAINT `users_profiles_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`profile_id`),
  CONSTRAINT `users_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users_profiles`
--

LOCK TABLES `users_profiles` WRITE;
/*!40000 ALTER TABLE `users_profiles` DISABLE KEYS */;
INSERT INTO `users_profiles` VALUES (1,1,1,'1'),(2,2,2,'1');
/*!40000 ALTER TABLE `users_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users_submodules`
--

DROP TABLE IF EXISTS `users_submodules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_submodules` (
  `user_submodule_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `submodule_id` bigint unsigned NOT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`user_submodule_id`),
  KEY `users_submodules_user_id_foreign` (`user_id`),
  KEY `users_submodules_submodule_id_foreign` (`submodule_id`),
  CONSTRAINT `users_submodules_submodule_id_foreign` FOREIGN KEY (`submodule_id`) REFERENCES `submodules` (`submodule_id`),
  CONSTRAINT `users_submodules_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users_submodules`
--

LOCK TABLES `users_submodules` WRITE;
/*!40000 ALTER TABLE `users_submodules` DISABLE KEYS */;
/*!40000 ALTER TABLE `users_submodules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `warehouses`
--

DROP TABLE IF EXISTS `warehouses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `warehouses` (
  `warehouse_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `own` tinyint(1) NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `address_id` bigint unsigned NOT NULL,
  `provider_id` bigint unsigned DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb3_spanish_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`warehouse_id`),
  KEY `warehouses_address_id_foreign` (`address_id`),
  KEY `warehouses_provider_id_foreign` (`provider_id`),
  CONSTRAINT `warehouses_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`address_id`),
  CONSTRAINT `warehouses_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `providers` (`provider_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warehouses`
--

LOCK TABLES `warehouses` WRITE;
/*!40000 ALTER TABLE `warehouses` DISABLE KEYS */;
/*!40000 ALTER TABLE `warehouses` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-07-08 22:16:35
