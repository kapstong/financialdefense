<?php
/**
 * PHP Test Script
 * Use this to test if PHP is working correctly
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>PHP Test Script</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p>Script Path: " . __FILE__ . "</p>";

// Test database connection
echo "<h2>Database Connection Test</h2>";
try {
    if (file_exists('config/database.php')) {
        require_once 'config/database.php';
        $db = new Database();
        $connection = $db->getConnection();
        echo "<p style='color: green;'>✅ Database connection successful!</p>";
    } else {
        echo "<p style='color: red;'>❌ Database config file not found</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test .env file
echo "<h2>Environment Configuration Test</h2>";
if (file_exists('.env')) {
    echo "<p style='color: green;'>✅ .env file exists</p>";
    $envContent = file_get_contents('.env');
    $lines = explode("\n", $envContent);
    $configCount = 0;
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && !str_starts_with(trim($line), '#')) {
            $configCount++;
        }
    }
    echo "<p>Configuration entries found: $configCount</p>";
} else {
    echo "<p style='color: red;'>❌ .env file not found</p>";
}

// Test required files
echo "<h2>Required Files Test</h2>";
$requiredFiles = [
    'index.php',
    'login.php',
    'config/database.php',
    'includes/auth.php',
    'includes/layout.php'
];

foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✅ $file exists</p>";
    } else {
        echo "<p style='color: red;'>❌ $file missing</p>";
    }
}

// Test permissions
echo "<h2>Directory Permissions Test</h2>";
$directories = ['logs', 'uploads', 'cache'];
foreach ($directories as $dir) {
    if (is_dir($dir)) {
        if (is_writable($dir)) {
            echo "<p style='color: green;'>✅ $dir is writable</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ $dir exists but is not writable</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ $dir directory does not exist</p>";
    }
}

// Test PHP extensions
echo "<h2>PHP Extensions Test</h2>";
$requiredExtensions = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'openssl'];
foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p style='color: green;'>✅ $ext extension loaded</p>";
    } else {
        echo "<p style='color: red;'>❌ $ext extension not loaded</p>";
    }
}

echo "<h2>Test Complete</h2>";
echo "<p>If you see this page, PHP is working correctly!</p>";
echo "<p><a href='index.php'>Go to Main Application</a></p>";
?>
