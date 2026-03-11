-- Yule Database
-- Database: yule_db

CREATE DATABASE IF NOT EXISTS if0_41346140_yule_db;
USE if0_41346140_yule_db;

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Projects table
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    short_description TEXT NOT NULL,
    full_description TEXT NOT NULL,
    technologies VARCHAR(500) NOT NULL,
    thumbnail VARCHAR(255) DEFAULT NULL,
    project_file VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE username = username;

-- Insert sample projects
INSERT INTO projects (title, short_description, full_description, technologies, thumbnail, project_file) VALUES 
('Customer Analytics Dashboard', 'Comprehensive customer behavior analysis using SQL and Power BI', 'This project analyzes customer purchasing patterns, segmentation, and lifetime value. Built a complete data pipeline from raw transaction data to interactive dashboards. Implemented advanced SQL queries for data aggregation and created visualizations in Power BI to identify key business insights.', 'MySQL, Power BI, SQL Server, Excel', 'customer_analytics.jpg', 'customer_analytics.zip'),
('Sales Performance Database', 'Optimized database design for sales tracking and reporting', 'Designed and implemented a normalized database schema for a retail company\'s sales operations. Created stored procedures for automated reporting, optimized queries for performance, and built a data validation framework. The system handles over 1M transactions daily with sub-second response times.', 'MySQL, SQL, Database Design, Performance Optimization', 'sales_database.jpg', 'sales_schema.sql'),
('Inventory Management System', 'Real-time inventory tracking with predictive analytics', 'Developed a comprehensive inventory management solution with real-time stock tracking, automated reordering, and demand forecasting. Implemented complex SQL queries for inventory optimization and created Python scripts for predictive analytics using historical data patterns.', 'MySQL, Python, Pandas, Machine Learning, SQL', 'inventory_system.jpg', 'inventory_project.pdf'),
('Financial Data Warehouse', 'ETL pipeline for financial reporting and compliance', 'Built a data warehouse solution for financial institutions with automated ETL processes, data quality checks, and regulatory compliance reporting. Designed star schema for optimal query performance and implemented security measures for sensitive financial data.', 'SQL Server, SSIS, T-SQL, Data Warehousing, ETL', 'financial_dwh.jpg', 'financial_dwh.sql'),
('Marketing Campaign Analysis', 'Multi-channel marketing effectiveness measurement', 'Analyzed marketing campaign performance across digital and traditional channels. Created attribution models, ROI calculations, and customer journey mapping. Built automated reports for marketing teams and implemented A/B testing framework for campaign optimization.', 'Google Analytics, SQL, Excel, Data Visualization, Statistics', 'marketing_analysis.jpg', 'marketing_campaign.xlsx'),
('Healthcare Data Analytics', 'Patient data analysis for healthcare optimization', 'Developed analytics solution for healthcare provider to optimize patient care and operational efficiency. Analyzed patient demographics, treatment outcomes, and resource utilization. Created dashboards for hospital management and implemented predictive models for patient readmission risk.', 'SQL Server, Power BI, Healthcare Analytics, HIPAA Compliance', 'healthcare_analytics.jpg', 'healthcare_project.zip');

-- About section table
CREATE TABLE IF NOT EXISTS about_section (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL DEFAULT 'About Me',
    subtitle TEXT DEFAULT 'Passionate database professional with expertise in data analysis and business intelligence',
    description TEXT NOT NULL,
    profile_image VARCHAR(255) DEFAULT 'ahmed-mahamud.jpg',
    experience_years INT DEFAULT 10,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Skills table
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(100) NOT NULL,
    skill_level INT NOT NULL DEFAULT 50, -- 1-100 percentage
    skill_category VARCHAR(50) DEFAULT 'Technical',
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Home page content table
CREATE TABLE IF NOT EXISTS home_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_name VARCHAR(50) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    button_text VARCHAR(100),
    button_link VARCHAR(255),
    image VARCHAR(255),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Blog posts table
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    excerpt TEXT,
    featured_image VARCHAR(255),
    author VARCHAR(100) DEFAULT 'Ahmed Mahamud Ahmed',
    status ENUM('draft', 'published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    published_at TIMESTAMP NULL
);

-- Insert default about section content
INSERT INTO about_section (title, subtitle, description, experience_years) VALUES 
('About Me', 'Passionate database professional with expertise in data analysis and business intelligence', 
'I am a dedicated database and data analysis professional with over 10 years of experience in designing, implementing, and optimizing database solutions that drive business success. My expertise spans across the entire data lifecycle - from database architecture and design to complex SQL development, ETL processes, and advanced analytics. I specialize in creating efficient, scalable database systems that serve as the foundation for data-driven decision making.', 10)
ON DUPLICATE KEY UPDATE title = title;

-- Insert default skills
INSERT INTO skills (skill_name, skill_level, skill_category, display_order) VALUES 
('MySQL', 95, 'Database', 1),
('SQL Server', 90, 'Database', 2),
('Power BI', 85, 'Analytics', 3),
('Python', 80, 'Programming', 4),
('Data Warehousing', 88, 'Database', 5),
('ETL Processes', 82, 'Analytics', 6),
('Database Design', 92, 'Database', 7),
('Performance Optimization', 87, 'Database', 8)
ON DUPLICATE KEY UPDATE skill_name = skill_name;

-- Insert default home content
INSERT INTO home_content (section_name, title, content, button_text, button_link, display_order) VALUES 
('hero', 'Database & Data Analysis Expert', 'Transforming raw data into actionable insights through advanced database design, SQL optimization, and comprehensive data analytics solutions.', 'View Projects', 'projects.php', 1),
('features', 'Expert Database Solutions', 'Comprehensive database design, development, and optimization services tailored to your business needs.', '', '', 2)
ON DUPLICATE KEY UPDATE section_name = section_name;
