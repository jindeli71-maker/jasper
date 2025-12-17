<?php
require_once 'config/db.php';

try {
    $conn = getDBConnection();
    echo "Database connection successful\n";
    
    // Test if tables exist
    $result = $conn->query("SHOW TABLES");
    if ($result && $result->num_rows > 0) {
        echo "Database tables found:\n";
        while ($row = $result->fetch_row()) {
            echo "- " . $row[0] . "\n";
        }
    } else {
        echo "No tables found in database\n";
    }
} catch (Exception $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}