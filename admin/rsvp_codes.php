<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
$db = new Database();
$conn = $db->getConnection();

// Fetch all RSVP codes
$sql = "SELECT rc.*, r.guest_name as rsvp_guest_name, r.attendance_status
        FROM rsvp_codes rc
        LEFT JOIN rsvp r ON rc.rsvp_id = r.id
        ORDER BY rc.created_at DESC";
$result = $conn->query($sql);
$codes = $result->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$totalCodes = count($codes);
$usedCodes = count(array_filter($codes, function($c) { return $c['is_used'] == 1; }));
$unusedCodes = $totalCodes - $usedCodes;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSVP Codes Management - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .code-badge {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            letter-spacing: 1px;
            font-size: 0.95rem;
        }
        .status-used { color: #28a745; }
        .status-unused { color: #ffc107; }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <?php include 'includes/header.php'; ?>

        <div class="content-wrapper">
            <div class="page-header">
                <h1><i class="fas fa-ticket-alt"></i> RSVP Codes Management</h1>
                <p>Generate and manage unique RSVP codes for guests</p>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $totalCodes; ?></h3>
                            <p>Total Codes</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $usedCodes; ?></h3>
                            <p>Used Codes</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $unusedCodes; ?></h3>
                            <p>Unused Codes</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3"><i class="fas fa-plus-circle"></i> Generate New Codes</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#singleCodeModal">
                                <i class="fas fa-user"></i> Generate Single Code
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#bulkCodeModal">
                                <i class="fas fa-users"></i> Generate Bulk Codes
                            </button>
                        </div>
                    </div>
                    <button class="btn btn-info w-100" onclick="exportCodesToCSV()">
                        <i class="fas fa-download"></i> Export All Codes to CSV
                    </button>
                </div>
            </div>

            <!-- Codes Table -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3"><i class="fas fa-list"></i> All RSVP Codes</h5>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Guest Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Used At</th>
                                    <th>RSVP Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="codesTableBody">
                                <?php foreach ($codes as $code): ?>
                                <tr>
                                    <td><span class="code-badge badge bg-dark"><?php echo htmlspecialchars($code['code']); ?></span></td>
                                    <td><?php echo htmlspecialchars($code['guest_name']); ?></td>
                                    <td><?php echo htmlspecialchars($code['email'] ?? '-'); ?></td>
                                    <td>
                                        <?php if ($code['is_used']): ?>
                                            <span class="badge bg-success"><i class="fas fa-check"></i> Used</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark"><i class="fas fa-clock"></i> Unused</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $code['used_at'] ? date('M j, Y g:i A', strtotime($code['used_at'])) : '-'; ?></td>
                                    <td>
                                        <?php if ($code['attendance_status']): ?>
                                            <span class="badge bg-info"><?php echo ucfirst(str_replace('_', ' ', $code['attendance_status'])); ?></span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($code['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-danger" onclick="deleteCode(<?php echo $code['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Single Code Modal -->
    <div class="modal fade" id="singleCodeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user"></i> Generate Single RSVP Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="singleCodeForm">
                        <div class="mb-3">
                            <label class="form-label">Guest Name *</label>
                            <input type="text" class="form-control" id="singleGuestName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email (Optional)</label>
                            <input type="email" class="form-control" id="singleEmail">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Allowed Guests *</label>
                            <input type="number" class="form-control" id="singleAllowedGuests"
                                   min="1" max="10" value="1" required>
                            <small class="text-muted">Number of guests allowed with this code (including primary guest)</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" id="singleNotes" rows="2"></textarea>
                        </div>
                    </form>
                    <div id="singleCodeResult" class="alert alert-success d-none mt-3"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="generateSingleCode()">
                        <i class="fas fa-plus"></i> Generate Code
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Code Modal -->
    <div class="modal fade" id="bulkCodeModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-users"></i> Generate Bulk RSVP Codes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Enter guest information (one per line). Format: Name, Email, Allowed Guests (default: 1)</p>
                    <p class="text-muted small">Examples:<br>
                        • John Doe, john@example.com, 4<br>
                        • Jane Smith (defaults to 1 guest)<br>
                        • Bob Johnson, bob@example.com (defaults to 1 guest)
                    </p>
                    <textarea class="form-control" id="bulkGuestList" rows="10"
                              placeholder="John Doe, john@example.com, 4&#10;Jane Smith&#10;Bob Johnson, bob@example.com, 2"></textarea>
                    <div id="bulkCodeResult" class="alert alert-success d-none mt-3"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" onclick="generateBulkCodes()">
                        <i class="fas fa-plus-circle"></i> Generate Codes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Generate single code
        async function generateSingleCode() {
            const guestName = document.getElementById('singleGuestName').value.trim();
            const email = document.getElementById('singleEmail').value.trim();
            const notes = document.getElementById('singleNotes').value.trim();
            const allowedGuests = parseInt(document.getElementById('singleAllowedGuests').value) || 1;

            if (!guestName) {
                alert('Guest name is required');
                return;
            }

            try {
                const response = await fetch('../api/generate_rsvp_codes.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ guest_name: guestName, email, notes, allowed_guests: allowedGuests })
                });

                const result = await response.json();

                if (response.ok) {
                    document.getElementById('singleCodeResult').textContent =
                        `Code generated: ${result.code} for ${result.guest_name}`;
                    document.getElementById('singleCodeResult').classList.remove('d-none');
                    document.getElementById('singleCodeForm').reset();

                    setTimeout(() => location.reload(), 2000);
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        // Generate bulk codes
        async function generateBulkCodes() {
            const bulkText = document.getElementById('bulkGuestList').value.trim();

            if (!bulkText) {
                alert('Please enter guest information');
                return;
            }

            const lines = bulkText.split('\n').filter(line => line.trim());
            const guests = lines.map(line => {
                const parts = line.split(',').map(p => p.trim());
                return {
                    name: parts[0],
                    email: parts[1] || '',
                    allowed_guests: parts[2] ? parseInt(parts[2]) : 1
                };
            });

            try {
                const response = await fetch('../api/generate_rsvp_codes.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ guests })
                });

                const result = await response.json();

                if (response.ok) {
                    document.getElementById('bulkCodeResult').innerHTML =
                        `Generated ${result.generated_count} codes successfully!`;
                    document.getElementById('bulkCodeResult').classList.remove('d-none');

                    setTimeout(() => location.reload(), 2000);
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        // Export to CSV
        function exportCodesToCSV() {
            window.location.href = '../api/export_rsvp_codes.php';
        }

        // Delete code
        async function deleteCode(id) {
            if (!confirm('Are you sure you want to delete this code?')) return;

            try {
                const response = await fetch(`../api/delete_rsvp_code.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id: id })
                });

                // Check if response is JSON
                const contentType = response.headers.get("content-type");
                if (!contentType || !contentType.includes("application/json")) {
                    const text = await response.text();
                    console.error('Non-JSON response:', text);
                    alert('Error: Server returned an invalid response. Please check your session and try again.');
                    return;
                }

                const result = await response.json();

                if (response.ok && result.success) {
                    alert('Code deleted successfully');
                    location.reload();
                } else {
                    alert('Error: ' + (result.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Delete error:', error);
                alert('Error: ' + error.message);
            }
        }

        // Logout function
        async function handleLogout() {
            if (confirm('Are you sure you want to logout?')) {
                try {
                    const response = await fetch('../api/logout.php');
                    const result = await response.json();

                    if (result.success) {
                        window.location.href = 'login.php';
                    }
                } catch (error) {
                    console.error('Logout error:', error);
                    window.location.href = 'login.php';
                }
            }
        }

        // Sidebar toggle
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        });

        document.getElementById('mobileToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('mobile-show');
        });
    </script>
</body>
</html>
