<?php
// Image Upload Fix and Diagnostic Script
include 'includes/db.php';

echo "<h2>Image Upload Diagnostic and Fix</h2>";

// 1. Check if about_section table exists and has profile_image column
echo "<h3>1. Checking Database Structure</h3>";
$result = $conn->query("DESCRIBE about_section");
if ($result) {
    echo "<p style='color: green;'>✓ about_section table exists</p>";
    $columns = [];
    while ($row = $result->fetch_assoc()) {
        $columns[] = $row['Field'];
    }
    echo "<p>Columns: " . implode(', ', $columns) . "</p>";
    
    if (in_array('profile_image', $columns)) {
        echo "<p style='color: green;'>✓ profile_image column exists</p>";
    } else {
        echo "<p style='color: red;'>✗ profile_image column missing - Adding it...</p>";
        $conn->query("ALTER TABLE about_section ADD COLUMN profile_image VARCHAR(255) DEFAULT 'ahmed-mahamud.jpg' AFTER description");
        echo "<p style='color: green;'>✓ profile_image column added</p>";
    }
} else {
    echo "<p style='color: red;'>✗ about_section table missing - Creating it...</p>";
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
    echo "<p style='color: green;'>✓ about_section table created</p>";
}

// 2. Check if assets/images directory exists and is writable
echo "<h3>2. Checking Directory Permissions</h3>";
$upload_dir = 'assets/images/';
if (!file_exists($upload_dir)) {
    echo "<p style='color: orange;'>⚠ assets/images directory doesn't exist - Creating it...</p>";
    if (mkdir($upload_dir, 0777, true)) {
        echo "<p style='color: green;'>✓ assets/images directory created</p>";
    } else {
        echo "<p style='color: red;'>✗ Failed to create assets/images directory</p>";
    }
} else {
    echo "<p style='color: green;'>✓ assets/images directory exists</p>";
}

if (is_writable($upload_dir)) {
    echo "<p style='color: green;'>✓ assets/images directory is writable</p>";
} else {
    echo "<p style='color: red;'>✗ assets/images directory is not writable - Attempting to fix permissions...</p>";
    if (chmod($upload_dir, 0777)) {
        echo "<p style='color: green;'>✓ Permissions fixed for assets/images directory</p>";
    } else {
        echo "<p style='color: red;'>✗ Could not fix permissions. Please manually set permissions to 777.</p>";
    }
}

// 3. Check if default image exists
echo "<h3>3. Checking Default Image</h3>";
$default_image = $upload_dir . 'ahmed-mahamud.jpg';
if (file_exists($default_image)) {
    echo "<p style='color: green;'>✓ Default image (ahmed-mahamud.jpg) exists</p>";
} else {
    echo "<p style='color: orange;'>⚠ Default image doesn't exist. Creating placeholder...</p>";
    // Create a simple placeholder image
    $placeholder = imagecreatetruecolor(400, 400);
    $bg_color = imagecolorallocate($placeholder, 30, 60, 114); // #1e3c72
    $text_color = imagecolorallocate($placeholder, 255, 255, 255);
    imagefill($placeholder, 0, 0, $bg_color);
    
    // Add text
    $text = "Profile Photo";
    $font_size = 20;
    $angle = 0;
    $x = 200;
    $y = 200;
    
    // Use built-in font
    $text_width = imagefontwidth(5) * strlen($text);
    $text_height = imagefontheight(5);
    $x = (400 - $text_width) / 2;
    $y = (400 - $text_height) / 2;
    
    imagestring($placeholder, 5, $x, $y, $text, $text_color);
    
    if (imagejpeg($placeholder, $default_image, 90)) {
        echo "<p style='color: green;'>✓ Placeholder image created</p>";
    } else {
        echo "<p style='color: red;'>✗ Could not create placeholder image</p>";
    }
    imagedestroy($placeholder);
}

// 4. Insert default data if table is empty
echo "<h3>4. Checking Default Data</h3>";
$result = $conn->query("SELECT COUNT(*) as count FROM about_section");
$row = $result->fetch_assoc();
if ($row['count'] == 0) {
    echo "<p style='color: orange;'>⚠ No data in about_section table - Inserting default data...</p>";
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
    echo "<p style='color: green;'>✓ Default data inserted</p>";
} else {
    echo "<p style='color: green;'>✓ Data exists in about_section table</p>";
}

// 5. Test upload functionality
echo "<h3>5. Testing Upload Functionality</h3>";
echo "<form method='post' enctype='multipart/form-data' style='border: 1px solid #ccc; padding: 20px; margin: 20px 0;'>";
echo "<h4>Test Image Upload</h4>";
echo "<input type='file' name='test_image' accept='image/*' required><br><br>";
echo "<input type='submit' name='test_upload' value='Test Upload' class='btn btn-primary'>";
echo "</form>";

if (isset($_POST['test_upload'])) {
    if (isset($_FILES['test_image']) && $_FILES['test_image']['error'] === UPLOAD_ERR_OK) {
        $file_extension = strtolower(pathinfo($_FILES['test_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $file_name = 'test-upload-' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['test_image']['tmp_name'], $upload_path)) {
                echo "<p style='color: green;'>✓ Upload successful! File saved as: $file_name</p>";
                echo "<p>File path: $upload_path</p>";
                echo "<img src='$upload_path' style='max-width: 200px; border: 1px solid #ccc;'>";
                
                // Update database with test image
                $conn->query("UPDATE about_section SET profile_image = '$file_name' WHERE id = 1");
                echo "<p style='color: green;'>✓ Database updated with new image</p>";
            } else {
                echo "<p style='color: red;'>✗ Upload failed - move_uploaded_file() error</p>";
            }
        } else {
            echo "<p style='color: red;'>✗ Invalid file type. Allowed: JPG, JPEG, PNG, GIF</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Upload error: " . $_FILES['test_image']['error'] . "</p>";
    }
}

// 6. Display current data
echo "<h3>6. Current About Section Data</h3>";
$result = $conn->query("SELECT * FROM about_section LIMIT 1");
if ($result && $result->num_rows > 0) {
    $about = $result->fetch_assoc();
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    foreach ($about as $key => $value) {
        echo "<tr><td>$key</td><td>$value</td></tr>";
    }
    echo "</table>";
    
    if (!empty($about['profile_image'])) {
        $image_path = $upload_dir . $about['profile_image'];
        if (file_exists($image_path)) {
            echo "<p style='color: green;'>✓ Profile image exists: $image_path</p>";
            echo "<img src='$image_path' style='max-width: 200px; border: 1px solid #ccc; margin: 10px 0;'>";
        } else {
            echo "<p style='color: red;'>✗ Profile image not found: $image_path</p>";
        }
    }
} else {
    echo "<p style='color: red;'>✗ No data found</p>";
}

echo "<hr>";
echo "<p><a href='admin/manage-about.php'>Go to Admin Panel</a> | <a href='about.php'>View About Page</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Image Upload Fix</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .btn { padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border: none; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        table { margin: 10px 0; }
        th, td { padding: 8px; text-align: left; }
    </style>
</head>
</html>
