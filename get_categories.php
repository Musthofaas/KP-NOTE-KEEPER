<?php
header('Content-Type: application/json');

// Database configuration
$host = 'localhost';
$dbname = 'keuangan_pribadi';
$username = 'root';
$password = '';

try {
    // Create connection
    $conn = new mysqli($host, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to utf8mb4
    $conn->set_charset("utf8mb4");
    
    // First, check if the kategori table exists
    $tableCheck = $conn->query("SHOW TABLES LIKE 'kategori'");
    
    if ($tableCheck && $tableCheck->num_rows > 0) {
        // Table exists, fetch categories
        $result = $conn->query("SELECT DISTINCT nama_kategori FROM kategori ORDER BY nama_kategori");
        $categories = [];
        
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $categories[] = $row['nama_kategori'];
            }
        }
        
        echo json_encode([
            'success' => true,
            'categories' => $categories
        ]);
    } else {
        // Table doesn't exist, return empty array
        echo json_encode([
            'success' => true,
            'categories' => []
        ]);
    }
    
} catch (Exception $e) {
    // Return error response
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
} finally {
    // Close connection if it exists
    if (isset($conn)) {
        $conn->close();
    }
}
