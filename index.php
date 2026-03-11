<?php
$page_title = 'Home - Database & Data Analysis Portfolio';
include 'includes/header.php';
include 'includes/db.php';

// Get profile image from about_section
$profile_image = null;
$about_result = $conn->query("SELECT profile_image FROM about_section LIMIT 1");
if ($about_result && $about_result->num_rows > 0) {
    $about_row = $about_result->fetch_assoc();
    $profile_image = $about_row['profile_image'];
}

// Get latest 3 projects for the featured section
$featured_sql = "SELECT * FROM projects ORDER BY created_at DESC LIMIT 3";
$featured_result = $conn->query($featured_sql);
$featured_projects = [];
if ($featured_result && $featured_result->num_rows > 0) {
    while ($row = $featured_result->fetch_assoc()) {
        $featured_projects[] = $row;
    }
}
?>

<!-- Hero Section -->
<section class="home-hero">
    <div class="home-hero-bg">
        <div class="home-hero-overlay"></div>
    </div>
    <div class="container">
        <div class="home-hero-layout">
            <!-- Left: Text Content -->
            <div class="home-hero-left">
                <span class="home-hero-tag">Database & Data Analysis Expert</span>
                <h1 class="home-hero-title">Turning Data Into <span class="home-hero-highlight">Actionable Insights</span></h1>
                <p class="home-hero-desc">Specializing in advanced database design, SQL optimization, ETL pipelines, and comprehensive data analytics solutions that drive real business value.</p>
                <div class="home-hero-actions">
                    <a href="projects.php" class="home-btn home-btn-primary">
                        <span>View Projects</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="contact.php" class="home-btn home-btn-outline">
                        <span>Get In Touch</span>
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>

            <!-- Right: Profile Image -->
            <div class="home-hero-right">
                <div class="home-profile-card">
                    <?php if ($profile_image && file_exists("assets/images/" . $profile_image)): ?>
                        <img src="assets/images/<?php echo htmlspecialchars($profile_image); ?>" alt="Profile Photo" class="home-profile-img">
                    <?php else: ?>
                        <div class="home-profile-placeholder">
                            <div class="home-placeholder-inner">
                                <i class="fas fa-user home-placeholder-icon"></i>
                                <span class="home-placeholder-text">Profile Photo</span>
                                <span class="home-placeholder-sub">Upload via Admin Panel</span>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="home-profile-badge">
                        <i class="fas fa-database"></i>
                        <span>Data Expert</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Overview Section -->
<section class="home-skills-section">
    <div class="container">
        <div class="home-section-header">
            <span class="home-section-tag">What I Work With</span>
            <h2 class="home-section-title">Core Technical Skills</h2>
            <p class="home-section-subtitle">Technologies and tools I use to deliver data-driven solutions</p>
        </div>

        <div class="home-skills-grid">
            <div class="home-skill-card">
                <div class="home-skill-icon">
                    <i class="fas fa-database"></i>
                </div>
                <h4 class="home-skill-name">Database Systems</h4>
                <p class="home-skill-desc">MySQL, SQL Server, PostgreSQL, Oracle</p>
            </div>
            <div class="home-skill-card">
                <div class="home-skill-icon">
                    <i class="fas fa-code"></i>
                </div>
                <h4 class="home-skill-name">Programming</h4>
                <p class="home-skill-desc">SQL, Python, PHP, JavaScript</p>
            </div>
            <div class="home-skill-card">
                <div class="home-skill-icon">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <h4 class="home-skill-name">Business Intelligence</h4>
                <p class="home-skill-desc">Power BI, Tableau, Excel Advanced</p>
            </div>
            <div class="home-skill-card">
                <div class="home-skill-icon">
                    <i class="fas fa-cloud"></i>
                </div>
                <h4 class="home-skill-name">Cloud & ETL</h4>
                <p class="home-skill-desc">SSIS, Azure Data Factory, AWS</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="home-stats-section">
    <div class="container">
        <div class="home-stats-grid">
            <div class="home-stat-item">
                <div class="home-stat-number">50+</div>
                <div class="home-stat-label">Projects Completed</div>
            </div>
            <div class="home-stat-divider"></div>
            <div class="home-stat-item">
                <div class="home-stat-number">10+</div>
                <div class="home-stat-label">Years Experience</div>
            </div>
            <div class="home-stat-divider"></div>
            <div class="home-stat-item">
                <div class="home-stat-number">100%</div>
                <div class="home-stat-label">Client Satisfaction</div>
            </div>
            <div class="home-stat-divider"></div>
            <div class="home-stat-item">
                <div class="home-stat-number">24/7</div>
                <div class="home-stat-label">Support Available</div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURED PROJECTS SECTION ===== -->
<section class="home-projects-section">
    <div class="container">
        <div class="home-section-header">
            <span class="home-section-tag">Portfolio Highlights</span>
            <h2 class="home-section-title">Featured Projects</h2>
            <p class="home-section-subtitle">A selection of my most impactful data-driven solutions</p>
        </div>

        <?php if (!empty($featured_projects)): ?>
        <div class="home-projects-grid">
            <?php foreach ($featured_projects as $fp): ?>
            <div class="home-project-card">
                <div class="home-project-image">
                    <?php if (!empty($fp['thumbnail'])): ?>
                        <img src="uploads/thumbnails/<?php echo htmlspecialchars($fp['thumbnail']); ?>"
                             alt="<?php echo htmlspecialchars($fp['title']); ?>"
                             class="home-project-img">
                    <?php else: ?>
                        <div class="home-project-placeholder">
                            <i class="fas fa-database home-project-placeholder-icon"></i>
                        </div>
                    <?php endif; ?>
                    <span class="home-project-status status-<?php echo htmlspecialchars($fp['status'] ?? 'completed'); ?>">
                        <?php echo ucfirst($fp['status'] ?? 'Completed'); ?>
                    </span>
                </div>
                <div class="home-project-body">
                    <div class="home-project-techs">
                        <?php
                        $techs = array_slice(explode(',', $fp['technologies']), 0, 3);
                        foreach ($techs as $t): ?>
                            <span class="home-tech-pill"><?php echo trim(htmlspecialchars($t)); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <h3 class="home-project-title"><?php echo htmlspecialchars($fp['title']); ?></h3>
                    <p class="home-project-desc"><?php echo htmlspecialchars($fp['short_description']); ?></p>
                    <a href="project-details.php?id=<?php echo $fp['id']; ?>" class="home-project-link">
                        <span>View Details</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="home-projects-empty">
            <i class="fas fa-folder-open"></i>
            <p>Projects coming soon. Check back later!</p>
        </div>
        <?php endif; ?>

        <div class="home-projects-cta">
            <a href="projects.php" class="home-btn home-btn-primary">
                <span>View All Projects</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<style>
/* ===== HOME HERO ===== */
.home-hero {
    position: relative;
    min-height: 90vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 60%, #1a6bc7 100%);
}

.home-hero-bg {
    position: absolute;
    inset: 0;
    z-index: 0;
}

.home-hero-overlay {
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 10% 30%, rgba(255,255,255,0.06) 0%, transparent 55%),
        radial-gradient(circle at 90% 70%, rgba(255,255,255,0.04) 0%, transparent 50%);
}

.home-hero-layout {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 64px;
    padding: 80px 0;
}

/* Left */
.home-hero-left {
    max-width: 580px;
}

.home-hero-tag {
    display: inline-block;
    padding: 8px 20px;
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 50px;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 28px;
    backdrop-filter: blur(8px);
}

.home-hero-title {
    font-size: 56px;
    font-weight: 800;
    color: #fff;
    line-height: 1.1;
    margin-bottom: 24px;
    letter-spacing: -1.5px;
}

.home-hero-highlight {
    background: linear-gradient(90deg, #7ec8e3, #a8edea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.home-hero-desc {
    font-size: 18px;
    line-height: 1.8;
    color: rgba(255,255,255,0.82);
    margin-bottom: 40px;
}

.home-hero-actions {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.home-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 32px;
    font-size: 15px;
    font-weight: 600;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
}

.home-btn-primary {
    background: #fff;
    color: #1e3c72;
    border: 2px solid #fff;
}

.home-btn-primary:hover {
    background: rgba(255,255,255,0.9);
    color: #1e3c72;
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.2);
}

.home-btn-outline {
    background: transparent;
    color: #fff;
    border: 2px solid rgba(255,255,255,0.4);
}

.home-btn-outline:hover {
    background: rgba(255,255,255,0.1);
    border-color: rgba(255,255,255,0.7);
    color: #fff;
    transform: translateY(-2px);
}

/* Right: Profile Card */
.home-hero-right {
    display: flex;
    justify-content: center;
    align-items: center;
}

.home-profile-card {
    position: relative;
    width: 380px;
    height: 420px;
    border-radius: 28px;
    overflow: visible;
    background: rgba(255,255,255,0.08);
    border: 2px solid rgba(255,255,255,0.18);
    backdrop-filter: blur(12px);
    box-shadow: 0 40px 80px rgba(0,0,0,0.3);
}

.home-profile-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 26px;
    display: block;
}

.home-profile-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 26px;
    background: linear-gradient(145deg, rgba(255,255,255,0.12) 0%, rgba(255,255,255,0.05) 100%);
}

.home-placeholder-inner {
    text-align: center;
    padding: 20px;
}

.home-placeholder-icon {
    font-size: 72px;
    color: rgba(255,255,255,0.5);
    display: block;
    margin-bottom: 20px;
}

.home-placeholder-text {
    display: block;
    font-size: 20px;
    font-weight: 600;
    color: rgba(255,255,255,0.8);
    margin-bottom: 8px;
}

.home-placeholder-sub {
    display: block;
    font-size: 13px;
    color: rgba(255,255,255,0.45);
    letter-spacing: 0.5px;
}

.home-profile-badge {
    position: absolute;
    bottom: -16px;
    left: 50%;
    transform: translateX(-50%);
    background: #fff;
    color: #1e3c72;
    padding: 10px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    white-space: nowrap;
}

/* ===== SKILLS SECTION ===== */
.home-skills-section {
    padding: 100px 0;
    background: #f8f9fb;
}

.home-section-header {
    text-align: center;
    margin-bottom: 64px;
}

.home-section-tag {
    display: inline-block;
    padding: 6px 18px;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    border-radius: 50px;
    margin-bottom: 18px;
}

.home-section-title {
    font-size: 42px;
    font-weight: 700;
    color: #1e3c72;
    margin-bottom: 14px;
    letter-spacing: -0.5px;
}

.home-section-subtitle {
    font-size: 17px;
    color: #6c757d;
    max-width: 500px;
    margin: 0 auto;
}

.home-skills-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 28px;
}

.home-skill-card {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 20px;
    padding: 36px 28px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}

.home-skill-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(30,60,114,0.12);
    border-color: #c5d4ef;
}

.home-skill-icon {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 26px;
    color: #fff;
}

.home-skill-name {
    font-size: 17px;
    font-weight: 700;
    color: #1e3c72;
    margin-bottom: 10px;
}

.home-skill-desc {
    font-size: 14px;
    color: #6c757d;
    line-height: 1.6;
    margin: 0;
}

/* ===== STATS SECTION ===== */
.home-stats-section {
    padding: 72px 0;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
}

.home-stats-grid {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
}

.home-stat-item {
    flex: 1;
    text-align: center;
    padding: 16px 24px;
}

.home-stat-divider {
    width: 1px;
    height: 60px;
    background: rgba(255,255,255,0.2);
    flex-shrink: 0;
}

.home-stat-number {
    font-size: 48px;
    font-weight: 800;
    color: #fff;
    line-height: 1;
    margin-bottom: 10px;
    letter-spacing: -1px;
}

.home-stat-label {
    font-size: 14px;
    color: rgba(255,255,255,0.75);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* ===== FEATURED PROJECTS SECTION ===== */
.home-projects-section {
    padding: 100px 0;
    background: #fff;
}

.home-projects-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 32px;
    margin-bottom: 56px;
}

.home-project-card {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 6px 24px rgba(0,0,0,0.07);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.home-project-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(30,60,114,0.14);
    border-color: #c5d4ef;
}

/* Project image area */
.home-project-image {
    position: relative;
    height: 210px;
    overflow: hidden;
}

.home-project-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.35s ease;
    display: block;
}

.home-project-card:hover .home-project-img {
    transform: scale(1.06);
}

/* Placeholder for cards without a thumbnail */
.home-project-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 60%, #3a6bc5 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.home-project-placeholder::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 20% 40%, rgba(255,255,255,0.12) 0%, transparent 55%),
        radial-gradient(circle at 80% 70%, rgba(255,255,255,0.07) 0%, transparent 50%);
}

.home-project-placeholder-icon {
    font-size: 52px;
    color: rgba(255,255,255,0.7);
    position: relative;
    z-index: 1;
}

/* Status badge */
.home-project-status {
    position: absolute;
    top: 14px;
    right: 14px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-completed { background: #28a745; color: #fff; }
.status-ongoing   { background: #ffc107; color: #212529; }
.status-planned   { background: #17a2b8; color: #fff; }

/* Card body */
.home-project-body {
    padding: 24px 24px 28px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.home-project-techs {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 14px;
}

.home-tech-pill {
    padding: 4px 12px;
    background: #eef1f8;
    color: #2a5298;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.home-project-title {
    font-size: 18px;
    font-weight: 700;
    color: #1e3c72;
    margin-bottom: 10px;
    line-height: 1.35;
}

.home-project-desc {
    font-size: 14px;
    color: #6c757d;
    line-height: 1.7;
    flex: 1;
    margin-bottom: 20px;
}

.home-project-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #1e3c72;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    margin-top: auto;
    transition: gap 0.2s ease;
}

.home-project-link:hover {
    gap: 12px;
    color: #2a5298;
}

/* Empty state */
.home-projects-empty {
    text-align: center;
    padding: 60px 20px;
    color: #adb5bd;
}

.home-projects-empty i {
    font-size: 56px;
    display: block;
    margin-bottom: 16px;
}

.home-projects-empty p {
    font-size: 17px;
}

/* CTA */
.home-projects-cta {
    text-align: center;
    padding-top: 16px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 992px) {
    .home-hero-layout {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 48px;
    }
    .home-hero-left { max-width: 100%; }
    .home-hero-title { font-size: 42px; }
    .home-hero-actions { justify-content: center; }
    .home-skills-grid { grid-template-columns: repeat(2, 1fr); }
    .home-profile-card { width: 300px; height: 340px; }
    .home-projects-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 576px) {
    .home-hero-title { font-size: 32px; }
    .home-skills-grid { grid-template-columns: 1fr; }
    .home-stats-grid { flex-direction: column; gap: 16px; }
    .home-stat-divider { width: 60px; height: 1px; }
    .home-projects-grid { grid-template-columns: 1fr; }
}
</style>

<?php
$conn->close();
include 'includes/footer.php';
?>
