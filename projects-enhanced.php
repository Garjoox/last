<?php
$page_title = 'Projects - Database & Data Analysis Portfolio';
include 'includes/header.php';
include 'includes/db.php';

// Get all projects
$sql = "SELECT * FROM projects ORDER BY created_at DESC";
$result = $conn->query($sql);
$projects = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $projects[] = $row;
    }
}

// Get unique technologies for filter
$tech_sql = "SELECT technologies FROM projects";
$tech_result = $conn->query($tech_sql);
$all_technologies = [];
if ($tech_result && $tech_result->num_rows > 0) {
    while($row = $tech_result->fetch_assoc()) {
        $techs = explode(',', $row['technologies']);
        foreach($techs as $tech) {
            $tech = trim($tech);
            if (!in_array($tech, $all_technologies)) {
                $all_technologies[] = $tech;
            }
        }
    }
}
sort($all_technologies);

// Project statistics
$project_stats = [
    'total' => count($projects),
    'completed' => count(array_filter($projects, function($p) { return $p['status'] === 'completed'; })),
    'ongoing' => count(array_filter($projects, function($p) { return $p['status'] === 'ongoing'; })),
    'technologies' => count($all_technologies)
];
?>

<!-- Professional Projects Hero Section -->
<section class="professional-hero">
    <div class="hero-background">
        <div class="gradient-overlay"></div>
    </div>
    <div class="container">
        <div class="hero-layout-centered">
            <div class="hero-intro-professional">
                <span class="hero-greeting">Portfolio Showcase</span>
                <h1 class="hero-name">My Projects</h1>
                <div class="hero-role">
                    <span class="role-text">Database & Data Analysis Excellence</span>
                </div>
                <p class="hero-description">Explore my collection of innovative database solutions, data analysis projects, and technical implementations that demonstrate expertise in transforming complex data challenges into actionable insights.</p>
            </div>
            
            <div class="hero-metrics">
                <div class="metric-card">
                    <div class="metric-number"><?php echo $project_stats['total']; ?>+</div>
                    <div class="metric-label">Total Projects</div>
                </div>
                <div class="metric-card">
                    <div class="metric-number"><?php echo $project_stats['completed']; ?></div>
                    <div class="metric-label">Completed</div>
                </div>
                <div class="metric-card">
                    <div class="metric-number"><?php echo $project_stats['technologies']; ?></div>
                    <div class="metric-label">Technologies</div>
                </div>
            </div>
            
            <div class="hero-actions">
                <a href="#projects-grid" class="btn-professional btn-primary">
                    <span>Browse Projects</span>
                    <i class="fas fa-arrow-down"></i>
                </a>
                <a href="certificates.php" class="btn-professional btn-outline">
                    <span>View Certificates</span>
                    <i class="fas fa-certificate"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Advanced Filter Section -->
<section class="filter-professional">
    <div class="container">
        <div class="filter-header">
            <h2 class="filter-title">Filter Projects</h2>
            <p class="filter-subtitle">Find exactly what you're looking for</p>
        </div>
        
        <div class="filter-controls">
            <div class="filter-row">
                <div class="filter-group">
                    <div class="input-wrapper">
                        <i class="fas fa-search input-icon"></i>
                        <input type="text" id="projectSearch" class="filter-input" placeholder="Search projects by title or description...">
                    </div>
                </div>
                
                <div class="filter-group">
                    <select id="techFilter" class="filter-select">
                        <option value="">All Technologies</option>
                        <?php foreach ($all_technologies as $tech): ?>
                            <option value="<?php echo $tech; ?>"><?php echo $tech; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <select id="statusFilter" class="filter-select">
                        <option value="">All Status</option>
                        <option value="completed">Completed</option>
                        <option value="ongoing">Ongoing</option>
                        <option value="planned">Planned</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <button class="btn-filter-reset" onclick="resetFilters()">
                        <i class="fas fa-redo"></i>
                        <span>Reset</span>
                    </button>
                </div>
            </div>
            
            <div class="active-filters" id="activeFilters"></div>
        </div>
    </div>
</section>

<!-- Projects Grid Section -->
<section class="projects-professional" id="projects-grid">
    <div class="container">
        <div class="section-header-professional">
            <h2 class="section-title">Project Portfolio</h2>
            <p class="section-subtitle">Delivering innovative solutions through data-driven approaches</p>
        </div>
        
        <div class="projects-grid" id="projectsGrid">
            <?php if (!empty($projects)): ?>
                <?php foreach ($projects as $project): ?>
                    <div class="project-card-professional" 
                         data-title="<?php echo strtolower($project['title']); ?>"
                         data-description="<?php echo strtolower($project['short_description']); ?>"
                         data-technologies="<?php echo strtolower($project['technologies']); ?>"
                         data-status="<?php echo strtolower($project['status'] ?? 'completed'); ?>">
                        
                        <div class="project-image-container">
                            <?php if ($project['thumbnail']): ?>
                                <img src="uploads/thumbnails/<?php echo $project['thumbnail']; ?>" 
                                     alt="<?php echo $project['title']; ?>" 
                                     class="project-image">
                                <div class="image-overlay"></div>
                            <?php else: ?>
                                <div class="project-placeholder">
                                    <div class="placeholder-icon">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <div class="placeholder-pattern"></div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="project-status">
                                <span class="status-badge status-<?php echo $project['status'] ?? 'completed'; ?>">
                                    <?php echo ucfirst($project['status'] ?? 'Completed'); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="project-content">
                            <div class="project-header">
                                <h3 class="project-title"><?php echo $project['title']; ?></h3>
                                <div class="project-meta">
                                    <span class="project-date">
                                        <i class="far fa-calendar"></i>
                                        <?php echo date('M d, Y', strtotime($project['created_at'])); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <p class="project-description"><?php echo $project['short_description']; ?></p>
                            
                            <div class="project-technologies">
                                <?php 
                                $technologies = explode(',', $project['technologies']);
                                foreach (array_slice($technologies, 0, 3) as $tech): ?>
                                    <span class="tech-tag"><?php echo trim($tech); ?></span>
                                <?php endforeach; ?>
                                <?php if (count($technologies) > 3): ?>
                                    <span class="tech-tag more">+<?php echo count($technologies) - 3; ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="project-actions">
                                <a href="project-details.php?id=<?php echo $project['id']; ?>" class="btn-project-primary">
                                    <span>View Details</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                                
                                <?php if (!empty($project['github_link'])): ?>
                                    <a href="<?php echo $project['github_link']; ?>" target="_blank" class="btn-project-secondary">
                                        <i class="fab fa-github"></i>
                                        <span>Code</span>
                                    </a>
                                <?php endif; ?>
                                
                                <?php if (!empty($project['live_link'])): ?>
                                    <a href="<?php echo $project['live_link']; ?>" target="_blank" class="btn-project-secondary">
                                        <i class="fas fa-external-link-alt"></i>
                                        <span>Live</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state-professional">
                    <div class="empty-icon">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <h3 class="empty-title">No Projects Yet</h3>
                    <p class="empty-description">Projects will appear here once they're added to the portfolio.</p>
                    <?php if (isset($_SESSION['admin_id'])): ?>
                        <a href="admin/add-project.php" class="btn-professional btn-primary">
                            <i class="fas fa-plus"></i>
                            <span>Add First Project</span>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($projects)): ?>
            <div class="projects-summary">
                <div class="summary-stats">
                    <span class="summary-text">Showing <strong><?php echo count($projects); ?></strong> projects</span>
                    <span class="summary-tech">Using <strong><?php echo $project_stats['technologies']; ?></strong> technologies</span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-professional">
    <div class="cta-background">
        <div class="cta-pattern"></div>
    </div>
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Ready to Collaborate?</h2>
            <p class="cta-subtitle">Let's discuss how my expertise can help transform your data challenges into opportunities</p>
            <div class="cta-actions">
                <a href="contact.php" class="btn-professional btn-primary">
                    <span>Start Conversation</span>
                    <i class="fas fa-comments"></i>
                </a>
                <a href="certificates.php" class="btn-professional btn-outline">
                    <span>View Certificates</span>
                    <i class="fas fa-award"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('projectSearch');
    const techFilter = document.getElementById('techFilter');
    const statusFilter = document.getElementById('statusFilter');
    const projectsGrid = document.getElementById('projectsGrid');
    const projectCards = document.querySelectorAll('.project-card-professional');
    const activeFiltersContainer = document.getElementById('activeFilters');
    
    let activeFilters = {
        search: '',
        technology: '',
        status: ''
    };
    
    function filterProjects() {
        let visibleCount = 0;
        
        projectCards.forEach(card => {
            const title = card.dataset.title;
            const description = card.dataset.description;
            const technologies = card.dataset.technologies;
            const status = card.dataset.status;
            
            const matchesSearch = !activeFilters.search || 
                title.includes(activeFilters.search) || 
                description.includes(activeFilters.search);
            
            const matchesTech = !activeFilters.technology || 
                technologies.includes(activeFilters.technology);
            
            const matchesStatus = !activeFilters.status || 
                status === activeFilters.status;
            
            if (matchesSearch && matchesTech && matchesStatus) {
                card.style.display = 'block';
                visibleCount++;
                
                // Add animation
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, visibleCount * 50);
            } else {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
        
        updateActiveFilters();
        updateResultsCount(visibleCount);
    }
    
    function updateActiveFilters() {
        const filters = [];
        
        if (activeFilters.search) {
            filters.push(`<span class="active-filter">Search: ${activeFilters.search}</span>`);
        }
        if (activeFilters.technology) {
            filters.push(`<span class="active-filter">Technology: ${activeFilters.technology}</span>`);
        }
        if (activeFilters.status) {
            filters.push(`<span class="active-filter">Status: ${activeFilters.status}</span>`);
        }
        
        activeFiltersContainer.innerHTML = filters.join('');
    }
    
    function updateResultsCount(count) {
        const summaryText = document.querySelector('.summary-text');
        if (summaryText) {
            summaryText.innerHTML = `Showing <strong>${count}</strong> of <strong>${projectCards.length}</strong> projects`;
        }
    }
    
    searchInput.addEventListener('input', function() {
        activeFilters.search = this.value.toLowerCase();
        filterProjects();
    });
    
    techFilter.addEventListener('change', function() {
        activeFilters.technology = this.value.toLowerCase();
        filterProjects();
    });
    
    statusFilter.addEventListener('change', function() {
        activeFilters.status = this.value.toLowerCase();
        filterProjects();
    });
    
    // Smooth scroll to projects grid
    document.querySelector('a[href="#projects-grid"]').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('projects-grid').scrollIntoView({ 
            behavior: 'smooth',
            block: 'start'
        });
    });
});

function resetFilters() {
    document.getElementById('projectSearch').value = '';
    document.getElementById('techFilter').value = '';
    document.getElementById('statusFilter').value = '';
    
    // Trigger filter reset
    document.getElementById('projectSearch').dispatchEvent(new Event('input'));
    document.getElementById('techFilter').dispatchEvent(new Event('change'));
    document.getElementById('statusFilter').dispatchEvent(new Event('change'));
}
</script>

<style>
/* Professional Projects Styles */
.professional-hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    position: relative;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    overflow: hidden;
}

.hero-layout-centered {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 40px;
    position: relative;
    z-index: 2;
    padding: 60px 0;
}

.hero-intro-professional {
    max-width: 800px;
}

.hero-greeting {
    display: block;
    font-size: 18px;
    font-weight: 500;
    color: #ffffff;
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.hero-name {
    font-size: 56px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.1;
    margin-bottom: 24px;
    letter-spacing: -1px;
}

.role-text {
    font-size: 24px;
    font-weight: 400;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 24px;
}

.hero-description {
    font-size: 18px;
    line-height: 1.8;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 0;
}

.hero-metrics {
    display: flex;
    gap: 24px;
    flex-wrap: wrap;
    justify-content: center;
    margin-bottom: 40px;
}

.metric-card {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    padding: 24px;
    text-align: center;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    min-width: 140px;
}

.metric-card:hover {
    background: rgba(255, 255, 255, 0.15);
    border-color: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
}

.metric-number {
    display: block;
    font-size: 32px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 8px;
}

.metric-label {
    font-size: 14px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.8);
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-actions {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    justify-content: center;
}

.btn-professional {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 16px 32px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    border-radius: 12px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: #ffffff;
    color: #1e3c72;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    color: #1e3c72;
}

.btn-outline {
    background: transparent;
    color: #ffffff;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.btn-outline:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.5);
    color: #ffffff;
    transform: translateY(-2px);
}

/* Filter Section */
.filter-professional {
    padding: 80px 0;
    background: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
}

.filter-header {
    text-align: center;
    margin-bottom: 48px;
}

.filter-title {
    font-size: 36px;
    font-weight: 700;
    color: #1e3c72;
    margin-bottom: 16px;
}

.filter-subtitle {
    font-size: 18px;
    color: #6c757d;
    margin-bottom: 0;
}

.filter-controls {
    max-width: 1200px;
    margin: 0 auto;
}

.filter-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 20px;
    align-items: center;
}

.filter-group {
    position: relative;
}

.input-wrapper {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    z-index: 2;
}

.filter-input {
    width: 100%;
    padding: 16px 16px 16px 48px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: #ffffff;
}

.filter-input:focus {
    outline: none;
    border-color: #1e3c72;
    box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.1);
}

.filter-select {
    width: 100%;
    padding: 16px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: #ffffff;
    cursor: pointer;
}

.filter-select:focus {
    outline: none;
    border-color: #1e3c72;
    box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.1);
}

.btn-filter-reset {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 16px 24px;
    background: #6c757d;
    color: #ffffff;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-filter-reset:hover {
    background: #5a6268;
    transform: translateY(-1px);
}

.active-filters {
    margin-top: 20px;
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.active-filter {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: #1e3c72;
    color: #ffffff;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
}

/* Projects Section */
.projects-professional {
    padding: 100px 0;
    background: #ffffff;
}

.section-header-professional {
    text-align: center;
    margin-bottom: 80px;
}

.section-title {
    font-size: 48px;
    font-weight: 700;
    color: #1e3c72;
    margin-bottom: 16px;
}

.section-subtitle {
    font-size: 18px;
    color: #6c757d;
    margin-bottom: 0;
}

.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 40px;
    margin-bottom: 60px;
}

.project-card-professional {
    background: #ffffff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
    opacity: 1;
    transform: translateY(0);
}

.project-card-professional:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
}

.project-image-container {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.project-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.project-card-professional:hover .project-image {
    transform: scale(1.05);
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(30, 60, 114, 0.1) 0%, transparent 50%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.project-card-professional:hover .image-overlay {
    opacity: 1;
}

.project-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.placeholder-icon {
    font-size: 48px;
    color: rgba(255, 255, 255, 0.8);
    z-index: 2;
}

.placeholder-pattern {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
}

.project-status {
    position: absolute;
    top: 16px;
    right: 16px;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-completed {
    background: #28a745;
    color: #ffffff;
}

.status-ongoing {
    background: #ffc107;
    color: #212529;
}

.status-planned {
    background: #17a2b8;
    color: #ffffff;
}

.project-content {
    padding: 32px;
}

.project-header {
    margin-bottom: 16px;
}

.project-title {
    font-size: 24px;
    font-weight: 700;
    color: #1e3c72;
    margin-bottom: 8px;
    line-height: 1.3;
}

.project-meta {
    display: flex;
    align-items: center;
    gap: 16px;
}

.project-date {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #6c757d;
    font-size: 14px;
}

.project-description {
    color: #6c757d;
    line-height: 1.6;
    margin-bottom: 24px;
    font-size: 16px;
}

.project-technologies {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

.tech-tag {
    padding: 6px 12px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 500;
    color: #495057;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.tech-tag.more {
    background: #1e3c72;
    color: #ffffff;
    border-color: #1e3c72;
}

.project-actions {
    display: flex;
    gap: 12px;
    align-items: center;
}

.btn-project-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    background: #1e3c72;
    color: #ffffff;
    text-decoration: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-project-primary:hover {
    background: #2a5298;
    transform: translateY(-2px);
    color: #ffffff;
}

.btn-project-secondary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    background: #f8f9fa;
    color: #495057;
    text-decoration: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.btn-project-secondary:hover {
    background: #e9ecef;
    color: #1e3c72;
    transform: translateY(-1px);
}

/* Empty State */
.empty-state-professional {
    text-align: center;
    padding: 100px 0;
}

.empty-icon {
    font-size: 80px;
    color: #dee2e6;
    margin-bottom: 24px;
}

.empty-title {
    font-size: 32px;
    font-weight: 700;
    color: #495057;
    margin-bottom: 16px;
}

.empty-description {
    font-size: 18px;
    color: #6c757d;
    margin-bottom: 32px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

/* Projects Summary */
.projects-summary {
    text-align: center;
    padding-top: 40px;
    border-top: 1px solid #e9ecef;
}

.summary-stats {
    display: flex;
    justify-content: center;
    gap: 32px;
    flex-wrap: wrap;
}

.summary-text {
    color: #6c757d;
    font-size: 16px;
}

.summary-tech {
    color: #6c757d;
    font-size: 16px;
}

/* CTA Section */
.cta-professional {
    padding: 100px 0;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    position: relative;
    overflow: hidden;
}

.cta-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

.cta-pattern {
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.03) 0%, transparent 50%);
}

.cta-content {
    position: relative;
    z-index: 2;
    text-align: center;
}

.cta-title {
    font-size: 48px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 16px;
}

.cta-subtitle {
    font-size: 18px;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 40px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.cta-actions {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

/* Responsive Design */
@media (max-width: 992px) {
    .filter-row {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .projects-grid {
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
    }
    
    .hero-name {
        font-size: 48px;
    }
    
    .section-title {
        font-size: 40px;
    }
}

@media (max-width: 768px) {
    .hero-layout-centered {
        gap: 30px;
        padding: 40px 0;
    }
    
    .hero-name {
        font-size: 36px;
    }
    
    .hero-metrics {
        gap: 16px;
    }
    
    .projects-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .project-content {
        padding: 24px;
    }
    
    .filter-professional {
        padding: 60px 0;
    }
    
    .projects-professional {
        padding: 80px 0;
    }
    
    .cta-professional {
        padding: 80px 0;
    }
    
    .cta-title {
        font-size: 36px;
    }
    
    .section-title {
        font-size: 32px;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
