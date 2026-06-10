-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.17.0.7270
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_aspmb
CREATE DATABASE IF NOT EXISTS `db_aspmb` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `db_aspmb`;

-- Dumping structure for table db_aspmb.tabel_dokumen
CREATE TABLE IF NOT EXISTS `tabel_dokumen` (
  `id_doc` int(10) NOT NULL AUTO_INCREMENT,
  `id_regis` int(10) NOT NULL,
  `pas_foto` varchar(50) NOT NULL,
  `ijazah` varchar(50) NOT NULL,
  PRIMARY KEY (`id_doc`),
  KEY `FK_tabel_dokumen_tabel_registrasi` (`id_regis`),
  CONSTRAINT `FK_tabel_dokumen_tabel_registrasi` FOREIGN KEY (`id_regis`) REFERENCES `tabel_registrasi` (`id_regis`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table db_aspmb.tabel_orangtua
CREATE TABLE IF NOT EXISTS `tabel_orangtua` (
  `id_orangtua` int(10) NOT NULL AUTO_INCREMENT,
  `id_regis` int(10) NOT NULL,
  `nama_ayah` varchar(60) NOT NULL,
  `pekerjaan_ayah` varchar(20) NOT NULL,
  `penghasilan_ayah` int(10) NOT NULL,
  `nama_ibu` varchar(60) NOT NULL,
  `pekerjaan_ibu` varchar(20) NOT NULL,
  `penghasilan_ibu` int(10) NOT NULL,
  PRIMARY KEY (`id_orangtua`),
  KEY `FK_tabel_orangtua_tabel_registrasi` (`id_regis`),
  CONSTRAINT `FK_tabel_orangtua_tabel_registrasi` FOREIGN KEY (`id_regis`) REFERENCES `tabel_registrasi` (`id_regis`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table db_aspmb.tabel_registrasi
CREATE TABLE IF NOT EXISTS `tabel_registrasi` (
  `id_regis` int(10) NOT NULL AUTO_INCREMENT,
  `username` varchar(15) NOT NULL,
  `nama_depan` varchar(20) NOT NULL,
  `nama_belakang` varchar(40) NOT NULL,
  `tempat_lahir` varchar(25) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('laki-laki','perempuan') NOT NULL,
  `NISN` varchar(10) NOT NULL,
  `agama` varchar(15) NOT NULL,
  `sekolah_asal` varchar(25) NOT NULL,
  `alamat` varchar(25) NOT NULL,
  `telpon` varchar(20) NOT NULL,
  PRIMARY KEY (`id_regis`),
  KEY `FK_tabel_registrasi_tabel_user` (`username`),
  CONSTRAINT `FK_tabel_registrasi_tabel_user` FOREIGN KEY (`username`) REFERENCES `tabel_user` (`username`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table db_aspmb.tabel_user
CREATE TABLE IF NOT EXISTS `tabel_user` (
  `id_user` int(10) NOT NULL AUTO_INCREMENT,
  `username` varchar(15) NOT NULL,
  `password` varchar(250) NOT NULL,
  `email` varchar(50) NOT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data exporting was unselected.

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
