-- ============================================
-- SAMPLE SQL QUERIES FOR CUSTOMIZATION
-- ============================================
-- Copy and paste these queries into phpMyAdmin
-- or MySQL command line to customize your event
-- ============================================

-- ============================================
-- 1. UPDATE EVENT INFORMATION
-- ============================================

-- Change event title and welcome message
UPDATE event_info
SET
    event_title = 'Sarah & Michael Wedding',
    welcome_message = 'Join us as we celebrate our love story and begin our forever together',
    event_date = '2026-06-15 16:00:00',
    hero_image = 'uploads/hero-image.jpg'
WHERE id = 1;

-- ============================================
-- 2. UPDATE DRESS CODE
-- ============================================

-- Option A: Formal
UPDATE attire
SET
    dress_code = 'Black Tie',
    description = 'Gentlemen: Tuxedos. Ladies: Floor-length evening gowns',
    icon = 'fas fa-user-tie'
WHERE id = 1;

-- Option B: Semi-Formal
UPDATE attire
SET
    dress_code = 'Semi-Formal',
    description = 'Gentlemen: Dark suits. Ladies: Cocktail dresses or elegant separates',
    icon = 'fas fa-user-tie'
WHERE id = 1;

-- Option C: Garden Party
UPDATE attire
SET
    dress_code = 'Garden Party Chic',
    description = 'Gentlemen: Light suits or blazers. Ladies: Sundresses or garden party attire',
    icon = 'fas fa-leaf'
WHERE id = 1;

-- ============================================
-- 3. UPDATE VENUE INFORMATION
-- ============================================

UPDATE location
SET
    venue_name = 'The Grand Ballroom at Riverside Estate',
    address = '123 Riverside Drive',
    city = 'Los Angeles',
    state = 'California',
    zip_code = '90001',
    latitude = 34.0522,
    longitude = -118.2437,
    directions = 'Valet parking available. Main entrance through the grand lobby. Garden ceremony site to the left.'
WHERE id = 1;

-- ============================================
-- 4. UPDATE TIMELINE / SCHEDULE
-- ============================================

-- Clear existing timeline (optional)
DELETE FROM timeline;

-- Wedding Timeline Example
INSERT INTO timeline (event_time, event_name, event_description, display_order, icon) VALUES
('15:30:00', 'Guest Arrival', 'Please arrive early to find your seats', 1, 'fas fa-door-open'),
('16:00:00', 'Ceremony Begins', 'The wedding ceremony commences', 2, 'fas fa-heart'),
('16:45:00', 'Cocktail Hour', 'Enjoy drinks and hors d\'oeuvres in the garden', 3, 'fas fa-glass-cheers'),
('17:45:00', 'Grand Entrance', 'Introducing the newlyweds', 4, 'fas fa-star'),
('18:00:00', 'Dinner Service', 'Three-course plated dinner', 5, 'fas fa-utensils'),
('19:30:00', 'First Dance', 'The newlyweds take to the floor', 6, 'fas fa-music'),
('19:45:00', 'Cake Cutting', 'Traditional cake cutting ceremony', 7, 'fas fa-birthday-cake'),
('20:00:00', 'Open Dancing', 'Dance the night away', 8, 'fas fa-compact-disc'),
('22:00:00', 'Grand Exit', 'Sparkler send-off', 9, 'fas fa-heart');

-- Birthday Party Timeline Example
-- INSERT INTO timeline (event_time, event_name, event_description, display_order, icon) VALUES
-- ('14:00:00', 'Guests Arrive', 'Welcome and check-in', 1, 'fas fa-door-open'),
-- ('14:30:00', 'Activities Begin', 'Games and entertainment', 2, 'fas fa-gamepad'),
-- ('16:00:00', 'Cake & Singing', 'Birthday cake celebration', 3, 'fas fa-birthday-cake'),
-- ('16:30:00', 'Food Service', 'Buffet dinner', 4, 'fas fa-utensils'),
-- ('18:00:00', 'Party Continues', 'Dancing and fun', 5, 'fas fa-music');

-- ============================================
-- 5. UPDATE GALLERY IMAGES
-- ============================================

-- Clear existing gallery (optional)
DELETE FROM gallery;

-- Add your gallery images
INSERT INTO gallery (image_path, caption, display_order, is_active) VALUES
('uploads/gallery/photo1.jpg', 'Our first date at the beach', 1, TRUE),
('uploads/gallery/photo2.jpg', 'The proposal under the stars', 2, TRUE),
('uploads/gallery/photo3.jpg', 'Celebrating with family', 3, TRUE),
('uploads/gallery/photo4.jpg', 'A beautiful sunset together', 4, TRUE),
('uploads/gallery/photo5.jpg', 'Our adventure in Paris', 5, TRUE),
('uploads/gallery/photo6.jpg', 'Laughing together', 6, TRUE),
('uploads/gallery/photo7.jpg', 'Forever begins now', 7, TRUE);

-- ============================================
-- 6. MANAGE GUEST LIST
-- ============================================

-- Clear existing guests (optional)
DELETE FROM guests;

-- Add guests - Wedding Example
INSERT INTO guests (guest_name, family_name, display_order, is_visible) VALUES
-- Bride's Family
('Maria Johnson', 'Johnson Family', 1, TRUE),
('Robert Johnson', 'Johnson Family', 2, TRUE),
('Emily Johnson', 'Johnson Family', 3, TRUE),
('Sarah Johnson', 'Johnson Family', 4, TRUE),

-- Groom's Family
('Michael Smith', 'Smith Family', 5, TRUE),
('Jennifer Smith', 'Smith Family', 6, TRUE),
('David Smith', 'Smith Family', 7, TRUE),
('Lisa Smith', 'Smith Family', 8, TRUE),

-- Friends
('Amanda Williams', 'Friends', 9, TRUE),
('Brian Davis', 'Friends', 10, TRUE),
('Christina Martinez', 'Friends', 11, TRUE),
('Daniel Rodriguez', 'Friends', 12, TRUE),
('Elizabeth Garcia', 'Friends', 13, TRUE),
('Frank Wilson', 'Friends', 14, TRUE),

-- Extended Family
('George Anderson', 'Anderson Family', 15, TRUE),
('Helen Anderson', 'Anderson Family', 16, TRUE),
('Ian Thompson', 'Thompson Family', 17, TRUE),
('Julia Thompson', 'Thompson Family', 18, TRUE);

-- Add more guests
INSERT INTO guests (guest_name, family_name, display_order, is_visible) VALUES
('Kevin Brown', 'Brown Family', 19, TRUE),
('Laura Taylor', 'Taylor Family', 20, TRUE);

-- Hide a guest (don't delete, just hide)
UPDATE guests SET is_visible = FALSE WHERE guest_name = 'John Doe';

-- ============================================
-- 7. VIEW RSVP RESPONSES
-- ============================================

-- View all RSVPs
SELECT * FROM rsvp ORDER BY submitted_at DESC;

-- Count RSVPs by status
SELECT
    attendance_status,
    COUNT(*) as count,
    SUM(number_of_guests) as total_guests
FROM rsvp
GROUP BY attendance_status;

-- View only attending guests
SELECT * FROM rsvp WHERE attendance_status = 'attending' ORDER BY guest_name;

-- Export guest emails (for sending updates)
SELECT guest_name, email FROM rsvp WHERE attendance_status = 'attending';

-- ============================================
-- 8. SPECIAL CUSTOMIZATIONS
-- ============================================

-- Add custom color scheme (store in event_info)
ALTER TABLE event_info ADD COLUMN theme_color VARCHAR(7) DEFAULT '#D4AF37';
UPDATE event_info SET theme_color = '#8B5CF6' WHERE id = 1; -- Purple theme

-- Add reception venue (if different from ceremony)
ALTER TABLE location ADD COLUMN reception_venue VARCHAR(255);
ALTER TABLE location ADD COLUMN reception_address TEXT;
UPDATE location SET
    reception_venue = 'Grand Ballroom',
    reception_address = '456 Party Avenue'
WHERE id = 1;

-- Add meal choices to RSVP
ALTER TABLE rsvp ADD COLUMN meal_choice ENUM('beef', 'chicken', 'fish', 'vegetarian') DEFAULT 'chicken';

-- Add plus-one information
ALTER TABLE rsvp ADD COLUMN plus_one_name VARCHAR(255);

-- ============================================
-- 9. MAINTENANCE QUERIES
-- ============================================

-- Backup your RSVP data (run before deleting)
CREATE TABLE rsvp_backup AS SELECT * FROM rsvp;

-- Delete test RSVPs (be careful!)
DELETE FROM rsvp WHERE email LIKE '%test%' OR email LIKE '%example%';

-- Reset auto-increment counters
ALTER TABLE rsvp AUTO_INCREMENT = 1;

-- View database statistics
SELECT
    (SELECT COUNT(*) FROM guests WHERE is_visible = TRUE) as total_guests,
    (SELECT COUNT(*) FROM gallery WHERE is_active = TRUE) as total_gallery_images,
    (SELECT COUNT(*) FROM timeline) as total_timeline_events,
    (SELECT COUNT(*) FROM rsvp) as total_rsvps;

-- ============================================
-- 10. QUICK REFERENCE
-- ============================================

-- Change event date
-- UPDATE event_info SET event_date = 'YYYY-MM-DD HH:MM:SS' WHERE id = 1;

-- Add a guest
-- INSERT INTO guests (guest_name, family_name) VALUES ('Name', 'Family');

-- Remove a guest
-- UPDATE guests SET is_visible = FALSE WHERE id = X;

-- Change venue
-- UPDATE location SET venue_name = 'New Venue' WHERE id = 1;

-- Add timeline event
-- INSERT INTO timeline (event_time, event_name, display_order) VALUES ('HH:MM:SS', 'Event Name', X);

-- ============================================
-- IMPORTANT NOTES
-- ============================================
-- 1. Always backup your database before running DELETE queries
-- 2. Test queries on a copy of your database first
-- 3. Use phpMyAdmin for safer query execution
-- 4. Replace example data with your actual event information
-- 5. After updating, refresh your browser to see changes
-- ============================================
