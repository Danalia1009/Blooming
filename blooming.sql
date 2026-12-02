-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 13, 2026 at 06:43 PM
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
-- Database: `blooming`
--

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `IDCategoria` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`IDCategoria`, `nombre`, `descripcion`) VALUES
(1, 'Plantas', 'Plantas para interior y exterior'),
(2, 'Macetas', 'Macetas de diferentes materiales y tamaños'),
(3, 'Sustratos', 'Materiales para preparar y mejorar el suelo'),
(4, 'Fertilizantes', 'Productos para nutrir y fortalecer las plantas'),
(5, 'Abonos', 'Productos orgánicos y naturales para las plantas'),
(6, 'Semillas', 'Semillas para cultivar diferentes plantas'),
(7, 'Herramientas', 'Herramientas básicas para jardinería'),
(8, 'Herramientas de poda', 'Herramientas utilizadas para cortar y podar plantas'),
(9, 'Riego', 'Productos utilizados para regar plantas y jardines'),
(10, 'Guantes', 'Guantes para proteger las manos durante la jardinería'),
(11, 'Soportes para plantas', 'Accesorios para sostener y acomodar plantas'),
(12, 'Decoración de jardín', 'Elementos decorativos para jardines y espacios verdes'),
(13, 'Piedras decorativas', 'Piedras utilizadas para decorar macetas y jardines'),
(14, 'Cortezas decorativas', 'Cortezas utilizadas para decorar y cubrir el suelo'),
(15, 'Accesorios de jardinería', 'Accesorios útiles para el cuidado de las plantas'),
(16, 'Regaderas', 'Recipientes diseñados para facilitar el riego'),
(17, 'Mangueras', 'Mangueras utilizadas para el riego de jardines'),
(18, 'Cuidado de plantas', 'Productos destinados al mantenimiento de las plantas'),
(19, 'Jardinería de interior', 'Productos adecuados para plantas de espacios interiores'),
(20, 'Jardinería de exterior', 'Productos destinados al cuidado de jardines exteriores'),
(21, 'Plantas suculentas', 'Plantas que requieren poca cantidad de agua'),
(22, 'Plantas de temporada', 'Plantas adecuadas para diferentes épocas del año'),
(23, 'Accesorios decorativos', 'Elementos para complementar la decoración de plantas'),
(24, 'Cultivo', 'Productos utilizados para iniciar y mantener cultivos'),
(25, 'Mantenimiento', 'Productos y accesorios para el mantenimiento del jardín');

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

CREATE TABLE `clientes` (
  `IDCliente` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(50) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `IDUsuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clientes`
--

INSERT INTO `clientes` (`IDCliente`, `nombre`, `apellidos`, `correo`, `telefono`, `IDUsuario`) VALUES
(1, 'Ari', 'Guevara', 'ariguevara@gmail.com', '664 094 1228', 1),
(2, 'Fernanda', 'Oropeza', 'fernandaoropeza@gmail.com', '664 960 4122', 2),
(3, 'Gema', 'Sanchez', 'gemasanchez@gmail.com', '664 590 6901', 3),
(4, 'Angel', 'Navarro', 'angelnavarro@gmail.com', '663 406 7890', 4),
(5, 'Danalia', 'Alcantar', 'danaliaalcantar@gmail.com', '664 390 8891', 5),
(6, 'Camila', 'Hernandez', 'camilahernandez@gmail.com', '664 589 2022', 6),
(7, 'Iredy', 'Gutierrez', 'iredygutierrez@gmail.com', '664 590 7329', 7),
(8, 'Lucy', 'Villareal', 'lucyvillareal@gmail.com', '663 428 9021', 8),
(9, 'Jimena', 'Ramos', 'jimenaramos@gmail.com', '664 180 5001', 9),
(10, 'Moly', 'Guevara', 'molyguevara@gmail.com', '664 300 2450', 10),
(11, 'Lluvia', 'Ramirez', 'lluviaramirez@gmail.com', '664 603 4057', 11),
(12, 'Jorge', 'Salvador', 'jorgesalvador@gmail.com', '664 554 2420', 12),
(13, 'Melanie', 'Martinez', 'melaniemartinez@gmail.com', '664 955 0901', 13),
(14, 'Monserrat', 'Laferte', 'hellomonserrat@gmail.com', '664 881 9097', 14),
(15, 'Luis', 'Alvarado', 'luisalvarado@gmail.com', '664 234 9230', 15),
(16, 'Oscar', 'Jimenez', 'oscargimenez@gmail.com', '664 944 3911', 16),
(17, 'Gabriela', 'Mejorado', 'gabrielamejorado@gmail.com', '664 593 0342', 17),
(18, 'Natalia', 'Lafourcade', 'natalialafourcade@gmail.com', '664 890 2240', 18),
(19, 'Alejandro', 'Castillo', 'alejandrocastillo@gmail.com', '664 871 2910', 19),
(20, 'Kevin', 'Velasquez', 'kevinvelasquez@gmail.com', '664 992 0301', 20),
(21, 'Elizabeth', 'Vazquez', 'elizabethvazquez@gmail.com', '664 249 5910', 21),
(22, 'Valentina', 'Acosta', 'valentinaacosta@gmail.com', '664 891 0923', 22),
(23, 'Sofia', 'Orozco', 'sofiaorozco@gmail.com', '664 210 9440', 23),
(24, 'Gerardo', 'Cortez', 'gerardocortez@gmail.com', '664 221 8449', 24),
(25, 'Rocio', 'Flores', 'rocioflores@gmail.com', '664 671 2948', 25);

-- --------------------------------------------------------

--
-- Table structure for table `colores`
--

CREATE TABLE `colores` (
  `IDColor` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `colores`
--

INSERT INTO `colores` (`IDColor`, `nombre`) VALUES
(1, 'Rojo'),
(2, 'Rosa'),
(3, 'Blanco'),
(4, 'Amarillo'),
(5, 'Naranja'),
(6, 'Morado'),
(7, 'Azul'),
(8, 'Lila'),
(9, 'Fucsia'),
(10, 'Coral'),
(11, 'Durazno'),
(12, 'Crema'),
(13, 'Vino'),
(14, 'Borgoña'),
(15, 'Lavanda'),
(16, 'Magenta'),
(17, 'Salmón'),
(18, 'Verde'),
(19, 'Verde claro'),
(20, 'Amarillo claro'),
(21, 'Rosa claro'),
(22, 'Rosa fuerte'),
(23, 'Blanco con rosa'),
(24, 'Rojo con blanco'),
(25, 'Amarillo con naranja');

-- --------------------------------------------------------

--
-- Table structure for table `complementos`
--

CREATE TABLE `complementos` (
  `IDComplemento` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `tipo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complementos`
--

INSERT INTO `complementos` (`IDComplemento`, `nombre`, `descripcion`, `precio`, `tipo`) VALUES
(1, 'Tarjeta de felicitacion', 'Tarjeta para acompañar el regalo', 25.00, 'Tarjeta'),
(2, 'Tarjeta de cumpleaños', 'Tarjeta para celebrar un cumpleaños', 25.00, 'Tarjeta'),
(3, 'Tarjeta de aniversario', 'Tarjeta para celebrar un aniversario', 25.00, 'Tarjeta'),
(4, 'Tarjeta de agradecimiento', 'Tarjeta para expresar agradecimiento', 20.00, 'Tarjeta'),
(5, 'Tarjeta de amor', 'Tarjeta para expresar cariño', 25.00, 'Tarjeta'),
(6, 'Globo sencillo', 'Globo decorativo de un color', 35.00, 'Globo'),
(7, 'Globo de cumpleaños', 'Globo con diseño de cumpleaños', 50.00, 'Globo'),
(8, 'Globo de corazón', 'Globo con forma de corazón', 55.00, 'Globo'),
(9, 'Globo con mensaje', 'Globo con mensaje personalizado', 60.00, 'Globo'),
(10, 'Peluche pequeño', 'Peluche pequeño para acompañar flores', 80.00, 'Peluche'),
(11, 'Peluche mediano', 'Peluche mediano para acompañar flores', 120.00, 'Peluche'),
(12, 'Peluche grande', 'Peluche grande para acompañar flores', 180.00, 'Peluche'),
(13, 'Chocolate', 'Chocolate individual para regalo', 45.00, 'Dulce'),
(14, 'Caja de chocolates', 'Caja de chocolates variados', 90.00, 'Dulce'),
(15, 'Dulces surtidos', 'Paquete de dulces variados', 55.00, 'Dulce'),
(16, 'Vela aromatica', 'Vela pequeña con aroma agradable', 60.00, 'Decoracion'),
(17, 'Liston decorativo', 'Liston para decorar el arreglo', 20.00, 'Decoracion'),
(18, 'Moño decorativo', 'Moño para decorar el regalo', 25.00, 'Decoracion'),
(19, 'Papel decorativo', 'Papel especial para envolver flores', 30.00, 'Decoracion'),
(20, 'Caja decorativa', 'Caja para presentar el arreglo', 50.00, 'Empaque'),
(21, 'Canasta decorativa', 'Canasta para presentar flores', 65.00, 'Empaque'),
(22, 'Papel de regalo', 'Papel para envolver el regalo', 25.00, 'Empaque'),
(23, 'Foto impresa', 'Fotografia impresa para acompañar el regalo', 20.00, 'Personalizado'),
(24, 'Mensaje personalizado', 'Mensaje escrito especialmente para el cliente', 15.00, 'Personalizado'),
(25, 'Decoracion especial', 'Decoracion adicional para el arreglo', 85.00, 'Decoracion');

-- --------------------------------------------------------

--
-- Table structure for table `direcciones`
--

CREATE TABLE `direcciones` (
  `IDDireccion` int(11) NOT NULL,
  `calle` varchar(100) DEFAULT NULL,
  `numero` varchar(10) DEFAULT NULL,
  `colonia` varchar(100) DEFAULT NULL,
  `ciudad` varchar(50) DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `codigo_postal` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `direcciones`
--

INSERT INTO `direcciones` (`IDDireccion`, `calle`, `numero`, `colonia`, `ciudad`, `estado`, `codigo_postal`) VALUES
(1, 'Avenida Revolucion', '1250', 'Zona Centro', 'Tijuana', 'Baja California', '22000'),
(2, 'Calle Segunda', '845', 'Zona Centro', 'Tijuana', 'Baja California', '22000'),
(3, 'Avenida Las Palmas', '324', 'Las Palmas', 'Tijuana', 'Baja California', '22106'),
(4, 'Calle Paseo del Lago', '718', 'Lago Sur', 'Tijuana', 'Baja California', '22217'),
(5, 'Boulevard Agua Caliente', '1560', 'Aviacion', 'Tijuana', 'Baja California', '22420'),
(6, 'Calle Gardenias', '432', 'La Mesa', 'Tijuana', 'Baja California', '22105'),
(7, 'Avenida Los Pinos', '980', 'Otay Universidad', 'Tijuana', 'Baja California', '22427'),
(8, 'Avenida Madero', '620', 'Zona Centro', 'Mexicali', 'Baja California', '21100'),
(9, 'Calle Novena', '1450', 'Industrial', 'Mexicali', 'Baja California', '21010'),
(10, 'Avenida Reforma', '735', 'Nueva', 'Mexicali', 'Baja California', '21100'),
(11, 'Calle Rio Colorado', '318', 'Santa Isabel', 'Mexicali', 'Baja California', '21130'),
(12, 'Avenida San Pedro', '1025', 'San Pedro', 'Mexicali', 'Baja California', '21320'),
(13, 'Callejon Oaxaca', '560', 'Prohogar', 'Mexicali', 'Baja California', '21240'),
(14, 'Avenida Juarez', '245', 'Zona Centro', 'Tecate', 'Baja California', '21400'),
(15, 'Calle Hidalgo', '678', 'Zona Centro', 'Tecate', 'Baja California', '21400'),
(16, 'Avenida Mexico', '390', 'Downtown', 'Tecate', 'Baja California', '21440'),
(17, 'Callejon Libertad', '125', 'Cuauhtemoc', 'Tecate', 'Baja California', '21450'),
(18, 'Boulevard Defensores de Baja California', '820', 'El Descanso', 'Tecate', 'Baja California', '21478'),
(19, 'Callejon Morelos', '450', 'Lazaro Cardenas', 'Tecate', 'Baja California', '21490'),
(20, 'Boulevard Benito Juarez', '1150', 'Zona Centro', 'Rosarito', 'Baja California', '22700'),
(21, 'Calle Mar de Cortez', '425', 'Centro Carretera', 'Rosarito', 'Baja California', '22703'),
(22, 'Avenida del Pacifico', '730', 'Playas de Rosarito', 'Rosarito', 'Baja California', '22710'),
(23, 'Calle Mision San Diego', '215', 'Mision del Mar', 'Rosarito', 'Baja California', '22716'),
(24, 'Avenida Las Olas', '580', 'Zona Norte', 'Rosarito', 'Baja California', '22740'),
(25, 'Calle Costa Bella', '345', 'Costa Bella', 'Rosarito', 'Baja California', '22746');

-- --------------------------------------------------------

--
-- Table structure for table `disenios`
--

CREATE TABLE `disenios` (
  `IDDisenio` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `descripcion` varchar(300) DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `disenios`
--

INSERT INTO `disenios` (`IDDisenio`, `nombre`, `descripcion`, `tipo`) VALUES
(1, 'Elegancia floral', 'Diseño con una presentación elegante y ordenada', 'Elegante'),
(2, 'Jardín natural', 'Diseño inspirado en un jardín con apariencia natural', 'Natural'),
(3, 'Estilo romántico', 'Diseño delicado con una presentación romántica', 'Romántico'),
(4, 'Clásico tradicional', 'Diseño sencillo con una presentación clásica', 'Clásico'),
(5, 'Minimalista', 'Diseño sencillo con pocos elementos decorativos', 'Minimalista'),
(6, 'Rústico', 'Diseño con elementos de apariencia natural y artesanal', 'Rústico'),
(7, 'Primaveral', 'Diseño inspirado en colores y elementos de primavera', 'Temático'),
(8, 'Colorido', 'Diseño con combinación de colores vivos', 'Colorido'),
(9, 'Pastel', 'Diseño con tonos suaves y delicados', 'Pastel'),
(10, 'Tropical', 'Diseño inspirado en ambientes tropicales', 'Temático'),
(11, 'Campestre', 'Diseño con apariencia sencilla y natural', 'Rústico'),
(12, 'Moderno', 'Diseño con presentación actual y limpia', 'Moderno'),
(13, 'Vintage', 'Diseño inspirado en estilos antiguos', 'Vintage'),
(14, 'Delicado', 'Diseño con elementos suaves y presentación ligera', 'Delicado'),
(15, 'Festivo', 'Diseño pensado para celebraciones especiales', 'Festivo'),
(16, 'Natural silvestre', 'Diseño con apariencia de flores del campo', 'Natural'),
(17, 'Contemporáneo', 'Diseño con composición moderna y equilibrada', 'Moderno'),
(18, 'Bohemio', 'Diseño con elementos naturales y combinación libre', 'Bohemio'),
(19, 'Sofisticado', 'Diseño con presentación refinada y elegante', 'Elegante'),
(20, 'Alegre', 'Diseño con colores vivos y apariencia juvenil', 'Colorido'),
(21, 'Monocromático', 'Diseño basado principalmente en un solo color', 'Minimalista'),
(22, 'Contraste floral', 'Diseño que combina colores contrastantes', 'Moderno'),
(23, 'Artesanal', 'Diseño con detalles de apariencia hecha a mano', 'Rústico'),
(24, 'Primavera suave', 'Diseño con colores claros y apariencia fresca', 'Temático'),
(25, 'Noche elegante', 'Diseño con apariencia sobria y sofisticada', 'Elegante');

-- --------------------------------------------------------

--
-- Table structure for table `divisas`
--

CREATE TABLE `divisas` (
  `IDDivisa` int(11) NOT NULL,
  `moneda_origen` varchar(50) NOT NULL,
  `moneda_destino` varchar(50) NOT NULL,
  `valor_cambio` decimal(10,2) NOT NULL,
  `fecha_cambio` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `divisas`
--

INSERT INTO `divisas` (`IDDivisa`, `moneda_origen`, `moneda_destino`, `valor_cambio`, `fecha_cambio`) VALUES
(1, 'USD', 'MXN', 18.20, '2026-08-21'),
(2, 'USD', 'MXN', 18.25, '2026-08-22'),
(3, 'USD', 'MXN', 18.18, '2026-08-23'),
(4, 'USD', 'MXN', 18.30, '2026-08-24'),
(5, 'USD', 'MXN', 18.27, '2026-08-25'),
(6, 'CAD', 'MXN', 13.35, '2026-08-26'),
(7, 'CAD', 'MXN', 13.40, '2026-08-27'),
(8, 'CAD', 'MXN', 13.28, '2026-08-28'),
(9, 'CAD', 'MXN', 13.45, '2026-08-29'),
(10, 'CAD', 'MXN', 13.38, '2026-08-30'),
(11, 'EUR', 'MXN', 21.30, '2026-08-31'),
(12, 'EUR', 'MXN', 21.25, '2026-09-01'),
(13, 'EUR', 'MXN', 21.40, '2026-09-02'),
(14, 'EUR', 'MXN', 21.35, '2026-09-03'),
(15, 'EUR', 'MXN', 21.20, '2026-09-04'),
(16, 'GBP', 'MXN', 24.40, '2026-09-05'),
(17, 'GBP', 'MXN', 24.35, '2026-09-06'),
(18, 'GBP', 'MXN', 24.50, '2026-09-07'),
(19, 'GBP', 'MXN', 24.45, '2026-09-08'),
(20, 'GBP', 'MXN', 24.30, '2026-09-09'),
(21, 'JPY', 'MXN', 0.12, '2026-09-10'),
(22, 'JPY', 'MXN', 0.12, '2026-09-11'),
(23, 'JPY', 'MXN', 0.13, '2026-09-12'),
(24, 'CHF', 'MXN', 22.80, '2026-09-13'),
(25, 'CHF', 'MXN', 22.75, '2026-09-14');

-- --------------------------------------------------------

--
-- Table structure for table `empleados`
--

CREATE TABLE `empleados` (
  `IDEmpleado` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(50) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `telefono` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `empleados`
--

INSERT INTO `empleados` (`IDEmpleado`, `nombre`, `apellidos`, `correo`, `telefono`) VALUES
(1, 'Victor', 'Prieto', 'victorprieto@gmail.com', '664 201 4532'),
(2, 'Mariana', 'Torres', 'marianatorres@gmail.com', '664 315 7821'),
(3, 'Diego', 'Ramirez', 'diegoramirez@gmail.com', '664 428 1963'),
(4, 'Paola', 'Suarez', 'paolasuarez@gmail.com', '664 539 2478'),
(5, 'Fernando', 'Castillo', 'fernandocastillo@gmail.com', '664 642 8135'),
(6, 'Paola', 'Morales', 'paolamorales@gmail.com', '664 753 4291'),
(7, 'Ricardo', 'Hernandez', 'ricardohernandez@gmail.com', '664 864 5317'),
(8, 'Andrea', 'Vargas', 'andreavargas@gmail.com', '664 975 2184'),
(9, 'Miguel', 'Navarro', 'miguelnavarro@gmail.com', '663 186 3942'),
(10, 'Daniela', 'Flores', 'danielaflores@gmail.com', '663 297 4851'),
(11, 'Jenna', 'Ortega', 'jennaortega@gmail.com', '664 308 5726'),
(12, 'Camila', 'Cabello', 'camilacabello@gmail.com', '664 419 6837'),
(13, 'Alejandro', 'Martinez', 'alejandromartinez@gmail.com', '664 520 7948'),
(14, 'Dana', 'Paola', 'danapaola@gmail.com', '664 631 8059'),
(15, 'Luis', 'Cortez', 'luiscortez@gmail.com', '664 742 9160'),
(16, 'Samantha', 'Lopez', 'samanthalopez@gmail.com', '664 853 1274'),
(17, 'Emiliano', 'Gutierrez', 'emilianogutierrez@gmail.com', '664 964 2385'),
(18, 'Karina', 'Torres', 'karinatorres@gmail.com', '663 175 3496'),
(19, 'Jose', 'Alvarado', 'josealvarado@gmail.com', '663 286 4517'),
(20, 'Laura', 'Mendoza', 'lauramendoza@gmail.com', '664 397 5628'),
(21, 'Diego', 'Rivera', 'diegorivera@gmail.com', '664 408 6739'),
(22, 'Selena', 'Gomez', 'selenagomez@gmail.com', '664 519 7840'),
(23, 'Brenda', 'Orozco', 'brendaorozco@gmail.com', '664 620 8951'),
(24, 'Arturo', 'Espinoza', 'arturoespinoza@gmail.com', '664 731 9062'),
(25, 'Lucia', 'Navarro', 'lucianavarro@gmail.com', '664 842 0173');

-- --------------------------------------------------------

--
-- Table structure for table `entregas_domicilio`
--

CREATE TABLE `entregas_domicilio` (
  `IDEntrega_domicilio` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `entregas_domicilio`
--

INSERT INTO `entregas_domicilio` (`IDEntrega_domicilio`, `fecha`, `hora`, `estado`) VALUES
(1, '2026-09-15', '09:00:00', 'Pendiente'),
(2, '2026-09-15', '10:30:00', 'En camino'),
(3, '2026-09-15', '12:00:00', 'Entregada'),
(4, '2026-09-15', '13:30:00', 'Entregada'),
(5, '2026-09-15', '15:00:00', 'Pendiente'),
(6, '2026-09-16', '09:30:00', 'Entregada'),
(7, '2026-09-16', '11:00:00', 'En camino'),
(8, '2026-09-16', '12:30:00', 'Pendiente'),
(9, '2026-09-16', '14:00:00', 'Entregada'),
(10, '2026-09-16', '16:30:00', 'Pendiente'),
(11, '2026-09-17', '09:00:00', 'Entregada'),
(12, '2026-09-17', '10:00:00', 'En camino'),
(13, '2026-09-17', '12:00:00', 'Entregada'),
(14, '2026-09-17', '13:00:00', 'Pendiente'),
(15, '2026-09-17', '15:30:00', 'Entregada'),
(16, '2026-09-18', '09:30:00', 'Pendiente'),
(17, '2026-09-18', '11:30:00', 'Entregada'),
(18, '2026-09-18', '13:00:00', 'En camino'),
(19, '2026-09-18', '15:00:00', 'Pendiente'),
(20, '2026-09-18', '17:00:00', 'Entregada'),
(21, '2026-09-19', '10:00:00', 'Entregada'),
(22, '2026-09-19', '11:30:00', 'Pendiente'),
(23, '2026-09-19', '13:30:00', 'En camino'),
(24, '2026-09-19', '15:00:00', 'Entregada'),
(25, '2026-09-19', '17:30:00', 'Pendiente');

-- --------------------------------------------------------

--
-- Table structure for table `envoltorios`
--

CREATE TABLE `envoltorios` (
  `IDEnvoltorio` int(11) NOT NULL,
  `color` varchar(20) NOT NULL,
  `material` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `envoltorios`
--

INSERT INTO `envoltorios` (`IDEnvoltorio`, `color`, `material`, `descripcion`) VALUES
(1, 'Rojo', 'Papel', 'Papel rojo liso'),
(2, 'Rosa', 'Papel', 'Papel rosa liso'),
(3, 'Blanco', 'Papel', 'Papel blanco liso'),
(4, 'Amarillo', 'Papel', 'Papel amarillo liso'),
(5, 'Azul', 'Papel', 'Papel azul liso'),
(6, 'Morado', 'Papel', 'Papel morado liso'),
(7, 'Verde', 'Papel', 'Papel verde liso'),
(8, 'Beige', 'Papel', 'Papel kraft beige'),
(9, 'Natural', 'Papel', 'Papel kraft natural'),
(10, 'Transparente', 'Celofan', 'Celofan transparente'),
(11, 'Rojo', 'Celofan', 'Celofan rojo'),
(12, 'Rosa', 'Celofan', 'Celofan rosa'),
(13, 'Blanco', 'Tela', 'Tela blanca lisa'),
(14, 'Beige', 'Tela', 'Tela beige lisa'),
(15, 'Rojo', 'Tela', 'Tela roja lisa'),
(16, 'Rosa', 'Papel', 'Estampado de corazones'),
(17, 'Blanco', 'Papel', 'Estampado de flores'),
(18, 'Azul', 'Papel', 'Estampado de estrellas'),
(19, 'Rosa', 'Papel', 'Estampado de mariposas'),
(20, 'Amarillo', 'Papel', 'Estampado de puntos'),
(21, 'Morado', 'Papel', 'Estampado de estrellas'),
(22, 'Verde', 'Papel', 'Estampado de hojas'),
(23, 'Rojo', 'Papel', 'Estampado de rayas'),
(24, 'Blanco', 'Papel', 'Estampado de corazones'),
(25, 'Multicolor', 'Papel', 'Estampado de figuras de colores');

-- --------------------------------------------------------

--
-- Table structure for table `flores`
--

CREATE TABLE `flores` (
  `IDFlor` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `color` varchar(20) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `estado` varchar(20) NOT NULL,
  `IDColor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flores`
--

INSERT INTO `flores` (`IDFlor`, `nombre`, `descripcion`, `color`, `precio_unitario`, `estado`, `IDColor`) VALUES
(1, 'Rosa', 'Flor roja', '', 55.00, 'Disponible', 1),
(2, 'Tulipan', 'Flor de colores', '', 50.00, 'Disponible', 2),
(3, 'Girasol', 'Flor amarilla', '', 62.00, 'Disponible', 3),
(4, 'Lirio', 'Flor blanca', '', 60.00, 'Disponible', 4),
(5, 'Orquidea', 'Flor exótica', '', 65.00, 'Disponible', 5),
(6, 'Margarita', 'Flor blanca', '', 45.00, 'Disponible', 6),
(7, 'Clavel', 'Flor colorida', '', 45.00, 'Disponible', 7),
(8, 'Gerbera', 'Flor de colores', '', 50.00, 'Disponible', 8),
(9, 'Hortensia', 'Flor en grupos', '', 62.00, 'Disponible', 9),
(10, 'Dalia', 'Flor de colores', '', 65.00, 'Disponible', 10),
(11, 'Peonia', 'Flor grande', '', 60.00, 'Disponible', 11),
(12, 'Lavanda', 'Flor morada', '', 52.00, 'Disponible', 12),
(13, 'Jazmin', 'Flor aromática', '', 52.00, 'Disponible', 13),
(14, 'Gardenia', 'Flor blanca', '', 65.00, 'Disponible', 14),
(15, 'Alstroemeria', 'Flor colorida', '', 55.00, 'Disponible', 15),
(16, 'Narciso', 'Flor amarilla', '', 42.00, 'Disponible', 16),
(17, 'Fresia', 'Flor pequeña', '', 62.00, 'Disponible', 17),
(18, 'Azucena', 'Flor blanca', '', 52.00, 'Disponible', 18),
(19, 'Crisantemo', 'Flor colorida', '', 40.00, 'Disponible', 19),
(20, 'Gladiolo', 'Flor de tallo largo', '', 62.00, 'Disponible', 20),
(21, 'Mimosa', 'Flor amarilla', '', 50.00, 'Disponible', 21),
(22, 'Anemona', 'Flor de colores', '', 60.00, 'Disponible', 22),
(23, 'Ranunculo', 'Flor con pétalos', '', 65.00, 'Disponible', 23),
(24, 'Magnolia', 'Flor grande', '', 55.00, 'Disponible', 24),
(25, 'Camelia', 'Flor colorida', '', 62.00, 'Disponible', 25);

-- --------------------------------------------------------

--
-- Table structure for table `inventario`
--

CREATE TABLE `inventario` (
  `IDInventario` int(11) NOT NULL,
  `existencias` int(11) NOT NULL,
  `stock_min` int(11) NOT NULL,
  `stock_max` int(11) NOT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventario`
--

INSERT INTO `inventario` (`IDInventario`, `existencias`, `stock_min`, `stock_max`, `fecha`) VALUES
(1, 30, 15, 85, '2026-08-01'),
(2, 32, 8, 60, '2026-08-07'),
(3, 67, 15, 100, '2026-08-08'),
(4, 24, 5, 50, '2026-08-02'),
(5, 50, 12, 90, '2026-08-09'),
(6, 45, 10, 70, '2026-08-10'),
(7, 76, 20, 120, '2026-08-07'),
(8, 30, 6, 55, '2026-08-08'),
(9, 53, 10, 85, '2026-08-09'),
(10, 31, 8, 65, '2026-08-11'),
(11, 61, 20, 130, '2026-08-11'),
(12, 51, 10, 75, '2026-08-12'),
(13, 51, 15, 95, '2026-09-16'),
(14, 26, 5, 45, '2026-09-11'),
(15, 72, 15, 110, '2026-09-01'),
(16, 35, 8, 60, '2026-09-13'),
(17, 54, 12, 85, '2026-09-11'),
(18, 43, 10, 70, '2026-09-16'),
(19, 82, 20, 125, '2026-09-18'),
(20, 31, 7, 55, '2026-09-20'),
(21, 69, 15, 100, '2026-09-21'),
(22, 22, 5, 45, '2026-09-14'),
(23, 57, 12, 90, '2026-09-10'),
(24, 46, 10, 75, '2026-09-23'),
(25, 89, 20, 120, '2026-09-27');

-- --------------------------------------------------------

--
-- Table structure for table `membresias`
--

CREATE TABLE `membresias` (
  `IDMembresia` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `membresias`
--

INSERT INTO `membresias` (`IDMembresia`, `nombre`, `descripcion`, `fecha_inicio`, `fecha_fin`) VALUES
(1, 'Blooming Basica', 'Descuentos en flores seleccionadas', '2026-01-01', '2026-12-31'),
(2, 'Blooming Plus', 'Descuentos y promociones especiales', '2026-01-01', '2026-12-31'),
(3, 'Blooming Premium', 'Mayores descuentos en arreglos florales', '2026-01-01', '2026-12-31'),
(4, 'Amigo Blooming', 'Beneficios para clientes frecuentes', '2026-02-01', '2027-01-31'),
(5, 'Flor Favorita', 'Descuento en flores seleccionadas', '2026-02-01', '2027-01-31'),
(6, 'Petalos', 'Promociones en ramos y arreglos', '2026-03-01', '2027-02-28'),
(7, 'Rosa', 'Descuentos en rosas y arreglos', '2026-03-01', '2027-02-28'),
(8, 'Girasol', 'Beneficios en compras de flores', '2026-03-15', '2027-03-14'),
(9, 'Tulipan', 'Descuentos en flores de temporada', '2026-04-01', '2027-03-31'),
(10, 'Lirio', 'Promociones en arreglos florales', '2026-04-01', '2027-03-31'),
(11, 'Jardin', 'Beneficios en productos seleccionados', '2026-05-01', '2027-04-30'),
(12, 'Primavera', 'Descuentos durante la temporada floral', '2026-05-01', '2027-04-30'),
(13, 'Romance', 'Promociones en arreglos romanticos', '2026-06-01', '2027-05-31'),
(14, 'Celebracion', 'Descuentos para fechas especiales', '2026-06-01', '2027-05-31'),
(15, 'Regalo Blooming', 'Beneficios en regalos y detalles', '2026-07-01', '2027-06-30'),
(16, 'Especial', 'Descuentos exclusivos para miembros', '2026-07-01', '2027-06-30'),
(17, 'Florista', 'Promociones en productos florales', '2026-08-01', '2027-07-31'),
(18, 'Petalo Dorado', 'Descuentos en arreglos premium', '2026-08-01', '2027-07-31'),
(19, 'Jardin Blooming', 'Beneficios en flores y decoraciones', '2026-08-15', '2027-08-14'),
(20, 'Primavera Plus', 'Promociones y descuentos especiales', '2026-09-01', '2027-08-31'),
(21, 'Cliente Frecuente', 'Descuento por compras frecuentes', '2026-09-01', '2027-08-31'),
(22, 'Amor Floral', 'Beneficios en ramos y flores', '2026-09-01', '2027-08-31'),
(23, 'Blooming Oro', 'Descuentos especiales en toda la tienda', '2026-10-01', '2027-09-30'),
(24, 'Blooming Plata', 'Descuentos en productos seleccionados', '2026-10-01', '2027-09-30'),
(25, 'Blooming Verde', 'Promociones en flores y plantas', '2026-10-15', '2027-10-14');

-- --------------------------------------------------------

--
-- Table structure for table `metodos_pago`
--

CREATE TABLE `metodos_pago` (
  `IDMetodo_pago` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `estado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `metodos_pago`
--

INSERT INTO `metodos_pago` (`IDMetodo_pago`, `nombre`, `estado`) VALUES
(1, 'Transferencia', 'Activo'),
(2, 'Efectivo', 'Activo'),
(3, 'Debito', 'Activo'),
(4, 'Credito', 'Activo'),
(5, 'Transferencia', 'Activo'),
(6, 'Efectivo', 'Activo'),
(7, 'Debito', 'Activo'),
(8, 'Credito', 'Activo'),
(9, 'Transferencia', 'Activo'),
(10, 'Efectivo', 'Activo'),
(11, 'Debito', 'Activo'),
(12, 'Credito', 'Activo'),
(13, 'Transferencia', 'Activo'),
(14, 'Efectivo', 'Activo'),
(15, 'Debito', 'Activo'),
(16, 'Credito', 'Activo'),
(17, 'Transferencia', 'Activo'),
(18, 'Efectivo', 'Activo'),
(19, 'Debito', 'Activo'),
(20, 'Credito', 'Activo'),
(21, 'Transferencia', 'Activo'),
(22, 'Efectivo', 'Activo'),
(23, 'Debito', 'Activo'),
(24, 'Credito', 'Activo'),
(25, 'Transferencia', 'Activo');

-- --------------------------------------------------------

--
-- Table structure for table `ocasiones`
--

CREATE TABLE `ocasiones` (
  `IDOcasion` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ocasiones`
--

INSERT INTO `ocasiones` (`IDOcasion`, `nombre`, `descripcion`) VALUES
(1, 'Cumpleaños', 'Flores para celebrar un cumpleaños'),
(2, 'Aniversario', 'Flores para celebrar un aniversario'),
(3, 'San Valentin', 'Flores para celebrar el amor'),
(4, 'Dia de las Madres', 'Flores para regalar a mamá'),
(5, 'Graduacion', 'Flores para celebrar una graduación'),
(6, 'Boda', 'Flores para ceremonias y bodas'),
(7, 'Compromiso', 'Flores para celebrar un compromiso'),
(8, 'Nacimiento', 'Flores para celebrar la llegada de un bebé'),
(9, 'Bautizo', 'Flores para celebrar un bautizo'),
(10, 'Primera Comunion', 'Flores para celebrar una primera comunión'),
(11, 'Dia del Padre', 'Flores para regalar a papá'),
(12, 'Amistad', 'Flores para demostrar amistad'),
(13, 'Agradecimiento', 'Flores para expresar agradecimiento'),
(14, 'Felicitacion', 'Flores para felicitar a una persona'),
(15, 'Condolencias', 'Flores para expresar condolencias'),
(16, 'Funeral', 'Arreglos florales para funerales'),
(17, 'Despedida', 'Flores para una despedida especial'),
(18, 'Reconciliacion', 'Flores para pedir perdon'),
(19, 'Amor', 'Flores para expresar sentimientos de amor'),
(20, 'Celebracion', 'Flores para celebrar momentos especiales'),
(21, 'Evento', 'Flores para decorar eventos'),
(22, 'Decoracion', 'Flores para decorar espacios'),
(23, 'Inauguracion', 'Flores para celebrar una inauguración'),
(24, 'Navidad', 'Flores y arreglos para Navidad'),
(25, 'Sin ocasion', 'Flores para regalar en cualquier momento');

-- --------------------------------------------------------

--
-- Table structure for table `personalizaciones`
--

CREATE TABLE `personalizaciones` (
  `IDPersonalizacion` int(11) NOT NULL,
  `descripcion` varchar(300) NOT NULL,
  `costo` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personalizaciones`
--

INSERT INTO `personalizaciones` (`IDPersonalizacion`, `descripcion`, `costo`) VALUES
(1, 'Ramo con 12 rosas rojas, follaje verde, envoltura blanca y una caja pequeña de chocolates.', 850.00),
(2, 'Ramo con 10 tulipanes de colores, follaje verde, envoltura rosa y una tarjeta de felicitación.', 720.00),
(3, 'Arreglo con 8 girasoles, follaje verde, una vela aromática y envoltura amarilla.', 820.00),
(4, 'Ramo con 12 lirios blancos, follaje verde, listón blanco y una caja de dulces.', 850.00),
(5, 'Arreglo con 6 orquídeas moradas, follaje verde, una vela aromática y una tarjeta.', 900.00),
(6, 'Ramo con 15 margaritas blancas, follaje verde, envoltura kraft y una bolsa de dulces.', 680.00),
(7, 'Ramo con 12 claveles rojos, follaje verde, listón rojo y un peluche pequeño.', 800.00),
(8, 'Ramo con 10 gerberas de colores, follaje verde, envoltura rosa y una caja de chocolates.', 820.00),
(9, 'Arreglo con 15 hortensias azules, follaje verde, una vela aromática y una base decorativa.', 980.00),
(10, 'Arreglo con 12 dalias de colores, follaje verde, un peluche pequeño y una tarjeta.', 950.00),
(11, 'Ramo con 10 peonias rosas, follaje verde, envoltura blanca y una caja de chocolates.', 950.00),
(12, 'Arreglo con 15 ramas de lavanda, follaje verde, una vela aromática y una canasta decorativa.', 780.00),
(13, 'Ramo con 12 jazmines blancos, follaje verde, listón blanco y una caja de dulces.', 720.00),
(14, 'Arreglo con 8 gardenias blancas, follaje verde, una vela aromática y chocolates.', 900.00),
(15, 'Ramo con 12 alstroemerias de colores, follaje verde, envoltura kraft y un peluche pequeño.', 850.00),
(16, 'Ramo con 15 narcisos amarillos, follaje verde, envoltura amarilla y una tarjeta.', 700.00),
(17, 'Ramo con 12 fresias de colores, follaje verde, listón decorativo y una caja de chocolates.', 820.00),
(18, 'Ramo con 10 azucenas blancas, follaje verde, envoltura blanca y una vela aromática.', 800.00),
(19, 'Arreglo con 15 crisantemos de colores, follaje verde, una canasta y una bolsa de dulces.', 780.00),
(20, 'Ramo con 10 gladiolos de colores, follaje verde, envoltura kraft y un peluche pequeño.', 850.00),
(21, 'Arreglo con 12 mimosas amarillas, follaje verde, una vela aromática y chocolates.', 820.00),
(22, 'Ramo con 10 anemonas de colores, follaje verde, envoltura rosa y una caja de dulces.', 800.00),
(23, 'Ramo con 12 ranunculos rosas, follaje verde, listón rosa y un peluche pequeño.', 880.00),
(24, 'Arreglo con 8 magnolias blancas, follaje verde, una vela aromática y una tarjeta.', 850.00),
(25, 'Ramo con 10 camelias rosas, follaje verde, envoltura blanca y una caja de chocolates.', 850.00);

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

CREATE TABLE `productos` (
  `IDProducto` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `productos`
--

INSERT INTO `productos` (`IDProducto`, `nombre`, `precio_unitario`) VALUES
(1, 'Tierra para macetas', 95.00),
(2, 'Sustrato para cactus', 110.00),
(3, 'Sustrato para orquideas', 135.00),
(4, 'Abono organico', 120.00),
(5, 'Fertilizante liquido', 145.00),
(6, 'Fertilizante granulado', 160.00),
(7, 'Composta organica', 100.00),
(8, 'Maceta de barro', 150.00),
(9, 'Maceta de ceramica', 280.00),
(10, 'Maceta de plastico', 90.00),
(11, 'Maceta colgante', 220.00),
(12, 'Regadera', 210.00),
(13, 'Pala de mano', 120.00),
(14, 'Rastrillo de mano', 130.00),
(15, 'Tijeras de podar', 250.00),
(16, 'Guantes de jardineria', 180.00),
(17, 'Kit de herramientas', 350.00),
(18, 'Atomizador', 85.00),
(19, 'Pulverizador', 190.00),
(20, 'Manguera para jardin', 320.00),
(21, 'Soporte para plantas', 260.00),
(22, 'Tutor para plantas', 75.00),
(23, 'Piedras decorativas', 90.00),
(24, 'Corteza decorativa', 110.00),
(25, 'Semillas para jardin', 65.00),
(1, 'Tierra para macetas', 95.00),
(2, 'Sustrato para cactus', 110.00),
(3, 'Sustrato para orquideas', 135.00),
(4, 'Abono organico', 120.00),
(5, 'Fertilizante liquido', 145.00),
(6, 'Fertilizante granulado', 160.00),
(7, 'Composta organica', 100.00),
(8, 'Maceta de barro', 150.00),
(9, 'Maceta de ceramica', 280.00),
(10, 'Maceta de plastico', 90.00),
(11, 'Maceta colgante', 220.00),
(12, 'Regadera', 210.00),
(13, 'Pala de mano', 120.00),
(14, 'Rastrillo de mano', 130.00),
(15, 'Tijeras de podar', 250.00),
(16, 'Guantes de jardineria', 180.00),
(17, 'Kit de herramientas', 350.00),
(18, 'Atomizador', 85.00),
(19, 'Pulverizador', 190.00),
(20, 'Manguera para jardin', 320.00),
(21, 'Soporte para plantas', 260.00),
(22, 'Tutor para plantas', 75.00),
(23, 'Piedras decorativas', 90.00),
(24, 'Corteza decorativa', 110.00),
(25, 'Semillas para jardin', 65.00);

-- --------------------------------------------------------

--
-- Table structure for table `promociones`
--

CREATE TABLE `promociones` (
  `IDPromocion` int(11) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `descuento` varchar(50) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promociones`
--

INSERT INTO `promociones` (`IDPromocion`, `descripcion`, `descuento`, `fecha_inicio`, `fecha_fin`) VALUES
(1, 'Descuento en ramos de rosas', '10.00', '2026-09-15', '2026-09-20'),
(2, 'Descuento en girasoles', '15.00', '2026-09-15', '2026-09-22'),
(3, 'Promoción en tulipanes', '10.00', '2026-09-16', '2026-09-23'),
(4, 'Descuento en arreglos florales', '20.00', '2026-09-16', '2026-09-25'),
(5, 'Descuento en margaritas', '15.00', '2026-09-17', '2026-09-24'),
(6, 'Promoción en flores de temporada', '10.00', '2026-09-18', '2026-09-25'),
(7, 'Descuento en ramos grandes', '20.00', '2026-09-18', '2026-09-28'),
(8, 'Promoción de fin de semana', '15.00', '2026-09-19', '2026-09-21'),
(9, 'Descuento en orquídeas', '10.00', '2026-09-20', '2026-09-27'),
(10, 'Descuento en peonias', '15.00', '2026-09-20', '2026-09-29'),
(11, 'Promoción en claveles', '10.00', '2026-09-21', '2026-09-28'),
(12, 'Descuento en gerberas', '20.00', '2026-09-21', '2026-09-30'),
(13, 'Promoción en arreglos con peluche', '15.00', '2026-09-22', '2026-10-01'),
(14, 'Descuento en arreglos con chocolates', '20.00', '2026-09-22', '2026-10-02'),
(15, 'Promoción en arreglos con velas', '10.00', '2026-09-23', '2026-10-03'),
(16, 'Descuento en ramos personalizados', '15.00', '2026-09-24', '2026-10-04'),
(17, 'Promoción para cumpleaños', '20.00', '2026-09-24', '2026-10-05'),
(18, 'Descuento para aniversarios', '15.00', '2026-09-25', '2026-10-06'),
(19, 'Promoción en flores blancas', '10.00', '2026-09-26', '2026-10-07'),
(20, 'Descuento en flores de colores', '15.00', '2026-09-27', '2026-10-08'),
(21, 'Promoción de segunda compra', '10.00', '2026-09-28', '2026-10-10'),
(22, 'Descuento en pedidos grandes', '20.00', '2026-09-29', '2026-10-12'),
(23, 'Promoción especial de temporada', '15.00', '2026-09-30', '2026-10-15'),
(24, 'Descuento en ramos económicos', '10.00', '2026-10-01', '2026-10-10'),
(25, 'Promoción especial para clientes', '20.00', '2026-10-02', '2026-10-15');

-- --------------------------------------------------------

--
-- Table structure for table `proveedores`
--

CREATE TABLE `proveedores` (
  `IDProveedor` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `correo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `proveedores`
--

INSERT INTO `proveedores` (`IDProveedor`, `nombre`, `telefono`, `correo`) VALUES
(1, 'Flores del Valle', '664 201 4531', 'floresdelvalle@gmail.com'),
(2, 'Vivero Primavera', '664 315 7824', 'viveroprimavera@gmail.com'),
(3, 'Floral Baja', '664 428 1965', 'floralbaja@gmail.com'),
(4, 'Jardines del Norte', '664 539 2476', 'jardinesdelnorte@gmail.com'),
(5, 'Flores del Pacifico', '664 642 8137', 'floresdelpacifico@gmail.com'),
(6, 'Vivero La Rosa', '686 753 4298', 'viverolarosa@gmail.com'),
(7, 'Floristeria Mayorista', '686 864 5319', 'floristeriamayorista@gmail.com'),
(8, 'Cultivos del Sol', '686 975 2180', 'cultivosdelsol@gmail.com'),
(9, 'Flores de Mexicali', '686 186 3941', 'floresdemexicali@gmail.com'),
(10, 'Jardines del Desierto', '686 297 4852', 'jardinesdeldesierto@gmail.com'),
(11, 'Floral Ensenada', '646 308 5723', 'floralensenada@gmail.com'),
(12, 'Vivero Costero', '646 419 6834', 'viverocostero@gmail.com'),
(13, 'Flores del Puerto', '646 520 7945', 'floresdelpuerto@gmail.com'),
(14, 'Cultivos Primavera', '646 631 8056', 'cultivosprimavera@gmail.com'),
(15, 'Jardines del Pacifico', '646 742 9167', 'jardinesdelpacifico@gmail.com'),
(16, 'Flores de Tecate', '665 853 1278', 'floresdetecate@gmail.com'),
(17, 'Vivero La Esperanza', '665 964 2389', 'viverolaesperanza@gmail.com'),
(18, 'Distribuidora Floral BC', '665 175 3490', 'distribuidorafloralbc@gmail.com'),
(19, 'Flores y Plantas Norte', '665 286 4511', 'floresyplantasnorte@gmail.com'),
(20, 'Empaques Floral', '661 397 5622', 'empaquesfloral@gmail.com'),
(21, 'Decoraciones Bloom', '661 408 6733', 'decoracionesbloom@gmail.com'),
(22, 'Materiales para Flores', '661 519 7844', 'materialesparaflores@gmail.com'),
(23, 'Ramos y Accesorios', '661 620 8955', 'ramosyaccesorios@gmail.com'),
(24, 'Distribuidora Jardín', '661 731 9066', 'distribuidorajardin@gmail.com'),
(25, 'Suministros Florales', '661 842 0177', 'suministrosflorales@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `puestos`
--

CREATE TABLE `puestos` (
  `IDPuesto` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `salario` decimal(10,2) NOT NULL,
  `horas_laborales` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `puestos`
--

INSERT INTO `puestos` (`IDPuesto`, `nombre`, `salario`, `horas_laborales`) VALUES
(1, 'Gerente de sucursal', 7500.00, 8),
(2, 'Encargado de tienda', 7000.00, 8),
(3, 'Florista', 6500.00, 8),
(4, 'Diseñador floral', 6800.00, 8),
(5, 'Ayudante de florista', 5500.00, 8),
(6, 'Vendedor', 5500.00, 8),
(7, 'Cajero', 5500.00, 8),
(8, 'Repartidor', 6000.00, 8),
(9, 'Encargado de inventario', 6500.00, 8),
(10, 'Auxiliar de inventario', 5200.00, 8),
(11, 'Empacador', 5000.00, 8),
(12, 'Atencion al cliente', 5500.00, 8),
(13, 'Decorador floral', 6000.00, 8),
(14, 'Especialista en ramos', 6000.00, 8),
(15, 'Especialista en arreglos', 6500.00, 8),
(16, 'Encargado de entregas', 6000.00, 8),
(17, 'Auxiliar de reparto', 5000.00, 8),
(18, 'Encargado de compras', 6500.00, 8),
(19, 'Auxiliar de compras', 5200.00, 8),
(20, 'Encargado de proveedores', 6500.00, 8),
(21, 'Encargado de redes sociales', 6000.00, 6),
(22, 'Fotografo de productos', 5500.00, 6),
(23, 'Diseñador grafico', 6000.00, 6),
(24, 'Personal de limpieza', 4500.00, 6),
(25, 'Mantenimiento de sucursal', 5000.00, 6);

-- --------------------------------------------------------

--
-- Table structure for table `resenias`
--

CREATE TABLE `resenias` (
  `IDResenia` int(11) NOT NULL,
  `comentario` varchar(200) NOT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resenias`
--

INSERT INTO `resenias` (`IDResenia`, `comentario`, `fecha`) VALUES
(1, 'El ramo llego en excelente estado.', '2026-08-21'),
(2, 'Las flores estaban muy bonitas y frescas.', '2026-08-22'),
(3, 'Me gusto mucho el arreglo y la presentacion.', '2026-08-23'),
(4, 'El pedido llego un poco tarde.', '2026-08-24'),
(5, 'Excelente arreglo, quede muy satisfecho.', '2026-08-25'),
(6, 'Las flores tenian buen color y buena presentacion.', '2026-08-26'),
(7, 'El arreglo no era igual al de la imagen.', '2026-08-27'),
(8, 'Muy bonitas flores y excelente servicio.', '2026-08-28'),
(9, 'El ramo llego bien empacado.', '2026-08-29'),
(10, 'Me encanto el detalle y la calidad de las flores.', '2026-08-30'),
(11, 'Algunas flores llegaron un poco marchitas.', '2026-08-31'),
(12, 'Buen servicio y el arreglo quedo muy bonito.', '2026-09-01'),
(13, 'Las flores estaban frescas y bien acomodadas.', '2026-09-02'),
(14, 'Excelente calidad, lo recomiendo mucho.', '2026-09-03'),
(15, 'El arreglo estuvo bonito y bien presentado.', '2026-09-04'),
(16, 'El pedido llego con unas flores diferentes.', '2026-09-05'),
(17, 'Muy buen servicio y flores de buena calidad.', '2026-09-06'),
(18, 'El ramo quedo exactamente como lo solicite.', '2026-09-07'),
(19, 'La entrega tuvo un pequeño retraso.', '2026-09-08'),
(20, 'El arreglo fue perfecto para la ocasion.', '2026-09-09'),
(21, 'Las flores llegaron frescas y bonitas.', '2026-09-10'),
(22, 'Me gusto mucho el diseño del ramo.', '2026-09-11'),
(23, 'El arreglo fue sencillo pero estuvo bien.', '2026-09-12'),
(24, 'Buena presentacion y entrega puntual.', '2026-09-13'),
(25, 'Excelente experiencia, volveria a comprar.', '2026-09-14');

-- --------------------------------------------------------

--
-- Table structure for table `sucursales`
--

CREATE TABLE `sucursales` (
  `IDSucursal` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `ciudad` varchar(50) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `estado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sucursales`
--

INSERT INTO `sucursales` (`IDSucursal`, `nombre`, `telefono`, `ciudad`, `direccion`, `estado`) VALUES
(1, 'Blooming', '664 201 4531', 'Tijuana', 'Villa Fontana', 'Baja California'),
(2, 'Blooming', '664 315 7824', 'Tijuana', 'Otay', 'Baja California'),
(3, 'Blooming', '664 428 1965', 'Tijuana', 'Zona Rio', 'Baja California'),
(4, 'Blooming', '664 539 2476', 'Tijuana', 'Villas del real', 'Baja California'),
(5, 'Blooming', '664 642 8137', 'Tijuana', 'Natura', 'Baja California'),
(6, 'Blooming', '664 753 4298', 'Tijuana', 'Sanchez Taboada', 'Baja California'),
(7, 'Blooming', '664 992 0192', 'Tijuana', 'Playas de Tijuana', 'Baja California'),
(8, 'Blooming', '664 823 1979', 'Tijuana', 'Avenida Revolucion', 'Baja California'),
(9, 'Blooming', '646 308 5723', 'Ensenada', 'La Bufadora', 'Baja California'),
(10, 'Blooming', '646 419 6834', 'Ensenada', 'Valle de Guadalupe', 'Baja California'),
(11, 'Blooming', '646 520 7945', 'Ensenada', 'Malecon', 'Baja California'),
(12, 'Blooming', '646 631 8056', 'Ensenada', 'Calle Primera', 'Baja California'),
(13, 'Blooming', '646 742 9167', 'Ensenada', 'Zona Centro', 'Baja California'),
(14, 'Blooming', '686 975 2180', 'Mexicali', 'Calzada Independencia', 'Baja California'),
(15, 'Blooming', '686 186 3941', 'Mexicali', 'Benito Juarez', 'Baja California'),
(16, 'Blooming', '686 297 4852', 'Mexicali', 'Blvd. Anahuac', 'Baja California'),
(17, 'Blooming', '665 964 2389', 'Tecate', 'Avenida Juarez', 'Baja California'),
(18, 'Blooming', '665 175 3490', 'Tecate', 'Callejon Libertad', 'Baja California'),
(19, 'Blooming', '665 286 4511', 'Tecate', 'Avenida Hidalgo', 'Baja California'),
(20, 'Blooming', '661 397 5622', 'Rosarito', 'Benito Juarez', 'Baja California'),
(21, 'Blooming', '661 408 6733', 'Rosarito', 'Avenida Artesanal', 'Baja California'),
(22, 'Blooming', '661 519 7844', 'Rosarito', 'Calle Primera', 'Baja California'),
(23, 'Blooming', '661 620 8955', 'Rosarito', 'Avenida Constitucion', 'Baja California'),
(24, 'Blooming', '661 731 9066', 'Rosarito', 'Calle Mar de Cortez', 'Baja California'),
(25, 'Blooming', '661 842 0177', 'Rosarito', 'Avenida del Pacifico', 'Baja California');

-- --------------------------------------------------------

--
-- Table structure for table `temporadas`
--

CREATE TABLE `temporadas` (
  `IDTemporada` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `temporadas`
--

INSERT INTO `temporadas` (`IDTemporada`, `nombre`, `descripcion`, `fecha_inicio`, `fecha_fin`) VALUES
(1, 'Primavera', 'Temporada de primavera', '2026-03-20', '2026-06-20'),
(2, 'Verano', 'Temporada de verano', '2026-06-21', '2026-09-22'),
(3, 'Otoño', 'Temporada de otoño', '2026-09-23', '2026-12-20'),
(4, 'Invierno', 'Temporada de invierno', '2026-12-21', '2027-03-19');

-- --------------------------------------------------------

--
-- Table structure for table `tipos_productos`
--

CREATE TABLE `tipos_productos` (
  `IDTipoProducto` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tipos_productos`
--

INSERT INTO `tipos_productos` (`IDTipoProducto`, `nombre`) VALUES
(1, 'Ramo'),
(2, 'Arreglo floral'),
(3, 'Planta de interior'),
(4, 'Planta de exterior'),
(5, 'Planta suculenta'),
(6, 'Planta de temporada'),
(7, 'Maceta de barro'),
(8, 'Maceta de ceramica'),
(9, 'Maceta de plastico'),
(10, 'Maceta colgante'),
(11, 'Sustrato'),
(12, 'Tierra para macetas'),
(13, 'Fertilizante'),
(14, 'Abono'),
(15, 'Semillas'),
(16, 'Herramienta de jardineria'),
(17, 'Herramienta de poda'),
(18, 'Regadera'),
(19, 'Manguera'),
(20, 'Guantes de jardineria'),
(21, 'Soporte para plantas'),
(22, 'Tutor para plantas'),
(23, 'Accesorio decorativo'),
(24, 'Piedras decorativas'),
(25, 'Corteza decorativa');

-- --------------------------------------------------------

--
-- Table structure for table `tipos_ramos`
--

CREATE TABLE `tipos_ramos` (
  `IDTipoRamo` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `descripcion` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tipos_ramos`
--

INSERT INTO `tipos_ramos` (`IDTipoRamo`, `nombre`, `descripcion`) VALUES
(1, 'Ramo clásico', 'Estilo tradicional'),
(2, 'Bouquet', 'Flores agrupadas'),
(3, 'Ramo silvestre', 'Estilo natural'),
(4, 'Ramo romántico', 'Estilo delicado'),
(5, 'Ramo minimalista', 'Diseño sencillo'),
(6, 'Ramo mixto', 'Flores variadas'),
(7, 'Ramo monocromático', 'Un solo color'),
(8, 'Ramo multicolor', 'Varios colores'),
(9, 'Ramo redondo', 'Forma redonda'),
(10, 'Ramo asimétrico', 'Forma irregular'),
(11, 'Ramo vertical', 'Forma alargada'),
(12, 'Ramo campestre', 'Estilo de campo'),
(13, 'Ramo elegante', 'Estilo refinado'),
(14, 'Ramo sencillo', 'Diseño ligero'),
(15, 'Ramo grande', 'Tamaño grande'),
(16, 'Ramo pequeño', 'Tamaño reducido'),
(17, 'Ramo de temporada', 'Flores de temporada'),
(18, 'Ramo tropical', 'Estilo tropical'),
(19, 'Ramo vintage', 'Estilo antiguo'),
(20, 'Ramo bohemio', 'Estilo libre'),
(21, 'Ramo pastel', 'Colores suaves'),
(22, 'Ramo contrastante', 'Colores contrastantes'),
(23, 'Ramo artesanal', 'Estilo hecho a mano'),
(24, 'Ramo delicado', 'Diseño delicado'),
(25, 'Ramo sofisticado', 'Estilo sofisticado');

-- --------------------------------------------------------

--
-- Table structure for table `tipos_venta`
--

CREATE TABLE `tipos_venta` (
  `IDTipo_venta` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tipos_venta`
--

INSERT INTO `tipos_venta` (`IDTipo_venta`, `nombre`) VALUES
(1, 'Venta en tienda'),
(2, 'Venta en linea'),
(3, 'Venta por telefono'),
(4, 'Venta por redes sociales'),
(5, 'Venta por WhatsApp'),
(6, 'Venta con entrega a domicilio'),
(7, 'Venta para recoger en tienda'),
(8, 'Venta programada'),
(9, 'Venta de mostrador'),
(10, 'Venta por catalogo'),
(11, 'Venta por pedido especial'),
(12, 'Venta para evento'),
(13, 'Venta para boda'),
(14, 'Venta para cumpleaños'),
(15, 'Venta para aniversario'),
(16, 'Venta empresarial'),
(17, 'Venta para oficina'),
(18, 'Venta para restaurante'),
(19, 'Venta para hotel'),
(20, 'Venta por temporada'),
(21, 'Venta de mayoreo'),
(22, 'Venta de menudeo'),
(23, 'Venta con reservacion'),
(24, 'Venta urgente'),
(25, 'Venta personalizada');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `IDUsuario` int(11) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `contrasenia` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`IDUsuario`, `nombre_usuario`, `contrasenia`) VALUES
(1, 'ariguevara', 'Ari12345'),
(2, 'fernandaoropeza', 'Fer12345'),
(3, 'gemasanchez', 'Gema12345'),
(4, 'angelnavarro', 'Angel12345'),
(5, 'danilaalcantar', 'Dani12345'),
(6, 'camilahernandez', 'Camila12345'),
(7, 'iredygutierrez', 'Iredy12345'),
(8, 'lucyvillareal', 'Lucy12345'),
(9, 'jimenaramos', 'Jimena12345'),
(10, 'molyguevara', 'Moly12345'),
(11, 'lluviaramirez', 'Lluvia12345'),
(12, 'jorgesalvador', 'Jorge12345'),
(13, 'melaniemartinez', 'Melanie12345'),
(14, 'monserratlaferte', 'Monse12345'),
(15, 'luisalvarado', 'Luis12345'),
(16, 'oscargimenez', 'Oscar12345'),
(17, 'gabrielamejorado', 'Gaby12345'),
(18, 'natalialafourcade', 'Natalia12345'),
(19, 'alejandrocastillo', 'Alejandro12345'),
(20, 'kevinvelasquez', 'Kevin12345'),
(21, 'elizabethvazquez', 'Elizabeth12345'),
(22, 'valentinaacosta', 'Valentina12345'),
(23, 'sofiao​rozco', 'Sofia12345'),
(24, 'gerardocortez', 'Gerardo12345'),
(25, 'rocioflores', 'Rocio12345');

-- --------------------------------------------------------

--
-- Table structure for table `valoraciones`
--

CREATE TABLE `valoraciones` (
  `IDValoracion` int(11) NOT NULL,
  `calificacion` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `valoraciones`
--

INSERT INTO `valoraciones` (`IDValoracion`, `calificacion`) VALUES
(1, 5),
(2, 4),
(3, 5),
(4, 3),
(5, 5),
(6, 4),
(7, 2),
(8, 5),
(9, 4),
(10, 5),
(11, 3),
(12, 4),
(13, 5),
(14, 5),
(15, 4),
(16, 3),
(17, 5),
(18, 4),
(19, 2),
(20, 5),
(21, 4),
(22, 5),
(23, 3),
(24, 4),
(25, 5);

-- --------------------------------------------------------

--
-- Table structure for table `ventas`
--

CREATE TABLE `ventas` (
  `IDVenta` int(11) NOT NULL,
  `IDEmpleado` int(11) DEFAULT NULL,
  `IDProducto` int(11) DEFAULT NULL,
  `cantidad_articulo` int(11) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `IVA` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `fecha_venta` date DEFAULT NULL,
  `fecha_cancelacion` date DEFAULT NULL,
  `estado` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ventas`
--

INSERT INTO `ventas` (`IDVenta`, `IDEmpleado`, `IDProducto`, `cantidad_articulo`, `subtotal`, `IVA`, `total`, `fecha_venta`, `fecha_cancelacion`, `estado`) VALUES
(1, 1, 7, 1, 180.00, 28.80, 208.80, '2026-08-21', NULL, 'Completada'),
(2, 2, 8, 2, 240.00, 38.40, 278.40, '2026-08-22', NULL, 'Completada'),
(3, 3, 9, 1, 135.00, 21.60, 156.60, '2026-08-23', NULL, 'Completada'),
(4, 4, 10, 1, 280.00, 44.80, 324.80, '2026-08-24', NULL, 'Completada'),
(5, 5, 11, 2, 220.00, 35.20, 255.20, '2026-08-25', NULL, 'Completada'),
(6, 6, 12, 1, 118.75, 19.00, 137.75, '2026-08-26', NULL, 'Completada'),
(7, 7, 13, 2, 290.00, 46.40, 336.40, '2026-08-27', NULL, 'Completada'),
(8, 8, 14, 1, 139.50, 22.32, 161.82, '2026-08-28', NULL, 'Completada'),
(9, 9, 15, 3, 360.00, 57.60, 417.60, '2026-08-29', NULL, 'Completada'),
(10, 10, 16, 1, 135.00, 21.60, 156.60, '2026-08-30', NULL, 'Completada'),
(11, 11, 17, 2, 130.00, 20.80, 150.80, '2026-08-31', NULL, 'Completada'),
(12, 12, 18, 3, 171.00, 27.36, 198.36, '2026-09-01', NULL, 'Completada'),
(13, 13, 19, 1, 120.00, 19.20, 139.20, '2026-09-02', NULL, 'Completada'),
(14, 14, 20, 1, 225.00, 36.00, 261.00, '2026-09-03', NULL, 'Completada'),
(15, 15, 21, 2, 360.00, 57.60, 417.60, '2026-09-04', NULL, 'Completada'),
(16, 16, 22, 1, 210.00, 33.60, 243.60, '2026-09-05', NULL, 'Completada'),
(17, 17, 23, 2, 180.00, 28.80, 208.80, '2026-09-06', NULL, 'Completada'),
(18, 18, 24, 1, 247.00, 39.52, 286.52, '2026-09-07', NULL, 'Completada'),
(19, 19, 25, 2, 220.00, 35.20, 255.20, '2026-09-08', NULL, 'Completada'),
(20, 20, 7, 2, 324.00, 51.84, 375.84, '2026-09-09', NULL, 'Completada'),
(21, 21, 8, 1, 120.00, 19.20, 139.20, '2026-09-10', NULL, 'Completada'),
(22, 22, 9, 2, 285.00, 45.60, 330.60, '2026-09-11', NULL, 'Completada'),
(23, 23, 13, 1, 145.00, 23.20, 168.20, '2026-09-12', NULL, 'Completada'),
(24, 24, 19, 2, 216.00, 34.56, 250.56, '2026-09-13', NULL, 'Completada'),
(25, 25, 21, 1, 180.00, 28.80, 208.80, '2026-09-14', NULL, 'Completada');

-- --------------------------------------------------------

--
-- Table structure for table `venta_detalle`
--

CREATE TABLE `venta_detalle` (
  `IDVenta_detalle` int(11) NOT NULL,
  `IDVenta` int(11) DEFAULT NULL,
  `IDProducto` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL,
  `descuento` decimal(5,2) DEFAULT NULL,
  `importe` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venta_detalle`
--

INSERT INTO `venta_detalle` (`IDVenta_detalle`, `IDVenta`, `IDProducto`, `cantidad`, `precio_unitario`, `descuento`, `importe`) VALUES
(1, 1, 7, 1, 180.00, 0.00, 180.00),
(2, 2, 8, 2, 120.00, 0.00, 240.00),
(3, 3, 9, 1, 150.00, 10.00, 135.00),
(4, 4, 10, 1, 280.00, 0.00, 280.00),
(5, 5, 11, 2, 110.00, 0.00, 220.00),
(6, 6, 12, 1, 125.00, 5.00, 118.75),
(7, 7, 13, 2, 145.00, 0.00, 290.00),
(8, 8, 14, 1, 155.00, 10.00, 139.50),
(9, 9, 15, 3, 120.00, 0.00, 360.00),
(10, 10, 16, 1, 135.00, 0.00, 135.00),
(11, 11, 17, 2, 65.00, 0.00, 130.00),
(12, 12, 18, 3, 60.00, 5.00, 171.00),
(13, 13, 19, 1, 120.00, 0.00, 120.00),
(14, 14, 20, 1, 250.00, 10.00, 225.00),
(15, 15, 21, 2, 180.00, 0.00, 360.00),
(16, 16, 22, 1, 210.00, 0.00, 210.00),
(17, 17, 23, 2, 90.00, 0.00, 180.00),
(18, 18, 24, 1, 260.00, 5.00, 247.00),
(19, 19, 25, 2, 110.00, 0.00, 220.00),
(20, 20, 7, 2, 180.00, 10.00, 324.00),
(21, 21, 8, 1, 120.00, 0.00, 120.00),
(22, 22, 9, 2, 150.00, 5.00, 285.00),
(23, 23, 13, 1, 145.00, 0.00, 145.00),
(24, 24, 19, 2, 120.00, 10.00, 216.00),
(25, 25, 21, 1, 180.00, 0.00, 180.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`IDCategoria`);

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`IDCliente`),
  ADD KEY `IDUsuario` (`IDUsuario`);

--
-- Indexes for table `colores`
--
ALTER TABLE `colores`
  ADD PRIMARY KEY (`IDColor`);

--
-- Indexes for table `complementos`
--
ALTER TABLE `complementos`
  ADD PRIMARY KEY (`IDComplemento`);

--
-- Indexes for table `direcciones`
--
ALTER TABLE `direcciones`
  ADD PRIMARY KEY (`IDDireccion`);

--
-- Indexes for table `disenios`
--
ALTER TABLE `disenios`
  ADD PRIMARY KEY (`IDDisenio`);

--
-- Indexes for table `divisas`
--
ALTER TABLE `divisas`
  ADD PRIMARY KEY (`IDDivisa`);

--
-- Indexes for table `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`IDEmpleado`);

--
-- Indexes for table `entregas_domicilio`
--
ALTER TABLE `entregas_domicilio`
  ADD PRIMARY KEY (`IDEntrega_domicilio`);

--
-- Indexes for table `envoltorios`
--
ALTER TABLE `envoltorios`
  ADD PRIMARY KEY (`IDEnvoltorio`);

--
-- Indexes for table `flores`
--
ALTER TABLE `flores`
  ADD PRIMARY KEY (`IDFlor`),
  ADD KEY `fk_flores_colores` (`IDColor`);

--
-- Indexes for table `inventario`
--
ALTER TABLE `inventario`
  ADD PRIMARY KEY (`IDInventario`);

--
-- Indexes for table `membresias`
--
ALTER TABLE `membresias`
  ADD PRIMARY KEY (`IDMembresia`);

--
-- Indexes for table `metodos_pago`
--
ALTER TABLE `metodos_pago`
  ADD PRIMARY KEY (`IDMetodo_pago`);

--
-- Indexes for table `ocasiones`
--
ALTER TABLE `ocasiones`
  ADD PRIMARY KEY (`IDOcasion`);

--
-- Indexes for table `personalizaciones`
--
ALTER TABLE `personalizaciones`
  ADD PRIMARY KEY (`IDPersonalizacion`);

--
-- Indexes for table `promociones`
--
ALTER TABLE `promociones`
  ADD PRIMARY KEY (`IDPromocion`);

--
-- Indexes for table `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`IDProveedor`);

--
-- Indexes for table `puestos`
--
ALTER TABLE `puestos`
  ADD PRIMARY KEY (`IDPuesto`);

--
-- Indexes for table `resenias`
--
ALTER TABLE `resenias`
  ADD PRIMARY KEY (`IDResenia`);

--
-- Indexes for table `sucursales`
--
ALTER TABLE `sucursales`
  ADD PRIMARY KEY (`IDSucursal`);

--
-- Indexes for table `temporadas`
--
ALTER TABLE `temporadas`
  ADD PRIMARY KEY (`IDTemporada`);

--
-- Indexes for table `tipos_productos`
--
ALTER TABLE `tipos_productos`
  ADD PRIMARY KEY (`IDTipoProducto`);

--
-- Indexes for table `tipos_ramos`
--
ALTER TABLE `tipos_ramos`
  ADD PRIMARY KEY (`IDTipoRamo`);

--
-- Indexes for table `tipos_venta`
--
ALTER TABLE `tipos_venta`
  ADD PRIMARY KEY (`IDTipo_venta`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`IDUsuario`);

--
-- Indexes for table `valoraciones`
--
ALTER TABLE `valoraciones`
  ADD PRIMARY KEY (`IDValoracion`);

--
-- Indexes for table `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`IDVenta`);

--
-- Indexes for table `venta_detalle`
--
ALTER TABLE `venta_detalle`
  ADD PRIMARY KEY (`IDVenta_detalle`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `IDCategoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `IDCliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `complementos`
--
ALTER TABLE `complementos`
  MODIFY `IDComplemento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `divisas`
--
ALTER TABLE `divisas`
  MODIFY `IDDivisa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `empleados`
--
ALTER TABLE `empleados`
  MODIFY `IDEmpleado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `entregas_domicilio`
--
ALTER TABLE `entregas_domicilio`
  MODIFY `IDEntrega_domicilio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `envoltorios`
--
ALTER TABLE `envoltorios`
  MODIFY `IDEnvoltorio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `flores`
--
ALTER TABLE `flores`
  MODIFY `IDFlor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `inventario`
--
ALTER TABLE `inventario`
  MODIFY `IDInventario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `membresias`
--
ALTER TABLE `membresias`
  MODIFY `IDMembresia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `metodos_pago`
--
ALTER TABLE `metodos_pago`
  MODIFY `IDMetodo_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `ocasiones`
--
ALTER TABLE `ocasiones`
  MODIFY `IDOcasion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `personalizaciones`
--
ALTER TABLE `personalizaciones`
  MODIFY `IDPersonalizacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `promociones`
--
ALTER TABLE `promociones`
  MODIFY `IDPromocion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `IDProveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `puestos`
--
ALTER TABLE `puestos`
  MODIFY `IDPuesto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `resenias`
--
ALTER TABLE `resenias`
  MODIFY `IDResenia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `sucursales`
--
ALTER TABLE `sucursales`
  MODIFY `IDSucursal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `temporadas`
--
ALTER TABLE `temporadas`
  MODIFY `IDTemporada` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `IDUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_ibfk_1` FOREIGN KEY (`IDUsuario`) REFERENCES `usuarios` (`IDUsuario`);

--
-- Constraints for table `flores`
--
ALTER TABLE `flores`
  ADD CONSTRAINT `fk_flores_colores` FOREIGN KEY (`IDColor`) REFERENCES `colores` (`IDColor`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
