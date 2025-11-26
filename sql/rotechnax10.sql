-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3309
-- Tiempo de generación: 26-11-2025 a las 01:34:22
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `rotechnax10`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bloquear`
--

CREATE TABLE `bloquear` (
  `id` int(11) NOT NULL,
  `dispensador_id` int(11) DEFAULT NULL,
  `bloqueado` tinyint(1) DEFAULT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion_alimentacion`
--

CREATE TABLE `configuracion_alimentacion` (
  `id` int(11) NOT NULL,
  `bloqueo_dispensadores` tinyint(1) NOT NULL DEFAULT 0,
  `tiempo_alimentacion` int(11) NOT NULL DEFAULT 5,
  `consumo_maximo` decimal(10,2) NOT NULL DEFAULT 100.00,
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tipo_concentrado` varchar(100) NOT NULL DEFAULT 'Concentrado estandar'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `configuracion_alimentacion`
--

INSERT INTO `configuracion_alimentacion` (`id`, `bloqueo_dispensadores`, `tiempo_alimentacion`, `consumo_maximo`, `fecha_actualizacion`, `tipo_concentrado`) VALUES
(1, 1, 80, 10.00, '2025-11-25 01:44:09', 'gestacion normal');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consumo`
--

CREATE TABLE `consumo` (
  `id` int(11) NOT NULL,
  `animal` varchar(100) NOT NULL,
  `dispensador` varchar(100) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `consumo`
--

INSERT INTO `consumo` (`id`, `animal`, `dispensador`, `cantidad`, `fecha`) VALUES
(7, 'k990', '13', 2.00, '2025-11-12'),
(8, 'k3999', '10', 1.00, '2025-11-16'),
(9, 'F234', '1', 1.00, '0025-11-16'),
(10, 'k233', '7', 2.00, '2025-11-16'),
(11, 'F234', '13', 1.00, '2025-11-19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario`
--

CREATE TABLE `inventario` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `unidad` varchar(50) DEFAULT 'kg',
  `fecha_actualizacion` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inventario`
--

INSERT INTO `inventario` (`id`, `nombre`, `tipo`, `cantidad`, `unidad`, `fecha_actualizacion`) VALUES
(1, 'Maxicerdas gestacion', NULL, 12900.00, 'kg', '2025-11-16'),
(2, 'Lactancia normal', NULL, 8150.00, 'kg', '2025-11-16'),
(3, 'Lactancia primeriza', NULL, 0.00, 'kg', '2025-11-13'),
(17, 'Lactancia primeriza', 'lactacia primeriza', 27000.00, 'kg', '2025-11-19'),
(18, 'Lactancia primeriza', 'lactacia primeriza', 13000.00, 'kg', '2025-11-10'),
(19, 'Lactancia primeriza', 'lactacia primeriza', 2000.00, 'kg', '2025-11-13'),
(20, 'lactancia', 'lactancia', 17000.00, 'kg', '2025-11-16'),
(21, 'lactancia', 'lactancia', 17000.00, 'kg', '2025-11-16'),
(22, 'Lactancia primeriza', 'lactacia primeriza', 9000.00, 'kg', '2025-11-16'),
(23, 'lactancia', 'lactancia', 17000.00, 'kg', '2025-11-19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_inventario`
--

CREATE TABLE `movimientos_inventario` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `tipo` enum('entrada','salida') NOT NULL,
  `cantidad` int(11) NOT NULL,
  `saldo_final` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `movimientos_inventario`
--

INSERT INTO `movimientos_inventario` (`id`, `producto_id`, `tipo`, `cantidad`, `saldo_final`, `fecha`) VALUES
(1, 3, 'salida', 12000, 0, '2025-11-13 21:24:07'),
(2, 1, 'entrada', 13000, 13000, '2025-11-13 21:24:53'),
(3, 1, 'salida', 10000, 3000, '2025-11-13 21:25:13'),
(4, 1, 'entrada', 10000, 13000, '2025-11-13 21:25:53'),
(5, 1, 'entrada', 7000, 20000, '2025-11-13 21:26:21'),
(6, 1, 'salida', 20000, 0, '2025-11-13 21:26:48'),
(9, 2, 'entrada', 10000, 10000, '2025-11-13 21:28:39'),
(10, 2, 'salida', 1000, 9000, '2025-11-13 21:28:58'),
(11, 2, 'salida', 1000, 8000, '2025-11-13 22:17:59'),
(12, 1, 'entrada', 17000, 17000, '2025-11-14 00:49:03'),
(13, 1, 'salida', 1200, 15800, '2025-11-14 01:04:19'),
(14, 1, 'salida', 1900, 13900, '2025-11-14 01:11:21'),
(15, 17, 'salida', 1000, 12000, '2025-11-16 12:53:50'),
(16, 2, 'salida', 1200, 6800, '2025-11-16 12:56:35'),
(17, 2, 'entrada', 1350, 8150, '2025-11-16 18:32:44'),
(18, 1, 'salida', 1000, 12900, '2025-11-16 18:35:07'),
(19, 17, 'entrada', 15000, 27000, '2025-11-20 02:03:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `mensaje` text NOT NULL,
  `tipo` enum('info','alerta','error','exito') DEFAULT 'info',
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `leida` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `notificaciones`
--

INSERT INTO `notificaciones` (`id`, `titulo`, `mensaje`, `tipo`, `fecha`, `leida`) VALUES
(1, 'Nuevo registro', 'Se ha agregado un nuevo usuario al sistema.', 'info', '2025-11-12 18:35:15', 0),
(2, 'Configuración actualizada', 'El usuario edisoncc11 modificó los parámetros del sistema (alimentación, consumo o tipo de concentrado).', 'info', '2025-11-12 18:41:13', 0),
(3, 'Nuevo registro de consumo', 'El usuario edisoncc11 registró un consumo de 2 kg para el animal k990 en el dispensador 13.', '', '2025-11-12 18:51:29', 0),
(4, 'Configuración actualizada', 'El usuario edisoncc11 modificó los parámetros del sistema (alimentación, consumo o tipo de concentrado).', 'info', '2025-11-12 19:19:21', 0),
(5, 'Producto eliminado', 'Se eliminó el producto gestacion normal del inventario.', 'info', '2025-11-14 01:10:44', 0),
(6, 'Nuevo producto registrado', 'Se agregó el producto Lactancia primeriza al inventario: 2000 kg.', 'info', '2025-11-14 01:12:06', 0),
(7, 'Solicitud Rechazada', 'La solicitud \'pedido de lactancia\' del usuario Edison marín fue Rechazada.', 'info', '2025-11-14 01:22:43', 0),
(8, 'Nueva solicitud de Edison Marin', 'Se registró una nueva solicitud: pedido maxicerdas gestacion', 'info', '2025-11-14 01:26:34', 0),
(9, 'Configuración actualizada', 'El usuario edisoncc11 modificó los parámetros del sistema (alimentación, consumo o tipo de concentrado).', 'info', '2025-11-14 01:27:30', 0),
(10, 'Configuración actualizada', 'El usuario edisoncc11 modificó los parámetros del sistema (alimentación, consumo o tipo de concentrado).', 'info', '2025-11-15 16:16:09', 0),
(11, 'Nuevo registro de consumo', 'El usuario edisoncc11 registró un consumo de 1 kg para el animal k3999 en el dispensador 10.', '', '2025-11-16 12:53:09', 0),
(12, 'Nuevo producto registrado', 'Se agregó el producto lactancia al inventario: 17000 kg.', 'info', '2025-11-16 12:55:56', 0),
(13, 'Configuración actualizada', 'El usuario edisoncc11 modificó los parámetros del sistema (alimentación, consumo o tipo de concentrado).', 'info', '2025-11-16 12:57:11', 0),
(14, 'Configuración actualizada', 'El usuario edisoncc11 modificó los parámetros del sistema (alimentación, consumo o tipo de concentrado).', 'info', '2025-11-16 18:07:24', 0),
(15, 'Configuración actualizada', 'El usuario edisoncc11 modificó los parámetros del sistema (alimentación, consumo o tipo de concentrado).', 'info', '2025-11-16 18:22:58', 0),
(16, 'Nuevo registro de consumo', 'El usuario edisoncc11 registró un consumo de 1 kg para el animal F234 en el dispensador 1.', '', '2025-11-16 18:27:07', 0),
(17, 'Configuración actualizada', 'El usuario edisoncc11 modificó los parámetros del sistema (alimentación, consumo o tipo de concentrado).', 'info', '2025-11-16 18:33:05', 0),
(18, 'Nueva solicitud de Edison Marin', 'Se registró una nueva solicitud: pedido lactancia primeriza', 'info', '2025-11-16 18:34:26', 0),
(19, 'Nuevo producto registrado', 'Se agregó el producto lactancia al inventario: 17000 kg.', 'info', '2025-11-16 18:35:24', 0),
(20, 'Nuevo producto registrado', 'Se agregó el producto Lactancia primeriza al inventario: 9000 kg.', 'info', '2025-11-16 18:36:46', 0),
(21, 'Nuevo registro de consumo', 'El usuario edisoncc11 registró un consumo de 2 kg para el animal k233 en el dispensador 7.', '', '2025-11-16 18:38:21', 0),
(22, 'Nuevo registro de consumo', 'El usuario edisoncc11 registró un consumo de 1 kg para el animal F234 en el dispensador 13.', '', '2025-11-20 02:00:27', 0),
(23, 'Configuración actualizada', 'El usuario edisoncc11 modificó los parámetros del sistema (alimentación, consumo o tipo de concentrado).', 'info', '2025-11-20 02:01:33', 0),
(24, 'Nueva solicitud de Edison Marin', 'Se registró una nueva solicitud: pedido ', 'info', '2025-11-20 02:03:03', 0),
(25, 'Nuevo producto registrado', 'Se agregó el producto lactancia al inventario: 17000 kg.', 'info', '2025-11-20 02:04:34', 0),
(26, 'Configuración actualizada', 'El usuario edisoncc11 modificó los parámetros del sistema (alimentación, consumo o tipo de concentrado).', 'info', '2025-11-25 01:44:09', 0),
(27, 'Nueva solicitud de Edison Marin', 'Se registró una nueva solicitud:  pedido lactancia primeriza', 'info', '2025-11-25 01:45:29', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recuperaciones`
--

CREATE TABLE `recuperaciones` (
  `id` int(11) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `codigo` varchar(10) NOT NULL,
  `expiracion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recuperaciones`
--

INSERT INTO `recuperaciones` (`id`, `correo`, `codigo`, `expiracion`) VALUES
(1, 'Rinan3011611@gmail.com', '862242', '2025-11-15 03:42:16'),
(2, 'Rinan3011611@gmail.com', '698946', '2025-11-15 03:43:39'),
(3, 'Rinan3011611@gmail.com', '726673', '2025-11-15 03:53:44'),
(4, 'Rinan3011611@gmail.com', '785773', '2025-11-15 03:58:18'),
(5, 'Rinan3011611@gmail.com', '525739', '2025-11-15 04:01:52'),
(6, 'Rinan3011611@gmail.com', '147843', '2025-11-15 04:09:59'),
(7, 'Rinan3011611@gmail.com', '778205', '2025-11-15 04:12:40'),
(8, 'Rinan3011611@gmail.com', '507739', '2025-11-15 04:15:37'),
(9, 'Rinan3011611@gmail.com', '509566', '2025-11-15 04:18:08'),
(10, 'Rinan3011611@gmail.com', '874268', '2025-11-15 04:21:27'),
(11, 'Rinan3011611@gmail.com', '715893', '2025-11-15 04:23:00'),
(12, 'Rinan3011611@gmail.com', '986319', '2025-11-15 04:30:59'),
(13, 'Rinan3011611@gmail.com', '585887', '2025-11-15 04:32:24'),
(14, 'Rinan3011611@gmail.com', '638140', '2025-11-15 04:36:37'),
(15, 'Rinan3011611@gmail.com', '521827', '2025-11-15 17:24:50'),
(16, 'Rinan3011611@gmail.com', '596376', '2025-11-15 17:26:00'),
(17, 'Rinan3011611@gmail.com', '898980', '2025-11-15 17:35:51'),
(18, 'Rinan3011611@gmail.com', '746996', '2025-11-15 17:39:51'),
(19, 'Rinan3011611@gmail.com', '579237', '2025-11-15 17:40:43'),
(20, 'Rinan3011611@gmail.com', '798499', '2025-11-15 17:43:14'),
(21, 'Rinan3011611@gmail.com', '627594', '2025-11-15 17:44:44'),
(22, 'Rinan3011611@gmail.com', '408893', '2025-11-15 17:55:21'),
(23, 'Rinan3011611@gmail.com', '760021', '2025-11-15 18:03:44'),
(24, 'Rinan3011611@gmail.com', '333157', '2025-11-15 18:05:47'),
(25, 'Rinan3011611@gmail.com', '865414', '2025-11-15 18:15:54'),
(26, 'Rinan3011611@gmail.com', '436395', '2025-11-15 18:27:42'),
(27, 'Rinan3011611@gmail.com', '636929', '2025-11-15 18:42:56'),
(28, 'Rinan3011611@gmail.com', '954796', '2025-11-15 18:43:10'),
(29, 'Rinan3011611@gmail.com', '743054', '2025-11-15 20:13:25'),
(30, 'Rinan3011611@gmail.com', '763090', '2025-11-15 20:14:59'),
(31, 'Rinan3011611@gmail.com', '839377', '2025-11-15 20:18:13'),
(32, 'Rinan3011611@gmail.com', '914980', '2025-11-15 20:37:52'),
(33, 'Rinan3011611@gmail.com', '681691', '2025-11-15 20:41:09'),
(34, 'Rinan3011611@gmail.com', '777057', '2025-11-15 20:47:14'),
(35, 'Rinan3011611@gmail.com', '103917', '2025-11-15 21:05:17'),
(36, 'Rinan3011611@gmail.com', '709163', '2025-11-15 21:13:49'),
(37, 'Rinan3011611@gmail.com', '162968', '2025-11-15 21:15:01'),
(38, 'Rinan3011611@gmail.com', '311696', '2025-11-15 21:16:11'),
(39, 'Rinan3011611@gmail.com', '199235', '2025-11-16 14:11:40'),
(40, 'Rinan3011611@gmail.com', '806183', '2025-11-16 18:37:35'),
(41, 'Rinan3011611@gmail.com', '175886', '2025-11-16 18:38:21'),
(42, 'Rinan3011611@gmail.com', '915548', '2025-11-16 18:41:46'),
(43, 'Rinan3011611@gmail.com', '227710', '2025-11-16 18:45:16'),
(44, 'Rinan3011611@gmail.com', '978575', '2025-11-16 18:51:11'),
(45, 'Rinan3011611@gmail.com', '282102', '2025-11-16 19:44:11'),
(46, 'Rinan3011611@gmail.com', '747696', '2025-11-16 19:44:21'),
(47, 'Rinan3011611@gmail.com', '582647', '2025-11-16 19:44:25'),
(48, 'Rinan3011611@gmail.com', '583175', '2025-11-20 03:03:51'),
(49, 'Rinan3011611@gmail.com', '648527', '2025-11-24 03:29:06'),
(50, 'Rinan3011611@gmail.com', '807097', '2025-11-25 02:51:07'),
(51, 'Rinan3011611@gmail.com', '448228', '2025-11-25 02:51:39'),
(52, 'Rinan3011611@gmail.com', '829598', '2025-11-26 01:29:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `regular_consumo`
--

CREATE TABLE `regular_consumo` (
  `id` int(11) NOT NULL,
  `dispensador_id` int(11) DEFAULT NULL,
  `nivel` int(11) DEFAULT NULL,
  `observacion` text DEFAULT NULL,
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes`
--

CREATE TABLE `solicitudes` (
  `id` int(11) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `asunto` varchar(200) NOT NULL,
  `descripcion` text NOT NULL,
  `estado` enum('Pendiente','Aprobada','Rechazada') DEFAULT 'Pendiente',
  `fecha_solicitud` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `solicitudes`
--

INSERT INTO `solicitudes` (`id`, `usuario`, `asunto`, `descripcion`, `estado`, `fecha_solicitud`) VALUES
(1, 'Edison marín', 'pedido de lactancia', 'viaje de 17.000kg de lactancia', 'Rechazada', '2025-11-08 21:34:24'),
(2, 'Edison Marin', 'pedido maxicerdas gestacion', 'pedido de 16.000 kg de maxicerdas gestacion', 'Pendiente', '2025-11-13 20:26:34'),
(3, 'Edison Marin', 'pedido lactancia primeriza', 'pedido 10.000 kg de lactancia primeriza', 'Pendiente', '2025-11-16 13:34:26'),
(4, 'Edison Marin', 'pedido ', 'pedido maxicerdas gestacion 11.000 kg', 'Pendiente', '2025-11-19 21:03:03'),
(5, 'Edison Marin', ' pedido lactancia primeriza', '1555 KG DE lactancia primeriza', 'Pendiente', '2025-11-24 20:45:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiempo_alimentacion`
--

CREATE TABLE `tiempo_alimentacion` (
  `id` int(11) NOT NULL,
  `dispensador_id` int(11) DEFAULT NULL,
  `inicio` time DEFAULT NULL,
  `fin` time DEFAULT NULL,
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_concentrado`
--

CREATE TABLE `tipo_concentrado` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `clave` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `usuario`, `clave`) VALUES
(1, 'Edison Antonio Marín Londoño', 'Rinan3011611@gmail.com', 'edisoncc11', '$2y$10$Gzijx7FjtftpV7YNVSffHudM4vqAMPrUhrqJJowcisw1D6jtb9VkW'),
(2, 'juliana bedoya', 'juli123@gmail.com', 'juli1420', '$2y$10$ZB0NHQGwMAv.iUpRMQaV1ufWglLSnc6YCpUF00aV0DvpQUMYuUfIm'),
(3, 'reina londoño', 'reina1023@gmail.com', 'reina123', '$2y$10$hWS0Dp5ywzdZin5s3L2vOuywi1CC.QVT.8.beUl4u.6OhyjbWtj4S'),
(4, 'Antonio londoño', 'antony11@gmail.com', 'antonyc11', '$2y$10$e2WuLGwBbrISHg11ViMTHuE175xWzdfYr.cDITm1kQe3U78F3jYgG');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `bloquear`
--
ALTER TABLE `bloquear`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `configuracion_alimentacion`
--
ALTER TABLE `configuracion_alimentacion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `consumo`
--
ALTER TABLE `consumo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `inventario`
--
ALTER TABLE `inventario`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `recuperaciones`
--
ALTER TABLE `recuperaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `regular_consumo`
--
ALTER TABLE `regular_consumo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tiempo_alimentacion`
--
ALTER TABLE `tiempo_alimentacion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipo_concentrado`
--
ALTER TABLE `tipo_concentrado`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `bloquear`
--
ALTER TABLE `bloquear`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `configuracion_alimentacion`
--
ALTER TABLE `configuracion_alimentacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `consumo`
--
ALTER TABLE `consumo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `inventario`
--
ALTER TABLE `inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `recuperaciones`
--
ALTER TABLE `recuperaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT de la tabla `regular_consumo`
--
ALTER TABLE `regular_consumo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tiempo_alimentacion`
--
ALTER TABLE `tiempo_alimentacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tipo_concentrado`
--
ALTER TABLE `tipo_concentrado`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  ADD CONSTRAINT `movimientos_inventario_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `inventario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
