-- One-shot setup for TiDB Cloud / MySQL compatible
--
-- If you already created a database in TiDB Cloud, you can:
-- - remove the CREATE DATABASE / USE lines, OR
-- - change `ronda` below to your DB_NAME.

CREATE DATABASE IF NOT EXISTS `ronda` DEFAULT CHARACTER SET utf8mb4;
USE `ronda`;

-- ---------- Schema ----------
CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  name VARCHAR(100) NULL,
  blok VARCHAR(20) NULL, -- Blok rumah: A, B, C, dll
  phone VARCHAR(20) NULL, -- No HP
  role VARCHAR(20) NOT NULL, -- 'admin' | 'user'
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS schedules (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  schedule_date DATE NOT NULL,
  PRIMARY KEY (id),
  KEY idx_schedules_user_id (user_id),
  KEY idx_schedules_date (schedule_date),
  UNIQUE KEY uq_schedule_user_date (schedule_date, user_id) -- Allow multiple users per date, but not duplicate
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS coordinators (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NULL,
  area VARCHAR(100) NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sessions table (recommended for serverless deployments like Vercel)
CREATE TABLE IF NOT EXISTS sessions (
  id VARCHAR(128) NOT NULL,
  data BLOB NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sessions_updated_at (updated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Schedule requests table (warga request tanggal ronda)
CREATE TABLE IF NOT EXISTS schedule_requests (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  requested_date DATE NOT NULL,
  reason VARCHAR(255) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending', -- 'pending', 'approved', 'rejected'
  reviewed_by BIGINT UNSIGNED NULL, -- admin/koordinator who reviewed
  reviewed_at TIMESTAMP NULL,
  review_note VARCHAR(255) NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_request_user (user_id),
  KEY idx_request_date (requested_date),
  KEY idx_request_status (status),
  UNIQUE KEY uq_request_user_date (user_id, requested_date) -- One request per user per date
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Seed (idempotent-ish) ----------
-- Passwords: admin12345 / almadani12345
INSERT INTO users (username, name, role, password_hash) VALUES
('admin', 'Administrator', 'admin', '$2y$10$jF0gbK0KZypFZBZAYYmhd.Em6iCvxVwXs1wcuwEU2GaW2e8tBDuAe'),
('almadani', 'User Almadani', 'almadani', '$2y$10$/GY4aw1g8BsaiGpE3kURO.QOAZO5JBwAjE9iprINn3T2iPqwY3iY2')
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  role = VALUES(role),
  password_hash = VALUES(password_hash);

-- Coordinators (insert if not exists by name)
INSERT INTO coordinators (name, phone, area)
SELECT 'Pak Budi', '0812-0000-0001', 'Blok A'
WHERE NOT EXISTS (SELECT 1 FROM coordinators WHERE name='Pak Budi');

INSERT INTO coordinators (name, phone, area)
SELECT 'Bu Sari',  '0812-0000-0002', 'Blok B'
WHERE NOT EXISTS (SELECT 1 FROM coordinators WHERE name='Bu Sari');

INSERT INTO coordinators (name, phone, area)
SELECT 'Mas Andi', '0812-0000-0003', 'Blok C'
WHERE NOT EXISTS (SELECT 1 FROM coordinators WHERE name='Mas Andi');
