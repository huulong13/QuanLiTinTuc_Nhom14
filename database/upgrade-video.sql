SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS video_categories (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(75) NOT NULL UNIQUE, linked_category_id INT UNSIGNED NULL,
 FOREIGN KEY(linked_category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO video_categories(name,linked_category_id) VALUES
 ('Thời sự',NULL),('Công nghệ',(SELECT id FROM categories WHERE name='Công nghệ' LIMIT 1)),('Thể thao',NULL),
 ('Giải trí',NULL),('Đời sống',(SELECT id FROM categories WHERE name='Đời sống' LIMIT 1)),('Giáo dục',(SELECT id FROM categories WHERE name='Học tập' LIMIT 1));

CREATE TABLE IF NOT EXISTS videos (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, author_id INT UNSIGNED NOT NULL, category_id INT UNSIGNED NOT NULL,
 thumbnail_id INT UNSIGNED NULL, title VARCHAR(180) NOT NULL, description TEXT NOT NULL,
 source ENUM('upload','youtube') NOT NULL, asset VARCHAR(40) NOT NULL, duration INT UNSIGNED NULL,
 status ENUM('draft','pending','published','scheduled','trash') NOT NULL DEFAULT 'draft',
 featured BOOLEAN NOT NULL DEFAULT FALSE, views BIGINT UNSIGNED NOT NULL DEFAULT 0,
 publish_at DATETIME NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 KEY ix_video_latest(status,publish_at DESC,id DESC), KEY ix_video_popular(status,views DESC,publish_at DESC,id DESC),
 FOREIGN KEY(author_id) REFERENCES users(id), FOREIGN KEY(category_id) REFERENCES video_categories(id),
 FOREIGN KEY(thumbnail_id) REFERENCES media(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS video_reactions (
 user_id INT UNSIGNED NOT NULL, video_id INT UNSIGNED NOT NULL, kind ENUM('like','save') NOT NULL,
 PRIMARY KEY(user_id,video_id,kind), KEY ix_video_reaction(video_id,kind),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY(video_id) REFERENCES videos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS video_comments (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, video_id INT UNSIGNED NOT NULL, user_id INT UNSIGNED NOT NULL,
 parent_id BIGINT UNSIGNED NULL, body VARCHAR(1500) NOT NULL,
 status ENUM('pending','visible','hidden') NOT NULL DEFAULT 'pending', created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY ix_video_comment(video_id,status,id), KEY ix_video_moderate(status,id),
 FOREIGN KEY(video_id) REFERENCES videos(id), FOREIGN KEY(user_id) REFERENCES users(id),
 FOREIGN KEY(parent_id) REFERENCES video_comments(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS video_readers (
 video_id INT UNSIGNED NOT NULL, viewer CHAR(64) NOT NULL, seen_at DATETIME NOT NULL,
 PRIMARY KEY(video_id,viewer), KEY ix_video_seen(seen_at),
 FOREIGN KEY(video_id) REFERENCES videos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS video_daily_views (
 day DATE NOT NULL, video_id INT UNSIGNED NOT NULL, total BIGINT UNSIGNED NOT NULL DEFAULT 0,
 PRIMARY KEY(day,video_id), KEY ix_video_daily(video_id,day),
 FOREIGN KEY(video_id) REFERENCES videos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS article_videos (
 post_id INT UNSIGNED NOT NULL, video_id INT UNSIGNED NOT NULL,
 PRIMARY KEY(post_id,video_id), FOREIGN KEY(post_id) REFERENCES posts(id) ON DELETE CASCADE,
 FOREIGN KEY(video_id) REFERENCES videos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SET @ddl=IF(EXISTS(SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pro_events' AND COLUMN_NAME='video_id'),
 'DO 0','ALTER TABLE pro_events ADD COLUMN video_id INT UNSIGNED NULL, ADD CONSTRAINT fk_event_video FOREIGN KEY(video_id) REFERENCES videos(id) ON DELETE SET NULL');
PREPARE mach_video_ddl FROM @ddl; EXECUTE mach_video_ddl; DEALLOCATE PREPARE mach_video_ddl;
