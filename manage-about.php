<?php
// Start session
session_start();

// Include database connection
require_once '../includes/db.php';

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Helper function if not exists
if (!function_exists('sanitizeInput')) {
    function sanitizeInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
}

// Handle form submissions
$errors = [];
$success = '';

// Update about section
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $subtitle = sanitizeInput($_POST['subtitle']);
    $description = sanitizeInput($_POST['description']);
    $experience_years = (int)$_POST['experience_years'];
    
    // Handle profile image upload
    $profile_image = '';
    $keep_current_image = false;
    
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../assets/images/';
        
        // Create directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        // Generate unique filename
        $file_extension = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $file_name = 'about-profile-' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $file_name;
            
            // Debug information
            error_log("Upload attempt: " . print_r($_FILES['profile_image'], true));
            error_log("Upload path: " . $upload_path);
            error_log("Directory exists: " . (file_exists($upload_dir) ? 'Yes' : 'No'));
            error_log("Directory writable: " . (is_writable($upload_dir) ? 'Yes' : 'No'));
            
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_path)) {
                $profile_image = $file_name;
                error_log("Upload successful: " . $file_name);
            } else {
                $errors[] = "Failed to upload image. Please check file permissions and try again.";
                error_log("Upload failed for: " . $upload_path);
            }
        } else {
            $errors[] = "Invalid file type. Please upload JPG, PNG, or GIF images.";
        }
    } elseif (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_NO_FILE) {
        // No new file uploaded - keep current image
        $keep_current_image = true;
        error_log("No new file uploaded - keeping current image");
    } elseif (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        // Handle other upload errors
        switch ($_FILES['profile_image']['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $errors[] = "File is too large. Maximum size is 5MB.";
                break;
            case UPLOAD_ERR_PARTIAL:
                $errors[] = "File was only partially uploaded.";
                break;
            case UPLOAD_ERR_NO_TMP_DIR:
                $errors[] = "Missing temporary folder.";
                break;
            case UPLOAD_ERR_CANT_WRITE:
                $errors[] = "Failed to write file to disk.";
                break;
            case UPLOAD_ERR_EXTENSION:
                $errors[] = "File upload stopped by extension.";
                break;
            default:
                $errors[] = "Unknown upload error. Error code: " . $_FILES['profile_image']['error'];
                break;
        }
    }
    
    // Validation
    if (empty($title) || empty($description)) {
        $errors[] = "Title and description are required.";
    }
    
    if (empty($errors)) {
        // Check if about section exists
        $stmt = $conn->prepare("SELECT id FROM about_section LIMIT 1");
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        
        if ($exists) {
            // Update existing
            if ($profile_image) {
                // New image uploaded
                $sql = "UPDATE about_section SET title = ?, subtitle = ?, description = ?, experience_years = ?, profile_image = ? WHERE id = 1";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssis", $title, $subtitle, $description, $experience_years, $profile_image);
                error_log("Updating with new image: $profile_image");
            } else {
                // No new image - keep current one
                $sql = "UPDATE about_section SET title = ?, subtitle = ?, description = ?, experience_years = ? WHERE id = 1";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssi", $title, $subtitle, $description, $experience_years);
                error_log("Updating without changing image");
            }
        } else {
            // Insert new
            if ($profile_image) {
                $sql = "INSERT INTO about_section (title, subtitle, description, experience_years, profile_image) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssis", $title, $subtitle, $description, $experience_years, $profile_image);
                error_log("Inserting with new image: $profile_image");
            } else {
                // Insert with default image
                $default_image = 'ahmed-mahamud.jpg';
                $sql = "INSERT INTO about_section (title, subtitle, description, experience_years, profile_image) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssis", $title, $subtitle, $description, $experience_years, $default_image);
                error_log("Inserting with default image: $default_image");
            }
        }
        
        if ($stmt->execute()) {
            $success = "About section updated successfully!";
            error_log("Database update successful");
            
            // Verify the update
            $verify = $conn->query("SELECT profile_image FROM about_section LIMIT 1");
            if ($verify) {
                $verify_row = $verify->fetch_assoc();
                error_log("Verified image in database: " . $verify_row['profile_image']);
            }
        } else {
            $errors[] = "Failed to update about section: " . $stmt->error;
            error_log("Database update failed: " . $stmt->error);
        }
        $stmt->close();
    }
}

// Get current about section
$about = null;
$result = $conn->query("SELECT * FROM about_section LIMIT 1");
if ($result && $result->num_rows > 0) {
    $about = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage About Section - Admin Dashboard</title>
    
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
                    <h1><i class="fas fa-user-edit me-2"></i>Manage About Section</h1>
                    <p class="mb-0">Edit your personal information and description</p>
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
            <div class="col-lg-8">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit About Information</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="title" class="form-label">Page Title</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo $about ? htmlspecialchars($about['title']) : 'About Me'; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subtitle" class="form-label">Subtitle</label>
                                <input type="text" class="form-control" id="subtitle" name="subtitle" 
                                       value="<?php echo $about ? htmlspecialchars($about['subtitle']) : ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="8" required><?php echo $about ? htmlspecialchars($about['description']) : ''; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="experience_years" class="form-label">Years of Experience</label>
                                <input type="number" class="form-control" id="experience_years" name="experience_years" 
                                       value="<?php echo $about ? $about['experience_years'] : 10; ?>" min="0" max="50">
                            </div>
                            
                            <div class="mb-3">
                                <label for="profile_image" class="form-label">Profile Image</label>
                                <input type="file" class="form-control" id="profile_image" name="profile_image" 
                                       accept="image/jpeg,image/jpg,image/png,image/gif" onchange="previewImage(this)">
                                <div class="form-text">Allowed formats: JPG, PNG, GIF. Maximum size: 5MB</div>
                                <?php if ($about && $about['profile_image']): ?>
                                    <div class="mt-3">
                                        <small class="text-muted">Current image:</small><br>
                                        <img src="../assets/images/<?php echo htmlspecialchars($about['profile_image']); ?>" 
                                             alt="Profile" class="img-thumbnail" style="max-width: 200px; border-radius: 10px;">
                                    </div>
                                <?php endif; ?>
                                <div id="imagePreview" class="mt-3" style="display: none;">
                                    <small class="text-muted">New image preview:</small><br>
                                    <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px; border-radius: 10px;">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Preview</h5>
                    </div>
                    <div class="card-body">
                        <h4><?php echo $about ? htmlspecialchars($about['title']) : 'About Me'; ?></h4>
                        <p class="text-muted"><?php echo $about ? htmlspecialchars($about['subtitle']) : 'Your subtitle will appear here'; ?></p>
                        <p><?php echo $about ? substr(htmlspecialchars($about['description']), 0, 200) . '...' : 'Your description will appear here...'; ?></p>
                        <p><strong>Experience:</strong> <?php echo $about ? $about['experience_years'] : 10; ?> years</p>
                        
                        <div class="mt-3">
                            <a href="../about.php" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-external-link-alt me-1"></i>View Live Page
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
    
    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Validate file size before upload
        document.getElementById('profile_image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const maxSize = 5 * 1024 * 1024; // 5MB
                if (file.size > maxSize) {
                    alert('File size must be less than 5MB');
                    e.target.value = '';
                    document.getElementById('imagePreview').style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>
