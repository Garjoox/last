<?php
echo "<h2>🔧 Fix About Page Content</h2>";

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'yule_db');

if ($conn->connect_error) {
    die("<h3 style='color: red;'>❌ Cannot connect to yule_db database</h3>");
}

echo "<h3 style='color: green;'>✅ Connected to yule_db</h3>";

// Check if about_section table exists and has data
$result = $conn->query("SELECT * FROM about_section LIMIT 1");
if ($result && $result->num_rows > 0) {
    $about = $result->fetch_assoc();
    echo "<p style='color: green;'>✅ About section data found:</p>";
    echo "<ul>";
    echo "<li><strong>Title:</strong> " . htmlspecialchars($about['title']) . "</li>";
    echo "<li><strong>Subtitle:</strong> " . htmlspecialchars($about['subtitle']) . "</li>";
    echo "<li><strong>Experience:</strong> " . $about['experience_years'] . " years</li>";
    echo "<li><strong>Profile Image:</strong> " . htmlspecialchars($about['profile_image']) . "</li>";
    echo "</ul>";
} else {
    echo "<p style='color: orange;'>⚠️ No about section data found. Inserting default data...</p>";
    
    // Insert default about data
    $sql = "INSERT INTO about_section (title, subtitle, description, experience_years, profile_image) VALUES 
    ('About Me', 'Passionate database professional with expertise in data analysis and business intelligence', 
    'I am a dedicated database and data analysis professional with over 10 years of experience in designing, implementing, and optimizing database solutions that drive business success. My expertise spans across the entire data lifecycle - from database architecture and design to complex SQL development, ETL processes, and advanced analytics. I specialize in creating efficient, scalable database systems that serve as the foundation for data-driven decision making.', 10, 'ahmed-mahamud.jpg')";
    
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✅ Default about data inserted successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to insert about data: " . $conn->error . "</p>";
    }
}

// Check if skills table exists and has data
$result = $conn->query("SELECT * FROM skills ORDER BY display_order");
if ($result && $result->num_rows > 0) {
    echo "<p style='color: green;'>✅ Skills data found (" . $result->num_rows . " skills):</p>";
    echo "<ul>";
    while($skill = $result->fetch_assoc()) {
        echo "<li><strong>" . htmlspecialchars($skill['skill_name']) . "</strong> - " . $skill['skill_level'] . "% (" . htmlspecialchars($skill['skill_category']) . ")</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: orange;'>⚠️ No skills data found. Inserting default skills...</p>";
    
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
        $sql = "INSERT INTO skills (skill_name, skill_level, skill_category, display_order) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisi", $skill[0], $skill[1], $skill[2], $skill[3]);
        $stmt->execute();
        $stmt->close();
    }
    echo "<p style='color: green;'>✅ Default skills inserted successfully!</p>";
}

// Check if profile image exists
$profile_image_path = 'assets/images/ahmed-mahamud.jpg';
if (file_exists($profile_image_path)) {
    echo "<p style='color: green;'>✅ Profile image found: $profile_image_path</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Profile image not found: $profile_image_path</p>";
    echo "<p>Please upload your profile image to the assets/images/ folder and name it 'ahmed-mahamud.jpg'</p>";
}

// Check directory permissions
$upload_dir = 'assets/images/';
if (is_writable($upload_dir)) {
    echo "<p style='color: green;'>✅ Upload directory is writable: $upload_dir</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Upload directory may not be writable: $upload_dir</p>";
}

echo "<hr>";
echo "<h3>🔗 Test the About Page:</h3>";
echo "<p><a href='about.php' style='color: blue; font-size: 18px; font-weight: bold;' target='_blank'>🚀 View About Page</a></p>";

echo "<hr>";
echo "<h3>📝 Next Steps:</h3>";
echo "<ol>";
echo "<li>✅ Database tables are set up</li>";
echo "<li>✅ Default content is inserted</li>";
echo "<li>❐ <a href='admin/manage-about.php' target='_blank'>Update About Content</a> in admin panel</li>";
echo "<li>❐ <a href='admin/manage-skills.php' target='_blank'>Update Skills</a> in admin panel</li>";
echo "<li>❐ Upload your profile image if needed</li>";
echo "</ol>";

$conn->close();
?>
