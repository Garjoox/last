<?php
$page_title = 'Certificates - Database & Data Analysis Portfolio';
include 'includes/header.php';
?>

<!-- Certificates Hero Section -->
<section class="professional-hero">
    <div class="hero-background">
        <div class="gradient-overlay"></div>
    </div>
    <div class="container">
        <div class="hero-layout-centered">
            <div class="hero-intro-professional">
                <span class="hero-greeting">Credentials & Achievements</span>
                <h1 class="hero-name">My Certificates</h1>
                <div class="hero-role">
                    <span class="role-text">Professional Certifications & Qualifications</span>
                </div>
                <p class="hero-description">A showcase of my professional certifications earned from globally recognized institutions, validating expertise in databases, data analysis, and software development.</p>
            </div>

            <div class="hero-metrics">
                <div class="metric-card">
                    <div class="metric-number">8+</div>
                    <div class="metric-label">Certificates</div>
                </div>
                <div class="metric-card">
                    <div class="metric-number">5</div>
                    <div class="metric-label">Platforms</div>
                </div>
                <div class="metric-card">
                    <div class="metric-number">3</div>
                    <div class="metric-label">Specializations</div>
                </div>
            </div>

            <div class="hero-actions">
                <a href="#certificates-grid" class="btn-professional btn-primary">
                    <span>Browse Certificates</span>
                    <i class="fas fa-arrow-down"></i>
                </a>
                <a href="projects.php" class="btn-professional btn-outline">
                    <span>View Projects</span>
                    <i class="fas fa-project-diagram"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Certificates Grid Section -->
<section class="certificates-section" id="certificates-grid">
    <div class="container">
        <div class="section-header-professional">
            <div class="header-badge">Professional Development</div>
            <h2 class="header-title">Earned Certifications</h2>
            <p class="header-subtitle">Verified credentials from leading educational platforms and organizations</p>
        </div>

        <!-- Filter Tabs -->
        <div class="cert-filter-tabs">
            <button class="cert-tab active" data-filter="all">All</button>
            <button class="cert-tab" data-filter="database">Database</button>
            <button class="cert-tab" data-filter="analytics">Data Analytics</button>
            <button class="cert-tab" data-filter="development">Development</button>
            <button class="cert-tab" data-filter="business">Business</button>
        </div>

        <div class="certificates-grid" id="certificatesGrid">

            <!-- Certificate 1 -->
            <div class="certificate-card" data-category="database">
                <div class="cert-header" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                    <div class="cert-logo">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="cert-platform-badge">Oracle</div>
                </div>
                <div class="cert-body">
                    <span class="cert-category-tag">Database</span>
                    <h3 class="cert-title">Oracle Database SQL Certified Associate</h3>
                    <p class="cert-description">Comprehensive certification covering SQL fundamentals, data manipulation, DDL, and advanced query techniques in Oracle environments.</p>
                    <div class="cert-meta">
                        <div class="cert-meta-item">
                            <i class="fas fa-building"></i>
                            <span>Oracle Corporation</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Issued: March 2023</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="fas fa-infinity"></i>
                            <span>No Expiry</span>
                        </div>
                    </div>
                    <div class="cert-id">
                        <i class="fas fa-fingerprint"></i>
                        <span>Credential ID: ORC-SQL-2023-48271</span>
                    </div>
                    <div class="cert-actions">
                        <a href="#" class="btn-cert-primary">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Verify Certificate</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Certificate 2 -->
            <div class="certificate-card" data-category="analytics">
                <div class="cert-header" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <div class="cert-logo">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="cert-platform-badge">Google</div>
                </div>
                <div class="cert-body">
                    <span class="cert-category-tag analytics">Data Analytics</span>
                    <h3 class="cert-title">Google Data Analytics Professional Certificate</h3>
                    <p class="cert-description">Eight-course program covering data cleaning, analysis, visualization, and storytelling using spreadsheets, SQL, R, and Tableau.</p>
                    <div class="cert-meta">
                        <div class="cert-meta-item">
                            <i class="fas fa-building"></i>
                            <span>Google via Coursera</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Issued: August 2023</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="fas fa-infinity"></i>
                            <span>No Expiry</span>
                        </div>
                    </div>
                    <div class="cert-id">
                        <i class="fas fa-fingerprint"></i>
                        <span>Credential ID: GDAP-CRS-2023-7849</span>
                    </div>
                    <div class="cert-actions">
                        <a href="#" class="btn-cert-primary">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Verify Certificate</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Certificate 3 -->
            <div class="certificate-card" data-category="development">
                <div class="cert-header" style="background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);">
                    <div class="cert-logo">
                        <i class="fab fa-python"></i>
                    </div>
                    <div class="cert-platform-badge">IBM</div>
                </div>
                <div class="cert-body">
                    <span class="cert-category-tag development">Development</span>
                    <h3 class="cert-title">Python for Data Science & AI</h3>
                    <p class="cert-description">Comprehensive Python programming certification covering data structures, Pandas, NumPy, data visualization, and AI foundations.</p>
                    <div class="cert-meta">
                        <div class="cert-meta-item">
                            <i class="fas fa-building"></i>
                            <span>IBM via edX</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Issued: January 2024</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="fas fa-infinity"></i>
                            <span>No Expiry</span>
                        </div>
                    </div>
                    <div class="cert-id">
                        <i class="fas fa-fingerprint"></i>
                        <span>Credential ID: IBM-PY-DS-2024-11039</span>
                    </div>
                    <div class="cert-actions">
                        <a href="#" class="btn-cert-primary">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Verify Certificate</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Certificate 4 -->
            <div class="certificate-card" data-category="analytics">
                <div class="cert-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="cert-logo">
                        <i class="fas fa-table"></i>
                    </div>
                    <div class="cert-platform-badge">Microsoft</div>
                </div>
                <div class="cert-body">
                    <span class="cert-category-tag analytics">Data Analytics</span>
                    <h3 class="cert-title">Microsoft Excel Expert (MOS)</h3>
                    <p class="cert-description">Microsoft Office Specialist certification demonstrating advanced Excel skills including pivot tables, macros, complex formulas, and data analysis tools.</p>
                    <div class="cert-meta">
                        <div class="cert-meta-item">
                            <i class="fas fa-building"></i>
                            <span>Microsoft Corporation</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Issued: June 2022</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="fas fa-infinity"></i>
                            <span>No Expiry</span>
                        </div>
                    </div>
                    <div class="cert-id">
                        <i class="fas fa-fingerprint"></i>
                        <span>Credential ID: MOS-EXL-EXP-2022-5523</span>
                    </div>
                    <div class="cert-actions">
                        <a href="#" class="btn-cert-primary">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Verify Certificate</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Certificate 5 -->
            <div class="certificate-card" data-category="analytics">
                <div class="cert-header" style="background: linear-gradient(135deg, #e96c4c 0%, #f7b733 100%);">
                    <div class="cert-logo">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="cert-platform-badge">Tableau</div>
                </div>
                <div class="cert-body">
                    <span class="cert-category-tag analytics">Data Analytics</span>
                    <h3 class="cert-title">Tableau Desktop Specialist</h3>
                    <p class="cert-description">Official Tableau certification validating proficiency in data visualization, dashboard creation, calculated fields, and connecting to data sources.</p>
                    <div class="cert-meta">
                        <div class="cert-meta-item">
                            <i class="fas fa-building"></i>
                            <span>Tableau / Salesforce</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Issued: October 2023</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="far fa-calendar-times"></i>
                            <span>Expires: October 2025</span>
                        </div>
                    </div>
                    <div class="cert-id">
                        <i class="fas fa-fingerprint"></i>
                        <span>Credential ID: TBL-DS-2023-99301</span>
                    </div>
                    <div class="cert-actions">
                        <a href="#" class="btn-cert-primary">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Verify Certificate</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Certificate 6 -->
            <div class="certificate-card" data-category="database">
                <div class="cert-header" style="background: linear-gradient(135deg, #0f3443 0%, #34e89e 100%);">
                    <div class="cert-logo">
                        <i class="fas fa-server"></i>
                    </div>
                    <div class="cert-platform-badge">AWS</div>
                </div>
                <div class="cert-body">
                    <span class="cert-category-tag">Database</span>
                    <h3 class="cert-title">AWS Certified Database – Specialty</h3>
                    <p class="cert-description">Advanced AWS certification covering cloud database design, migration, deployment, and management including RDS, DynamoDB, Redshift, and Aurora.</p>
                    <div class="cert-meta">
                        <div class="cert-meta-item">
                            <i class="fas fa-building"></i>
                            <span>Amazon Web Services</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Issued: April 2024</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="far fa-calendar-times"></i>
                            <span>Expires: April 2027</span>
                        </div>
                    </div>
                    <div class="cert-id">
                        <i class="fas fa-fingerprint"></i>
                        <span>Credential ID: AWS-DBS-2024-38847</span>
                    </div>
                    <div class="cert-actions">
                        <a href="#" class="btn-cert-primary">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Verify Certificate</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Certificate 7 -->
            <div class="certificate-card" data-category="development">
                <div class="cert-header" style="background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);">
                    <div class="cert-logo">
                        <i class="fas fa-code"></i>
                    </div>
                    <div class="cert-platform-badge">Meta</div>
                </div>
                <div class="cert-body">
                    <span class="cert-category-tag development">Development</span>
                    <h3 class="cert-title">Meta Back-End Developer Professional Certificate</h3>
                    <p class="cert-description">Comprehensive back-end development program covering Python, Django, REST APIs, databases, and version control through hands-on projects.</p>
                    <div class="cert-meta">
                        <div class="cert-meta-item">
                            <i class="fas fa-building"></i>
                            <span>Meta via Coursera</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Issued: November 2023</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="fas fa-infinity"></i>
                            <span>No Expiry</span>
                        </div>
                    </div>
                    <div class="cert-id">
                        <i class="fas fa-fingerprint"></i>
                        <span>Credential ID: META-BE-2023-62018</span>
                    </div>
                    <div class="cert-actions">
                        <a href="#" class="btn-cert-primary">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Verify Certificate</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Certificate 8 -->
            <div class="certificate-card" data-category="business">
                <div class="cert-header" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);">
                    <div class="cert-logo">
                        <i class="fas fa-brain"></i>
                    </div>
                    <div class="cert-platform-badge">Coursera</div>
                </div>
                <div class="cert-body">
                    <span class="cert-category-tag business">Business</span>
                    <h3 class="cert-title">Business Intelligence & Analytics</h3>
                    <p class="cert-description">Specialization covering business intelligence concepts, KPI dashboards, data-driven decision making, and enterprise-level analytics strategies.</p>
                    <div class="cert-meta">
                        <div class="cert-meta-item">
                            <i class="fas fa-building"></i>
                            <span>University of Colorado via Coursera</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span>Issued: February 2024</span>
                        </div>
                        <div class="cert-meta-item">
                            <i class="fas fa-infinity"></i>
                            <span>No Expiry</span>
                        </div>
                    </div>
                    <div class="cert-id">
                        <i class="fas fa-fingerprint"></i>
                        <span>Credential ID: UCO-BI-2024-77341</span>
                    </div>
                    <div class="cert-actions">
                        <a href="#" class="btn-cert-primary">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Verify Certificate</span>
                        </a>
                    </div>
                </div>
            </div>

        </div><!-- /.certificates-grid -->

        <!-- No Results Message -->
        <div class="no-results-msg" id="noResults" style="display:none;">
            <i class="fas fa-search"></i>
            <p>No certificates found for this category.</p>
        </div>

    </div>
</section>

<!-- Education Timeline Section -->
<section class="education-section">
    <div class="container">
        <div class="section-header-professional">
            <div class="header-badge">Academic Background</div>
            <h2 class="header-title">Education</h2>
            <p class="header-subtitle">Formal academic qualifications that underpin my practical expertise</p>
        </div>

        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2019 – 2023</div>
                    <h3 class="timeline-title">Bachelor of Science in Computer Science</h3>
                    <div class="timeline-org">
                        <i class="fas fa-university"></i>
                        <span>University of Technology, Mogadishu</span>
                    </div>
                    <p class="timeline-desc">Major in Database Systems and Information Management. Graduated with First Class Honours. Final project: "Optimizing Large-Scale Relational Database Schemas for E-Commerce Platforms."</p>
                    <div class="timeline-tags">
                        <span class="tl-tag">Database Systems</span>
                        <span class="tl-tag">Algorithms</span>
                        <span class="tl-tag">Software Engineering</span>
                        <span class="tl-tag">First Class Honours</span>
                    </div>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2024 – Present</div>
                    <h3 class="timeline-title">Master of Science in Data Science</h3>
                    <div class="timeline-org">
                        <i class="fas fa-university"></i>
                        <span>East Africa International University</span>
                    </div>
                    <p class="timeline-desc">Specializing in advanced machine learning, big data analytics, and cloud-based data infrastructures. Currently pursuing thesis on predictive analytics for public sector decision-making.</p>
                    <div class="timeline-tags">
                        <span class="tl-tag">Machine Learning</span>
                        <span class="tl-tag">Big Data</span>
                        <span class="tl-tag">Cloud Computing</span>
                        <span class="tl-tag">In Progress</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-professional">
    <div class="container">
        <div class="cta-content-professional">
            <div class="cta-badge">Let's Work Together</div>
            <h2 class="cta-title">Certified Expertise at Your Service</h2>
            <p class="cta-description">With industry-recognized certifications and hands-on experience, I'm ready to bring measurable results to your data projects and business challenges.</p>
            <div class="cta-buttons">
                <a href="contact.php" class="btn-cta-professional btn-primary">
                    <span>Get In Touch</span>
                    <i class="fas fa-paper-plane"></i>
                </a>
                <a href="projects.php" class="btn-cta-professional btn-secondary">
                    <span>View My Projects</span>
                    <i class="fas fa-briefcase"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Smooth scroll for hero button
    const scrollBtn = document.querySelector('a[href="#certificates-grid"]');
    if (scrollBtn) {
        scrollBtn.addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('certificates-grid').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    // Filter tabs
    const tabs = document.querySelectorAll('.cert-tab');
    const cards = document.querySelectorAll('.certificate-card');
    const noResults = document.getElementById('noResults');

    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            let visible = 0;

            cards.forEach(card => {
                const match = filter === 'all' || card.dataset.category === filter;
                card.style.display = match ? 'flex' : 'none';
                if (match) visible++;
            });

            noResults.style.display = visible === 0 ? 'flex' : 'none';
        });
    });
});
</script>

<style>
/* ========================================
   CERTIFICATES PAGE STYLES
   ======================================== */

/* Hero — reuse site-wide professional-hero */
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
    display: flex; flex-direction: column; align-items: center;
    text-align: center; gap: 40px; position: relative;
    z-index: 2; padding: 80px 0 60px;
}
.hero-intro-professional { max-width: 800px; }
.hero-greeting {
    display: block; font-size: 15px; font-weight: 600;
    color: rgba(255,255,255,0.85); margin-bottom: 16px;
    text-transform: uppercase; letter-spacing: 3px;
}
.hero-name {
    font-size: 56px; font-weight: 700; color: #fff;
    line-height: 1.1; margin-bottom: 20px; letter-spacing: -1px;
}
.hero-role { margin-bottom: 20px; }
.role-text { font-size: 22px; font-weight: 400; color: rgba(255,255,255,0.9); }
.hero-description {
    font-size: 17px; line-height: 1.8; color: rgba(255,255,255,0.75); margin-bottom: 0;
}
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

/* ---- Section Header ---- */
.certificates-section { padding: 100px 0; background: #f8f9fa; }
.section-header-professional { text-align: center; margin-bottom: 56px; }
.header-badge {
    display: inline-block; padding: 8px 20px;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: #fff; font-size: 13px; font-weight: 600;
    letter-spacing: 1px; text-transform: uppercase;
    border-radius: 50px; margin-bottom: 20px;
}
.header-title { font-size: 44px; font-weight: 700; color: #1e3c72; margin-bottom: 12px; }
.header-subtitle { font-size: 17px; color: #6c757d; max-width: 580px; margin: 0 auto; }

/* ---- Filter Tabs ---- */
.cert-filter-tabs {
    display: flex; justify-content: center; gap: 12px;
    flex-wrap: wrap; margin-bottom: 56px;
}
.cert-tab {
    padding: 10px 24px; background: #fff;
    border: 2px solid #e9ecef; border-radius: 50px;
    font-size: 14px; font-weight: 600; color: #6c757d;
    cursor: pointer; transition: all 0.25s ease;
}
.cert-tab:hover, .cert-tab.active {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    border-color: transparent; color: #fff;
    box-shadow: 0 4px 15px rgba(30,60,114,0.3);
}

/* ---- Certificate Cards Grid ---- */
.certificates-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 32px;
    margin-bottom: 40px;
}
.certificate-card {
    display: flex; flex-direction: column;
    background: #fff; border-radius: 20px;
    overflow: hidden; box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    border: 1px solid #e9ecef; transition: all 0.3s ease;
}
.certificate-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(30,60,114,0.14);
}
.cert-header {
    position: relative; padding: 36px 32px;
    display: flex; align-items: center; justify-content: space-between;
    min-height: 120px;
}
.cert-logo {
    width: 64px; height: 64px;
    background: rgba(255,255,255,0.2);
    border-radius: 16px; display: flex;
    align-items: center; justify-content: center;
    font-size: 28px; color: #fff;
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.3);
}
.cert-platform-badge {
    padding: 6px 16px; background: rgba(255,255,255,0.2);
    backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.3);
    border-radius: 20px; font-size: 13px; font-weight: 700;
    color: #fff; letter-spacing: 0.5px;
}
.cert-body { padding: 28px 28px 24px; flex: 1; display: flex; flex-direction: column; }
.cert-category-tag {
    display: inline-block; padding: 4px 14px;
    background: #e8edf8; color: #1e3c72;
    border-radius: 50px; font-size: 12px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 1px; margin-bottom: 14px;
}
.cert-category-tag.analytics { background: #e6f9f2; color: #11998e; }
.cert-category-tag.development { background: #fff8e6; color: #c98a00; }
.cert-category-tag.business { background: #f0e8ff; color: #6b21a8; }
.cert-title {
    font-size: 18px; font-weight: 700; color: #1e3c72;
    margin-bottom: 12px; line-height: 1.4;
}
.cert-description {
    font-size: 14px; line-height: 1.7; color: #6c757d;
    margin-bottom: 20px; flex: 1;
}
.cert-meta { display: flex; flex-direction: column; gap: 8px; margin-bottom: 16px; }
.cert-meta-item { display: flex; align-items: center; gap: 10px; font-size: 13px; color: #495057; }
.cert-meta-item i { color: #2a5298; width: 14px; text-align: center; }
.cert-id {
    display: flex; align-items: center; gap: 8px;
    padding: 10px 14px; background: #f8f9fa;
    border-radius: 8px; font-size: 12px; color: #868e96;
    margin-bottom: 20px; word-break: break-all;
}
.cert-id i { color: #1e3c72; }
.cert-actions { margin-top: auto; }
.btn-cert-primary {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 12px 24px; width: 100%; justify-content: center;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: #fff; text-decoration: none; border-radius: 10px;
    font-size: 14px; font-weight: 600; transition: all 0.3s ease;
}
.btn-cert-primary:hover {
    box-shadow: 0 8px 20px rgba(30,60,114,0.35);
    transform: translateY(-2px); color: #fff;
}

/* ---- No Results ---- */
.no-results-msg {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; padding: 60px 20px; gap: 16px;
    color: #6c757d; text-align: center;
}
.no-results-msg i { font-size: 48px; color: #dee2e6; }
.no-results-msg p { font-size: 18px; margin: 0; }

/* ---- Education Section ---- */
.education-section { padding: 100px 0; background: #fff; }
.timeline { position: relative; max-width: 900px; margin: 0 auto; }
.timeline::before {
    content: ''; position: absolute; left: 24px; top: 0; bottom: 0;
    width: 2px; background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
}
.timeline-item { position: relative; padding-left: 72px; margin-bottom: 56px; }
.timeline-item:last-child { margin-bottom: 0; }
.timeline-dot {
    position: absolute; left: 14px; top: 6px;
    width: 22px; height: 22px; border-radius: 50%;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    border: 3px solid #fff; box-shadow: 0 0 0 3px #2a5298;
}
.timeline-content {
    background: #f8f9fa; border-radius: 16px;
    padding: 28px 32px; border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}
.timeline-content:hover { box-shadow: 0 8px 30px rgba(30,60,114,0.1); transform: translateX(4px); }
.timeline-year {
    font-size: 13px; font-weight: 700; text-transform: uppercase;
    letter-spacing: 1.5px; color: #2a5298; margin-bottom: 10px;
}
.timeline-title { font-size: 20px; font-weight: 700; color: #1e3c72; margin-bottom: 10px; }
.timeline-org { display: flex; align-items: center; gap: 8px; color: #6c757d; font-size: 14px; margin-bottom: 12px; }
.timeline-org i { color: #2a5298; }
.timeline-desc { font-size: 14px; line-height: 1.75; color: #6c757d; margin-bottom: 16px; }
.timeline-tags { display: flex; flex-wrap: wrap; gap: 8px; }
.tl-tag {
    padding: 5px 14px; background: #e8edf8;
    color: #1e3c72; border-radius: 50px;
    font-size: 12px; font-weight: 600;
}

/* ---- CTA Section (reuse from about.php) ---- */
.cta-professional {
    padding: 100px 0;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    position: relative; overflow: hidden;
}
.cta-content-professional {
    text-align: center; max-width: 800px;
    margin: 0 auto; position: relative; z-index: 2;
}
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

/* ---- Responsive ---- */
@media (max-width: 992px) {
    .hero-name { font-size: 44px; }
    .header-title, .cta-title { font-size: 36px; }
    .certificates-grid { grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); }
}
@media (max-width: 768px) {
    .hero-name { font-size: 34px; }
    .hero-metrics { flex-direction: column; align-items: center; gap: 16px; }
    .hero-actions { justify-content: center; }
    .certificates-grid { grid-template-columns: 1fr; }
    .timeline::before { left: 18px; }
    .timeline-item { padding-left: 56px; }
    .timeline-dot { left: 8px; }
    .header-title, .cta-title { font-size: 30px; }
}
</style>

<?php include 'includes/footer.php'; ?>
