-- Create Color Palette Table
CREATE TABLE IF NOT EXISTS color_palette (
    id INT AUTO_INCREMENT PRIMARY KEY,
    color_hex VARCHAR(7) NOT NULL,
    color_name VARCHAR(50),
    gender ENUM('male', 'female', 'both') DEFAULT 'both',
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Insert default color palette
INSERT INTO color_palette (color_hex, color_name, gender, display_order) VALUES
('#8B4513', 'Saddle Brown', 'both', 1),
('#A0522D', 'Sienna', 'both', 2),
('#800020', 'Burgundy', 'both', 3),
('#722F37', 'Wine', 'both', 4),
('#C3B091', 'Khaki', 'both', 5),
('#F0E68C', 'Khaki Light', 'both', 6),
('#BDB76B', 'Dark Khaki', 'both', 7),
('#8B7355', 'Burlywood', 'both', 8);
