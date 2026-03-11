<?php
include 'includes/db.php';

echo "<h2>🔍 Check Projects Status</h2>";

try {
    $sql = "SELECT * FROM projects";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        echo "<p style='color: green;'>✅ Found " . $result->num_rows . " project(s) in database</p>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Title</th><th>Description</th></tr>";
        
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['title'] . "</td>";
            echo "<td>" . $row['short_description'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<p style='color: orange;'>⚠️ Since you have projects, the 'No Projects Yet' section will NOT appear on the Projects page.</p>";
    } else {
        echo "<p style='color: red;'>❌ No projects found in database</p>";
        echo "<p style='color: green;'>✅ The 'No Projects Yet' section SHOULD appear on the Projects page.</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<a href='projects.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>👁️ View Projects Page</a>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Check Projects</title>
</head>
</html>
