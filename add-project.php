<?php
// Start session
session_start();

// Include database connection
require_once '../includes/db.php';

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($conn, $_POST['title']);
    $short_description = sanitize($conn, $_POST['short_description']);
    $full_description = sanitize($conn, $_POST['full_description']);
    $technologies = sanitize($conn, $_POST['technologies']);
    
    $errors = [];
    
    // Validation
    if (empty($title)) {
        $errors[] = "Project title is required";
    }
    
    if (empty($short_description)) {
        $errors[] = "Short description is required";
    }
    
    if (empty($full_description)) {
        $errors[] = "Full description is required";
    }
    
    if (empty($technologies)) {
        $errors[] = "Technologies are required";
    }
    
    // Handle file uploads
    $thumbnail_path = '';
    $project_file_path = '';
    
    // Thumbnail upload
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        $thumbnail = $_FILES['thumbnail'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($thumbnail['type'], $allowed_types)) {
            $errors[] = "Invalid thumbnail image type. Only JPG, PNG, GIF, and WebP are allowed.";
        } elseif ($thumbnail['size'] > $max_size) {
            $errors[] = "Thumbnail image size must be less than 5MB.";
        } else {
            $thumbnail_name = time() . '_' . basename($thumbnail['name']);
            $thumbnail_path = $thumbnail_name;
            $upload_dir = '../uploads/thumbnails/';
            
            if (!move_uploaded_file($thumbnail['tmp_name'], $upload_dir . $thumbnail_name)) {
                $errors[] = "Failed to upload thumbnail image.";
                $thumbnail_path = '';
            }
        }
    }
    
    // Project file upload
    if (isset($_FILES['project_file']) && $_FILES['project_file']['error'] === UPLOAD_ERR_OK) {
        $project_file = $_FILES['project_file'];
        $allowed_types = ['application/pdf', 'application/zip', 'text/plain', 'application/sql', 'application/x-sql'];
        $max_size = 10 * 1024 * 1024; // 10MB
        
        if (!in_array($project_file['type'], $allowed_types)) {
            $errors[] = "Invalid project file type. Only PDF, ZIP, TXT, and SQL files are allowed.";
        } elseif ($project_file['size'] > $max_size) {
            $errors[] = "Project file size must be less than 10MB.";
        } else {
            $project_file_name = time() . '_' . basename($project_file['name']);
            $project_file_path = $project_file_name;
            $upload_dir = '../uploads/projects/';
            
            if (!move_uploaded_file($project_file['tmp_name'], $upload_dir . $project_file_name)) {
                $errors[] = "Failed to upload project file.";
                $project_file_path = '';
            }
        }
    }
    
    if (empty($errors)) {
        // Insert project into database
        $sql = "INSERT INTO projects (title, short_description, full_description, technologies, thumbnail, project_file) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $title, $short_description, $full_description, $technologies, $thumbnail_path, $project_file_path);
        
        if ($stmt->execute()) {
            $success = "Project added successfully!";
            // Clear form
            $title = $short_description = $full_description = $technologies = '';
        } else {
            $errors[] = "Failed to add project. Please try again.";
        }
        
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Project - Admin Dashboard</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
    
    <style>
        .admin-header {
            background: var(--dark-color);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        
        .form-control,
        .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .file-upload-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }
        
        .file-upload-label {
            display: block;
            padding: 2rem;
            background: var(--light-color);
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .file-upload-label:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .btn-admin {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-admin:hover {
            background: var(--accent-color);
            color: white;
            transform: translateY(-2px);
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            margin-top: 1rem;
            display: none;
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><i class="fas fa-plus-circle me-2"></i>Add New Project</h1>
                    <p class="mb-0">Add a new project to your portfolio</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="dashboard.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a href="manage-projects.php" class="btn btn-outline-light">
                        <i class="fas fa-list me-2"></i>Manage Projects
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card admin-card">
                    <div class="card-body">
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($errors) && !empty($errors)): ?>
                            <?php foreach ($errors as $error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?php echo $error; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="title" class="form-label fw-bold">Project Title *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo isset($title) ? $title : ''; ?>" required>
                                <div class="invalid-feedback">
                                    Please provide a project title.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="short_description" class="form-label fw-bold">Short Description *</label>
                                <textarea class="form-control" id="short_description" name="short_description" rows="3" 
                                          maxlength="200" required><?php echo isset($short_description) ? $short_description : ''; ?></textarea>
                                <small class="text-muted">Maximum 200 characters</small>
                                <div class="invalid-feedback">
                                    Please provide a short description.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="full_description" class="form-label fw-bold">Full Description *</label>
                                <textarea class="form-control" id="full_description" name="full_description" rows="8" required><?php echo isset($full_description) ? $full_description : ''; ?></textarea>
                                <div class="invalid-feedback">
                                    Please provide a full description.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="technologies" class="form-label fw-bold">Technologies Used *</label>
                                <input type="text" class="form-control" id="technologies" name="technologies" 
                                       value="<?php echo isset($technologies) ? $technologies : ''; ?>" 
                                       placeholder="e.g., MySQL, Power BI, Python, SQL Server" required>
                                <small class="text-muted">Separate multiple technologies with commas</small>
                                <div class="invalid-feedback">
                                    Please provide technologies used.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="thumbnail" class="form-label fw-bold">Thumbnail Image</label>
                                <div class="file-upload-wrapper">
                                    <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
                                    <label for="thumbnail" class="file-upload-label">
                                        <i class="fas fa-cloud-upload-alt fa-3x mb-2"></i>
                                        <p>Click to upload thumbnail image</p>
                                        <small class="text-muted">JPG, PNG, GIF, WebP (Max: 5MB)</small>
                                    </label>
                                </div>
                                <img id="thumbnailPreview" class="preview-image" alt="Thumbnail preview">
                            </div>
                            
                            <div class="mb-4">
                                <label for="project_file" class="form-label fw-bold">Project File</label>
                                <div class="file-upload-wrapper">
                                    <input type="file" id="project_file" name="project_file" 
                                           accept=".pdf,.zip,.txt,.sql">
                                    <label for="project_file" class="file-upload-label">
                                        <i class="fas fa-file-upload fa-3x mb-2"></i>
                                        <p>Click to upload project file</p>
                                        <small class="text-muted">PDF, ZIP, TXT, SQL (Max: 10MB)</small>
                                    </label>
                                </div>
                                <div id="fileInfo" class="mt-2"></div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="manage-projects.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-admin">
                                    <i class="fas fa-save me-2"></i>Add Project
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
    
    <script>
        // File upload preview
        document.getElementById('thumbnail').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('thumbnailPreview');
            const label = this.nextElementSibling;
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
                
                label.innerHTML = `<i class="fas fa-file-image fa-3x mb-2"></i>
                                 <p>${file.name}</p>
                                 <small class="text-muted">Click to change image</small>`;
            }
        });
        
        document.getElementById('project_file').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const fileInfo = document.getElementById('fileInfo');
            const label = this.nextElementSibling;
            
            if (file) {
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                fileInfo.innerHTML = `<div class="alert alert-info">
                                      <i class="fas fa-file me-2"></i>
                                      <strong>${file.name}</strong> (${fileSize} MB)
                                    </div>`;
                
                label.innerHTML = `<i class="fas fa-file-upload fa-3x mb-2"></i>
                                 <p>${file.name}</p>
                                 <small class="text-muted">Click to change file</small>`;
            }
        });
        
        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
        
        // Character counter for short description
        const shortDesc = document.getElementById('short_description');
        shortDesc.addEventListener('input', function() {
            const remaining = 200 - this.value.length;
            const counter = document.createElement('small');
            counter.className = 'text-muted';
            counter.textContent = `${remaining} characters remaining`;
            
            // Remove existing counter if present
            const existingCounter = this.parentNode.querySelector('small.text-muted');
            if (existingCounter && existingCounter.textContent.includes('characters remaining')) {
                existingCounter.remove();
            }
            
            this.parentNode.appendChild(counter);
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>
