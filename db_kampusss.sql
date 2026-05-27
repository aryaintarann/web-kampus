/*
SQLyog Community v13.1.5  (64 bit)
MySQL - 10.4.24-MariaDB : Database - db_kampusss
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_kampusss` /*!40100 DEFAULT CHARACTER SET utf8mb4 */;

USE `db_kampusss`;

/*Table structure for table `tbmahasiswa` */

DROP TABLE IF EXISTS `tbmahasiswa`;

CREATE TABLE `tbmahasiswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jk` char(1) NOT NULL,
  `tmp_lahir` varchar(100) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telp` varchar(20) NOT NULL,
  `angkatan` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4;

/*Data for the table `tbmahasiswa` */

insert  into `tbmahasiswa`(`id`,`nim`,`nama`,`jk`,`tmp_lahir`,`tgl_lahir`,`alamat`,`email`,`telp`,`angkatan`) values 
(2,'210030041','Ayu Vania','P','Canggu','2024-05-01','Canggu','admin@gmail.com','0851771991721',2022),
(3,'220030041','Yohanes','L','Denpasar','2024-05-01','Denpasar','yohanes@gmail.com','085878199191',2022),
(4,'230030031','kadek jerky','L','Lombok','2024-05-01','Lombok','jerky@gmail.com','086788112311',2023),
(5,'230010012','Ketut Fabregas','L','Tabanan','2024-05-01','Tabanan','ketut@gmail.com','086771899113',2023),
(6,'210030011','Dean asmara','P','Canggu','2024-05-01','Canggu','dean@gmail.com','085717891231',2021),
(7,'220030011','Keshi Limbo','P','Denpasar','2024-05-01','Denpasar','keshi@gmail.com','085781221312',2022),
(8,'230040021','dharma wiweka','L','Lombok','2024-05-01','Lombok','dharma@gmail.com','086781223124',2023),
(9,'220030009','Nyoman Jeremy','L','Manado','2024-05-01','Denpasar','jeremy@gmail.com','086771883112',2022),
(10,'230010001','Kadek Suminteng','P','Spanyol','2024-05-01','Canggu','suminteng@gmail.com','086778991013',2023);

/*Table structure for table `tbprodi` */

DROP TABLE IF EXISTS `tbprodi`;

CREATE TABLE `tbprodi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_prodi` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

/*Data for the table `tbprodi` */

insert  into `tbprodi`(`id`,`nama_prodi`) values 
(1,'Sistem Informasii'),
(2,'Sistem Komputer'),
(3,'Bisnis Digital'),
(4,'Teknologi Informasi'),
(5,'Duall Degree'),
(6,'HUKUM');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
