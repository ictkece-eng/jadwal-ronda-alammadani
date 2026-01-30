-- Add is_backup_available column to users table
-- This allows regular users (warga) to also be available as backup
-- Run this in TiDB Cloud / MySQL

ALTER TABLE users ADD COLUMN is_backup_available TINYINT(1) NOT NULL DEFAULT 0;

-- Index for faster lookup
CREATE INDEX idx_users_backup_available ON users(is_backup_available);
