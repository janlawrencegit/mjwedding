-- Create RSVP Codes Table
CREATE TABLE IF NOT EXISTS rsvp_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) UNIQUE NOT NULL,
    guest_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    is_used BOOLEAN DEFAULT FALSE,
    used_at DATETIME NULL,
    rsvp_id INT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    FOREIGN KEY (rsvp_id) REFERENCES rsvp(id) ON DELETE SET NULL
);

-- Add index for faster lookup
CREATE INDEX idx_code ON rsvp_codes(code);
CREATE INDEX idx_is_used ON rsvp_codes(is_used);

-- Add rsvp_code column to existing rsvp table
ALTER TABLE rsvp ADD COLUMN rsvp_code VARCHAR(20) NULL AFTER id;
