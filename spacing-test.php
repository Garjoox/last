<?php
$page_title = 'Spacing Test - Improved Design';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1>Compact & Professional Design</h1>
                <p>All excessive spacing has been removed for a cleaner, more modern look.</p>
                <a href="index.php" class="btn btn-light btn-hero me-3">View Main Site</a>
                <a href="admin/dashboard.php" class="btn btn-outline-light btn-hero">Admin Panel</a>
            </div>
            <div class="col-lg-6">
                <div class="hero-image text-center">
                    <i class="fas fa-ruler-combined" style="font-size: 8rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Spacing Improvements</h2>
        <p class="section-subtitle">What was fixed to eliminate excessive empty space</p>
        
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-compress-alt" style="font-size: 3rem; color: var(--primary-color);"></i>
                        </div>
                        <h5>Reduced Section Padding</h5>
                        <p class="text-muted">Section padding reduced from 80px to 40px for tighter layout.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-arrows-alt-v" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        </div>
                        <h5>Compact Hero Section</h5>
                        <p class="text-muted">Hero padding reduced from 100px to 60px with smaller margins.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-layer-group" style="font-size: 3rem; color: var(--accent-color);"></i>
                        </div>
                        <h5>Tighter Element Spacing</h5>
                        <p class="text-muted">All margins and padding reduced for professional appearance.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Comparison Section -->
<section class="section bg-light">
    <div class="container">
        <h2 class="section-title">Before & After</h2>
        <p class="section-subtitle">See the difference in spacing</p>
        
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">❌ Before (Excessive Space)</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2">❌ Section padding: 80px (too much)</li>
                            <li class="mb-2">❌ Hero padding: 100px (excessive)</li>
                            <li class="mb-2">❌ Large margins between sections</li>
                            <li class="mb-2">❌ Footer with too much space</li>
                            <li class="mb-2">❌ Admin panel with excessive gaps</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">✅ After (Optimized)</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2">✅ Section padding: 40px (just right)</li>
                            <li class="mb-2">✅ Hero padding: 60px (compact)</li>
                            <li class="mb-2">✅ Tight margins between content</li>
                            <li class="mb-2">✅ Footer with minimal spacing</li>
                            <li class="mb-2">✅ Admin panel with efficient layout</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Test Links -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Test All Pages</h2>
        <p class="section-subtitle">Check the improved spacing on every page</p>
        
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="index.php" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-home me-2"></i>Home Page
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="about.php" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-user me-2"></i>About Page
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="projects.php" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-project-diagram me-2"></i>Projects
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="contact.php" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-envelope me-2"></i>Contact
                </a>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-4 mb-4">
                <a href="admin/dashboard.php" class="btn btn-success btn-lg w-100">
                    <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
                </a>
            </div>
            <div class="col-lg-4 mb-4">
                <a href="admin/add-project.php" class="btn btn-success btn-lg w-100">
                    <i class="fas fa-plus me-2"></i>Add Project
                </a>
            </div>
            <div class="col-lg-4 mb-4">
                <a href="admin/manage-projects.php" class="btn btn-success btn-lg w-100">
                    <i class="fas fa-cogs me-2"></i>Manage Projects
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
