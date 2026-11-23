CREATE DATABASE IF NOT EXISTS php_media CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_media;

CREATE TABLE IF NOT EXISTS media (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    catalog_no VARCHAR(30) NOT NULL UNIQUE,
    title VARCHAR(180) NOT NULL,
    type VARCHAR(30) NOT NULL,
    available BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_media_type CHECK (type IN ('book', 'film', 'music', 'game', 'podcast'))
) ENGINE=InnoDB;

INSERT INTO media (catalog_no, title, type, available) VALUES
    ('MED-001', 'Clean Architecture', 'book', 1),
    ('MED-002', 'Blade Runner 2049', 'film', 1),
    ('MED-003', 'Random Access Memories', 'music', 0),
    ('MED-004', 'Outer Wilds', 'game', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);