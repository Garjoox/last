<?php
// Quick Image Fix - One-Click Solution
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>⚡ Quick Image Fix</h1>";

try {
    include 'includes/db.php';
    
    // Step 1: Ensure about_section table has data
    $result = $conn->query("SELECT COUNT(*) as count FROM about_section");
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        echo "<p style='color: orange;'>⚠️ Creating default data...</p>";
        $conn->query("INSERT INTO about_section (title, subtitle, description, profile_image, experience_years) VALUES ('About Me', 'Professional Database Expert', 'Description here', 'ahmed-mahamud.jpg', 10)");
        echo "<p style='color: green;'>✅ Default data created</p>";
    }
    
    // Step 2: Create directory if missing
    $upload_dir = 'assets/images/';
    $full_dir = __DIR__ . '/' . $upload_dir;
    
    if (!file_exists($full_dir)) {
        mkdir($full_dir, 0777, true);
        echo "<p style='color: green;'>✅ Directory created</p>";
    }
    
    // Step 3: Create default image if missing
    $default_image = $full_dir . 'ahmed-mahamud.jpg';
    if (!file_exists($default_image)) {
        echo "<p style='color: orange;'>⚠️ Creating default image...</p>";
        
        // Create a simple placeholder image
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
            echo "<p style='color: green;'>✅ Default image created</p>";
        } else {
            echo "<p style='color: red;'>❌ Could not create default image</p>";
        }
        imagedestroy($img);
    }
    
    // Step 4: Handle image upload
    if ($_POST && isset($_FILES['image'])) {
        $file = $_FILES['image'];
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                $filename = 'profile-' . time() . '.' . $ext;
                
                if (move_uploaded_file($file['tmp_name'], $full_dir . $filename)) {
                    // Update database
                    $conn->query("UPDATE about_section SET profile_image = '$filename' WHERE id = 1");
                    echo "<p style='color: green;'>✅ Image uploaded and database updated!</p>";
                    echo "<p><strong>New image:</strong> $filename</p>";
                    
                    // Show uploaded image
                    echo "<img src='assets/images/$filename' style='max-width: 200px; border: 2px solid #28a745; border-radius: 8px; margin: 10px 0;'>";
                    
                    // Refresh to show new image
                    echo "<script>setTimeout(() => window.location.reload(), 2000);</script>";
                } else {
                    echo "<p style='color: red;'>❌ Upload failed - check directory permissions</p>";
                }
            } else {
                echo "<p style='color: red;'>❌ Invalid file type - use JPG, PNG, or GIF</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ Upload error: " . $file['error'] . "</p>";
        }
    }
    
    // Step 5: Show current status
    $result = $conn->query("SELECT * FROM about_section LIMIT 1");
    $about = $result->fetch_assoc();
    
    echo "<h2>📊 Current Status</h2>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Setting</th><th>Value</th></tr>";
    echo "<tr><td>Database Image</td><td>" . $about['profile_image'] . "</td></tr>";
    echo "<tr><td>File Exists</td><td>" . (file_exists($full_dir . $about['profile_image']) ? '✅ Yes' : '❌ No') . "</td></tr>";
    echo "<tr><td>Directory</td><td>" . $upload_dir . "</td></tr>";
    echo "<tr><td>Directory Writable</td><td>" . (is_writable($full_dir) ? '✅ Yes' : '❌ No') . "</td></tr>";
    echo "</table>";
    
    // Show current image
    if (file_exists($full_dir . $about['profile_image'])) {
        echo "<h3>Current Profile Image:</h3>";
        echo "<img src='assets/images/" . $about['profile_image'] . "' style='max-width: 200px; border: 2px solid #007bff; border-radius: 8px;'>";
    }
    
    // Upload form
    echo "<h2>📤 Upload New Image</h2>";
    echo "<form method='post' enctype='multipart/form-data' style='border: 2px solid #007bff; padding: 20px; border-radius: 8px;'>";
    echo "<input type='file' name='image' accept='image/*' required style='margin: 10px 0;'><br>";
    echo "<button type='submit' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Upload Image</button>";
    echo "</form>";
    
    echo "<div style='text-align: center; margin: 20px 0;'>";
    echo "<a href='about.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 0 10px;'>👁️ View About Page</a>";
    echo "<a href='debug-image-upload.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 0 10px;'>🔍 Advanced Debug</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quick Image Fix</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #007bff; }
        h2 { color: #28a745; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { padding: 8px; border: 1px solid #ddd; }
        th { background: #f8f9fa; }
    </style>
</head>
</html>
