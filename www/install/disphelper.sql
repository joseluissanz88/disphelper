-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-10-2021 a las 16:14:04
-- Versión del servidor: 10.4.11-MariaDB
-- Versión de PHP: 7.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `disphelper`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(55) NOT NULL,
  `lastname` varchar(55) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `deviceuser`
--

CREATE TABLE IF NOT EXISTS `deviceuser` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(55) NOT NULL,
  `lastname` varchar(55) NOT NULL,
  `tutor` int(11) DEFAULT NULL,
  `publichealtinfo` longtext NOT NULL,
  `image` longtext NOT NULL,
  `imageformat` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `deviceuser_ibfk_2` (`tutor`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `deviceusermobile`
--

CREATE TABLE IF NOT EXISTS `deviceusermobile` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `phonenumber` int(11) NOT NULL,
  `mobilename` varchar(55) NOT NULL,
  `baterystatus` int(11) NOT NULL,
  `user` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mobilename` (`mobilename`,`user`),
  KEY `user` (`user`),
  KEY `phonenumber` (`phonenumber`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `enclosurereminder`
--

CREATE TABLE IF NOT EXISTS `enclosurereminder` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reminder` varchar(500) NOT NULL,
  `deviceusermobile` int(11) DEFAULT NULL,
  `enclosure` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `deviceusermobile` (`deviceusermobile`),
  KEY `enclosure` (`enclosure`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `enclosurerouter`
--

CREATE TABLE IF NOT EXISTS `enclosurerouter` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `eth0mac` varchar(17) NOT NULL,
  `wlan0mac` varchar(17) NOT NULL,
  `SSID` varchar(25) NOT NULL,
  `password` varchar(25) NOT NULL,
  `enclosure` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wlan0mac` (`wlan0mac`),
  UNIQUE KEY `eth0mac` (`eth0mac`),
  KEY `enclosure` (`enclosure`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `enclosuretype`
--

CREATE TABLE IF NOT EXISTS `enclosuretype` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(55) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `type` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `enclosuretype`
--

INSERT INTO `enclosuretype` (`id`, `type`) VALUES
(1, 'FOOD'),
(2, 'GAMES');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `enlosure`
--

CREATE TABLE IF NOT EXISTS `enlosure` (
  `id` int(11) NOT NULL,
  `name` varchar(55) NOT NULL,
  `type` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `enlosure_ibfk_1` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `phonaslerts`
--

CREATE TABLE IF NOT EXISTS `phonaslerts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `message` varchar(255) NOT NULL,
  `creationdate` datetime NOT NULL,
  `responsedate` datetime DEFAULT NULL,
  `userphone` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `creationdate` (`creationdate`,`userphone`),
  KEY `userphone` (`userphone`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `phonereminder`
--

CREATE TABLE IF NOT EXISTS `phonereminder` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reminder` varchar(500) NOT NULL,
  `status` int(4) NOT NULL,
  `enclosure` int(11) DEFAULT NULL,
  `userphone` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `enclosure` (`enclosure`),
  KEY `userphone` (`userphone`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reminderstatus`
--

CREATE TABLE IF NOT EXISTS `reminderstatus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `state` varchar(55) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `state` (`state`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `reminderstatus`
--

INSERT INTO `reminderstatus` (`id`, `state`) VALUES
(2, 'ACTIVE'),
(3, 'COMPLETED'),
(1, 'STICKY');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `role`
--

CREATE TABLE IF NOT EXISTS `role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role` varchar(55) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `role`
--

INSERT INTO `role` (`id`, `role`) VALUES
(1, 'ADMIN'),
(2, 'DEVICEUSER'),
(4, 'ENCLOSURE'),
(3, 'TUTOR');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tutor`
--

CREATE TABLE IF NOT EXISTS `tutor` (
  `id` int(11) NOT NULL,
  `name` varchar(55) NOT NULL,
  `lastname` varchar(55) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `useraddresses`
--

CREATE TABLE IF NOT EXISTS `useraddresses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `address` varchar(128) NOT NULL,
  `country` varchar(55) NOT NULL,
  `city` varchar(55) NOT NULL,
  `state` varchar(55) NOT NULL,
  `postalcode` varchar(55) NOT NULL,
  `lat` float DEFAULT NULL,
  `lng` float DEFAULT NULL,
  `user` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user` (`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `userphones`
--

CREATE TABLE IF NOT EXISTS `userphones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `phone` varchar(15) NOT NULL,
  `description` varchar(128) NOT NULL,
  `user` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `phone` (`phone`),
  KEY `user` (`user`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(55) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`email`),
  KEY `role` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `deviceuser`
--
ALTER TABLE `deviceuser`
  ADD CONSTRAINT `deviceuser_ibfk_1` FOREIGN KEY (`id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `deviceuser_ibfk_2` FOREIGN KEY (`tutor`) REFERENCES `tutor` (`id`) ON DELETE SET NULL ON UPDATE SET NULL;

--
-- Filtros para la tabla `deviceusermobile`
--
ALTER TABLE `deviceusermobile`
  ADD CONSTRAINT `deviceusermobile_ibfk_1` FOREIGN KEY (`user`) REFERENCES `deviceuser` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `deviceusermobile_ibfk_2` FOREIGN KEY (`phonenumber`) REFERENCES `userphones` (`id`);

--
-- Filtros para la tabla `enclosurereminder`
--
ALTER TABLE `enclosurereminder`
  ADD CONSTRAINT `enclosurereminder_ibfk_2` FOREIGN KEY (`deviceusermobile`) REFERENCES `deviceusermobile` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `enclosurereminder_ibfk_3` FOREIGN KEY (`enclosure`) REFERENCES `enlosure` (`id`);

--
-- Filtros para la tabla `enclosurerouter`
--
ALTER TABLE `enclosurerouter`
  ADD CONSTRAINT `enclosurerouter_ibfk_1` FOREIGN KEY (`enclosure`) REFERENCES `enlosure` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `enlosure`
--
ALTER TABLE `enlosure`
  ADD CONSTRAINT `enlosure_ibfk_1` FOREIGN KEY (`type`) REFERENCES `enclosuretype` (`id`),
  ADD CONSTRAINT `enlosure_ibfk_2` FOREIGN KEY (`id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `phonaslerts`
--
ALTER TABLE `phonaslerts`
  ADD CONSTRAINT `phonaslerts_ibfk_1` FOREIGN KEY (`userphone`) REFERENCES `deviceusermobile` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `phonereminder`
--
ALTER TABLE `phonereminder`
  ADD CONSTRAINT `phonereminder_ibfk_1` FOREIGN KEY (`enclosure`) REFERENCES `enlosure` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `phonereminder_ibfk_2` FOREIGN KEY (`userphone`) REFERENCES `deviceusermobile` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `phonereminder_ibfk_3` FOREIGN KEY (`status`) REFERENCES `reminderstatus` (`id`);

--
-- Filtros para la tabla `tutor`
--
ALTER TABLE `tutor`
  ADD CONSTRAINT `tutor_ibfk_1` FOREIGN KEY (`id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `useraddresses`
--
ALTER TABLE `useraddresses`
  ADD CONSTRAINT `useraddresses_ibfk_1` FOREIGN KEY (`user`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `userphones`
--
ALTER TABLE `userphones`
  ADD CONSTRAINT `userphones_ibfk_1` FOREIGN KEY (`user`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role`) REFERENCES `role` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
