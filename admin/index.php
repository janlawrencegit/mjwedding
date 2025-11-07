<?php
require_once 'auth_check.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get statistics
$stats = [];

// Count RSVPs
$query = "SELECT COUNT(*) as total FROM rsvp";
$stmt = $db->query($query);
$stats['total_rsvp'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Count attending
$query = "SELECT COUNT(*) as total FROM rsvp WHERE attendance_status = 'attending'";
$stmt = $db->query($query);
$stats['attending'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Count guests
$query = "SELECT COUNT(*) as total FROM guests WHERE is_visible = 1";
$stmt = $db->query($query);
$stats['total_guests'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Count gallery images
$query = "SELECT COUNT(*) as total FROM gallery WHERE is_active = 1";
$stmt = $db->query($query);
$stats['gallery_images'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get recent RSVPs
$query = "SELECT * FROM rsvp ORDER BY submitted_at DESC LIMIT 5";
$stmt = $db->query($query);
$recent_rsvps = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Dashboard';
$active_page = 'dashboard';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="row">
    <!-- Statistics Cards -->
    <div class="col-md-3 mb-4">
        <div class="stat-card stat-card-blue">
            <div class="stat-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['total_rsvp']; ?></h3>
                <p>Total RSVPs</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="stat-card stat-card-green">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['attending']; ?></h3>
                <p>Attending</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="stat-card stat-card-purple">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['total_guests']; ?></h3>
                <p>Guest List</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="stat-card stat-card-orange">
            <div class="stat-icon">
                <i class="fas fa-images"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['gallery_images']; ?></h3>
                <p>Gallery Images</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="quick-actions">
                    <a href="event-info.php" class="quick-action-btn">
                        <i class="fas fa-info-circle"></i>
                        <span>Event Info</span>
                    </a>
                    <a href="gallery.php" class="quick-action-btn">
                        <i class="fas fa-images"></i>
                        <span>Add Photos</span>
                    </a>
                    <a href="guests.php" class="quick-action-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>Add Guest</span>
                    </a>
                    <a href="timeline.php" class="quick-action-btn">
                        <i class="fas fa-clock"></i>
                        <span>Timeline</span>
                    </a>
                    <a href="rsvp.php" class="quick-action-btn">
                        <i class="fas fa-envelope"></i>
                        <span>View RSVPs</span>
                    </a>
                    <a href="../index.php" target="_blank" class="quick-action-btn">
                        <i class="fas fa-eye"></i>
                        <span>View Website</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent RSVPs -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-envelope"></i> Recent RSVP Responses</h5>
                <a href="rsvp.php" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if (count($recent_rsvps) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Guest Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_rsvps as $rsvp): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($rsvp['guest_name']); ?></td>
                                <td><?php echo htmlspecialchars($rsvp['email']); ?></td>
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
                                <td><?php echo date('M d, Y', strtotime($rsvp['submitted_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-center text-muted py-4">No RSVP responses yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
