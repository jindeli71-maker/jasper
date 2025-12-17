<?php
require_once 'config/db.php';

try {
    $conn = getDBConnection();
    echo "Database connection successful\n";
    
    // Get all products with their image information
    $result = $conn->query("SELECT id, name, image FROM products ORDER BY id");
    if ($result && $result->num_rows > 0) {
        echo "\nProducts in database:\n";
        echo str_pad("ID", 5) . str_pad("Name", 30) . "Image File\n";
        echo str_repeat("-", 50) . "\n";
        
        while ($row = $result->fetch_assoc()) {
            $id = str_pad($row['id'], 5);
            $name = str_pad(substr($row['name'], 0, 29), 30);
            $image = $row['image'] ?: '(no image)';
            echo "$id$name$image\n";
        }
    } else {
        echo "No products found in database\n";
    }
    
    // Check what image files exist
    echo "\nExisting image files in assets/images/products/:\n";
    $imageDir = 'assets/images/products/';
    if (is_dir($imageDir)) {
        $files = scandir($imageDir);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                echo "- $file\n";
            }
        }
    } else {
        echo "Image directory does not exist\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}