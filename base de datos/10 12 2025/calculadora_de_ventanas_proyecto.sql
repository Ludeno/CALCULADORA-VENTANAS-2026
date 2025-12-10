-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2025 at 03:04 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `calculadora_de_ventanas_proyecto`
--

-- --------------------------------------------------------

--
-- Table structure for table `accesorios`
--

CREATE TABLE `accesorios` (
  `id_accesorio` bigint UNSIGNED NOT NULL,
  `accesorio` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `id_unidadmedida` bigint UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accesorios`
--

INSERT INTO `accesorios` (`id_accesorio`, `accesorio`, `precio_unitario`, `id_unidadmedida`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Burlet', '3.50', 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(2, 'Felpa', '3.00', 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(3, 'Rodamientos', '3.00', 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(4, 'Pico de Loro', '7.00', 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(5, 'Silicona', '2.10', 4, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(6, 'Tornillos para Jamba', '0.20', 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(7, 'Tornillos para Hoja 6x3/8', '0.40', 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(8, 'Tornillos para Fijar', '0.08', 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(9, 'Tornillos para Enpotre', '0.50', 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(10, 'Ramplus', '0.15', 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-0eca9ccbce13cb7337c980eb8d8d6bd9', 'i:1;', 1765372798),
('laravel-cache-0eca9ccbce13cb7337c980eb8d8d6bd9:timer', 'i:1765372798;', 1765372798);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `calcantidades`
--

CREATE TABLE `calcantidades` (
  `id_calcantidad` bigint UNSIGNED NOT NULL,
  `cantidad` int NOT NULL,
  `id_material` bigint UNSIGNED NOT NULL,
  `id_unidadmedida` bigint UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `calcantidades`
--

INSERT INTO `calcantidades` (`id_calcantidad`, `cantidad`, `id_material`, `id_unidadmedida`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(2, 1, 2, 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(3, 2, 3, 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(4, 1, 4, 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(5, 1, 5, 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(6, 2, 6, 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(7, 4, 7, 3, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` bigint UNSIGNED NOT NULL,
  `ci` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido_paterno` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido_materno` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `descuentos`
--

CREATE TABLE `descuentos` (
  `id_descuento` bigint UNSIGNED NOT NULL,
  `descuento` decimal(10,2) NOT NULL,
  `id_material` bigint UNSIGNED NOT NULL,
  `id_unidadmedida` bigint UNSIGNED NOT NULL,
  `id_linea` bigint UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `descuentos`
--

INSERT INTO `descuentos` (`id_descuento`, `descuento`, `id_material`, `id_unidadmedida`, `id_linea`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1.20', 1, 6, 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(2, '1.20', 2, 6, 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(3, '0.00', 3, 6, 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(4, '2.50', 4, 6, 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(5, '2.50', 5, 6, 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(6, '13.00', 6, 6, 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(7, '15.50', 6, 6, 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(8, '25.00', 6, 6, 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(9, '2.50', 7, 6, 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(10, '1.60', 1, 6, 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(11, '1.60', 2, 6, 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(12, '0.00', 3, 6, 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(13, '3.50', 4, 6, 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(14, '3.50', 5, 6, 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(15, '16.00', 6, 6, 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(16, '19.50', 6, 6, 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(17, '30.00', 6, 6, 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(18, '0.00', 7, 6, 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `descuentosvidrios`
--

CREATE TABLE `descuentosvidrios` (
  `id_descuento_vidrio` bigint UNSIGNED NOT NULL,
  `descuento` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_material` bigint UNSIGNED NOT NULL,
  `id_unidadmedida` bigint UNSIGNED NOT NULL,
  `id_linea` bigint UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `descuentosvidrios`
--

INSERT INTO `descuentosvidrios` (`id_descuento_vidrio`, `descuento`, `id_material`, `id_unidadmedida`, `id_linea`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '8.20', 8, 6, 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(2, '1.60', 9, 6, 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(3, '11.70', 8, 6, 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(4, '1.30', 9, 6, 2, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lineas`
--

CREATE TABLE `lineas` (
  `id_linea` bigint UNSIGNED NOT NULL,
  `linea` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lineas`
--

INSERT INTO `lineas` (`id_linea`, `linea`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '20', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(2, '25', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `materiales`
--

CREATE TABLE `materiales` (
  `id_material` bigint UNSIGNED NOT NULL,
  `material` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materiales`
--

INSERT INTO `materiales` (`id_material`, `material`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Riel Superior', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(2, 'Riel Inferior', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(3, 'Jamba', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(4, 'Parante', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(5, 'Gancho', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(6, 'Zocalo', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(7, 'Union de Hoja', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(8, 'Alto Vidrio', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(9, 'Ancho Vidrio', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2014_10_12_100000_create_password_resets_table', 1),
(5, '2025_11_19_143953_add_two_factor_columns_to_users_table', 1),
(6, '2025_11_19_144058_create_personal_access_tokens_table', 1),
(7, '2025_11_21_161130_create_unidadmedidas_table', 1),
(8, '2025_11_21_161154_create_revestimientos_table', 1),
(9, '2025_11_21_161205_create_accesorios_table', 1),
(10, '2025_11_21_161222_create_perfilerias_table', 1),
(11, '2025_11_21_161239_create_clientes_table', 1),
(12, '2025_11_26_184839_create_materiales_table', 1),
(13, '2025_11_26_184849_create_lineas_table', 1),
(14, '2025_11_26_184928_create_descuentos_table', 1),
(15, '2025_11_26_195252_create_calcantidades_table', 1),
(16, '2025_11_26_195358_create_ventanas_table', 1),
(17, '2025_12_08_200402_create_descuentosvidrios_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perfilerias`
--

CREATE TABLE `perfilerias` (
  `id_perfil` bigint UNSIGNED NOT NULL,
  `perfileria` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `id_unidadmedida` bigint UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perfilerias`
--

INSERT INTO `perfilerias` (`id_perfil`, `perfileria`, `precio_unitario`, `id_unidadmedida`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Riel Superior', '175.00', 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(2, 'Riel Inferior', '175.00', 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(3, 'Jamba', '175.00', 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(4, 'Parante', '175.00', 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(5, 'Gancho', '175.00', 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(6, 'Zocalo', '175.00', 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(7, 'Union de Hoja', '140.00', 1, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `revestimientos`
--

CREATE TABLE `revestimientos` (
  `id_revestimiento` bigint UNSIGNED NOT NULL,
  `revestimiento` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `id_unidadmedida` bigint UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `revestimientos`
--

INSERT INTO `revestimientos` (`id_revestimiento`, `revestimiento`, `precio_unitario`, `id_unidadmedida`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Vidrio Incoloro', '550.00', 5, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(2, 'Vidrio Bronce Normal', '600.00', 5, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(3, 'Vidrio Bronce Reflectivo', '680.00', 5, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(4, 'Vidrio Gris Normal', '750.00', 5, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(5, 'Vidrio Gris Reflectivo', '850.00', 5, NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('QK3dwCpUWnEA0YpGSBvX9Ov2Z2oOG0oFMwNCCcqW', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:145.0) Gecko/20100101 Firefox/145.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiWXJyaXI1anVOQXdlSVZxcTRTWWxOMW5ESXRJZHJXRTF4cW83Q3hOSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jb25maWd1cmFjaW9uIjtzOjU6InJvdXRlIjtzOjE5OiJjb25maWd1cmFjaW9uLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMiRtUlR4YXlULlJaMTVjLzU5NzNCSDd1NkNlM0wub1N1VnA3TTJvQm03QjdIa1d5ZVlYVXdKYSI7fQ==', 1765378929);

-- --------------------------------------------------------

--
-- Table structure for table `unidadmedidas`
--

CREATE TABLE `unidadmedidas` (
  `id_unidadmedida` bigint UNSIGNED NOT NULL,
  `unidad_medida` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `unidadmedidas`
--

INSERT INTO `unidadmedidas` (`id_unidadmedida`, `unidad_medida`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Barra/6mts.', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(2, 'Mts.', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(3, 'PIEZA', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(4, 'CARTUCHO', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(5, 'LAMINA 4mm', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07'),
(6, 'cm', NULL, '2025-12-09 01:05:07', '2025-12-09 01:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_team_id` bigint UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(1, 'developer', 'dev@ludeno.com', '2025-12-09 01:05:06', '$2y$12$mRTxayT.RZ15c/5973BH7u6Ce3L.oSuVp7M2oBm7B7HkWyeYXUwJa', NULL, NULL, NULL, 'fQ7gXqFRE4', NULL, NULL, '2025-12-09 01:05:06', '2025-12-09 01:05:06');

-- --------------------------------------------------------

--
-- Table structure for table `ventanas`
--

CREATE TABLE `ventanas` (
  `id_ventana` bigint UNSIGNED NOT NULL,
  `alto` decimal(10,2) NOT NULL,
  `ancho` decimal(10,2) NOT NULL,
  `cantidad` int NOT NULL,
  `Area_m2` decimal(10,2) NOT NULL,
  `numero_de_hojas` int NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `id_linea` bigint UNSIGNED NOT NULL,
  `id_cliente` bigint UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accesorios`
--
ALTER TABLE `accesorios`
  ADD PRIMARY KEY (`id_accesorio`),
  ADD KEY `accesorios_id_unidadmedida_foreign` (`id_unidadmedida`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `calcantidades`
--
ALTER TABLE `calcantidades`
  ADD PRIMARY KEY (`id_calcantidad`),
  ADD KEY `calcantidades_id_material_foreign` (`id_material`),
  ADD KEY `calcantidades_id_unidadmedida_foreign` (`id_unidadmedida`);

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indexes for table `descuentos`
--
ALTER TABLE `descuentos`
  ADD PRIMARY KEY (`id_descuento`),
  ADD KEY `descuentos_id_material_foreign` (`id_material`),
  ADD KEY `descuentos_id_unidadmedida_foreign` (`id_unidadmedida`),
  ADD KEY `descuentos_id_linea_foreign` (`id_linea`);

--
-- Indexes for table `descuentosvidrios`
--
ALTER TABLE `descuentosvidrios`
  ADD PRIMARY KEY (`id_descuento_vidrio`),
  ADD KEY `descuentosvidrios_id_material_foreign` (`id_material`),
  ADD KEY `descuentosvidrios_id_unidadmedida_foreign` (`id_unidadmedida`),
  ADD KEY `descuentosvidrios_id_linea_foreign` (`id_linea`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lineas`
--
ALTER TABLE `lineas`
  ADD PRIMARY KEY (`id_linea`);

--
-- Indexes for table `materiales`
--
ALTER TABLE `materiales`
  ADD PRIMARY KEY (`id_material`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `perfilerias`
--
ALTER TABLE `perfilerias`
  ADD PRIMARY KEY (`id_perfil`),
  ADD KEY `perfilerias_id_unidadmedida_foreign` (`id_unidadmedida`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `revestimientos`
--
ALTER TABLE `revestimientos`
  ADD PRIMARY KEY (`id_revestimiento`),
  ADD KEY `revestimientos_id_unidadmedida_foreign` (`id_unidadmedida`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `unidadmedidas`
--
ALTER TABLE `unidadmedidas`
  ADD PRIMARY KEY (`id_unidadmedida`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `ventanas`
--
ALTER TABLE `ventanas`
  ADD PRIMARY KEY (`id_ventana`),
  ADD KEY `ventanas_id_linea_foreign` (`id_linea`),
  ADD KEY `ventanas_id_cliente_foreign` (`id_cliente`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accesorios`
--
ALTER TABLE `accesorios`
  MODIFY `id_accesorio` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `calcantidades`
--
ALTER TABLE `calcantidades`
  MODIFY `id_calcantidad` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `descuentos`
--
ALTER TABLE `descuentos`
  MODIFY `id_descuento` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `descuentosvidrios`
--
ALTER TABLE `descuentosvidrios`
  MODIFY `id_descuento_vidrio` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lineas`
--
ALTER TABLE `lineas`
  MODIFY `id_linea` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `materiales`
--
ALTER TABLE `materiales`
  MODIFY `id_material` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `perfilerias`
--
ALTER TABLE `perfilerias`
  MODIFY `id_perfil` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `revestimientos`
--
ALTER TABLE `revestimientos`
  MODIFY `id_revestimiento` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `unidadmedidas`
--
ALTER TABLE `unidadmedidas`
  MODIFY `id_unidadmedida` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ventanas`
--
ALTER TABLE `ventanas`
  MODIFY `id_ventana` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accesorios`
--
ALTER TABLE `accesorios`
  ADD CONSTRAINT `accesorios_id_unidadmedida_foreign` FOREIGN KEY (`id_unidadmedida`) REFERENCES `unidadmedidas` (`id_unidadmedida`);

--
-- Constraints for table `calcantidades`
--
ALTER TABLE `calcantidades`
  ADD CONSTRAINT `calcantidades_id_material_foreign` FOREIGN KEY (`id_material`) REFERENCES `materiales` (`id_material`),
  ADD CONSTRAINT `calcantidades_id_unidadmedida_foreign` FOREIGN KEY (`id_unidadmedida`) REFERENCES `unidadmedidas` (`id_unidadmedida`);

--
-- Constraints for table `descuentos`
--
ALTER TABLE `descuentos`
  ADD CONSTRAINT `descuentos_id_linea_foreign` FOREIGN KEY (`id_linea`) REFERENCES `lineas` (`id_linea`),
  ADD CONSTRAINT `descuentos_id_material_foreign` FOREIGN KEY (`id_material`) REFERENCES `materiales` (`id_material`),
  ADD CONSTRAINT `descuentos_id_unidadmedida_foreign` FOREIGN KEY (`id_unidadmedida`) REFERENCES `unidadmedidas` (`id_unidadmedida`);

--
-- Constraints for table `descuentosvidrios`
--
ALTER TABLE `descuentosvidrios`
  ADD CONSTRAINT `descuentosvidrios_id_linea_foreign` FOREIGN KEY (`id_linea`) REFERENCES `lineas` (`id_linea`),
  ADD CONSTRAINT `descuentosvidrios_id_material_foreign` FOREIGN KEY (`id_material`) REFERENCES `materiales` (`id_material`),
  ADD CONSTRAINT `descuentosvidrios_id_unidadmedida_foreign` FOREIGN KEY (`id_unidadmedida`) REFERENCES `unidadmedidas` (`id_unidadmedida`);

--
-- Constraints for table `perfilerias`
--
ALTER TABLE `perfilerias`
  ADD CONSTRAINT `perfilerias_id_unidadmedida_foreign` FOREIGN KEY (`id_unidadmedida`) REFERENCES `unidadmedidas` (`id_unidadmedida`);

--
-- Constraints for table `revestimientos`
--
ALTER TABLE `revestimientos`
  ADD CONSTRAINT `revestimientos_id_unidadmedida_foreign` FOREIGN KEY (`id_unidadmedida`) REFERENCES `unidadmedidas` (`id_unidadmedida`);

--
-- Constraints for table `ventanas`
--
ALTER TABLE `ventanas`
  ADD CONSTRAINT `ventanas_id_cliente_foreign` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `ventanas_id_linea_foreign` FOREIGN KEY (`id_linea`) REFERENCES `lineas` (`id_linea`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
