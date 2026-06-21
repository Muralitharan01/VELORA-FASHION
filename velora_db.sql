-- VELORA Premium Leggings E-Commerce Database Dump
-- Compatible with MySQL / MariaDB (XAMPP phpMyAdmin)

SET FOREIGN_KEY_CHECKS = 0;

-- Drop existing tables
DROP TABLE IF EXISTS `return_requests`;
DROP TABLE IF EXISTS `otps`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `coupon_usages`;
DROP TABLE IF EXISTS `review_images`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `order_timelines`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `coupons`;
DROP TABLE IF EXISTS `wishlists`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `carts`;
DROP TABLE IF EXISTS `product_specifications`;
DROP TABLE IF EXISTS `product_variants`;
DROP TABLE IF EXISTS `product_images`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `addresses`;
DROP TABLE IF EXISTS `admin_users`;
DROP TABLE IF EXISTS `personal_access_tokens`;
DROP TABLE IF EXISTS `users`;

-- 1. Users
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `dob` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Admin Users
CREATE TABLE `admin_users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','manager','staff') NOT NULL DEFAULT 'staff',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Addresses
CREATE TABLE `addresses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `country` varchar(100) NOT NULL DEFAULT 'India',
  `type` enum('home','work','other') NOT NULL DEFAULT 'home',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Categories
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Products
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `sub_category_id` bigint(20) unsigned DEFAULT NULL,
  `child_category_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL DEFAULT 'Velora',
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `mrp` decimal(10,2) NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `stock` int(11) NOT NULL DEFAULT '0',
  `barcode` varchar(255) DEFAULT NULL,
  `hsn_code` varchar(255) DEFAULT NULL,
  `gst_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `weight` decimal(8,2) DEFAULT NULL,
  `length` decimal(8,2) DEFAULT NULL,
  `width` decimal(8,2) DEFAULT NULL,
  `height` decimal(8,2) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `images_360` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_new_arrival` tinyint(1) NOT NULL DEFAULT '0',
  `is_trending` tinyint(1) NOT NULL DEFAULT '0',
  `is_best_seller` tinyint(1) NOT NULL DEFAULT '0',
  `is_offer_product` tinyint(1) NOT NULL DEFAULT '0',
  `is_recommended` tinyint(1) NOT NULL DEFAULT '0',
  `is_cod_available` tinyint(1) NOT NULL DEFAULT '1',
  `is_pre_order` tinyint(1) NOT NULL DEFAULT '0',
  `offer_badge` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `rating_average` decimal(3,2) NOT NULL DEFAULT '0.00',
  `rating_count` int(11) NOT NULL DEFAULT '0',
  `view_count` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  UNIQUE KEY `products_barcode_unique` (`barcode`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_products_sub_category` FOREIGN KEY (`sub_category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_products_child_category` FOREIGN KEY (`child_category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Product Images
CREATE TABLE `product_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `path` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `is_thumbnail` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Product Variants
CREATE TABLE `product_variants` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `size` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `color_hex` varchar(10) DEFAULT NULL,
  `sku` varchar(255) NOT NULL,
  `barcode` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT '0',
  `additional_price` decimal(8,2) NOT NULL DEFAULT '0.00',
  `weight` decimal(8,2) DEFAULT NULL,
  `length` decimal(8,2) DEFAULT NULL,
  `width` decimal(8,2) DEFAULT NULL,
  `height` decimal(8,2) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_product_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Product Specifications
CREATE TABLE `product_specifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_product_specifications_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Carts
CREATE TABLE `carts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `carts_user_session_idx` (`user_id`,`session_id`),
  CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Cart Items
CREATE TABLE `cart_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `variant_id` bigint(20) unsigned DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_cart_items_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Wishlists
CREATE TABLE `wishlists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_product_unique` (`user_id`,`product_id`),
  CONSTRAINT `fk_wishlists_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlists_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Coupons
CREATE TABLE `coupons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `type` enum('percentage','flat') NOT NULL DEFAULT 'percentage',
  `value` decimal(10,2) NOT NULL,
  `min_purchase` decimal(10,2) NOT NULL DEFAULT '0.00',
  `max_discount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `usage_count` int(11) NOT NULL DEFAULT '0',
  `per_user_limit` int(11) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `starts_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Orders
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `coupon_id` bigint(20) unsigned DEFAULT NULL,
  `shipping_address` json NOT NULL,
  `status` enum('pending','confirmed','packed','shipped','out_for_delivery','delivered','returned','refunded','cancelled') NOT NULL DEFAULT 'pending',
  `payment_method` enum('razorpay','cod') NOT NULL DEFAULT 'cod',
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `subtotal` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `coupon_discount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `shipping_charge` decimal(10,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total` decimal(10,2) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `shiprocket_order_id` varchar(255) DEFAULT NULL,
  `shiprocket_shipment_id` varchar(255) DEFAULT NULL,
  `awb_code` varchar(255) DEFAULT NULL,
  `courier_name` varchar(255) DEFAULT NULL,
  `tracking_url` varchar(255) DEFAULT NULL,
  `expected_delivery_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  CONSTRAINT `fk_orders_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Order Items
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `variant_id` bigint(20) unsigned DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_sku` varchar(255) NOT NULL,
  `variant_details` varchar(255) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `mrp` decimal(10,2) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `tax_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Order Timelines
CREATE TABLE `order_timelines` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `status` varchar(255) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_order_timelines_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Payments
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `method` enum('razorpay','cod') NOT NULL DEFAULT 'cod',
  `status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'INR',
  `gateway_response` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. Reviews
CREATE TABLE `reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `order_item_id` bigint(20) unsigned DEFAULT NULL,
  `rating` tinyint(4) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `body` text NOT NULL,
  `admin_reply` text DEFAULT NULL,
  `is_verified_purchase` tinyint(1) NOT NULL DEFAULT '0',
  `is_approved` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_reviews_order_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. Review Images
CREATE TABLE `review_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `review_id` bigint(20) unsigned NOT NULL,
  `path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_review_images_review` FOREIGN KEY (`review_id`) REFERENCES `reviews` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 19. Coupon Usages
CREATE TABLE `coupon_usages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned NOT NULL,
  `discount_applied` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_coupon_usages_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_coupon_usages_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_coupon_usages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 20. Settings
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` longtext DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 21. OTPs
CREATE TABLE `otps` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `phone` varchar(15) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `otp` varchar(6) NOT NULL,
  `action` varchar(255) NOT NULL DEFAULT 'login',
  `attempts` int(11) NOT NULL DEFAULT '0',
  `resend_count` int(11) NOT NULL DEFAULT '0',
  `last_sent_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `otps_phone_idx` (`phone`),
  KEY `otps_email_idx` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 22. Return Requests
CREATE TABLE `return_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `order_item_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `type` enum('return','exchange') NOT NULL DEFAULT 'return',
  `reason` text NOT NULL,
  `status` enum('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_return_requests_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_return_requests_order_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_return_requests_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 23. Personal Access Tokens (Sanctum)
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------
-- SEED DATA
-- -------------------------------------------------------------

-- Seed Admin User (password is "admin123")
INSERT INTO `admin_users` (`name`, `email`, `password`, `role`, `is_active`) VALUES
('Admin User', 'admin@velora.in', '$2y$12$P5N5kGqO2UeB5q0T3l2t5eF.E8fQ3Kox1Uj7qE8qFvJ1iJ2M.u2y2', 'super_admin', 1);

-- Seed Categories
-- Main Bottomwear
INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `is_featured`, `sort_order`, `is_active`) VALUES
(1, NULL, 'Women\'s Bottomwear', 'womens-bottomwear', 'Premium women\'s bottomwear, leggings, and churidars designed for ultimate comfort and elegance.', 1, 1, 1);

-- Subcategories under Bottomwear
INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `is_featured`, `sort_order`, `is_active`) VALUES
(2, 1, 'Leggings', 'leggings', 'Premium stretch fabric leggings for every occasion.', 1, 1, 1),
(3, 1, 'Churidar & Ankle Leggings', 'churidar-ankle-leggings', 'Elegant ethnic and daily wear ankle-length bottomwear.', 1, 2, 1),
(4, 1, 'Jeggings', 'jeggings', 'Denim style comfort jeggings.', 1, 3, 1);

-- Child categories under Leggings (Parent ID: 2)
INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `is_featured`, `sort_order`, `is_active`) VALUES
(5, 2, 'Cotton Leggings', 'cotton-leggings', 'Cotton Leggings in premium styles.', 0, 1, 1),
(6, 2, 'Premium Leggings', 'premium-leggings', 'Premium Leggings in premium styles.', 0, 2, 1),
(7, 2, 'High Waist Leggings', 'high-waist-leggings', 'High Waist Leggings in premium styles.', 0, 3, 1),
(8, 2, 'Sports Leggings', 'sports-leggings', 'Sports Leggings in premium styles.', 0, 4, 1),
(9, 2, 'Gym Leggings', 'gym-leggings', 'Gym Leggings in premium styles.', 0, 5, 1),
(10, 2, 'Maternity Leggings', 'maternity-leggings', 'Maternity Leggings in premium styles.', 0, 6, 1);

-- Child categories under Churidars (Parent ID: 3)
INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `is_featured`, `sort_order`, `is_active`) VALUES
(11, 3, 'Churidar Leggings', 'churidar-leggings', 'Churidar Leggings in premium styles.', 0, 1, 1),
(12, 3, 'Ankle Leggings', 'ankle-leggings', 'Ankle Leggings in premium styles.', 0, 2, 1);

-- Future Categories
INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `is_featured`, `sort_order`, `is_active`) VALUES
(13, NULL, 'T-Shirts', 't-shirts', 'Comfortable daily wear tees.', 0, 2, 1),
(14, NULL, 'Tops', 'tops', 'Elegant tunics and daily tops.', 0, 3, 1),
(15, NULL, 'Innerwear', 'innerwear', 'Super soft premium innerwear.', 0, 4, 1),
(16, NULL, 'Sportswear', 'sportswear', 'High performance sports bottoms and tops.', 0, 5, 1),
(17, NULL, 'Ethnic Wear', 'ethnic-wear', 'Traditional bottoms, palazzos and skirts.', 0, 6, 1);

-- Seed Products
INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `child_category_id`, `name`, `slug`, `sku`, `barcode`, `hsn_code`, `gst_percentage`, `short_description`, `description`, `mrp`, `selling_price`, `discount_percentage`, `discount_amount`, `stock`, `weight`, `length`, `width`, `height`, `thumbnail`, `is_featured`, `is_new_arrival`, `is_trending`, `is_best_seller`, `is_offer_product`, `is_recommended`, `is_cod_available`, `is_pre_order`, `offer_badge`) VALUES
(1, 1, 2, 5, 'Velora Luxe Cotton Leggings', 'velora-luxe-cotton-leggings', 'VLR-CL-001', '8901234560012', '61152100', 5.00, 'Ultra-soft combed organic cotton leggings with 4-way stretch comfort.', 'Crafted from the finest combed organic cotton blended with premium elastane, our Luxe Cotton Leggings offer a second-skin feel. Perfect for daily wear, these leggings feature an anti-chafing flatlock stitch and a comfortable elasticated waistband that does not roll down. Experience premium softness that lasts wash after wash.', 1299.00, 799.00, 38.00, 500.00, 120, 0.22, 28.00, 20.00, 2.00, 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80', 1, 1, 1, 1, 0, 1, 1, 0, 'BESTSELLER'),
(2, 1, 2, 7, 'Velora Elite High Waist Leggings', 'velora-elite-high-waist-leggings', 'VLR-HW-002', '8901234560029', '61152100', 12.00, 'Premium high-waist leggings with tummy control and dual side pockets.', 'Engineered for fashion and function, the Velora Elite High Waist Leggings feature a double-layered waistband for optimal compression and tummy control. Made from our signature interlocked nylon-spandex fabric, they are 100% squat-proof and feature sleek side pockets to carry your phone or keys on the go.', 1999.00, 1299.00, 35.00, 700.00, 80, 0.25, 30.00, 20.00, 2.50, 'https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80', 1, 1, 0, 1, 1, 1, 1, 0, 'TUMMY CONTROL'),
(3, 1, 3, 11, 'Velora Classic Churidar Leggings', 'velora-classic-churidar-leggings', 'VLR-CH-003', '8901234560036', '61152100', 5.00, 'Traditional ethnic churidar leggings with multiple gatherings at ankle.', 'Accentuate your ethnic look with the Velora Classic Churidar Leggings. Made from premium combed cotton, they feature extra length to create elegant folds (churis) at the ankles. Soft, breathable, and designed with a comfortable drawstring/elastic mix waist to complement your daily kurtis and anarkalis.', 899.00, 549.00, 39.00, 350.00, 150, 0.24, 32.00, 18.00, 1.80, 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=600&q=80', 0, 0, 1, 1, 0, 0, 1, 0, 'ETHNIC STYLE'),
(4, 1, 2, 9, 'Velora Gym Pro Squat-Proof Leggings', 'velora-gym-pro-squat-proof-leggings', 'VLR-GY-004', '8901234560043', '61152100', 12.00, 'Dry-fit performance athletic gym wear leggings for intensive training.', 'Unleash your potential with Gym Pro Leggings. Engineered specifically for high-intensity gym workouts, running, and heavy squat sessions. Features moisture-wicking quick-dry fabric, breathable mesh panelling behind the knees, and reinforced stitching for durability.', 2499.00, 1499.00, 40.00, 1000.00, 90, 0.28, 28.50, 20.00, 2.00, 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=600&q=80', 1, 0, 1, 0, 0, 1, 1, 0, 'ATHLETIC FIT'),
(5, 1, 2, 10, 'Velora Maternity Support Leggings', 'velora-maternity-support-leggings', 'VLR-ML-005', '8901234560050', '61152100', 5.00, 'Over-the-belly super-elastic cotton leggings for absolute comfort during pregnancy.', 'Designed with your comfort in mind, our Maternity Leggings grow with your bump. Featuring an expandable, over-the-belly waistband made from hypoallergenic, breathable organic cotton. Offers gentle back and abdominal support to reduce pressure, making it your go-to everyday wear from first trimester to postpartum.', 1499.00, 999.00, 33.00, 500.00, 50, 0.27, 29.00, 22.00, 3.00, 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80', 0, 1, 0, 0, 0, 0, 1, 0, 'MATERNITY SPECIAL');

-- Product Images
INSERT INTO `product_images` (`product_id`, `path`, `alt_text`, `sort_order`, `is_thumbnail`) VALUES
(1, 'products/velora-luxe-cotton-leggings_0.jpg', 'Velora Luxe Cotton Leggings', 0, 1),
(2, 'products/velora-elite-high-waist-leggings_0.jpg', 'Velora Elite High Waist Leggings', 0, 1),
(3, 'products/velora-classic-churidar-leggings_0.jpg', 'Velora Classic Churidar Leggings', 0, 1),
(4, 'products/velora-gym-pro-squat-proof-leggings_0.jpg', 'Velora Gym Pro Squat-Proof Leggings', 0, 1),
(5, 'products/velora-maternity-support-leggings_0.jpg', 'Velora Maternity Support Leggings', 0, 1);

-- Product Specifications
INSERT INTO `product_specifications` (`product_id`, `key`, `value`, `sort_order`) VALUES
(1, 'Fabric', '95% Organic Combed Cotton, 5% Spandex', 1),
(1, 'Waistband', 'Comfort Elastic Mid-Rise', 2),
(1, 'Stretch', '4-Way Super Stretch', 3),
(1, 'Fit', 'Ankle Length Slim Fit', 4),
(2, 'Fabric', '82% Nylon, 18% Spandex Interlocked', 1),
(2, 'Waistband', '4.5 Inch High-Rise Compression Waistband', 2),
(2, 'Pockets', 'Dual Secure Side Pockets', 3),
(2, 'Stretch', 'Squat-Proof 4-Way Stretch', 4),
(3, 'Fabric', '95% Super-combed Cotton, 5% Spandex', 1),
(3, 'Length', 'Extra-long (44 inches) for Churi folds', 2),
(3, 'Waistband', 'Drawstring + Elastic hybrid waist', 3),
(3, 'Fit', 'Traditional Churidar Fit', 4),
(4, 'Fabric', '78% Polyester, 22% Elastane Dry-Fit', 1),
(4, 'Stitch', 'Reinforced Interlock Flatlock', 2),
(4, 'Feature', 'Moisture-Wicking & Squat-Proof', 3),
(4, 'Waist', 'Wide Elastic High Rise', 4),
(5, 'Fabric', '92% Organic Cotton, 8% Elastane Bump Panel', 1),
(5, 'Support', 'Built-in U-shaped belly support', 2),
(5, 'Waistband', 'Extra Stretchy Over-The-Belly Panel', 3),
(5, 'Safety', 'Oeko-Tex Certified Non-toxic Dyeing', 4);

-- Seed Settings
INSERT INTO `settings` (`key`, `value`, `group`) VALUES
('site_name', 'Velora', 'general'),
('site_email', 'contact@velora.in', 'general'),
('support_phone', '1800123456', 'general'),
('currency', 'INR', 'general'),
('currency_symbol', '₹', 'general'),
('free_shipping_threshold', '999.00', 'shipping'),
('default_shipping_charge', '99.00', 'shipping'),
('cod_charge', '49.00', 'shipping');

-- Seed Coupons
INSERT INTO `coupons` (`code`, `description`, `type`, `value`, `min_purchase`, `max_discount`, `is_active`) VALUES
('VELORA20', 'Get 20% off on your purchase above ₹999', 'percentage', 20.00, 999.00, 500.00, 1),
('WELCOME100', 'Flat ₹100 discount on your first purchase', 'flat', 100.00, 499.00, 100.00, 1);

-- Product Variants
-- Seed Burgundy, Charcoal Black, Navy Blue, Olive Green variants for Product 1 (Luxe Cotton Leggings)
INSERT INTO `product_variants` (`product_id`, `size`, `color`, `color_hex`, `sku`, `barcode`, `stock`, `additional_price`, `weight`, `length`, `width`, `height`) VALUES
(1, 'S', 'Burgundy', '#6B1A2A', 'VLR-CL-001-BU-S', '890123456001201', 30, 0.00, 0.22, 28.00, 20.00, 2.00),
(1, 'M', 'Burgundy', '#6B1A2A', 'VLR-CL-001-BU-M', '890123456001202', 30, 0.00, 0.22, 28.00, 20.00, 2.00),
(1, 'L', 'Burgundy', '#6B1A2A', 'VLR-CL-001-BU-L', '890123456001203', 30, 0.00, 0.22, 28.00, 20.00, 2.00),
(1, 'XL', 'Burgundy', '#6B1A2A', 'VLR-CL-001-BU-XL', '890123456001204', 30, 0.00, 0.22, 28.00, 20.00, 2.00),
(1, 'S', 'Charcoal Black', '#1C1C1C', 'VLR-CL-001-BL-S', '890123456001205', 40, 0.00, 0.22, 28.00, 20.00, 2.00),
(1, 'M', 'Charcoal Black', '#1C1C1C', 'VLR-CL-001-BL-M', '890123456001206', 40, 0.00, 0.22, 28.00, 20.00, 2.00),
(1, 'L', 'Charcoal Black', '#1C1C1C', 'VLR-CL-001-BL-L', '890123456001207', 40, 0.00, 0.22, 28.00, 20.00, 2.00),
(1, 'XL', 'Charcoal Black', '#1C1C1C', 'VLR-CL-001-BL-XL', '890123456001208', 40, 0.00, 0.22, 28.00, 20.00, 2.00);

-- Seed Navy Blue and Black variants for Product 2 (Elite High Waist)
INSERT INTO `product_variants` (`product_id`, `size`, `color`, `color_hex`, `sku`, `barcode`, `stock`, `additional_price`, `weight`, `length`, `width`, `height`) VALUES
(2, 'S', 'Navy Blue', '#1E2D4A', 'VLR-HW-002-NV-S', '890123456002901', 25, 0.00, 0.25, 30.00, 20.00, 2.50),
(2, 'M', 'Navy Blue', '#1E2D4A', 'VLR-HW-002-NV-M', '890123456002902', 25, 0.00, 0.25, 30.00, 20.00, 2.50),
(2, 'L', 'Navy Blue', '#1E2D4A', 'VLR-HW-002-NV-L', '890123456002903', 25, 0.00, 0.25, 30.00, 20.00, 2.50),
(2, 'XL', 'Navy Blue', '#1E2D4A', 'VLR-HW-002-NV-XL', '890123456002904', 25, 0.00, 0.25, 30.00, 20.00, 2.50),
(2, 'M', 'Charcoal Black', '#1C1C1C', 'VLR-HW-002-BL-M', '890123456002905', 30, 0.00, 0.25, 30.00, 20.00, 2.50),
(2, 'L', 'Charcoal Black', '#1C1C1C', 'VLR-HW-002-BL-L', '890123456002906', 30, 0.00, 0.25, 30.00, 20.00, 2.50);

SET FOREIGN_KEY_CHECKS = 1;
