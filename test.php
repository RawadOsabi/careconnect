<?php
/**
 * CareConnect Testing Script
 * Run this file to check if your environment is properly configured
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <meta http-equiv=\"Cache-Control\" content=\"no-cache, no-store, must-revalidate\">
    <meta http-equiv=\"Pragma\" content=\"no-cache\">
    <meta http-equiv=\"Expires\" content=\"0\">
    <title>CareConnect - Environment Test</title>
    <style>
        body { 
            margin: 0;
            font-family: Arial, sans-serif; 
            background: url('assets/img/calender.png') center center / cover no-repeat fixed;
        }
        .page-card {
            max-width: 900px;
            margin: 60px auto;
            padding: 24px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(8px);
        }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
        h1 { color: #333; }
        .test-item { margin: 10px 0; padding: 10px; border-left: 3px solid #ddd; }
        .test-item.success { border-color: green; background: #f0fff0; }
        .test-item.error { border-color: red; background: #fff0f0; }
        .test-item.warning { border-color: orange; background: #fff8f0; }
    </style>
</head>
<body>
    <div class='page-card'>
        <h1>🔍 CareConnect Environment Test</h1>
        <p>This script checks if your environment is ready to run the application.</p>
        <hr>";

$tests = [];
$allPassed = true;

// Test 1: PHP Version
echo "<div class='test-item'>";
echo "<strong>Test 1: PHP Version</strong><br>";
$phpVersion = phpversion();
echo "PHP Version: <strong>$phpVersion</strong><br>";
if (version_compare($phpVersion, '8.0.0', '>=')) {
    echo "<span class='success'>✓ PHP 8.0+ detected</span>";
    $tests[] = ['name' => 'PHP Version', 'status' => 'pass'];
} else {
    echo "<span class='error'>✗ PHP 8.0+ required. Current: $phpVersion</span>";
    $tests[] = ['name' => 'PHP Version', 'status' => 'fail'];
    $allPassed = false;
}
echo "</div>";

// Test 2: Required Extensions
echo "<div class='test-item'>";
echo "<strong>Test 2: Required PHP Extensions</strong><br>";
$required = ['mysqli', 'session', 'json'];
$missing = [];
foreach ($required as $ext) {
    if (extension_loaded($ext)) {
        echo "<span class='success'>✓ $ext extension loaded</span><br>";
    } else {
        echo "<span class='error'>✗ $ext extension missing</span><br>";
        $missing[] = $ext;
        $allPassed = false;
    }
}
if (empty($missing)) {
    $tests[] = ['name' => 'PHP Extensions', 'status' => 'pass'];
} else {
    $tests[] = ['name' => 'PHP Extensions', 'status' => 'fail'];
}
echo "</div>";

// Test 3: Config File
echo "<div class='test-item'>";
echo "<strong>Test 3: Configuration File</strong><br>";
if (file_exists(__DIR__ . '/config.php')) {
    echo "<span class='success'>✓ config.php exists</span><br>";
    require_once __DIR__ . '/config.php';
    $tests[] = ['name' => 'Config File', 'status' => 'pass'];
} else {
    echo "<span class='error'>✗ config.php not found</span>";
    $tests[] = ['name' => 'Config File', 'status' => 'fail'];
    $allPassed = false;
}
echo "</div>";

// Test 4: Database Connection
$mysqli = null;
echo "<div class='test-item'>";
echo "<strong>Test 4: Database Connection</strong><br>";
if (defined('DB_HOST') && defined('DB_USER') && defined('DB_NAME')) {
    try {
        $mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_errno) {
            echo "<span class='error'>✗ Database connection failed: " . $mysqli->connect_error . "</span><br>";
            echo "<span class='warning'>⚠ Make sure MySQL is running and the database 'careconnect_db' exists.</span><br>";
            echo "<span class='warning'>⚠ Run: mysql -u root -p < data/database.sql</span>";
            $tests[] = ['name' => 'Database Connection', 'status' => 'fail'];
            $allPassed = false;
            $mysqli = null;
        } else {
            echo "<span class='success'>✓ Database connection successful</span><br>";
            $tests[] = ['name' => 'Database Connection', 'status' => 'pass'];
        }
    } catch (Exception $e) {
        echo "<span class='error'>✗ Database error: " . $e->getMessage() . "</span>";
        $tests[] = ['name' => 'Database Connection', 'status' => 'fail'];
        $allPassed = false;
        $mysqli = null;
    }
} else {
    echo "<span class='error'>✗ Database constants not defined in config.php</span>";
    $tests[] = ['name' => 'Database Connection', 'status' => 'fail'];
    $allPassed = false;
}
echo "</div>";

// Test 5: Database Tables (using same connection from Test 4)
echo "<div class='test-item'>";
echo "<strong>Test 5: Database Tables</strong><br>";
if ($mysqli !== null) {
    try {
        // Verify connection is still alive
        if ($mysqli->connect_errno) {
            throw new Exception("Connection has errors: " . $mysqli->connect_error);
        }
        
        $requiredTables = ['users', 'services', 'staff', 'appointments'];
        $existingTables = [];
        
        // Get list of tables
        $result = $mysqli->query("SHOW TABLES");
        if ($result === false) {
            throw new Exception("Query failed: " . $mysqli->error);
        }
        
        if ($result) {
            while ($row = $result->fetch_array()) {
                $existingTables[] = $row[0];
            }
            $result->free();
        }
        
        $missingTables = array_diff($requiredTables, $existingTables);
        if (empty($missingTables)) {
            echo "<span class='success'>✓ All required tables exist</span><br>";
            $tests[] = ['name' => 'Database Tables', 'status' => 'pass'];
            
            // Check for data - use separate queries and free results
            $userResult = $mysqli->query("SELECT COUNT(*) as cnt FROM users");
            if ($userResult === false) {
                throw new Exception("User count query failed: " . $mysqli->error);
            }
            if ($userResult) {
                $userRow = $userResult->fetch_assoc();
                $userCount = $userRow['cnt'];
                $userResult->free();
            } else {
                $userCount = 0;
            }
            
            $serviceResult = $mysqli->query("SELECT COUNT(*) as cnt FROM services");
            if ($serviceResult === false) {
                throw new Exception("Service count query failed: " . $mysqli->error);
            }
            if ($serviceResult) {
                $serviceRow = $serviceResult->fetch_assoc();
                $serviceCount = $serviceRow['cnt'];
                $serviceResult->free();
            } else {
                $serviceCount = 0;
            }
            
            echo "<span class='success'>✓ Users: $userCount, Services: $serviceCount</span>";
        } else {
            echo "<span class='error'>✗ Missing tables: " . implode(', ', $missingTables) . "</span><br>";
            echo "<span class='warning'>⚠ Run: mysql -u root -p < data/database.sql</span>";
            $tests[] = ['name' => 'Database Tables', 'status' => 'fail'];
            $allPassed = false;
        }
        
        // Close connection only after all database operations are complete
        if ($mysqli !== null) {
            $mysqli->close();
        }
    } catch (Exception $e) {
        echo "<span class='error'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</span><br>";
        echo "<span class='warning'>⚠ Connection may have been closed unexpectedly</span>";
        $tests[] = ['name' => 'Database Tables', 'status' => 'fail'];
        $allPassed = false;
    }
} else {
    echo "<span class='warning'>⚠ Skipped (database connection failed)</span>";
    $tests[] = ['name' => 'Database Tables', 'status' => 'skip'];
}
echo "</div>";

// Test 6: File Permissions
echo "<div class='test-item'>";
echo "<strong>Test 6: File Structure</strong><br>";
$requiredFiles = [
    'index.php',
    'login.php',
    'book.php',
    'services.php',
    'dashboard.php',
    'includes/header.php',
    'includes/footer.php',
    'includes/db.php',
    'includes/auth.php',
    'includes/utils.php',
    'assets/css/styles.css',
    'assets/js/main.js'
];
$missingFiles = [];
foreach ($requiredFiles as $file) {
    if (!file_exists(__DIR__ . '/' . $file)) {
        $missingFiles[] = $file;
    }
}
if (empty($missingFiles)) {
    echo "<span class='success'>✓ All required files present</span>";
    $tests[] = ['name' => 'File Structure', 'status' => 'pass'];
} else {
    echo "<span class='error'>✗ Missing files: " . implode(', ', $missingFiles) . "</span>";
    $tests[] = ['name' => 'File Structure', 'status' => 'fail'];
    $allPassed = false;
}
echo "</div>";

// Summary
echo "<hr>";
echo "<h2>Test Summary</h2>";
$passed = count(array_filter($tests, fn($t) => $t['status'] === 'pass'));
$failed = count(array_filter($tests, fn($t) => $t['status'] === 'fail'));
$skipped = count(array_filter($tests, fn($t) => $t['status'] === 'skip'));

echo "<p><strong>Passed:</strong> $passed | <strong>Failed:</strong> $failed | <strong>Skipped:</strong> $skipped</p>";

if ($allPassed) {
    echo "<div class='test-item success'>";
    echo "<h3>✅ All tests passed! Your environment is ready.</h3>";
    echo "<p>You can now start the server with: <code>php -S localhost:8000</code></p>";
    echo "<p>Then visit: <a href='http://localhost:8000'>http://localhost:8000</a></p>";
    echo "</div>";
} else {
    echo "<div class='test-item error'>";
    echo "<h3>❌ Some tests failed. Please fix the issues above before testing.</h3>";
    echo "</div>";
}

echo "</div></body></html>";
?>

