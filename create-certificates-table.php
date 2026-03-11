<?php
// Create certificates table and sample data
include 'includes/db.php';

echo "<h1>🔧 Create Certificates Table</h1>";

try {
    // Create certificates table
    $create_table_sql = "
    CREATE TABLE IF NOT EXISTS certificates (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        issuer VARCHAR(100) NOT NULL,
        issue_date DATE NOT NULL,
        credential_id VARCHAR(100),
        credential_url TEXT,
        description TEXT,
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    
    if ($conn->query($create_table_sql)) {
        echo "<p style='color: green;'>✅ Certificates table created successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Error creating table: " . $conn->error . "</p>";
    }
    
    // Check if table has data
    $result = $conn->query("SELECT COUNT(*) as count FROM certificates");
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        echo "<p style='color: orange;'>⚠️ Table is empty. Adding sample certificates...</p>";
        
        // Insert sample certificates
        $sample_certificates = [
            [
                'title' => 'Advanced Database Administration',
                'issuer' => 'Microsoft',
                'issue_date' => '2024-01-15',
                'credential_id' => 'MS-DBA-2024',
                'credential_url' => '#',
                'description' => 'Expert-level database administration and optimization techniques',
                'image' => 'microsoft-dba.jpg'
            ],
            [
                'title' => 'Data Science Professional',
                'issuer' => 'IBM',
                'issue_date' => '2023-11-20',
                'credential_id' => 'IBM-DS-2023',
                'credential_url' => '#',
                'description' => 'Comprehensive data science and machine learning fundamentals',
                'image' => 'ibm-data-science.jpg'
            ],
            [
                'title' => 'SQL Database Development',
                'issuer' => 'Oracle',
                'issue_date' => '2023-09-10',
                'credential_id' => 'ORCL-SQL-2023',
                'credential_url' => '#',
                'description' => 'Advanced SQL development and database design principles',
                'image' => 'oracle-sql.jpg'
            ],
            [
                'title' => 'Big Data Analytics',
                'issuer' => 'Cloudera',
                'issue_date' => '2023-07-25',
                'credential_id' => 'CLDR-BDA-2023',
                'credential_url' => '#',
                'description' => 'Big data processing and analytics with Hadoop and Spark',
                'image' => 'cloudera-bigdata.jpg'
            ],
            [
                'title' => 'Python for Data Analysis',
                'issuer' => 'Coursera',
                'issue_date' => '2023-05-18',
                'credential_id' => 'COURS-PYDA-2023',
                'credential_url' => '#',
                'description' => 'Python programming for data analysis and visualization',
                'image' => 'coursera-python.jpg'
            ],
            [
                'title' => 'Database Security',
                'issuer' => 'CompTIA',
                'issue_date' => '2023-03-12',
                'credential_id' => 'CPT-DBSEC-2023',
                'credential_url' => '#',
                'description' => 'Database security best practices and implementation',
                'image' => 'comptia-security.jpg'
            ]
        ];
        
        $stmt = $conn->prepare("INSERT INTO certificates (title, issuer, issue_date, credential_id, credential_url, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        foreach ($sample_certificates as $cert) {
            $stmt->bind_param("sssssss", 
                $cert['title'], 
                $cert['issuer'], 
                $cert['issue_date'], 
                $cert['credential_id'], 
                $cert['credential_url'], 
                $cert['description'], 
                $cert['image']
            );
            
            if ($stmt->execute()) {
                echo "<p style='color: green;'>✅ Added: " . $cert['title'] . "</p>";
            } else {
                echo "<p style='color: red;'>❌ Failed to add: " . $cert['title'] . "</p>";
            }
        }
        $stmt->close();
        
        echo "<p style='color: green;'><strong>✅ Sample certificates added successfully!</strong></p>";
    } else {
        echo "<p style='color: green;'>✅ Table already contains " . $row['count'] . " certificates</p>";
    }
    
    echo "<hr>";
    echo "<h2>📊 Current Certificates:</h2>";
    
    $result = $conn->query("SELECT * FROM certificates ORDER BY issue_date DESC");
    if ($result && $result->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f8f9fa;'><th>ID</th><th>Title</th><th>Issuer</th><th>Issue Date</th><th>Credential ID</th></tr>";
        
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['title'] . "</td>";
            echo "<td>" . $row['issuer'] . "</td>";
            echo "<td>" . $row['issue_date'] . "</td>";
            echo "<td>" . $row['credential_id'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>No certificates found in table</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<div style='text-align: center; margin: 20px 0;'>";
echo "<a href='certificates.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 0 10px;'>👁️ View Certificates Page</a>";
echo "<a href='admin/' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 0 10px;'>⚙️ Admin Panel</a>";
echo "</div>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Certificates Table</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #007bff; }
        h2 { color: #28a745; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
</html>
