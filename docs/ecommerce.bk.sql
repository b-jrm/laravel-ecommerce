-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-01-2026 a las 17:42:23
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
-- Base de datos: `developer`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `addresses`
--

CREATE TABLE `addresses` (
  `address_id` bigint(20) UNSIGNED NOT NULL,
  `information_id` bigint(20) UNSIGNED NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `numberdocument` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `complement` varchar(255) DEFAULT NULL,
  `lat` varchar(255) DEFAULT NULL,
  `lng` varchar(255) DEFAULT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `city_id` bigint(20) UNSIGNED NOT NULL,
  `location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `is_billing` int(11) DEFAULT NULL,
  `is_shipping` int(11) DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carts`
--

CREATE TABLE `carts` (
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `bridge` varchar(255) NOT NULL,
  `confirm` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_seller_id` bigint(20) UNSIGNED DEFAULT NULL,
  `bill_address_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ship_address_id` bigint(20) UNSIGNED DEFAULT NULL,
  `channel_id` bigint(20) UNSIGNED NOT NULL,
  `payment_term_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method_id` bigint(20) UNSIGNED NOT NULL,
  `subtotal` float NOT NULL,
  `tax` float NOT NULL,
  `shipping` float NOT NULL,
  `discount` float NOT NULL,
  `total` float NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carts_items`
--

CREATE TABLE `carts_items` (
  `cart_item_id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `width` float NOT NULL,
  `height` float NOT NULL,
  `long` float NOT NULL,
  `weight` float NOT NULL,
  `cost` float NOT NULL,
  `subtotal` float NOT NULL,
  `tax` float NOT NULL,
  `shipping` float NOT NULL,
  `discount` float NOT NULL,
  `total` float NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carts_items_discounts`
--

CREATE TABLE `carts_items_discounts` (
  `cart_item_discount_id` bigint(20) UNSIGNED NOT NULL,
  `cart_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `discount_id` bigint(20) UNSIGNED NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carts_items_taxes`
--

CREATE TABLE `carts_items_taxes` (
  `cart_item_tax_id` bigint(20) UNSIGNED NOT NULL,
  `cart_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tax_id` bigint(20) UNSIGNED DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categories`
--

CREATE TABLE `categories` (
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `parent_category_id` bigint(20) UNSIGNED DEFAULT 0,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `channels`
--

CREATE TABLE `channels` (
  `channel_id` bigint(20) UNSIGNED NOT NULL,
  `prefix` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `discounts`
--

CREATE TABLE `discounts` (
  `discount_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `date_start` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `date_end` timestamp NULL DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `percentage` tinyint(4) NOT NULL DEFAULT 0,
  `price` float DEFAULT NULL,
  `column_apply_for` varchar(255) NOT NULL,
  `is_combinable` tinyint(4) NOT NULL DEFAULT 0,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `discounts_categories`
--

CREATE TABLE `discounts_categories` (
  `discount_category_id` bigint(20) UNSIGNED NOT NULL,
  `discount_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `discounts_products`
--

CREATE TABLE `discounts_products` (
  `discount_product_id` bigint(20) UNSIGNED NOT NULL,
  `discount_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `discounts_specifications`
--

CREATE TABLE `discounts_specifications` (
  `discount_specification_id` bigint(20) UNSIGNED NOT NULL,
  `discount_id` bigint(20) UNSIGNED DEFAULT NULL,
  `specification_id` bigint(20) UNSIGNED DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `failed_job_id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `database` varchar(255) DEFAULT NULL,
  `ip` varchar(255) DEFAULT NULL,
  `connection` text DEFAULT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `informations`
--

CREATE TABLE `informations` (
  `information_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `firstname` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `numberdocument` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `birthdate` timestamp NULL DEFAULT NULL,
  `gender` enum('F','M','I') NOT NULL DEFAULT 'I',
  `language_id` bigint(20) UNSIGNED DEFAULT NULL,
  `currency_id` bigint(20) UNSIGNED DEFAULT NULL,
  `country_id` bigint(20) UNSIGNED DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `city_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `kardex`
--

CREATE TABLE `kardex` (
  `kardex_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `rack_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` tinyint(4) NOT NULL DEFAULT 0,
  `add` tinyint(1) DEFAULT NULL,
  `cost_by_unit` float NOT NULL,
  `price_by_unit` float NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `measures`
--

CREATE TABLE `measures` (
  `measure_id` bigint(20) UNSIGNED NOT NULL,
  `symbol` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modules`
--

CREATE TABLE `modules` (
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `parent_module_id` bigint(20) UNSIGNED DEFAULT 0,
  `position` int(11) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `route` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_public` tinyint(4) DEFAULT 0,
  `visible` tinyint(1) NOT NULL DEFAULT 0,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `modules`
--

INSERT INTO `modules` (`module_id`, `parent_module_id`, `position`, `icon`, `name`, `route`, `description`, `is_public`, `visible`, `active`, `created_at`, `updated_at`) VALUES
(1, 0, 1, NULL, 'Dashboard', '/', 'Home Page', 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(2, 0, 2, 'arrow', 'APIs', NULL, 'Documentation APIs', 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(3, 2, 1, 'point', 'Places', '/docs/places', 'Documentation APIs Places', 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(4, 2, 2, 'point', 'Bingo', '/docs/bingo', 'Documentation APIs Bingo', 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(5, 0, 3, 'arrow', 'Blog', NULL, 'Blog', 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(6, 5, 1, 'point', 'Posts', '/blog/posts', 'Posts from Blog', 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(7, 5, 2, 'point', 'Technologies', '/blog/technologies', 'Technologies from Blog', 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(8, 0, 1, NULL, 'Dashboard', '/dashboard', 'Dashboard Auth Page', 0, 1, 1, NULL, NULL),
(9, 3, 0, NULL, 'Continents', '/docs/places/continents', 'Continents - API Places', 1, 0, 1, NULL, NULL),
(10, 3, 0, NULL, 'Countries', '/docs/places/countries', 'Countries - API Places', 1, 0, 1, NULL, NULL),
(11, 3, 0, NULL, 'Departments', '/docs/places/departments', 'Departments - API Places', 1, 0, 1, NULL, NULL),
(12, 3, 0, NULL, 'Cities', '/docs/places/cities', 'Cities - API Places', 1, 0, 1, NULL, NULL),
(13, 3, 0, NULL, 'Locations', '/docs/places/locations', 'Locations - API Places', 1, 0, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nomenclatures`
--

CREATE TABLE `nomenclatures` (
  `nomenclature_id` bigint(20) UNSIGNED NOT NULL,
  `abbrv` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders`
--

CREATE TABLE `orders` (
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `user_seller_id` bigint(20) UNSIGNED DEFAULT NULL,
  `channel_id` bigint(20) UNSIGNED NOT NULL,
  `channel_name` varchar(255) DEFAULT NULL,
  `payment_term_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method_id` bigint(20) UNSIGNED NOT NULL,
  `subtotal` float NOT NULL,
  `tax` float NOT NULL,
  `shipping` float NOT NULL,
  `discount` float NOT NULL,
  `total` float NOT NULL,
  `bill_firstname` varchar(255) NOT NULL,
  `bill_lastname` varchar(255) NOT NULL,
  `bill_typedocument` varchar(255) NOT NULL,
  `bill_numberdocument` varchar(255) NOT NULL,
  `bill_address` varchar(255) NOT NULL,
  `bill_country` varchar(255) NOT NULL,
  `bill_department` varchar(255) DEFAULT NULL,
  `bill_city` varchar(255) NOT NULL,
  `bill_location` varchar(255) DEFAULT NULL,
  `bill_phone` varchar(255) NOT NULL,
  `bill_mobile` varchar(255) NOT NULL,
  `bill_email` varchar(255) NOT NULL,
  `ship_firstname` varchar(255) NOT NULL,
  `ship_lastname` varchar(255) NOT NULL,
  `ship_address` varchar(255) NOT NULL,
  `ship_country` varchar(255) NOT NULL,
  `ship_department` varchar(255) DEFAULT NULL,
  `ship_city` varchar(255) NOT NULL,
  `ship_location` varchar(255) DEFAULT NULL,
  `ship_zip` varchar(255) DEFAULT NULL,
  `ship_phone` varchar(255) DEFAULT NULL,
  `ship_mobile` varchar(255) NOT NULL,
  `ship_email` varchar(255) DEFAULT NULL,
  `ship_considerations` varchar(255) DEFAULT NULL,
  `authorized_at` timestamp NULL DEFAULT NULL,
  `payment_at` timestamp NULL DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `packed_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `canceled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders_items`
--

CREATE TABLE `orders_items` (
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `width` float NOT NULL,
  `height` float NOT NULL,
  `long` float NOT NULL,
  `weight` float NOT NULL,
  `cost` float NOT NULL,
  `subtotal` float NOT NULL,
  `tax` float NOT NULL,
  `shipping` float NOT NULL,
  `discount` float NOT NULL,
  `total` float NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders_items_discounts`
--

CREATE TABLE `orders_items_discounts` (
  `order_item_discount_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `discount_id` bigint(20) UNSIGNED NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders_items_taxes`
--

CREATE TABLE `orders_items_taxes` (
  `order_item_tax_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `tax_id` bigint(20) UNSIGNED NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders_movements`
--

CREATE TABLE `orders_movements` (
  `order_movement_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `state` varchar(255) NOT NULL,
  `note` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders_payments`
--

CREATE TABLE `orders_payments` (
  `order_payment_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method_id` bigint(20) UNSIGNED NOT NULL,
  `payment_term_id` bigint(20) UNSIGNED NOT NULL,
  `amount` float NOT NULL,
  `applied_by` varchar(255) DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `canceled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders_states`
--

CREATE TABLE `orders_states` (
  `order_state_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payments_methods`
--

CREATE TABLE `payments_methods` (
  `payment_method_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payments_methods_channels`
--

CREATE TABLE `payments_methods_channels` (
  `payment_method_channel_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method_id` bigint(20) UNSIGNED NOT NULL,
  `channel_id` bigint(20) UNSIGNED NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payments_terms`
--

CREATE TABLE `payments_terms` (
  `payment_term_id` bigint(20) UNSIGNED NOT NULL,
  `abbrv` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `days` tinyint(4) NOT NULL DEFAULT 0,
  `percent` tinyint(4) NOT NULL DEFAULT 0,
  `deferred` tinyint(4) NOT NULL DEFAULT 0,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permissions`
--

CREATE TABLE `permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `C` tinyint(4) NOT NULL DEFAULT 1,
  `R` tinyint(4) NOT NULL DEFAULT 1,
  `U` tinyint(4) NOT NULL DEFAULT 1,
  `D` tinyint(4) NOT NULL DEFAULT 1,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `permissions`
--

INSERT INTO `permissions` (`permission_id`, `user_id`, `module_id`, `C`, `R`, `U`, `D`, `active`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(2, 1, 2, 1, 1, 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(3, 1, 3, 1, 1, 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(4, 1, 4, 1, 1, 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(5, 1, 5, 1, 1, 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(6, 1, 6, 1, 1, 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(7, 1, 7, 1, 1, 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(8, 2, 1, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(9, 2, 2, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(10, 2, 3, 1, 1, 1, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(11, 2, 4, 1, 1, 1, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(12, 2, 5, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(13, 2, 6, 1, 1, 1, 1, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(14, 2, 7, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(15, 3, 1, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(16, 3, 2, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(17, 3, 3, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(18, 3, 4, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(19, 3, 5, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(20, 3, 6, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(21, 3, 7, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(22, 4, 1, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(23, 4, 2, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(24, 4, 3, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(25, 4, 4, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(26, 4, 5, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(27, 4, 6, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(28, 4, 7, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(29, 5, 1, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(30, 5, 2, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(31, 5, 3, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(32, 5, 4, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(33, 5, 5, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(34, 5, 6, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(35, 5, 7, 0, 1, 0, 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `products`
--

CREATE TABLE `products` (
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `upc` varchar(255) NOT NULL,
  `is_service` tinyint(4) NOT NULL DEFAULT 0,
  `measure_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `description` longtext NOT NULL,
  `units` int(11) NOT NULL,
  `width` float NOT NULL,
  `height` float NOT NULL,
  `long` float NOT NULL,
  `weight` float NOT NULL,
  `price` float NOT NULL,
  `has_tax` tinyint(4) NOT NULL DEFAULT 0,
  `images` varchar(255) DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profiles`
--

CREATE TABLE `profiles` (
  `profile_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `root` tinyint(1) NOT NULL DEFAULT 0,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `profiles`
--

INSERT INTO `profiles` (`profile_id`, `name`, `root`, `active`, `created_at`, `updated_at`) VALUES
(1, 'System', 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(2, 'Admin', 0, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(3, 'Visitor', 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(4, 'Buyer', 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(5, 'Player', 0, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `providers`
--

CREATE TABLE `providers` (
  `provider_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `nit` varchar(255) NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `racks`
--

CREATE TABLE `racks` (
  `rack_id` bigint(20) UNSIGNED NOT NULL,
  `section_id` bigint(20) UNSIGNED NOT NULL,
  `row` tinyint(4) DEFAULT NULL,
  `col` tinyint(4) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sections`
--

CREATE TABLE `sections` (
  `section_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `settings`
--

CREATE TABLE `settings` (
  `setting_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('text','number','checkbox','radio','select','longtext','image') NOT NULL,
  `value` longtext NOT NULL,
  `table` varchar(255) DEFAULT NULL,
  `table_id` varchar(255) DEFAULT NULL,
  `table_col` varchar(255) DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `settings`
--

INSERT INTO `settings` (`setting_id`, `name`, `type`, `value`, `table`, `table_id`, `table_col`, `active`, `created_at`, `updated_at`) VALUES
(1, 'name_store', 'text', 'APP-BJRM', NULL, NULL, NULL, 1, '2025-10-16 09:08:22', '2025-10-16 09:08:22'),
(2, 'language', 'select', 'Spanish', 'languages', 'language_id', 'name', 1, '2025-10-16 09:08:22', '2025-10-16 09:08:22'),
(3, 'business_type', 'select', 'Distributor', NULL, NULL, NULL, 1, '2025-10-16 09:08:22', '2025-10-16 09:08:22'),
(4, 'revenue_model', 'select', 'Freemium', NULL, NULL, NULL, 1, '2025-10-16 09:08:22', '2025-10-16 09:08:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `settings_options`
--

CREATE TABLE `settings_options` (
  `setting_option_id` bigint(20) UNSIGNED NOT NULL,
  `option` varchar(255) NOT NULL,
  `setting_id` bigint(20) UNSIGNED NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `settings_options`
--

INSERT INTO `settings_options` (`setting_option_id`, `option`, `setting_id`, `active`, `created_at`, `updated_at`) VALUES
(1, 'Manufacturer', 3, 1, '2025-10-16 09:08:22', '2025-10-16 09:08:22'),
(2, 'Distributor', 3, 1, '2025-10-16 09:08:22', '2025-10-16 09:08:22'),
(3, 'Retailer', 3, 1, '2025-10-16 09:08:22', '2025-10-16 09:08:22'),
(4, 'Franchise', 3, 1, '2025-10-16 09:08:22', '2025-10-16 09:08:22'),
(5, 'Subscription', 4, 1, '2025-10-16 09:08:22', '2025-10-16 09:08:22'),
(6, 'Freemium', 4, 1, '2025-10-16 09:08:22', '2025-10-16 09:08:22'),
(7, 'Advertising', 4, 1, '2025-10-16 09:08:22', '2025-10-16 09:08:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `specifications`
--

CREATE TABLE `specifications` (
  `specification_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `specifications_products`
--

CREATE TABLE `specifications_products` (
  `specification_product_id` bigint(20) UNSIGNED NOT NULL,
  `specification_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `value` varchar(255) NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `taxes`
--

CREATE TABLE `taxes` (
  `tax_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `percentage` tinyint(4) NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `taxes_products`
--

CREATE TABLE `taxes_products` (
  `tax_product_id` bigint(20) UNSIGNED NOT NULL,
  `tax_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tokens`
--

CREATE TABLE `tokens` (
  `token_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(255) NOT NULL,
  `expired_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `refresh_token` varchar(255) DEFAULT NULL,
  `refresh_expired_at` timestamp NULL DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `email_verified_at`, `password`, `active`, `created_at`, `updated_at`) VALUES
(1, 'System Name', 'system2025@web.co', NULL, '$2y$12$s4OWJKNRn1b8JK9WEe9wgeRfX0hI8w/4Av1Td1Oi.T.N5W.50R9zK', 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(2, 'Admin Name', 'admin2025@web.co', NULL, '$2y$12$Z7geqjHqB8ZYKeZyIN4wjuOz2sUjh/kjfiHEyl5RMlvWIntPc4D2G', 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(3, 'Visitor Name', 'visitor2025@web.co', NULL, '$2y$12$TOIS03b9KM7K3wUAg9Wo1Oua5gAlOMVxI7IJdSat6qkuIls/x.E8G', 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(4, 'Buyer Name', 'buyer2025@web.co', NULL, '$2y$12$lqtG8r5Yq/5cAw9BgAH.wextLxEhXC2NnhQDMvsv0NpWvSC62al6O', 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(5, 'Player Name', 'player2025@web.co', NULL, '$2y$12$oPNF.VWUBaaBI.HIsrKFwOdy.LPv/iay9KwbgPTGe4gxDgDUMNOjm', 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users_profiles`
--

CREATE TABLE `users_profiles` (
  `user_profile_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `profile_id` bigint(20) UNSIGNED NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `users_profiles`
--

INSERT INTO `users_profiles` (`user_profile_id`, `user_id`, `profile_id`, `active`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2025-10-11 05:09:56', '2025-10-11 05:09:56'),
(2, 2, 2, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(3, 3, 3, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(4, 4, 4, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57'),
(5, 5, 5, 1, '2025-10-11 05:09:57', '2025-10-11 05:09:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `warehouses`
--

CREATE TABLE `warehouses` (
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `address_id` bigint(20) UNSIGNED NOT NULL,
  `provider_id` bigint(20) UNSIGNED DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `addresses_information_id_foreign` (`information_id`),
  ADD KEY `addresses_document_id_foreign` (`document_id`),
  ADD KEY `addresses_country_id_foreign` (`country_id`),
  ADD KEY `addresses_department_id_foreign` (`department_id`),
  ADD KEY `addresses_city_id_foreign` (`city_id`),
  ADD KEY `addresses_location_id_foreign` (`location_id`);

--
-- Indices de la tabla `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_user_seller_id_foreign` (`user_seller_id`),
  ADD KEY `carts_bill_address_id_foreign` (`bill_address_id`),
  ADD KEY `carts_ship_address_id_foreign` (`ship_address_id`),
  ADD KEY `carts_channel_id_foreign` (`channel_id`),
  ADD KEY `carts_payment_term_id_foreign` (`payment_term_id`),
  ADD KEY `carts_payment_method_id_foreign` (`payment_method_id`);

--
-- Indices de la tabla `carts_items`
--
ALTER TABLE `carts_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `carts_items_cart_id_foreign` (`cart_id`),
  ADD KEY `carts_items_product_id_foreign` (`product_id`);

--
-- Indices de la tabla `carts_items_discounts`
--
ALTER TABLE `carts_items_discounts`
  ADD PRIMARY KEY (`cart_item_discount_id`),
  ADD KEY `carts_items_discounts_cart_item_id_foreign` (`cart_item_id`),
  ADD KEY `carts_items_discounts_discount_id_foreign` (`discount_id`);

--
-- Indices de la tabla `carts_items_taxes`
--
ALTER TABLE `carts_items_taxes`
  ADD PRIMARY KEY (`cart_item_tax_id`),
  ADD KEY `carts_items_taxes_cart_item_id_foreign` (`cart_item_id`),
  ADD KEY `carts_items_taxes_tax_id_foreign` (`tax_id`);

--
-- Indices de la tabla `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indices de la tabla `channels`
--
ALTER TABLE `channels`
  ADD PRIMARY KEY (`channel_id`);

--
-- Indices de la tabla `discounts`
--
ALTER TABLE `discounts`
  ADD PRIMARY KEY (`discount_id`);

--
-- Indices de la tabla `discounts_categories`
--
ALTER TABLE `discounts_categories`
  ADD PRIMARY KEY (`discount_category_id`),
  ADD KEY `discounts_categories_discount_id_foreign` (`discount_id`),
  ADD KEY `discounts_categories_category_id_foreign` (`category_id`);

--
-- Indices de la tabla `discounts_products`
--
ALTER TABLE `discounts_products`
  ADD PRIMARY KEY (`discount_product_id`),
  ADD KEY `discounts_products_discount_id_foreign` (`discount_id`),
  ADD KEY `discounts_products_product_id_foreign` (`product_id`);

--
-- Indices de la tabla `discounts_specifications`
--
ALTER TABLE `discounts_specifications`
  ADD PRIMARY KEY (`discount_specification_id`),
  ADD KEY `discounts_specifications_discount_id_foreign` (`discount_id`),
  ADD KEY `discounts_specifications_specification_id_foreign` (`specification_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`failed_job_id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `informations`
--
ALTER TABLE `informations`
  ADD PRIMARY KEY (`information_id`),
  ADD KEY `informations_user_id_foreign` (`user_id`),
  ADD KEY `informations_document_id_foreign` (`document_id`),
  ADD KEY `informations_language_id_foreign` (`language_id`),
  ADD KEY `informations_currency_id_foreign` (`currency_id`),
  ADD KEY `informations_country_id_foreign` (`country_id`),
  ADD KEY `informations_department_id_foreign` (`department_id`),
  ADD KEY `informations_city_id_foreign` (`city_id`);

--
-- Indices de la tabla `kardex`
--
ALTER TABLE `kardex`
  ADD PRIMARY KEY (`kardex_id`),
  ADD KEY `kardex_product_id_foreign` (`product_id`),
  ADD KEY `kardex_rack_id_foreign` (`rack_id`);

--
-- Indices de la tabla `measures`
--
ALTER TABLE `measures`
  ADD PRIMARY KEY (`measure_id`);

--
-- Indices de la tabla `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`module_id`);

--
-- Indices de la tabla `nomenclatures`
--
ALTER TABLE `nomenclatures`
  ADD PRIMARY KEY (`nomenclature_id`),
  ADD KEY `nomenclatures_country_id_foreign` (`country_id`);

--
-- Indices de la tabla `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_user_seller_id_foreign` (`user_seller_id`),
  ADD KEY `orders_channel_id_foreign` (`channel_id`),
  ADD KEY `orders_payment_term_id_foreign` (`payment_term_id`),
  ADD KEY `orders_payment_method_id_foreign` (`payment_method_id`);

--
-- Indices de la tabla `orders_items`
--
ALTER TABLE `orders_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `orders_items_order_id_foreign` (`order_id`),
  ADD KEY `orders_items_product_id_foreign` (`product_id`);

--
-- Indices de la tabla `orders_items_discounts`
--
ALTER TABLE `orders_items_discounts`
  ADD PRIMARY KEY (`order_item_discount_id`),
  ADD KEY `orders_items_discounts_order_item_id_foreign` (`order_item_id`),
  ADD KEY `orders_items_discounts_discount_id_foreign` (`discount_id`);

--
-- Indices de la tabla `orders_items_taxes`
--
ALTER TABLE `orders_items_taxes`
  ADD PRIMARY KEY (`order_item_tax_id`),
  ADD KEY `orders_items_taxes_order_item_id_foreign` (`order_item_id`),
  ADD KEY `orders_items_taxes_tax_id_foreign` (`tax_id`);

--
-- Indices de la tabla `orders_movements`
--
ALTER TABLE `orders_movements`
  ADD PRIMARY KEY (`order_movement_id`),
  ADD KEY `orders_movements_order_id_foreign` (`order_id`),
  ADD KEY `orders_movements_order_item_id_foreign` (`order_item_id`),
  ADD KEY `orders_movements_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `orders_payments`
--
ALTER TABLE `orders_payments`
  ADD PRIMARY KEY (`order_payment_id`),
  ADD UNIQUE KEY `orders_payments_transaction_id_unique` (`transaction_id`),
  ADD KEY `orders_payments_order_id_foreign` (`order_id`),
  ADD KEY `orders_payments_payment_method_id_foreign` (`payment_method_id`),
  ADD KEY `orders_payments_payment_term_id_foreign` (`payment_term_id`);

--
-- Indices de la tabla `orders_states`
--
ALTER TABLE `orders_states`
  ADD PRIMARY KEY (`order_state_id`);

--
-- Indices de la tabla `payments_methods`
--
ALTER TABLE `payments_methods`
  ADD PRIMARY KEY (`payment_method_id`);

--
-- Indices de la tabla `payments_methods_channels`
--
ALTER TABLE `payments_methods_channels`
  ADD PRIMARY KEY (`payment_method_channel_id`),
  ADD KEY `payments_methods_channels_payment_method_id_foreign` (`payment_method_id`),
  ADD KEY `payments_methods_channels_channel_id_foreign` (`channel_id`);

--
-- Indices de la tabla `payments_terms`
--
ALTER TABLE `payments_terms`
  ADD PRIMARY KEY (`payment_term_id`);

--
-- Indices de la tabla `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`permission_id`),
  ADD KEY `permissions_user_id_foreign` (`user_id`),
  ADD KEY `permissions_module_id_foreign` (`module_id`);

--
-- Indices de la tabla `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `products_measure_id_foreign` (`measure_id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indices de la tabla `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`profile_id`);

--
-- Indices de la tabla `providers`
--
ALTER TABLE `providers`
  ADD PRIMARY KEY (`provider_id`),
  ADD KEY `providers_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `racks`
--
ALTER TABLE `racks`
  ADD PRIMARY KEY (`rack_id`),
  ADD KEY `racks_section_id_foreign` (`section_id`);

--
-- Indices de la tabla `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`section_id`),
  ADD KEY `sections_warehouse_id_foreign` (`warehouse_id`);

--
-- Indices de la tabla `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_id`);

--
-- Indices de la tabla `settings_options`
--
ALTER TABLE `settings_options`
  ADD PRIMARY KEY (`setting_option_id`),
  ADD KEY `settings_options_setting_id_foreign` (`setting_id`);

--
-- Indices de la tabla `specifications`
--
ALTER TABLE `specifications`
  ADD PRIMARY KEY (`specification_id`);

--
-- Indices de la tabla `specifications_products`
--
ALTER TABLE `specifications_products`
  ADD PRIMARY KEY (`specification_product_id`),
  ADD KEY `specifications_products_specification_id_foreign` (`specification_id`),
  ADD KEY `specifications_products_product_id_foreign` (`product_id`);

--
-- Indices de la tabla `taxes`
--
ALTER TABLE `taxes`
  ADD PRIMARY KEY (`tax_id`);

--
-- Indices de la tabla `taxes_products`
--
ALTER TABLE `taxes_products`
  ADD PRIMARY KEY (`tax_product_id`),
  ADD KEY `taxes_products_tax_id_foreign` (`tax_id`),
  ADD KEY `taxes_products_product_id_foreign` (`product_id`);

--
-- Indices de la tabla `tokens`
--
ALTER TABLE `tokens`
  ADD PRIMARY KEY (`token_id`),
  ADD KEY `tokens_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indices de la tabla `users_profiles`
--
ALTER TABLE `users_profiles`
  ADD PRIMARY KEY (`user_profile_id`),
  ADD KEY `users_profiles_user_id_foreign` (`user_id`),
  ADD KEY `users_profiles_profile_id_foreign` (`profile_id`);

--
-- Indices de la tabla `warehouses`
--
ALTER TABLE `warehouses`
  ADD PRIMARY KEY (`warehouse_id`),
  ADD KEY `warehouses_address_id_foreign` (`address_id`),
  ADD KEY `warehouses_provider_id_foreign` (`provider_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `addresses`
--
ALTER TABLE `addresses`
  MODIFY `address_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `carts`
--
ALTER TABLE `carts`
  MODIFY `cart_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `carts_items`
--
ALTER TABLE `carts_items`
  MODIFY `cart_item_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `carts_items_discounts`
--
ALTER TABLE `carts_items_discounts`
  MODIFY `cart_item_discount_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `carts_items_taxes`
--
ALTER TABLE `carts_items_taxes`
  MODIFY `cart_item_tax_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `channels`
--
ALTER TABLE `channels`
  MODIFY `channel_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `discounts`
--
ALTER TABLE `discounts`
  MODIFY `discount_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `discounts_categories`
--
ALTER TABLE `discounts_categories`
  MODIFY `discount_category_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `discounts_products`
--
ALTER TABLE `discounts_products`
  MODIFY `discount_product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `discounts_specifications`
--
ALTER TABLE `discounts_specifications`
  MODIFY `discount_specification_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `failed_job_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `informations`
--
ALTER TABLE `informations`
  MODIFY `information_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `kardex`
--
ALTER TABLE `kardex`
  MODIFY `kardex_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `measures`
--
ALTER TABLE `measures`
  MODIFY `measure_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `modules`
--
ALTER TABLE `modules`
  MODIFY `module_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `nomenclatures`
--
ALTER TABLE `nomenclatures`
  MODIFY `nomenclature_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `orders_items`
--
ALTER TABLE `orders_items`
  MODIFY `order_item_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `orders_items_discounts`
--
ALTER TABLE `orders_items_discounts`
  MODIFY `order_item_discount_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `orders_items_taxes`
--
ALTER TABLE `orders_items_taxes`
  MODIFY `order_item_tax_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `orders_movements`
--
ALTER TABLE `orders_movements`
  MODIFY `order_movement_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `orders_payments`
--
ALTER TABLE `orders_payments`
  MODIFY `order_payment_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `orders_states`
--
ALTER TABLE `orders_states`
  MODIFY `order_state_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `payments_methods`
--
ALTER TABLE `payments_methods`
  MODIFY `payment_method_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `payments_methods_channels`
--
ALTER TABLE `payments_methods_channels`
  MODIFY `payment_method_channel_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `payments_terms`
--
ALTER TABLE `payments_terms`
  MODIFY `payment_term_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `permissions`
--
ALTER TABLE `permissions`
  MODIFY `permission_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `products`
--
ALTER TABLE `products`
  MODIFY `product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `profiles`
--
ALTER TABLE `profiles`
  MODIFY `profile_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `providers`
--
ALTER TABLE `providers`
  MODIFY `provider_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `racks`
--
ALTER TABLE `racks`
  MODIFY `rack_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sections`
--
ALTER TABLE `sections`
  MODIFY `section_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `settings`
--
ALTER TABLE `settings`
  MODIFY `setting_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `settings_options`
--
ALTER TABLE `settings_options`
  MODIFY `setting_option_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `specifications`
--
ALTER TABLE `specifications`
  MODIFY `specification_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `specifications_products`
--
ALTER TABLE `specifications_products`
  MODIFY `specification_product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `taxes`
--
ALTER TABLE `taxes`
  MODIFY `tax_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `taxes_products`
--
ALTER TABLE `taxes_products`
  MODIFY `tax_product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tokens`
--
ALTER TABLE `tokens`
  MODIFY `token_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `user_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `users_profiles`
--
ALTER TABLE `users_profiles`
  MODIFY `user_profile_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `warehouses`
--
ALTER TABLE `warehouses`
  MODIFY `warehouse_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `addresses_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `addresses_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `addresses_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`document_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `addresses_information_id_foreign` FOREIGN KEY (`information_id`) REFERENCES `informations` (`information_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `addresses_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`location_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_bill_address_id_foreign` FOREIGN KEY (`bill_address_id`) REFERENCES `addresses` (`address_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `carts_channel_id_foreign` FOREIGN KEY (`channel_id`) REFERENCES `channels` (`channel_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `carts_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payments_methods` (`payment_method_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `carts_payment_term_id_foreign` FOREIGN KEY (`payment_term_id`) REFERENCES `payments_terms` (`payment_term_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `carts_ship_address_id_foreign` FOREIGN KEY (`ship_address_id`) REFERENCES `addresses` (`address_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `carts_user_seller_id_foreign` FOREIGN KEY (`user_seller_id`) REFERENCES `users` (`user_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `carts_items`
--
ALTER TABLE `carts_items`
  ADD CONSTRAINT `carts_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `carts_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `carts_items_discounts`
--
ALTER TABLE `carts_items_discounts`
  ADD CONSTRAINT `carts_items_discounts_cart_item_id_foreign` FOREIGN KEY (`cart_item_id`) REFERENCES `carts_items` (`cart_item_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `carts_items_discounts_discount_id_foreign` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`discount_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `carts_items_taxes`
--
ALTER TABLE `carts_items_taxes`
  ADD CONSTRAINT `carts_items_taxes_cart_item_id_foreign` FOREIGN KEY (`cart_item_id`) REFERENCES `carts_items` (`cart_item_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `carts_items_taxes_tax_id_foreign` FOREIGN KEY (`tax_id`) REFERENCES `taxes` (`tax_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `discounts_categories`
--
ALTER TABLE `discounts_categories`
  ADD CONSTRAINT `discounts_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `discounts_categories_discount_id_foreign` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`discount_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `discounts_products`
--
ALTER TABLE `discounts_products`
  ADD CONSTRAINT `discounts_products_discount_id_foreign` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`discount_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `discounts_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `discounts_specifications`
--
ALTER TABLE `discounts_specifications`
  ADD CONSTRAINT `discounts_specifications_discount_id_foreign` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`discount_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `discounts_specifications_specification_id_foreign` FOREIGN KEY (`specification_id`) REFERENCES `specifications` (`specification_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `informations`
--
ALTER TABLE `informations`
  ADD CONSTRAINT `informations_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `informations_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `informations_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`currency_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `informations_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `informations_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`document_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `informations_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`language_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `informations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `kardex`
--
ALTER TABLE `kardex`
  ADD CONSTRAINT `kardex_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `kardex_rack_id_foreign` FOREIGN KEY (`rack_id`) REFERENCES `racks` (`rack_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `nomenclatures`
--
ALTER TABLE `nomenclatures`
  ADD CONSTRAINT `nomenclatures_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_channel_id_foreign` FOREIGN KEY (`channel_id`) REFERENCES `channels` (`channel_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payments_methods` (`payment_method_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_payment_term_id_foreign` FOREIGN KEY (`payment_term_id`) REFERENCES `payments_terms` (`payment_term_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_user_seller_id_foreign` FOREIGN KEY (`user_seller_id`) REFERENCES `users` (`user_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `orders_items`
--
ALTER TABLE `orders_items`
  ADD CONSTRAINT `orders_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `orders_items_discounts`
--
ALTER TABLE `orders_items_discounts`
  ADD CONSTRAINT `orders_items_discounts_discount_id_foreign` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`discount_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_items_discounts_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `orders_items` (`order_item_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `orders_items_taxes`
--
ALTER TABLE `orders_items_taxes`
  ADD CONSTRAINT `orders_items_taxes_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `orders_items` (`order_item_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_items_taxes_tax_id_foreign` FOREIGN KEY (`tax_id`) REFERENCES `taxes` (`tax_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `orders_movements`
--
ALTER TABLE `orders_movements`
  ADD CONSTRAINT `orders_movements_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_movements_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `orders_items` (`order_item_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_movements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `orders_payments`
--
ALTER TABLE `orders_payments`
  ADD CONSTRAINT `orders_payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_payments_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payments_methods` (`payment_method_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_payments_payment_term_id_foreign` FOREIGN KEY (`payment_term_id`) REFERENCES `payments_terms` (`payment_term_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `payments_methods_channels`
--
ALTER TABLE `payments_methods_channels`
  ADD CONSTRAINT `payments_methods_channels_channel_id_foreign` FOREIGN KEY (`channel_id`) REFERENCES `channels` (`channel_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `payments_methods_channels_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payments_methods` (`payment_method_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `permissions`
--
ALTER TABLE `permissions`
  ADD CONSTRAINT `permissions_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `permissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `products_measure_id_foreign` FOREIGN KEY (`measure_id`) REFERENCES `measures` (`measure_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `providers`
--
ALTER TABLE `providers`
  ADD CONSTRAINT `providers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `racks`
--
ALTER TABLE `racks`
  ADD CONSTRAINT `racks_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`section_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `sections_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`warehouse_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `settings_options`
--
ALTER TABLE `settings_options`
  ADD CONSTRAINT `settings_options_setting_id_foreign` FOREIGN KEY (`setting_id`) REFERENCES `settings` (`setting_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `specifications_products`
--
ALTER TABLE `specifications_products`
  ADD CONSTRAINT `specifications_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `specifications_products_specification_id_foreign` FOREIGN KEY (`specification_id`) REFERENCES `specifications` (`specification_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `taxes_products`
--
ALTER TABLE `taxes_products`
  ADD CONSTRAINT `taxes_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `taxes_products_tax_id_foreign` FOREIGN KEY (`tax_id`) REFERENCES `taxes` (`tax_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `tokens`
--
ALTER TABLE `tokens`
  ADD CONSTRAINT `tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `users_profiles`
--
ALTER TABLE `users_profiles`
  ADD CONSTRAINT `users_profiles_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`profile_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `users_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE NO ACTION;

--
-- Filtros para la tabla `warehouses`
--
ALTER TABLE `warehouses`
  ADD CONSTRAINT `warehouses_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`address_id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `warehouses_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `providers` (`provider_id`) ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
