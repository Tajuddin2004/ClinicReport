-- Add sms_sent_at column to reports table
ALTER TABLE reports ADD COLUMN sms_sent_at TIMESTAMP NULL AFTER email_sent_at;
