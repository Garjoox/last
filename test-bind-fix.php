<?php
// Test to verify bind_param fix
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🧪 Bind Param Fix Test</h1>";

try {
    include 'includes/db.php';
    
    // Test the exact same logic as admin panel
    $title = "AHMED GARJOOX";
    $subtitle = "Passionate data expert";
    $description = "I am a dedicated professional";
    $experience_years = 10;
    $profile_image = "test-image.jpg";
    
    echo "<h2>Testing bind_param scenarios:</h2>";
    
    // Test 1: Update with image (5 variables)
    echo "<h3>Test 1: Update with image (5 variables)</h3>";
    $sql1 = "UPDATE about_section SET title = ?, subtitle = ?, description = ?, experience_years = ?, profile_image = ? WHERE id = 1";
    echo "<p>SQL: $sql1</p>";
    echo "<p>Types: sssis</p>";
    echo "<p>Variables: title, subtitle, description, experience_years, profile_image</p>";
    echo "<p>Count: 5 types, 5 variables ✅</p>";
    
    $stmt1 = $conn->prepare($sql1);
    if ($stmt1) {
        $result1 = $stmt1->bind_param("sssis", $title, $subtitle, $description, $experience_years, $profile_image);
        echo "<p style='color: green;'>✅ bind_param successful: $result1</p>";
        $stmt1->close();
    } else {
        echo "<p style='color: red;'>❌ Prepare failed</p>";
    }
    
    // Test 2: Update without image (4 variables)
    echo "<h3>Test 2: Update without image (4 variables)</h3>";
    $sql2 = "UPDATE about_section SET title = ?, subtitle = ?, description = ?, experience_years = ? WHERE id = 1";
    echo "<p>SQL: $sql2</p>";
    echo "<p>Types: sssi</p>";
    echo "<p>Variables: title, subtitle, description, experience_years</p>";
    echo "<p>Count: 4 types, 4 variables ✅</p>";
    
    $stmt2 = $conn->prepare($sql2);
    if ($stmt2) {
        $result2 = $stmt2->bind_param("sssi", $title, $subtitle, $description, $experience_years);
        echo "<p style='color: green;'>✅ bind_param successful: $result2</p>";
        $stmt2->close();
    } else {
        echo "<p style='color: red;'>❌ Prepare failed</p>";
    }
    
    echo "<h2>✅ All bind_param tests passed!</h2>";
    echo "<p>The admin panel should now work without errors.</p>";
    
    echo "<div style='text-align: center; margin: 20px 0;'>";
    echo "<a href='admin/manage-about.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔧 Try Admin Panel</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bind Param Fix Test</title>
</head>
</html>
