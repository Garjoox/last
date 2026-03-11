<?php
// Check admin user directly
echo "<h2>🔍 Check Admin User</h2>";

$conn = new mysqli('localhost', 'root', '', 'portfolio_db');

if ($conn->connect_error) {
    die("Cannot connect: " . $conn->connect_error);
}

// Check if admins table exists
$tables = $conn->query("SHOW TABLES LIKE 'admins'");
if ($tables->num_rows == 0) {
    echo "<p style='color: red;'>❌ Admins table doesn't exist</p>";
    
    // Create it
    $sql = "CREATE TABLE admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);
    echo "<p style='color: green;'>✅ Created admins table</p>";
}

// Insert admin if not exists
$conn->query("INSERT IGNORE INTO admins (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')");

// Check admin user
$result = $conn->query("SELECT * FROM admins WHERE username = 'admin'");
if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✅ Admin user exists!</p>";
    echo "<p><a href='admin/login.php'>🔐 Try Login (admin/admin123)</a></p>";
} else {
    echo "<p style='color: red;'>❌ Admin user not found</p>";
}

$conn->close();
?>
