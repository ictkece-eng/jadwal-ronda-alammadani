-- Add replacement_requests table for backup/replacement feature
-- Run this in TiDB Cloud / MySQL

USE `ronda`;

CREATE TABLE IF NOT EXISTS replacement_requests (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  schedule_id BIGINT UNSIGNED NOT NULL,         -- ID jadwal yang mau diganti
  schedule_date DATE NOT NULL,                  -- Tanggal jadwal (untuk query cepat)
  requester_id BIGINT UNSIGNED NOT NULL,        -- Warga yang minta ganti
  backup_id BIGINT UNSIGNED NULL,               -- Backup yang menggantikan (null = belum dipilih)
  reason VARCHAR(255) NULL,                     -- Alasan minta ganti
  status VARCHAR(20) NOT NULL DEFAULT 'pending', -- 'pending', 'approved', 'rejected', 'cancelled'
  reviewed_by BIGINT UNSIGNED NULL,             -- Koordinator yang review
  reviewed_at TIMESTAMP NULL,                   -- Waktu review
  review_note VARCHAR(255) NULL,                -- Catatan dari koordinator
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_replacement_schedule (schedule_id),
  KEY idx_replacement_requester (requester_id),
  KEY idx_replacement_backup (backup_id),
  KEY idx_replacement_status (status),
  KEY idx_replacement_date (schedule_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
