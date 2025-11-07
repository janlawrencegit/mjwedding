-- Event Landing Page Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS event_landing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE event_landing;

-- Event Information Table
CREATE TABLE IF NOT EXISTS event_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_title VARCHAR(255) NOT NULL,
    welcome_message TEXT,
    event_date DATETIME NOT NULL,
    hero_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Attire Section Table
CREATE TABLE IF NOT EXISTS attire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dress_code VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Location Table
CREATE TABLE IF NOT EXISTS location (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venue_name VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100),
    state VARCHAR(100),
    zip_code VARCHAR(20),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    directions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Gallery Images Table
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    caption TEXT,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Timeline Events Table
CREATE TABLE IF NOT EXISTS timeline (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_time TIME NOT NULL,
    event_name VARCHAR(255) NOT NULL,
    event_description TEXT,
    display_order INT DEFAULT 0,
    icon VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Guest List Table
CREATE TABLE IF NOT EXISTS guests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guest_name VARCHAR(255) NOT NULL,
    family_name VARCHAR(255),
    display_order INT DEFAULT 0,
    is_visible BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- RSVP Table
CREATE TABLE IF NOT EXISTS rsvp (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guest_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    attendance_status ENUM('attending', 'not_attending', 'maybe') NOT NULL,
    number_of_guests INT DEFAULT 1,
    dietary_restrictions TEXT,
    message TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO event_info (event_title, welcome_message, event_date, hero_image) VALUES
('Our Special Day', 'Join us as we celebrate this momentous occasion together', '2026-01-10 15:00:00', 'uploads/hero-image.jpg');

INSERT INTO attire (dress_code, description, icon) VALUES
('Formal', 'Gentlemen: Dark suits or tuxedos. Ladies: Evening gowns or cocktail dresses', 'fas fa-user-tie');

INSERT INTO location (venue_name, address, city, state, zip_code, latitude, longitude, directions) VALUES
('Grand Ballroom', '123 Elegant Avenue', 'City Name', 'State', '12345', 40.7128, -74.0060, 'Parking available on-site. Entrance through main lobby.');

INSERT INTO timeline (event_time, event_name, event_description, display_order, icon) VALUES
('14:30:00', 'Guest Arrival', 'Welcome drinks and light refreshments', 1, 'fas fa-door-open'),
('15:00:00', 'Ceremony', 'Main event ceremony begins', 2, 'fas fa-heart'),
('16:00:00', 'Cocktail Hour', 'Mingle and enjoy cocktails', 3, 'fas fa-glass-cheers'),
('17:00:00', 'Dinner', 'Elegant dinner service', 4, 'fas fa-utensils'),
('19:00:00', 'Reception & Dancing', 'Dance the night away', 5, 'fas fa-music');

INSERT INTO guests (guest_name, family_name, display_order, is_visible) VALUES
('Salazar Family', 'Salazar', 1, TRUE),
('Samson', 'Samson', 2, TRUE),
('Virgie', 'Virgie', 3, TRUE),
('Jack', 'Jack', 4, TRUE),
('Maria', 'Garcia', 5, TRUE),
('Robert', 'Johnson', 6, TRUE),
('Sarah', 'Williams', 7, TRUE),
('Michael', 'Brown', 8, TRUE);

INSERT INTO gallery (image_path, caption, display_order, is_active) VALUES
('uploads/gallery/img1.jpg', 'Beautiful moment', 1, TRUE),
('uploads/gallery/img2.jpg', 'Cherished memory', 2, TRUE),
('uploads/gallery/img3.jpg', 'Special day', 3, TRUE),
('uploads/gallery/img4.jpg', 'Together forever', 4, TRUE),
('uploads/gallery/img5.jpg', 'Love in the air', 5, TRUE);
