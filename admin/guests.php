<?php
require_once 'auth_check.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
        $guest_name = $_POST['guest_name'] ?? '';
        $family_name = $_POST['family_name'] ?? '';
        $display_order = $_POST['display_order'] ?? 0;
        $is_visible = isset($_POST['is_visible']) ? 1 : 0;

        try {
            if ($_POST['action'] === 'edit' && !empty($_POST['guest_id'])) {
                $query = "UPDATE guests SET guest_name = :guest_name, family_name = :family_name, display_order = :display_order, is_visible = :is_visible WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $_POST['guest_id']);
            } else {
                $query = "INSERT INTO guests (guest_name, family_name, display_order, is_visible) VALUES (:guest_name, :family_name, :display_order, :is_visible)";
                $stmt = $db->prepare($query);
            }

            $stmt->bindParam(':guest_name', $guest_name);
            $stmt->bindParam(':family_name', $family_name);
            $stmt->bindParam(':display_order', $display_order);
            $stmt->bindParam(':is_visible', $is_visible);

            if ($stmt->execute()) {
                $_SESSION['success_message'] = 'Guest saved successfully!';
                header('Location: guests.php');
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
    $query = "DELETE FROM guests WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $delete_id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'Guest deleted successfully!';
        header('Location: guests.php');
        exit;
    }
}

// Get all guests
$query = "SELECT * FROM guests ORDER BY display_order ASC, guest_name ASC";
$stmt = $db->query($query);
$guests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Guest List Management';
$active_page = 'guests';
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
        <h5><i class="fas fa-users"></i> Guest List</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus"></i> Add Guest
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Guest Name</th>
                        <th>Family Name</th>
                        <th>Visible</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($guests as $guest): ?>
                    <tr>
                        <td><?php echo $guest['display_order']; ?></td>
                        <td><?php echo htmlspecialchars($guest['guest_name']); ?></td>
                        <td><?php echo htmlspecialchars($guest['family_name'] ?? '-'); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $guest['is_visible'] ? 'success' : 'secondary'; ?>">
                                <?php echo $guest['is_visible'] ? 'Yes' : 'No'; ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $guest['id']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this guest?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $guest['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?php echo $guest['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Guest</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="edit">
                                        <input type="hidden" name="guest_id" value="<?php echo $guest['id']; ?>">

                                        <div class="mb-3">
                                            <label class="form-label">Guest Name *</label>
                                            <input type="text" class="form-control" name="guest_name" value="<?php echo htmlspecialchars($guest['guest_name']); ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Family Name</label>
                                            <input type="text" class="form-control" name="family_name" value="<?php echo htmlspecialchars($guest['family_name'] ?? ''); ?>">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Display Order</label>
                                            <input type="number" class="form-control" name="display_order" value="<?php echo $guest['display_order']; ?>">
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" name="is_visible" id="visible_edit_<?php echo $guest['id']; ?>" <?php echo $guest['is_visible'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="visible_edit_<?php echo $guest['id']; ?>">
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
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add Guest</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">

                    <div class="mb-3">
                        <label class="form-label">Guest Name *</label>
                        <input type="text" class="form-control" name="guest_name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Family Name</label>
                        <input type="text" class="form-control" name="family_name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" class="form-control" name="display_order" value="0">
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="is_visible" id="visible_add" checked>
                            <label class="form-check-label" for="visible_add">
                                Show on website
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Guest</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
