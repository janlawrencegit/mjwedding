<?php
require_once 'auth_check.php';
require_once '../config/database.php';
require_once 'includes/image_compressor.php';

$database = new Database();
$db = $database->getConnection();

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
        $display_order = $_POST['display_order'] ?? 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $image_path = '';

        try {
            // Handle file upload
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../uploads/gallery/';

                // Create uploads directory if it doesn't exist
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $file_tmp = $_FILES['image_file']['tmp_name'];
                $file_name = $_FILES['image_file']['name'];
                $file_size = $_FILES['image_file']['size'];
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
                $temp_filename = 'gallery_' . time() . '_' . rand(1000, 9999);
                $temp_path = $upload_dir . $temp_filename . '.' . $file_ext;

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
                        $image_path = 'uploads/gallery/' . $compressed_filename;
                    } else {
                        // If compression failed, use original (fallback)
                        throw new Exception('Failed to compress image. Please try again.');
                    }
                } else {
                    throw new Exception('Failed to upload file.');
                }
            }

            if ($_POST['action'] === 'edit' && !empty($_POST['image_id'])) {
                // If editing and new file uploaded, delete old file
                if ($image_path) {
                    $old_query = "SELECT image_path FROM gallery WHERE id = :id";
                    $old_stmt = $db->prepare($old_query);
                    $old_stmt->bindParam(':id', $_POST['image_id']);
                    $old_stmt->execute();
                    $old_image = $old_stmt->fetch(PDO::FETCH_ASSOC);

                    if ($old_image && !empty($old_image['image_path']) && file_exists('../' . $old_image['image_path'])) {
                        unlink('../' . $old_image['image_path']);
                    }

                    $query = "UPDATE gallery SET image_path = :image_path, display_order = :display_order, is_active = :is_active WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':image_path', $image_path);
                } else {
                    // No new file, just update other fields
                    $query = "UPDATE gallery SET display_order = :display_order, is_active = :is_active WHERE id = :id";
                    $stmt = $db->prepare($query);
                }
                $stmt->bindParam(':id', $_POST['image_id']);
            } else {
                // Adding new image - file is required
                if (!$image_path) {
                    throw new Exception('Please select an image file to upload.');
                }
                $query = "INSERT INTO gallery (image_path, display_order, is_active) VALUES (:image_path, :display_order, :is_active)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':image_path', $image_path);
            }

            $stmt->bindParam(':display_order', $display_order);
            $stmt->bindParam(':is_active', $is_active);

            if ($stmt->execute()) {
                $original_size = isset($file_size) ? round($file_size / 1024, 2) . ' KB' : '';
                $compressed_size = file_exists('../' . $image_path) ? round(filesize('../' . $image_path) / 1024, 2) . ' KB' : '';
                $_SESSION['success_message'] = 'Gallery image saved and optimized successfully!';
                if ($original_size && $compressed_size) {
                    $_SESSION['success_message'] .= ' (Compressed from ' . $original_size . ' to ' . $compressed_size . ')';
                }
                header('Location: gallery.php');
                exit;
            }
        } catch (Exception $e) {
            $error_message = 'Error: ' . $e->getMessage();
        }
    }
}

// Handle Delete
if (isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];

    // Get image path before deleting
    $query = "SELECT image_path FROM gallery WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $delete_id);
    $stmt->execute();
    $image = $stmt->fetch(PDO::FETCH_ASSOC);

    // Delete from database
    $query = "DELETE FROM gallery WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $delete_id);
    if ($stmt->execute()) {
        // Delete physical file
        if ($image && !empty($image['image_path']) && file_exists('../' . $image['image_path'])) {
            unlink('../' . $image['image_path']);
        }
        $_SESSION['success_message'] = 'Image deleted successfully!';
        header('Location: gallery.php');
        exit;
    }
}

// Get all gallery images
$query = "SELECT * FROM gallery ORDER BY display_order ASC, id DESC";
$stmt = $db->query($query);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Gallery Management';
$active_page = 'gallery';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php if (isset($_SESSION['success_message'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (isset($error_message)): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <?php echo $error_message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-images"></i> Gallery Images</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus"></i> Add Image
        </button>
    </div>
    <div class="card-body">
        <div class="row">
            <?php foreach ($images as $image): ?>
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card">
                    <img src="../<?php echo htmlspecialchars($image['image_path']); ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Gallery Image" onerror="this.src='https://via.placeholder.com/300x200?text=Image+Not+Found'">
                    <div class="card-body">
                        <p class="card-text small"><strong>Order:</strong> <?php echo $image['display_order']; ?></p>
                        <p class="card-text">
                            <span class="badge bg-<?php echo $image['is_active'] ? 'success' : 'secondary'; ?>">
                                <?php echo $image['is_active'] ? 'Active' : 'Hidden'; ?>
                            </span>
                        </p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-primary flex-fill" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $image['id']; ?>">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this image?');">
                                <input type="hidden" name="delete_id" value="<?php echo $image['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal<?php echo $image['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Image</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="image_id" value="<?php echo $image['id']; ?>">

                                    <div class="mb-3">
                                        <label class="form-label">Current Image</label>
                                        <div>
                                            <img src="../<?php echo htmlspecialchars($image['image_path']); ?>" alt="Current" style="max-width: 100%; max-height: 200px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);" onerror="this.src='https://via.placeholder.com/300x200?text=Image+Not+Found'">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Replace Image (Optional)</label>
                                        <input type="file" class="form-control" name="image_file" accept="image/*" onchange="previewImage(this, 'previewEdit<?php echo $image['id']; ?>')">
                                        <small class="text-muted">Leave empty to keep current image. Upload JPG, PNG, GIF, or WebP (max 60MB). Images will be automatically compressed and optimized.</small>
                                    </div>

                                    <div class="mb-3" id="previewContainerEdit<?php echo $image['id']; ?>" style="display: none;">
                                        <label class="form-label">New Image Preview</label>
                                        <div>
                                            <img id="previewEdit<?php echo $image['id']; ?>" src="" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Display Order</label>
                                        <input type="number" class="form-control" name="display_order" value="<?php echo $image['display_order']; ?>">
                                        <small class="text-muted">Lower numbers appear first</small>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" name="is_active" id="active_edit_<?php echo $image['id']; ?>" <?php echo $image['is_active'] ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="active_edit_<?php echo $image['id']; ?>">
                                                Show on website
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (empty($images)): ?>
            <div class="col-12">
                <p class="text-center text-muted py-4">No images yet. Click "Add Image" to get started.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Add Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">

                    <div class="mb-3">
                        <label class="form-label">Select Image *</label>
                        <input type="file" class="form-control" name="image_file" accept="image/*" required onchange="previewImage(this, 'previewAdd')">
                        <small class="text-muted">Upload JPG, PNG, GIF, or WebP (max 60MB). Images will be automatically compressed and optimized.</small>
                    </div>

                    <div class="mb-3" id="previewContainerAdd" style="display: none;">
                        <label class="form-label">Preview</label>
                        <div>
                            <img id="previewAdd" src="" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" class="form-control" name="display_order" value="0">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="is_active" id="active_add" checked>
                            <label class="form-check-label" for="active_add">
                                Show on website
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Image</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const container = document.getElementById('previewContainer' + previewId.replace('preview', ''));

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
