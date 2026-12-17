SET NAMES utf8mb4;
-- Áp dụng cho database riêng của Mạch Tin. Mặc định giữ nguyên menu đang có.
SET @machtin_ddl = IF(
    EXISTS(SELECT 1 FROM information_schema.COLUMNS
           WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='categories' AND COLUMN_NAME='show_in_menu'),
    'SELECT 1',
    'ALTER TABLE categories ADD COLUMN show_in_menu TINYINT(1) NOT NULL DEFAULT 1'
);
PREPARE machtin_stmt FROM @machtin_ddl;
EXECUTE machtin_stmt;
DEALLOCATE PREPARE machtin_stmt;
