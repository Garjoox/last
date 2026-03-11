<?php
$page_title = 'About Me - Modern Portfolio';
include 'includes/header.php';
include 'includes/db.php';

// Get about section data from database
$about_data = null;
$result = $conn->query("SELECT * FROM about_section LIMIT 1");
if ($result && $result->num_rows > 0) {
    $about_data = $result->fetch_assoc();
}

// Get skills data from database
$skills = [];
$result = $conn->query("SELECT * FROM skills ORDER BY display_order, skill_name");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $skills[] = $row;
    }
}

// Use default values if no data exists
$title = $about_data ? $about_data['title'] : 'About Me';
$subtitle = $about_data ? $about_data['subtitle'] : 'Passionate database professional transforming data into insights';
$description = $about_data ? $about_data['description'] : 'With over 10 years of experience in database architecture and data analysis, I specialize in creating robust, scalable solutions that drive business growth and innovation.';
$experience_years = $about_data ? $about_data['experience_years'] : 10;
$profile_image = $about_data && $about_data['profile_image'] ? $about_data['profile_image'] : 'ahmed-mahamud.jpg';
?>

<!-- Professional Hero Section -->
<section class="professional-hero">
    <div class="hero-background">
        <div class="gradient-overlay"></div>
    </div>
    <div class="container">
        <div class="hero-layout">
            <div class="hero-left">
                <div class="hero-intro">
                    <span class="hero-greeting">Hello, I'm</span>
                    <h1 class="hero-name"><?php echo htmlspecialchars($title); ?></h1>
                    <div class="hero-role">
                        <span class="role-text"><?php echo htmlspecialchars($subtitle); ?></span>
                    </div>
                    <p class="hero-description"><?php echo htmlspecialchars($description); ?></p>
                </div>
                
                <div class="hero-metrics">
                    <div class="metric-card">
                        <div class="metric-number"><?php echo $experience_years; ?>+</div>
                        <div class="metric-label">Years Experience</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-number">100+</div>
                        <div class="metric-label">Projects Delivered</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-number">98%</div>
                        <div class="metric-label">Client Satisfaction</div>
                    </div>
                </div>
                
                <div class="hero-actions">
                    <a href="projects.php" class="btn-professional btn-primary">
                        <span>View My Work</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="contact.php" class="btn-professional btn-outline">
                        <span>Get In Touch</span>
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
            
            <div class="hero-right">
                <div class="profile-professional">
                    <div class="profile-container">
                        <div class="profile-image-wrapper">
                            <img src="assets/images/<?php echo htmlspecialchars($profile_image); ?>" alt="Profile" class="profile-img">
                            <div class="profile-overlay"></div>
                        </div>
                        <div class="profile-frame">
                            <div class="frame-corner corner-tl"></div>
                            <div class="frame-corner corner-tr"></div>
                            <div class="frame-corner corner-bl"></div>
                            <div class="frame-corner corner-br"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Expertise Section -->
<section class="expertise-professional">
    <div class="container">
        <div class="section-header-professional">
            <div class="header-badge">Technical Expertise</div>
            <h2 class="header-title">Skills & Competencies</h2>
            <p class="header-subtitle">Professional capabilities that drive exceptional results</p>
        </div>
        
        <div class="skills-showcase">
            <div class="skills-categories">
                <div class="category-tab active" data-category="all">
                    <span>All Skills</span>
                </div>
                <div class="category-tab" data-category="database">
                    <span>Database</span>
                </div>
                <div class="category-tab" data-category="analytics">
                    <span>Analytics</span>
                </div>
                <div class="category-tab" data-category="development">
                    <span>Development</span>
                </div>
            </div>
            
            <div class="skills-grid-professional">
                <?php if (!empty($skills)): ?>
                    <?php foreach ($skills as $skill): ?>
                        <div class="skill-professional" data-category="<?php echo strtolower($skill['skill_category']); ?>">
                            <div class="skill-header-professional">
                                <div class="skill-icon">
                                    <i class="fas fa-<?php echo getSkillIcon($skill['skill_name']); ?>"></i>
                                </div>
                                <div class="skill-info">
                                    <h4 class="skill-name"><?php echo htmlspecialchars($skill['skill_name']); ?></h4>
                                    <span class="skill-category-tag"><?php echo htmlspecialchars($skill['skill_category']); ?></span>
                                </div>
                                <div class="skill-percentage"><?php echo $skill['skill_level']; ?>%</div>
                            </div>
                            <div class="skill-progress-professional">
                                <div class="progress-track">
                                    <div class="progress-fill" style="width: <?php echo $skill['skill_level']; ?>%"></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default skills -->
                    <div class="skill-professional" data-category="database">
                        <div class="skill-header-professional">
                            <div class="skill-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <div class="skill-info">
                                <h4 class="skill-name">Database Design</h4>
                                <span class="skill-category-tag">Database</span>
                            </div>
                            <div class="skill-percentage">95%</div>
                        </div>
                        <div class="skill-progress-professional">
                            <div class="progress-track">
                                <div class="progress-fill" style="width: 95%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="skill-professional" data-category="database">
                        <div class="skill-header-professional">
                            <div class="skill-icon">
                                <i class="fas fa-sql"></i>
                            </div>
                            <div class="skill-info">
                                <h4 class="skill-name">SQL Development</h4>
                                <span class="skill-category-tag">Database</span>
                            </div>
                            <div class="skill-percentage">90%</div>
                        </div>
                        <div class="skill-progress-professional">
                            <div class="progress-track">
                                <div class="progress-fill" style="width: 90%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="skill-professional" data-category="analytics">
                        <div class="skill-header-professional">
                            <div class="skill-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="skill-info">
                                <h4 class="skill-name">Data Analysis</h4>
                                <span class="skill-category-tag">Analytics</span>
                            </div>
                            <div class="skill-percentage">85%</div>
                        </div>
                        <div class="skill-progress-professional">
                            <div class="progress-track">
                                <div class="progress-fill" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="skill-professional" data-category="development">
                        <div class="skill-header-professional">
                            <div class="skill-icon">
                                <i class="fas fa-code"></i>
                            </div>
                            <div class="skill-info">
                                <h4 class="skill-name">Backend Development</h4>
                                <span class="skill-category-tag">Development</span>
                            </div>
                            <div class="skill-percentage">88%</div>
                        </div>
                        <div class="skill-progress-professional">
                            <div class="progress-track">
                                <div class="progress-fill" style="width: 88%"></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-professional">
    <div class="container">
        <div class="cta-content-professional">
            <div class="cta-badge">Ready to Collaborate</div>
            <h2 class="cta-title">Let's Build Something Amazing Together</h2>
            <p class="cta-description">Have a project in mind? I'm here to help transform your data challenges into opportunities for growth and innovation.</p>
            <div class="cta-buttons">
                <a href="contact.php" class="btn-cta-professional btn-primary">
                    <span>Start Conversation</span>
                    <i class="fas fa-paper-plane"></i>
                </a>
                <a href="projects.php" class="btn-cta-professional btn-secondary">
                    <span>View Portfolio</span>
                    <i class="fas fa-briefcase"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<?php
// Helper function to get skill icons
function getSkillIcon($skillName) {
    $icons = [
        'Database Design' => 'database',
        'SQL Development' => 'sql',
        'Data Analysis' => 'chart-line',
        'Performance Optimization' => 'tachometer-alt',
        'ETL Processes' => 'exchange-alt',
        'Data Warehousing' => 'warehouse',
        'Backend Development' => 'code',
        'Cloud Database' => 'cloud',
        'Business Intelligence' => 'brain',
        'Data Security' => 'shield-alt'
    ];
    
    return $icons[$skillName] ?? 'star';
}
?>

<script>
// Category filtering
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.category-tab');
    const skills = document.querySelectorAll('.skill-modern');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const category = this.dataset.category;
            
            // Update active tab
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Filter skills
            skills.forEach(skill => {
                if (category === 'all' || skill.dataset.category === category) {
                    skill.style.display = 'block';
                    setTimeout(() => skill.style.opacity = '1', 10);
                } else {
                    skill.style.opacity = '0';
                    setTimeout(() => skill.style.display = 'none', 300);
                }
            });
        });
    });
});
</script>

<style>
/* Professional Hero Section */
.professional-hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -2;
}

.gradient-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.03) 0%, transparent 50%);
    z-index: -1;
}

.hero-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: center;
    position: relative;
    z-index: 2;
}

.hero-left {
    max-width: 600px;
}

.hero-intro {
    margin-bottom: 48px;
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
    font-size: 64px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.1;
    margin-bottom: 24px;
    letter-spacing: -1px;
}

.hero-role {
    margin-bottom: 24px;
}

.role-text {
    font-size: 24px;
    font-weight: 400;
    color: rgba(255, 255, 255, 0.9);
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
    margin-bottom: 48px;
}

.metric-card {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    padding: 24px;
    text-align: center;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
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

/* Profile Professional */
.hero-right {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    height: 600px;
    padding-top: 4px;
}

.profile-professional {
    position: relative;
}

.profile-container {
    position: relative;
    width: 400px;
    height: 400px;
}

.profile-image-wrapper {
    position: relative;
    width: 100%;
    height: 100%;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 40px 80px rgba(0, 0, 0, 0.3);
}

.profile-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
}

.profile-frame {
    position: absolute;
    top: -10px;
    left: -10px;
    right: -10px;
    bottom: -10px;
    pointer-events: none;
}

.frame-corner {
    position: absolute;
    width: 40px;
    height: 40px;
    border: 3px solid #ffffff;
}

.corner-tl { top: 0; left: 0; border-right: none; border-bottom: none; }
.corner-tr { top: 0; right: 0; border-left: none; border-bottom: none; }
.corner-bl { bottom: 0; left: 0; border-right: none; border-top: none; }
.corner-br { bottom: 0; right: 0; border-left: none; border-top: none; }

/* Expertise Section */
.expertise-professional {
    padding: 120px 0;
    background: #f8f9fa;
}

.section-header-professional {
    text-align: center;
    margin-bottom: 80px;
}

.header-badge {
    display: inline-block;
    padding: 8px 20px;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    border-radius: 50px;
    margin-bottom: 24px;
}

.header-title {
    font-size: 48px;
    font-weight: 700;
    color: #1e3c72;
    margin-bottom: 16px;
}

.header-subtitle {
    font-size: 18px;
    color: #6c757d;
    max-width: 600px;
    margin: 0 auto;
}

.skills-categories {
    display: flex;
    justify-content: center;
    gap: 16px;
    margin-bottom: 48px;
    flex-wrap: wrap;
}

.category-tab {
    padding: 12px 24px;
    background: #ffffff;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    color: #6c757d;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.category-tab:hover,
.category-tab.active {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    border-color: #1e3c72;
    color: #ffffff;
}

.skills-grid-professional {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 24px;
}

.skill-professional {
    background: #ffffff;
    border: 1px solid #e9ecef;
    border-radius: 16px;
    padding: 32px;
    transition: all 0.3s ease;
    opacity: 1;
}

.skill-professional:hover {
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.skill-header-professional {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
}

.skill-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 20px;
}

.skill-info {
    flex: 1;
}

.skill-name {
    font-size: 18px;
    font-weight: 600;
    color: #1e3c72;
    margin-bottom: 4px;
}

.skill-category-tag {
    font-size: 12px;
    color: #2a5298;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.skill-percentage {
    font-size: 20px;
    font-weight: 700;
    color: #2a5298;
}

.skill-progress-professional {
    margin-top: 16px;
}

.progress-track {
    height: 6px;
    background: #e9ecef;
    border-radius: 3px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #1e3c72 0%, #2a5298 100%);
    border-radius: 3px;
    transition: width 1s ease;
}

/* CTA Section */
.cta-professional {
    padding: 120px 0;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    position: relative;
    overflow: hidden;
}

.cta-content-professional {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

.cta-badge {
    display: inline-block;
    padding: 8px 20px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 24px;
}

.cta-title {
    font-size: 48px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 24px;
}

.cta-description {
    font-size: 18px;
    line-height: 1.8;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 48px;
}

.cta-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-cta-professional {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 16px 32px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    border-radius: 12px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-primary {
    background: #ffffff;
    color: #1e3c72;
    border: none;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255, 255, 255, 0.3);
    color: #1e3c72;
}

.btn-secondary {
    background: transparent;
    color: #ffffff;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.5);
    color: #ffffff;
    transform: translateY(-2px);
}

/* Responsive Design */
@media (max-width: 992px) {
    .hero-layout {
        grid-template-columns: 1fr;
        gap: 60px;
        text-align: center;
    }
    
    .hero-name {
        font-size: 48px;
    }
    
    .hero-right {
        height: 400px;
    }
    
    .profile-container {
        width: 300px;
        height: 300px;
    }
    
    .header-title,
    .values-title,
    .journey-title,
    .cta-title {
        font-size: 36px;
    }
}

@media (max-width: 768px) {
    .hero-name {
        font-size: 36px;
    }
    
    .hero-metrics {
        flex-direction: column;
        gap: 16px;
    }
    
    .hero-actions {
        justify-content: center;
    }
    
    .profile-container {
        width: 250px;
        height: 250px;
    }
    
    .skills-grid-professional {
        grid-template-columns: 1fr;
    }
    
    .header-title,
    .cta-title {
        font-size: 28px;
    }
}
</style>

<?php include 'includes/footer.php'; ?>


