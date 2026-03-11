<?php
// Import tables and data
echo "<h2>📊 Import Tables & Data</h2>";

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'portfolio_db');

if ($conn->connect_error) {
    die("<h3 style='color: red;'>❌ Cannot connect to portfolio_db database</h3>");
}

echo "<h3 style='color: green;'>✅ Connected to portfolio_db</h3>";

// Create admins table
$sql = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✅ Admins table created</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Admins table exists or error: " . $conn->error . "</p>";
}

// Create projects table
$sql = "CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    short_description TEXT NOT NULL,
    full_description TEXT NOT NULL,
    technologies VARCHAR(500) NOT NULL,
    thumbnail VARCHAR(255) DEFAULT NULL,
    project_file VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✅ Projects table created</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Projects table exists or error: " . $conn->error . "</p>";
}

// Insert admin user
$sql = "INSERT IGNORE INTO admins (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')";
if ($conn->query($sql)) {
    echo "<p style='color: green;'>✅ Admin user created (admin/admin123)</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Admin user exists or error</p>";
}

// Insert sample projects
$projects = [
    [
        'Customer Analytics Dashboard',
        'Comprehensive customer behavior analysis using SQL and Power BI',
        'This project analyzes customer purchasing patterns, segmentation, and lifetime value. Built a complete data pipeline from raw transaction data to interactive dashboards. Implemented advanced SQL queries for data aggregation and created visualizations in Power BI to identify key business insights.',
        'MySQL, Power BI, SQL Server, Excel',
        'customer_analytics.jpg',
        'customer_analytics.zip'
    ],
    [
        'Sales Performance Database',
        'Optimized database design for sales tracking and reporting',
        'Designed and implemented a normalized database schema for a retail company\'s sales operations. Created stored procedures for automated reporting, optimized queries for performance, and built a data validation framework. The system handles over 1M transactions daily with sub-second response times.',
        'MySQL, SQL, Database Design, Performance Optimization',
        'sales_database.jpg',
        'sales_schema.sql'
    ],
    [
        'Inventory Management System',
        'Real-time inventory tracking with predictive analytics',
        'Developed a comprehensive inventory management solution with real-time stock tracking, automated reordering, and demand forecasting. Implemented complex SQL queries for inventory optimization and created Python scripts for predictive analytics using historical data patterns.',
        'MySQL, Python, Pandas, Machine Learning, SQL',
        'inventory_system.jpg',
        'inventory_project.pdf'
    ],
    [
        'Financial Data Warehouse',
        'ETL pipeline for financial reporting and compliance',
        'Built a data warehouse solution for financial institutions with automated ETL processes, data quality checks, and regulatory compliance reporting. Designed star schema for optimal query performance and implemented security measures for sensitive financial data.',
        'SQL Server, SSIS, T-SQL, Data Warehousing, ETL',
        'financial_dwh.jpg',
        'financial_dwh.sql'
    ],
    [
        'Marketing Campaign Analysis',
        'Multi-channel marketing effectiveness measurement',
        'Analyzed marketing campaign performance across digital and traditional channels. Created attribution models, ROI calculations, and customer journey mapping. Built automated reports for marketing teams and implemented A/B testing framework for campaign optimization.',
        'Google Analytics, SQL, Excel, Data Visualization, Statistics',
        'marketing_analysis.jpg',
        'marketing_campaign.xlsx'
    ],
    [
        'Healthcare Data Analytics',
        'Patient data analysis for healthcare optimization',
        'Developed analytics solution for healthcare provider to optimize patient care and operational efficiency. Analyzed patient demographics, treatment outcomes, and resource utilization. Created dashboards for hospital management and implemented predictive models for patient readmission risk.',
        'SQL Server, Power BI, Healthcare Analytics, HIPAA Compliance',
        'healthcare_analytics.jpg',
        'healthcare_project.zip'
    ]
];

foreach ($projects as $project) {
    $sql = "INSERT IGNORE INTO projects (title, short_description, full_description, technologies, thumbnail, project_file) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $project[0], $project[1], $project[2], $project[3], $project[4], $project[5]);
    if ($stmt->execute()) {
        echo "<p style='color: green;'>✅ Added: " . $project[0] . "</p>";
    }
    $stmt->close();
}

// Verify data
$result = $conn->query("SELECT COUNT(*) as count FROM projects");
$count = $result->fetch_assoc()['count'];
echo "<h3 style='color: green;'>✅ Total Projects: $count</h3>";

echo "<hr>";
echo "<h3>🎉 Setup Complete!</h3>";
echo "<p><a href='index.php' style='color: blue; font-size: 18px; font-weight: bold;'>👉 Go to Portfolio Website</a></p>";
echo "<p><a href='admin/login.php' style='color: blue; font-size: 16px;'>🔐 Admin Login (admin/admin123)</a></p>";

$conn->close();
?>
