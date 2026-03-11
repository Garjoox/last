<?php
// Start session
session_start();

// Include database connection
require_once '../includes/db.php';

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Handle form submissions
$errors = [];
$success = '';

// Add new skill
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_skill') {
    $skill_name = sanitizeInput($_POST['skill_name']);
    $skill_level = (int)$_POST['skill_level'];
    $skill_category = sanitizeInput($_POST['skill_category']);
    $display_order = (int)$_POST['display_order'];
    
    // Validation
    if (empty($skill_name)) {
        $errors[] = "Skill name is required.";
    }
    
    if ($skill_level < 1 || $skill_level > 100) {
        $errors[] = "Skill level must be between 1 and 100.";
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO skills (skill_name, skill_level, skill_category, display_order) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sisi", $skill_name, $skill_level, $skill_category, $display_order);
        
        if ($stmt->execute()) {
            $success = "Skill added successfully!";
        } else {
            $errors[] = "Failed to add skill.";
        }
        $stmt->close();
    }
}

// Update skill
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_skill') {
    $skill_id = (int)$_POST['skill_id'];
    $skill_name = sanitizeInput($_POST['skill_name']);
    $skill_level = (int)$_POST['skill_level'];
    $skill_category = sanitizeInput($_POST['skill_category']);
    $display_order = (int)$_POST['display_order'];
    
    // Validation
    if (empty($skill_name)) {
        $errors[] = "Skill name is required.";
    }
    
    if ($skill_level < 1 || $skill_level > 100) {
        $errors[] = "Skill level must be between 1 and 100.";
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE skills SET skill_name = ?, skill_level = ?, skill_category = ?, display_order = ? WHERE id = ?");
        $stmt->bind_param("sisii", $skill_name, $skill_level, $skill_category, $display_order, $skill_id);
        
        if ($stmt->execute()) {
            $success = "Skill updated successfully!";
        } else {
            $errors[] = "Failed to update skill.";
        }
        $stmt->close();
    }
}

// Delete skill
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $skill_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM skills WHERE id = ?");
    $stmt->bind_param("i", $skill_id);
    $stmt->execute();
    $stmt->close();
    $success = "Skill deleted successfully!";
}

// Get all skills
$skills = [];
$result = $conn->query("SELECT * FROM skills ORDER BY display_order, skill_name");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $skills[] = $row;
    }
}

// Get skill for editing
$edit_skill = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $skill_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->bind_param("i", $skill_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $edit_skill = $result->fetch_assoc();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skills - Admin Dashboard</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><i class="fas fa-chart-bar me-2"></i>Manage Skills</h1>
                    <p class="mb-0">Add and manage your technical skills</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="../index.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-eye me-2"></i>View Website
                    </a>
                    <a href="dashboard.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a href="logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Success/Error Messages -->
        <?php if (!empty($success)): ?>
            <div class="alert alert-success alert-dismissible fade show mt-4" role="alert">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
                <?php foreach ($errors as $error): ?>
                    <?php echo $error; ?><br>
                <?php endforeach; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Add/Edit Skill Form -->
            <div class="col-lg-5 mb-4">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-<?php echo $edit_skill ? 'edit' : 'plus'; ?> me-2"></i>
                            <?php echo $edit_skill ? 'Edit' : 'Add'; ?> Skill
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="<?php echo $edit_skill ? 'update_skill' : 'add_skill'; ?>">
                            <?php if ($edit_skill): ?>
                                <input type="hidden" name="skill_id" value="<?php echo $edit_skill['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label for="skill_name" class="form-label">Skill Name</label>
                                <input type="text" class="form-control" id="skill_name" name="skill_name" 
                                       value="<?php echo $edit_skill ? htmlspecialchars($edit_skill['skill_name']) : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="skill_level" class="form-label">Skill Level (1-100)</label>
                                <input type="number" class="form-control" id="skill_level" name="skill_level" 
                                       value="<?php echo $edit_skill ? $edit_skill['skill_level'] : 50; ?>" min="1" max="100" required>
                                <div class="form-text">Enter a number between 1 and 100</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="skill_category" class="form-label">Category</label>
                                <select class="form-control" id="skill_category" name="skill_category">
                                    <option value="Technical" <?php echo ($edit_skill && $edit_skill['skill_category'] === 'Technical') ? 'selected' : ''; ?>>Technical</option>
                                    <option value="Database" <?php echo ($edit_skill && $edit_skill['skill_category'] === 'Database') ? 'selected' : ''; ?>>Database</option>
                                    <option value="Programming" <?php echo ($edit_skill && $edit_skill['skill_category'] === 'Programming') ? 'selected' : ''; ?>>Programming</option>
                                    <option value="Analytics" <?php echo ($edit_skill && $edit_skill['skill_category'] === 'Analytics') ? 'selected' : ''; ?>>Analytics</option>
                                    <option value="Soft Skills" <?php echo ($edit_skill && $edit_skill['skill_category'] === 'Soft Skills') ? 'selected' : ''; ?>>Soft Skills</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="display_order" class="form-label">Display Order</label>
                                <input type="number" class="form-control" id="display_order" name="display_order" 
                                       value="<?php echo $edit_skill ? $edit_skill['display_order'] : 0; ?>" min="0">
                                <div class="form-text">Lower numbers appear first</div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-<?php echo $edit_skill ? 'save' : 'plus-circle'; ?> me-2"></i>
                                    <?php echo $edit_skill ? 'Update' : 'Add'; ?> Skill
                                </button>
                                <?php if ($edit_skill): ?>
                                    <a href="manage-skills.php" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Skills List -->
            <div class="col-lg-7 mb-4">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Current Skills</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($skills)): ?>
                            <?php foreach ($skills as $skill): ?>
                                <div class="d-flex justify-content-between align-items-center mb-3 p-3 border rounded">
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="mb-0"><?php echo htmlspecialchars($skill['skill_name']); ?></h6>
                                            <span class="badge bg-primary"><?php echo $skill['skill_level']; ?>%</span>
                                        </div>
                                        <div class="progress mb-2" style="height: 8px;">
                                            <div class="progress-bar" style="width: <?php echo $skill['skill_level']; ?>%"></div>
                                        </div>
                                        <div>
                                            <small class="text-muted">
                                                <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($skill['skill_category']); ?>
                                                <span class="ms-2"><i class="fas fa-sort me-1"></i>Order: <?php echo $skill['display_order']; ?></span>
                                            </small>
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <a href="?edit=<?php echo $skill['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete=<?php echo $skill['id']; ?>" class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Are you sure you want to delete this skill?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-chart-bar" style="font-size: 3rem; color: #dee2e6; margin-bottom: 1rem;"></i>
                                <p class="text-muted">No skills added yet. Add your first skill to get started!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>
