<?php
// Quick fix for admin login
echo "<h2>🔧 Fix Admin Login</h2>";

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'portfolio_db');

if ($conn->connect_error) {
    die("<h3 style='color: red;'>❌ Cannot connect to database</h3>");
}

echo "<h3 style='color: green;'>✅ Connected to database</h3>";

// Drop existing admin table and recreate
$conn->query("DROP TABLE IF EXISTS admins");

$sql = "CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✅ Admins table recreated</p>";
} else {
    echo "<p style='color: red;'>❌ Error creating table: " . $conn->error . "</p>";
}

// Insert admin user with correct password hash
$password = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT INTO admins (username, password) VALUES ('admin', '$password')";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✅ Admin user created successfully!</p>";
    echo "<p><strong>Username:</strong> admin</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
} else {
    echo "<p style='color: red;'>❌ Error creating admin: " . $conn->error . "</p>";
}

// Test the login
$sql = "SELECT * FROM admins WHERE username = 'admin'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<p style='color: green;'>✅ Admin user found in database!</p>";
    echo "<p>User ID: " . $admin['id'] . "</p>";
    
    if (password_verify('admin123', $admin['password'])) {
        echo "<p style='color: green;'>✅ Password verification successful!</p>";
    } else {
        echo "<p style='color: red;'>❌ Password verification failed!</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Admin user not found!</p>";
}

echo "<hr>";
echo "<h3>🎯 Try Login Again:</h3>";
echo "<p><a href='admin/login.php' style='color: blue; font-size: 18px; font-weight: bold;'>🔐 Go to Login Page</a></p>";
echo "<p>Use: admin / admin123</p>";

$conn->close();
?>
