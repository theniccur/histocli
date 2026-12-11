-- MySQL dump 10.13  Distrib 8.4.6, for Win64 (x86_64)
--
-- Host: localhost    Database: histocli3
-- ------------------------------------------------------
-- Server version	8.4.6

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `ctacont_mes`
--

DROP TABLE IF EXISTS `ctacont_mes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ctacont_mes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `anio` int NOT NULL,
  `mes` int NOT NULL,
  `total_pesos_caja` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_dolar_caja` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_pesos_cc` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_dolar_cc` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_otros_caja` decimal(15,2) NOT NULL DEFAULT '0.00',
  `username` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ctacont_mes`
--

LOCK TABLES `ctacont_mes` WRITE;
/*!40000 ALTER TABLE `ctacont_mes` DISABLE KEYS */;
/*!40000 ALTER TABLE `ctacont_mes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ctacont_mes_paciente`
--

DROP TABLE IF EXISTS `ctacont_mes_paciente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ctacont_mes_paciente` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_paciente` int NOT NULL,
  `anio` int NOT NULL,
  `mes` int NOT NULL,
  `saldo_pesos` decimal(15,2) NOT NULL DEFAULT '0.00',
  `saldo_dolares` decimal(15,2) NOT NULL DEFAULT '0.00',
  `username` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ctacont_mes_paciente`
--

LOCK TABLES `ctacont_mes_paciente` WRITE;
/*!40000 ALTER TABLE `ctacont_mes_paciente` DISABLE KEYS */;
/*!40000 ALTER TABLE `ctacont_mes_paciente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mov_caja`
--

DROP TABLE IF EXISTS `mov_caja`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mov_caja` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_ctacont_mes` int NOT NULL,
  `tipo_mov` int NOT NULL COMMENT '0: entrada\n1:salida',
  `fecha` date NOT NULL,
  `id_paciente` int DEFAULT NULL,
  `moneda` int NOT NULL COMMENT '0:pesos\n1:dolar\n2:otro',
  `tipo_cta` int NOT NULL COMMENT '0:caja\n1:cta cte bancaria',
  `monto` decimal(15,2) NOT NULL DEFAULT '0.00',
  `descripcion` text,
  `cierre_mes` int NOT NULL COMMENT '0:periodo en curso\n1:balance cerrado.',
  `usu_alta` varchar(50) NOT NULL,
  `usu_mod` varchar(50) DEFAULT NULL,
  `fec_alta` datetime NOT NULL,
  `fec_mod` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mov_caja`
--

LOCK TABLES `mov_caja` WRITE;
/*!40000 ALTER TABLE `mov_caja` DISABLE KEYS */;
/*!40000 ALTER TABLE `mov_caja` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mov_paciente`
--

DROP TABLE IF EXISTS `mov_paciente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mov_paciente` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_paciente` int NOT NULL,
  `id_mov_caja` int DEFAULT NULL,
  `fecha` date NOT NULL,
  `username` varchar(50) NOT NULL,
  `tipo_mov` int NOT NULL COMMENT '0: entrada\n1: salida',
  `id_histo` int DEFAULT NULL,
  `id_producto` int DEFAULT NULL,
  `moneda` int NOT NULL COMMENT '0:pesos\n1:dolar\n2:otro',
  `monto` decimal(15,2) NOT NULL DEFAULT '0.00',
  `descripcion` text,
  `cierre_mes` int NOT NULL COMMENT '0:periodo en curso\n1:balance cerrado.',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mov_paciente`
--

LOCK TABLES `mov_paciente` WRITE;
/*!40000 ALTER TABLE `mov_paciente` DISABLE KEYS */;
/*!40000 ALTER TABLE `mov_paciente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `producto_paciente`
--

DROP TABLE IF EXISTS `producto_paciente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `producto_paciente` (
  `id` int NOT NULL,
  `id_producto` int NOT NULL,
  `cantidad` decimal(10,0) NOT NULL,
  `id_histo` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `producto_paciente`
--

LOCK TABLES `producto_paciente` WRITE;
/*!40000 ALTER TABLE `producto_paciente` DISABLE KEYS */;
/*!40000 ALTER TABLE `producto_paciente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `referidos`
--

DROP TABLE IF EXISTS `referidos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referidos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_paciente` int NOT NULL,
  `id_referido` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COMMENT='tabla de pacientes referidos por otros. Relación padre hijo anidada.\r\nEl sistema deberá validar que un paciente no puede contener un referido el cual es/fue el recomendador de éste.\r\nVarios pacientes pueden haber referido al mismo paciente nuevo.';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `referidos`
--

LOCK TABLES `referidos` WRITE;
/*!40000 ALTER TABLE `referidos` DISABLE KEYS */;
/*!40000 ALTER TABLE `referidos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `horarios`
--

DROP TABLE IF EXISTS `horarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `horarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_profesional` int NOT NULL,
  `ludesde` time NOT NULL,
  `luhasta` time NOT NULL,
  `madesde` time NOT NULL,
  `mahasta` time NOT NULL,
  `midesde` time NOT NULL,
  `mihasta` time NOT NULL,
  `judesde` time NOT NULL,
  `juhasta` time NOT NULL,
  `videsde` time NOT NULL,
  `vihasta` time NOT NULL,
  `sadesde` time NOT NULL,
  `sahasta` time NOT NULL,
  `dodesde` time NOT NULL,
  `dohasta` time NOT NULL,
  `vigencia` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `horarios`
--

LOCK TABLES `horarios` WRITE;
/*!40000 ALTER TABLE `horarios` DISABLE KEYS */;
/*!40000 ALTER TABLE `horarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `producto`
--

DROP TABLE IF EXISTS `producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `producto` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `producto`
--

LOCK TABLES `producto` WRITE;
/*!40000 ALTER TABLE `producto` DISABLE KEYS */;
INSERT INTO `producto` VALUES (1,'RETINAGE','CREMA PARA LA CARA'),(2,'CREMA XXL','CREMA DE EJEMPLO');
/*!40000 ALTER TABLE `producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `diagnosticogrupo`
--

DROP TABLE IF EXISTS `diagnosticogrupo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `diagnosticogrupo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_paciente` int NOT NULL,
  `id_diagnostico` int NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diagnosticogrupo`
--

LOCK TABLES `diagnosticogrupo` WRITE;
/*!40000 ALTER TABLE `diagnosticogrupo` DISABLE KEYS */;
/*!40000 ALTER TABLE `diagnosticogrupo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `diagnostico`
--

DROP TABLE IF EXISTS `diagnostico`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `diagnostico` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descrip` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diagnostico`
--

LOCK TABLES `diagnostico` WRITE;
/*!40000 ALTER TABLE `diagnostico` DISABLE KEYS */;
INSERT INTO `diagnostico` VALUES (1,'peludismo','muchos pelos'),(2,'acne','granitos'),(3,'varices','venas que se ven feo'),(4,'flacides','carnes caidas jaja'),(5,'celulitis','piel de naranja'),(6,'meteorismo','pedos olorosos'),(7,'fiebre',NULL);
/*!40000 ALTER TABLE `diagnostico` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menutree`
--

DROP TABLE IF EXISTS `menutree`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menutree` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `ruta` varchar(500) DEFAULT NULL,
  `imagen` varchar(500) DEFAULT NULL,
  `descrip` text,
  `id_padre` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menutree`
--

LOCK TABLES `menutree` WRITE;
/*!40000 ALTER TABLE `menutree` DISABLE KEYS */;
INSERT INTO `menutree` VALUES (1,'Mantenimiento',NULL,NULL,NULL,NULL),(2,'Calendario',NULL,NULL,NULL,NULL),(3,'Reportes y Consultas',NULL,NULL,NULL,NULL),(4,'Tableros',NULL,NULL,NULL,NULL),(5,'Area',NULL,NULL,'areas afectadas donde se aplican las intervenciones. xejemplo: manos, pies, facial, abdomen, muslo, gluteos, cabello, etc...',1),(6,'Departamento',NULL,NULL,'departamentos o areas medicas',1),(7,'Diagnosticos',NULL,NULL,'los diagnosticos',1),(8,'Estados Turnos',NULL,NULL,'valores que manejan los turnos en cuanto a sus estados de operatividad.',1),(9,'Obras Sociales',NULL,NULL,'las obras sociales en unidad de razon social y plan. ejemplo: (OSDE 210, OSDE 310, GALENO 210, GALENO ORO, ETC)',1),(10,'Pacientes',NULL,NULL,'listado de pacientes',1),(11,'Usuarios',NULL,NULL,'usuarios del sistema',1),(12,'Nuevo Turno',NULL,NULL,'alta de turno',2),(13,'Profesionales',NULL,NULL,'profesionales medicos, tecnicos o especialistas',1),(14,'Agendas',NULL,NULL,'agendas y turnos de profesionales',2),(15,'Historias Clinicas',NULL,NULL,NULL,3),(16,'Agenda Personal',NULL,NULL,'agenda del profesional',14);
/*!40000 ALTER TABLE `menutree` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `precios`
--

DROP TABLE IF EXISTS `precios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `precios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `vigencia` date NOT NULL,
  `id_intervencion` int NOT NULL,
  `precio` decimal(15,2) NOT NULL DEFAULT '0.00',
  `moneda` int NOT NULL DEFAULT '0' COMMENT '0:pesos\n1:dolar\n2:otros',
  `descripcion` text,
  `id_producto` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `precios`
--

LOCK TABLES `precios` WRITE;
/*!40000 ALTER TABLE `precios` DISABLE KEYS */;
INSERT INTO `precios` VALUES (1,'2015-09-20',6,25000.00,0,NULL,NULL),(2,'2015-07-22',6,800.00,0,NULL,NULL),(3,'2015-09-15',7,121.00,1,NULL,NULL),(5,'2015-08-01',2,450.00,0,NULL,NULL);
/*!40000 ALTER TABLE `precios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `descuentos`
--

DROP TABLE IF EXISTS `descuentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `descuentos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `estado` int NOT NULL DEFAULT '0' COMMENT '0:activo, 1:inactivo',
  `id_tratamiento_cab` int DEFAULT NULL,
  `id_producto` int DEFAULT NULL,
  `nombre` varchar(50) NOT NULL COMMENT 'nombre del descuento',
  `descripcion` text,
  `fecha_desde` date NOT NULL,
  `fecha_hasta` date DEFAULT NULL COMMENT 'el fecha hasta es opcional para el caso de los descuentos de pacientes..E lpaciente al tener solo fecha descuento "desde", tiene un descuento "activo" vigente para usar en su proximo tratamiento o cosa. Cuando se lo toma sl sistema pondra fecha hasta y de esta manera se "cierra/inactiva" el descuento',
  `porcentaje` decimal(5,2) NOT NULL DEFAULT '0.00',
  `id_intervencion` int DEFAULT NULL,
  `id_paciente` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `descuentos`
--

LOCK TABLES `descuentos` WRITE;
/*!40000 ALTER TABLE `descuentos` DISABLE KEYS */;
INSERT INTO `descuentos` VALUES (1,0,1,NULL,'PROMO MESO CAPILAR 5%','DESCUENTO DE PRIMAVERA MESO CAPILAR PLASMA RICO EN PLAQUETAS','2015-09-01','2015-10-30',5.00,NULL,NULL),(2,0,NULL,NULL,'PROMO PLASMA RP',NULL,'2015-09-01','2015-10-30',10.00,6,NULL);
/*!40000 ALTER TABLE `descuentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tratamiento_det`
--

DROP TABLE IF EXISTS `tratamiento_det`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tratamiento_det` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_tratamiento_cab` int NOT NULL,
  `id_intervencion` int NOT NULL,
  `sesiones` int NOT NULL DEFAULT '1',
  `estado` int NOT NULL DEFAULT '0' COMMENT '0:activo\n1:inactivo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `index1` (`id_tratamiento_cab`,`id_intervencion`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tratamiento_det`
--

LOCK TABLES `tratamiento_det` WRITE;
/*!40000 ALTER TABLE `tratamiento_det` DISABLE KEYS */;
INSERT INTO `tratamiento_det` VALUES (32,1,5,5,0),(33,1,6,5,0),(34,2,15,3,0),(35,2,16,6,0),(36,2,17,4,0),(37,2,18,2,0),(38,3,4,1,0);
/*!40000 ALTER TABLE `tratamiento_det` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-11 11:13:42
