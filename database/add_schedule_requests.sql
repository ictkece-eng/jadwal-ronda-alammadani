-- Add schedule_requests table for user request feature
-- Run this in TiDB Cloud

USE `ronda`;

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
