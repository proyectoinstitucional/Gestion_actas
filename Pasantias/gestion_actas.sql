-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-11-2025 a las 08:55:29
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
-- Base de datos: `gestion_actas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `acta`
--

CREATE TABLE `acta` (
  `id_acta` int(11) NOT NULL,
  `tipo` enum('EXAMEN','COLOQUIO') NOT NULL,
  `establecimiento` varchar(150) NOT NULL,
  `fecha` date NOT NULL,
  `materia_id` int(11) NOT NULL,
  `curso` varchar(50) DEFAULT NULL,
  `anio` int(4) DEFAULT NULL,
  `division` varchar(20) DEFAULT NULL,
  `turno` varchar(20) DEFAULT NULL,
  `ciclo` varchar(20) DEFAULT NULL,
  `tomo` varchar(20) DEFAULT NULL,
  `folio` varchar(20) DEFAULT NULL,
  `anulada` tinyint(1) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `acta`
--

INSERT INTO `acta` (`id_acta`, `tipo`, `establecimiento`, `fecha`, `materia_id`, `curso`, `anio`, `division`, `turno`, `ciclo`, `tomo`, `folio`, `anulada`, `fecha_creacion`) VALUES
(6, 'EXAMEN', 'IPET 363', '2025-10-10', 6, '', NULL, 'A', 'MAÑANA', 'BASICO', '1', '1', 1, '2025-10-21 13:45:40'),
(8, 'EXAMEN', 'IPET 363', '2025-10-10', 5, '', NULL, 'A', 'MAÑANA', 'BASICO', '1', '2', 0, '2025-10-21 16:41:35'),
(9, 'EXAMEN', 'IPET 363', '0000-00-00', 6, '', NULL, 'A', 'MAÑANA', 'BASICO', '1', '4', 1, '2025-10-21 16:45:56'),
(12, 'COLOQUIO', 'IPET 363', '2025-10-10', 6, '1', NULL, 'A', 'Tarde', 'Basico', '2', '1', 0, '2025-11-02 04:11:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actaprofesor`
--

CREATE TABLE `actaprofesor` (
  `id_acta_prof` int(11) NOT NULL,
  `id_acta` int(11) NOT NULL,
  `profesor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `actaprofesor`
--

INSERT INTO `actaprofesor` (`id_acta_prof`, `id_acta`, `profesor_id`) VALUES
(6, 6, 6),
(7, 7, 3),
(8, 8, 3),
(9, 9, 3),
(10, 10, 3),
(11, 10, 3),
(12, 10, 3),
(13, 10, 3),
(14, 10, 3),
(15, 11, 3),
(16, 11, 3),
(17, 11, 3),
(18, 11, 3),
(19, 11, 3),
(20, 12, 6),
(21, 12, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumno`
--

CREATE TABLE `alumno` (
  `dni` int(11) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `fecha_alta` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumno`
--

INSERT INTO `alumno` (`dni`, `apellido`, `nombre`, `fecha_nacimiento`, `email`, `telefono`, `fecha_alta`) VALUES
(47322087, 'Ocaña Gudiño', 'Tadeo Josué', NULL, NULL, NULL, '2025-10-21 13:45:40'),
(47822251, 'ludueña', 'azul', NULL, NULL, NULL, '2025-10-21 16:37:21'),
(47981098, 'Perez', 'Renzo', NULL, NULL, NULL, '2025-10-21 16:37:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materia`
--

CREATE TABLE `materia` (
  `id_materia` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `plan_estudios` varchar(100) DEFAULT NULL,
  `anio_cursada` int(4) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materia`
--

INSERT INTO `materia` (`id_materia`, `nombre`, `plan_estudios`, `anio_cursada`, `estado`) VALUES
(1, 'Formación Ambiente de Trabajo', 'Plan A', 1, 1),
(2, 'Matemática Aplicada', 'Plan A', 2, 1),
(3, 'Informática Aplicada', 'Plan A', 2, 1),
(4, 'Programación', 'Plan A', 3, 1),
(5, 'Estadística', 'Plan A', 3, 1),
(6, 'Economía y Gestión de la Producción Industrial', 'Plan A', 4, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `participacion`
--

CREATE TABLE `participacion` (
  `id_participacion` int(11) NOT NULL,
  `id_acta` int(11) NOT NULL,
  `dni` int(11) NOT NULL,
  `nota_escrita_num` int(11) DEFAULT NULL,
  `nota_escrita_texto` varchar(50) DEFAULT NULL,
  `nota_oral_num` int(11) DEFAULT NULL,
  `nota_oral_texto` varchar(50) DEFAULT NULL,
  `nota_final_num` int(11) DEFAULT NULL,
  `nota_final_texto` varchar(50) DEFAULT NULL,
  `condicion` enum('PRESENTE','AUSENTE','APROBADO','DESAPROBADO') DEFAULT 'PRESENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `participacion`
--

INSERT INTO `participacion` (`id_participacion`, `id_acta`, `dni`, `nota_escrita_num`, `nota_escrita_texto`, `nota_oral_num`, `nota_oral_texto`, `nota_final_num`, `nota_final_texto`, `condicion`) VALUES
(18, 6, 47322087, NULL, NULL, NULL, NULL, NULL, NULL, 'AUSENTE'),
(22, 8, 47322087, 7, NULL, 7, NULL, 7, NULL, 'APROBADO'),
(23, 8, 47822251, 5, NULL, 5, NULL, 5, NULL, 'DESAPROBADO'),
(24, 8, 47981098, NULL, NULL, NULL, NULL, NULL, NULL, 'AUSENTE'),
(30, 12, 47322087, 0, NULL, 0, NULL, 0, NULL, 'AUSENTE'),
(31, 12, 47822251, 5, NULL, 5, NULL, 5, NULL, 'DESAPROBADO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor`
--

CREATE TABLE `profesor` (
  `id_profesor` int(11) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `dni_profesor` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `estado` enum('ACTIVO','INACTIVO') DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesor`
--

INSERT INTO `profesor` (`id_profesor`, `apellido`, `nombre`, `dni_profesor`, `email`, `estado`) VALUES
(1, 'García', 'Juan', '12345678', 'juan.garcia@example.com', 'ACTIVO'),
(2, 'López', 'María', '87654321', 'maria.lopez@example.com', 'INACTIVO'),
(3, 'Martínez', 'Carlos', '11223344', 'carlos.martinez@example.com', 'ACTIVO'),
(4, 'Rodríguez', 'Ana', '55667788', 'ana.rodriguez@example.com', 'INACTIVO'),
(5, 'González', 'Luis', '99887766', 'luis.gonzalez@example.com', 'ACTIVO'),
(6, 'Pérez', 'Laura', '44556677', 'laura.perez@example.com', 'ACTIVO'),
(7, 'Sanchez', 'Carlos', '24555644', 'example@gmail.com', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesormateria`
--

CREATE TABLE `profesormateria` (
  `id_prof_mat` int(11) NOT NULL,
  `profesor_id` int(11) NOT NULL,
  `materia_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesormateria`
--

INSERT INTO `profesormateria` (`id_prof_mat`, `profesor_id`, `materia_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 3),
(4, 2, 4),
(5, 3, 5),
(6, 3, 6),
(7, 3, 7),
(8, 4, 1),
(9, 4, 2),
(10, 4, 3),
(11, 5, 4),
(12, 5, 5),
(13, 6, 6),
(14, 6, 7),
(17, 7, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resumenacta`
--

CREATE TABLE `resumenacta` (
  `id_resumen` int(11) NOT NULL,
  `id_acta` int(11) NOT NULL,
  `presentes_num` int(11) DEFAULT 0,
  `ausentes_num` int(11) DEFAULT 0,
  `aprobados_num` int(11) DEFAULT 0,
  `desaprobados_num` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `resumenacta`
--

INSERT INTO `resumenacta` (`id_resumen`, `id_acta`, `presentes_num`, `ausentes_num`, `aprobados_num`, `desaprobados_num`) VALUES
(6, 6, 0, 1, 0, 0),
(8, 8, 2, 1, 1, 1),
(9, 9, 1, 0, 1, 0),
(10, 10, 1, 1, 1, 0),
(11, 11, 2, 0, 1, 1),
(12, 12, 1, 1, 0, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `acta`
--
ALTER TABLE `acta`
  ADD PRIMARY KEY (`id_acta`),
  ADD KEY `materia_id` (`materia_id`);

--
-- Indices de la tabla `actaprofesor`
--
ALTER TABLE `actaprofesor`
  ADD PRIMARY KEY (`id_acta_prof`),
  ADD KEY `id_acta` (`id_acta`),
  ADD KEY `profesor_id` (`profesor_id`);

--
-- Indices de la tabla `alumno`
--
ALTER TABLE `alumno`
  ADD PRIMARY KEY (`dni`);

--
-- Indices de la tabla `materia`
--
ALTER TABLE `materia`
  ADD PRIMARY KEY (`id_materia`);

--
-- Indices de la tabla `participacion`
--
ALTER TABLE `participacion`
  ADD PRIMARY KEY (`id_participacion`),
  ADD KEY `id_acta` (`id_acta`,`dni`);

--
-- Indices de la tabla `profesor`
--
ALTER TABLE `profesor`
  ADD PRIMARY KEY (`id_profesor`),
  ADD UNIQUE KEY `dni_profesor` (`dni_profesor`);

--
-- Indices de la tabla `profesormateria`
--
ALTER TABLE `profesormateria`
  ADD PRIMARY KEY (`id_prof_mat`),
  ADD KEY `profesor_id` (`profesor_id`,`materia_id`);

--
-- Indices de la tabla `resumenacta`
--
ALTER TABLE `resumenacta`
  ADD PRIMARY KEY (`id_resumen`),
  ADD KEY `acta_id` (`id_acta`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `acta`
--
ALTER TABLE `acta`
  MODIFY `id_acta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `actaprofesor`
--
ALTER TABLE `actaprofesor`
  MODIFY `id_acta_prof` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `materia`
--
ALTER TABLE `materia`
  MODIFY `id_materia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `participacion`
--
ALTER TABLE `participacion`
  MODIFY `id_participacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `profesor`
--
ALTER TABLE `profesor`
  MODIFY `id_profesor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `profesormateria`
--
ALTER TABLE `profesormateria`
  MODIFY `id_prof_mat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `resumenacta`
--
ALTER TABLE `resumenacta`
  MODIFY `id_resumen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
