-- Add allowed_guests column to rsvp_codes table
-- This column stores how many guests are allowed per RSVP code

ALTER TABLE rsvp_codes
ADD COLUMN allowed_guests INT DEFAULT 1 AFTER guest_name;

-- Update existing codes to have default of 1 guest if not set
UPDATE rsvp_codes SET allowed_guests = 1 WHERE allowed_guests IS NULL;

-- Optional: Add a comment to the column for documentation
ALTER TABLE rsvp_codes
MODIFY COLUMN allowed_guests INT DEFAULT 1 COMMENT 'Number of guests allowed for this RSVP code';

-- Example: Update specific codes to allow multiple guests
-- UPDATE rsvp_codes SET allowed_guests = 4 WHERE code = 'MJWED-ABC123';
-- UPDATE rsvp_codes SET allowed_guests = 2 WHERE code = 'MJWED-XYZ789';
