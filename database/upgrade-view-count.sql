CREATE TABLE IF NOT EXISTS post_readers (
    post_id INT UNSIGNED NOT NULL,
    viewer CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    seen_at DATETIME NOT NULL,
    PRIMARY KEY (post_id, viewer),
    KEY ix_post_reader_seen (seen_at),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
