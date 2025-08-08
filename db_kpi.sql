-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table dash_kpi.table_kpi_marketing
CREATE TABLE IF NOT EXISTS `table_kpi_marketing` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tasklist` varchar(100) DEFAULT NULL,
  `kpi` varchar(100) DEFAULT NULL,
  `karyawan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `aktual` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='tabel untuk menghitung kpi marketing';

-- Dumping data for table dash_kpi.table_kpi_marketing: ~13 rows (approximately)
INSERT INTO `table_kpi_marketing` (`id`, `tasklist`, `kpi`, `karyawan`, `deadline`, `aktual`) VALUES
	(1, 'Tasklist 1', 'Sales', 'Budi', '2022-01-10', '2022-01-09'),
	(2, 'Tasklist 2', 'Sales', 'Budi', '2022-01-10', '2022-01-08'),
	(3, 'Tasklist 3', 'Report', 'Budi', '2022-01-10', '2022-01-07'),
	(4, 'Tasklist 4', 'Report', 'Budi', '2022-01-10', '2022-01-12'),
	(5, 'Tasklist 5', 'Sales', 'Adi', '2022-01-10', '2022-01-09'),
	(6, 'Tasklist 6', 'Sales', 'Adi', '2022-01-10', '2022-01-12'),
	(7, 'Tasklist 7', 'Report', 'Adi', '2022-01-10', '2022-01-07'),
	(8, 'Tasklist 8', 'Report', 'Adi', '2022-01-10', '2022-01-07'),
	(9, 'Tasklist 9', 'Sales', 'Rara', '2022-01-10', '2022-01-12'),
	(10, 'Tasklist 10', 'Sales', 'Rara', '2022-01-10', '2022-01-09'),
	(11, 'Tasklist 11', 'Report', 'Rara', '2022-01-10', '2022-01-12'),
	(12, 'Tasklist 12', 'Report', 'Doni', '2022-01-10', '2022-01-09'),
	(13, 'Tasklist 13', 'Sales', 'Doni', '2022-01-10', '2022-01-12');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
