CREATE DATABASE IF NOT EXISTS photo_competition
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE photo_competition;

CREATE TABLE IF NOT EXISTS submissions (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(120) NOT NULL,
  usn VARCHAR(30) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  branch VARCHAR(80) NOT NULL,
  semester TINYINT UNSIGNED NOT NULL,
  photo_title VARCHAR(140) NOT NULL,
  category VARCHAR(50) NOT NULL,
  camera_type VARCHAR(80) NOT NULL,
  caption TEXT NOT NULL,
  genres_json TEXT NOT NULL,
  photo_path VARCHAR(255) NOT NULL,
  rules_accepted TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_submissions_created_at (created_at),
  KEY idx_submissions_category (category)
) ENGINE=InnoDB;
