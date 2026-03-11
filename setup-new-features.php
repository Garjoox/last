<?php
// Setup script for new admin features
echo "<h2>🚀 Setting Up New Admin Features</h2>";

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'yule_db');

if ($conn->connect_error) {
    die("<h3 style='color: red;'>❌ Cannot connect to yule_db database</h3>");
}

echo "<h3 style='color: green;'>✅ Connected to yule_db</h3>";

// Create about_section table
$sql = "CREATE TABLE IF NOT EXISTS about_section (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL DEFAULT 'About Me',
    subtitle TEXT DEFAULT 'Passionate database professional with expertise in data analysis and business intelligence',
    description TEXT NOT NULL,
    profile_image VARCHAR(255) DEFAULT 'ahmed-mahamud.jpg',
    experience_years INT DEFAULT 10,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✅ About section table created</p>";
} else {
    echo "<p style='color: orange;'>⚠️ About section table exists or error</p>";
}

// Create skills table
$sql = "CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(100) NOT NULL,
    skill_level INT NOT NULL DEFAULT 50,
    skill_category VARCHAR(50) DEFAULT 'Technical',
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✅ Skills table created</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Skills table exists or error</p>";
}

// Create home_content table
$sql = "CREATE TABLE IF NOT EXISTS home_content (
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
)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✅ Home content table created</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Home content table exists or error</p>";
}

// Create blog_posts table
$sql = "CREATE TABLE IF NOT EXISTS blog_posts (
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
)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✅ Blog posts table created</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Blog posts table exists or error</p>";
}

// Insert default about section content
$sql = "INSERT IGNORE INTO about_section (title, subtitle, description, experience_years) VALUES 
('About Me', 'Passionate database professional with expertise in data analysis and business intelligence', 
'I am a dedicated database and data analysis professional with over 10 years of experience in designing, implementing, and optimizing database solutions that drive business success. My expertise spans across the entire data lifecycle - from database architecture and design to complex SQL development, ETL processes, and advanced analytics. I specialize in creating efficient, scalable database systems that serve as the foundation for data-driven decision making.', 10)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✅ Default about content inserted</p>";
} else {
    echo "<p style='color: orange;'>⚠️ About content exists or error</p>";
}

// Insert default skills
$skills = [
    ['MySQL', 95, 'Database', 1],
    ['SQL Server', 90, 'Database', 2],
    ['Power BI', 85, 'Analytics', 3],
    ['Python', 80, 'Programming', 4],
    ['Data Warehousing', 88, 'Database', 5],
    ['ETL Processes', 82, 'Analytics', 6],
    ['Database Design', 92, 'Database', 7],
    ['Performance Optimization', 87, 'Database', 8]
];

foreach ($skills as $skill) {
    $sql = "INSERT IGNORE INTO skills (skill_name, skill_level, skill_category, display_order) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisi", $skill[0], $skill[1], $skill[2], $skill[3]);
    $stmt->execute();
    $stmt->close();
}
echo "<p style='color: green;'>✅ Default skills inserted</p>";

// Insert default home content
$home_sections = [
    ['hero', 'Database & Data Analysis Expert', 'Transforming raw data into actionable insights through advanced database design, SQL optimization, and comprehensive data analytics solutions.', 'View Projects', 'projects.php', 1],
    ['features', 'Expert Database Solutions', 'Comprehensive database design, development, and optimization services tailored to your business needs.', '', '', 2]
];

foreach ($home_sections as $section) {
    $sql = "INSERT IGNORE INTO home_content (section_name, title, content, button_text, button_link, display_order) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $section[0], $section[1], $section[2], $section[3], $section[4], $section[5]);
    $stmt->execute();
    $stmt->close();
}
echo "<p style='color: green;'>✅ Default home content inserted</p>";

// Verify tables
echo "<h3 style='color: green;'>📊 Database Tables Created:</h3>";
$result = $conn->query("SHOW TABLES");
echo "<ul>";
while($row = $result->fetch_array()) {
    echo "<li>" . $row[0] . "</li>";
}
echo "</ul>";

echo "<hr>";
echo "<h3>🎉 Setup Complete!</h3>";
echo "<p><strong>New Features Added:</strong></p>";
echo "<ul>";
echo "<li>✅ Admin Management - Add new admins and change passwords</li>";
echo "<li>✅ About Section Management - Edit personal information</li>";
echo "<li>✅ Skills Management - Add and manage technical skills</li>";
echo "<li>✅ Home Page Management - Edit homepage content and images</li>";
echo "<li>✅ Blog/Posts Management - Create and publish posts</li>";
echo "<li>✅ Updated Navigation - 'Admin Login' changed to 'Login'</li>";
echo "</ul>";

echo "<hr>";
echo "<h3>🔗 Access New Features:</h3>";
echo "<p><a href='admin/dashboard.php' style='color: blue; font-size: 18px; font-weight: bold;'>🚀 Go to Admin Dashboard</a></p>";
echo "<p><a href='admin/manage-admins.php' style='color: blue;'>👥 Manage Admins</a></p>";
echo "<p><a href='admin/manage-about.php' style='color: blue;'>👤 Edit About</a></p>";
echo "<p><a href='admin/manage-skills.php' style='color: blue;'>📊 Manage Skills</a></p>";
echo "<p><a href='admin/manage-home.php' style='color: blue;'>🏠 Edit Home Page</a></p>";
echo "<p><a href='admin/manage-posts.php' style='color: blue;'>📰 Manage Posts</a></p>";

$conn->close();
?>
