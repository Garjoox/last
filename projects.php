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
            if ($tech && !in_array($tech, $all_technologies)) {
                $all_technologies[] = $tech;
            }
        }
    }
}
sort($all_technologies);

$total     = count($projects);
$completed = count(array_filter($projects, fn($p) => ($p['status'] ?? 'completed') === 'completed'));
$tech_count = count($all_technologies);
?>

<!-- Projects Hero Section -->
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
                <p class="hero-description">Explore my collection of innovative database solutions, data analysis projects, and technical implementations that transform complex data challenges into actionable insights.</p>
            </div>

            <div class="hero-metrics">
                <div class="metric-card">
                    <div class="metric-number"><?php echo $total; ?>+</div>
                    <div class="metric-label">Total Projects</div>
                </div>
                <div class="metric-card">
                    <div class="metric-number"><?php echo $completed; ?></div>
                    <div class="metric-label">Completed</div>
                </div>
                <div class="metric-card">
                    <div class="metric-number"><?php echo $tech_count; ?></div>
                    <div class="metric-label">Technologies</div>
                </div>
            </div>

            <div class="hero-actions">
                <a href="#projects-grid" class="btn-professional btn-primary" id="scrollToProjects">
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

<!-- Filter Section -->
<section class="filter-professional">
    <div class="container">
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
                            <option value="<?php echo htmlspecialchars($tech); ?>"><?php echo htmlspecialchars($tech); ?></option>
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
            <div class="header-badge">My Work</div>
            <h2 class="header-title">Project Portfolio</h2>
            <p class="header-subtitle">Delivering innovative solutions through data-driven approaches</p>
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
                            <?php if (!empty($project['thumbnail']) && file_exists('uploads/thumbnails/' . $project['thumbnail'])): ?>
                                <img src="uploads/thumbnails/<?php echo htmlspecialchars($project['thumbnail']); ?>"
                                     alt="<?php echo htmlspecialchars($project['title']); ?>"
                                     class="project-image"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <div class="image-overlay"></div>
                                <div class="project-placeholder" style="display:none;">
                                    <div class="placeholder-icon"><i class="fas fa-database"></i></div>
                                    <div class="placeholder-pattern"></div>
                                </div>
                            <?php else: ?>
                                <div class="project-placeholder">
                                    <div class="placeholder-icon"><i class="fas fa-database"></i></div>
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
                                <h3 class="project-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                                <div class="project-meta">
                                    <span class="project-date">
                                        <i class="far fa-calendar"></i>
                                        <?php echo date('M d, Y', strtotime($project['created_at'])); ?>
                                    </span>
                                </div>
                            </div>

                            <p class="project-description"><?php echo htmlspecialchars($project['short_description']); ?></p>

                            <div class="project-technologies">
                                <?php
                                $technologies = explode(',', $project['technologies']);
                                foreach (array_slice($technologies, 0, 3) as $tech): ?>
                                    <span class="tech-tag"><?php echo trim(htmlspecialchars($tech)); ?></span>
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
                                    <a href="<?php echo htmlspecialchars($project['github_link']); ?>" target="_blank" class="btn-project-secondary">
                                        <i class="fab fa-github"></i><span>Code</span>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($project['live_link'])): ?>
                                    <a href="<?php echo htmlspecialchars($project['live_link']); ?>" target="_blank" class="btn-project-secondary">
                                        <i class="fas fa-external-link-alt"></i><span>Live</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state-professional">
                    <div class="empty-icon"><i class="fas fa-folder-open"></i></div>
                    <h3 class="empty-title">No Projects Yet</h3>
                    <p class="empty-description">Projects will appear here once they're added to the portfolio.</p>
                    <?php if (isset($_SESSION['admin_id'])): ?>
                        <a href="admin/add-project.php" class="btn-professional btn-primary" style="margin-top:16px; display:inline-flex;">
                            <i class="fas fa-plus"></i><span>Add First Project</span>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($projects)): ?>
            <div class="projects-summary">
                <div class="summary-stats">
                    <span class="summary-text" id="summaryText">Showing <strong><?php echo $total; ?></strong> projects</span>
                    <span class="summary-tech">Using <strong><?php echo $tech_count; ?></strong> technologies</span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-professional">
    <div class="container">
        <div class="cta-content-professional">
            <div class="cta-badge">Ready to Collaborate</div>
            <h2 class="cta-title">Let's Build Something Amazing</h2>
            <p class="cta-description">Let's discuss how my expertise can help transform your data challenges into opportunities for growth and innovation.</p>
            <div class="cta-buttons">
                <a href="contact.php" class="btn-cta-professional btn-primary">
                    <span>Start Conversation</span>
                    <i class="fas fa-comments"></i>
                </a>
                <a href="certificates.php" class="btn-cta-professional btn-secondary">
                    <span>View Certificates</span>
                    <i class="fas fa-award"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput   = document.getElementById('projectSearch');
    const techFilter    = document.getElementById('techFilter');
    const statusFilter  = document.getElementById('statusFilter');
    const projectCards  = document.querySelectorAll('.project-card-professional');
    const activeFiltersContainer = document.getElementById('activeFilters');

    let activeFilters = { search: '', technology: '', status: '' };

    function filterProjects() {
        let visible = 0;
        projectCards.forEach(card => {
            const matchesSearch = !activeFilters.search ||
                card.dataset.title.includes(activeFilters.search) ||
                card.dataset.description.includes(activeFilters.search);
            const matchesTech = !activeFilters.technology ||
                card.dataset.technologies.includes(activeFilters.technology);
            const matchesStatus = !activeFilters.status ||
                card.dataset.status === activeFilters.status;

            if (matchesSearch && matchesTech && matchesStatus) {
                card.style.display = '';
                visible++;
                setTimeout(() => { card.style.opacity='1'; card.style.transform='translateY(0)'; }, visible * 50);
            } else {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => card.style.display = 'none', 300);
            }
        });

        // Update filter tags
        const filters = [];
        if (activeFilters.search)     filters.push(`<span class="active-filter">Search: ${activeFilters.search}</span>`);
        if (activeFilters.technology) filters.push(`<span class="active-filter">Tech: ${activeFilters.technology}</span>`);
        if (activeFilters.status)     filters.push(`<span class="active-filter">Status: ${activeFilters.status}</span>`);
        activeFiltersContainer.innerHTML = filters.join('');

        // Update count
        const st = document.getElementById('summaryText');
        if (st) st.innerHTML = `Showing <strong>${visible}</strong> of <strong>${projectCards.length}</strong> projects`;
    }

    searchInput.addEventListener('input',  function () { activeFilters.search = this.value.toLowerCase(); filterProjects(); });
    techFilter.addEventListener('change',  function () { activeFilters.technology = this.value.toLowerCase(); filterProjects(); });
    statusFilter.addEventListener('change',function () { activeFilters.status = this.value.toLowerCase(); filterProjects(); });

    // Smooth scroll
    const scrollBtn = document.getElementById('scrollToProjects');
    if (scrollBtn) {
        scrollBtn.addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('projects-grid').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }
});

function resetFilters() {
    document.getElementById('projectSearch').value = '';
    document.getElementById('techFilter').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('projectSearch').dispatchEvent(new Event('input'));
    document.getElementById('techFilter').dispatchEvent(new Event('change'));
    document.getElementById('statusFilter').dispatchEvent(new Event('change'));
}
</script>

<style>
/* ============================================
   PROJECTS PAGE — consistent with site style
   ============================================ */

/* Hero */
.professional-hero {
    min-height: 80vh;
    display: flex;
    align-items: center;
    position: relative;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    overflow: hidden;
}
.hero-background { position: absolute; inset: 0; z-index: 0; }
.gradient-overlay {
    position: absolute; inset: 0;
    background: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.03) 0%, transparent 50%);
}
.hero-layout-centered {
    display: flex; flex-direction: column; align-items: center; text-align: center;
    gap: 40px; position: relative; z-index: 2; padding: 80px 0 60px;
}
.hero-intro-professional { max-width: 800px; }
.hero-greeting {
    display: block; font-size: 15px; font-weight: 600;
    color: rgba(255,255,255,0.85); margin-bottom: 16px;
    text-transform: uppercase; letter-spacing: 3px;
}
.hero-name { font-size: 56px; font-weight: 700; color: #fff; line-height: 1.1; margin-bottom: 20px; letter-spacing: -1px; }
.role-text { font-size: 22px; font-weight: 400; color: rgba(255,255,255,0.9); }
.hero-description { font-size: 17px; line-height: 1.8; color: rgba(255,255,255,0.75); margin-top: 16px; }

.hero-metrics { display: flex; gap: 24px; flex-wrap: wrap; justify-content: center; }
.metric-card {
    background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);
    border-radius: 16px; padding: 24px 32px; text-align: center;
    backdrop-filter: blur(10px); transition: all 0.3s ease; min-width: 130px;
}
.metric-card:hover { background: rgba(255,255,255,0.16); transform: translateY(-3px); }
.metric-number { display: block; font-size: 32px; font-weight: 700; color: #fff; margin-bottom: 6px; }
.metric-label { font-size: 13px; font-weight: 500; color: rgba(255,255,255,0.75); text-transform: uppercase; letter-spacing: 1px; }

.hero-actions { display: flex; gap: 16px; flex-wrap: wrap; justify-content: center; }
.btn-professional {
    display: inline-flex; align-items: center; gap: 10px; padding: 14px 28px;
    font-size: 15px; font-weight: 600; text-decoration: none;
    border-radius: 12px; transition: all 0.3s ease; border: none; cursor: pointer;
}
.btn-primary { background: #fff; color: #1e3c72; }
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); color: #1e3c72; }
.btn-outline { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,0.35); }
.btn-outline:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.6); color: #fff; transform: translateY(-2px); }

/* Filter Section */
.filter-professional { padding: 40px 0; background: #f8f9fa; border-bottom: 1px solid #e9ecef; }
.filter-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 16px; align-items: center;
}
.filter-group { position: relative; }
.input-wrapper { position: relative; }
.input-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #6c757d; z-index: 2; }
.filter-input {
    width: 100%; padding: 14px 14px 14px 44px;
    border: 2px solid #e9ecef; border-radius: 12px;
    font-size: 15px; transition: all 0.3s ease; background: #fff;
}
.filter-input:focus { outline: none; border-color: #1e3c72; box-shadow: 0 0 0 3px rgba(30,60,114,0.1); }
.filter-select {
    width: 100%; padding: 14px;
    border: 2px solid #e9ecef; border-radius: 12px;
    font-size: 15px; transition: all 0.3s ease;
    background: #fff; cursor: pointer;
}
.filter-select:focus { outline: none; border-color: #1e3c72; box-shadow: 0 0 0 3px rgba(30,60,114,0.1); }
.btn-filter-reset {
    display: flex; align-items: center; gap: 8px;
    padding: 14px 22px; background: #6c757d; color: #fff;
    border: none; border-radius: 12px; font-size: 15px;
    font-weight: 500; cursor: pointer; transition: all 0.3s ease; white-space: nowrap;
}
.btn-filter-reset:hover { background: #5a6268; transform: translateY(-1px); }
.active-filters { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 16px; }
.active-filter {
    padding: 6px 14px; background: #1e3c72; color: #fff;
    border-radius: 20px; font-size: 13px; font-weight: 500;
}

/* Projects List */
.projects-professional { padding: 100px 0; background: #fff; }
.section-header-professional { text-align: center; margin-bottom: 64px; }
.header-badge {
    display: inline-block; padding: 8px 20px;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: #fff; font-size: 13px; font-weight: 600;
    letter-spacing: 1px; text-transform: uppercase;
    border-radius: 50px; margin-bottom: 20px;
}
.header-title { font-size: 44px; font-weight: 700; color: #1e3c72; margin-bottom: 12px; }
.header-subtitle { font-size: 17px; color: #6c757d; max-width: 560px; margin: 0 auto; }

.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 36px; margin-bottom: 60px;
}
.project-card-professional {
    background: #fff; border-radius: 20px; overflow: hidden;
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    border: 1px solid #e9ecef; transition: all 0.3s ease;
}
.project-card-professional:hover { transform: translateY(-8px); box-shadow: 0 20px 60px rgba(0,0,0,0.13); }

.project-image-container { position: relative; height: 240px; overflow: hidden; }
.project-image { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
.project-card-professional:hover .project-image { transform: scale(1.05); }
.image-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(30,60,114,0.1) 0%, transparent 50%);
    opacity: 0; transition: opacity 0.3s ease;
}
.project-card-professional:hover .image-overlay { opacity: 1; }
.project-placeholder {
    width: 100%; height: 100%;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    display: flex; align-items: center; justify-content: center; position: relative;
}
.placeholder-icon { font-size: 48px; color: rgba(255,255,255,0.8); z-index: 2; }
.placeholder-pattern {
    position: absolute; inset: 0;
    background-image:
        radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
}
.project-status { position: absolute; top: 14px; right: 14px; }
.status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
.status-completed { background: #28a745; color: #fff; }
.status-ongoing    { background: #ffc107; color: #212529; }
.status-planned    { background: #17a2b8; color: #fff; }

.project-content { padding: 28px; }
.project-header { margin-bottom: 12px; }
.project-title { font-size: 20px; font-weight: 700; color: #1e3c72; margin-bottom: 6px; line-height: 1.3; }
.project-meta { display: flex; align-items: center; gap: 12px; }
.project-date { display: flex; align-items: center; gap: 6px; color: #6c757d; font-size: 13px; }
.project-description { color: #6c757d; line-height: 1.65; margin-bottom: 20px; font-size: 15px; }
.project-technologies { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
.tech-tag {
    padding: 5px 12px; background: #f8f9fa; border: 1px solid #e9ecef;
    border-radius: 8px; font-size: 12px; font-weight: 500;
    color: #495057; text-transform: uppercase; letter-spacing: 0.5px;
}
.tech-tag.more { background: #1e3c72; color: #fff; border-color: #1e3c72; }
.project-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
.btn-project-primary {
    display: inline-flex; align-items: center; gap: 8px; padding: 11px 20px;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: #fff; text-decoration: none; border-radius: 10px;
    font-size: 14px; font-weight: 600; transition: all 0.3s ease;
}
.btn-project-primary:hover { box-shadow: 0 8px 20px rgba(30,60,114,0.3); transform: translateY(-2px); color: #fff; }
.btn-project-secondary {
    display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px;
    background: #f8f9fa; color: #495057; text-decoration: none;
    border-radius: 8px; font-size: 13px; font-weight: 500;
    border: 1px solid #e9ecef; transition: all 0.3s ease;
}
.btn-project-secondary:hover { background: #e9ecef; color: #1e3c72; transform: translateY(-1px); }

/* Empty State */
.empty-state-professional { text-align: center; padding: 80px 0; }
.empty-icon { font-size: 72px; color: #dee2e6; margin-bottom: 20px; }
.empty-title { font-size: 28px; font-weight: 700; color: #495057; margin-bottom: 12px; }
.empty-description { font-size: 17px; color: #6c757d; max-width: 480px; margin: 0 auto; }

/* Summary */
.projects-summary { text-align: center; padding-top: 40px; border-top: 1px solid #e9ecef; }
.summary-stats { display: flex; justify-content: center; gap: 32px; flex-wrap: wrap; }
.summary-text, .summary-tech { color: #6c757d; font-size: 15px; }

/* CTA */
.cta-professional { padding: 100px 0; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); overflow: hidden; }
.cta-content-professional { text-align: center; max-width: 800px; margin: 0 auto; position: relative; z-index: 2; }
.cta-badge {
    display: inline-block; padding: 8px 20px;
    background: rgba(255,255,255,0.15); backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2); border-radius: 50px;
    color: #fff; font-size: 13px; font-weight: 600;
    letter-spacing: 1px; text-transform: uppercase; margin-bottom: 24px;
}
.cta-title { font-size: 44px; font-weight: 700; color: #fff; margin-bottom: 20px; }
.cta-description { font-size: 17px; line-height: 1.8; color: rgba(255,255,255,0.9); margin-bottom: 44px; }
.cta-buttons { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }
.btn-cta-professional {
    display: inline-flex; align-items: center; gap: 10px; padding: 14px 32px;
    font-size: 15px; font-weight: 600; text-decoration: none;
    border-radius: 12px; transition: all 0.3s ease; cursor: pointer;
}
.btn-cta-professional.btn-primary { background: #fff; color: #1e3c72; border: none; }
.btn-cta-professional.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(255,255,255,0.3); color: #1e3c72; }
.btn-cta-professional.btn-secondary { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,0.3); }
.btn-cta-professional.btn-secondary:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.55); color: #fff; transform: translateY(-2px); }

/* Responsive */
@media (max-width: 992px) {
    .filter-row { grid-template-columns: 1fr 1fr; }
    .projects-grid { grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px; }
    .hero-name, .header-title, .cta-title { font-size: 40px; }
}
@media (max-width: 768px) {
    .filter-row { grid-template-columns: 1fr; }
    .hero-name, .header-title, .cta-title { font-size: 30px; }
    .hero-metrics { flex-direction: column; align-items: center; gap: 16px; }
    .hero-actions { justify-content: center; }
    .projects-grid { grid-template-columns: 1fr; gap: 20px; }
    .hero-layout-centered { padding: 60px 0 40px; gap: 28px; }
}
</style>

<?php
$conn->close();
include 'includes/footer.php';
?>
