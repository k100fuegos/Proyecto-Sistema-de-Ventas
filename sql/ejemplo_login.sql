-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 05-06-2026 a las 04:01:41
-- Versión del servidor: 9.1.0
-- Versión de PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ejemplo_login`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_cab_ventas`
--

DROP TABLE IF EXISTS `tbl_cab_ventas`;
CREATE TABLE IF NOT EXISTS `tbl_cab_ventas` (
  `IdCabVenta` int NOT NULL AUTO_INCREMENT,
  `Fecha` date NOT NULL,
  `IdCliente` int NOT NULL,
  `IdVendedor` int NOT NULL,
  `Estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Eliminado` char(1) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'N',
  PRIMARY KEY (`IdCabVenta`),
  KEY `FK_CabVentas_Clientes` (`IdCliente`),
  KEY `FK_CabVentas_Usuarios` (`IdVendedor`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tbl_cab_ventas`
--

INSERT INTO `tbl_cab_ventas` (`IdCabVenta`, `Fecha`, `IdCliente`, `IdVendedor`, `Estado`, `Eliminado`) VALUES
(1, '2026-06-04', 1, 2, 'Finalizada', 'N');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_categorias`
--

DROP TABLE IF EXISTS `tbl_categorias`;
CREATE TABLE IF NOT EXISTS `tbl_categorias` (
  `IdCategoria` int NOT NULL AUTO_INCREMENT,
  `NombreCategoria` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Eliminado` char(1) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'N',
  PRIMARY KEY (`IdCategoria`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tbl_categorias`
--

INSERT INTO `tbl_categorias` (`IdCategoria`, `NombreCategoria`, `Eliminado`) VALUES
(1, 'Electrónica', 'N'),
(2, 'Línea Blanca', 'N'),
(3, 'Calzado', 'N');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_clientes`
--

DROP TABLE IF EXISTS `tbl_clientes`;
CREATE TABLE IF NOT EXISTS `tbl_clientes` (
  `IdCliente` int NOT NULL AUTO_INCREMENT,
  `NombreCliente` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Tipo` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Telefono` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DUI` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `NIT` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `NRC` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Eliminado` char(1) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'N',
  PRIMARY KEY (`IdCliente`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tbl_clientes`
--

INSERT INTO `tbl_clientes` (`IdCliente`, `NombreCliente`, `Direccion`, `Tipo`, `Telefono`, `DUI`, `NIT`, `NRC`, `Eliminado`) VALUES
(1, 'Juan Pérez', 'Calle San Salvador #12', 'PJ', '7766-5544', '01234567-8', '0614-010190-101-1', '2343wefvqe', 'N'),
(3, 'Kelvin Cienfuegos', 'El Salvador, San Miguel Centero, Colonia Ciudad Pacifica, Calle Los Laureles, Casa #13', 'PN', '6017-3784', '07729281-4', '00300588', '34626', 'N'),
(4, 'Juan gonzales', 'San Salvador', 'PN', '74778555', '00300058-8', '234r23r2', 'wef231r2', 'S');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_det_ventas`
--

DROP TABLE IF EXISTS `tbl_det_ventas`;
CREATE TABLE IF NOT EXISTS `tbl_det_ventas` (
  `IdDetVenta` int NOT NULL AUTO_INCREMENT,
  `IdCabVenta` int NOT NULL,
  `IdProducto` int NOT NULL,
  `Cantidad` int NOT NULL,
  `PrecioUnitario` decimal(8,2) NOT NULL,
  `Eliminado` char(1) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'N',
  PRIMARY KEY (`IdDetVenta`),
  KEY `FK_DetVentas_CabVentas` (`IdCabVenta`),
  KEY `FK_DetVentas_Productos` (`IdProducto`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tbl_det_ventas`
--

INSERT INTO `tbl_det_ventas` (`IdDetVenta`, `IdCabVenta`, `IdProducto`, `Cantidad`, `PrecioUnitario`, `Eliminado`) VALUES
(1, 1, 1, 1, 450.00, 'N'),
(2, 1, 2, 2, 299.99, 'N');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_marcas`
--

DROP TABLE IF EXISTS `tbl_marcas`;
CREATE TABLE IF NOT EXISTS `tbl_marcas` (
  `IdMarca` int NOT NULL AUTO_INCREMENT,
  `NombreMarca` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Eliminado` char(1) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'N',
  PRIMARY KEY (`IdMarca`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tbl_marcas`
--

INSERT INTO `tbl_marcas` (`IdMarca`, `NombreMarca`, `Eliminado`) VALUES
(1, 'Sony', 'N'),
(2, 'Samsung', 'N'),
(3, 'Nike', 'N');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_productos`
--

DROP TABLE IF EXISTS `tbl_productos`;
CREATE TABLE IF NOT EXISTS `tbl_productos` (
  `IdProducto` int NOT NULL AUTO_INCREMENT,
  `NombreProducto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Modelo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `IdMarca` int NOT NULL,
  `IdCategoria` int NOT NULL,
  `Detalles` text COLLATE utf8mb4_unicode_ci,
  `Existencias` int NOT NULL DEFAULT '0',
  `PrecioVenta` decimal(8,2) NOT NULL,
  `Imagen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Eliminado` char(1) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'N',
  PRIMARY KEY (`IdProducto`),
  KEY `FK_Productos_Marcas` (`IdMarca`),
  KEY `FK_Productos_Categorias` (`IdCategoria`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tbl_productos`
--

INSERT INTO `tbl_productos` (`IdProducto`, `NombreProducto`, `Modelo`, `IdMarca`, `IdCategoria`, `Detalles`, `Existencias`, `PrecioVenta`, `Imagen`, `Eliminado`) VALUES
(1, 'Smart TV 55\"', 'UN55AU7000', 2, 1, 'Televisor Samsung 4K UHD Smart TV', 15, 450.00, NULL, 'N'),
(2, 'Audífonos Bluetooth WH-1000XM4', 'WH-1000XM4/B', 1, 1, 'Cancelación de ruido activa', 30, 299.99, NULL, 'N'),
(3, 'Tenis Air Max', 'Air Max 90', 3, 3, 'Calzado deportivo running', 50, 120.00, NULL, 'N');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_usuarios`
--

DROP TABLE IF EXISTS `tbl_usuarios`;
CREATE TABLE IF NOT EXISTS `tbl_usuarios` (
  `IdUsuario` int NOT NULL AUTO_INCREMENT,
  `NombreCompleto` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Usuario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `TipoCuenta` enum('ADMINISTRADOR','VENDEDOR') COLLATE utf8mb4_unicode_ci NOT NULL,
  `Eliminado` char(1) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'N',
  PRIMARY KEY (`IdUsuario`),
  UNIQUE KEY `Usuario` (`Usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tbl_usuarios`
--

INSERT INTO `tbl_usuarios` (`IdUsuario`, `NombreCompleto`, `Usuario`, `Password`, `TipoCuenta`, `Eliminado`) VALUES
(1, 'Administrador del Sistema', 'admin', '$2y$12$dACYyTFygqcnGoYRpJPhVu5smwsNTXOVsEBQFb1fy8QeSX8ILCfG.', 'ADMINISTRADOR', 'N'),
(2, 'Luis Fernando Ramírez', 'lramirez', '$2y$12$Ll3zF84xsh6dwRNulJtemeeni0JSG6F.o9gOLvzGWiDwdFEiDvOEG', 'VENDEDOR', 'N');

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `tbl_cab_ventas`
--
ALTER TABLE `tbl_cab_ventas`
  ADD CONSTRAINT `FK_CabVentas_Clientes` FOREIGN KEY (`IdCliente`) REFERENCES `tbl_clientes` (`IdCliente`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_CabVentas_Usuarios` FOREIGN KEY (`IdVendedor`) REFERENCES `tbl_usuarios` (`IdUsuario`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Filtros para la tabla `tbl_det_ventas`
--
ALTER TABLE `tbl_det_ventas`
  ADD CONSTRAINT `FK_DetVentas_CabVentas` FOREIGN KEY (`IdCabVenta`) REFERENCES `tbl_cab_ventas` (`IdCabVenta`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_DetVentas_Productos` FOREIGN KEY (`IdProducto`) REFERENCES `tbl_productos` (`IdProducto`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Filtros para la tabla `tbl_productos`
--
ALTER TABLE `tbl_productos`
  ADD CONSTRAINT `FK_Productos_Categorias` FOREIGN KEY (`IdCategoria`) REFERENCES `tbl_categorias` (`IdCategoria`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_Productos_Marcas` FOREIGN KEY (`IdMarca`) REFERENCES `tbl_marcas` (`IdMarca`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
