<?php
// test_checklist.php
echo "<h1>MXEC Platform Testing Checklist</h1>";
echo "<style>
    .test-item { margin: 10px 0; padding: 10px; border-left: 4px solid #ccc; }
    .passed { border-color: #4CAF50; background: #e8f5e9; }
    .failed { border-color: #F44336; background: #ffebee; }
    .warning { border-color: #FF9800; background: #fff3e0; }
</style>";

$tests = [];

// Test 1: Database Connection
try {
    require_once 'config/database.php';
    $pdo->query("SELECT 1");
    $tests[] = ['name' => 'Database Connection', 'result' => 'passed'];
} catch (Exception $e) {
    $tests[] = ['name' => 'Database Connection', 'result' => 'failed', 'message' => $e->getMessage()];
}

// Test 2: Required Tables
$required_tables = ['users', 'trades', 'transactions', 'admin_settings'];
foreach ($required_tables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            $tests[] = ['name' => "Table: $table", 'result' => 'passed'];
        } else {
            $tests[] = ['name' => "Table: $table", 'result' => 'failed'];
        }
    } catch (Exception $e) {
        $tests[] = ['name' => "Table: $table", 'result' => 'failed'];
    }
}

// Test 3: File Permissions
$required_dirs = ['assets', 'config', 'includes', 'pages', 'admin', 'api'];
foreach ($required_dirs as $dir) {
    if (is_dir($dir) && is_writable($dir)) {
        $tests[] = ['name' => "Directory: $dir (writable)", 'result' => 'passed'];
    } else {
        $tests[] = ['name' => "Directory: $dir (writable)", 'result' => 'warning'];
    }
}

// Test 4: PHP Extensions
$required_extensions = ['pdo_mysql', 'json', 'session', 'mbstring'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        $tests[] = ['name' => "PHP Extension: $ext", 'result' => 'passed'];
    } else {
        $tests[] = ['name' => "PHP Extension: $ext", 'result' => 'warning'];
    }
}

// Test 5: Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION)) {
    $tests[] = ['name' => 'Session Support', 'result' => 'passed'];
} else {
    $tests[] = ['name' => 'Session Support', 'result' => 'failed'];
}

// Display results
foreach ($tests as $test) {
    $class = $test['result'];
    echo "<div class='test-item $class'>";
    echo "<strong>{$test['name']}</strong> - {$test['result']}";
    if (isset($test['message'])) {
        echo "<br><small>{$test['message']}</small>";
    }
    echo "</div>";
}

// Summary
$passed = count(array_filter($tests, fn($t) => $t['result'] === 'passed'));
$total = count($tests);
$percentage = round(($passed / $total) * 100, 2);

echo "<h2>Summary: $passed/$total tests passed ($percentage%)</h2>";

if ($percentage == 100) {
    echo "<p style='color: #4CAF50;'><strong>✓ All tests passed! Platform is ready.</strong></p>";
} elseif ($percentage >= 80) {
    echo "<p style='color: #FF9800;'><strong>⚠ Most tests passed. Check warnings.</strong></p>";
} else {
    echo "<p style='color: #F44336;'><strong>✗ Significant issues found. Please fix failed tests.</strong></p>";
}

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>Visit <a href='index.php'>Home Page</a></li>";
echo "<li>Test <a href='pages/register.php'>Registration</a></li>";
echo "<li>Test <a href='pages/login.php'>Login</a></li>";
echo "<li>Test <a href='admin/login.php'>Admin Login</a> (admin/admin123)</li>";
echo "<li>Test trading functionality</li>";
echo "</ol>";
?>