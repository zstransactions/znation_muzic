CREATE DATABASE IF NOT EXISTS music_share CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE music_share;

CREATE TABLE IF NOT EXISTS songs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    artist VARCHAR(150) NOT NULL,
    genre VARCHAR(80) DEFAULT 'Other',
    description TEXT,
    audio_file VARCHAR(255) NOT NULL,
    cover_file VARCHAR(255) DEFAULT NULL,
    downloads INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);