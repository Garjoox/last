<?php
// Test database connection
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'yule_db';

echo "<h2>Testing Database Connection...</h2>";

// Test MySQL connection first
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("<h3 style='color: red;'>❌ MySQL Connection Failed: " . $conn->connect_error . "</h3>
         <p>Please make sure MySQL is running in XAMPP Control Panel</p>");
} else {
    echo "<h3 style='color: green;'>✅ MySQL Connection Successful!</h3>";
}

// Test database selection
$conn->select_db($database);
if ($conn->error) {
    die("<h3 style='color: red;'>❌ Database 'yule_db' not found: " . $conn->error . "</h3>
         <p>Please import the database.sql file in phpMyAdmin</p>");
} else {
    echo "<h3 style='color: green;'>✅ Database 'yule_db' Found!</h3>";
}

// Test tables
$result = $conn->query("SHOW TABLES");
if ($result->num_rows > 0) {
    echo "<h3 style='color: green;'>✅ Tables Found:</h3>";
    echo "<ul>";
    while($row = $result->fetch_array()) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
    
    // Test sample data
    $projects_result = $conn->query("SELECT COUNT(*) as count FROM projects");
    $projects_count = $projects_result->fetch_assoc()['count'];
    echo "<h3 style='color: green;'>✅ Sample Projects: $projects_count</h3>";
    
    if ($projects_count > 0) {
        echo "<p><a href='index.php' style='color: blue; font-weight: bold;'>👉 Go to Portfolio Website</a></p>";
    }
} else {
    echo "<h3 style='color: red;'>❌ No Tables Found</h3>
         <p>Please import the database.sql file</p>";
}

$conn->close();

echo "<hr>";
echo "<h3>📋 Quick Setup Checklist:</h3>";
echo "<ol>";
echo "<li>✅ XAMPP installed</li>";
echo "<li>❐ Apache started (Start in XAMPP Control Panel)</li>";
echo "<li>❐ MySQL started (Start in XAMPP Control Panel)</li>";
echo "<li>✅ Database 'portfolio_db' created</li>";
echo "<li>❐ database.sql imported</li>";
echo "</ol>";

echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li>Start Apache & MySQL in XAMPP Control Panel</li>";
echo "<li>Import database.sql if not done</li>";
echo "<li>Visit <a href='http://localhost/last/'>http://localhost/last/</a></li>";
echo "<li>Admin login: admin / admin123</li>";
echo "</ul>";
?>
