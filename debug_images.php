<?php
// Debug script to check image handling

echo "<h1>Image Debug Information</h1>\n";

// Check if the products directory exists
$productsDir = 'assets/images/products/';
echo "<h2>Directory Check</h2>\n";
if (is_dir($productsDir)) {
    echo "<p>Products directory exists</p>\n";
    
    // List files in directory
    $files = scandir($productsDir);
    echo "<p>Files in directory:</p>\n<ul>\n";
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "<li>$file</li>\n";
        }
    }
    echo "</ul>\n";
    
    if (count($files) <= 2) { // Only . and .. entries
        echo "<p style='color: red;'>Directory is empty - no product images found</p>\n";
    }
} else {
    echo "<p style='color: red;'>Products directory does not exist</p>\n";
}

// Check database for image references
echo "<h2>Database Image References</h2>\n";
require_once 'config/db.php';

try {
    $conn = getDBConnection();
    echo "<p>Database connection successful</p>\n";
    
    // Get all products with their image information
    $result = $conn->query("SELECT id, name, image FROM products ORDER BY id");
    if ($result && $result->num_rows > 0) {
        echo "<table border='1'>\n";
        echo "<tr><th>ID</th><th>Name</th><th>Image Reference</th><th>File Exists?</th></tr>\n";
        
        while ($row = $result->fetch_assoc()) {
            $imageExists = ($row['image'] && file_exists($productsDir . $row['image'])) ? 
                          "<span style='color: green;'>Yes</span>" : 
                          "<span style='color: red;'>No</span>";
            
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['image'] ?: 'None') . "</td>";
            echo "<td>$imageExists</td>";
            echo "</tr>\n";
        }
        echo "</table>\n";
    } else {
        echo "<p>No products found in database</p>\n";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Database error: " . htmlspecialchars($e->getMessage()) . "</p>\n";
}

echo "<h2>System Information</h2>\n";
echo "<p>Current working directory: " . getcwd() . "</p>\n";
echo "<p>Script location: " . __FILE__ . "</p>\n";
?>