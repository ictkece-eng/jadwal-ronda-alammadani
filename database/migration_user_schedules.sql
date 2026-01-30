-- Migration: Add user_id to schedules table
-- Run this AFTER setup.sql if you already have data

-- Add user_id column (nullable for backward compatibility)
ALTER TABLE schedules ADD COLUMN user_id BIGINT UNSIGNED NULL AFTER id;

-- Add foreign key index
ALTER TABLE schedules ADD KEY idx_schedules_user_id (user_id);

-- Optional: Assign existing schedules to almadani user (id=2)
-- UPDATE schedules SET user_id = 2 WHERE user_id IS NULL;
