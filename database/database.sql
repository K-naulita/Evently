-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.0.41 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Membuang struktur basisdata untuk evently
CREATE DATABASE IF NOT EXISTS `evently` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `evently`;

-- membuang struktur untuk table evently.activity_logs
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `activity` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.activity_logs: ~2 rows (lebih kurang)
INSERT INTO `activity_logs` (`id`, `user_id`, `activity`, `description`, `ip_address`, `created_at`) VALUES
	(2, 1, 'user.create', 'User #7 staff@evently.test', '127.0.0.1', '2026-12-11 18:53:35'),
	(3, 2, 'staff.assign', 'Panitia staff@evently.test -> acara #1', '127.0.0.1', '2026-12-11 18:54:52');

-- membuang struktur untuk table evently.attendees
CREATE TABLE IF NOT EXISTS `attendees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_item_id` bigint unsigned NOT NULL,
  `holder_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `holder_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `holder_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attendees_booking_item_id_foreign` (`booking_item_id`),
  CONSTRAINT `attendees_booking_item_id_foreign` FOREIGN KEY (`booking_item_id`) REFERENCES `booking_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.attendees: ~2 rows (lebih kurang)
INSERT INTO `attendees` (`id`, `booking_item_id`, `holder_name`, `holder_email`, `holder_phone`, `created_at`, `updated_at`) VALUES
	(1, 3, 'Customer', 'customer@evently.test', '0811111111', '2026-12-11 12:02:52', '2026-12-11 12:02:52'),
	(2, 4, 'Customer', 'customer@evently.test', '0811111111', '2026-12-11 12:05:20', '2026-12-11 12:05:20');

-- membuang struktur untuk table evently.attendee_answers
CREATE TABLE IF NOT EXISTS `attendee_answers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `attendee_id` bigint unsigned NOT NULL,
  `event_question_id` bigint unsigned NOT NULL,
  `answer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attendee_answers_attendee_id_foreign` (`attendee_id`),
  KEY `attendee_answers_event_question_id_foreign` (`event_question_id`),
  CONSTRAINT `attendee_answers_attendee_id_foreign` FOREIGN KEY (`attendee_id`) REFERENCES `attendees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendee_answers_event_question_id_foreign` FOREIGN KEY (`event_question_id`) REFERENCES `event_questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.attendee_answers: ~0 rows (lebih kurang)

-- membuang struktur untuk table evently.bookings
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `event_id` bigint unsigned NOT NULL,
  `subtotal` int unsigned NOT NULL,
  `service_fee` int unsigned NOT NULL DEFAULT '0',
  `tax` int unsigned NOT NULL DEFAULT '0',
  `total_amount` int unsigned NOT NULL,
  `status` enum('Pending','Paid','Expired','Cancelled','Refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `expired_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `payment_method` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `terms_accepted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_booking_code_unique` (`booking_code`),
  KEY `bookings_user_id_foreign` (`user_id`),
  KEY `bookings_event_id_foreign` (`event_id`),
  KEY `bookings_status_index` (`status`),
  KEY `bookings_expired_at_index` (`expired_at`),
  CONSTRAINT `bookings_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`),
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.bookings: ~4 rows (lebih kurang)
INSERT INTO `bookings` (`id`, `booking_code`, `user_id`, `event_id`, `subtotal`, `service_fee`, `tax`, `total_amount`, `status`, `expired_at`, `created_at`, `updated_at`, `payment_method`, `paid_at`, `terms_accepted_at`) VALUES
	(1, 'EVT-2M2KBIFD', 3, 4, 0, 0, 0, 0, 'Pending', '2026-12-11 19:11:33', '2026-12-11 11:56:33', '2026-12-11 11:56:33', NULL, NULL, NULL),
	(2, 'EVT-8DHTJEZK', 3, 4, 0, 0, 0, 0, 'Pending', '2026-12-11 19:11:54', '2026-12-11 11:56:54', '2026-12-11 11:56:54', NULL, NULL, NULL),
	(3, 'EVT-EUMTZHQH', 3, 3, 150000, 5000, 0, 155000, 'Paid', '2026-12-11 19:12:06', '2026-12-11 11:57:06', '2026-12-11 12:02:59', 'qris', '2026-12-11 12:02:59', '2026-12-11 12:02:52'),
	(4, 'EVT-VPACD3TS', 3, 1, 0, 0, 0, 0, 'Paid', '2026-12-11 19:20:09', '2026-12-11 12:05:09', '2026-12-11 12:05:20', 'free', '2026-12-11 12:05:20', '2026-12-11 12:05:20');

-- membuang struktur untuk table evently.booking_items
CREATE TABLE IF NOT EXISTS `booking_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned NOT NULL,
  `ticket_type_id` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL,
  `unit_price` int unsigned NOT NULL,
  `subtotal` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_items_booking_id_foreign` (`booking_id`),
  KEY `booking_items_ticket_type_id_foreign` (`ticket_type_id`),
  CONSTRAINT `booking_items_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_items_ticket_type_id_foreign` FOREIGN KEY (`ticket_type_id`) REFERENCES `ticket_types` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.booking_items: ~4 rows (lebih kurang)
INSERT INTO `booking_items` (`id`, `booking_id`, `ticket_type_id`, `quantity`, `unit_price`, `subtotal`) VALUES
	(1, 1, 4, 2, 0, 0),
	(2, 2, 4, 2, 0, 0),
	(3, 3, 3, 1, 150000, 150000),
	(4, 4, 1, 1, 0, 0);

-- membuang struktur untuk table evently.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.cache: ~0 rows (lebih kurang)

-- membuang struktur untuk table evently.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.cache_locks: ~0 rows (lebih kurang)

-- membuang struktur untuk table evently.check_ins
CREATE TABLE IF NOT EXISTS `check_ins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `e_ticket_id` bigint unsigned NOT NULL,
  `event_session_id` bigint unsigned NOT NULL,
  `staff_id` bigint unsigned NOT NULL,
  `gate` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `checkin_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `check_ins_e_ticket_id_event_session_id_unique` (`e_ticket_id`,`event_session_id`),
  KEY `check_ins_event_session_id_foreign` (`event_session_id`),
  KEY `check_ins_staff_id_foreign` (`staff_id`),
  CONSTRAINT `check_ins_e_ticket_id_foreign` FOREIGN KEY (`e_ticket_id`) REFERENCES `e_tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `check_ins_event_session_id_foreign` FOREIGN KEY (`event_session_id`) REFERENCES `event_sessions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `check_ins_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.check_ins: ~1 rows (lebih kurang)
INSERT INTO `check_ins` (`id`, `e_ticket_id`, `event_session_id`, `staff_id`, `gate`, `checkin_time`) VALUES
	(1, 2, 1, 7, 'Gerbang A', '2026-12-11 19:06:28');

-- membuang struktur untuk table evently.events
CREATE TABLE IF NOT EXISTS `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organizer_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `mode` enum('offline','online') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'offline',
  `venue` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `age_limit` tinyint unsigned NOT NULL DEFAULT '0',
  `terms` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Draft','Pending Review','Published','Sold Out','Finished','Cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Draft',
  `review_status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `max_per_account` tinyint unsigned NOT NULL DEFAULT '4',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `review_note` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_slug_unique` (`slug`),
  KEY `events_organizer_id_foreign` (`organizer_id`),
  KEY `events_category_id_foreign` (`category_id`),
  CONSTRAINT `events_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`),
  CONSTRAINT `events_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `organizer_profiles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.events: ~4 rows (lebih kurang)
INSERT INTO `events` (`id`, `organizer_id`, `category_id`, `title`, `slug`, `description`, `mode`, `venue`, `city`, `start_date`, `age_limit`, `terms`, `status`, `review_status`, `max_per_account`, `created_at`, `updated_at`, `deleted_at`, `review_note`) VALUES
	(1, 1, 1, 'Seminar AI Nasional', 'seminar-ai-nasional', 'Acara seru untuk semua. Deskripsi contoh.', 'offline', 'Gedung Utama', 'Surabaya', '2026-12-13 15:00:00', 0, 'Dilarang membawa barang berbahaya.', 'Published', 'approved', 4, '2026-12-11 10:53:31', '2026-12-11 10:53:31', NULL, NULL),
	(2, 1, 2, 'Workshop Laravel', 'workshop-laravel', 'Acara seru untuk semua. Deskripsi contoh.', 'offline', 'Gedung Utama', 'Surabaya', '2026-12-14 15:00:00', 0, 'Dilarang membawa barang berbahaya.', 'Published', 'approved', 4, '2026-12-11 10:53:31', '2026-12-11 10:53:31', NULL, NULL),
	(3, 1, 4, 'Konser Kampus Manis', 'konser-kampus-manis', 'Acara seru untuk semua. Deskripsi contoh.', 'offline', 'Gedung Utama', 'Malang', '2026-12-16 15:00:00', 0, 'Dilarang membawa barang berbahaya.', 'Published', 'approved', 4, '2026-12-11 10:53:31', '2026-12-11 10:53:31', NULL, NULL),
	(4, 1, 5, 'Bazar Permen', 'bazar-permen', 'Acara seru untuk semua. Deskripsi contoh.', 'offline', 'Gedung Utama', 'Surabaya', '2026-12-12 15:00:00', 0, 'Dilarang membawa barang berbahaya.', 'Published', 'approved', 4, '2026-12-11 10:53:31', '2026-12-11 10:53:31', NULL, NULL);

-- membuang struktur untuk table evently.event_categories
CREATE TABLE IF NOT EXISTS `event_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.event_categories: ~5 rows (lebih kurang)
INSERT INTO `event_categories` (`id`, `category_name`, `slug`) VALUES
	(1, 'Seminar', 'seminar'),
	(2, 'Workshop', 'workshop'),
	(3, 'Kompetisi', 'kompetisi'),
	(4, 'Konser', 'konser'),
	(5, 'Bazar', 'bazar');

-- membuang struktur untuk table evently.event_questions
CREATE TABLE IF NOT EXISTS `event_questions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('text','select') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `options` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `event_questions_event_id_foreign` (`event_id`),
  CONSTRAINT `event_questions_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.event_questions: ~0 rows (lebih kurang)

-- membuang struktur untuk table evently.event_sessions
CREATE TABLE IF NOT EXISTS `event_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sesi utama',
  `starts_at` datetime NOT NULL,
  `ends_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `event_sessions_event_id_foreign` (`event_id`),
  CONSTRAINT `event_sessions_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.event_sessions: ~4 rows (lebih kurang)
INSERT INTO `event_sessions` (`id`, `event_id`, `title`, `starts_at`, `ends_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Sesi utama', '2026-12-13 15:00:00', NULL, '2026-12-11 11:23:40', '2026-12-11 11:23:40'),
	(2, 2, 'Sesi utama', '2026-12-14 15:00:00', NULL, '2026-12-11 11:23:40', '2026-12-11 11:23:40'),
	(3, 3, 'Sesi utama', '2026-12-16 15:00:00', NULL, '2026-12-11 11:23:40', '2026-12-11 11:23:40'),
	(4, 4, 'Sesi utama', '2026-12-12 15:00:00', NULL, '2026-12-11 11:23:40', '2026-12-11 11:23:40');

-- membuang struktur untuk table evently.event_staff
CREATE TABLE IF NOT EXISTS `event_staff` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `staff_id` bigint unsigned NOT NULL,
  `gate` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_staff_event_id_staff_id_unique` (`event_id`,`staff_id`),
  KEY `event_staff_staff_id_foreign` (`staff_id`),
  CONSTRAINT `event_staff_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `event_staff_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.event_staff: ~1 rows (lebih kurang)
INSERT INTO `event_staff` (`id`, `event_id`, `staff_id`, `gate`, `assigned_at`) VALUES
	(1, 1, 7, 'Gerbang A', '2026-12-11 18:54:52');

-- membuang struktur untuk table evently.e_tickets
CREATE TABLE IF NOT EXISTS `e_tickets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `attendee_id` bigint unsigned NOT NULL,
  `ticket_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Valid','Used','Cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Valid',
  `issued_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `e_tickets_attendee_id_unique` (`attendee_id`),
  UNIQUE KEY `e_tickets_ticket_code_unique` (`ticket_code`),
  UNIQUE KEY `e_tickets_qr_token_unique` (`qr_token`),
  CONSTRAINT `e_tickets_attendee_id_foreign` FOREIGN KEY (`attendee_id`) REFERENCES `attendees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.e_tickets: ~2 rows (lebih kurang)
INSERT INTO `e_tickets` (`id`, `attendee_id`, `ticket_code`, `qr_token`, `status`, `issued_at`) VALUES
	(1, 1, 'TKT-QH8EWMCY', 'VbZAV1pn2EZRzTLbeEah2ISXr6dnBomZs88FO9V0', 'Valid', '2026-12-11 19:02:59'),
	(2, 2, 'TKT-8FXV76UJ', 'AZCdv4N6OrG2LW4uGXbQDjW7L3qqw4Lt7IVMzcii', 'Valid', '2026-12-11 19:05:20');

-- membuang struktur untuk table evently.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.failed_jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table evently.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table evently.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.job_batches: ~0 rows (lebih kurang)

-- membuang struktur untuk table evently.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.migrations: ~7 rows (lebih kurang)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000001_create_cache_table', 1),
	(2, '0001_01_01_000002_create_jobs_table', 1),
	(3, '2026_12_09_000000_create_evently_core_tables', 1),
	(4, '2026_12_09_000001_create_event_questions_table', 1),
	(5, '2026_12_09_000002_add_payment_columns_to_bookings', 1),
	(6, '2026_12_11_000000_create_ticketing_tables', 2),
	(7, '2026_12_11_000100_add_organizer_registration_columns', 3);

-- membuang struktur untuk table evently.organizer_profiles
CREATE TABLE IF NOT EXISTS `organizer_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `org_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `verification_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `commission_type` enum('percent','flat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percent',
  `commission_value` decimal(10,2) NOT NULL DEFAULT '5.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `contact_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `legal_doc` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account_no` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `organizer_profiles_user_id_foreign` (`user_id`),
  CONSTRAINT `organizer_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.organizer_profiles: ~1 rows (lebih kurang)
INSERT INTO `organizer_profiles` (`id`, `user_id`, `org_name`, `verification_status`, `commission_type`, `commission_value`, `created_at`, `updated_at`, `verified_at`, `contact_phone`, `legal_doc`, `bank_name`, `bank_account_name`, `bank_account_no`) VALUES
	(1, 2, 'HMTC ITS', 'verified', 'percent', 5.00, '2026-12-11 10:53:31', '2026-12-11 10:53:31', NULL, NULL, NULL, NULL, NULL, NULL);

-- membuang struktur untuk table evently.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_role_name_unique` (`role_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.roles: ~4 rows (lebih kurang)
INSERT INTO `roles` (`id`, `role_name`, `description`) VALUES
	(1, 'admin', NULL),
	(2, 'organizer', NULL),
	(3, 'customer', NULL),
	(4, 'staff', NULL);

-- membuang struktur untuk table evently.ticket_types
CREATE TABLE IF NOT EXISTS `ticket_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int unsigned NOT NULL DEFAULT '0',
  `quota` int unsigned NOT NULL,
  `reserved_qty` int unsigned NOT NULL DEFAULT '0',
  `sold_qty` int unsigned NOT NULL DEFAULT '0',
  `sale_start` datetime NOT NULL,
  `sale_end` datetime NOT NULL,
  `max_per_order` tinyint unsigned NOT NULL DEFAULT '4',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`),
  KEY `ticket_types_event_id_foreign` (`event_id`),
  CONSTRAINT `ticket_types_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.ticket_types: ~4 rows (lebih kurang)
INSERT INTO `ticket_types` (`id`, `event_id`, `name`, `price`, `quota`, `reserved_qty`, `sold_qty`, `sale_start`, `sale_end`, `max_per_order`, `status`) VALUES
	(1, 1, 'Gratis', 0, 50, 0, 1, '2026-12-10 17:53:31', '2027-01-10 17:53:31', 4, 'active'),
	(2, 2, 'Regular', 75000, 50, 0, 0, '2026-12-10 17:53:31', '2027-01-10 17:53:31', 4, 'active'),
	(3, 3, 'Regular', 150000, 50, 0, 1, '2026-12-10 17:53:31', '2027-01-10 17:53:31', 4, 'active'),
	(4, 4, 'Gratis', 0, 50, 4, 0, '2026-12-10 17:53:31', '2027-01-10 17:53:31', 4, 'active');

-- membuang struktur untuk table evently.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel evently.users: ~4 rows (lebih kurang)
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `phone`, `status`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Admin', 'admin@evently.test', '$2y$12$Pu/ZkO5ajguPbYvlK6xxJuoXfof5VmtXNU5URmyg5PiToD3vViDsi', '0811111111', 'active', NULL, NULL, '2026-12-11 10:53:29', '2026-12-11 10:53:29'),
	(2, 2, 'Organizer', 'organizer@evently.test', '$2y$12$odofoynCc8cn4rraafPRj.AlUG8U3BOfAp13KjPfJM9/pMl0y1gUS', '0811111111', 'active', NULL, NULL, '2026-12-11 10:53:30', '2026-12-11 10:53:30'),
	(3, 3, 'Customer', 'customer@evently.test', '$2y$12$zHNfqOX7dY8Io1mIcY8k7.jcH372z8XSbQOyvuHSGpX9i7LyR/QHO', '0811111111', 'active', NULL, NULL, '2026-12-11 10:53:30', '2026-12-11 10:53:30'),
	(7, 4, 'staff', 'staff@evently.test', '$2y$12$6Yh2M3xCSQ85PotTn8CkeeoLaX9f0gCNdpmUlFj.PPNaNMrmYp9Ka', '081234567890', 'active', NULL, NULL, '2026-12-11 11:53:35', '2026-12-11 11:53:35');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
