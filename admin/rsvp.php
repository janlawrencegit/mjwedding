<?php
require_once 'auth_check.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Handle delete
if (isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $query = "DELETE FROM rsvp WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $delete_id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'RSVP deleted successfully!';
        header('Location: rsvp.php');
        exit;
    }
}

// Get all RSVPs
$query = "SELECT * FROM rsvp ORDER BY submitted_at DESC";
$stmt = $db->query($query);
$rsvps = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$stats = [
    'total' => count($rsvps),
    'attending' => count(array_filter($rsvps, fn($r) => $r['attendance_status'] === 'attending')),
    'not_attending' => count(array_filter($rsvps, fn($r) => $r['attendance_status'] === 'not_attending')),
    'maybe' => count(array_filter($rsvps, fn($r) => $r['attendance_status'] === 'maybe'))
];

$page_title = 'RSVP Responses';
$active_page = 'rsvp';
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

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card stat-card-blue">
            <div class="stat-icon"><i class="fas fa-envelope"></i></div>
            <div class="stat-info">
                <h3><?php echo $stats['total']; ?></h3>
                <p>Total RSVPs</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-card-green">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <h3><?php echo $stats['attending']; ?></h3>
                <p>Attending</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-card-orange">
            <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            <div class="stat-info">
                <h3><?php echo $stats['not_attending']; ?></h3>
                <p>Not Attending</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-card-purple">
            <div class="stat-icon"><i class="fas fa-question-circle"></i></div>
            <div class="stat-info">
                <h3><?php echo $stats['maybe']; ?></h3>
                <p>Maybe</p>
            </div>
        </div>
    </div>
</div>

<!-- RSVP List -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-envelope"></i> All RSVP Responses</h5>
        <button class="btn btn-sm btn-success" onclick="exportTableToCSV('rsvpTable', 'rsvp-responses.csv')">
            <i class="fas fa-download"></i> Export CSV
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover data-table" id="rsvpTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Guest Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rsvps as $rsvp): ?>
                    <tr>
                        <td><?php echo $rsvp['id']; ?></td>
                        <td><?php echo htmlspecialchars($rsvp['guest_name']); ?></td>
                        <td><?php echo htmlspecialchars($rsvp['email']); ?></td>
                        <td><?php echo htmlspecialchars($rsvp['phone'] ?? '-'); ?></td>
                        <td>
                            <?php
                            $status_class = '';
                            $status_text = '';
                            switch($rsvp['attendance_status']) {
                                case 'attending':
                                    $status_class = 'badge bg-success';
                                    $status_text = 'Attending';
                                    break;
                                case 'not_attending':
                                    $status_class = 'badge bg-danger';
                                    $status_text = 'Not Attending';
                                    break;
                                case 'maybe':
                                    $status_class = 'badge bg-warning';
                                    $status_text = 'Maybe';
                                    break;
                            }
                            ?>
                            <span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                        </td>
                        <td>
                            <?php
                            $message = htmlspecialchars($rsvp['message'] ?? '-');
                            echo strlen($message) > 50 ? substr($message, 0, 50) . '...' : $message;
                            ?>
                        </td>
                        <td><?php echo date('M d, Y h:i A', strtotime($rsvp['submitted_at'])); ?></td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $rsvp['id']; ?>">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this RSVP?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $rsvp['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- View Modal -->
                    <div class="modal fade" id="viewModal<?php echo $rsvp['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">RSVP Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Guest Name:</strong> <?php echo htmlspecialchars($rsvp['guest_name']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($rsvp['email']); ?></p>
                                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($rsvp['phone'] ?? 'Not provided'); ?></p>
                                    <p><strong>Status:</strong> <span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span></p>
                                    <p><strong>Message:</strong></p>
                                    <p><?php echo nl2br(htmlspecialchars($rsvp['message'] ?? 'No message')); ?></p>
                                    <p><strong>Submitted:</strong> <?php echo date('F d, Y \a\t h:i A', strtotime($rsvp['submitted_at'])); ?></p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
