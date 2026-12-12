-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-12-2026 a las 17:39:51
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
-- Base de datos: `sistrst_dorado`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `boletas`
--

CREATE TABLE `boletas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `serie` varchar(255) NOT NULL DEFAULT 'B001',
  `numero` varchar(255) NOT NULL,
  `fecha` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `boletas`
--

INSERT INTO `boletas` (`id`, `venta_id`, `serie`, `numero`, `fecha`, `created_at`, `updated_at`) VALUES
(1, 1, 'B001', '000001', '2026-11-17 19:30:16', '2026-11-18 00:30:16', '2026-11-18 00:30:16'),
(2, 2, 'B001', '000002', '2026-11-17 15:16:08', '2026-11-17 20:16:08', '2026-11-17 20:16:08'),
(3, 3, 'B001', '000003', '2026-11-17 15:16:49', '2026-11-17 20:16:49', '2026-11-17 20:16:49'),
(4, 4, 'B001', '000004', '2026-11-17 15:17:19', '2026-11-17 20:17:19', '2026-11-17 20:17:19'),
(5, 5, 'B001', '000005', '2026-11-17 15:17:32', '2026-11-17 20:17:32', '2026-11-17 20:17:32'),
(6, 6, 'B001', '000006', '2026-11-17 15:17:40', '2026-11-17 20:17:40', '2026-11-17 20:17:40'),
(7, 7, 'B001', '000007', '2026-11-17 15:18:25', '2026-11-17 20:18:25', '2026-11-17 20:18:25'),
(8, 8, 'B001', '000008', '2026-11-20 11:12:34', '2026-11-20 16:12:34', '2026-11-20 16:12:34'),
(9, 9, 'B001', '000009', '2026-11-20 11:13:54', '2026-11-20 16:13:54', '2026-11-20 16:13:54'),
(10, 10, 'B001', '000010', '2026-11-23 12:03:00', '2026-11-23 17:03:00', '2026-11-23 17:03:00'),
(11, 11, 'B001', '000011', '2026-11-23 12:14:53', '2026-11-23 17:14:53', '2026-11-23 17:14:53'),
(12, 12, 'B001', '000012', '2026-12-07 12:39:26', '2026-12-07 17:39:26', '2026-12-07 17:39:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Platos Típicos de Espinar y Cusco', 'Especialidades culinarias tradicionales de la provincia de Espinar y la región Cusco.', '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(2, 'Platos a la Carta', 'Carnes, guisos, mondongo', '2026-11-18 00:15:51', '2026-11-18 00:24:04'),
(3, 'Entradas y Sopas', 'Caldos reconfortantes, cremas y aperitivos andinos.', '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(4, 'Bebidas y Refrescos', 'Refrescos naturales, infusiones calientes, gaseosas y cervezas.', '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(5, 'Postres y Dulces', 'Dulces tradicionales y postres caseros de la casa.', '2026-11-18 00:15:51', '2026-11-18 00:15:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedidos`
--

CREATE TABLE `detalle_pedidos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pedido_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `notas` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_pedidos`
--

INSERT INTO `detalle_pedidos` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio`, `subtotal`, `notas`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 38.00, 38.00, NULL, '2026-11-18 00:28:53', '2026-11-18 00:28:53'),
(2, 1, 7, 1, 29.00, 29.00, NULL, '2026-11-18 00:28:53', '2026-11-18 00:28:53'),
(3, 1, 8, 1, 18.00, 18.00, NULL, '2026-11-18 00:28:53', '2026-11-18 00:28:53'),
(4, 1, 11, 1, 12.00, 12.00, NULL, '2026-11-18 00:28:53', '2026-11-18 00:28:53'),
(5, 1, 16, 1, 10.00, 10.00, NULL, '2026-11-18 00:28:53', '2026-11-18 00:28:53'),
(6, 2, 1, 4, 38.00, 152.00, NULL, '2026-11-18 00:33:23', '2026-11-18 00:33:23'),
(7, 2, 7, 2, 29.00, 58.00, NULL, '2026-11-18 00:33:23', '2026-11-18 00:33:23'),
(8, 2, 12, 2, 5.00, 10.00, NULL, '2026-11-18 00:33:23', '2026-11-18 00:33:23'),
(9, 2, 15, 2, 8.00, 16.00, NULL, '2026-11-18 00:33:23', '2026-11-18 00:33:23'),
(13, 4, 1, 1, 38.00, 38.00, NULL, '2026-11-20 15:51:49', '2026-11-20 15:51:49'),
(14, 4, 2, 1, 28.00, 28.00, NULL, '2026-11-20 15:51:49', '2026-11-20 15:51:49'),
(15, 5, 1, 1, 38.00, 38.00, NULL, '2026-11-20 16:13:18', '2026-11-20 16:13:18'),
(16, 5, 16, 1, 10.00, 10.00, NULL, '2026-11-20 16:13:18', '2026-11-20 16:13:18'),
(17, 6, 11, 1, 12.00, 12.00, NULL, '2026-11-20 17:01:40', '2026-11-20 17:01:40'),
(18, 6, 16, 1, 10.00, 10.00, NULL, '2026-11-20 17:01:40', '2026-11-20 17:01:40'),
(19, 7, 1, 1, 38.00, 38.00, NULL, '2026-11-23 16:58:55', '2026-11-23 16:58:55'),
(20, 7, 2, 1, 28.00, 28.00, NULL, '2026-11-23 16:58:55', '2026-11-23 16:58:55'),
(21, 8, 11, 1, 12.00, 12.00, NULL, '2026-11-23 17:13:56', '2026-11-23 17:13:56'),
(22, 9, 2, 2, 28.00, 56.00, NULL, '2026-12-07 17:37:56', '2026-12-07 17:37:56'),
(23, 9, 16, 2, 10.00, 20.00, NULL, '2026-12-07 17:37:56', '2026-12-07 17:37:56'),
(24, 10, 16, 2, 10.00, 20.00, NULL, '2026-12-07 17:42:18', '2026-12-07 17:42:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id`, `venta_id`, `producto_id`, `cantidad`, `precio`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 38.00, 38.00, '2026-11-18 00:30:16', '2026-11-18 00:30:16'),
(2, 1, 7, 1, 29.00, 29.00, '2026-11-18 00:30:16', '2026-11-18 00:30:16'),
(3, 1, 8, 1, 18.00, 18.00, '2026-11-18 00:30:16', '2026-11-18 00:30:16'),
(4, 1, 11, 1, 12.00, 12.00, '2026-11-18 00:30:16', '2026-11-18 00:30:16'),
(5, 1, 16, 1, 10.00, 10.00, '2026-11-18 00:30:16', '2026-11-18 00:30:16'),
(6, 2, 1, 1, 38.00, 38.00, '2026-11-17 20:16:08', '2026-11-17 20:16:08'),
(7, 2, 14, 2, 10.00, 20.00, '2026-11-17 20:16:08', '2026-11-17 20:16:08'),
(8, 2, 16, 1, 10.00, 10.00, '2026-11-17 20:16:08', '2026-11-17 20:16:08'),
(9, 3, 1, 1, 38.00, 38.00, '2026-11-17 20:16:49', '2026-11-17 20:16:49'),
(10, 3, 14, 2, 10.00, 20.00, '2026-11-17 20:16:49', '2026-11-17 20:16:49'),
(11, 3, 16, 1, 10.00, 10.00, '2026-11-17 20:16:49', '2026-11-17 20:16:49'),
(12, 4, 1, 1, 38.00, 38.00, '2026-11-17 20:17:19', '2026-11-17 20:17:19'),
(13, 4, 14, 2, 10.00, 20.00, '2026-11-17 20:17:19', '2026-11-17 20:17:19'),
(14, 4, 16, 1, 10.00, 10.00, '2026-11-17 20:17:19', '2026-11-17 20:17:19'),
(15, 5, 1, 1, 38.00, 38.00, '2026-11-17 20:17:32', '2026-11-17 20:17:32'),
(16, 5, 14, 2, 10.00, 20.00, '2026-11-17 20:17:32', '2026-11-17 20:17:32'),
(17, 5, 16, 1, 10.00, 10.00, '2026-11-17 20:17:32', '2026-11-17 20:17:32'),
(18, 6, 1, 4, 38.00, 152.00, '2026-11-17 20:17:40', '2026-11-17 20:17:40'),
(19, 6, 7, 2, 29.00, 58.00, '2026-11-17 20:17:40', '2026-11-17 20:17:40'),
(20, 6, 12, 2, 5.00, 10.00, '2026-11-17 20:17:40', '2026-11-17 20:17:40'),
(21, 6, 15, 2, 8.00, 16.00, '2026-11-17 20:17:40', '2026-11-17 20:17:40'),
(22, 7, 1, 4, 38.00, 152.00, '2026-11-17 20:18:25', '2026-11-17 20:18:25'),
(23, 7, 7, 2, 29.00, 58.00, '2026-11-17 20:18:25', '2026-11-17 20:18:25'),
(24, 7, 12, 2, 5.00, 10.00, '2026-11-17 20:18:25', '2026-11-17 20:18:25'),
(25, 7, 15, 2, 8.00, 16.00, '2026-11-17 20:18:25', '2026-11-17 20:18:25'),
(26, 8, 1, 1, 38.00, 38.00, '2026-11-20 16:12:34', '2026-11-20 16:12:34'),
(27, 8, 2, 1, 28.00, 28.00, '2026-11-20 16:12:34', '2026-11-20 16:12:34'),
(28, 9, 1, 1, 38.00, 38.00, '2026-11-20 16:13:54', '2026-11-20 16:13:54'),
(29, 9, 16, 1, 10.00, 10.00, '2026-11-20 16:13:54', '2026-11-20 16:13:54'),
(30, 10, 1, 1, 38.00, 38.00, '2026-11-23 17:03:00', '2026-11-23 17:03:00'),
(31, 10, 2, 1, 28.00, 28.00, '2026-11-23 17:03:00', '2026-11-23 17:03:00'),
(32, 11, 11, 1, 12.00, 12.00, '2026-11-23 17:14:53', '2026-11-23 17:14:53'),
(33, 12, 11, 1, 12.00, 12.00, '2026-12-07 17:39:26', '2026-12-07 17:39:26'),
(34, 12, 16, 1, 10.00, 10.00, '2026-12-07 17:39:26', '2026-12-07 17:39:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `insumos`
--

CREATE TABLE `insumos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `unidad` varchar(255) NOT NULL,
  `stock` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock_minimo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `insumos`
--

INSERT INTO `insumos` (`id`, `nombre`, `unidad`, `stock`, `stock_minimo`, `created_at`, `updated_at`) VALUES
(1, 'Papa nativa de Espinar (Huayro / Canchán)', 'Kg', 150.00, 30.00, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(2, 'Carne de cordero de altura (Espinar)', 'Kg', 45.00, 15.00, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(3, 'Trucha fresca eviscerada (Criadero)', 'Kg', 35.00, 10.00, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(4, 'Cuy fresco beneficiado', 'Unidad', 25.00, 8.00, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(5, 'Maíz morado andino seco', 'Kg', 20.00, 5.00, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(6, 'Queso andino pasteurizado de Espinar', 'Kg', 18.00, 5.00, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(7, 'Aceite vegetal comestible', 'Litros', 20.00, 12.00, '2026-11-18 00:15:51', '2026-12-11 15:05:28'),
(8, 'Cebolla roja regional', 'Kg', 40.00, 10.00, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(9, 'Tomate fresco', 'Kg', 30.00, 8.00, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(10, 'Arroz extra superior', 'Kg', 100.00, 25.00, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(11, 'Ají amarillo fresco', 'Kg', 10.00, 8.00, '2026-11-18 00:15:51', '2026-11-17 20:21:55'),
(12, 'Hojas de coca seleccionadas en libra', 'Kg', 6.00, 5.00, '2026-11-18 00:15:51', '2026-11-17 20:23:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mesas`
--

CREATE TABLE `mesas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `numero` varchar(255) NOT NULL,
  `capacidad` int(11) NOT NULL DEFAULT 4,
  `estado` enum('Disponible','Ocupada','Mantenimiento','Limpieza') NOT NULL DEFAULT 'Disponible',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mesas`
--

INSERT INTO `mesas` (`id`, `numero`, `capacidad`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Mesa 1', 4, 'Disponible', '2026-11-18 00:15:51', '2026-12-07 17:40:13'),
(2, 'Mesa 2', 4, 'Ocupada', '2026-11-18 00:15:51', '2026-12-07 17:42:18'),
(3, 'Mesa 3', 2, 'Disponible', '2026-11-18 00:15:51', '2026-12-07 17:40:17'),
(4, 'Mesa 4', 2, 'Disponible', '2026-11-18 00:15:51', '2026-12-07 17:40:16'),
(5, 'Mesa 5', 6, 'Ocupada', '2026-11-18 00:15:51', '2026-12-07 17:37:56'),
(6, 'Mesa 6', 6, 'Disponible', '2026-11-18 00:15:51', '2026-11-20 16:12:57'),
(7, 'Mesa 7', 8, 'Disponible', '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(8, 'Mesa 8', 8, 'Disponible', '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(9, 'Mesa 9', 4, 'Disponible', '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(10, 'Mesa 10', 4, 'Disponible', '2026-11-18 00:15:51', '2026-11-18 00:15:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_01_01_000010_create_sistema_restaurante_tables', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `novedades_limpieza`
--

CREATE TABLE `novedades_limpieza` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `mesa_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipo` varchar(255) NOT NULL DEFAULT 'Limpieza de mesa',
  `descripcion` text NOT NULL,
  `resuelto` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `novedades_limpieza`
--

INSERT INTO `novedades_limpieza` (`id`, `user_id`, `mesa_id`, `tipo`, `descripcion`, `resuelto`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 'Reposición de Vajilla y Cubertería', 'vajilla rota', 0, '2026-11-18 00:31:46', '2026-11-18 00:31:46'),
(2, 1, 1, 'Desinfección de mesa', 'La Mesa 1 ha sido desinfectada, acondicionada y habilitada para nuevos comensales.', 1, '2026-11-18 00:31:51', '2026-11-18 00:31:51'),
(3, 1, 3, 'Desinfección de mesa', 'La Mesa 3 ha sido desinfectada, acondicionada y habilitada para nuevos comensales.', 1, '2026-11-20 16:12:51', '2026-11-20 16:12:51'),
(4, 1, 4, 'Desinfección de mesa', 'La Mesa 4 ha sido desinfectada, acondicionada y habilitada para nuevos comensales.', 1, '2026-11-20 16:12:54', '2026-11-20 16:12:54'),
(5, 1, 6, 'Desinfección de mesa', 'La Mesa 6 ha sido desinfectada, acondicionada y habilitada para nuevos comensales.', 1, '2026-11-20 16:12:57', '2026-11-20 16:12:57'),
(6, 1, 1, 'Desinfección de mesa', 'La Mesa 1 ha sido desinfectada, acondicionada y habilitada para nuevos comensales.', 1, '2026-12-07 17:40:13', '2026-12-07 17:40:13'),
(7, 1, 2, 'Desinfección de mesa', 'La Mesa 2 ha sido desinfectada, acondicionada y habilitada para nuevos comensales.', 1, '2026-12-07 17:40:15', '2026-12-07 17:40:15'),
(8, 1, 4, 'Desinfección de mesa', 'La Mesa 4 ha sido desinfectada, acondicionada y habilitada para nuevos comensales.', 1, '2026-12-07 17:40:16', '2026-12-07 17:40:16'),
(9, 1, 3, 'Desinfección de mesa', 'La Mesa 3 ha sido desinfectada, acondicionada y habilitada para nuevos comensales.', 1, '2026-12-07 17:40:17', '2026-12-07 17:40:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `mesa_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipo` enum('Salón','Llevar','Delivery') NOT NULL DEFAULT 'Salón',
  `estado` enum('Pendiente','En preparación','Listo','Entregado','Cobrado','Cancelado') NOT NULL DEFAULT 'Pendiente',
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `user_id`, `mesa_id`, `tipo`, `estado`, `total`, `observaciones`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Salón', 'Cobrado', 107.00, NULL, '2026-11-18 00:28:53', '2026-11-18 00:30:16'),
(2, 3, 6, 'Salón', 'Cobrado', 236.00, 'sin platano el churrasco', '2026-11-18 00:33:23', '2026-11-17 20:17:40'),
(4, 1, 4, 'Salón', 'Cobrado', 66.00, NULL, '2026-11-20 15:51:49', '2026-11-20 16:12:34'),
(5, 1, 1, 'Salón', 'Cobrado', 48.00, NULL, '2026-11-20 16:13:18', '2026-11-20 16:13:54'),
(6, 1, 4, 'Salón', 'Cobrado', 22.00, NULL, '2026-11-20 17:01:40', '2026-12-07 17:39:26'),
(7, 3, 2, 'Salón', 'Cobrado', 66.00, NULL, '2026-11-23 16:58:55', '2026-11-23 17:03:00'),
(8, 1, 3, 'Salón', 'Cobrado', 12.00, NULL, '2026-11-23 17:13:56', '2026-11-23 17:14:53'),
(9, 1, 5, 'Salón', 'Entregado', 76.00, NULL, '2026-12-07 17:37:55', '2026-12-07 17:38:45'),
(10, 3, 2, 'Salón', 'Pendiente', 20.00, 'con ikel de por aca', '2026-12-07 17:42:18', '2026-12-07 17:42:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `categoria_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `categoria_id`, `nombre`, `precio`, `stock`, `created_at`, `updated_at`) VALUES
(1, 1, 'Cuy Chactado con Papas Nativas y Ensalada', 38.00, 40, '2026-11-18 00:15:51', '2026-12-11 15:05:11'),
(2, 1, 'Trucha Frita Especial del Río Apurímac', 28.00, 23, '2026-11-18 00:15:51', '2026-11-23 17:03:00'),
(3, 1, 'Caldo de Cordero Espinarense Tradicional', 22.00, 30, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(4, 1, 'Chicharrón Cusqueño con Mote y Hierbabuena', 32.00, 20, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(5, 2, 'Lomo Saltado Criollo con Papas Fritas y Arroz', 30.00, 25, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(6, 2, 'Arroz con Pato a la Chiclayana con Huancaína', 34.00, 15, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(7, 2, 'Churrasco a lo Pobre con Plátano y Huevo', 29.00, 15, '2026-11-18 00:15:51', '2026-11-17 20:18:25'),
(8, 3, 'Sopa Criolla de la Casa con Carne y Huevo', 18.00, 19, '2026-11-18 00:15:51', '2026-11-18 00:30:16'),
(9, 3, 'Porción de Tequeños con Crema Huancaína (8 un.)', 16.00, 30, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(10, 3, 'Solterito de Queso Andino y Habas', 15.00, 25, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(11, 4, 'Chicha Morada Especial (Jarra 1 Litro)', 12.00, 37, '2026-11-18 00:15:51', '2026-12-07 17:39:26'),
(12, 4, 'Mate de Coca Andino Caliente', 5.00, 46, '2026-11-18 00:15:51', '2026-11-17 20:18:25'),
(13, 4, 'Gaseosa Inca Kola 500ml', 6.00, 60, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(14, 4, 'Cerveza Cusqueña Trigo 330ml', 10.00, 37, '2026-11-18 00:15:51', '2026-11-17 20:17:32'),
(15, 5, 'Mazamorra Morada con Arroz con Leche', 8.00, 16, '2026-11-18 00:15:51', '2026-11-17 20:18:25'),
(16, 5, 'Queso Andino Frito con Miel de Altura', 10.00, 8, '2026-11-18 00:15:51', '2026-12-07 17:39:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'Acceso total: gestión de usuarios, roles, catálogo, inventario, pedidos, ventas y reportes ejecutivos.', '2026-11-18 00:15:50', '2026-11-18 00:15:50'),
(2, 'Cajero', 'Registro de ventas, consulta de ventas, cobro de pedidos, emisión de boletas y reportes de caja.', '2026-11-18 00:15:50', '2026-11-18 00:15:50'),
(3, 'Mozo', 'Atención al comensal en salón, registro de pedidos por mesa y seguimiento de estados.', '2026-11-18 00:15:50', '2026-11-18 00:15:50'),
(4, 'Cocina', 'Visualización de comandas en tiempo real y actualización del ciclo de preparación de pedidos.', '2026-11-18 00:15:50', '2026-11-18 00:15:50'),
(5, 'Limpieza', 'Control de higiene, desinfección de mesas y registro de incidencias del área operativa.', '2026-11-18 00:15:50', '2026-11-18 00:15:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('7wg6N23cJgzleQv3gogq8zFAUlzMtJdPfG8jW9E2', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZW1Kd3hzVzJlSDNxZVdEQ2t1RVBaRVlLSGFqSlNiRDRpZDNrVE51OCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMzhlNDU1YTBmODI4NDNlODNmY2MxNzIzNDQyMmNmMTkyNjhmZGZlZTQ3MDExNTdkNzU1YmFlOWFkZWNmNDBjNiI7fQ==', 1797001543),
('GxEfcP0iT0WO36W7T9qBXvOGKljX5eHjtCf7aK6s', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiazdFZTdBcDlUek84Nkl3cm8wcDh1dHdPaWFJQkNlenBrUDFKMnd6VCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjE6e2k6MDtzOjc6InN1Y2Nlc3MiO31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjM4ZTQ1NWEwZjgyODQzZTgzZmNjMTcyMzQ0MjJjZjE5MjY4ZmRmZWU0NzAxMTU3ZDc1NWJhZTlhZGVjZjQwYzYiO3M6Nzoic3VjY2VzcyI7czo5NToiwqFCaWVudmVuaWRvKGEpIENhcmxvcyBNZW5kb3phIChBZG1pbmlzdHJhZG9yIEdlbmVyYWwpISBIYSBpbmljaWFkbyBzZXNpw7NuIGNvbW8gQWRtaW5pc3RyYWRvci4iO30=', 1796911226),
('oUH7ONs40i6Pk64DK78eZNkmAY4izl7V9nqzW1Xu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.150.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaTc3TnRVc0dhNkM3dzlpNjBoR3ZvQlVtVUx2NmdiMk5ZMFN3bkVJZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797001468),
('X683xGkUXJspPqTa08o40o2Qy5p7D9MyjFIG9APL', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ04zNGdRYmtqZ2tmekNheTNQUEp1dlZyS2MzTHNrN0RINWl5Z1ZmSSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c3VhcmlvcyI7czo1OiJyb3V0ZSI7czoxNDoidXN1YXJpb3MuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiIzOGU0NTVhMGY4Mjg0M2U4M2ZjYzE3MjM0NDIyY2YxOTI2OGZkZmVlNDcwMTE1N2Q3NTViYWU5YWRlY2Y0MGM2Ijt9', 1796911541);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rol_id` bigint(20) UNSIGNED NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `rol_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Carlos Mendoza (Administrador General)', 'admin@eldorado.com', NULL, '$2y$12$I9TPhnhUyzWa7sBs/k3kD.LLryJn42yrwQ2U7PzxbQZKZm.lBcvfW', 1, NULL, '2026-11-18 00:15:51', '2026-11-18 00:15:51'),
(2, 'Rosa Quispe (Cajera Principal)', 'cajero@eldorado.com', NULL, '$2y$12$lm.y7LANb5rDZT5Fm6AOpuArYe28099jMHbwa.Yo0WELDFR5kRzKa', 2, NULL, '2026-11-18 00:15:51', '2026-11-17 20:09:15'),
(3, 'Juan Huamán (Mozo Salón)', 'mozo@eldorado.com', NULL, '$2y$12$kzA4gkquQHkcPBnY3dcAgO.F0XWug2AtIHi2Q4t4IlZmGPbmOT16i', 3, NULL, '2026-11-18 00:15:51', '2026-11-17 20:09:27'),
(4, 'Chef Marcial Condori (Jefe de Cocina)', 'cocina@eldorado.com', NULL, '$2y$12$LPY5QBKtImLG5Gl8qnk1mOk9mF1IhDAilbuWnnW29uCrDuEgrmyyS', 4, NULL, '2026-11-18 00:15:51', '2026-11-17 20:14:42'),
(5, 'Beatriz Ccallo (Personal de Limpieza y Salón)', 'limpieza@eldorado.com', NULL, '$2y$12$N/BiFMDoGT20D04kW4NPJuMtDKjwU9GzHYF6OVmaVCTFmCxHMAQeu', 5, NULL, '2026-11-18 00:15:51', '2026-11-17 20:09:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `pedido_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `igv` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha` datetime NOT NULL,
  `metodo_pago` enum('Efectivo','Tarjeta','Yape/Plin') NOT NULL DEFAULT 'Efectivo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `user_id`, `pedido_id`, `subtotal`, `igv`, `total`, `fecha`, `metodo_pago`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 90.68, 16.32, 107.00, '2026-11-17 19:30:16', 'Yape/Plin', '2026-11-18 00:30:16', '2026-11-18 00:30:16'),
(2, 2, NULL, 57.63, 10.37, 68.00, '2026-11-17 15:16:08', 'Efectivo', '2026-11-17 20:16:08', '2026-11-17 20:16:08'),
(3, 2, NULL, 57.63, 10.37, 68.00, '2026-11-17 15:16:49', 'Efectivo', '2026-11-17 20:16:49', '2026-11-17 20:16:49'),
(4, 2, NULL, 57.63, 10.37, 68.00, '2026-11-17 15:17:19', 'Yape/Plin', '2026-11-17 20:17:19', '2026-11-17 20:17:19'),
(5, 2, NULL, 57.63, 10.37, 68.00, '2026-11-17 15:17:32', 'Yape/Plin', '2026-11-17 20:17:32', '2026-11-17 20:17:32'),
(6, 2, 2, 200.00, 36.00, 236.00, '2026-11-17 15:17:40', 'Tarjeta', '2026-11-17 20:17:40', '2026-11-17 20:17:40'),
(7, 2, 2, 200.00, 36.00, 236.00, '2026-11-17 15:18:25', 'Tarjeta', '2026-11-17 20:18:25', '2026-11-17 20:18:25'),
(8, 1, 4, 66.00, 0.00, 66.00, '2026-11-20 11:12:34', 'Efectivo', '2026-11-20 16:12:34', '2026-11-20 16:12:34'),
(9, 1, 5, 48.00, 0.00, 48.00, '2026-11-20 11:13:54', 'Tarjeta', '2026-11-20 16:13:54', '2026-11-20 16:13:54'),
(10, 1, 7, 66.00, 0.00, 66.00, '2026-11-23 12:03:00', 'Efectivo', '2026-11-23 17:03:00', '2026-11-23 17:03:00'),
(11, 1, 8, 12.00, 0.00, 12.00, '2026-11-23 12:14:53', 'Efectivo', '2026-11-23 17:14:53', '2026-11-23 17:14:53'),
(12, 1, 6, 22.00, 0.00, 22.00, '2026-12-07 12:39:26', 'Efectivo', '2026-12-07 17:39:26', '2026-12-07 17:39:26');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `boletas`
--
ALTER TABLE `boletas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `boletas_venta_id_foreign` (`venta_id`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalle_pedidos_pedido_id_foreign` (`pedido_id`),
  ADD KEY `detalle_pedidos_producto_id_foreign` (`producto_id`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalle_ventas_venta_id_foreign` (`venta_id`),
  ADD KEY `detalle_ventas_producto_id_foreign` (`producto_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `insumos`
--
ALTER TABLE `insumos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `mesas`
--
ALTER TABLE `mesas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mesas_numero_unique` (`numero`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `novedades_limpieza`
--
ALTER TABLE `novedades_limpieza`
  ADD PRIMARY KEY (`id`),
  ADD KEY `novedades_limpieza_user_id_foreign` (`user_id`),
  ADD KEY `novedades_limpieza_mesa_id_foreign` (`mesa_id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedidos_user_id_foreign` (`user_id`),
  ADD KEY `pedidos_mesa_id_foreign` (`mesa_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `productos_categoria_id_foreign` (`categoria_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_nombre_unique` (`nombre`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_rol_id_foreign` (`rol_id`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ventas_user_id_foreign` (`user_id`),
  ADD KEY `ventas_pedido_id_foreign` (`pedido_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `boletas`
--
ALTER TABLE `boletas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `insumos`
--
ALTER TABLE `insumos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mesas`
--
ALTER TABLE `mesas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `novedades_limpieza`
--
ALTER TABLE `novedades_limpieza`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `boletas`
--
ALTER TABLE `boletas`
  ADD CONSTRAINT `boletas_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD CONSTRAINT `detalle_pedidos_pedido_id_foreign` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_pedidos_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_ventas_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `novedades_limpieza`
--
ALTER TABLE `novedades_limpieza`
  ADD CONSTRAINT `novedades_limpieza_mesa_id_foreign` FOREIGN KEY (`mesa_id`) REFERENCES `mesas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `novedades_limpieza_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_mesa_id_foreign` FOREIGN KEY (`mesa_id`) REFERENCES `mesas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pedidos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_rol_id_foreign` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_pedido_id_foreign` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
