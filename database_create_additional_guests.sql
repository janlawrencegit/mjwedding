-- Create table for additional guests (Guest 2, 3, 4, etc.)
-- Each additional guest is linked to a primary RSVP entry

CREATE TABLE IF NOT EXISTS rsvp_additional_guests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rsvp_id INT NOT NULL,
    guest_name VARCHAR(255) NOT NULL,
    age_group ENUM('adult', 'child', 'infant') DEFAULT 'adult',
    email VARCHAR(255) NULL,
    phone VARCHAR(50) NULL,
    attendance_status ENUM('attending', 'not_attending', 'maybe') DEFAULT 'attending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rsvp_id) REFERENCES rsvp(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add index for faster lookup
CREATE INDEX idx_rsvp_id ON rsvp_additional_guests(rsvp_id);

-- Update existing rsvp table to track total guests
ALTER TABLE rsvp
MODIFY COLUMN number_of_guests INT DEFAULT 1 COMMENT 'Total number of guests including primary';
