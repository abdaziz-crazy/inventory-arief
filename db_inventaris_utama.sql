-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 05:32 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_inventaris_utama`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `aksi` varchar(40) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `barangs`
--

CREATE TABLE `barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `stok` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `stok_minimum` int(10) UNSIGNED NOT NULL DEFAULT 10,
  `harga` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barangs`
--

INSERT INTO `barangs` (`id`, `kode`, `nama`, `kategori_id`, `stok`, `stok_minimum`, `harga`, `gambar`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'BRG-00001', 'ASUS VivoBook 14', 1, 15, 10, 8500000, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(2, 'BRG-00002', 'Logitech G733', 2, 8, 10, 2500000, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(3, 'BRG-00003', 'Keychron K6', 2, 12, 10, 1800000, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(4, 'BRG-00004', 'Eiger Backpack 30L', 3, 6, 10, 450000, NULL, '2026-11-18 18:02:20', '2026-12-15 18:03:46', NULL),
(5, 'BRG-00005', 'Samsung Galaxy A05', 1, 20, 10, 1999000, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(6, 'BRG-00006', 'Mouse Logitech M331', 2, 25, 10, 250000, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(7, 'BRG-00007', 'Monitor LG 24 inci', 1, 9, 10, 1750000, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(8, 'BRG-00008', 'Kursi Gaming', 4, 4, 10, 1450000, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(9, 'BRG-00009', 'Pulpen Standard AE7', 5, 60, 10, 3500, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(10, 'BRG-00010', 'Buku Tulis Sidu', 5, 45, 10, 5000, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(11, 'BRG-00011', 'Kaos Polos Hitam', 3, 18, 10, 65000, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(12, 'BRG-00012', 'Air Mineral 600 ml', 7, 78, 10, 4000, NULL, '2026-11-18 18:02:20', '2026-12-15 18:13:45', NULL),
(13, 'BRG-00013', 'Kopi Sachet Kapal Api', 7, 0, 10, 2000, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(14, 'BRG-00014', 'Mi Instan Goreng', 6, 70, 10, 3500, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(15, 'BRG-00015', 'Powerbank 10000 mAh', 1, 0, 10, 180000, NULL, '2026-11-18 18:02:20', '2026-11-18 18:02:20', NULL),
(16, 'BRG-A2BUDL', 'Drink Bang bang', 7, 10, 3, 7000, NULL, '2026-12-09 19:36:06', '2026-12-09 19:36:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-73c3b90a09d3770f6df9019231c564b9d2019219', 'i:10;', 1797423224),
('laravel-cache-73c3b90a09d3770f6df9019231c564b9d2019219:timer', 'i:1797423224;', 1797423224),
('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:1;', 1797422237),
('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1797422237;', 1797422237),
('laravel-cache-zaproxy@example.com|192.168.56.101', 'i:4;', 1797422811),
('laravel-cache-zaproxy@example.com|192.168.56.101:timer', 'i:1797422811;', 1797422811),
('laravel-cache-zaproxy@example.com0w45pz4p|192.168.56.101', 'i:1;', 1797422303),
('laravel-cache-zaproxy@example.com0w45pz4p|192.168.56.101:timer', 'i:1797422303;', 1797422303);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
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
-- Table structure for table `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'Elektronik', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(2, 'Aksesoris', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(3, 'Fashion', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(4, 'Perabot', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(5, 'Alat Tulis', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(6, 'Makanan', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(7, 'Minuman', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(8, 'Lainnya', '2026-11-18 18:02:20', '2026-11-18 18:02:20');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_18_000001_add_role_to_users_table', 1),
(5, '2026_11_18_000002_create_kategoris_table', 1),
(6, '2026_11_18_000003_create_barangs_table', 1),
(7, '2026_11_18_000004_create_stok_logs_table', 1),
(8, '2026_11_19_000001_create_pesanans_tables', 2),
(9, '2026_12_02_000001_add_soft_deletes_to_barangs_and_users', 3),
(10, '2026_12_03_000001_create_activity_logs_table', 4),
(11, '2026_12_11_000001_add_two_factor_to_users_table', 5),
(12, '2026_12_11_000002_add_terms_accepted_at_to_users_table', 6),
(13, '2026_12_16_000002_add_payment_to_pesanans_table', 7),
(14, '2026_12_16_000003_add_email_two_factor', 8);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pesanans`
--

CREATE TABLE `pesanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(20) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total` bigint(20) UNSIGNED NOT NULL,
  `kode_unik` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `total_bayar` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'menunggu',
  `status_bayar` varchar(20) NOT NULL DEFAULT 'belum_bayar',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `batas_bayar` timestamp NULL DEFAULT NULL,
  `kunci_bayar` bigint(20) UNSIGNED DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `bukti_hash` char(64) DEFAULT NULL,
  `dibayar_at` timestamp NULL DEFAULT NULL,
  `diverifikasi_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `catatan_bayar` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_items`
--

CREATE TABLE `pesanan_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `harga` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL,
  `subtotal` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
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
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1zarGWvuyKdYcadQzuF1pNAw1EA6iEbA4JP3ktK0', NULL, '192.168.56.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbnBYY20xRlFXbDFkQ3N6ZVhweU5uVTBWRzEzVEZFOVBTSXNJblpoYkhWbElqb2lkVm96UTBWRFEwMTJNMU5PWW5CRGEwMTFiRXBvVmsxT01IaDRXR3BIVW5oSFZ6SjZXRE0xVGtwcGNIWktkREk0YVRNM1kxazFPRVZvWlZOUVlqQnlhM2hWU25CVmJHaGFMMjUyUVdaNVVtczNSM1JUVFdnd1RFOUdkSHBETTBWYWNXczNOVkpaYzBsaVJYbERiblptZW1SU01uSjZMMHN5U3poTVIxWkxWWEpEWWpOeWMxcFJkeTlMYmtzM1pESmlOR2RFV1ZZdmF6UXdaSE54TTFWcmNUTjFWWHBRUldaMk9FcGlWVkV2Vm1KTVYwaHVVVTQ0VlhjNWJXaG9aRGhYUlRNelp6TXlaR2N6UTJSTFkwdFhWWE0zWVd4MFRtZEplbEpFZEVWaFVqTkpTWGN6TkU1TFVUWTJNblJ1WVhWeFRqaHpVMlZoU2k5MGFFWXZiR1UwUTFWdWNrVTBOSGhDTlhCUFMxSkplRFY0ZFhKeFZXOVhhMEpKYmtKNWJFOHllR2RvVVhrMkwwRk1VbmM5SWl3aWJXRmpJam9pTm1Rek5tTTBNalF5WkdJeE1UTTNNR013WkRZMk1ESTFNVEJoTXpZd09Ea3haRFkzWlRKbE1EY3dZVGt3TVRNM05qYzFNRGxrTXpNd1lUTTNaRFl5TlNJc0luUmhaeUk2SWlKOQ==', 1797422754),
('3xdfv4vR0I5ePdCSXfSVi4usQoA2yvAG9Mwt37pj', NULL, '192.168.56.101', 'Mozilla/5.0 (X11; Linux x86_64; rv:140.0) Gecko/20100101 Firefox/140.0', 'ZXlKcGRpSTZJa3RSTjJ0T2EyMVRNREpZTnpoNVEzQndaMjV5U2tFOVBTSXNJblpoYkhWbElqb2laWHBCV201V1JqUlhZbTlEVlRWTlpFeGhiREZoYVhCVFowOW1RakJHWm1KMFFYTnBTWHB3VFRZellWUmpjRlIxUVRsQmNFbFdhVXQzZFV0YWFXYzNSVEJVVVUxV2JYb3ZZMUpPVTJsWmJWVkJhM2RtVnpCdlFqVm5kMFV5WWk4M01rcE9TVTFaTnpadlRXOWthR2x2UVVaTlZVUk1XVVIxS3pnMU0wOWtTazEzYVVWNVdFOXJLM0pGU0V4U2RsSnBiREZzVVVKeFJIQkpaM2g0U210a2MzQmtTakZMVDFscGJXUTJiMnM1Tkhwb09XcE9kWEZRUW5Zd1pVVmtWVVI2YWtSTmVVRnhXbUZrU0ZkUGRqSlFjU3RyY1RKRVlrTTRkVUp4YlcxTFZIUmhZMWRpUWs1MGEwSXJSVDBpTENKdFlXTWlPaUkyTTJVNE9HVTNaRGN6TnpNd01ETmxNR1V4WmpSaFpqVTJNRGxsWkRoak1qaGtOamN6TkdKak16WTVNamd4TnpZeU1tRmlNMlUwTXpjM016QXpaRE0ySWl3aWRHRm5Jam9pSW4wPQ==', 1797421854),
('6ZdnisqG146JOETJHCfsHGNL4JM4MWTdR6BXkTBQ', NULL, '192.168.56.101', 'Mozilla/5.0 (X11; Linux x86_64; rv:140.0) Gecko/20100101 Firefox/140.0', 'ZXlKcGRpSTZJamxHVUNzelQwVk5ha3huVGtsdmFWbExWalZrVWxFOVBTSXNJblpoYkhWbElqb2lTekpIUzFCQ1N6WnRZbm8zWVRaRVRrSkZhRTVJVXpSbVJYcEhTVWMwVkZWMGJWRkZlVzUyVTNKRmVWTm1TMHBvY0VkSFZWcGhTbUl3Y0dWR1J6aE9kVzVTVTJaSE1HcEdWMHhyUW05UWNEQTVaM0Y1V0hST1ZsbFZkMHhpZG1WaGNERnVWR3RvYVRsdE9UTjZUell4TkZGR05WTkdNREp4WjJjMVJUTjFSRmx6VjBjNE9YbDRSVzFhUTNKWlptVkZaSFkyTlVRclIxZEZOakZaZW5SNFVWRTBhRE5YVm5obVdrOHhWek5vY0ZSYVVtRkVjM2wxUW5wc1RDdHhibXh6VVdjdk1qSlFSa0pwVW5oMVRFTm9SbFZCWlc4eGNHRktSM2xIUm1OaE4waDNOSG92T0hkS2NGRnlUVDBpTENKdFlXTWlPaUpqTXpFM01XUTRaVGt3WW1NM1ptUTFNekV3WkRFeE0yRmpNR1E1T1RRNVltTXdNemM0TUdZM056UmxNR1ExT0dZNFlXRmpZVEF6WldVM05HTTFZalV6SWl3aWRHRm5Jam9pSW4wPQ==', 1797422852),
('EztcvVQN0NnOOxhW1NAvKQaLAcO7Kzwr5IvrsAJX', NULL, '192.168.56.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJakk1TUVkVGFVMTBja0ZsVVRaUGVHd3pMMjVJYUdjOVBTSXNJblpoYkhWbElqb2lOV3RIVUUxNVNFaENNbkp1VDJGb1prbDRhVFIyTURsRGFscExPR3h1TW5WYVVESmxVMXBaYzFnck4zY3piSFJNVGpoQ1FtVnhZVFZNWldRMWVGRnlXVTk2UkZwMVdIZGtjSFE1TlhGWGIxZHJaRTl1VGpaaEswUjJjV2hHZEVvMk9IaHdlbUZ1VG1oV05uTTRhbmQwU3paVVVUTXlRME14VlRsUFpFTjNUVGgzVVdKVGEwWXJiR1pWV1hkaVdVUm5WbXhTTkhSbFNGWlhNMHhoYVROeWVWQTVjbXR6VW5ack0yMUhNbXRPZFdkVFFuZzFUVlZPTTI5MmMzUlBiSGMxVmsxTU4xSnJSMWwwV1RBMWNFUkJjRVV6YzFsblVESnhWRGM1YjBscUwyOUVabnBhY1ZVelNuWllUeTlrUjNGR2JtSkVNWGgxWTFvemJraDFUSEpUTkNJc0ltMWhZeUk2SWpCa01qQmxaakl3WWpWbU5URmpNak14WXpoaE0yUmxNMkUwTkRRelpEQmlNRGRrTWpOaVl6Rm1OalZrT1RBMFlUTXlaR05rT1dZNU9Ea3pNakkwT1dNaUxDSjBZV2NpT2lJaWZRPT0=', 1797421960),
('pCtfKsEZWHTNoyaZptxs1Rcj0M6AtCJK7in5D9sQ', NULL, '192.168.56.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJblZDVlhoMlVXRlJjbWR3ZDFFNUt6ZExaMVUzUm1jOVBTSXNJblpoYkhWbElqb2lOR3hsYXpnck5uRlVZbVpEWjA5WGRUaG9kR2RWUVd0SFRWWnNTRXBYTjJjcmVIRjZZM1JqWm5KVlNIQlBOR2QzVWxCS05GRlNObkY2WlhvNWQzRXhLelJYZFVSYVNGUkNSSE5OTVU1NldrdHZja3RNS3poR1VVbDBORkZxY0RWMVRXNVJSM1YwWkZGU05uVjRaa05DZFc1Tk4wSTRiWE13YUhGd04zUmlSSHB1WjB4aWFVUndVbWRLWkZCMlYxTlhkRzFXVGtveE5FOVVXVEJ2ZG1sa1kySXZRa2cyZEZCaFZDdFlXakpUTDJKNlNXSk1MM0JLYlVsb1ZHOXJNMkpyTldNNVpuaGljbGRQTlROQlVESTNVRnBEZFRaSGVVcFRhVEZKTkZGclYxZGlaMUUwTm1SUWFURjZkRVo2TVdkR2NHZHhXRXBaVTB4blJGVkJXREZPVFVOQ09XWTRhaXROV1ZkQ2VYRlliVWwxTUdGM2RtWnBaR1JyVWtnclRGQjZUMkpXTUZWaE0wNW1NbXQ0VjJKdWFuWlJkelJvUkZkQmEzUndRMU55WWxnaUxDSnRZV01pT2lJNFpURmlaRGRqWXpFelpUVXpaamhtWTJZNE56SXlNRGxrTXpNeE9EaGlORGcwTXpZeU1UTTJOamMyT0RVMlpXUm1ZMk0xT1dRMFkyUmlNVEppTURsa0lpd2lkR0ZuSWpvaUluMD0=', 1797421960),
('VEYOBf1z61pf6oJG6Gx9YWn7rMTrH4bSWjipy3cW', NULL, '192.168.56.101', 'Mozilla/5.0 (X11; Linux x86_64; rv:140.0) Gecko/20100101 Firefox/140.0', 'ZXlKcGRpSTZJbmR3YTJ4d1YydHZUalY0YVdSRFdtbGphMFl2Y1VFOVBTSXNJblpoYkhWbElqb2lSelJYY0ZoQkwxRnNaR1JHVDJSMU1qZHlTbkZ2TUhJeU1UTXljREp0TWtkaFF5czViR1ZpYm1JMmRVMW1ZbTAzTVZrdlVsWnBXblpCYjIxbWVIZzJNRnA2VERsVFIwYzVjMmRNTkcxdU5HcGtiVFF6TTBaSkszZEtMMVYyTTBoMk9YRjFPV2hFWm5oa2NsZFRVRnBtUVVkS2NGaERkblZXVm1ZeVFtaE1Ua1VpTENKdFlXTWlPaUl6T0dRME0ySTBPR0l6TWpGa1pXWXpaR1ppWmpSa1lXRTBOelptWkdNeFl6SmxOREpoWldFMk5tSTJNRGRqTURka09ERmxOR0ZoTkRWaE5UUXlaalppSWl3aWRHRm5Jam9pSW4wPQ==', 1797422743),
('xKgRPIWyxddBf5VKt0O3OuXu44nb4jN9zUYCibGl', NULL, '192.168.56.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJazVDTTFGWFl6VkhTSEV5UkdOVFVFTjVaVzV6VTFFOVBTSXNJblpoYkhWbElqb2laRzFrVjB4VWRHTmxNSGgxUkd4WlkwTm5Oa2RxVVV4YU9GbEJiMU5qYzBZMk9EVkdVVWhIYlZCSE56SkdjbEZUZFVaR1pUVjJOMGRsT0VoelVHWXlRMDlVUjIxMlVuZDFhMkZZUW1kQ05WaGxhMU5HY1dONWEyMW9NbTFITTBOa1FqaHRTbTVrTldORWN6QTViMnhUUjBSNmNUWndkWGxEYW5GM1EyMXFWMHBZVkhoa1NEZEtjbFkwUlZKYVFUQTFSSFZZU21WVlRqTlpjRk4xTjJ4dk56Sk1SMDlEVFRkNFZsWkhVMHRYZWtoRlJsbGxNRWx2VkZGYVl6QnJURWRtWWs1aWJuVm9USGhYZUV0U1pFSTJhaXR2TnpSRVZuVTVjMWhwTkZNck4xaDBUVE5zVWtwRlJDOXlTMHhhVWxWNVVHdEdXRWRNZDA5M1RUWlBPWEZ6ZERkbmIxcGhia0lyVlRSbWEyWnJlRmhEUlRCcVVETXJRblJyTm1kUVVFbDBXVzlqZG1wWlQxWTNXWEZHVldWR1VFTkZjWFJGWkRNMFdFaEZNbmhpY0V3aUxDSnRZV01pT2lJeU9ESmhPRFZpTTJObFpqSXdOR00wWTJSbE4yUmhOVFl5TkRobVpEQTNNemt5TVdZelkySTFaR0ZqTlRBd09EVTVNbUl3WTJWaE56WmxaV1JqWVRobUlpd2lkR0ZuSWpvaUluMD0=', 1797421961),
('zlZEeSfVWoEOBRXiYw2liVb0tSambCaHwVvQoFq3', NULL, '192.168.56.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbEZqZERKYVdtWlFOQzl4Y20xS1ZHd3hhell4TVhjOVBTSXNJblpoYkhWbElqb2lXVkI1UTFCNFVrdDRSWEpZUW0wME5tZFROVUZJVjFSV1dTOVpaWGwzVnpOSmIydFVOMWRZYTNKS09IZEVZMEV4ZG1FdmNWTnViM2RRYUVWa05VaHpRbUpXYkVoS1IyeDZNM1JaTlV4dVQyb3ZhVEV2YmpOS2JUVnZiMEZHVGtaSWQxb3lTell3ZGxoWU9VUXpOSEk1ZEVsaVVHbHZUbEJEWTNsNlJtMWtUMmhTVEdKUlMzQlFVbUkyWjJ0R09YTlNRa3hMTVZKbWFrSm9UbUY1YkdOMFNISlhhV1JpV0ROMU1rTm5WVGhaZGpaMldEaGhXRmRKUjA5cGNYTXJVRUZ2VFdGMFYzcFlPRFZ3UTFobUsxUnpURTlaVG5GdWVYaHpaaTlTTWpCbFozSmpiWGt6TlhkMk5USmpjVzVwWTNwM1ZpOHdSVXN5V1dwblIxY3dkVU5hT1cxU1JtSlRNMWxKWjJwVVdWZEpRVkF3T1d0V00yVXZhRTFoWWxaS1pVOWFWVTh5YzFkQmQwUjJZV3M5SWl3aWJXRmpJam9pTmpjMVl6UTNZelUzTjJZNFl6TTFaVEl6TmpBNU1qVm1OVEE1TVRWallqZGxNRGczT0Raa01qVm1ZalE0T0RZeFpUTXdOMlJoT1dZMU9HSTFObUkxTlNJc0luUmhaeUk2SWlKOQ==', 1797421959);

-- --------------------------------------------------------

--
-- Table structure for table `stok_logs`
--

CREATE TABLE `stok_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `perubahan` int(11) NOT NULL,
  `stok_setelah` int(10) UNSIGNED NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stok_logs`
--

INSERT INTO `stok_logs` (`id`, `barang_id`, `user_id`, `perubahan`, `stok_setelah`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 15, 15, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(2, 2, 2, 8, 8, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(3, 3, 2, 12, 12, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(4, 4, 2, 6, 6, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(5, 5, 2, 20, 20, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(6, 6, 2, 25, 25, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(7, 7, 2, 9, 9, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(8, 8, 2, 4, 4, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(9, 9, 2, 60, 60, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(10, 10, 2, 45, 45, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(11, 11, 2, 18, 18, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(12, 12, 2, 80, 80, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(13, 14, 2, 70, 70, 'Stok awal', '2026-11-18 18:02:20', '2026-11-18 18:02:20'),
(14, 16, 1, 10, 10, 'Barang baru', '2026-12-09 19:36:06', '2026-12-09 19:36:06'),
(15, 4, 3, -1, 5, 'Pembelian PSN-LTJTZFJ2', '2026-12-15 04:43:22', '2026-12-15 04:43:22'),
(16, 4, 3, -1, 4, 'Pembelian PSN-OLR5BUAJ', '2026-12-15 04:52:12', '2026-12-15 04:52:12'),
(17, 12, 3, -1, 79, 'Pembelian PSN-LZT3DHBN', '2026-12-15 18:03:40', '2026-12-15 18:03:40'),
(18, 12, 3, 1, 80, 'Pembatalan PSN-LZT3DHBN', '2026-12-15 18:03:43', '2026-12-15 18:03:43'),
(19, 4, 3, 1, 5, 'Pembatalan PSN-OLR5BUAJ', '2026-12-15 18:03:45', '2026-12-15 18:03:45'),
(20, 4, 3, 1, 6, 'Pembatalan PSN-LTJTZFJ2', '2026-12-15 18:03:46', '2026-12-15 18:03:46'),
(21, 12, 3, -1, 79, 'Pembelian PSN-DIAZZU8U', '2026-12-15 18:12:50', '2026-12-15 18:12:50'),
(22, 12, 3, -1, 78, 'Pembelian PSN-N5NS0LDN', '2026-12-15 18:13:45', '2026-12-15 18:13:45');

-- --------------------------------------------------------

--
-- Table structure for table `two_factor_codes`
--

CREATE TABLE `two_factor_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `code_hash` char(64) NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `expires_at` timestamp NOT NULL,
  `sent_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `terms_accepted_at` timestamp NULL DEFAULT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `two_factor_method` varchar(10) DEFAULT NULL,
  `two_factor_last_step` bigint(20) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `terms_accepted_at`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `two_factor_method`, `two_factor_last_step`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Super Admin', 'superadmin@kios.test', NULL, '$2y$12$yyVU4penVLiE.iu9F6/H/eDna4bBasXz20LHjIuIlCzuFspvMa8Fq', 'super_admin', 1, NULL, 'eyJpdiI6InM4OGFiMEMycmp0N1pzQkRzd2p0eXc9PSIsInZhbHVlIjoiY213bHR1VmU5ZEpHOXI5SXJjZ3N6SW13ckFSOXp5Skt4RWx2V2tBVkNpc2dIZzZscEJhVFVSSHBmcG01TGQzUCIsIm1hYyI6IjdhNGI4MzllMTdjNDQxZWU1YmE2NjY2Y2ZhNzg0Y2FkMzY1YWE3YzFkMDg5ZjFjNGY2YmUxNjJlNDZlZWI1M2YiLCJ0YWciOiIifQ==', '[\"$2y$12$p79pVe9VT7uIW9ay8qHP8eQehv.jHhLiVqVjWnvXzCngwhJXKX3dG\",\"$2y$12$whGkWWVYTvW7L\\/jNhABd2eiclifovpZSwVptD7TORELSgIc1UmTNi\",\"$2y$12$6bq33v3gQ8HbU8f4kqZ7zuuVGJyLlzIoFLRa818IxgJFFYBadrndK\",\"$2y$12$wYqxAcPalIG3dZt.kfyYHO0kScUB0iS.LFup6Nolmg3DUacRPcU5e\",\"$2y$12$G986NCemyuHMz9G8M8\\/S7uNkmRg6TbezEgSJLoejvZV2PnVShGT7m\",\"$2y$12$KRU7MrqZE0FfMwJPR9jLb.C8LIJHWwKFHj80t2.Z\\/THHlxTLy1W6S\",\"$2y$12$hWdOuuE1KNJS9iliHa8i4.h1sYwu0lr.FVRllclaGwY5RrxGxrLEy\",\"$2y$12$Fq9DuyiyaYGVbIHC2S9ZfO6sMRsYZ2mRn7vDxXdPo.u73.\\/uG6kBe\"]', '2026-12-14 05:09:31', 'app', 59908458, NULL, '2026-11-18 18:02:19', '2026-12-14 05:09:31', NULL),
(2, 'Admin', 'admin@kios.test', NULL, '$2y$12$o54NfzHBzHOKAfLbL0hfuuLjj7RPoKYbsC4rJRdDYGNk..SnkJNL2', 'admin', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-18 18:02:19', '2026-12-14 05:01:16', NULL),
(3, 'User', 'user@kios.test', NULL, '$2y$12$jDN.auOM9GrRQ5hV52Q20.ao4t.DP7PAUTTDv3/KhTNrc2ng23rA6', 'user', 1, '2026-12-15 18:03:32', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-18 18:02:20', '2026-12-15 18:03:32', NULL),
(4, 'Bagas', 'bagas@gmail.com', NULL, '$2y$12$PJORy5QnPU/nn0gDYY/j1.7oezmvF6E2hWK1t67u53PyHauxKeqJS', 'user', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-14 05:18:54', '2026-12-14 05:18:54', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`),
  ADD KEY `activity_logs_aksi_created_at_index` (`aksi`,`created_at`);

--
-- Indexes for table `barangs`
--
ALTER TABLE `barangs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barangs_kode_unique` (`kode`),
  ADD KEY `barangs_kategori_id_foreign` (`kategori_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `kategoris`
--
ALTER TABLE `kategoris`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategoris_nama_unique` (`nama`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pesanans`
--
ALTER TABLE `pesanans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pesanans_kode_unique` (`kode`),
  ADD UNIQUE KEY `pesanans_kunci_bayar_unique` (`kunci_bayar`),
  ADD UNIQUE KEY `pesanans_bukti_hash_unique` (`bukti_hash`),
  ADD KEY `pesanans_user_id_foreign` (`user_id`),
  ADD KEY `pesanans_diverifikasi_oleh_foreign` (`diverifikasi_oleh`),
  ADD KEY `pesanans_total_bayar_index` (`total_bayar`);

--
-- Indexes for table `pesanan_items`
--
ALTER TABLE `pesanan_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_items_pesanan_id_foreign` (`pesanan_id`),
  ADD KEY `pesanan_items_barang_id_foreign` (`barang_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stok_logs`
--
ALTER TABLE `stok_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stok_logs_barang_id_foreign` (`barang_id`),
  ADD KEY `stok_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `two_factor_codes`
--
ALTER TABLE `two_factor_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `two_factor_codes_user_id_index` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `barangs`
--
ALTER TABLE `barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pesanans`
--
ALTER TABLE `pesanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pesanan_items`
--
ALTER TABLE `pesanan_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `stok_logs`
--
ALTER TABLE `stok_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `two_factor_codes`
--
ALTER TABLE `two_factor_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `barangs`
--
ALTER TABLE `barangs`
  ADD CONSTRAINT `barangs_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`);

--
-- Constraints for table `pesanans`
--
ALTER TABLE `pesanans`
  ADD CONSTRAINT `pesanans_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pesanans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan_items`
--
ALTER TABLE `pesanan_items`
  ADD CONSTRAINT `pesanan_items_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pesanan_items_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stok_logs`
--
ALTER TABLE `stok_logs`
  ADD CONSTRAINT `stok_logs_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stok_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `two_factor_codes`
--
ALTER TABLE `two_factor_codes`
  ADD CONSTRAINT `two_factor_codes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
