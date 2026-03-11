<?php
// Simple Image Upload Fix
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    include 'includes/db.php';
    
    echo "<h1>Simple Upload Fix</h1>";
    
    // Check database
    $result = $conn->query("SELECT * FROM about_section LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $about = $result->fetch_assoc();
        echo "<h2>Current Data:</h2>";
        echo "<pre>";
        print_r($about);
        echo "</pre>";
        
        if (!empty($about['profile_image'])) {
            $image_path = 'assets/images/' . $about['profile_image'];
            if (file_exists($image_path)) {
                echo "<p style='color: green;'>✅ Image exists: $image_path</p>";
                echo "<img src='$image_path' style='max-width: 200px;'>";
            } else {
                echo "<p style='color: red;'>❌ Image missing: $image_path</p>";
            }
        }
    } else {
        echo "<p style='color: orange;'>No data found. Creating default...</p>";
        $conn->query("INSERT INTO about_section (title, subtitle, description, profile_image, experience_years) VALUES ('About Me', 'Professional Database Expert', 'Description here', 'ahmed-mahamud.jpg', 10)");
        echo "<p style='color: green;'>✅ Default data created</p>";
    }
    
    // Check directory
    $upload_dir = 'assets/images/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
        echo "<p style='color: green;'>✅ Directory created</p>";
    }
    
    // Handle upload
    if ($_POST && isset($_FILES['image'])) {
        $file = $_FILES['image'];
        if ($file['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                $filename = 'profile-' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
                    $conn->query("UPDATE about_section SET profile_image = '$filename' WHERE id = 1");
                    echo "<p style='color: green;'>✅ Upload successful: $filename</p>";
                    echo "<img src='$upload_dir$filename' style='max-width: 200px;'>";
                } else {
                    echo "<p style='color: red;'>❌ Upload failed</p>";
                }
            } else {
                echo "<p style='color: red;'>❌ Invalid file type</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ Upload error: " . $file['error'] . "</p>";
        }
    }
    
    echo "<h2>Upload Test:</h2>";
    echo "<form method='post' enctype='multipart/form-data'>";
    echo "<input type='file' name='image' accept='image/*' required>";
    echo "<button type='submit'>Upload</button>";
    echo "</form>";
    
    echo "<p><a href='admin/manage-about.php'>Admin Panel</a> | <a href='about.php'>About Page</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Fix</title>
</head>
<body>
</body>
</html>
