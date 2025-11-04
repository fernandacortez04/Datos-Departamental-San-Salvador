-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 03-11-2025 a las 20:45:41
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
-- Base de datos: `parvularia1`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `centros_educativos`
--

CREATE TABLE `centros_educativos` (
  `centro_id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `codigo_siaf` varchar(50) NOT NULL,
  `departamento` varchar(100) NOT NULL,
  `municipio` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `centros_educativos`
--

INSERT INTO `centros_educativos` (`centro_id`, `nombre`, `codigo_siaf`, `departamento`, `municipio`) VALUES
(2, 'COED Cuidad Futura', '', 'Sin Datos', 'Sin Datos'),
(3, 'COED. Cuidad Futura', '', '', ''),
(4, 'Goldtree Leebes', '', '', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `condicion_dificultad`
--

CREATE TABLE `condicion_dificultad` (
  `id_condicion` int(11) NOT NULL,
  `nombre_condicion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `convocatorias_actividades`
--

CREATE TABLE `convocatorias_actividades` (
  `id` int(11) NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha` date NOT NULL,
  `lugar` varchar(255) NOT NULL,
  `centro_id` int(11) NOT NULL,
  `nombre_centro` varchar(255) NOT NULL,
  `fecha_creacion` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `convocatorias_actividades`
--

INSERT INTO `convocatorias_actividades` (`id`, `tipo`, `titulo`, `descripcion`, `fecha`, `lugar`, `centro_id`, `nombre_centro`, `fecha_creacion`) VALUES
(2, 'Convocatoria', 'Juegos relampagos', 'Tarde alegre', '2025-11-01', 'Cancha CentroAmericana', 3, 'COED. Cuidad Futura', '2025-11-01'),
(3, 'Actividad', 'Juegos relampagos', 'contra ', '2025-10-31', 'Cancha Planes de renderos', 4, 'Goldtree Leebes', '2025-11-03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `departamentos`
--

CREATE TABLE `departamentos` (
  `id_departamento` int(11) NOT NULL,
  `nombre_departamento` int(50) NOT NULL,
  `codigo_corto` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `departamentos`
--

INSERT INTO `departamentos` (`id_departamento`, `nombre_departamento`, `codigo_corto`) VALUES
(1, 0, 0),
(2, 0, 0),
(3, 0, 0),
(4, 0, 0),
(5, 0, 0),
(6, 0, 0),
(7, 0, 0),
(8, 0, 0),
(9, 0, 0),
(10, 0, 0),
(11, 0, 0),
(12, 0, 0),
(13, 0, 0),
(14, 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `galeria_trabajo`
--

CREATE TABLE `galeria_trabajo` (
  `id_foto` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `fecha_subida` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `galeria_trabajo`
--

INSERT INTO `galeria_trabajo` (`id_foto`, `titulo`, `descripcion`, `nombre_archivo`, `fecha_subida`) VALUES
(1, 'Cancha Albert Camus', 'Cancha del Instituto Nacional Albert Camus', '1760745533_68f2d83d6d25c.jpeg', '2025-10-17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes`
--

CREATE TABLE `reportes` (
  `id_reporte` int(11) NOT NULL,
  `id_tipo` int(11) NOT NULL,
  `id_departamento` int(11) NOT NULL,
  `fecha_registro` int(50) NOT NULL,
  `asunto` varchar(255) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `fecha_hecho` date NOT NULL,
  `centro_educativo` varchar(100) NOT NULL,
  `nombre_denunciante` varchar(100) NOT NULL,
  `email_denunciante` varchar(100) NOT NULL,
  `telefono_denunciante` varchar(20) NOT NULL,
  `estado_seguimiento` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reportes`
--

INSERT INTO `reportes` (`id_reporte`, `id_tipo`, `id_departamento`, `fecha_registro`, `asunto`, `descripcion`, `fecha_hecho`, `centro_educativo`, `nombre_denunciante`, `email_denunciante`, `telefono_denunciante`, `estado_seguimiento`) VALUES
(1, 2, 1, 2147483647, 'Mala calidad en las escuelas', 'Aulas en mal estado', '2025-10-09', 'COED. Cuidad Futura', 'Fernanda Leticia Cortez Hernández', 'fernandacortez04hrndz@gmail.com', '68206165', 'Pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sedes_cor`
--

CREATE TABLE `sedes_cor` (
  `id_sede` int(11) NOT NULL,
  `nombre_sede` varchar(255) NOT NULL,
  `departamento` varchar(100) NOT NULL,
  `fecha_registro` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud_cor`
--

CREATE TABLE `solicitud_cor` (
  `id_solicitud` int(11) NOT NULL,
  `fecha_envio` date NOT NULL,
  `centro_educativo` varchar(255) NOT NULL,
  `nombre_estudiante` varchar(255) NOT NULL,
  `grado_estudiante` varchar(50) NOT NULL,
  `id_condicion` int(255) NOT NULL,
  `descripcion_dificultad` text NOT NULL,
  `estado_solicitud` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `solicitud_cor`
--

INSERT INTO `solicitud_cor` (`id_solicitud`, `fecha_envio`, `centro_educativo`, `nombre_estudiante`, `grado_estudiante`, `id_condicion`, `descripcion_dificultad`, `estado_solicitud`) VALUES
(1, '2025-10-17', '2', 'Juana López- Tercer grado', 'Juana López- Tercer grado', 0, 'Tiene dificultal al hablar', 'Pendiente'),
(3, '2025-11-01', '2', 'Juan López- Tercer grado', 'Juan López- Tercer grado', 0, 'SE LE DIFICULTA HABLAR', 'Pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre_completo` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` varchar(50) NOT NULL,
  `centro_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `centros_educativos`
--
ALTER TABLE `centros_educativos`
  ADD PRIMARY KEY (`centro_id`);

--
-- Indices de la tabla `condicion_dificultad`
--
ALTER TABLE `condicion_dificultad`
  ADD PRIMARY KEY (`id_condicion`);

--
-- Indices de la tabla `convocatorias_actividades`
--
ALTER TABLE `convocatorias_actividades`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `departamentos`
--
ALTER TABLE `departamentos`
  ADD PRIMARY KEY (`id_departamento`);

--
-- Indices de la tabla `galeria_trabajo`
--
ALTER TABLE `galeria_trabajo`
  ADD PRIMARY KEY (`id_foto`);

--
-- Indices de la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD PRIMARY KEY (`id_reporte`);

--
-- Indices de la tabla `sedes_cor`
--
ALTER TABLE `sedes_cor`
  ADD PRIMARY KEY (`id_sede`);

--
-- Indices de la tabla `solicitud_cor`
--
ALTER TABLE `solicitud_cor`
  ADD PRIMARY KEY (`id_solicitud`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `centros_educativos`
--
ALTER TABLE `centros_educativos`
  MODIFY `centro_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `condicion_dificultad`
--
ALTER TABLE `condicion_dificultad`
  MODIFY `id_condicion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `convocatorias_actividades`
--
ALTER TABLE `convocatorias_actividades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `departamentos`
--
ALTER TABLE `departamentos`
  MODIFY `id_departamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `galeria_trabajo`
--
ALTER TABLE `galeria_trabajo`
  MODIFY `id_foto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `reportes`
--
ALTER TABLE `reportes`
  MODIFY `id_reporte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `sedes_cor`
--
ALTER TABLE `sedes_cor`
  MODIFY `id_sede` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `solicitud_cor`
--
ALTER TABLE `solicitud_cor`
  MODIFY `id_solicitud` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
