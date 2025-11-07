<?php
require_once 'auth_check.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get current attire info
$query = "SELECT * FROM attire ORDER BY id DESC LIMIT 1";
$stmt = $db->query($query);
$attire = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dress_code = $_POST['dress_code'] ?? '';
    $description = $_POST['description'] ?? '';
    $icon = $_POST['icon'] ?? 'fas fa-user-tie';

    try {
        if ($attire) {
            // Update existing
            $query = "UPDATE attire SET dress_code = :dress_code, description = :description, icon = :icon WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $attire['id']);
        } else {
            // Insert new
            $query = "INSERT INTO attire (dress_code, description, icon) VALUES (:dress_code, :description, :icon)";
            $stmt = $db->prepare($query);
        }

        $stmt->bindParam(':dress_code', $dress_code);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':icon', $icon);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Dress code updated successfully!';
            header('Location: attire.php');
            exit;
        }
    } catch (Exception $e) {
        $error_message = 'Error: ' . $e->getMessage();
    }
}

$page_title = 'Dress Code / Attire';
$active_page = 'attire';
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
                <h5><i class="fas fa-tshirt"></i> Dress Code Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="dress_code" class="form-label">Dress Code *</label>
                        <input type="text" class="form-control" id="dress_code" name="dress_code"
                               value="<?php echo htmlspecialchars($attire['dress_code'] ?? ''); ?>" required
                               placeholder="e.g., Semi-Formal, Black Tie, Casual">
                        <small class="text-muted">The dress code type (e.g., Formal, Semi-Formal, Cocktail, etc.)</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="5"><?php echo htmlspecialchars($attire['description'] ?? ''); ?></textarea>
                        <small class="text-muted">Provide details about what guests should wear</small>
                    </div>

                    <div class="mb-3">
                        <label for="icon" class="form-label">Icon (Font Awesome)</label>
                        <input type="text" class="form-control" id="icon" name="icon"
                               value="<?php echo htmlspecialchars($attire['icon'] ?? 'fas fa-user-tie'); ?>"
                               placeholder="fas fa-user-tie">
                        <small class="text-muted">Visit <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a> for icon classes</small>
                    </div>

                    <?php if (!empty($attire['icon'])): ?>
                    <div class="mb-3">
                        <label class="form-label">Current Icon Preview</label>
                        <div>
                            <i class="<?php echo htmlspecialchars($attire['icon']); ?>" style="font-size: 3rem; color: var(--primary-color);"></i>
                        </div>
                    </div>
                    <?php endif; ?>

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
                <h5><i class="fas fa-lightbulb"></i> Suggestions</h5>
            </div>
            <div class="card-body">
                <h6>Common Dress Codes</h6>
                <ul>
                    <li><strong>White Tie:</strong> Most formal</li>
                    <li><strong>Black Tie:</strong> Tuxedos & evening gowns</li>
                    <li><strong>Formal:</strong> Dark suits & cocktail dresses</li>
                    <li><strong>Semi-Formal:</strong> Suits & dressy separates</li>
                    <li><strong>Cocktail:</strong> Party dresses & dress shirts</li>
                    <li><strong>Smart Casual:</strong> Dressy but relaxed</li>
                    <li><strong>Casual:</strong> Comfortable & laid-back</li>
                </ul>

                <hr>

                <h6>Description Examples</h6>
                <p><strong>Formal:</strong> "Gentlemen: Dark suits or tuxedos. Ladies: Evening gowns or cocktail dresses"</p>
                <p><strong>Semi-Formal:</strong> "We are asking all guests to color coordinate and dress within the color palette of warm and cool earth tones."</p>

                <hr>

                <h6>Popular Icons</h6>
                <ul>
                    <li>fas fa-user-tie</li>
                    <li>fas fa-tshirt</li>
                    <li>fas fa-vest</li>
                    <li>fas fa-hat-cowboy</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
