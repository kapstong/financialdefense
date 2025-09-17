<?php
/**
 * Debug Script
 * Use this to identify what's causing the 500 error
 */

// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

echo "<h1>Debug Information</h1>";

// Check if we can include the auth file
echo "<h2>Testing includes/auth.php</h2>";
try {
    if (file_exists('includes/auth.php')) {
        echo "<p style='color: green;'>✅ includes/auth.php exists</p>";
        require_once 'includes/auth.php';
        echo "<p style='color: green;'>✅ includes/auth.php loaded successfully</p>";
        
        // Test Auth class
        if (class_exists('Auth')) {
            echo "<p style='color: green;'>✅ Auth class exists</p>";
            $auth = new Auth();
            echo "<p style='color: green;'>✅ Auth class instantiated successfully</p>";
        } else {
            echo "<p style='color: red;'>❌ Auth class not found</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ includes/auth.php not found</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error loading includes/auth.php: " . $e->getMessage() . "</p>";
    echo "<p>Stack trace:</p><pre>" . $e->getTraceAsString() . "</pre>";
}

// Check database connection
echo "<h2>Testing Database Connection</h2>";
try {
    if (file_exists('config/database.php')) {
        echo "<p style='color: green;'>✅ config/database.php exists</p>";
        require_once 'config/database.php';
        echo "<p style='color: green;'>✅ config/database.php loaded successfully</p>";
        
        if (class_exists('Database')) {
            echo "<p style='color: green;'>✅ Database class exists</p>";
            $db = new Database();
            $connection = $db->getConnection();
            echo "<p style='color: green;'>✅ Database connection successful</p>";
        } else {
            echo "<p style='color: red;'>❌ Database class not found</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ config/database.php not found</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
    echo "<p>Stack trace:</p><pre>" . $e->getTraceAsString() . "</pre>";
}

// Check .env file
echo "<h2>Testing Environment Configuration</h2>";
if (file_exists('.env')) {
    echo "<p style='color: green;'>✅ .env file exists</p>";
    $envContent = file_get_contents('.env');
    if (!empty($envContent)) {
        echo "<p style='color: green;'>✅ .env file has content</p>";
    } else {
        echo "<p style='color: red;'>❌ .env file is empty</p>";
    }
} else {
    echo "<p style='color: red;'>❌ .env file not found</p>";
}

// Check PHP configuration
echo "<h2>PHP Configuration</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Memory Limit: " . ini_get('memory_limit') . "</p>";
echo "<p>Max Execution Time: " . ini_get('max_execution_time') . "</p>";
echo "<p>Error Reporting: " . error_reporting() . "</p>";
echo "<p>Display Errors: " . ini_get('display_errors') . "</p>";

// Check if we can access the main index.php
echo "<h2>Testing Main Index</h2>";
echo "<p><a href='index.php'>Try to access main index.php</a></p>";

echo "<h2>Debug Complete</h2>";
echo "<p>If you can see this page, the basic PHP setup is working.</p>";
?>
