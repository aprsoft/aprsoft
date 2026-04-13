-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 23-12-2025 a las 21:48:19
-- Versión del servidor: 9.2.0
-- Versión de PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `tenant_desarrollo`
--

--
-- Volcado de datos para la tabla `details`
--

INSERT INTO `details` (`id`, `nroLinDet`, `document_id`, `service_id`, `stretche_id`, `detailstate_id`, `estado_detalle`, `cantidad`, `valor`, `neto`, `iva`, `total`, `detalle`, `user_id`, `created_at`, `updated_at`) VALUES
(159739, NULL, 59442, 1, NULL, NULL, 'VIGENTE', 1, 4340, 4340, 0, 4340, 'CARGO FIJO', NULL, '2025-12-10 19:25:38', '2025-12-10 19:25:38'),
(159740, NULL, 59442, 12, 2, NULL, 'VIGENTE', 8, 430, 3440, 0, 3440, 'TRAMO 1 (1 a 15 METROS CUBICOS)', NULL, '2025-12-10 19:25:38', '2025-12-10 19:25:38');

--
-- Volcado de datos para la tabla `documents`
--

INSERT INTO `documents` (`id`, `parent_id`, `Referencia`, `CodRef`, `acuses`, `fmaPago`, `TpoTranCompra`, `TpoTranVenta`, `CdgSIISucur`, `expense_id`, `supplier_id`, `RUTSolicita`, `customermeter_id`, `customer_id`, `meter_id`, `reading_id`, `agreement_id`, `documentstate_id`, `documentstatu_id`, `typedocument_id`, `typefolio_id`, `applicationstate_id`, `user_id`, `folio`, `estado_documento`, `condicion_documento`, `exento`, `neto`, `TasaIVA`, `iva`, `total`, `valor_pagar`, `monto_periodo`, `lecturaanterior`, `lecturaactual`, `mes_cobro`, `nota`, `fecha`, `fecha_traspaso`, `previoustypedocument_id`, `fecha_pago`, `numero_orden`, `centro_costo`, `caf_id`, `timbre`, `fecha_resolucion`, `numero_resolucion`, `created_at`, `updated_at`) VALUES
(59442, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 78, 83, 59189, NULL, NULL, NULL, 12, NULL, NULL, NULL, 43638, 'VIGENTE', 'PENDIENTE', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-28', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2014-08-22', 80, '2025-12-10 19:25:38', '2025-12-10 19:25:40');

--
-- Volcado de datos para la tabla `readings`
--

INSERT INTO `readings` (`id`, `meter_id`, `readingstate_id`, `readingstatu_id`, `estado_lectura`, `condicion_lectura`, `validate`, `user_id`, `lectura`, `mes_cobro`, `average`, `fecha`, `created_at`, `updated_at`) VALUES
(59189, 83, NULL, NULL, 'VIGENTE', 'EN PROCESO', 'VALIDADA', NULL, 3005, 'NOVIEMBRE', NULL, '2025-11-28', '2025-12-10 19:25:38', '2025-12-10 19:25:38');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
