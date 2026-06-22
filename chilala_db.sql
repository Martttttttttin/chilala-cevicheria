-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 23, 2026 at 01:55 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chilala_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `orden` int(11) DEFAULT 0,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `orden`, `activo`) VALUES
(1, 'Entrada', 'Elige tu entrada', 1, 1),
(2, 'Fondo S/.13', 'Elige tu fondo', 2, 1),
(3, 'Fondo S/.16', 'Elige tu fondo especial', 3, 1),
(4, 'Menú Marino', 'Menú Marino S/.18', 4, 1),
(5, 'Extras', 'Platos adicionales y combos', 5, 1),
(6, 'Combos', 'Combos especiales', 6, 1),
(7, 'Especiales', 'Platos especiales de la casa', 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `detalle_venta`
--

CREATE TABLE `detalle_venta` (
  `id` int(11) NOT NULL,
  `venta_id` int(11) NOT NULL,
  `plato_id` int(11) NOT NULL,
  `nombre_plato` varchar(150) NOT NULL,
  `precio_unitario` decimal(8,2) NOT NULL,
  `cantidad` int(11) DEFAULT 1,
  `subtotal` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `platos`
--

CREATE TABLE `platos` (
  `id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `precio` decimal(8,2) NOT NULL DEFAULT 0.00,
  `precio_extra` decimal(8,2) DEFAULT 0.00 COMMENT 'Costo adicional (ej: ceviche entrada +3)',
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `platos`
--

INSERT INTO `platos` (`id`, `categoria_id`, `nombre`, `precio`, `precio_extra`, `activo`) VALUES
(1, 1, 'Sopa de Moron', 0.00, 0.00, 1),
(2, 1, 'Ensalada Fresca', 0.00, 0.00, 1),
(3, 1, 'Crema de Rocoto', 0.00, 0.00, 1),
(4, 1, 'Ceviche de Pescado', 0.00, 3.00, 1),
(5, 2, 'Sopa seca con Carapulcra', 13.00, 0.00, 1),
(6, 2, 'Escabeche de Pollo', 13.00, 0.00, 1),
(7, 2, 'Carapulcra de Pollo o Chancho', 13.00, 0.00, 1),
(8, 2, 'Pescado Frito', 13.00, 0.00, 1),
(9, 2, 'Chicharrón de Pollo', 13.00, 0.00, 1),
(10, 2, 'Chuleta a la Parrilla', 13.00, 0.00, 1),
(11, 2, 'Hígado a la Parrilla', 13.00, 0.00, 1),
(12, 2, 'Filete de Pollo Broaster', 13.00, 0.00, 1),
(13, 2, 'Pollo a la Plancha', 13.00, 0.00, 1),
(14, 2, 'Pollo al Vapor', 13.00, 0.00, 1),
(15, 2, 'Pollo Anticuchero', 13.00, 0.00, 1),
(16, 3, 'Lomo Saltado', 16.00, 0.00, 1),
(17, 3, 'Chaufa de Pollo', 16.00, 0.00, 1),
(18, 3, 'Chaufa Mixto', 16.00, 0.00, 1),
(19, 3, 'Espagueti al Alfredo', 16.00, 0.00, 1),
(20, 3, 'Alitas Acevichadas', 16.00, 0.00, 1),
(21, 3, 'Alitas BB.QQ', 16.00, 0.00, 1),
(22, 3, 'Alitas Anticucheras', 16.00, 0.00, 1),
(23, 4, 'Ceviche (Menú Marino)', 18.00, 0.00, 1),
(24, 4, 'Parihuela Mixta (Menú Marino)', 18.00, 0.00, 1),
(25, 4, 'Leche de Tigre (Menú Marino)', 18.00, 0.00, 1),
(26, 4, 'Arroz con Mariscos (Menú Marino)', 18.00, 0.00, 1),
(27, 4, 'Chaufa de Mariscos (Menú Marino)', 18.00, 0.00, 1),
(28, 4, 'Chicharrón de Pota (Menú Marino)', 18.00, 0.00, 1),
(29, 4, 'Trucha Frita (Menú Marino)', 18.00, 0.00, 1),
(30, 5, 'Causa Acevicha', 25.00, 0.00, 1),
(31, 5, 'Causa de Pollo', 20.00, 0.00, 1),
(32, 5, 'Leche de Tigre', 15.00, 0.00, 1),
(33, 5, 'Ceviche de Conchas Negras', 35.00, 0.00, 1),
(34, 5, 'Ceviche Mixto', 28.00, 0.00, 1),
(35, 5, 'Ceviche de Pescado', 23.00, 0.00, 1),
(36, 5, 'Arroz con Mariscos', 22.00, 0.00, 1),
(37, 5, 'Chaufa de Mariscos', 22.00, 0.00, 1),
(38, 5, 'Jalea Norteña', 35.00, 0.00, 1),
(39, 5, 'Jalea Mixta', 28.00, 0.00, 1),
(40, 5, 'Chupe de Langostinos', 35.00, 0.00, 1),
(41, 5, 'Chupe de Pescado', 25.00, 0.00, 1),
(42, 5, 'Sudado de Pescado', 24.00, 0.00, 1),
(43, 5, 'Parihuela Mixta', 25.00, 0.00, 1),
(44, 6, 'Ceviche + Arroz con Mariscos', 20.00, 0.00, 1),
(45, 6, 'Ceviche + Chicharrón', 20.00, 0.00, 1),
(46, 6, 'Ceviche + Causa', 20.00, 0.00, 1),
(47, 6, 'Ceviche + Arroz con Mariscos + Chicharrón', 25.00, 0.00, 1),
(48, 6, 'Combo Carretillero: Ceviche + Chicharrón de Pota', 15.00, 0.00, 1),
(49, 7, 'Arroz con Pato', 30.00, 0.00, 1),
(50, 7, 'Chaufa Amazónico', 24.00, 0.00, 1),
(51, 7, 'Tacacho con Secina', 24.00, 0.00, 1),
(52, 7, 'Bisteck a lo Pobre', 25.00, 0.00, 1),
(53, 7, 'Salchipapa', 15.00, 0.00, 1),
(54, 7, 'Salchipapa a lo Pobre', 18.00, 0.00, 1),
(55, 2, 'aji de gallina', 13.00, 0.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `fecha_hora` datetime DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL,
  `para_llevar` tinyint(1) DEFAULT 0,
  `monto_llevar` decimal(8,2) DEFAULT 0.00,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `venta_id` (`venta_id`),
  ADD KEY `plato_id` (`plato_id`);

--
-- Indexes for table `platos`
--
ALTER TABLE `platos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Indexes for table `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `detalle_venta`
--
ALTER TABLE `detalle_venta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `platos`
--
ALTER TABLE `platos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD CONSTRAINT `detalle_venta_ibfk_1` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_venta_ibfk_2` FOREIGN KEY (`plato_id`) REFERENCES `platos` (`id`);

--
-- Constraints for table `platos`
--
ALTER TABLE `platos`
  ADD CONSTRAINT `platos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
