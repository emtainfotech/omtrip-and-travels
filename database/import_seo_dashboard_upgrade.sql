-- =============================================================================
-- OM Trip and Travels — SEO & Digital Marketing Dashboard Schema Upgrade SQL
-- Safe incremental upgrade for existing Hostinger MySQL / MariaDB databases.
-- Also auto-migrated automatically on first visit to /admin/seo.
-- =============================================================================

SET NAMES utf8mb4;

-- Upgrade pages_seo with Focus Keywords, Robots, Page Heading & Editable SEO Content
ALTER TABLE `pages_seo`
    ADD COLUMN IF NOT EXISTS `meta_keywords` TEXT NULL AFTER `meta_description`,
    ADD COLUMN IF NOT EXISTS `robots` VARCHAR(100) NULL DEFAULT 'index, follow' AFTER `meta_keywords`,
    ADD COLUMN IF NOT EXISTS `page_heading` VARCHAR(255) NULL AFTER `canonical`,
    ADD COLUMN IF NOT EXISTS `seo_content` LONGTEXT NULL AFTER `page_heading`;

-- Seed default global keywords setting if missing
INSERT INTO `settings` (`key`, `value`, `type`, `group`, `label`)
VALUES (
    'default_meta_keywords',
    'Force Urbania 16+1 Indore, Force Urbania Maharaja Indore, Tempo Traveller Indore, 14+1 Tempo Traveller Indore, 17+1 Tempo Traveller Indore, 25+1 Tempo Traveller Indore, Indore to Ujjain taxi, Khatu Shyam Ji tour from Indore, Sanwaliya Seth darshan, OM Trip and Travels',
    'textarea',
    'seo',
    'Global Default Meta Keywords'
)
ON DUPLICATE KEY UPDATE `value` = COALESCE(NULLIF(`value`, ''), VALUES(`value`));
