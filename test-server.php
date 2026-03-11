<?php
echo "<h1>Server Test</h1>";
echo "<p>PHP is working!</p>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";

// Test database connection
try {
    include 'includes/db.php';
    echo "<p style='color: green;'>✅ Database connection successful</p>";
    
    // Test about_section table
    $result = $conn->query("SELECT COUNT(*) as count FROM about_section");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p style='color: green;'>✅ about_section table has " . $row['count'] . " records</p>";
    } else {
        echo "<p style='color: red;'>❌ Error querying about_section table</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test file upload directory
$upload_dir = 'assets/images/';
if (file_exists($upload_dir)) {
    echo "<p style='color: green;'>✅ Upload directory exists</p>";
    if (is_writable($upload_dir)) {
        echo "<p style='color: green;'>✅ Upload directory is writable</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Upload directory is not writable</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠️ Upload directory does not exist</p>";
}

echo "<hr>";
echo "<p><a href='about.php'>About Page</a> | <a href='admin/manage-about.php'>Admin Panel</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Server Test</title>
</head>
<body>
</body>
</html>
