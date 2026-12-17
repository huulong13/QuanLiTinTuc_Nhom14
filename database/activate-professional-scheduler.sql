-- Chạy riêng trong schema Mạch Tin đã được chọn. Bản phục hồi không tự bật lịch.
SET time_zone = '+07:00';
DELIMITER $$
CREATE TRIGGER IF NOT EXISTS machtin_scheduled_notice
AFTER UPDATE ON posts FOR EACH ROW
BEGIN
    IF OLD.status = 'scheduled' AND NEW.status = 'published' THEN
        INSERT INTO pro_events(channel,post_id,category_id,title,destination)
        VALUES ('reader',NEW.id,NEW.category_id,NEW.title,'article');
    END IF;
END$$
DELIMITER ;
CREATE EVENT IF NOT EXISTS machtin_publish_due
ON SCHEDULE EVERY 1 MINUTE
ON COMPLETION PRESERVE ENABLE
DO UPDATE posts SET status='published'
WHERE status='scheduled' AND publish_at<=NOW()
ORDER BY publish_at,id LIMIT 50;
