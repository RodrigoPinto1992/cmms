-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         10.4.32-MariaDB - mariadb.org binary distribution
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.15.0.7171
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para cmms
CREATE DATABASE IF NOT EXISTS `cmms` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci */;
USE `cmms`;

-- Volcando estructura para tabla cmms.cliente
CREATE TABLE IF NOT EXISTS `cliente` (
  `id_cliente` int(4) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_cliente` varchar(100) NOT NULL,
  PRIMARY KEY (`id_cliente`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Volcando datos para la tabla cmms.cliente: ~3 rows (aproximadamente)
DELETE FROM `cliente`;
INSERT INTO `cliente` (`id_cliente`, `nombre_cliente`) VALUES
	(1, 'Dra. Nelly Carolina Giron Crespo'),
	(2, 'Hospital Ginecologico'),
	(3, 'Dra. Margarita Aracely Santos de Pinto');

-- Volcando estructura para tabla cmms.equipo
CREATE TABLE IF NOT EXISTS `equipo` (
  `numero_serie` varchar(25) NOT NULL,
  `id_modelo` int(4) unsigned NOT NULL,
  `id_cliente` int(4) unsigned NOT NULL,
  `clase_60601` varchar(25) DEFAULT NULL,
  `tipo_60601` varchar(25) DEFAULT NULL,
  PRIMARY KEY (`numero_serie`),
  KEY `FK_id_modelo` (`id_modelo`),
  KEY `FK_id_cliente` (`id_cliente`),
  CONSTRAINT `FK_id_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_id_modelo` FOREIGN KEY (`id_modelo`) REFERENCES `modelo` (`id_modelo`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Volcando datos para la tabla cmms.equipo: ~1 rows (aproximadamente)
DELETE FROM `equipo`;
INSERT INTO `equipo` (`numero_serie`, `id_modelo`, `id_cliente`, `clase_60601`, `tipo_60601`) VALUES
	('NN9-5C000106', 1, 1, NULL, NULL);

-- Volcando estructura para tabla cmms.fabricante
CREATE TABLE IF NOT EXISTS `fabricante` (
  `id_fabricante` int(4) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_fabricante` varchar(50) NOT NULL,
  PRIMARY KEY (`id_fabricante`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci COMMENT='listado de fabricantes/marcas de dispositivos medicos';

-- Volcando datos para la tabla cmms.fabricante: ~1 rows (aproximadamente)
DELETE FROM `fabricante`;
INSERT INTO `fabricante` (`id_fabricante`, `nombre_fabricante`) VALUES
	(1, 'Mindray');

-- Volcando estructura para tabla cmms.modelo
CREATE TABLE IF NOT EXISTS `modelo` (
  `id_modelo` int(4) unsigned NOT NULL AUTO_INCREMENT,
  `id_fabricante` int(4) unsigned NOT NULL,
  `nombre_modelo` varchar(50) NOT NULL,
  `id_gmdn` varchar(6) NOT NULL,
  PRIMARY KEY (`id_modelo`),
  KEY `FK_id_fabricante` (`id_fabricante`),
  KEY `FK_id_gmdn` (`id_gmdn`),
  CONSTRAINT `FK_id_fabricante` FOREIGN KEY (`id_fabricante`) REFERENCES `fabricante` (`id_fabricante`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_id_gmdn` FOREIGN KEY (`id_gmdn`) REFERENCES `tipo_equipo` (`id_gmdn`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci COMMENT='modelos de dispositivos médicos propios de cada fabricante';

-- Volcando datos para la tabla cmms.modelo: ~1 rows (aproximadamente)
DELETE FROM `modelo`;
INSERT INTO `modelo` (`id_modelo`, `id_fabricante`, `nombre_modelo`, `id_gmdn`) VALUES
	(1, 1, 'Nuewa N9', '40761');

-- Volcando estructura para tabla cmms.tipo_equipo
CREATE TABLE IF NOT EXISTS `tipo_equipo` (
  `id_gmdn` varchar(6) NOT NULL,
  `nombre_comun` varchar(50) NOT NULL,
  `nombre_gmdn` varchar(100) NOT NULL,
  `descrip_gmdn` varchar(300) NOT NULL,
  PRIMARY KEY (`id_gmdn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Volcando datos para la tabla cmms.tipo_equipo: ~1 rows (aproximadamente)
DELETE FROM `tipo_equipo`;
INSERT INTO `tipo_equipo` (`id_gmdn`, `nombre_comun`, `nombre_gmdn`, `descrip_gmdn`) VALUES
	('40761', 'Ecógrafo para uso general', 'General-purpose ultrasound imaging system', 'Conjunto de dispositivos fijo o móvil diseñado para recopilar, visualizar y analizar imágenes \r\necográficas durante diversas pruebas de diagnóstico por imagen extracorporales o intracorporales, \r\npor ejemplo cardíacas, obstetro-ginecológicas, de mama, de próstata, vasculares e intraquirúrgicas. ');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
