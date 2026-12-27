-- ============================================================
-- Hidden Spots Finder — database schema (MySQL / MariaDB)
-- Import this file in phpMyAdmin (or: mysql -u root < schema.sql)
-- ============================================================

CREATE DATABASE IF NOT EXISTS hidden_spots
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hidden_spots;

-- Registered users. `password` stores a password_hash() value, never plain text.
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(25)  NOT NULL,
    email      VARCHAR(60)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    birthday   DATETIME     NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

-- Place categories (seeded below so the app works out of the box).
CREATE TABLE IF NOT EXISTS categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE
) ENGINE = InnoDB;

INSERT IGNORE INTO categories (name) VALUES
    ('Nature'), ('Cafe'), ('Food'), ('Culture'),
    ('Adventure'), ('Relaxing'), ('Studying'), ('Romantic');

-- A "hidden spot" published by a user.
CREATE TABLE IF NOT EXISTS places (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT NOT NULL,
    category_id   INT NOT NULL,
    name          VARCHAR(50) NOT NULL,
    description   TEXT,
    location_name VARCHAR(200),
    latitude      DECIMAL(10, 8),
    longitude     DECIMAL(11, 8),
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE = InnoDB;

-- Photos of a place (files live in /uploads, paths are stored here).
CREATE TABLE IF NOT EXISTS place_images (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    place_id   INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    FOREIGN KEY (place_id) REFERENCES places(id) ON DELETE CASCADE
) ENGINE = InnoDB;

-- One review (1-5 stars + comment) per user per place.
CREATE TABLE IF NOT EXISTS reviews (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    place_id   INT NOT NULL,
    rating     INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment    TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (user_id, place_id),
    FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
    FOREIGN KEY (place_id) REFERENCES places(id) ON DELETE CASCADE
) ENGINE = InnoDB;

-- Places a user saved to their favorites.
CREATE TABLE IF NOT EXISTS favorites (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id  INT NOT NULL,
    place_id INT NOT NULL,
    UNIQUE (user_id, place_id),
    FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
    FOREIGN KEY (place_id) REFERENCES places(id) ON DELETE CASCADE
) ENGINE = InnoDB;
