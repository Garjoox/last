<?php
// Start session
session_start();

// Include database connection
require_once '../includes/db.php';

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Handle delete request
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $project_id = (int)$_GET['delete'];
    
    if ($project_id > 0) {
        // Get project details to delete files
        $sql = "SELECT thumbnail, project_file FROM projects WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $project_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $project = $result->fetch_assoc();
            
            // Delete thumbnail file if exists
            if (!empty($project['thumbnail'])) {
                $thumbnail_path = '../uploads/thumbnails/' . $project['thumbnail'];
                if (file_exists($thumbnail_path)) {
                    unlink($thumbnail_path);
                }
            }
            
            // Delete project file if exists
            if (!empty($project['project_file'])) {
                $project_file_path = '../uploads/projects/' . $project['project_file'];
                if (file_exists($project_file_path)) {
                    unlink($project_file_path);
                }
            }
            
            // Delete project from database
            $delete_sql = "DELETE FROM projects WHERE id = ?";
            $delete_stmt = $conn->prepare($delete_sql);
            $delete_stmt->bind_param("i", $project_id);
            
            if ($delete_stmt->execute()) {
                $success = "Project deleted successfully!";
            } else {
                $error = "Failed to delete project. Please try again.";
            }
            
            $delete_stmt->close();
        }
        
        $stmt->close();
        
        // Redirect to remove delete parameter from URL
        header('Location: manage-projects.php' . (isset($success) ? '?success=' . urlencode($success) : ''));
        exit();
    }
}

// Handle success/error messages
if (isset($_GET['success'])) {
    $success = sanitize($conn, $_GET['success']);
}

// Get all projects
$sql = "SELECT * FROM projects ORDER BY created_at DESC";
$result = $conn->query($sql);
$projects = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $projects[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - Admin Dashboard</title>
    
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
        
        .project-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .project-thumbnail {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .project-placeholder {
            height: 200px;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }
        
        .tech-tag {
            background: var(--light-color);
            color: var(--primary-color);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            display: inline-block;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-action {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .btn-edit {
            background: var(--primary-color);
            color: white;
            border: none;
        }
        
        .btn-edit:hover {
            background: var(--accent-color);
            color: white;
        }
        
        .btn-delete {
            background: var(--danger-color);
            color: white;
            border: none;
        }
        
        .btn-delete:hover {
            background: #c82333;
            color: white;
        }
        
        .btn-view {
            background: var(--success-color);
            color: white;
            border: none;
        }
        
        .btn-view:hover {
            background: #218838;
            color: white;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }
        
        .search-box {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><i class="fas fa-tasks me-2"></i>Manage Projects</h1>
                    <p class="mb-0">Edit or delete your portfolio projects</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="dashboard.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a href="add-project.php" class="btn btn-light">
                        <i class="fas fa-plus-circle me-2"></i>Add New Project
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container">
        <!-- Success Message -->
        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Search Box -->
        <div class="search-box">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="projectSearch" class="form-control" placeholder="Search projects by title, description, or technologies...">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="text-lg-end mt-3 mt-lg-0">
                        <span class="text-muted">
                            <i class="fas fa-folder me-2"></i>
                            <?php echo count($projects); ?> project<?php echo count($projects) != 1 ? 's' : ''; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Projects Grid -->
        <div class="row" id="projectsGrid">
            <?php if (!empty($projects)): ?>
                <?php foreach ($projects as $project): ?>
                    <div class="col-lg-6 project-item">
                        <div class="project-card">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <?php if ($project['thumbnail']): ?>
                                        <img src="../uploads/thumbnails/<?php echo $project['thumbnail']; ?>" class="project-thumbnail" alt="<?php echo $project['title']; ?>">
                                    <?php else: ?>
                                        <div class="project-placeholder">
                                            <i class="fas fa-database"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo $project['title']; ?></h5>
                                        <p class="card-text text-muted"><?php echo substr($project['short_description'], 0, 100) . '...'; ?></p>
                                        
                                        <div class="mb-2">
                                            <?php 
                                            $technologies = explode(',', $project['technologies']);
                                            foreach (array_slice($technologies, 0, 3) as $tech): ?>
                                                <span class="tech-tag"><?php echo trim($tech); ?></span>
                                            <?php endforeach; ?>
                                            <?php if (count($technologies) > 3): ?>
                                                <span class="tech-tag">+<?php echo count($technologies) - 3; ?></span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                <?php echo date('M d, Y', strtotime($project['created_at'])); ?>
                                            </small>
                                            
                                            <div class="action-buttons">
                                                <a href="../project-details.php?id=<?php echo $project['id']; ?>" class="btn btn-action btn-view btn-sm" target="_blank">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="edit-project.php?id=<?php echo $project['id']; ?>" class="btn btn-action btn-edit btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?delete=<?php echo $project['id']; ?>" class="btn btn-action btn-delete btn-sm btn-delete">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <h3>No Projects Yet</h3>
                        <p class="text-muted">You haven't added any projects to your portfolio yet.</p>
                        <a href="add-project.php" class="btn btn-primary btn-lg mt-3">
                            <i class="fas fa-plus-circle me-2"></i>Add Your First Project
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
    
    <script>
        // Search functionality
        document.getElementById('projectSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const projectItems = document.querySelectorAll('.project-item');
            
            projectItems.forEach(item => {
                const title = item.querySelector('.card-title')?.textContent.toLowerCase() || '';
                const description = item.querySelector('.card-text')?.textContent.toLowerCase() || '';
                const technologies = item.querySelector('.card-body')?.textContent.toLowerCase() || '';
                
                if (title.includes(searchTerm) || description.includes(searchTerm) || technologies.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
        
        // Confirm delete actions
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this project? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>

<?php $conn->close(); ?>
