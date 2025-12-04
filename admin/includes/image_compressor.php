<?php
/**
 * Image Compression Helper Function
 * Compresses and resizes images to optimize file size
 * 
 * @param string $source_path Path to source image
 * @param string $destination_path Path to save compressed image
 * @param int $max_width Maximum width (default: 1920)
 * @param int $max_height Maximum height (default: 1080)
 * @param int $quality JPEG quality 0-100 (default: 85)
 * @return bool True on success, False on failure
 */
function compressImage($source_path, $destination_path, $max_width = 1920, $max_height = 1080, $quality = 85) {
    // Check if GD library is available
    if (!extension_loaded('gd')) {
        return false;
    }

    // Get image info
    $image_info = getimagesize($source_path);
    if ($image_info === false) {
        return false;
    }

    $original_width = $image_info[0];
    $original_height = $image_info[1];
    $mime_type = $image_info['mime'];

    // Calculate new dimensions while maintaining aspect ratio
    $ratio = min($max_width / $original_width, $max_height / $original_height);
    
    // Only resize if image is larger than max dimensions
    if ($ratio < 1) {
        $new_width = (int)($original_width * $ratio);
        $new_height = (int)($original_height * $ratio);
    } else {
        // Image is smaller than max, keep original size
        $new_width = $original_width;
        $new_height = $original_height;
    }

    // Create image resource based on MIME type
    switch ($mime_type) {
        case 'image/jpeg':
            $source_image = imagecreatefromjpeg($source_path);
            break;
        case 'image/png':
            $source_image = imagecreatefrompng($source_path);
            break;
        case 'image/gif':
            $source_image = imagecreatefromgif($source_path);
            break;
        case 'image/webp':
            if (function_exists('imagecreatefromwebp')) {
                $source_image = imagecreatefromwebp($source_path);
            } else {
                return false;
            }
            break;
        default:
            return false;
    }

    if ($source_image === false) {
        return false;
    }

    // Create new image with calculated dimensions
    $new_image = imagecreatetruecolor($new_width, $new_height);

    // Preserve transparency for PNG and GIF
    if ($mime_type == 'image/png' || $mime_type == 'image/gif') {
        imagealphablending($new_image, false);
        imagesavealpha($new_image, true);
        $transparent = imagecolorallocatealpha($new_image, 255, 255, 255, 127);
        imagefilledrectangle($new_image, 0, 0, $new_width, $new_height, $transparent);
    }

    // Resize image
    imagecopyresampled(
        $new_image,
        $source_image,
        0, 0, 0, 0,
        $new_width,
        $new_height,
        $original_width,
        $original_height
    );

    // Save compressed image as JPEG (smaller file size)
    // Convert all formats to JPEG for consistency and smaller file size
    $result = false;
    $destination_ext = strtolower(pathinfo($destination_path, PATHINFO_EXTENSION));
    
    // Always save as JPEG for best compression, unless it's a GIF that needs animation
    if ($mime_type == 'image/gif' && $destination_ext == 'gif') {
        // For GIF, try to save as GIF (but this won't compress much)
        // Better to convert to JPEG
        $result = imagejpeg($new_image, str_replace('.gif', '.jpg', $destination_path), $quality);
        if ($result) {
            // Update destination path to .jpg
            $destination_path = str_replace('.gif', '.jpg', $destination_path);
        }
    } else {
        // Save as JPEG for best compression
        $jpg_path = preg_replace('/\.(png|gif|webp)$/i', '.jpg', $destination_path);
        $result = imagejpeg($new_image, $jpg_path, $quality);
        if ($result) {
            $destination_path = $jpg_path;
        }
    }

    // Clean up
    imagedestroy($source_image);
    imagedestroy($new_image);

    return $result ? $destination_path : false;
}

/**
 * Get optimized filename with .jpg extension
 */
function getOptimizedFilename($original_filename) {
    $path_info = pathinfo($original_filename);
    $name = $path_info['filename'];
    return $name . '.jpg';
}
?>

