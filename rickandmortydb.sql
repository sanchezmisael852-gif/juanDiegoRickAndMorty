-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-11-2025 a las 01:48:09
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `rickandmortydb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personajes_rm`
--

CREATE TABLE `personajes_rm` (
  `id_api` int(11) NOT NULL,
  `nombre` varchar(150) DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `especie` varchar(100) DEFAULT NULL,
  `tipo` varchar(100) DEFAULT NULL,
  `genero` varchar(50) DEFAULT NULL,
  `origen` varchar(150) DEFAULT NULL,
  `localizacion` varchar(150) DEFAULT NULL,
  `imagen_url` varchar(255) DEFAULT NULL,
  `url_personaje` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `personajes_rm`
--
ALTER TABLE `personajes_rm`
  ADD PRIMARY KEY (`id_api`),
  ADD UNIQUE KEY `imagen_url` (`imagen_url`),
  ADD UNIQUE KEY `url_personaje` (`url_personaje`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
