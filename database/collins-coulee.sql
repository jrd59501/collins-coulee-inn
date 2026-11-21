-- Collins Coulee Inn database with sample data
-- Made with: php artisan inn:export-sql
-- Load it with: mysql -u root -p collins_coulee < database/collins-coulee.sql

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `activities`;
CREATE TABLE `activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price_per_person` decimal(8,2) NOT NULL,
  `season` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `book_online` tinyint(1) NOT NULL DEFAULT '0',
  `contact_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `capacity` tinyint unsigned DEFAULT NULL,
  `duration_minutes` smallint unsigned DEFAULT NULL,
  `start_times` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `activities` VALUES ('1', '4 Wheeler Tour', 'Ride the farm roads and coulees on a guided ATV tour, with stops to look out over the wheat fields.', '85.00', 'Spring to Fall', '1', NULL, '6', '120', '[\"09:00\", \"13:00\"]', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `activities` VALUES ('2', 'Pheasant Hunt', 'A guided upland bird hunt across the inn\'s fields and nearby farmland. Montana hunting license required.', '175.00', 'Fall', '1', NULL, '4', '240', '[\"07:00\"]', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `activities` VALUES ('3', 'River Fishing Trip', 'Spend the day fishing for trout on the Teton River with a guide who knows the best spots.', '120.00', 'Spring to Fall', '1', NULL, '4', '240', '[\"07:00\", \"13:00\"]', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `activities` VALUES ('4', 'Trap and Target Shooting', 'Try trap shooting and target practice at the inn\'s range, with all safety gear provided.', '60.00', 'Year-round', '1', NULL, '8', '90', '[\"10:00\", \"14:00\"]', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `activities` VALUES ('5', 'Rocky Mountain Front Day Trip', 'A day trip west to the mountains for hiking, wildlife spotting, and big Montana views.', '95.00', 'Summer', '0', '(406) 555-0142', NULL, NULL, NULL, '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `activities` VALUES ('6', 'Farm and Barn Tour', 'See how a working Montana farm runs, from the barn and equipment to the animals.', '25.00', 'Year-round', '1', NULL, '12', '60', '[\"10:00\", \"15:00\"]', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `activities` VALUES ('7', 'Small Town Bar Crawl', 'A shuttle to a few local bars in nearby small towns, so nobody has to drive. Drinks not included. Must be 21 or older.', '40.00', 'Year-round', '0', '(406) 555-0100', NULL, NULL, NULL, '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `activities` VALUES ('8', 'Snowmobile Tour', 'A guided snowmobile ride across snow-covered fields and trails.', '150.00', 'Winter', '1', NULL, '6', '180', '[\"10:00\"]', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `activities` VALUES ('9', 'Self-Guided Hunting Access', 'Hunt marked sections of the property. A valid Montana hunting license is required. Ask the front desk for the property map, rules, and to set up a guide.', '0.00', 'Fall', '0', '(406) 555-0100', NULL, NULL, NULL, '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `activities` VALUES ('10', 'Sunset Tractor Ride', 'Ride in the wagon behind the old tractor around the wheat fields and out to the coulee as the sun goes down.', '30.00', 'Summer to Fall', '1', NULL, '12', '60', '[\"19:00\"]', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);

DROP TABLE IF EXISTS `activity_bookings`;
CREATE TABLE `activity_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint unsigned NOT NULL,
  `activity_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `start_time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `people` tinyint unsigned NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `cancel_fee` decimal(8,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'booked',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_bookings_reservation_id_foreign` (`reservation_id`),
  KEY `activity_bookings_activity_id_date_start_time_index` (`activity_id`,`date`,`start_time`),
  CONSTRAINT `activity_bookings_activity_id_foreign` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `activity_bookings_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `activity_bookings` VALUES ('1', '1', '6', '2026-11-20', '10:00', '2', '50.00', '0.00', 'booked', '2026-11-21 16:40:57', '2026-11-21 16:40:57');
INSERT INTO `activity_bookings` VALUES ('2', '4', '1', '2026-11-22', '09:00', '4', '340.00', '0.00', 'booked', '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `activity_bookings` VALUES ('3', '5', '2', '2026-11-29', '07:00', '2', '350.00', '0.00', 'booked', '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `activity_bookings` VALUES ('4', '8', '2', '2026-10-23', '07:00', '1', '175.00', '0.00', 'booked', '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `activity_bookings` VALUES ('5', '9', '3', '2026-11-08', '07:00', '2', '240.00', '0.00', 'booked', '2026-11-21 16:40:59', '2026-11-21 16:40:59');

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint unsigned NOT NULL,
  `room_id` bigint unsigned NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guests` tinyint unsigned NOT NULL,
  `total_price` decimal(8,2) NOT NULL,
  `cancel_fee` decimal(8,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bookings_room_id_check_in_check_out_index` (`room_id`,`check_in`,`check_out`),
  KEY `bookings_reservation_id_foreign` (`reservation_id`),
  CONSTRAINT `bookings_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `bookings` VALUES ('1', '1', '2', '2026-11-19', '2026-11-21', '2', '342.00', '0.00', 'confirmed', NULL, '2026-11-21 16:40:57', '2026-11-21 16:40:57');
INSERT INTO `bookings` VALUES ('2', '2', '6', '2026-11-21', '2026-11-23', '3', '388.00', '0.00', 'confirmed', NULL, '2026-11-21 16:40:57', '2026-11-21 16:40:57');
INSERT INTO `bookings` VALUES ('3', '3', '11', '2026-11-21', '2026-11-24', '2', '848.00', '0.00', 'confirmed', NULL, '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `bookings` VALUES ('4', '4', '14', '2026-11-20', '2026-11-23', '5', '937.00', '0.00', 'confirmed', NULL, '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `bookings` VALUES ('5', '5', '3', '2026-11-28', '2026-11-30', '2', '342.00', '0.00', 'confirmed', NULL, '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `bookings` VALUES ('6', '5', '4', '2026-11-28', '2026-11-30', '2', '342.00', '0.00', 'confirmed', NULL, '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `bookings` VALUES ('7', '6', '13', '2026-12-12', '2026-12-16', '4', '1216.00', '0.00', 'confirmed', NULL, '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `bookings` VALUES ('8', '7', '8', '2026-11-26', '2026-11-28', '2', '388.00', '0.00', 'confirmed', NULL, '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `bookings` VALUES ('9', '8', '5', '2026-10-22', '2026-10-25', '1', '523.00', '0.00', 'confirmed', NULL, '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `bookings` VALUES ('10', '9', '7', '2026-11-07', '2026-11-09', '2', '388.00', '0.00', 'confirmed', NULL, '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `bookings` VALUES ('11', '10', '9', '2026-12-01', '2026-12-03', '2', '368.00', '0.00', 'cancelled', '2026-11-21 16:41:00', '2026-11-21 16:41:00', '2026-11-21 16:41:00');
INSERT INTO `bookings` VALUES ('12', '11', '10', '2026-11-20', '2026-11-22', '2', '408.00', '0.00', 'confirmed', NULL, '2026-11-21 16:41:00', '2026-11-21 16:41:00');

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `charges`;
CREATE TABLE `charges` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint unsigned NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `charges_reservation_id_foreign` (`reservation_id`),
  KEY `charges_created_by_foreign` (`created_by`),
  CONSTRAINT `charges_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `charges_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `charges` VALUES ('1', '1', 'Early check-in', '25.00', NULL, '2026-11-21 16:40:57', '2026-11-21 16:40:57');

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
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

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `faqs` VALUES ('1', 'How much is the deposit?', 'A 20% deposit on the room price is due when you book. You can also pay in full. Any balance, including lodging tax, is paid at check-in.', '0', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `faqs` VALUES ('2', 'What is the cancellation policy?', 'Cancel for free up to 3 days before check-in. Inside 3 days, the fee is half of one night.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `faqs` VALUES ('3', 'Can I change my dates?', 'Yes, up to 3 days before check-in. Moving your stay is free. Adding one night is free. Adding more than one night needs a 20% deposit on the new nights. Removing a night costs half of that night.', '2', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `faqs` VALUES ('4', 'What are the check-in and check-out times?', 'Check-in is at 3 PM and check-out is at 11 AM. Early check-in and late check-out are $25 each. Ask the front desk.', '3', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `faqs` VALUES ('5', 'What if I miss my stay?', 'If you don\'t arrive, we keep the deposit. Give us a call and we\'ll try to rebook you for a $25 fee.', '4', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);
INSERT INTO `faqs` VALUES ('6', 'Can I hunt on the property?', 'Yes, on marked sections in the fall. A valid Montana hunting license is required. Ask the front desk for the map, rules, and a guide.', '5', '2026-11-21 16:32:30', '2026-11-21 16:32:30', NULL);

DROP TABLE IF EXISTS `job_batches`;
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
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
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

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `migrations` VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO `migrations` VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO `migrations` VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO `migrations` VALUES ('4', '2026_11_14_170555_create_rooms_table', '1');
INSERT INTO `migrations` VALUES ('5', '2026_11_14_170602_create_activities_table', '1');
INSERT INTO `migrations` VALUES ('6', '2026_11_14_170625_create_bookings_table', '1');
INSERT INTO `migrations` VALUES ('7', '2026_11_14_170630_create_payments_table', '1');
INSERT INTO `migrations` VALUES ('8', '2026_11_14_170635_create_reviews_table', '1');
INSERT INTO `migrations` VALUES ('9', '2026_11_14_193413_add_role_to_users_table', '1');
INSERT INTO `migrations` VALUES ('10', '2026_11_14_193649_create_reservations_table', '1');
INSERT INTO `migrations` VALUES ('11', '2026_11_14_193849_link_bookings_and_payments_to_reservations', '1');
INSERT INTO `migrations` VALUES ('12', '2026_11_14_194316_add_booking_fields_to_activities_and_soft_deletes', '1');
INSERT INTO `migrations` VALUES ('13', '2026_11_14_195115_create_activity_bookings_table', '1');
INSERT INTO `migrations` VALUES ('14', '2026_11_14_195121_create_room_blocks_table', '1');
INSERT INTO `migrations` VALUES ('15', '2026_11_14_195126_create_faqs_table', '1');
INSERT INTO `migrations` VALUES ('16', '2026_11_14_195130_create_settings_table', '1');
INSERT INTO `migrations` VALUES ('17', '2026_11_14_195133_create_seasons_table', '1');
INSERT INTO `migrations` VALUES ('18', '2026_11_20_145455_add_cancel_fields_to_bookings_table', '1');
INSERT INTO `migrations` VALUES ('19', '2026_11_20_160000_add_soft_deletes_to_faqs_table', '1');
INSERT INTO `migrations` VALUES ('20', '2026_11_20_170000_add_cancel_fee_to_activity_bookings_table', '1');
INSERT INTO `migrations` VALUES ('21', '2026_11_20_180000_create_charges_table', '1');

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint unsigned NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'deposit',
  `method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'stripe',
  `stripe_session_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_stripe_session_id_unique` (`stripe_session_id`),
  KEY `payments_reservation_id_foreign` (`reservation_id`),
  CONSTRAINT `payments_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `payments` VALUES ('1', '1', '444.36', 'full', 'card', NULL, 'paid', 'Sample payment', '2026-11-21 16:40:57', '2026-11-21 16:40:57');
INSERT INTO `payments` VALUES ('2', '2', '77.60', 'deposit', 'card', NULL, 'paid', 'Sample payment', '2026-11-21 16:40:57', '2026-11-21 16:40:57');
INSERT INTO `payments` VALUES ('3', '3', '915.84', 'full', 'card', NULL, 'paid', 'Sample payment', '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `payments` VALUES ('4', '4', '1011.96', 'full', 'card', NULL, 'paid', 'Sample payment', '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `payments` VALUES ('5', '5', '206.80', 'deposit', 'card', NULL, 'paid', 'Sample payment', '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `payments` VALUES ('6', '6', '243.20', 'deposit', 'card', NULL, 'paid', 'Sample payment', '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `payments` VALUES ('7', '7', '77.60', 'deposit', 'cash', NULL, 'paid', 'Sample payment', '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `payments` VALUES ('8', '8', '739.84', 'full', 'card', NULL, 'paid', 'Sample payment', '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `payments` VALUES ('9', '9', '659.04', 'full', 'card', NULL, 'paid', 'Sample payment', '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `payments` VALUES ('10', '10', '73.60', 'deposit', 'card', NULL, 'paid', 'Sample payment', '2026-11-21 16:41:00', '2026-11-21 16:41:00');
INSERT INTO `payments` VALUES ('11', '10', '73.60', 'refund', 'desk', NULL, 'paid', 'Cancelled more than 3 days ahead, full refund', '2026-11-21 16:41:00', '2026-11-21 16:41:00');
INSERT INTO `payments` VALUES ('12', '11', '81.60', 'deposit', 'card', NULL, 'paid', 'Sample payment', '2026-11-21 16:41:00', '2026-11-21 16:41:00');

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE `reservations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `guest_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guest_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `tax` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `deposit` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `keeps_deposit` tinyint(1) NOT NULL DEFAULT '0',
  `rebooked_from_id` bigint unsigned DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reservations_user_id_foreign` (`user_id`),
  KEY `reservations_rebooked_from_id_foreign` (`rebooked_from_id`),
  CONSTRAINT `reservations_rebooked_from_id_foreign` FOREIGN KEY (`rebooked_from_id`) REFERENCES `reservations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `reservations` VALUES ('1', '4', 'Ava Larsen', NULL, 'ava.larsen@example.test', '342.00', '27.36', '444.36', '78.40', 'checked_in', '0', NULL, NULL, 'Sample booking', '2026-11-21 16:40:57', '2026-11-21 16:40:57');
INSERT INTO `reservations` VALUES ('2', '5', 'Mark Ellison', NULL, 'mark.ellison@example.test', '388.00', '31.04', '419.04', '77.60', 'confirmed', '0', NULL, NULL, 'Sample booking', '2026-11-21 16:40:57', '2026-11-21 16:40:57');
INSERT INTO `reservations` VALUES ('3', '6', 'Dana Whitfield', NULL, 'dana.whitfield@example.test', '848.00', '67.84', '915.84', '169.60', 'confirmed', '0', NULL, NULL, 'Sample booking', '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `reservations` VALUES ('4', '7', 'Tom Harrigan', NULL, 'tom.harrigan@example.test', '937.00', '74.96', '1351.96', '255.40', 'checked_in', '0', NULL, NULL, 'Sample booking', '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `reservations` VALUES ('5', '8', 'Ruth Ames', NULL, 'ruth.ames@example.test', '684.00', '54.72', '1088.72', '206.80', 'confirmed', '0', NULL, NULL, 'Sample booking', '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `reservations` VALUES ('6', '9', 'Kelly Brandt', NULL, 'kelly.brandt@example.test', '1216.00', '97.28', '1313.28', '243.20', 'confirmed', '0', NULL, NULL, 'Sample booking', '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `reservations` VALUES ('7', NULL, 'Bill Hagen', '(406) 555-0142', NULL, '388.00', '31.04', '419.04', '77.60', 'confirmed', '0', NULL, NULL, 'Sample booking', '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `reservations` VALUES ('8', '10', 'Jim Sorensen', NULL, 'jim.sorensen@example.test', '523.00', '41.84', '739.84', '139.60', 'checked_out', '0', NULL, NULL, 'Sample booking', '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `reservations` VALUES ('9', '11', 'Cora Nyquist', NULL, 'cora.nyquist@example.test', '388.00', '31.04', '659.04', '125.60', 'checked_out', '0', NULL, NULL, 'Sample booking', '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `reservations` VALUES ('10', '12', 'Lisa Moen', NULL, 'lisa.moen@example.test', '0.00', '0.00', '0.00', '0.00', 'cancelled', '0', NULL, NULL, 'Sample booking', '2026-11-21 16:41:00', '2026-11-21 16:41:00');
INSERT INTO `reservations` VALUES ('11', '13', 'Greg Paulsen', NULL, 'greg.paulsen@example.test', '408.00', '32.64', '81.60', '81.60', 'no_show', '0', NULL, NULL, 'Sample booking', '2026-11-21 16:41:00', '2026-11-21 16:41:00');

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `activity_id` bigint unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reviews_user_id_activity_id_unique` (`user_id`,`activity_id`),
  KEY `reviews_activity_id_foreign` (`activity_id`),
  CONSTRAINT `reviews_activity_id_foreign` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `reviews` VALUES ('1', '4', '6', '5', 'The kids loved the round barn. Our guide knew the history of every building on the place.', '2026-11-21 16:40:57', '2026-11-21 16:40:57', NULL);
INSERT INTO `reviews` VALUES ('2', '10', '2', '5', 'Good dogs and plenty of birds. Coffee was on before sunup. I\'ll be back next fall.', '2026-11-21 16:40:59', '2026-11-21 16:40:59', NULL);
INSERT INTO `reviews` VALUES ('3', '11', '3', '4', 'Caught a few nice trout. It was cold out on the water, so bring layers.', '2026-11-21 16:40:59', '2026-11-21 16:40:59', NULL);

DROP TABLE IF EXISTS `room_blocks`;
CREATE TABLE `room_blocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `room_id` bigint unsigned NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `fixed_at` timestamp NULL DEFAULT NULL,
  `fixed_note` text COLLATE utf8mb4_unicode_ci,
  `fixed_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `room_blocks_created_by_foreign` (`created_by`),
  KEY `room_blocks_fixed_by_foreign` (`fixed_by`),
  KEY `room_blocks_room_id_start_date_end_date_index` (`room_id`,`start_date`,`end_date`),
  CONSTRAINT `room_blocks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `room_blocks_fixed_by_foreign` FOREIGN KEY (`fixed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `room_blocks_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `room_blocks` VALUES ('1', '1', '2026-11-21', '2026-11-23', 'Heater not working. Part ordered.', NULL, NULL, NULL, NULL, '2026-11-21 16:41:00', '2026-11-21 16:41:00');
INSERT INTO `room_blocks` VALUES ('2', '7', '2026-11-01', '2026-11-02', 'Bathroom sink leaking.', NULL, '2026-11-02 00:00:00', 'Replaced the trap under the sink.', NULL, '2026-11-21 16:41:00', '2026-11-21 16:41:00');

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE `rooms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `beds` tinyint unsigned NOT NULL,
  `max_guests` tinyint unsigned NOT NULL,
  `price_per_night` decimal(8,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `rooms` VALUES ('1', 'Room 101', 'basic', '1', '2', '140.00', 'A cozy room with a queen bed, quilted bedding, and a window looking out over the wheat fields.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('2', 'Room 102', 'basic', '1', '2', '140.00', 'A cozy room with a queen bed, quilted bedding, and a window looking out over the wheat fields.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('3', 'Room 103', 'basic', '1', '2', '140.00', 'A cozy room with a queen bed, quilted bedding, and a window looking out over the wheat fields.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('4', 'Room 104', 'basic', '1', '2', '140.00', 'A cozy room with a queen bed, quilted bedding, and a window looking out over the wheat fields.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('5', 'Room 105', 'basic', '1', '2', '140.00', 'A cozy room with a queen bed, quilted bedding, and a window looking out over the wheat fields.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('6', 'Room 201', 'basic', '2', '4', '160.00', 'Two queen beds, pine furniture, and plenty of room for a small family after a day outdoors.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('7', 'Room 202', 'basic', '2', '4', '160.00', 'Two queen beds, pine furniture, and plenty of room for a small family after a day outdoors.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('8', 'Room 203', 'basic', '2', '4', '160.00', 'Two queen beds, pine furniture, and plenty of room for a small family after a day outdoors.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('9', 'Room 204', 'basic', '2', '4', '160.00', 'Two queen beds, pine furniture, and plenty of room for a small family after a day outdoors.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('10', 'Room 205', 'basic', '2', '4', '160.00', 'Two queen beds, pine furniture, and plenty of room for a small family after a day outdoors.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('11', 'Pheasant Run Suite', 'suite', '1', '4', '240.00', 'A quiet suite with a king bed, a sitting room with a pull-out couch, and a view of the pheasant fields at sunrise.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('12', 'Whitetail Hollow Suite', 'suite', '1', '4', '240.00', 'Tucked toward the coulee, with a king bed, a pull-out couch, and a porch where deer wander by in the evening.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('13', 'Elk Ridge Suite', 'suite', '2', '6', '260.00', 'A stone fireplace, two queen beds, and a pull-out couch, looking west toward the Rocky Mountain Front.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `rooms` VALUES ('14', 'Grizzly Lodge Suite', 'suite', '2', '6', '260.00', 'The largest room at the inn, with log beams, two queen beds, a pull-out couch, and space for the whole family.', '1', '2026-11-21 16:32:30', '2026-11-21 16:32:30');

DROP TABLE IF EXISTS `seasons`;
CREATE TABLE `seasons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `percent_increase` tinyint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `seasons` VALUES ('1', 'Hunting season', '2026-10-10', '2026-12-31', '15', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `seasons` VALUES ('2', 'Hunting season', '2027-10-09', '2027-12-31', '15', '2026-11-21 16:32:30', '2026-11-21 16:32:30');

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `settings` VALUES ('1', 'tax_rate', '8', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `settings` VALUES ('2', 'deposit_percent', '20', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `settings` VALUES ('3', 'weekend_extra', '20', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `settings` VALUES ('4', 'cancel_window_days', '3', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `settings` VALUES ('5', 'late_cancel_percent', '50', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `settings` VALUES ('6', 'early_checkin_fee', '25', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `settings` VALUES ('7', 'late_checkout_fee', '25', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `settings` VALUES ('8', 'rebooking_fee', '25', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `settings` VALUES ('9', 'hold_minutes', '30', '2026-11-21 16:32:30', '2026-11-21 16:32:30');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'guest',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `users` VALUES ('1', 'Test User', 'test@example.com', 'guest', '2026-11-21 16:32:30', '$2y$12$be3ANC0UvVF8SmgGkMy7BO1PbxAMVejsaosH/aIIkuShX8pFti4Ni', 'GGKAXdFWB8', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `users` VALUES ('2', 'Front Desk', 'desk@example.com', 'front_desk', '2026-11-21 16:32:30', '$2y$12$be3ANC0UvVF8SmgGkMy7BO1PbxAMVejsaosH/aIIkuShX8pFti4Ni', 'yCyhfLku8I', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `users` VALUES ('3', 'Manager', 'manager@example.com', 'manager', '2026-11-21 16:32:30', '$2y$12$be3ANC0UvVF8SmgGkMy7BO1PbxAMVejsaosH/aIIkuShX8pFti4Ni', '5TKbxnaaH7', '2026-11-21 16:32:30', '2026-11-21 16:32:30');
INSERT INTO `users` VALUES ('4', 'Ava Larsen', 'ava.larsen@example.test', 'guest', NULL, '$2y$12$2vH4l4nwCrAS8DwcwgWDfOlX4PJDy1Thst6rfvL/ueHN7vwX.A3ni', NULL, '2026-11-21 16:40:57', '2026-11-21 16:40:57');
INSERT INTO `users` VALUES ('5', 'Mark Ellison', 'mark.ellison@example.test', 'guest', NULL, '$2y$12$3sWRc2yGkK.rk5bbOTW5E.a0utfl9aQSYqkUyv4UthA0dnP1WQ4QS', NULL, '2026-11-21 16:40:57', '2026-11-21 16:40:57');
INSERT INTO `users` VALUES ('6', 'Dana Whitfield', 'dana.whitfield@example.test', 'guest', NULL, '$2y$12$L.c/EHzyIvmulfeQrzvXou3xId1utWqdx218yVWh5.Krt/k8HMSA2', NULL, '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `users` VALUES ('7', 'Tom Harrigan', 'tom.harrigan@example.test', 'guest', NULL, '$2y$12$UjxwZqW9YVUdqwPBOhrCM.kX8TgHPE8PBM7.5qXDGg06tOjxVA/zK', NULL, '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `users` VALUES ('8', 'Ruth Ames', 'ruth.ames@example.test', 'guest', NULL, '$2y$12$tEh65SfmoZg23oppMBkBw.EVjOzh.oOEYFw0P9J.2F6OxGwI3N9Xe', NULL, '2026-11-21 16:40:58', '2026-11-21 16:40:58');
INSERT INTO `users` VALUES ('9', 'Kelly Brandt', 'kelly.brandt@example.test', 'guest', NULL, '$2y$12$luRjPLNYwzyFhsT9RLJQouCmqpWRASJrgHwUhuJEsBEbrdnrPSapi', NULL, '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `users` VALUES ('10', 'Jim Sorensen', 'jim.sorensen@example.test', 'guest', NULL, '$2y$12$5IzMM8/cH8XKbu8giNEYYu6fDasTtCL/kFDMjDqO63Gc1./WQzmb6', NULL, '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `users` VALUES ('11', 'Cora Nyquist', 'cora.nyquist@example.test', 'guest', NULL, '$2y$12$kYgBWrj.v7wBvmSrVOQcfen2CytixDy4cMw2/qM82j3edT1gSl/TO', NULL, '2026-11-21 16:40:59', '2026-11-21 16:40:59');
INSERT INTO `users` VALUES ('12', 'Lisa Moen', 'lisa.moen@example.test', 'guest', NULL, '$2y$12$HCHT.ZRljx/ZKB5uKaG0fOoENU9L.cGdSde/ZDeRM7sv1FdJS1e9m', NULL, '2026-11-21 16:41:00', '2026-11-21 16:41:00');
INSERT INTO `users` VALUES ('13', 'Greg Paulsen', 'greg.paulsen@example.test', 'guest', NULL, '$2y$12$xiD4bUaYq5fpgdcP9OprdeROkIIFd9m3SfmcTwQy6AIEjZ0eq0DfW', NULL, '2026-11-21 16:41:00', '2026-11-21 16:41:00');

SET FOREIGN_KEY_CHECKS=1;
