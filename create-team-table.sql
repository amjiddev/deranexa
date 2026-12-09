USE deranexa;

CREATE TABLE IF NOT EXISTS team_page_settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hero_title VARCHAR(255) DEFAULT 'Meet Our Team',
    hero_description LONGTEXT DEFAULT 'Talented professionals dedicated to your success',
    hero_image VARCHAR(255) NULL,
    show_hero TINYINT(1) DEFAULT 1,
    items_per_page INT DEFAULT 12,
    display_layout VARCHAR(255) DEFAULT 'grid',
    sections_config JSON NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_updated_at (updated_at)
);

INSERT IGNORE INTO team_page_settings (hero_title, hero_description, show_hero, items_per_page, display_layout, created_at, updated_at) 
VALUES ('Meet Our Team', 'Talented professionals dedicated to your success', 1, 12, 'grid', NOW(), NOW());
