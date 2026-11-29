-- Sinemle Pratik Yaşam - Revizyon 3 Migration
-- Ürün Değerlendirmeleri ve Soru & Cevap Tabloları

USE `sinemlepratikyasam_db`;

-- 1. Ürün Değerlendirmeleri (Yorum ve 5 Yıldızlı Puanlama)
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

-- 2. Ürün Soru & Cevap Tablosu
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

