<?php
require_once 'auth_check.php';
require_once '../config/database.php';
require_once 'includes/image_compressor.php';

$database = new Database();
$db = $database->getConnection();

// Get current event info
$query = "SELECT * FROM event_info ORDER BY id DESC LIMIT 1";
$stmt = $db->query($query);
$event_info = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_title = $_POST['event_title'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    $hero_image = $event_info['hero_image'] ?? ''; // Keep existing image by default

    try {
        // Handle file upload
        if (isset($_FILES['hero_image_file']) && $_FILES['hero_image_file']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/';

            // Create uploads directory if it doesn't exist
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_tmp = $_FILES['hero_image_file']['tmp_name'];
            $file_name = $_FILES['hero_image_file']['name'];
            $file_size = $_FILES['hero_image_file']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            // Validate file type
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($file_ext, $allowed_extensions)) {
                throw new Exception('Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.');
            }

            // Validate file size (max 60MB)
            if ($file_size > 62914560) {
                throw new Exception('File size too large. Maximum size is 60MB.');
            }

            // Generate unique filename (will be converted to .jpg after compression)
            $temp_filename = 'hero_' . time();
            $temp_path = $upload_dir . $temp_filename . '.' . $file_ext;

            // Delete old hero image if exists
            if (!empty($event_info['hero_image']) && file_exists('../' . $event_info['hero_image'])) {
                unlink('../' . $event_info['hero_image']);
            }

            // Move uploaded file to temp location first
            if (move_uploaded_file($file_tmp, $temp_path)) {
                // Compress and optimize image
                $compressed_filename = getOptimizedFilename($temp_filename . '.' . $file_ext);
                $compressed_path = $upload_dir . $compressed_filename;
                
                $compressed_result = compressImage($temp_path, $compressed_path, 1920, 1080, 85);
                
                // Delete temp file
                if (file_exists($temp_path)) {
                    unlink($temp_path);
                }
                
                if ($compressed_result) {
                    // Use compressed image path
                    $hero_image = 'uploads/' . $compressed_filename;
                } else {
                    // If compression failed, use original (fallback)
                    throw new Exception('Failed to compress image. Please try again.');
                }
            } else {
                throw new Exception('Failed to upload file.');
            }
        }

        if ($event_info) {
            // Update existing
            $query = "UPDATE event_info SET event_title = :event_title, event_date = :event_date, hero_image = :hero_image WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $event_info['id']);
        } else {
            // Insert new
            $query = "INSERT INTO event_info (event_title, event_date, hero_image) VALUES (:event_title, :event_date, :hero_image)";
            $stmt = $db->prepare($query);
        }

        $stmt->bindParam(':event_title', $event_title);
        $stmt->bindParam(':event_date', $event_date);
        $stmt->bindParam(':hero_image', $hero_image);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Event information updated successfully!';
            header('Location: event-info.php');
            exit;
        }
    } catch (Exception $e) {
        $error_message = 'Error: ' . $e->getMessage();
    }
}

$page_title = 'Event Information';
$active_page = 'event-info';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php if (isset($_SESSION['success_message'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?php
    echo $_SESSION['success_message'];
    unset($_SESSION['success_message']);
    ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (isset($error_message)): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <?php echo $error_message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> Event Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="event_title" class="form-label">Event Title *</label>
                        <input type="text" class="form-control" id="event_title" name="event_title"
                               value="<?php echo htmlspecialchars($event_info['event_title'] ?? ''); ?>" required>
                        <small class="form-text text-muted">This will appear as the main title on your wedding website.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="event_date" class="form-label">Event Date *</label>
                                <input type="date" class="form-control" id="event_date" name="event_date"
                                       value="<?php echo htmlspecialchars(!empty($event_info['event_date']) ? date('Y-m-d', strtotime($event_info['event_date'])) : ''); ?>" required>
                                <small class="form-text text-muted">The date of your special event.</small>
                            </div>

                            <div class="mb-3">
                                <label for="hero_image_file" class="form-label">Hero Background Image</label>
                                <input type="file" class="form-control" id="hero_image_file" name="hero_image_file" accept="image/*" onchange="previewHeroImage(this)">
                                <small class="form-text text-muted">Upload JPG, PNG, GIF, or WebP (max 60MB). Recommended size: 1920x1080px or larger.</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <?php if (!empty($event_info['hero_image'])): ?>
                            <div class="mb-3">
                                <label class="form-label">Current Hero Image</label>
                                <div class="image-preview">
                                    <img id="heroPreview" src="../<?php echo htmlspecialchars($event_info['hero_image']); ?>" alt="Hero Image" style="max-width: 100%; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);" onerror="this.src='https://via.placeholder.com/800x400?text=Hero+Image'">
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="mb-3" id="previewContainer" style="display: none;">
                                <label class="form-label">Preview</label>
                                <div class="image-preview">
                                    <img id="heroPreview" src="" alt="Preview" style="max-width: 100%; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-lightbulb"></i> Tips</h5>
            </div>
            <div class="card-body">
                <h6>Image Recommendations</h6>
                <ul>
                    <li><strong>Size:</strong> 1920x1080px or larger</li>
                    <li><strong>Format:</strong> JPG, PNG, GIF, or WebP</li>
                    <li><strong>Max file size:</strong> 60MB</li>
                    <li><strong>Aspect ratio:</strong> 16:9 works best</li>
                </ul>

                <hr>

                <h6>How to Upload</h6>
                <ol>
                    <li>Click "Choose File" button</li>
                    <li>Select your image</li>
                    <li>Preview will appear below</li>
                    <li>Click "Save Changes"</li>
                </ol>

                <hr>

                <h6>Important Notes</h6>
                <p>Uploading a new image will replace the current hero background. The old image will be automatically deleted.</p>
            </div>
        </div>
    </div>
</div>

<script>
function previewHeroImage(input) {
    const preview = document.getElementById('heroPreview');
    const container = document.getElementById('previewContainer');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            if (container) {
                container.style.display = 'block';
            }
        };

        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'includes/footer.php'; ?>
