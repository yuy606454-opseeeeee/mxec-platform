<?php
// test.php
echo "<h1>Testing MXEC Platform</h1>";

// Test database connection
try {
    $pdo = new PDO("mysql:host=localhost;dbname=mxec_trading", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Test if users table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Users table exists</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Users table does not exist</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
}

// Test file paths
echo "<h2>File Path Tests:</h2>";
$files_to_test = [
    'config/database.php',
    'includes/header.php',
    'includes/auth.php',
    'assets/css/style.css'
];

foreach ($files_to_test as $file) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✓ $file exists</p>";
    } else {
        echo "<p style='color: red;'>✗ $file not found</p>";
    }
}

// Test URL
echo "<h2>URL Test:</h2>";
echo "<p>Your project should be accessible at: <a href='http://localhost/mxec-platform/'>http://localhost/mxec-platform/</a></p>";
?>