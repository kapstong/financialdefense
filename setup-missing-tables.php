<?php
/**
 * Setup Missing Tables Script
 * Creates missing database tables and fixes schema issues
 */

require_once 'config/database.php';

$db = new Database();

try {
    echo "Setting up missing tables...\n";
    
    // Read and execute missing tables SQL
    $sql = file_get_contents('database/missing_tables.sql');
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $db->execute($statement);
            echo "Executed: " . substr($statement, 0, 50) . "...\n";
        }
    }
    
    echo "Missing tables setup completed successfully!\n";
    
} catch (Exception $e) {
    echo "Error setting up missing tables: " . $e->getMessage() . "\n";
}
?>

