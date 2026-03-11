<?php
// Test Admin Upload Functionality
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🧪 Admin Upload Test</h1>";

try {
    include 'includes/db.php';
    
    // Test 1: Check current database state
    echo "<h2>📊 Current Database State</h2>";
    $result = $conn->query("SELECT * FROM about_section LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $about = $result->fetch_assoc();
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Field</th><th>Value</th></tr>";
        foreach ($about as $key => $value) {
            echo "<tr><td><strong>$key</strong></td><td>$value</td></tr>";
        }
        echo "</table>";
        
        // Check if image file exists
        $image_path = 'assets/images/' . $about['profile_image'];
        echo "<p><strong>Image file:</strong> $image_path</p>";
        echo "<p><strong>File exists:</strong> " . (file_exists($image_path) ? '✅ Yes' : '❌ No') . "</p>";
        
        if (file_exists($image_path)) {
            echo "<img src='$image_path' style='max-width: 200px; border: 2px solid #007bff; border-radius: 8px;'>";
        }
    } else {
        echo "<p style='color: red;'>❌ No data in database</p>";
    }
    
    // Test 2: Simulate admin upload
    echo "<h2>📤 Simulate Admin Upload</h2>";
    if ($_POST && isset($_FILES['profile_image'])) {
        $title = $_POST['title'] ?? 'Test Title';
        $subtitle = $_POST['subtitle'] ?? 'Test Subtitle';
        $description = $_POST['description'] ?? 'Test Description';
        $experience_years = (int)($_POST['experience_years'] ?? 10);
        
        echo "<h3>Upload Processing:</h3>";
        
        // Handle image upload (same logic as admin)
        $profile_image = '';
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'assets/images/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                $file_name = 'about-profile-' . time() . '.' . $file_extension;
                $upload_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_path)) {
                    $profile_image = $file_name;
                    echo "<p style='color: green;'>✅ File uploaded: $file_name</p>";
                } else {
                    echo "<p style='color: red;'>❌ File upload failed</p>";
                }
            } else {
                echo "<p style='color: red;'>❌ Invalid file type</p>";
            }
        }
        
        // Update database (same logic as admin)
        if ($profile_image) {
            $sql = "UPDATE about_section SET title = ?, subtitle = ?, description = ?, experience_years = ?, profile_image = ? WHERE id = 1";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssis", $title, $subtitle, $description, $experience_years, $profile_image);
            
            if ($stmt->execute()) {
                echo "<p style='color: green;'>✅ Database updated successfully!</p>";
                echo "<script>setTimeout(() => window.location.reload(), 2000);</script>";
            } else {
                echo "<p style='color: red;'>❌ Database update failed: " . $stmt->error . "</p>";
            }
            $stmt->close();
        }
    }
    
    // Test 3: Upload form
    echo "<h2>📤 Test Upload Form</h2>";
    echo "<form method='post' enctype='multipart/form-data' style='border: 2px solid #007bff; padding: 20px; border-radius: 8px;'>";
    echo "<div class='mb-3'>";
    echo "<label>Title:</label><br>";
    echo "<input type='text' name='title' value='About Me' style='width: 100%; padding: 8px; margin: 5px 0;'><br>";
    echo "</div>";
    
    echo "<div class='mb-3'>";
    echo "<label>Subtitle:</label><br>";
    echo "<input type='text' name='subtitle' value='Professional Database Expert' style='width: 100%; padding: 8px; margin: 5px 0;'><br>";
    echo "</div>";
    
    echo "<div class='mb-3'>";
    echo "<label>Description:</label><br>";
    echo "<textarea name='description' rows='4' style='width: 100%; padding: 8px; margin: 5px 0;'>With over 10 years of experience in database architecture...</textarea><br>";
    echo "</div>";
    
    echo "<div class='mb-3'>";
    echo "<label>Experience Years:</label><br>";
    echo "<input type='number' name='experience_years' value='10' min='0' max='50' style='width: 100%; padding: 8px; margin: 5px 0;'><br>";
    echo "</div>";
    
    echo "<div class='mb-3'>";
    echo "<label>Profile Image:</label><br>";
    echo "<input type='file' name='profile_image' accept='image/*' required style='width: 100%; padding: 8px; margin: 5px 0;'><br>";
    echo "</div>";
    
    echo "<button type='submit' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Upload & Update</button>";
    echo "</form>";
    
    echo "<hr>";
    echo "<div style='text-align: center; margin: 20px 0;'>";
    echo "<a href='admin/manage-about.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 0 10px;'>🔧 Admin Panel</a>";
    echo "<a href='about.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 0 10px;'>👁️ About Page</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Upload Test</title>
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
