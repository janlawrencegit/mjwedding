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
    $color_palette_male = $_POST['color_palette_male'] ?? '';
    $color_palette_female = $_POST['color_palette_female'] ?? '';

    try {
        if ($attire) {
            // Update existing
            $query = "UPDATE attire SET dress_code = :dress_code, description = :description, icon = :icon,
                      color_palette_male = :color_palette_male, color_palette_female = :color_palette_female
                      WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $attire['id']);
        } else {
            // Insert new
            $query = "INSERT INTO attire (dress_code, description, icon, color_palette_male, color_palette_female)
                      VALUES (:dress_code, :description, :icon, :color_palette_male, :color_palette_female)";
            $stmt = $db->prepare($query);
        }

        $stmt->bindParam(':dress_code', $dress_code);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':icon', $icon);
        $stmt->bindParam(':color_palette_male', $color_palette_male);
        $stmt->bindParam(':color_palette_female', $color_palette_female);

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
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-tshirt"></i> Dress Code Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" id="attireForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="dress_code" class="form-label">Dress Code *</label>
                                <input type="text" class="form-control" id="dress_code" name="dress_code"
                                       value="<?php echo htmlspecialchars($attire['dress_code'] ?? ''); ?>" required
                                       placeholder="e.g., Semi-Formal, Black Tie, Casual">
                                <small class="text-muted">The dress code type (e.g., Formal, Semi-Formal, Cocktail, etc.)</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="icon" class="form-label">Icon (Font Awesome)</label>
                                <input type="text" class="form-control" id="icon" name="icon"
                                       value="<?php echo htmlspecialchars($attire['icon'] ?? 'fas fa-user-tie'); ?>"
                                       placeholder="fas fa-user-tie">
                                <small class="text-muted">Visit <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a> for icon classes</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($attire['description'] ?? ''); ?></textarea>
                        <small class="text-muted">Provide details about what guests should wear</small>
                    </div>

                    <hr class="my-4">

                    <!-- Color Palette Section -->
                    <h5 class="mb-3"><i class="fas fa-palette"></i> Color Palettes</h5>

                    <div class="row">
                        <!-- Male Colors -->
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6><i class="fas fa-male"></i> For Gentlemen</h6>
                                    <div id="maleColorsContainer" class="mb-3">
                                        <!-- Color inputs will be added here -->
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addMaleColor()">
                                        <i class="fas fa-plus"></i> Add Color
                                    </button>
                                    <input type="hidden" name="color_palette_male" id="color_palette_male" value='<?php echo htmlspecialchars($attire['color_palette_male'] ?? '[]'); ?>'>
                                </div>
                            </div>
                        </div>

                        <!-- Female Colors -->
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6><i class="fas fa-female"></i> For Ladies</h6>
                                    <div id="femaleColorsContainer" class="mb-3">
                                        <!-- Color inputs will be added here -->
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addFemaleColor()">
                                        <i class="fas fa-plus"></i> Add Color
                                    </button>
                                    <input type="hidden" name="color_palette_female" id="color_palette_female" value='<?php echo htmlspecialchars($attire['color_palette_female'] ?? '[]'); ?>'>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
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

</div>

<script>
let maleColors = [];
let femaleColors = [];

// Load existing colors on page load
document.addEventListener('DOMContentLoaded', function() {
    try {
        const maleData = document.getElementById('color_palette_male').value;
        const femaleData = document.getElementById('color_palette_female').value;

        maleColors = maleData ? JSON.parse(maleData) : [];
        femaleColors = femaleData ? JSON.parse(femaleData) : [];

        renderMaleColors();
        renderFemaleColors();
    } catch(e) {
        console.error('Error loading colors:', e);
    }
});

// Add male color
function addMaleColor() {
    maleColors.push({hex: '#000000', name: ''});
    renderMaleColors();
}

// Add female color
function addFemaleColor() {
    femaleColors.push({hex: '#000000', name: ''});
    renderFemaleColors();
}

// Remove male color
function removeMaleColor(index) {
    maleColors.splice(index, 1);
    renderMaleColors();
}

// Remove female color
function removeFemaleColor(index) {
    femaleColors.splice(index, 1);
    renderFemaleColors();
}

// Render male colors
function renderMaleColors() {
    const container = document.getElementById('maleColorsContainer');
    container.innerHTML = '';

    maleColors.forEach((color, index) => {
        const colorItem = document.createElement('div');
        colorItem.className = 'mb-2 p-2 border rounded bg-white';
        colorItem.innerHTML = `
            <div class="row g-2 align-items-center">
                <div class="col-auto">
                    <input type="color" class="form-control form-control-color" value="${color.hex}"
                           onchange="maleColors[${index}].hex = this.value; updateMaleInput();" style="width: 50px;">
                </div>
                <div class="col">
                    <input type="text" class="form-control form-control-sm" placeholder="Color name"
                           value="${color.name || ''}" onchange="maleColors[${index}].name = this.value; updateMaleInput();">
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeMaleColor(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(colorItem);
    });

    updateMaleInput();
}

// Render female colors
function renderFemaleColors() {
    const container = document.getElementById('femaleColorsContainer');
    container.innerHTML = '';

    femaleColors.forEach((color, index) => {
        const colorItem = document.createElement('div');
        colorItem.className = 'mb-2 p-2 border rounded bg-white';
        colorItem.innerHTML = `
            <div class="row g-2 align-items-center">
                <div class="col-auto">
                    <input type="color" class="form-control form-control-color" value="${color.hex}"
                           onchange="femaleColors[${index}].hex = this.value; updateFemaleInput();" style="width: 50px;">
                </div>
                <div class="col">
                    <input type="text" class="form-control form-control-sm" placeholder="Color name"
                           value="${color.name || ''}" onchange="femaleColors[${index}].name = this.value; updateFemaleInput();">
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeFemaleColor(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(colorItem);
    });

    updateFemaleInput();
}

// Update hidden male input
function updateMaleInput() {
    document.getElementById('color_palette_male').value = JSON.stringify(maleColors);
}

// Update hidden female input
function updateFemaleInput() {
    document.getElementById('color_palette_female').value = JSON.stringify(femaleColors);
}
</script>

<?php include 'includes/footer.php'; ?>
