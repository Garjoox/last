<?php
// Comprehensive Image Upload Fix for About Section
include 'includes/db.php';

echo "<h1>🔧 About Section Image Upload Fix</h1>";
echo "<p>This script will diagnose and fix all image upload issues.</p>";

// Step 1: Check and fix database structure
echo "<h2>📊 Step 1: Database Structure Check</h2>";

// Check if about_section table exists
$result = $conn->query("SHOW TABLES LIKE 'about_section'");
if ($result && $result->num_rows > 0) {
    echo "<p style='color: green;'>✅ about_section table exists</p>";
    
    // Check if profile_image column exists
    $result = $conn->query("SHOW COLUMNS FROM about_section LIKE 'profile_image'");
    if ($result && $result->num_rows > 0) {
        echo "<p style='color: green;'>✅ profile_image column exists</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Adding profile_image column...</p>";
        $conn->query("ALTER TABLE about_section ADD COLUMN profile_image VARCHAR(255) DEFAULT 'ahmed-mahamud.jpg' AFTER description");
        echo "<p style='color: green;'>✅ profile_image column added</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Creating about_section table...</p>";
    $conn->query("
        CREATE TABLE about_section (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL DEFAULT 'About Me',
            subtitle TEXT DEFAULT 'Passionate database professional with expertise in data analysis and business intelligence',
            description TEXT NOT NULL,
            profile_image VARCHAR(255) DEFAULT 'ahmed-mahamud.jpg',
            experience_years INT DEFAULT 10,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    echo "<p style='color: green;'>✅ about_section table created</p>";
}

// Step 2: Check and fix directory structure
echo "<h2>📁 Step 2: Directory Structure Check</h2>";

$upload_dir = 'assets/images/';
$full_path = __DIR__ . '/' . $upload_dir;

if (!file_exists($full_path)) {
    echo "<p style='color: orange;'>⚠️ Creating assets/images directory...</p>";
    if (mkdir($full_path, 0777, true)) {
        echo "<p style='color: green;'>✅ Directory created successfully</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create directory</p>";
    }
} else {
    echo "<p style='color: green;'>✅ assets/images directory exists</p>";
}

// Check permissions
if (is_writable($full_path)) {
    echo "<p style='color: green;'>✅ Directory is writable</p>";
} else {
    echo "<p style='color: red;'>❌ Directory is not writable - attempting to fix...</p>";
    if (chmod($full_path, 0777)) {
        echo "<p style='color: green;'>✅ Directory permissions fixed</p>";
    } else {
        echo "<p style='color: red;'>❌ Could not fix permissions. Please manually set to 777.</p>";
    }
}

// Step 3: Check PHP upload settings
echo "<h2>⚙️ Step 3: PHP Upload Settings Check</h2>";

$max_file_size = ini_get('upload_max_filesize');
$max_post_size = ini_get('post_max_size');
$memory_limit = ini_get('memory_limit');
$file_uploads = ini_get('file_uploads');

echo "<p>📏 Max file size: <strong>$max_file_size</strong></p>";
echo "<p>📏 Max POST size: <strong>$max_post_size</strong></p>";
echo "<p>🧠 Memory limit: <strong>$memory_limit</strong></p>";
echo "<p>📤 File uploads: <strong>$file_uploads</strong></p>";

if ($file_uploads !== '1') {
    echo "<p style='color: red;'>❌ File uploads are disabled in PHP configuration</p>";
} else {
    echo "<p style='color: green;'>✅ File uploads are enabled</p>";
}

// Step 4: Check if default image exists
echo "<h2>🖼️ Step 4: Default Image Check</h2>";

$default_image = $full_path . 'ahmed-mahamud.jpg';
if (file_exists($default_image)) {
    echo "<p style='color: green;'>✅ Default image exists</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Creating default placeholder image...</p>";
    
    // Create a simple placeholder
    $img = imagecreatetruecolor(400, 400);
    $bg = imagecolorallocate($img, 30, 60, 114); // #1e3c72
    $text = imagecolorallocate($img, 255, 255, 255);
    imagefill($img, 0, 0, $bg);
    
    // Add text
    $text_str = "Profile Photo";
    $font = 5;
    $text_width = imagefontwidth($font) * strlen($text_str);
    $text_height = imagefontheight($font);
    $x = (400 - $text_width) / 2;
    $y = (400 - $text_height) / 2;
    imagestring($img, $font, $x, $y, $text_str, $text);
    
    if (imagejpeg($img, $default_image, 90)) {
        echo "<p style='color: green;'>✅ Default placeholder image created</p>";
    } else {
        echo "<p style='color: red;'>❌ Could not create placeholder image</p>";
    }
    imagedestroy($img);
}

// Step 5: Insert default data if needed
echo "<h2>📝 Step 5: Default Data Check</h2>";

$result = $conn->query("SELECT COUNT(*) as count FROM about_section");
$row = $result->fetch_assoc();
if ($row['count'] == 0) {
    echo "<p style='color: orange;'>⚠️ Inserting default data...</p>";
    $conn->query("
        INSERT INTO about_section (title, subtitle, description, profile_image, experience_years) 
        VALUES (
            'About Me',
            'Passionate database professional transforming data into insights',
            'With over 10 years of experience in database architecture and data analysis, I specialize in creating robust, scalable solutions that drive business growth and innovation.',
            'ahmed-mahamud.jpg',
            10
        )
    ");
    echo "<p style='color: green;'>✅ Default data inserted</p>";
} else {
    echo "<p style='color: green;'>✅ Data exists in database</p>";
}

// Step 6: Test upload functionality
echo "<h2>🧪 Step 6: Upload Test</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['test_upload'])) {
    echo "<h3>Upload Test Results:</h3>";
    
    if ($_FILES['test_upload']['error'] === UPLOAD_ERR_OK) {
        $file_info = pathinfo($_FILES['test_upload']['name']);
        $file_extension = strtolower($file_info['extension']);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        echo "<p>📁 Original filename: " . $_FILES['test_upload']['name'] . "</p>";
        echo "<p>📏 File size: " . $_FILES['test_upload']['size'] . " bytes</p>";
        echo "<p>📄 File type: " . $_FILES['test_upload']['type'] . "</p>";
        echo "<p>🏷️ Extension: $file_extension</p>";
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'test-upload-' . time() . '.' . $file_extension;
            $upload_path = $full_path . $new_filename;
            
            if (move_uploaded_file($_FILES['test_upload']['tmp_name'], $upload_path)) {
                echo "<p style='color: green;'>✅ Upload successful!</p>";
                echo "<p>📍 Saved as: $new_filename</p>";
                echo "<p>🔗 Full path: $upload_path</p>";
                
                // Update database
                $conn->query("UPDATE about_section SET profile_image = '$new_filename' WHERE id = 1");
                echo "<p style='color: green;'>✅ Database updated with new image</p>";
                
                // Display image
                echo "<img src='$upload_dir$new_filename' style='max-width: 200px; border: 2px solid #1e3c72; border-radius: 8px; margin: 10px 0;'>";
            } else {
                echo "<p style='color: red;'>❌ Failed to move uploaded file</p>";
                echo "<p>🔍 Debug info:</p>";
                echo "<ul>";
                echo "<li>Temp file: " . $_FILES['test_upload']['tmp_name'] . "</li>";
                echo "<li>Destination: $upload_path</li>";
                echo "<li>Directory exists: " . (file_exists($full_path) ? 'Yes' : 'No') . "</li>";
                echo "<li>Directory writable: " . (is_writable($full_path) ? 'Yes' : 'No') . "</li>";
                echo "</ul>";
            }
        } else {
            echo "<p style='color: red;'>❌ Invalid file type. Allowed: " . implode(', ', $allowed_extensions) . "</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Upload error: " . $_FILES['test_upload']['error'] . "</p>";
        $error_codes = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE in form',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload stopped by PHP extension'
        ];
        if (isset($error_codes[$_FILES['test_upload']['error']])) {
            echo "<p>📝 Error description: " . $error_codes[$_FILES['test_upload']['error']] . "</p>";
        }
    }
}

// Step 7: Display current data
echo "<h2>📊 Step 7: Current About Section Data</h2>";

$result = $conn->query("SELECT * FROM about_section LIMIT 1");
if ($result && $result->num_rows > 0) {
    $about = $result->fetch_assoc();
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
    echo "<tr style='background: #1e3c72; color: white;'><th>Field</th><th>Value</th></tr>";
    foreach ($about as $key => $value) {
        echo "<tr><td><strong>$key</strong></td><td>$value</td></tr>";
    }
    echo "</table>";
    
    if (!empty($about['profile_image'])) {
        $image_path = $upload_dir . $about['profile_image'];
        $full_image_path = $full_path . $about['profile_image'];
        echo "<h3>Current Profile Image:</h3>";
        if (file_exists($full_image_path)) {
            echo "<p style='color: green;'>✅ Image file exists: $image_path</p>";
            echo "<img src='$image_path' style='max-width: 200px; border: 2px solid #1e3c72; border-radius: 8px; margin: 10px 0;'>";
        } else {
            echo "<p style='color: red;'>❌ Image file not found: $full_image_path</p>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ No data found in about_section table</p>";
}

// Upload test form
echo "<h2>📤 Test Upload Form</h2>";
echo "<form method='post' enctype='multipart/form-data' style='border: 2px solid #1e3c72; padding: 20px; border-radius: 8px; background: #f8f9fa;'>";
echo "<h3>Upload a Test Image</h3>";
echo "<p>Select an image to test the upload functionality:</p>";
echo "<input type='file' name='test_upload' accept='image/*' required style='margin: 10px 0;'><br>";
echo "<input type='submit' value='Test Upload' style='background: #1e3c72; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>";
echo "</form>";

echo "<hr>";
echo "<div style='text-align: center; margin: 20px 0;'>";
echo "<a href='admin/manage-about.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 0 10px;'>📝 Go to Admin Panel</a>";
echo "<a href='about.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 0 10px;'>👁️ View About Page</a>";
echo "</div>";

echo "<h2>🔧 Additional Fixes</h2>";
echo "<p>If the upload still doesn't work, try these additional steps:</p>";
echo "<ol>";
echo "<li><strong>Check .htaccess file:</strong> Ensure there are no upload restrictions</li>";
echo "<li><strong>PHP Configuration:</strong> Verify php.ini settings on your server</li>";
echo "<li><strong>Folder Permissions:</strong> Make sure assets/images/ has 777 permissions</li>";
echo "<li><strong>File Size:</strong> Keep images under 2MB for best results</li>";
echo "</ol>";

// Create .htaccess file if needed
$htaccess_file = __DIR__ . '/.htaccess';
if (!file_exists($htaccess_file)) {
    $htaccess_content = "
# Enable file uploads
php_value file_uploads On
php_value upload_max_filesize 10M
php_value post_max_size 10M
php_value memory_limit 256M

# Directory permissions
<Directory 'assets/images'>
    Options Indexes FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
";
    file_put_contents($htaccess_file, $htaccess_content);
    echo "<p style='color: green;'>✅ .htaccess file created with upload settings</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Upload Fix</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        h1 { color: #1e3c72; border-bottom: 3px solid #1e3c72; padding-bottom: 10px; }
        h2 { color: #2a5298; margin-top: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 5px; }
        .btn:hover { background: #0056b3; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #1e7e34; }
    </style>
</head>
</html>
