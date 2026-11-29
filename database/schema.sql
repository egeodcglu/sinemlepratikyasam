
CREATE DATABASE IF NOT EXISTS `sinemlepratikyasam_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `sinemlepratikyasam_db`;

CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(60) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(120) NOT NULL,
    `last_login` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `parent_id` INT UNSIGNED NULL DEFAULT NULL,
    `name` VARCHAR(120) NOT NULL,
    `slug` VARCHAR(140) NOT NULL UNIQUE,
    `description` VARCHAR(255) NULL,
    `image_path` VARCHAR(255) NULL,
    `display_order` INT NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_category_parent` (`parent_id`),
    INDEX `idx_category_slug` (`slug`),
    INDEX `idx_category_active` (`is_active`, `display_order`),
    INDEX `idx_cat_active_order` (`is_active`, `display_order`, `id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `products` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(220) NOT NULL UNIQUE,
    `summary` VARCHAR(300) NULL,
    `description` TEXT NULL,
    `features` TEXT NULL COMMENT 'JSON veya satır satır ayrılmış ürün özellikleri',
    `primary_image` VARCHAR(255) NULL,
    `price` DECIMAL(10,2) NULL DEFAULT 0.00,
    `old_price` DECIMAL(10,2) NULL DEFAULT NULL,
    `source_price` DECIMAL(10,2) NULL DEFAULT NULL,
    `source_url` VARCHAR(500) NULL DEFAULT NULL,
    `stock_status` ENUM('in_stock', 'limited', 'out_of_stock', 'pre_order') NOT NULL DEFAULT 'in_stock',
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `is_best_seller` TINYINT(1) NOT NULL DEFAULT 0,
    `is_new` TINYINT(1) NOT NULL DEFAULT 0,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `is_draft` TINYINT(1) NOT NULL DEFAULT 0,
    `view_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `display_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_product_slug` (`slug`),
    INDEX `idx_product_category` (`category_id`),
    INDEX `idx_product_published` (`is_published`),
    INDEX `idx_product_featured` (`is_featured`),
    INDEX `idx_product_bestseller` (`is_best_seller`),
    INDEX `idx_prod_pub_draft_order` (`is_published`, `is_draft`, `display_order`, `id`),
    INDEX `idx_prod_cat_pub_draft_order` (`category_id`, `is_published`, `is_draft`, `display_order`, `id`),
    CONSTRAINT `fk_products_category` 
        FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `product_images` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `alt_text` VARCHAR(200) NULL,
    `display_order` INT NOT NULL DEFAULT 0,
    `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_images_product` (`product_id`),
    INDEX `idx_pimg_prod_prim_ord` (`product_id`, `is_primary`, `display_order`, `id`),
    CONSTRAINT `fk_images_product` 
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(60) NOT NULL UNIQUE,
    `setting_value` TEXT NULL,
    `setting_group` VARCHAR(40) NOT NULL DEFAULT 'general',
    `description` VARCHAR(255) NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `sender_name` VARCHAR(120) NOT NULL,
    `sender_email` VARCHAR(140) NOT NULL,
    `sender_phone` VARCHAR(40) NULL,
    `subject` VARCHAR(200) NOT NULL,
    `message` TEXT NOT NULL,
    `ip_address` VARCHAR(45) NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_messages_read` (`is_read`),
    INDEX `idx_messages_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `product_reviews` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `user_name` VARCHAR(100) NOT NULL,
    `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `comment` TEXT NOT NULL,
    `image_path` VARCHAR(255) NULL,
    `is_approved` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_review_product_approved` (`product_id`, `is_approved`),
    INDEX `idx_review_created` (`created_at`),
    CONSTRAINT `fk_reviews_product`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `product_questions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `user_name` VARCHAR(100) NOT NULL,
    `question` TEXT NOT NULL,
    `answer` TEXT NULL,
    `answered_at` DATETIME NULL,
    `is_approved` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_question_product_approved` (`product_id`, `is_approved`),
    INDEX `idx_question_created` (`created_at`),
    CONSTRAINT `fk_questions_product`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`, `description`) VALUES
('site_title', 'Sinemle Pratik Yaşam', 'general', 'Site Ana Başlığı'),
('site_tagline', 'Ev, Mutfak ve Pratik Yaşam Çözümleri', 'general', 'Site Sloganı'),
('whatsapp_phone', '905301783454', 'contact', 'WhatsApp Sipariş Numarası'),
('whatsapp_display', '+90 530 178 34 54', 'contact', 'Görünen Telefon Numarası'),
('contact_email', 'bilgi@sinemlepratikyasam.com', 'contact', 'İletişim E-Posta Adresi'),
('instagram_url', 'https://instagram.com/ayse_sinem_odacioglu', 'social', 'Instagram Sayfası'),
('working_hours', 'Pazartesi - Cumartesi: 09:30 - 18:30', 'contact', 'Çalışma Saatleri'),
('shipping_info', 'Şehir İçi Elden Teslimat', 'general', 'Teslimat Bilgisi')
ON DUPLICATE KEY UPDATE `setting_key`=`setting_key`;

