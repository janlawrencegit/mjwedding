-- Add color palette columns to attire table
ALTER TABLE attire
ADD COLUMN color_palette_male TEXT AFTER description,
ADD COLUMN color_palette_female TEXT AFTER color_palette_male;

-- Update with default colors (stored as JSON)
UPDATE attire SET
color_palette_male = JSON_ARRAY(
    JSON_OBJECT('hex', '#8B4513', 'name', 'Saddle Brown'),
    JSON_OBJECT('hex', '#A0522D', 'name', 'Sienna'),
    JSON_OBJECT('hex', '#800020', 'name', 'Burgundy'),
    JSON_OBJECT('hex', '#722F37', 'name', 'Wine')
),
color_palette_female = JSON_ARRAY(
    JSON_OBJECT('hex', '#C3B091', 'name', 'Khaki'),
    JSON_OBJECT('hex', '#F0E68C', 'name', 'Khaki Light'),
    JSON_OBJECT('hex', '#BDB76B', 'name', 'Dark Khaki'),
    JSON_OBJECT('hex', '#8B7355', 'name', 'Burlywood')
)
WHERE id = 1;
