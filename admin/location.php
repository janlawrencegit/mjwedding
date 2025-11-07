<?php
require_once 'auth_check.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get current location
$query = "SELECT * FROM location ORDER BY id DESC LIMIT 1";
$stmt = $db->query($query);
$location = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $venue_name = $_POST['venue_name'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $state = $_POST['state'] ?? '';
    $zip_code = $_POST['zip_code'] ?? '';
    $latitude = $_POST['latitude'] ?? null;
    $longitude = $_POST['longitude'] ?? null;
    $directions = $_POST['directions'] ?? '';

    try {
        if ($location) {
            // Update existing
            $query = "UPDATE location SET venue_name = :venue_name, address = :address, city = :city, state = :state, zip_code = :zip_code, latitude = :latitude, longitude = :longitude, directions = :directions WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $location['id']);
        } else {
            // Insert new
            $query = "INSERT INTO location (venue_name, address, city, state, zip_code, latitude, longitude, directions) VALUES (:venue_name, :address, :city, :state, :zip_code, :latitude, :longitude, :directions)";
            $stmt = $db->prepare($query);
        }

        $stmt->bindParam(':venue_name', $venue_name);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':city', $city);
        $stmt->bindParam(':state', $state);
        $stmt->bindParam(':zip_code', $zip_code);
        $stmt->bindParam(':latitude', $latitude);
        $stmt->bindParam(':longitude', $longitude);
        $stmt->bindParam(':directions', $directions);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Location updated successfully!';
            header('Location: location.php');
            exit;
        }
    } catch (Exception $e) {
        $error_message = 'Error: ' . $e->getMessage();
    }
}

$page_title = 'Venue Location';
$active_page = 'location';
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

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-map-marker-alt"></i> Venue Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="venue_name" class="form-label">Venue Name *</label>
                        <input type="text" class="form-control" id="venue_name" name="venue_name"
                               value="<?php echo htmlspecialchars($location['venue_name'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Street Address *</label>
                        <input type="text" class="form-control" id="address" name="address"
                               value="<?php echo htmlspecialchars($location['address'] ?? ''); ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city"
                                   value="<?php echo htmlspecialchars($location['city'] ?? ''); ?>">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="state" class="form-label">State</label>
                            <input type="text" class="form-control" id="state" name="state"
                                   value="<?php echo htmlspecialchars($location['state'] ?? ''); ?>">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="zip_code" class="form-label">Zip Code</label>
                            <input type="text" class="form-control" id="zip_code" name="zip_code"
                                   value="<?php echo htmlspecialchars($location['zip_code'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="latitude" class="form-label">Latitude</label>
                            <input type="number" step="any" class="form-control" id="latitude" name="latitude"
                                   value="<?php echo htmlspecialchars($location['latitude'] ?? ''); ?>" placeholder="e.g., 40.7128">
                            <small class="text-muted">For map display</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="longitude" class="form-label">Longitude</label>
                            <input type="number" step="any" class="form-control" id="longitude" name="longitude"
                                   value="<?php echo htmlspecialchars($location['longitude'] ?? ''); ?>" placeholder="e.g., -74.0060">
                            <small class="text-muted">For map display</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="directions" class="form-label">Directions/Additional Info</label>
                        <textarea class="form-control" id="directions" name="directions" rows="4"><?php echo htmlspecialchars($location['directions'] ?? ''); ?></textarea>
                        <small class="text-muted">Parking info, entrance details, etc.</small>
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
                <h6>Getting Coordinates</h6>
                <p>To get latitude and longitude:</p>
                <ol>
                    <li>Go to <a href="https://www.google.com/maps" target="_blank">Google Maps</a></li>
                    <li>Search for your venue</li>
                    <li>Right-click on the location</li>
                    <li>Click on the coordinates to copy them</li>
                </ol>

                <hr>

                <h6>Map Display</h6>
                <p>The coordinates will be used to display an embedded Google Map on your website.</p>

                <hr>

                <h6>Directions</h6>
                <p>Include helpful information like:</p>
                <ul>
                    <li>Parking availability</li>
                    <li>Main entrance location</li>
                    <li>Public transit options</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
