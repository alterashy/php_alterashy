CREATE DATABASE IF not exists testdb;
USE testdb;

CREATE TABLE `person` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(200) NOT NULL,
  `alamat` varchar(200) default NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `person` VALUES 
(1,'sentot','bandung'),
(2,'ali','jakarta'),
(3,'mahfud','cimahi'),
(4,'shena','bali');
(5,'gembul','surabaya'),

CREATE TABLE `hobi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `person_id` int(11) default NULL,
  `hobi` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB default charset=latin1;

INSERT INTO `hobi` VALUES 
(1,1,'Futsal'),
(2,1,'Soccer'),
(3,1,'Tenis Meja'),
(4,2,'Basket'),
(5,2,'Renang'),
(6,3,'Futsal'),
(7,3,'Membaca'),
(8,3,'Renang'),
(9,3,'Game'),
(10,4,'Renang'),
(11,5,'Jalan-Jalan');