<?php
// Comprehensive Image Upload Debug Tool
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Image Upload Debug Tool</h1>";

// Step 1: Check database connection and data
echo "<h2>📊 Step 1: Database Check</h2>";
try {
    include 'includes/db.php';
    echo "<p style='color: green;'>✅ Database connection successful</p>";
    
    $result = $conn->query("SELECT * FROM about_section LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $about = $result->fetch_assoc();
        echo "<h3>Current About Section Data:</h3>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Field</th><th>Value</th></tr>";
        foreach ($about as $key => $value) {
            echo "<tr><td><strong>$key</strong></td><td>$value</td></tr>";
        }
        echo "</table>";
        
        $current_image = $about['profile_image'];
        echo "<h3>Image Analysis:</h3>";
        echo "<p><strong>Database image name:</strong> $current_image</p>";
        
        if (!empty($current_image)) {
            $image_path = 'assets/images/' . $current_image;
            $full_path = __DIR__ . '/' . $image_path;
            
            echo "<p><strong>Relative path:</strong> $image_path</p>";
            echo "<p><strong>Full path:</strong> $full_path</p>";
            echo "<p><strong>File exists:</strong> " . (file_exists($full_path) ? '✅ Yes' : '❌ No') . "</p>";
            echo "<p><strong>File readable:</strong> " . (is_readable($full_path) ? '✅ Yes' : '❌ No') . "</p>";
            
            if (file_exists($full_path)) {
                $file_size = filesize($full_path);
                echo "<p><strong>File size:</strong> $file_size bytes</p>";
                echo "<p><strong>Image preview:</strong></p>";
                echo "<img src='$image_path' style='max-width: 200px; border: 2px solid #007bff; border-radius: 8px;'>";
            } else {
                echo "<p style='color: red;'>❌ Image file not found on disk!</p>";
            }
        } else {
            echo "<p style='color: orange;'>⚠️ No image name in database</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ No data in about_section table</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}

// Step 2: Check directory structure
echo "<h2>📁 Step 2: Directory Check</h2>";
$upload_dir = 'assets/images/';
$full_dir = __DIR__ . '/' . $upload_dir;

echo "<p><strong>Directory path:</strong> $full_dir</p>";
echo "<p><strong>Directory exists:</strong> " . (file_exists($full_dir) ? '✅ Yes' : '❌ No') . "</p>";
echo "<p><strong>Directory writable:</strong> " . (is_writable($full_dir) ? '✅ Yes' : '❌ No') . "</p>";

if (!file_exists($full_dir)) {
    echo "<p style='color: orange;'>⚠️ Creating directory...</p>";
    if (mkdir($full_dir, 0777, true)) {
        echo "<p style='color: green;'>✅ Directory created</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create directory</p>";
    }
}

// List files in directory
if (file_exists($full_dir)) {
    echo "<h3>Files in assets/images/:</h3>";
    $files = scandir($full_dir);
    if (count($files) > 2) {
        echo "<ul>";
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                $file_path = $full_dir . $file;
                $file_size = filesize($file_path);
                echo "<li><strong>$file</strong> ($file_size bytes)</li>";
            }
        }
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>⚠️ No files in directory</p>";
    }
}

// Step 3: Test upload with detailed logging
echo "<h2>📤 Step 3: Upload Test</h2>";
if ($_POST && isset($_FILES['test_image'])) {
    echo "<h3>Upload Attempt Details:</h3>";
    $file = $_FILES['test_image'];
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Property</th><th>Value</th></tr>";
    echo "<tr><td>Name</td><td>" . $file['name'] . "</td></tr>";
    echo "<tr><td>Type</td><td>" . $file['type'] . "</td></tr>";
    echo "<tr><td>Size</td><td>" . $file['size'] . " bytes</td></tr>";
    echo "<tr><td>Temp Name</td><td>" . $file['tmp_name'] . "</td></tr>";
    echo "<tr><td>Error Code</td><td>" . $file['error'] . "</td></tr>";
    echo "</table>";
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        
        echo "<p><strong>File extension:</strong> $ext</p>";
        echo "<p><strong>Allowed:</strong> " . (in_array($ext, $allowed) ? '✅ Yes' : '❌ No') . "</p>";
        
        if (in_array($ext, $allowed)) {
            $filename = 'profile-' . time() . '.' . $ext;
            $destination = $full_dir . $filename;
            
            echo "<p><strong>Destination:</strong> $destination</p>";
            echo "<p><strong>Temp file exists:</strong> " . (file_exists($file['tmp_name']) ? '✅ Yes' : '❌ No') . "</p>";
            
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                echo "<p style='color: green;'>✅ File moved successfully!</p>";
                echo "<p><strong>New filename:</strong> $filename</p>";
                
                // Update database
                try {
                    $conn->query("UPDATE about_section SET profile_image = '$filename' WHERE id = 1");
                    echo "<p style='color: green;'>✅ Database updated!</p>";
                    
                    // Show the uploaded image
                    echo "<p><strong>Uploaded image preview:</strong></p>";
                    echo "<img src='assets/images/$filename' style='max-width: 200px; border: 2px solid #28a745; border-radius: 8px;'>";
                    
                } catch (Exception $e) {
                    echo "<p style='color: red;'>❌ Database update failed: " . $e->getMessage() . "</p>";
                }
            } else {
                echo "<p style='color: red;'>❌ Failed to move file!</p>";
                echo "<p>Check directory permissions and disk space.</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ File type not allowed!</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Upload error code: " . $file['error'] . "</p>";
        $error_codes = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload stopped by PHP extension'
        ];
        if (isset($error_codes[$file['error']])) {
            echo "<p><strong>Error description:</strong> " . $error_codes[$file['error']] . "</p>";
        }
    }
}

// Step 4: Check About page image path
echo "<h2>🌐 Step 4: About Page Image Path Check</h2>";
echo "<p>The About page looks for images at: <code>assets/images/<?php echo htmlspecialchars($about['profile_image'] ?? 'default'); ?></code></p>";

// Upload form
echo "<h2>📤 Upload Test Form</h2>";
echo "<form method='post' enctype='multipart/form-data' style='border: 2px solid #007bff; padding: 20px; border-radius: 8px;'>";
echo "<h3>Upload a Test Image</h3>";
echo "<input type='file' name='test_image' accept='image/*' required style='margin: 10px 0;'><br>";
echo "<button type='submit' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Upload & Debug</button>";
echo "</form>";

echo "<hr>";
echo "<div style='text-align: center; margin: 20px 0;'>";
echo "<a href='about.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 0 10px;'>👁️ View About Page</a>";
echo "<a href='admin/manage-about.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 0 10px;'>⚙️ Admin Panel</a>";
echo "</div>";

echo "<h2>🔧 Quick Fixes</h2>";
echo "<ol>";
echo "<li><strong>If image exists but not showing:</strong> Check file permissions and path</li>";
echo "<li><strong>If upload fails:</strong> Check directory permissions (should be 777)</li>";
echo "<li><strong>If database empty:</strong> Create default data</li>";
echo "<li><strong>If file path wrong:</strong> Update database with correct filename</li>";
echo "</ol>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Image Upload Debug</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #007bff; border-bottom: 3px solid #007bff; padding-bottom: 10px; }
        h2 { color: #28a745; margin-top: 30px; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
        th { background-color: #f8f9fa; }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
    </style>
</head>
</html>
