<?php
// Start session
session_start();

// Include database connection
require_once '../includes/db.php';

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Get dashboard statistics
$stats = [
    'total_projects' => 0,
    'projects_this_month' => 0
];

// Total projects
$result = $conn->query("SELECT COUNT(*) as total FROM projects");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $stats['total_projects'] = (int)$row['total'];
}

// Projects this month
$result = $conn->query("SELECT COUNT(*) as total FROM projects WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $stats['projects_this_month'] = (int)$row['total'];
}

// Recent projects
$result = $conn->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 5");
$recent_projects = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $recent_projects[] = $row;
    }
}

// Technologies count
$tech_count = [];
$result = $conn->query("SELECT technologies FROM projects");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $techs = explode(',', $row['technologies']);
        foreach($techs as $tech) {
            $tech = trim($tech);
            if (isset($tech_count[$tech])) {
                $tech_count[$tech]++;
            } else {
                $tech_count[$tech] = 1;
            }
        }
    }
}
arsort($tech_count);
$top_technologies = array_slice($tech_count, 0, 5, true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio</title>
    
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
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-left: 4px solid var(--primary-color);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .quick-action-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .quick-action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            color: inherit;
            text-decoration: none;
        }
        
        .quick-action-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .recent-project-item {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .recent-project-item:hover {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .tech-badge {
            background: var(--light-color);
            color: var(--primary-color);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            display: inline-block;
        }
        
        .empty-state {
            padding: 2rem;
            border-radius: 10px;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
        }
        
        .empty-state i {
            opacity: 0.5;
        }
        
        .empty-state h5 {
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</h1>
                    <p class="mb-0">Welcome back, <?php echo isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'Admin'; ?>!</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="../index.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-eye me-2"></i>View Website
                    </a>
                    <a href="logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number" data-value="<?php echo $stats['total_projects']; ?>">0</div>
                    <div class="stat-label">Total Projects</div>
                    <i class="fas fa-project-diagram stat-icon"></i>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number" data-value="<?php echo $stats['projects_this_month']; ?>">0</div>
                    <div class="stat-label">Projects This Month</div>
                    <i class="fas fa-calendar-alt stat-icon"></i>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number" data-value="<?php echo count($tech_count); ?>">0</div>
                    <div class="stat-label">Technologies Used</div>
                    <i class="fas fa-code stat-icon"></i>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">System Uptime</div>
                    <i class="fas fa-server stat-icon"></i>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="add-project.php" class="quick-action-card">
                    <div class="text-center">
                        <i class="fas fa-plus quick-action-icon"></i>
                        <h5>Add Project</h5>
                        <p class="text-muted mb-0">Create new project</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="manage-projects.php" class="quick-action-card">
                    <div class="text-center">
                        <i class="fas fa-cogs quick-action-icon"></i>
                        <h5>Manage Projects</h5>
                        <p class="text-muted mb-0">Edit or delete projects</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="manage-admins.php" class="quick-action-card">
                    <div class="text-center">
                        <i class="fas fa-users-cog quick-action-icon"></i>
                        <h5>Manage Admins</h5>
                        <p class="text-muted mb-0">Add users & passwords</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="manage-about.php" class="quick-action-card">
                    <div class="text-center">
                        <i class="fas fa-user-edit quick-action-icon"></i>
                        <h5>Edit About</h5>
                        <p class="text-muted mb-0">Update personal info</p>
                    </div>
                </a>
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="manage-skills.php" class="quick-action-card">
                    <div class="text-center">
                        <i class="fas fa-chart-bar quick-action-icon"></i>
                        <h5>Manage Skills</h5>
                        <p class="text-muted mb-0">Update technical skills</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="manage-home.php" class="quick-action-card">
                    <div class="text-center">
                        <i class="fas fa-home quick-action-icon"></i>
                        <h5>Edit Home Page</h5>
                        <p class="text-muted mb-0">Update homepage content</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="manage-posts.php" class="quick-action-card">
                    <div class="text-center">
                        <i class="fas fa-newspaper quick-action-icon"></i>
                        <h5>Manage Posts</h5>
                        <p class="text-muted mb-0">Create blog posts</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="../contact.php" class="quick-action-card">
                    <div class="text-center">
                        <i class="fas fa-envelope quick-action-icon"></i>
                        <h5>View Messages</h5>
                        <p class="text-muted mb-0">Check contact form submissions</p>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Recent Projects & Top Technologies -->
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Projects</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recent_projects)): ?>
                            <?php foreach ($recent_projects as $project): ?>
                                <div class="recent-project-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1"><?php echo $project['title']; ?></h6>
                                            <p class="text-muted mb-2"><?php echo substr($project['short_description'], 0, 80) . '...'; ?></p>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                <?php echo date('M d, Y', strtotime($project['created_at'])); ?>
                                            </small>
                                        </div>
                                        <div>
                                            <a href="edit-project.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-outline-primary me-2">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="manage-projects.php?delete=<?php echo $project['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fas fa-folder-open" style="font-size: 4rem; color: #dee2e6; margin-bottom: 1rem;"></i>
                                    <h5 class="text-muted">No Projects Yet</h5>
                                    <p class="text-muted">Start building your portfolio by adding your first project.</p>
                                    <a href="add-project.php" class="btn btn-primary mt-3">
                                        <i class="fas fa-plus-circle me-2"></i>Add First Project
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 mb-4">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Top Technologies</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($top_technologies)): ?>
                            <?php foreach ($top_technologies as $tech => $count): ?>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span><?php echo htmlspecialchars($tech); ?></span>
                                    <div>
                                        <span class="badge bg-primary"><?php echo $count; ?></span>
                                    </div>
                                </div>
                                <?php 
                                $percentage = $stats['total_projects'] > 0 ? ($count / $stats['total_projects']) * 100 : 0;
                                ?>
                                <div class="progress mb-3" style="height: 6px;">
                                    <div class="progress-bar bg-primary" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-code" style="font-size: 3rem; color: #dee2e6; margin-bottom: 1rem;"></i>
                                <p class="text-muted">No technologies data available yet.</p>
                                <p class="text-muted small">Add projects to see technology statistics.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js?v=<?php echo time(); ?>"></script>
    
    <script>
        // Animate statistics numbers safely
        document.addEventListener('DOMContentLoaded', function() {
            const statNumbers = document.querySelectorAll('.stat-number');
            
            statNumbers.forEach(stat => {
                const finalValueText = stat.dataset.value;
                if (!finalValueText) return; // Skip if no data-value (e.g. 24/7 uptime)
                
                const target = parseInt(finalValueText);
                
                // Skip animation for non-numeric or zero values
                if (isNaN(target) || target === 0) {
                    stat.textContent = target || 0;
                    return;
                }
                
                const duration = 1500;
                const frameRate = 16;
                const totalFrames = duration / frameRate;
                const increment = target / totalFrames;
                let current = 0;
                
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    stat.textContent = Math.ceil(current);
                }, frameRate);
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
    </script>
</body>
</html>

<?php $conn->close(); ?>
