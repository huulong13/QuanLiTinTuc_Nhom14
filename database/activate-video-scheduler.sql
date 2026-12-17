SET time_zone='+07:00';
DELIMITER $$
CREATE TRIGGER IF NOT EXISTS machtin_scheduled_video_notice
AFTER UPDATE ON videos FOR EACH ROW
BEGIN
    IF OLD.status='scheduled' AND NEW.status='published' THEN
        INSERT INTO pro_events(channel,video_id,category_id,title,destination)
        SELECT 'reader',NEW.id,linked_category_id,CONCAT('Video: ',NEW.title),'watch'
        FROM video_categories WHERE id=NEW.category_id;
        INSERT INTO pro_events(channel,video_id,title,destination)
        VALUES ('cms',NEW.id,CONCAT('Video đã xuất bản: ',NEW.title),'video_edit');
    END IF;
END$$
DELIMITER ;
CREATE EVENT IF NOT EXISTS machtin_publish_due_videos ON SCHEDULE EVERY 1 MINUTE
ON COMPLETION PRESERVE ENABLE DO
UPDATE videos SET status='published' WHERE status='scheduled' AND publish_at<=NOW()
ORDER BY publish_at,id LIMIT 50;
