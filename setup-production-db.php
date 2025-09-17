<?php
/**
 * Setup Production Database
 * Creates database user and sets up the financial database
 */

echo "=== Production Database Setup ===\n\n";

// Get database configuration
require_once 'includes/env.php';

$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$dbname = getenv('DB_NAME');
$username = getenv('DB_USER');
$password = getenv('DB_PASS');

echo "Configuration:\n";
echo "  Host: $host\n";
echo "  Port: $port\n";
echo "  Database: $dbname\n";
echo "  Username: $username\n";
echo "  Password: " . str_repeat('*', strlen($password)) . "\n\n";

try {
    // Connect as root to create user and database
    echo "1. Connecting as root to create database and user...\n";
    $rootConn = new PDO("mysql:host=$host;port=$port", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "   ✅ Connected as root\n";
    
    // Create database
    echo "2. Creating database '$dbname'...\n";
    $rootConn->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "   ✅ Database created\n";
    
    // Create user
    echo "3. Creating user '$username'...\n";
    $rootConn->exec("CREATE USER IF NOT EXISTS '$username'@'localhost' IDENTIFIED BY '$password'");
    echo "   ✅ User created\n";
    
    // Grant privileges
    echo "4. Granting privileges...\n";
    $rootConn->exec("GRANT ALL PRIVILEGES ON `$dbname`.* TO '$username'@'localhost'");
    $rootConn->exec("FLUSH PRIVILEGES");
    echo "   ✅ Privileges granted\n";
    
    // Test connection with new user
    echo "5. Testing connection with new user...\n";
    $testConn = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "   ✅ Connection successful\n";
    
    // Import schema
    echo "6. Importing database schema...\n";
    $schemaFile = 'database/schema.sql';
    if (file_exists($schemaFile)) {
        $schema = file_get_contents($schemaFile);
        $testConn->exec($schema);
        echo "   ✅ Schema imported\n";
    } else {
        echo "   ⚠️  Schema file not found: $schemaFile\n";
    }
    
    echo "\n🎉 Production database setup complete!\n";
    echo "\nNext steps:\n";
    echo "1. Test API endpoints\n";
    echo "2. Verify JWT authentication\n";
    echo "3. Deploy to production\n";
    
} catch (Exception $e) {
    echo "❌ Database setup failed!\n";
    echo "   Error: " . $e->getMessage() . "\n";
    echo "\nTroubleshooting:\n";
    echo "1. Check if MySQL is running\n";
    echo "2. Verify root user has privileges\n";
    echo "3. Check if user already exists\n";
    echo "4. Verify password strength\n";
    exit(1);
}
?>
