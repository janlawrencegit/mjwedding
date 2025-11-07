<?php
require_once 'auth_check.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
        $event_time = $_POST['event_time'] ?? '';
        $event_name = $_POST['event_name'] ?? '';
        $event_description = $_POST['event_description'] ?? '';
        $icon = $_POST['icon'] ?? 'fas fa-star';
        $display_order = $_POST['display_order'] ?? 0;

        try {
            if ($_POST['action'] === 'edit' && !empty($_POST['event_id'])) {
                $query = "UPDATE timeline SET event_time = :event_time, event_name = :event_name, event_description = :event_description, icon = :icon, display_order = :display_order WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $_POST['event_id']);
            } else {
                $query = "INSERT INTO timeline (event_time, event_name, event_description, icon, display_order) VALUES (:event_time, :event_name, :event_description, :icon, :display_order)";
                $stmt = $db->prepare($query);
            }

            $stmt->bindParam(':event_time', $event_time);
            $stmt->bindParam(':event_name', $event_name);
            $stmt->bindParam(':event_description', $event_description);
            $stmt->bindParam(':icon', $icon);
            $stmt->bindParam(':display_order', $display_order);

            if ($stmt->execute()) {
                $_SESSION['success_message'] = 'Timeline event saved successfully!';
                header('Location: timeline.php');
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
    $query = "DELETE FROM timeline WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $delete_id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'Timeline event deleted successfully!';
        header('Location: timeline.php');
        exit;
    }
}

// Get all timeline events
$query = "SELECT * FROM timeline ORDER BY display_order ASC, event_time ASC";
$stmt = $db->query($query);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Timeline Management';
$active_page = 'timeline';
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
        <h5><i class="fas fa-clock"></i> Event Timeline</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus"></i> Add Event
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Time</th>
                        <th>Event Name</th>
                        <th>Description</th>
                        <th>Icon</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?php echo $event['display_order']; ?></td>
                        <td><?php echo date('g:i A', strtotime($event['event_time'])); ?></td>
                        <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                        <td>
                            <?php
                            $desc = htmlspecialchars($event['event_description'] ?? '-');
                            echo strlen($desc) > 50 ? substr($desc, 0, 50) . '...' : $desc;
                            ?>
                        </td>
                        <td><i class="<?php echo htmlspecialchars($event['icon']); ?>"></i></td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $event['id']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this event?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $event['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?php echo $event['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Event</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="edit">
                                        <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">

                                        <div class="mb-3">
                                            <label class="form-label">Event Time *</label>
                                            <input type="time" class="form-control" name="event_time" value="<?php echo $event['event_time']; ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Event Name *</label>
                                            <input type="text" class="form-control" name="event_name" value="<?php echo htmlspecialchars($event['event_name']); ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control" name="event_description" rows="3"><?php echo htmlspecialchars($event['event_description'] ?? ''); ?></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Icon (Font Awesome)</label>
                                            <input type="text" class="form-control" name="icon" value="<?php echo htmlspecialchars($event['icon']); ?>" placeholder="fas fa-star">
                                            <small class="text-muted">Visit <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a> for icon classes</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Display Order</label>
                                            <input type="number" class="form-control" name="display_order" value="<?php echo $event['display_order']; ?>">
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
                    <h5 class="modal-title">Add Timeline Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">

                    <div class="mb-3">
                        <label class="form-label">Event Time *</label>
                        <input type="time" class="form-control" name="event_time" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Event Name *</label>
                        <input type="text" class="form-control" name="event_name" required placeholder="e.g., Ceremony Begins">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="event_description" rows="3" placeholder="Brief description of the event"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Icon (Font Awesome)</label>
                        <input type="text" class="form-control" name="icon" value="fas fa-star" placeholder="fas fa-star">
                        <small class="text-muted">Visit <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a> for icon classes</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" class="form-control" name="display_order" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
