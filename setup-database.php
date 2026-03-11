<?php
// Simple database setup script
echo "<h2>🗄️ Database Setup</h2>";

// Connect to MySQL without specifying database
$conn = new mysqli('localhost', 'root', '', 'yule_db');

if ($conn->connect_error) {
    die("<h3 style='color: red;'>❌ Cannot connect to MySQL. Please start MySQL in XAMPP.</h3>");
}

echo "<h3 style='color: green;'>✅ Connected to MySQL</h3>";

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS yule_db";
if ($conn->query($sql)) {
    echo "<h3 style='color: green;'>✅ Database 'yule_db' created/exists</h3>";
} else {
    echo "<h3 style='color: red;'>❌ Error creating database: " . $conn->error . "</h3>";
}

// Select the database
$conn->select_db('yule_db');

// Read and execute the SQL file
$sql_file = 'database.sql';
if (file_exists($sql_file)) {
    $sql_content = file_get_contents($sql_file);
    
    // Split SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql_content)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            if ($conn->query($statement)) {
                echo "<p style='color: green;'>✅ Executed: " . substr($statement, 0, 50) . "...</p>";
            } else {
                echo "<p style='color: orange;'>⚠️ Skipped: " . substr($statement, 0, 50) . "...</p>";
            }
        }
    }
    
    echo "<h3 style='color: green;'>✅ Database setup completed!</h3>";
    
    // Verify tables
    $result = $conn->query("SHOW TABLES");
    echo "<h4>Tables created:</h4>";
    echo "<ul>";
    while($row = $result->fetch_array()) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
    
    // Check sample data
    $projects = $conn->query("SELECT COUNT(*) as count FROM projects");
    $project_count = $projects->fetch_assoc()['count'];
    echo "<h4>Sample projects: $project_count</h4>";
    
    if ($project_count > 0) {
        echo "<p><a href='index.php' style='color: blue; font-size: 18px; font-weight: bold;'>👉 Go to Portfolio Website</a></p>";
        echo "<p><a href='admin/login.php' style='color: blue; font-size: 16px;'>🔐 Admin Login (admin/admin123)</a></p>";
    }
    
} else {
    echo "<h3 style='color: red;'>❌ database.sql file not found</h3>";
}

$conn->close();
?>
