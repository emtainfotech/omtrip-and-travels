-- =============================================================================
-- OM Trip and Travels — Address & Pincode Update SQL
-- Target : MySQL 5.7+ / 8.0+ / MariaDB (Hostinger phpMyAdmin safe)
-- =============================================================================

SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO `settings` (`key`, `value`, `type`, `group`, `label`)
VALUES ('address', 'C/O Udayraj Singh Kushwah, C-2/202, Mahesh Gard Line, Indore, PO: Army Head Quarter, Dist: Indore, Madhya Pradesh - 452006', 'textarea', 'general', 'Full Address')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);

INSERT INTO `settings` (`key`, `value`, `type`, `group`, `label`)
VALUES ('pincode', '452006', 'text', 'general', 'Pincode')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);

UPDATE `blog_posts`
SET `content` = REPLACE(`content`, 'Vijay Nagar desk at +91 99269 00522', 'Indore desk at +91 99269 00522 / +91 98262 58844');

COMMIT;
