-- GymBuds Laravel 13 MySQL Schema (Hostinger phpMyAdmin Import)
-- Import this file into your dedicated GymBuds MySQL database.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role` enum('admin','owner') NOT NULL DEFAULT 'owner',
  `gym_name` varchar(255) DEFAULT NULL,
  `gym_address` varchar(255) DEFAULT NULL,
  `gym_city` varchar(100) DEFAULT NULL,
  `gym_pincode` varchar(15) DEFAULT NULL,
  `gym_latitude` decimal(10,7) DEFAULT NULL,
  `gym_longitude` decimal(10,7) DEFAULT NULL,
  `monthly_membership_fee` int unsigned DEFAULT NULL,
  `day_pass_price` int unsigned NOT NULL DEFAULT 99,
  `day_pass_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `owner_name` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `reset_otp` varchar(10) DEFAULT NULL,
  `reset_otp_expiry` timestamp NULL DEFAULT NULL,
  `payment_proof_url` varchar(255) DEFAULT NULL,
  `identity_proof_url` varchar(255) DEFAULT NULL,
  `upi_id` varchar(255) DEFAULT NULL,
  `upi_qr_url` varchar(255) DEFAULT NULL,
  `online_discount_flat` decimal(10,2) NOT NULL DEFAULT 0.00,
  `activation_date` timestamp NULL DEFAULT NULL,
  `expiry_date` timestamp NULL DEFAULT NULL,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `renewal_pending` tinyint(1) NOT NULL DEFAULT 0,
  `renewal_payment_proof_url` varchar(255) DEFAULT NULL,
  `renewal_expected_fee` int unsigned DEFAULT NULL,
  `renewal_requested_at` timestamp NULL DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `owner_referral_code` varchar(255) DEFAULT NULL,
  `referred_by_owner_id` bigint unsigned DEFAULT NULL,
  `successful_owner_referrals` int unsigned NOT NULL DEFAULT 0,
  `is_free_trial` tinyint(1) NOT NULL DEFAULT 0,
  `applied_admin_code` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_mobile_unique` (`mobile`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_owner_referral_code_unique` (`owner_referral_code`),
  KEY `users_role_status_index` (`role`,`status`),
  KEY `users_role_is_locked_index` (`role`,`is_locked`),
  CONSTRAINT `users_referred_by_owner_id_foreign` FOREIGN KEY (`referred_by_owner_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`(100),`queue`(100),`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `global_qr_url` varchar(255) DEFAULT NULL,
  `admin_upi_id` varchar(255) DEFAULT NULL,
  `admin_upi_name` varchar(255) NOT NULL DEFAULT 'GymBuds',
  `monthly_fee` int unsigned NOT NULL DEFAULT 499,
  `latest_app_version` varchar(255) NOT NULL DEFAULT '1.0.0',
  `latest_apk_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_codes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `used_by_user_id` bigint unsigned DEFAULT NULL,
  `created_by_user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_codes_code_unique` (`code`),
  CONSTRAINT `admin_codes_used_by_user_id_foreign` FOREIGN KEY (`used_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `admin_codes_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `whatsapp_number` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `is_solo` tinyint(1) NOT NULL DEFAULT 0,
  `joining_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expiry_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `member_token` varchar(255) NOT NULL,
  `referral_code` varchar(255) DEFAULT NULL,
  `referred_by_member_id` bigint unsigned DEFAULT NULL,
  `history` json DEFAULT NULL,
  `pt_balance` int unsigned NOT NULL DEFAULT 0,
  `assigned_trainer` varchar(255) NOT NULL DEFAULT '',
  `pt_history` json DEFAULT NULL,
  `streak_current` int unsigned NOT NULL DEFAULT 0,
  `streak_max` int unsigned NOT NULL DEFAULT 0,
  `streak_last_check_in` timestamp NULL DEFAULT NULL,
  `weekly_xp` int unsigned NOT NULL DEFAULT 0,
  `total_xp` int unsigned NOT NULL DEFAULT 0,
  `league_tier` varchar(20) NOT NULL DEFAULT 'Bronze',
  `streak_freezes` tinyint unsigned NOT NULL DEFAULT 1,
  `streak_freeze_used_at` timestamp NULL DEFAULT NULL,
  `steps_today` int unsigned NOT NULL DEFAULT 0,
  `steps_date` varchar(10) DEFAULT NULL,
  `wearable_source` varchar(40) DEFAULT NULL,
  `last_health_sync_at` timestamp NULL DEFAULT NULL,
  `ghost_mode` tinyint(1) NOT NULL DEFAULT 0,
  `prs` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `members_email_unique` (`email`),
  UNIQUE KEY `members_member_token_unique` (`member_token`),
  UNIQUE KEY `members_referral_code_unique` (`referral_code`),
  UNIQUE KEY `members_gym_id_whatsapp_number_unique` (`gym_id`,`whatsapp_number`),
  KEY `members_gym_id_expiry_date_index` (`gym_id`,`expiry_date`),
  CONSTRAINT `members_gym_id_foreign` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `members_referred_by_member_id_foreign` FOREIGN KEY (`referred_by_member_id`) REFERENCES `members` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `attendances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `checked_in_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `date_string` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendances_member_id_gym_id_date_string_unique` (`member_id`,`gym_id`,`date_string`),
  KEY `attendances_gym_id_date_string_index` (`gym_id`,`date_string`),
  CONSTRAINT `attendances_gym_id_foreign` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendances_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `type` enum('ready-to-sell','prebooking','pt-package') NOT NULL,
  `pt_sessions` int unsigned NOT NULL DEFAULT 0,
  `quantity` int NOT NULL DEFAULT 0,
  `variants` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_gym_id_type_index` (`gym_id`,`type`),
  CONSTRAINT `products_gym_id_foreign` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `store_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(20) NOT NULL,
  `gym_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_type` varchar(30) NOT NULL DEFAULT 'ready-to-sell',
  `product_image_url` varchar(500) DEFAULT NULL,
  `variant_label` varchar(80) DEFAULT NULL,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` int unsigned NOT NULL DEFAULT 1,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fulfillment` varchar(30) NOT NULL DEFAULT 'self_pickup',
  `payment_method` varchar(30) NOT NULL DEFAULT 'pay_at_gym',
  `payment_status` varchar(30) NOT NULL DEFAULT 'unpaid',
  `utr_number` varchar(80) DEFAULT NULL,
  `notes` varchar(300) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `pt_credited` tinyint(1) NOT NULL DEFAULT 0,
  `picked_up_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `store_orders_order_code_unique` (`order_code`),
  KEY `store_orders_gym_id_status_index` (`gym_id`,`status`),
  KEY `store_orders_member_id_created_at_index` (`member_id`,`created_at`),
  CONSTRAINT `store_orders_gym_id_foreign` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_orders_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_orders_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `member_tracker_states` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `member_id` bigint unsigned NOT NULL,
  `tracker_data` longtext DEFAULT NULL,
  `synced_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `member_tracker_states_member_id_unique` (`member_id`),
  CONSTRAINT `member_tracker_states_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `exercises` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `muscle_group` varchar(40) NOT NULL,
  `secondary_muscles` varchar(255) DEFAULT NULL,
  `equipment` varchar(60) NOT NULL DEFAULT 'Barbell',
  `difficulty` enum('Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'Beginner',
  `movement_pattern` varchar(32) NOT NULL DEFAULT 'press',
  `tempo` varchar(20) NOT NULL DEFAULT '2-1-2-0',
  `gif_url` varchar(500) DEFAULT NULL,
  `thumb_url` varchar(500) DEFAULT NULL,
  `form_cues` json DEFAULT NULL,
  `mistakes` varchar(300) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 1,
  `created_by_gym_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `exercises_slug_unique` (`slug`),
  KEY `exercises_muscle_group_index` (`muscle_group`),
  CONSTRAINT `exercises_created_by_gym_id_foreign` FOREIGN KEY (`created_by_gym_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_meals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category` varchar(20) NOT NULL DEFAULT 'Lunch',
  `image_url` varchar(500) DEFAULT NULL,
  `serving_label` varchar(80) NOT NULL DEFAULT '1 serving',
  `calories` decimal(8,1) NOT NULL DEFAULT 0.0,
  `protein_g` decimal(7,1) NOT NULL DEFAULT 0.0,
  `carbs_g` decimal(7,1) NOT NULL DEFAULT 0.0,
  `fat_g` decimal(7,1) NOT NULL DEFAULT 0.0,
  `fiber_g` decimal(7,1) NOT NULL DEFAULT 0.0,
  `show_from` varchar(5) NOT NULL DEFAULT '00:00',
  `show_until` varchar(5) NOT NULL DEFAULT '23:59',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `admin_meals_is_active_category_index` (`is_active`,`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `daily_food_scans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `member_id` bigint unsigned NOT NULL,
  `scan_date` varchar(10) NOT NULL,
  `scan_count` tinyint unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `daily_food_scans_member_id_scan_date_unique` (`member_id`,`scan_date`),
  CONSTRAINT `daily_food_scans_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gym_workout_plans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` bigint unsigned NOT NULL,
  `split_name` varchar(80) NOT NULL DEFAULT 'Push Pull Legs',
  `day_of_week` tinyint unsigned NOT NULL,
  `day_title` varchar(80) NOT NULL,
  `exercises` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gym_workout_plans_gym_id_day_of_week_unique` (`gym_id`,`day_of_week`),
  CONSTRAINT `gym_workout_plans_gym_id_foreign` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `day_passes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pass_code` varchar(20) NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `gym_id` bigint unsigned NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 99.00,
  `platform_fee` decimal(10,2) NOT NULL DEFAULT 15.00,
  `payment_method` varchar(20) NOT NULL DEFAULT 'upi',
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `valid_date` varchar(10) NOT NULL,
  `redeemed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `day_passes_pass_code_unique` (`pass_code`),
  KEY `day_passes_gym_id_status_index` (`gym_id`,`status`),
  KEY `day_passes_member_id_created_at_index` (`member_id`,`created_at`),
  CONSTRAINT `day_passes_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `day_passes_gym_id_foreign` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `challenges` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(140) NOT NULL,
  `description` varchar(400) DEFAULT NULL,
  `city` varchar(80) DEFAULT NULL,
  `type` varchar(24) NOT NULL DEFAULT 'checkins',
  `prize_label` varchar(120) NOT NULL DEFAULT 'Verified Badge + Store Credit',
  `starts_at` varchar(10) NOT NULL,
  `ends_at` varchar(10) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `challenge_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `challenge_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `gym_id` bigint unsigned DEFAULT NULL,
  `score` int unsigned NOT NULL DEFAULT 0,
  `progress_note` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `challenge_entries_challenge_id_member_id_unique` (`challenge_id`,`member_id`),
  KEY `challenge_entries_challenge_id_score_index` (`challenge_id`,`score`),
  CONSTRAINT `challenge_entries_challenge_id_foreign` FOREIGN KEY (`challenge_id`) REFERENCES `challenges` (`id`) ON DELETE CASCADE,
  CONSTRAINT `challenge_entries_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `challenge_entries_gym_id_foreign` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `dropship_products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(160) NOT NULL,
  `brand` varchar(80) NOT NULL DEFAULT 'BodyMaxxing Labs',
  `category` varchar(40) NOT NULL DEFAULT 'Protein',
  `image_url` varchar(500) DEFAULT NULL,
  `mrp` decimal(10,2) NOT NULL DEFAULT 0.00,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `owner_commission_pct` decimal(5,2) NOT NULL DEFAULT 10.00,
  `auth_batch_code` varchar(40) DEFAULT NULL,
  `description` varchar(400) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `dropship_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(20) NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `gym_id` bigint unsigned DEFAULT NULL,
  `dropship_product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(160) NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `owner_commission` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(24) NOT NULL DEFAULT 'confirmed',
  `shipping_address` varchar(300) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dropship_orders_order_code_unique` (`order_code`),
  KEY `dropship_orders_member_id_created_at_index` (`member_id`,`created_at`),
  KEY `dropship_orders_gym_id_status_index` (`gym_id`,`status`),
  CONSTRAINT `dropship_orders_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dropship_orders_gym_id_foreign` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `dropship_orders_dropship_product_id_foreign` FOREIGN KEY (`dropship_product_id`) REFERENCES `dropship_products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `trainers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` bigint unsigned DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `specialty` varchar(120) NOT NULL DEFAULT 'Hypertrophy & Fat Loss',
  `certification` varchar(120) NOT NULL DEFAULT 'ACE Certified',
  `experience_years` tinyint unsigned NOT NULL DEFAULT 4,
  `rating` decimal(3,1) NOT NULL DEFAULT 4.9,
  `monthly_price` int unsigned NOT NULL DEFAULT 1999,
  `form_check_price` int unsigned NOT NULL DEFAULT 199,
  `whatsapp` varchar(24) DEFAULT NULL,
  `bio` varchar(400) DEFAULT NULL,
  `avatar_emoji` varchar(12) NOT NULL DEFAULT '💪',
  `is_verified` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `trainers_gym_id_foreign` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `trainer_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(20) NOT NULL,
  `trainer_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'coaching',
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `platform_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'requested',
  `goal_note` varchar(300) DEFAULT NULL,
  `video_url` varchar(400) DEFAULT NULL,
  `coach_feedback` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `trainer_bookings_booking_code_unique` (`booking_code`),
  KEY `trainer_bookings_member_id_created_at_index` (`member_id`,`created_at`),
  CONSTRAINT `trainer_bookings_trainer_id_foreign` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `trainer_bookings_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `member_posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `member_id` bigint unsigned NOT NULL,
  `gym_id` bigint unsigned DEFAULT NULL,
  `caption` varchar(280) NOT NULL,
  `image_data` longtext DEFAULT NULL,
  `streak_badge` int unsigned NOT NULL DEFAULT 0,
  `tag` varchar(24) NOT NULL DEFAULT 'Transformation',
  `likes_count` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `member_posts_created_at_index` (`created_at`),
  CONSTRAINT `member_posts_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `member_posts_gym_id_foreign` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `member_post_likes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `member_post_likes_post_id_member_id_unique` (`post_id`,`member_id`),
  CONSTRAINT `member_post_likes_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `member_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `member_post_likes_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `winback_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `channel` varchar(20) NOT NULL DEFAULT 'whatsapp',
  `kind` varchar(24) NOT NULL DEFAULT 'at_risk',
  `message_preview` varchar(300) DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `winback_logs_gym_id_foreign` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `winback_logs_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ai_coach_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `member_id` bigint unsigned NOT NULL,
  `role` varchar(16) NOT NULL DEFAULT 'user',
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ai_coach_messages_member_id_created_at_index` (`member_id`,`created_at`),
  CONSTRAINT `ai_coach_messages_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES
  ('0001_01_01_000000_create_users_table', 1),
  ('0001_01_01_000001_create_cache_table', 1),
  ('0001_01_01_000002_create_jobs_table', 1),
  ('2026_01_01_000001_create_gymbuds_tables', 1),
  ('2026_12_22_000001_create_member_tracker_sync_table', 2),
  ('2026_12_22_000002_create_exercise_library_and_gym_splits_tables', 3),
  ('2026_12_22_000003_add_thumb_url_to_exercises_table', 4),
  ('2026_12_22_000004_create_store_orders_table', 5),
  ('2026_12_22_000005_add_online_discount_to_store', 6),
  ('2026_12_22_000006_create_admin_meals_and_scan_quota', 7),
  ('2026_12_22_000007_allow_solo_members', 8),
  ('2026_12_22_000008_add_gym_location_to_users', 9),
  ('2026_12_22_000009_create_ecosystem_billion_dollar_tables', 10);

INSERT INTO `settings` (`admin_upi_name`, `monthly_fee`, `latest_app_version`, `created_at`, `updated_at`)
SELECT 'GymBuds', 499, '1.0.0', NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM `settings`);

SET FOREIGN_KEY_CHECKS = 1;
