-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Servidor: sql103.infinityfree.com
-- Tiempo de generación: 21-10-2025 a las 12:30:06
-- Versión del servidor: 11.4.7-MariaDB
-- Versión de PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `if0_40145952_dentalmarmajo`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`id`, `nombre`) VALUES
(1, 'Odontología general'),
(2, 'Prostodoncia'),
(3, 'Periodoncia'),
(4, 'Ortodoncia'),
(5, 'Endodoncia'),
(6, 'Odontopediatría'),
(7, 'Cirugía');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles_pedidos`
--

CREATE TABLE `detalles_pedidos` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalles_pedidos`
--

INSERT INTO `detalles_pedidos` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 21, 1, '150.00'),
(2, 2, 2, 1, '35.00'),
(3, 3, 60, 1, '60.00'),
(4, 3, 61, 1, '70.00'),
(5, 4, 13, 2, '15.00'),
(6, 5, 1, 1, '1300.00'),
(7, 6, 61, 1, '70.00'),
(8, 6, 62, 1, '50.00'),
(9, 7, 60, 1, '60000.00'),
(10, 7, 61, 1, '70000.00'),
(11, 8, 70, 1, '300000.00'),
(12, 9, 42, 1, '120000.00'),
(13, 10, 71, 1, '220000.00'),
(14, 10, 72, 1, '280000.00'),
(15, 11, 20, 1, '380000.00'),
(16, 12, 61, 1, '70000.00'),
(17, 12, 62, 2, '50000.00'),
(18, 12, 63, 1, '65000.00'),
(19, 12, 71, 1, '220000.00'),
(20, 12, 73, 1, '290000.00'),
(21, 13, 6, 1, '45000.00'),
(22, 13, 5, 1, '18000.00'),
(23, 14, 4, 1, '35000.00'),
(24, 14, 5, 1, '18000.00'),
(25, 15, 61, 1, '70000.00'),
(26, 15, 62, 1, '50000.00'),
(27, 16, 61, 1, '70000.00'),
(28, 16, 62, 1, '50000.00'),
(29, 17, 61, 1, '70000.00'),
(30, 17, 62, 1, '50000.00'),
(31, 18, 61, 1, '70000.00'),
(32, 18, 62, 1, '50000.00'),
(33, 19, 5, 1, '18000.00'),
(34, 19, 6, 1, '45000.00'),
(35, 20, 2, 1, '35000.00'),
(36, 20, 3, 1, '950000.00'),
(37, 21, 4, 1, '35000.00'),
(38, 21, 5, 1, '18000.00'),
(39, 21, 6, 1, '45000.00'),
(40, 22, 60, 1, '60000.00'),
(41, 23, 22, 1, '120000.00'),
(42, 24, 2, 1, '35000.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `metodo_pago`, `total`, `fecha`) VALUES
(1, 1, 'Tarjeta', '150.00', '2025-09-12 08:08:18'),
(2, 1, 'Tarjeta', '35.00', '2025-09-12 08:09:48'),
(3, 2, 'Efectivo', '130.00', '2025-10-02 00:59:14'),
(4, 4, 'Efectivo', '30.00', '2025-10-07 19:55:38'),
(5, 6, 'Efectivo', '1300.00', '2025-10-11 02:07:14'),
(6, 5, 'Tarjeta', '120.00', '2025-10-11 13:09:52'),
(7, 5, 'Transferencia', '130000.00', '2025-10-11 13:27:39'),
(8, 5, 'Tarjeta', '300000.00', '2025-10-11 13:27:58'),
(9, 13, 'Efectivo', '120000.00', '2025-10-14 06:44:41'),
(10, 17, 'Tarjeta', '500000.00', '2025-10-14 14:37:51'),
(11, 13, 'Transferencia', '380000.00', '2025-10-16 13:44:49'),
(12, 13, 'Transferencia', '745000.00', '2025-10-16 19:45:52'),
(13, 18, 'Tarjeta', '63000.00', '2025-10-19 18:10:44'),
(14, 21, 'Tarjeta', '53000.00', '2025-10-20 21:05:00'),
(15, 24, 'Efectivo', '120000.00', '2025-10-20 22:00:21'),
(16, 24, 'Efectivo', '120000.00', '2025-10-20 22:00:22'),
(17, 24, 'Efectivo', '120000.00', '2025-10-20 22:00:26'),
(18, 24, 'Efectivo', '120000.00', '2025-10-20 22:00:32'),
(19, 25, 'Tarjeta', '63000.00', '2025-10-20 22:05:53'),
(20, 26, 'Transferencia', '985000.00', '2025-10-20 22:26:10'),
(21, 27, 'Tarjeta', '98000.00', '2025-10-20 22:33:11'),
(22, 13, 'Efectivo', '60000.00', '2025-10-21 15:24:26'),
(23, 13, 'Efectivo', '120000.00', '2025-10-21 15:53:24'),
(24, 13, 'Transferencia', '35000.00', '2025-10-21 18:24:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,3) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`id`, `categoria_id`, `nombre`, `descripcion`, `precio`, `imagen`, `stock`) VALUES
(1, 1, 'Unidad dental', 'Unidad básica odontológica', '1300.000', 'unidad.jpg', 7),
(2, 1, 'Yeso tipo 3', 'Yeso de alta resistencia para modelos dentales', '35.000', 'yeso_tipo3.jpg', 12),
(3, 1, 'Pieza dental', 'kit de piezas de alta y baja', '950.000', 'pieza.jpg', 8),
(4, 1, 'Yeso tipo 4', 'Yeso dental extra duro para trabajos precisos', '35.000', 'yeso_tipo4.jpg', 8),
(5, 1, 'Agua oxigenada', 'Solución desinfectante', '18.000', 'agua_oxigenada.jpg', 6),
(6, 1, 'Alginato', 'Material de impresión dental de fraguado rápido', '45.000', 'alginato.jpg', 11),
(7, 1, 'Bandeja metálica', 'Bandeja de acero inoxidable para materiales e instrumental', '60.000', 'bandeja_metalica.jpg', 11),
(8, 1, 'Cemento temporal', 'Cemento para restauraciones temporales', '55.000', 'cemento-temporal.jpg', 3),
(9, 1, 'Espejo dental', 'Espejo para inspección oral y procedimientos', '25.000', 'espejo_dental.jpg', 10),
(10, 1, 'Guantes de látex', 'Guantes de protección para procedimientos odontológicos', '35.000', 'guantes_latex.jpg', 10),
(11, 1, 'Instrumental básico', 'Kit de instrumentos dentales esenciales', '120.000', 'instru.jpg', 10),
(12, 1, 'Pieza alta', 'Pieza de alta', '450.000', 'pieza_alta.jpg', 4),
(13, 1, 'Pinzas de algodón', 'Pinzas para manipular algodón o gasas', '15.000', 'pinzas_algodon.jpg', 4),
(14, 1, 'Posicionadores de RX', 'Herramienta para posicionamiento correcto en radiografías', '22.000', 'posicionadores_rx.jpg', 4),
(15, 1, 'Retractor de mejilla', 'Dispositivo para mantener mejilla alejada durante procedimientos', '30.000', 'retractor_mejilla.jpg', 5),
(16, 1, 'Saliva ejector', 'Evacuador de saliva para mantener área seca', '180.000', 'saliva_ejector.jpg', 10),
(17, 1, 'Torundas de algodón', 'Pequeñas torundas de algodón para limpieza y absorción', '120.000', 'torundas_algodon.jpg', 10),
(18, 4, 'Separadores dentales', 'Separadores para preparar los dientes antes de colocar brackets', '45.000', 'separadores_dentales.jpg', 10),
(19, 4, 'Alicate distal', 'Alicate para doblar alambres y ajustar brackets en la zona distal', '85.000', 'alicate_distal.jpg', 4),
(20, 4, 'Arco Niti', 'Arco de aleación Niti para tratamientos de ortodoncia', '380.000', 'arco_niti.jpg', 10),
(21, 4, 'Bracket cerámico', 'Bracket estético de cerámica', '150.000', 'bracket_ceramico.jpg', 8),
(22, 4, 'Bracket Roth', 'Bracket metálico sistema Roth para alineamiento dental', '120.000', 'bracket_roth.jpg', 9),
(23, 4, 'Cemento para brackets', 'Cemento adhesivo para fijar brackets a los dientes', '60.000', 'cemento_brackets.jpg', 3),
(24, 4, 'Tubo molar', 'Tubo para molar usado en tratamientos ortodónticos', '30.000', 'tubo_molar.jpg', 10),
(25, 4, 'Ligadura metálica', 'Ligadura metálica para sujetar alambres en brackets', '15.000', 'ligadura_metalica.jpg', 10),
(26, 4, 'Pinza Mathieu', 'Pinza especializada para colocar ligaduras y alambres', '70.000', 'pinza_mathieu.jpg', 10),
(27, 4, 'Ligaduras elásticas', 'Ligaduras elásticas para sujetar brackets y arcos', '12.000', 'ligaduras_elasticas.jpg', 10),
(28, 7, 'Forcep', 'forcep para la extracción de dientes permanentes o temporales', '150.000', 'alicate_extraccion.jpg', 10),
(29, 7, 'Bandeja de cirugía', 'Bandeja metálica para colocar instrumentos quirúrgicos', '120.000', 'bandeja_cirugia.jpg', 8),
(30, 7, 'Mango de Bisturí', 'Bisturí quirúrgico con hoja desechable', '50.000', 'bisturi.jpg', 10),
(31, 7, 'Fresas quirúrgicas', 'Fresas de alta velocidad para procedimientos quirúrgicos dentales', '200.000', 'fresas_quirurgicas.jpg', 5),
(32, 7, 'Cánula', 'Cánula para irrigación y aspiración en cirugías dentales', '45.000', 'canula.jpg', 10),
(33, 7, 'Cureta de lucas', 'Cureta para limpieza y raspado de tejidos', '60.000', 'cureta_quirurgica.jpg', 10),
(34, 7, 'Elevador apical', 'Instrumento para elevar raíces o fragmentos dentales', '90.000', 'elevador_apical.jpg', 10),
(35, 7, 'Elevador periostico', 'Elevador para separar el periostio del hueso', '75.000', 'elevador_periostico.jpg', 10),
(36, 7, 'Separador de mejilla', 'Separador para mantener abierta la zona quirúrgica', '30.000', 'separador_mejilla.jpg', 10),
(37, 7, 'Set quirúrgico', 'Set completo de instrumentos básicos para cirugía dental', '400.000', 'set_quirurgico.jpg', 10),
(38, 6, 'Anestesia pediátrica', 'Anestesia local especial para niños', '95.000', 'anestesia-pediatrica.jpg', 10),
(39, 6, 'Barniz fluorado', 'Barniz dental para prevención de caries en niños', '75.000', 'barniz-fluorado.jpg', 5),
(40, 6, 'Cepillos infantiles', 'Cepillos de dientes diseñados para niños', '20.000', 'cepillos-infantiles.jpg', 14),
(41, 6, 'Sellos para niños', 'Sellos para entretener durante la consulta', '15.000', 'juguetes-ninos.jpg', 17),
(42, 6, 'Kit pulpotomía', 'Kit para tratamientos de pulpotomía en dientes temporales', '120.000', 'kit-pulpotomia.jpg', 3),
(43, 6, 'Matrices pediatricas', 'Matrices para restauraciones en dientes de niños', '25.000', 'matrices-pediatricas.jpg', 7),
(44, 6, 'Pastas infantiles', 'Pasta dental para niños con sabor agradable', '18.000', 'pastas-infantiles.jpg', 14),
(45, 6, 'Sellantes de fisuras', 'Material para sellado de fisuras y prevención de caries', '55.000', 'sellantes-fisuras.jpg', 21),
(46, 6, 'Cepillo interproximal', 'Cepillo pequeño para limpiar entre dientes', '22.000', 'cepillo_interproximal.jpg', 7),
(47, 5, 'Cemento endodóntico', 'Cemento para sellado de conductos radiculares', '60.000', 'cemento_endo.jpg', 5),
(48, 5, 'Guta-percha', 'Conos de guta-percha para obturación de conductos', '80.000', 'guta_percha.jpg', 12),
(49, 5, 'Hipoclorito', 'Solución de hipoclorito de sodio para irrigación endodóntica', '40.000', 'hipoclorito.jpg', 6),
(50, 5, 'Jeringa clorhexidina', 'Jeringa con solución de clorhexidina para irrigación', '35.000', 'jeringa_clorhexidina.jpg', 3),
(51, 5, 'Jeringa irrigación', 'Jeringa para irrigar conductos durante el tratamiento', '25.000', 'jeringa_irrigacion.jpg', 10),
(52, 5, 'Taper Gutta', 'Instrumento Taper para conformación de conductos radiculares', '70.000', 'taper_gutta.jpg', 13),
(53, 5, 'Kit Endodoncia', 'Kit completo de instrumentos para endodoncia', '250.000', 'kitendo.jpg', 19),
(54, 5, 'Limas H', 'Limas manuales tipo H para limpieza de conductos', '50.000', 'limas_h.jpg', 8),
(55, 5, 'Limas K', 'Limas manuales tipo K para endodoncia', '50.000', 'limas_k.jpg', 10),
(56, 5, 'Localizador apical', 'Dispositivo electrónico para localizar ápices dentales', '250.000', 'localizador_apical.jpg', 3),
(57, 5, 'Papel absorbente', 'Papeles para secado y limpieza de conductos', '45.000', 'papel_absorbente.jpg', 13),
(58, 2, 'Dientes acrílicos', 'Juego de dientes acrílicos para prótesis dentales', '90.000', 'dientes_acrilicos.jpg', 3),
(59, 2, 'Resina autopolimerizable', 'Resina que se endurece sin calor para restauraciones', '75.000', 'resina_autopolimerizable.jpg', 10),
(60, 2, 'Resina fluida', 'Resina líquida para trabajos dentales precisos', '60.000', 'resina-fluida.jpg', 7),
(61, 2, 'Resinas', 'Resinas dentales versátiles para distintas aplicaciones', '70.000', 'resinas.jpg', 2),
(62, 2, 'Base de cera', 'Cera para modelado y base de prótesis dentales', '50.000', 'base_cera.jpg', 3),
(63, 2, 'Cemento de zinc', 'Cemento para fijación de coronas y prótesis', '65.000', 'cemento_zinc.jpg', 9),
(64, 2, 'Acrílico termopolimerizable', 'Acrílico que endurece con calor para prótesis', '120.000', 'acrilico_termopolimerizable.jpg', 11),
(65, 2, 'Articulador', 'Dispositivo para simular movimientos mandibulares', '918.000', 'articulador.jpg', 5),
(66, 2, 'Cera base', 'Cera de color rosa para modelado de prótesis', '45.000', 'cera_rosa.jpg', 10),
(67, 2, 'Separador de yeso', 'Separador para moldes de yeso en laboratorio dental', '30.000', 'separador_yeso.jpg', 10),
(68, 3, 'Sonda Periodontal', 'Sonda para medición de bolsas periodontales', '250.000', 'sonda_periodontal.jpg', 10),
(69, 3, 'Sonda Nabers', 'Sonda especializada para furcaciones', '270.000', 'sonda_nabers.jpg', 16),
(70, 3, 'Curetas Universales', 'Instrumento para raspado y alisado radicular', '300.000', 'curetas_universales.jpg', 4),
(71, 3, 'Escarificador', 'Instrumento para eliminación de sarro', '220.000', 'escarificador.jpg', 11),
(72, 3, 'Cureta Gracey 1/2', 'Cureta periodontal para dientes anteriores', '280.000', 'gracey_1_2.jpg', 6),
(73, 3, 'Cureta Gracey 11/12', 'Cureta para dientes posteriores', '290.000', 'gracey_11_12.jpg', 3),
(74, 3, 'Cureta Gracey 13/14', 'Cureta para premolares y molares', '290.000', 'gracey_13_14.jpg', 12),
(75, 3, 'Puntas Ultrasónicas', 'Puntas para limpieza con scaler', '350.000', 'puntas_ultrasonicas.jpg', 13);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `correo_electronico` varchar(255) NOT NULL,
  `nombre_completo` varchar(255) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `token_recuperacion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `correo_electronico`, `nombre_completo`, `contrasena`, `token_recuperacion`) VALUES
(1, 'nel_rondon@gmail.com', 'nel rondon', '$2y$10$xPk0/mfyhyxUNEbv9sdLTuNmEccqK4nV8GAbI/GpFesOjnfwl9oRy', NULL),
(2, 'sofi21@gmail.com', 'sofia lara', '$2y$10$nBBiQ51yPtIuGX67AR7wvOrrylyXDcIwTNBvzclNmO2kYdNU2I1ay', NULL),
(3, 'admin@example.com', 'prueba postman', '$2y$10$U1GqyHn1z5BNPPyQb2/GzO10691gugFOZN7sZxeEjlH/QQLzwSkNK', NULL),
(4, 'oscar03@gmail.com', 'oscar morales', '$2y$10$2gH1gu6fgdjVBW0wF/8vpea2mk7Cu./6ChlaRCshEDVeZEhpZLAMC', NULL),
(5, 'Caso_de_prueba_001@gmail.com', 'Caso de prueba 001', '$2y$10$MzL.AyXJgh6mqR3SwnlL6ODzTUijNtp95Ni/kBSVvDcuo.VNggLMS', NULL),
(6, 'lau08@gmail.com', 'laura perdomo', '$2y$10$UMpAsL9zHylgEKa4z/u42u1hn6cFdpPh0vXA4l4VAy94LrwCzB.Wy', NULL),
(7, 'orca06@gmail.com', 'jose duran', '$2y$10$/6OXRXXyNf/CgQUF5q3uVu4UajlzvzUOJ5NhZ0JMK.r6yvN8qcJIq', NULL),
(8, 'valen08@gmail.com', 'valentina rondon', '$2y$10$3zTnVga7GMmPBFvFggYuR.fRCx7Yv7w4EhiEECADpbifyGYF4buvq', NULL),
(10, 'jero1212@gmail.com', 'jeronimo maldonado', '$2y$10$6BBRq.Hnswg5bCTdLbYHVOkW0sRgez54EZ.8o5mmCgEEVZO6F1N8S', NULL),
(12, 'jero1211@gmail.com', 'jeronimo maldonado', '$2y$10$9UT4I3Nq2FSNTMCt0KMs4uwfqRNCc6P9d6FaEZBfKDmBvI9J9HtCS', NULL),
(13, 'jcarmona9323@gmail.com', 'jessica carmona', '$2y$10$VcHfgFqAUAzVwaXg2nvbSOGj2Kr5s5x2KM4DUetDlbUSOjvQOLksa', NULL),
(14, 'majo0626@gmail.com', 'maria jose merchan', '$2y$10$CySXkyaJfwiYNyib2qY4/Opo/AUhrWfuOB/Lzehye1mtlCrE.64sy', NULL),
(15, 'diana04@gmail.com', 'diana duran', '$2y$10$A2nllXY4LoXwYgaBlfFc.uZT4zhGgwT/igSBenz3vB8dVeyIBhCna', NULL),
(16, 'kalosaba@hotmail.com', 'karen sanchez', '$2y$10$V5wkLFFvEW8gayfRQJVcDeaLqvJU194vyhsHbQrN6bPBkFJRPRV7C', 'e114e1519b150b042930a0f284abb40b'),
(17, 'neli@hotmail.com', 'nel rondon', '$2y$10$jZo3BH/nYGQruht70x0UWeCgBOSTmuUdjUSC727MwGOAO0Sa59Dqq', NULL),
(18, 'historia1@gmail.com', 'historia usuario1', '$2y$10$THWNmPo/QKI7BzwZbn8UluBJb.93IWFIFtuUHyvc84SH8/RirU7qS', NULL),
(21, 'vane05@gmail.com', 'valeria castro', '$2y$10$k8FfkzVXsePT15ei640xX.YGNvohjAQzvy927LKX1bKHlHZull9xG', NULL),
(24, 'romero05@gmail.com', 'gloria romero', '$2y$10$0Etr7BtuKrBOEMM4.hOuZeyV6FmOwsbNfn/WQksaXFMOPc9jynfkS', NULL),
(25, 'glo01@gmail.com', 'gloria romero', '$2y$10$3DHUMy4yVoSlIrq4jr0ueetZCbFF1A4fQmad1LtFrEO6zMWz78Jgi', NULL),
(26, 'gloromero04@gmail.com', 'gloria romero', '$2y$10$byQJ6YvcGB48SMuHPKEiVOrAbv/n9xwovZ.QC503k6zH06iHfkD0m', NULL),
(27, 'romeroglo1012@gmail.com', 'gloria romero', '$2y$10$b8F1HUfxnZukEhcFZAgNWuMMPGd3eVXdSRlsbbC44wOzrdJa6tdgS', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_id` (`pedido_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo_electronico` (`correo_electronico`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  ADD CONSTRAINT `detalles_pedidos_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`),
  ADD CONSTRAINT `detalles_pedidos_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `producto` (`id`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`);

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `producto_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
