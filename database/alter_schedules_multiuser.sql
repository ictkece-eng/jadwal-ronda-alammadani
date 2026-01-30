-- Run this SQL to allow multiple users per day in the schedules table
-- For existing database only

USE `ronda`;

-- Remove the old unique constraint on schedule_date only
-- Allow multiple users on the same date
ALTER TABLE schedules DROP INDEX uq_schedule_date;

-- Add new unique constraint: prevent duplicate user on same date, but allow multiple users per date
ALTER TABLE schedules ADD UNIQUE KEY uq_schedule_user_date (schedule_date, user_id);
