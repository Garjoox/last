<?php
// Test yule_db database and admin login
echo "<h2>🔧 Testing yule_db Database</h2>";

// Start session
session_start();

// Test database connection
$conn = new mysqli('localhost', 'root', '', 'yule_db');

if ($conn->connect_error) {
    die("<h3 style='color: red;'>❌ Cannot connect to yule_db: " . $conn->connect_error . "</h3>");
}

echo "<h3 style='color: green;'>✅ Connected to yule_db</h3>";

// Check if admin table exists
$result = $conn->query("SHOW TABLES LIKE 'admins'");
if ($result->num_rows == 0) {
    echo "<p style='color: red;'>❌ Admins table doesn't exist</p>";
    
    // Create admin table
    $sql = "CREATE TABLE admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✅ Created admins table</p>";
    }
} else {
    echo "<p style='color: green;'>✅ Admins table exists</p>";
}

// Check if admin user exists
$result = $conn->query("SELECT * FROM admins WHERE username = 'admin'");
if ($result->num_rows == 0) {
    echo "<p style='color: red;'>❌ Admin user doesn't exist</p>";
    
    // Create admin user
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO admins (username, password) VALUES ('admin', '$password')";
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✅ Created admin user (admin/admin123)</p>";
    }
} else {
    echo "<p style='color: green;'>✅ Admin user exists</p>";
}

// Test login
$result = $conn->query("SELECT * FROM admins WHERE username = 'admin'");
if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    
    if (password_verify('admin123', $admin['password'])) {
        echo "<p style='color: green;'>✅ Login test successful!</p>";
        
        // Set session variables
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['login_time'] = time();
        
        echo "<p style='color: green;'>✅ Session variables set</p>";
        echo "<p>Admin ID: " . $_SESSION['admin_id'] . "</p>";
        echo "<p>Admin Username: " . $_SESSION['admin_username'] . "</p>";
        
    } else {
        echo "<p style='color: red;'>❌ Password verification failed</p>";
    }
}

echo "<hr>";
echo "<h3>🎯 Test Admin Dashboard:</h3>";
echo "<p><a href='admin/dashboard.php' style='color: blue; font-size: 18px; font-weight: bold;'>🔐 Go to Admin Dashboard</a></p>";
echo "<p><a href='admin/login.php' style='color: blue;'>🔐 Login Page (admin/admin123)</a></p>";

$conn->close();
?>
