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

// Update home content
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section_name = sanitizeInput($_POST['section_name']);
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    $button_text = sanitizeInput($_POST['button_text']);
    $button_link = sanitizeInput($_POST['button_link']);
    $display_order = (int)$_POST['display_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../assets/images/';
        $file_name = 'home-' . $section_name . '-' . time() . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $file_name)) {
            $image = $file_name;
        }
    }
    
    // Validation
    if (empty($section_name) || empty($title) || empty($content)) {
        $errors[] = "Section name, title, and content are required.";
    }
    
    if (empty($errors)) {
        // Check if content exists
        $stmt = $conn->prepare("SELECT id FROM home_content WHERE section_name = ?");
        $stmt->bind_param("s", $section_name);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        
        if ($exists) {
            // Update existing
            $sql = "UPDATE home_content SET title = ?, content = ?, button_text = ?, button_link = ?, display_order = ?, is_active = ?";
            $params = [$title, $content, $button_text, $button_link, $display_order, $is_active];
            
            if ($image) {
                $sql .= ", image = ?";
                $params[] = $image;
            }
            
            $stmt = $conn->prepare($sql);
            $types = str_repeat('s', count($params) - 2) . 'ii';
            if ($image) $types = str_repeat('s', count($params) - 2) . 'is';
            $stmt->bind_param($types, ...$params);
        } else {
            // Insert new
            $sql = "INSERT INTO home_content (section_name, title, content, button_text, button_link, image, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssii", $section_name, $title, $content, $button_text, $button_link, $image, $display_order, $is_active);
        }
        
        if ($stmt->execute()) {
            $success = "Home content updated successfully!";
        } else {
            $errors[] = "Failed to update home content.";
        }
        $stmt->close();
    }
}

// Get all home content sections
$home_sections = [];
$result = $conn->query("SELECT * FROM home_content ORDER BY display_order, section_name");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $home_sections[] = $row;
    }
}

// Get section for editing
$edit_section = null;
if (isset($_GET['edit'])) {
    $section_name = sanitizeInput($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM home_content WHERE section_name = ?");
    $stmt->bind_param("s", $section_name);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $edit_section = $result->fetch_assoc();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Home Page - Admin Dashboard</title>
    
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
                    <h1><i class="fas fa-home me-2"></i>Manage Home Page</h1>
                    <p class="mb-0">Edit home page content and images</p>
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
            <!-- Add/Edit Section Form -->
            <div class="col-lg-6 mb-4">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-<?php echo $edit_section ? 'edit' : 'plus'; ?> me-2"></i>
                            <?php echo $edit_section ? 'Edit' : 'Add'; ?> Section
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="section_name" class="form-label">Section Name</label>
                                <select class="form-control" id="section_name" name="section_name" required>
                                    <option value="">Select a section</option>
                                    <option value="hero" <?php echo ($edit_section && $edit_section['section_name'] === 'hero') ? 'selected' : ''; ?>>Hero Section</option>
                                    <option value="features" <?php echo ($edit_section && $edit_section['section_name'] === 'features') ? 'selected' : ''; ?>>Features Section</option>
                                    <option value="about" <?php echo ($edit_section && $edit_section['section_name'] === 'about') ? 'selected' : ''; ?>>About Preview</option>
                                    <option value="cta" <?php echo ($edit_section && $edit_section['section_name'] === 'cta') ? 'selected' : ''; ?>>Call to Action</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo $edit_section ? htmlspecialchars($edit_section['title']) : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea class="form-control" id="content" name="content" rows="6" required><?php echo $edit_section ? htmlspecialchars($edit_section['content']) : ''; ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="button_text" class="form-label">Button Text</label>
                                    <input type="text" class="form-control" id="button_text" name="button_text" 
                                           value="<?php echo $edit_section ? htmlspecialchars($edit_section['button_text']) : ''; ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="button_link" class="form-label">Button Link</label>
                                    <input type="text" class="form-control" id="button_link" name="button_link" 
                                           value="<?php echo $edit_section ? htmlspecialchars($edit_section['button_link']) : ''; ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="image" class="form-label">Section Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <?php if ($edit_section && $edit_section['image']): ?>
                                    <div class="mt-2">
                                        <small class="text-muted">Current image:</small><br>
                                        <img src="../assets/images/<?php echo htmlspecialchars($edit_section['image']); ?>" 
                                             alt="Section" style="max-width: 200px; border-radius: 10px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="display_order" class="form-label">Display Order</label>
                                    <input type="number" class="form-control" id="display_order" name="display_order" 
                                           value="<?php echo $edit_section ? $edit_section['display_order'] : 0; ?>" min="0">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               <?php echo ($edit_section && $edit_section['is_active']) || !$edit_section ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="is_active">
                                            Active
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-<?php echo $edit_section ? 'save' : 'plus-circle'; ?> me-2"></i>
                                    <?php echo $edit_section ? 'Update' : 'Add'; ?> Section
                                </button>
                                <?php if ($edit_section): ?>
                                    <a href="manage-home.php" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sections List -->
            <div class="col-lg-6 mb-4">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Current Sections</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($home_sections)): ?>
                            <?php foreach ($home_sections as $section): ?>
                                <div class="mb-3 p-3 border rounded">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-1">
                                                <?php echo htmlspecialchars($section['title']); ?>
                                                <?php if (!$section['is_active']): ?>
                                                    <span class="badge bg-secondary ms-2">Inactive</span>
                                                <?php endif; ?>
                                            </h6>
                                            <small class="text-muted">
                                                <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($section['section_name']); ?>
                                                <span class="ms-2"><i class="fas fa-sort me-1"></i>Order: <?php echo $section['display_order']; ?></span>
                                            </small>
                                        </div>
                                        <div>
                                            <a href="?edit=<?php echo urlencode($section['section_name']); ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <p class="mb-2 small"><?php echo substr(htmlspecialchars($section['content']), 0, 100) . '...'; ?></p>
                                    <?php if ($section['button_text']): ?>
                                        <small class="text-muted">
                                            <i class="fas fa-link me-1"></i>
                                            <?php echo htmlspecialchars($section['button_text']); ?> → <?php echo htmlspecialchars($section['button_link']); ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-home" style="font-size: 3rem; color: #dee2e6; margin-bottom: 1rem;"></i>
                                <p class="text-muted">No sections found. Add your first section to get started!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Section -->
        <div class="row">
            <div class="col-12">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Preview</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            This is a preview of how your home page sections will appear. Changes will be reflected on the live site.
                        </div>
                        <a href="../index.php" class="btn btn-outline-primary">
                            <i class="fas fa-external-link-alt me-2"></i>View Live Home Page
                        </a>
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
