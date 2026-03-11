<?php
$page_title = 'Project Details - Database & Data Analysis Portfolio';
include 'includes/header.php';
include 'includes/db.php';

// Get project ID from URL
$project_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($project_id <= 0) {
    header('Location: projects.php');
    exit();
}

// Get project details
$sql = "SELECT * FROM projects WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $project_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: projects.php');
    exit();
}

$project = $result->fetch_assoc();
$stmt->close();

// Get related projects (excluding current project)
$related_sql = "SELECT * FROM projects WHERE id != ? ORDER BY created_at DESC LIMIT 3";
$related_stmt = $conn->prepare($related_sql);
$related_stmt->bind_param("i", $project_id);
$related_stmt->execute();
$related_result = $related_stmt->get_result();
$related_projects = [];
if ($related_result->num_rows > 0) {
    while($row = $related_result->fetch_assoc()) {
        $related_projects[] = $row;
    }
}
$related_stmt->close();
?>

<!-- Project Header -->
<section class="project-detail-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                        <li class="breadcrumb-item"><a href="projects.php" class="text-white">Projects</a></li>
                        <li class="breadcrumb-item active text-white"><?php echo $project['title']; ?></li>
                    </ol>
                </nav>
                <h1 class="mt-3"><?php echo $project['title']; ?></h1>
                <p class="lead"><?php echo $project['short_description']; ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Project Content -->
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Project Image -->
                <div class="project-image">
                    <?php if ($project['thumbnail']): ?>
                        <img src="uploads/thumbnails/<?php echo $project['thumbnail']; ?>" alt="<?php echo $project['title']; ?>">
                    <?php else: ?>
                        <div class="bg-primary d-flex align-items-center justify-content-center" style="height: 400px;">
                            <i class="fas fa-database text-white" style="font-size: 6rem;"></i>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Project Description -->
                <div class="project-detail-content">
                    <h3 class="mb-4">Project Overview</h3>
                    <div class="project-description">
                        <?php 
                        $description = nl2br($project['full_description']);
                        echo $description; 
                        ?>
                    </div>
                    
                    <!-- Technologies Used -->
                    <h3 class="mt-5 mb-3">Technologies Used</h3>
                    <div class="tech-tags">
                        <?php 
                        $technologies = explode(',', $project['technologies']);
                        foreach ($technologies as $tech): ?>
                            <span class="tech-tag"><?php echo trim($tech); ?></span>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Project File Download -->
                    <?php if ($project['project_file']): ?>
                        <div class="mt-5">
                            <h3 class="mb-3">Project Files</h3>
                            <a href="uploads/projects/<?php echo $project['project_file']; ?>" class="download-btn" download>
                                <i class="fas fa-download"></i>
                                Download Project Files
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Project Info Sidebar -->
                <div class="card admin-card sticky-top" style="top: 20px;">
                    <div class="card-body">
                        <h4 class="card-title text-primary mb-4">Project Information</h4>
                        
                        <div class="mb-3">
                            <h6><i class="fas fa-calendar me-2 text-primary"></i>Date Created</h6>
                            <p><?php echo date('F d, Y', strtotime($project['created_at'])); ?></p>
                        </div>
                        
                        <div class="mb-3">
                            <h6><i class="fas fa-clock me-2 text-primary"></i>Last Updated</h6>
                            <p><?php echo date('F d, Y', strtotime($project['updated_at'])); ?></p>
                        </div>
                        
                        <div class="mb-3">
                            <h6><i class="fas fa-tags me-2 text-primary"></i>Category</h6>
                            <p>Database & Data Analysis</p>
                        </div>
                        
                        <div class="mb-3">
                            <h6><i class="fas fa-code me-2 text-primary"></i>Technologies</h6>
                            <p><?php echo $project['technologies']; ?></p>
                        </div>
                        
                        <hr>
                        
                        <div class="d-grid gap-2">
                            <a href="projects.php" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Projects
                            </a>
                            <a href="contact.php" class="btn btn-primary">
                                <i class="fas fa-envelope me-2"></i>Contact About This Project
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Projects -->
<?php if (!empty($related_projects)): ?>
<section class="section bg-light">
    <div class="container">
        <h2 class="section-title">Related Projects</h2>
        <p class="section-subtitle">Other projects you might be interested in</p>
        
        <div class="row">
            <?php foreach ($related_projects as $related): ?>
                <div class="col-lg-4 mb-4">
                    <div class="card project-card">
                        <?php if ($related['thumbnail']): ?>
                            <img src="uploads/thumbnails/<?php echo $related['thumbnail']; ?>" class="card-img-top" alt="<?php echo $related['title']; ?>">
                        <?php else: ?>
                            <div class="card-img-top bg-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-database text-white" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $related['title']; ?></h5>
                            <p class="card-text"><?php echo substr($related['short_description'], 0, 100) . '...'; ?></p>
                            <div class="tech-tags">
                                <?php 
                                $technologies = explode(',', $related['technologies']);
                                foreach (array_slice($technologies, 0, 2) as $tech): ?>
                                    <span class="tech-tag"><?php echo trim($tech); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-3">
                                <a href="project-details.php?id=<?php echo $related['id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Contact CTA -->
<section class="section bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Interested in This Project?</h2>
        <p class="lead mb-4">Have questions or want to discuss similar projects? I'd love to hear from you!</p>
        <a href="contact.php" class="btn btn-light btn-lg">Get In Touch</a>
    </div>
</section>

<style>
.project-detail-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    color: white;
    padding: 3rem 0;
    margin-bottom: 3rem;
}

.project-detail-content {
    background: white;
    padding: 3rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    margin-bottom: 2rem;
}

.project-image {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    margin-bottom: 2rem;
}

.project-image img {
    width: 100%;
    height: auto;
    display: block;
}

.download-btn {
    background: var(--success-color);
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.download-btn:hover {
    background: #218838;
    color: white;
    transform: translateY(-2px);
}

.project-description {
    line-height: 1.8;
    font-size: 1.1rem;
}

.sticky-top {
    position: sticky;
    top: 20px;
}

.breadcrumb-item.active {
    color: rgba(255, 255, 255, 0.7) !important;
}

.breadcrumb-item a {
    text-decoration: none;
    color: white !important;
}

.breadcrumb-item a:hover {
    color: rgba(255, 255, 255, 0.8) !important;
}
</style>

<?php
$conn->close();
include 'includes/footer.php';
?>
