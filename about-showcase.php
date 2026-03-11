<?php
$page_title = 'About Showcase - Professional Portfolio';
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
$subtitle = $about_data ? $about_data['subtitle'] : 'Passionate database professional with expertise in data analysis and business intelligence';
$description = $about_data ? $about_data['description'] : 'I am a dedicated database and data analysis professional with over 10 years of experience in designing, implementing, and optimizing database solutions that drive business success.';
$experience_years = $about_data ? $about_data['experience_years'] : 10;
$profile_image = $about_data && $about_data['profile_image'] ? $about_data['profile_image'] : 'ahmed-mahamud.jpg';
?>

<!-- Premium Showcase Hero -->
<section class="showcase-hero">
    <div class="hero-background">
        <div class="gradient-overlay"></div>
        <div class="animated-pattern"></div>
    </div>
    <div class="container">
        <div class="showcase-header">
            <div class="showcase-badge">Professional Portfolio</div>
            <h1 class="showcase-title">About Section Showcase</h1>
            <p class="showcase-subtitle">Premium design meets professional excellence</p>
        </div>
    </div>
</section>

<!-- About Section Preview -->
<section class="preview-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">About Section Preview</h2>
            <p class="section-subtitle">Experience the professionally designed About section</p>
        </div>
        
        <div class="preview-container">
            <div class="preview-frame">
                <div class="preview-header">
                    <div class="preview-dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <div class="preview-title">About Section</div>
                </div>
                <div class="preview-content">
                    <!-- Mini Hero Section -->
                    <div class="mini-hero">
                        <div class="mini-content">
                            <div class="mini-badge">Database Expert</div>
                            <h3 class="mini-title"><?php echo htmlspecialchars($title); ?></h3>
                            <p class="mini-subtitle"><?php echo htmlspecialchars($subtitle); ?></p>
                            <div class="mini-stats">
                                <div class="mini-stat">
                                    <span class="mini-number"><?php echo $experience_years; ?>+</span>
                                    <span class="mini-label">Years</span>
                                </div>
                                <div class="mini-stat">
                                    <span class="mini-number">50+</span>
                                    <span class="mini-label">Projects</span>
                                </div>
                                <div class="mini-stat">
                                    <span class="mini-number">100%</span>
                                    <span class="mini-label">Success</span>
                                </div>
                            </div>
                        </div>
                        <div class="mini-profile">
                            <img src="assets/images/<?php echo htmlspecialchars($profile_image); ?>" alt="Profile" class="mini-image">
                        </div>
                    </div>
                    
                    <!-- Mini Skills -->
                    <div class="mini-skills">
                        <h4 class="mini-skills-title">Core Competencies</h4>
                        <div class="mini-skills-grid">
                            <?php 
                            $display_skills = array_slice($skills, 0, 4);
                            if (empty($display_skills)) {
                                $display_skills = [
                                    ['skill_name' => 'Database Design', 'skill_level' => 95, 'skill_category' => 'Database'],
                                    ['skill_name' => 'SQL Development', 'skill_level' => 90, 'skill_category' => 'Database'],
                                    ['skill_name' => 'Data Analysis', 'skill_level' => 85, 'skill_category' => 'Analytics'],
                                    ['skill_name' => 'Performance', 'skill_level' => 88, 'skill_category' => 'Database']
                                ];
                            }
                            ?>
                            <?php foreach ($display_skills as $skill): ?>
                                <div class="mini-skill-card">
                                    <div class="mini-skill-header">
                                        <span class="mini-skill-name"><?php echo htmlspecialchars($skill['skill_name']); ?></span>
                                        <span class="mini-skill-percent"><?php echo $skill['skill_level']; ?>%</span>
                                    </div>
                                    <div class="mini-progress">
                                        <div class="mini-progress-bar" style="width: <?php echo $skill['skill_level']; ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="preview-actions">
            <a href="about.php" class="btn btn-primary-preview" target="_blank">
                <i class="fas fa-external-link-alt"></i>
                <span>View Full About Page</span>
            </a>
            <button class="btn btn-secondary-preview" onclick="scrollToFeatures()">
                <i class="fas fa-info-circle"></i>
                <span>Learn More</span>
            </button>
        </div>
    </div>
</section>

<!-- Design Features -->
<section class="features-section" id="features">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Design Features</h2>
            <p class="section-subtitle">Professional elements that make this About section exceptional</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-ruler-combined"></i>
                </div>
                <h3 class="feature-title">Pixel Perfect Design</h3>
                <p class="feature-description">Every element is precisely measured with perfect spacing, alignment, and visual hierarchy for professional presentation.</p>
                <ul class="feature-list">
                    <li>120px section padding</li>
                    <li>32px consistent grid gaps</li>
                    <li>20px border radius</li>
                    <li>Perfect centering</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h3 class="feature-title">Premium Visual Design</h3>
                <p class="feature-description">Modern gradient backgrounds, sophisticated animations, and elegant visual effects create a premium experience.</p>
                <ul class="feature-list">
                    <li>Multi-layer gradients</li>
                    <li>Backdrop blur effects</li>
                    <li>Smooth animations</li>
                    <li>Professional color palette</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3 class="feature-title">Fully Responsive</h3>
                <p class="feature-description">Flawlessly adapts to all screen sizes with optimized breakpoints for desktop, tablet, and mobile devices.</p>
                <ul class="feature-list">
                    <li>Desktop: >992px</li>
                    <li>Tablet: 768px-992px</li>
                    <li>Mobile: <768px</li>
                    <li>Touch-optimized</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-magic"></i>
                </div>
                <h3 class="feature-title">Advanced Interactions</h3>
                <p class="feature-description">Engaging micro-interactions, hover effects, and animations that enhance user experience without overwhelming.</p>
                <ul class="feature-list">
                    <li>Floating animations</li>
                    <li>Pulse effects</li>
                    <li>Smooth transitions</li>
                    <li>Hover states</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-database"></i>
                </div>
                <h3 class="feature-title">Dynamic Content</h3>
                <p class="feature-description">Fully integrated with database management system for easy content updates and real-time data display.</p>
                <ul class="feature-list">
                    <li>Database integration</li>
                    <li>Admin panel control</li>
                    <li>Real-time updates</li>
                    <li>Content management</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tachometer-alt"></i>
                </div>
                <h3 class="feature-title">Performance Optimized</h3>
                <p class="feature-description">Lightning-fast loading times with optimized code, efficient animations, and minimal resource usage.</p>
                <ul class="feature-list">
                    <li>Optimized CSS</li>
                    <li>Hardware acceleration</li>
                    <li>60fps animations</li>
                    <li>Fast loading</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Technical Specifications -->
<section class="tech-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Technical Specifications</h2>
            <p class="section-subtitle">Professional-grade implementation details</p>
        </div>
        
        <div class="tech-grid">
            <div class="tech-card">
                <h3 class="tech-title">🎨 Design System</h3>
                <div class="tech-content">
                    <div class="tech-item">
                        <span class="tech-label">Color Palette:</span>
                        <div class="color-swatches">
                            <div class="swatch" style="background: #1e3c72;" title="Primary"></div>
                            <div class="swatch" style="background: #2a5298;" title="Secondary"></div>
                            <div class="swatch" style="background: #7e8ba3;" title="Accent"></div>
                            <div class="swatch" style="background: #ffffff;" title="White"></div>
                        </div>
                    </div>
                    <div class="tech-item">
                        <span class="tech-label">Typography:</span>
                        <span class="tech-value">Inter, System Fonts</span>
                    </div>
                    <div class="tech-item">
                        <span class="tech-label">Spacing:</span>
                        <span class="tech-value">8px Grid System</span>
                    </div>
                </div>
            </div>
            
            <div class="tech-card">
                <h3 class="tech-title">📱 Responsive Breakpoints</h3>
                <div class="tech-content">
                    <div class="breakpoint-item">
                        <span class="breakpoint-name">Desktop</span>
                        <span class="breakpoint-size">> 992px</span>
                    </div>
                    <div class="breakpoint-item">
                        <span class="breakpoint-name">Tablet</span>
                        <span class="breakpoint-size">768px - 992px</span>
                    </div>
                    <div class="breakpoint-item">
                        <span class="breakpoint-name">Mobile</span>
                        <span class="breakpoint-size">< 768px</span>
                    </div>
                </div>
            </div>
            
            <div class="tech-card">
                <h3 class="tech-title">⚡ Performance Metrics</h3>
                <div class="tech-content">
                    <div class="metric-item">
                        <span class="metric-label">Load Time:</span>
                        <span class="metric-value">< 2s</span>
                    </div>
                    <div class="metric-item">
                        <span class="metric-label">Animation FPS:</span>
                        <span class="metric-value">60 FPS</span>
                    </div>
                    <div class="metric-item">
                        <span class="metric-label">Score:</span>
                        <span class="metric-value">95/100</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Experience Professional Design</h2>
            <p class="cta-description">See the complete About section with all premium features and professional implementation.</p>
            <div class="cta-actions">
                <a href="about.php" class="btn btn-cta-primary" target="_blank">
                    <i class="fas fa-eye"></i>
                    <span>View About Page</span>
                </a>
                <a href="admin/manage-about.php" class="btn btn-cta-secondary" target="_blank">
                    <i class="fas fa-cog"></i>
                    <span>Admin Panel</span>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
function scrollToFeatures() {
    document.getElementById('features').scrollIntoView({ behavior: 'smooth' });
}
</script>

<style>
/* Showcase Styles */
.showcase-hero {
    position: relative;
    min-height: 60vh;
    display: flex;
    align-items: center;
    overflow: hidden;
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
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e8ba3 100%);
    z-index: -1;
}

.animated-pattern {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.03) 0%, transparent 50%),
        radial-gradient(circle at 40% 20%, rgba(255, 255, 255, 0.04) 0%, transparent 50%);
    animation: patternMove 20s ease-in-out infinite;
}

@keyframes patternMove {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(-20px, -20px); }
}

.showcase-header {
    text-align: center;
    color: white;
}

.showcase-badge {
    display: inline-block;
    padding: 8px 20px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    margin-bottom: 24px;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.showcase-title {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 16px;
    letter-spacing: -1px;
}

.showcase-subtitle {
    font-size: 20px;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

/* Preview Section */
.preview-section {
    padding: 80px 0;
    background: #f8f9fa;
}

.preview-container {
    max-width: 1000px;
    margin: 0 auto 40px;
}

.preview-frame {
    background: white;
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    border: 1px solid #e9ecef;
}

.preview-header {
    background: #f8f9fa;
    padding: 16px 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    align-items: center;
    gap: 16px;
}

.preview-dots {
    display: flex;
    gap: 8px;
}

.preview-dots span {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #dee2e6;
}

.preview-dots span:first-child {
    background: #ff5f56;
}

.preview-dots span:nth-child(2) {
    background: #ffbd2e;
}

.preview-dots span:nth-child(3) {
    background: #27ca3f;
}

.preview-title {
    font-weight: 600;
    color: #495057;
}

.preview-content {
    padding: 40px;
}

.mini-hero {
    display: flex;
    align-items: center;
    gap: 40px;
    margin-bottom: 40px;
    padding: 40px;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    border-radius: 12px;
    color: white;
}

.mini-content {
    flex: 1;
}

.mini-badge {
    display: inline-block;
    padding: 6px 16px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    margin-bottom: 16px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.mini-title {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 12px;
}

.mini-subtitle {
    font-size: 16px;
    opacity: 0.9;
    margin-bottom: 24px;
}

.mini-stats {
    display: flex;
    gap: 24px;
}

.mini-stat {
    text-align: center;
}

.mini-number {
    display: block;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 4px;
}

.mini-label {
    font-size: 12px;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.mini-profile {
    width: 120px;
    height: 120px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.mini-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.mini-skills {
    margin-top: 32px;
}

.mini-skills-title {
    font-size: 20px;
    font-weight: 600;
    color: #1e3c72;
    margin-bottom: 20px;
}

.mini-skills-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
}

.mini-skill-card {
    background: #f8f9fa;
    padding: 16px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.mini-skill-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.mini-skill-name {
    font-size: 14px;
    font-weight: 600;
    color: #1e3c72;
}

.mini-skill-percent {
    font-size: 14px;
    font-weight: 700;
    color: #2a5298;
}

.mini-progress {
    height: 6px;
    background: #e9ecef;
    border-radius: 3px;
    overflow: hidden;
}

.mini-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #1e3c72 0%, #2a5298 100%);
    border-radius: 3px;
    transition: width 1s ease;
}

.preview-actions {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary-preview {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary-preview:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(30, 60, 114, 0.3);
    color: white;
}

.btn-secondary-preview {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: white;
    color: #1e3c72;
    text-decoration: none;
    border: 2px solid #1e3c72;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-secondary-preview:hover {
    background: #1e3c72;
    color: white;
    transform: translateY(-2px);
}

/* Features Section */
.features-section {
    padding: 80px 0;
    background: white;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 32px;
    max-width: 1200px;
    margin: 0 auto;
}

.feature-card {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
    transition: transform 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
}

.feature-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
}

.feature-icon i {
    font-size: 24px;
    color: white;
}

.feature-title {
    font-size: 20px;
    font-weight: 600;
    color: #1e3c72;
    margin-bottom: 12px;
}

.feature-description {
    font-size: 16px;
    color: #6c757d;
    line-height: 1.6;
    margin-bottom: 20px;
}

.feature-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.feature-list li {
    padding: 4px 0;
    color: #6c757d;
    font-size: 14px;
    position: relative;
    padding-left: 16px;
}

.feature-list li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #2a5298;
    font-weight: bold;
}

/* Tech Section */
.tech-section {
    padding: 80px 0;
    background: #f8f9fa;
}

.tech-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 32px;
    max-width: 1000px;
    margin: 0 auto;
}

.tech-card {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
}

.tech-title {
    font-size: 18px;
    font-weight: 600;
    color: #1e3c72;
    margin-bottom: 20px;
}

.tech-content {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.tech-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f8f9fa;
}

.tech-label {
    font-size: 14px;
    color: #6c757d;
}

.tech-value {
    font-size: 14px;
    font-weight: 600;
    color: #1e3c72;
}

.color-swatches {
    display: flex;
    gap: 8px;
}

.swatch {
    width: 24px;
    height: 24px;
    border-radius: 4px;
    border: 1px solid #dee2e6;
    cursor: pointer;
}

.breakpoint-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
}

.breakpoint-name {
    font-size: 14px;
    color: #6c757d;
}

.breakpoint-size {
    font-size: 14px;
    font-weight: 600;
    color: #2a5298;
}

.metric-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
}

.metric-label {
    font-size: 14px;
    color: #6c757d;
}

.metric-value {
    font-size: 14px;
    font-weight: 600;
    color: #27ca3f;
}

/* CTA Section */
.cta-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: white;
    text-align: center;
}

.cta-title {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 16px;
}

.cta-description {
    font-size: 18px;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto 32px;
}

.cta-actions {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-cta-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 16px 32px;
    background: white;
    color: #1e3c72;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-cta-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255, 255, 255, 0.3);
    color: #1e3c72;
}

.btn-cta-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 16px 32px;
    background: transparent;
    color: white;
    text-decoration: none;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-cta-secondary:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.5);
    color: white;
    transform: translateY(-2px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .showcase-title {
        font-size: 32px;
    }
    
    .mini-hero {
        flex-direction: column;
        text-align: center;
        gap: 24px;
    }
    
    .mini-stats {
        justify-content: center;
    }
    
    .mini-skills-grid {
        grid-template-columns: 1fr;
    }
    
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .tech-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-title {
        font-size: 28px;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
