-- ============================================================
-- LA CHILALA CEVICHERÍA — Base de datos completa
-- ============================================================
-- Archivo ÚNICO: crea la base de datos, todas las tablas y el
-- menú precargado (con mesas incluidas). Compatible con
-- phpMyAdmin y MySQL Workbench (XAMPP / MySQL / MariaDB).
--
-- Se puede ejecutar las veces que sea: no borra datos existentes.
--
-- REEMPLAZA a los antiguos `chilala_db.sql` + `database_update.sql`.
-- Si ya tenías el sistema con ventas/mesas, NO lo ejecutes (evita
-- duplicar mesas). Úsalo solo para una instalación nueva.
-- ============================================================

CREATE DATABASE IF NOT EXISTS `chilala_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `chilala_db`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- TABLA: categorias
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `orden` int(11) DEFAULT 0,
  `activo` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `orden`, `activo`)
SELECT 1, 'Entrada', 'Elige tu entrada', 1, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `categorias`)
UNION ALL SELECT 2, 'Fondo S/.13', 'Elige tu fondo', 2, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `categorias`)
UNION ALL SELECT 3, 'Fondo S/.16', 'Elige tu fondo especial', 3, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `categorias`)
UNION ALL SELECT 4, 'Menú Marino', 'Menú Marino S/.18', 4, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `categorias`)
UNION ALL SELECT 5, 'Extras', 'Platos adicionales y combos', 5, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `categorias`)
UNION ALL SELECT 6, 'Combos', 'Combos especiales', 6, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `categorias`)
UNION ALL SELECT 7, 'Especiales', 'Platos especiales de la casa', 7, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `categorias`);

-- --------------------------------------------------------
-- TABLA: platos
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `platos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `categoria_id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `precio` decimal(8,2) NOT NULL DEFAULT 0.00,
  `precio_extra` decimal(8,2) DEFAULT 0.00 COMMENT 'Costo adicional (ej: ceviche entrada +3)',
  `activo` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `categoria_id` (`categoria_id`),
  CONSTRAINT `platos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `platos` (`id`, `categoria_id`, `nombre`, `precio`, `precio_extra`, `activo`)
SELECT 1, 1, 'Sopa de Moron', 0.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 2, 1, 'Ensalada Fresca', 0.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 3, 1, 'Crema de Rocoto', 0.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 4, 1, 'Ceviche de Pescado', 0.00, 3.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 5, 2, 'Sopa seca con Carapulcra', 13.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 6, 2, 'Escabeche de Pollo', 13.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 7, 2, 'Carapulcra de Pollo o Chancho', 13.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 8, 2, 'Pescado Frito', 13.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 9, 2, 'Chicharrón de Pollo', 13.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 10, 2, 'Chuleta a la Parrilla', 13.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 11, 2, 'Hígado a la Parrilla', 13.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 12, 2, 'Filete de Pollo Broaster', 13.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 13, 2, 'Pollo a la Plancha', 13.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 14, 2, 'Pollo al Vapor', 13.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 15, 2, 'Pollo Anticuchero', 13.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 16, 3, 'Lomo Saltado', 16.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 17, 3, 'Chaufa de Pollo', 16.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 18, 3, 'Chaufa Mixto', 16.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 19, 3, 'Espagueti al Alfredo', 16.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 20, 3, 'Alitas Acevichadas', 16.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 21, 3, 'Alitas BB.QQ', 16.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 22, 3, 'Alitas Anticucheras', 16.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 23, 4, 'Ceviche (Menú Marino)', 18.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 24, 4, 'Parihuela Mixta (Menú Marino)', 18.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 25, 4, 'Leche de Tigre (Menú Marino)', 18.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 26, 4, 'Arroz con Mariscos (Menú Marino)', 18.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 27, 4, 'Chaufa de Mariscos (Menú Marino)', 18.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 28, 4, 'Chicharrón de Pota (Menú Marino)', 18.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 29, 4, 'Trucha Frita (Menú Marino)', 18.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 30, 5, 'Causa Acevicha', 25.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 31, 5, 'Causa de Pollo', 20.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 32, 5, 'Leche de Tigre', 15.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 33, 5, 'Ceviche de Conchas Negras', 35.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 34, 5, 'Ceviche Mixto', 28.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 35, 5, 'Ceviche de Pescado', 23.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 36, 5, 'Arroz con Mariscos', 22.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 37, 5, 'Chaufa de Mariscos', 22.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 38, 5, 'Jalea Norteña', 35.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 39, 5, 'Jalea Mixta', 28.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 40, 5, 'Chupe de Langostinos', 35.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 41, 5, 'Chupe de Pescado', 25.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 42, 5, 'Sudado de Pescado', 24.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 43, 5, 'Parihuela Mixta', 25.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 44, 6, 'Ceviche + Arroz con Mariscos', 20.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 45, 6, 'Ceviche + Chicharrón', 20.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 46, 6, 'Ceviche + Causa', 20.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 47, 6, 'Ceviche + Arroz con Mariscos + Chicharrón', 25.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 48, 6, 'Combo Carretillero: Ceviche + Chicharrón de Pota', 15.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 49, 7, 'Arroz con Pato', 30.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 50, 7, 'Chaufa Amazónico', 24.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 51, 7, 'Tacacho con Secina', 24.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 52, 7, 'Bisteck a lo Pobre', 25.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 53, 7, 'Salchipapa', 15.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 54, 7, 'Salchipapa a lo Pobre', 18.00, 0.00, 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`)
UNION ALL SELECT 55, 2, 'aji de gallina', 13.00, 0.00, 0 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `platos`);

-- --------------------------------------------------------
-- TABLA: ventas
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ventas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fecha_hora` datetime DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL,
  `para_llevar` tinyint(1) DEFAULT 0,
  `monto_llevar` decimal(8,2) DEFAULT 0.00,
  `tipo_venta` enum('mesa','llevar') NOT NULL DEFAULT 'llevar',
  `mesa_numero` int(11) DEFAULT NULL,
  `estado` enum('pendiente','pagado') NOT NULL DEFAULT 'pagado',
  `observaciones` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mesa_numero` (`mesa_numero`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- TABLA: detalle_venta
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `detalle_venta` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `venta_id` int(11) NOT NULL,
  `plato_id` int(11) NOT NULL,
  `nombre_plato` varchar(150) NOT NULL,
  `precio_unitario` decimal(8,2) NOT NULL,
  `cantidad` int(11) DEFAULT 1,
  `subtotal` decimal(8,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `venta_id` (`venta_id`),
  KEY `plato_id` (`plato_id`),
  CONSTRAINT `detalle_venta_ibfk_1` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detalle_venta_ibfk_2` FOREIGN KEY (`plato_id`) REFERENCES `platos` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- TABLA: mesas
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mesas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `numero` int(11) NOT NULL,
  `estado` enum('libre','ocupado') NOT NULL DEFAULT 'libre',
  `venta_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mesas_numero_uk` (`numero`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mesas iniciales (1 a 5; agrega más filas para más mesas).
INSERT INTO `mesas` (`numero`)
SELECT 1 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `mesas`)
UNION ALL SELECT 2 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `mesas`)
UNION ALL SELECT 3 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `mesas`)
UNION ALL SELECT 4 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `mesas`)
UNION ALL SELECT 5 FROM (SELECT 1) t WHERE NOT EXISTS (SELECT 1 FROM `mesas`);

SET FOREIGN_KEY_CHECKS = 1;
