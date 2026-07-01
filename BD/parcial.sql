

DROP TABLE IF EXISTS `tiposangre`;
CREATE TABLE IF NOT EXISTS `tiposangre` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
);



INSERT INTO `tiposangre` (`id`, `Nombre`) VALUES
(1, 'O+ '),
(2, 'O-'),
(3, 'A-'),
(4, 'A+'),
(5, 'B -'),
(6, 'B+'),
(7, 'AB-'),
(8, 'AB+');