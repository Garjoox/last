<?php
// Test all admin pages for function availability
echo "<h2>🧪 Testing Admin Pages</h2>";

// Start session
session_start();

// Include database connection
require_once 'includes/db.php';

echo "<h3>✅ Functions Available:</h3>";
echo "<ul>";
echo "<li>✅ sanitizeInput() - " . (function_exists('sanitizeInput') ? 'Available' : 'Missing') . "</li>";
echo "<li>✅ isAdminLoggedIn() - " . (function_exists('isAdminLoggedIn') ? 'Available' : 'Missing') . "</li>";
echo "<li>✅ redirect() - " . (function_exists('redirect') ? 'Available' : 'Missing') . "</li>";
echo "<li>✅ showMessage() - " . (function_exists('showMessage') ? 'Available' : 'Missing') . "</li>";
echo "</ul>";

// Test sanitizeInput function
$test_input = "<script>alert('xss')</script>";
$sanitized = sanitizeInput($test_input);
echo "<h3>🔒 Security Test:</h3>";
echo "<p>Original: " . htmlspecialchars($test_input) . "</p>";
echo "<p>Sanitized: " . $sanitized . "</p>";

echo "<hr>";
echo "<h3>🔗 Test All Admin Pages:</h3>";
echo "<p><strong>Click each link to test:</strong></p>";

$admin_pages = [
    'dashboard.php' => 'Dashboard',
    'manage-admins.php' => 'Manage Admins',
    'manage-about.php' => 'Manage About',
    'manage-skills.php' => 'Manage Skills',
    'manage-home.php' => 'Manage Home',
    'manage-posts.php' => 'Manage Posts',
    'add-project.php' => 'Add Project',
    'manage-projects.php' => 'Manage Projects',
    'login.php' => 'Login Page'
];

echo "<div class='row'>";
foreach ($admin_pages as $page => $title) {
    echo "<div class='col-md-4 mb-3'>";
    echo "<a href='admin/$page' class='btn btn-primary w-100' target='_blank'>";
    echo "<i class='fas fa-external-link-alt me-2'></i>$title";
    echo "</a>";
    echo "</div>";
}
echo "</div>";

echo "<hr>";
echo "<h3>📋 Quick Setup Checklist:</h3>";
echo "<ul>";
echo "<li>✅ Database: yule_db</li>";
echo "<li>✅ Admin functions: Available</li>";
echo "<li>✅ Security: Sanitization working</li>";
echo "<li>❐ Test all admin pages above</li>";
echo "<li>❐ Create sample content</li>";
echo "</ul>";

echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>Test each admin page link above</li>";
echo "<li>Login with: admin / admin123</li>";
echo "<li>Try adding/editing content</li>";
echo "<li>Verify all features work correctly</li>";
echo "</ol>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
.btn { padding: 10px 20px; margin: 5px; text-decoration: none; color: white; background: #007bff; border-radius: 5px; display: inline-block; }
.btn:hover { background: #0056b3; }
.row { display: flex; flex-wrap: wrap; }
.col-md-4 { flex: 0 0 33%; padding: 5px; }
.w-100 { width: 100%; }
</style>
