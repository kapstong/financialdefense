<?php
/**
 * Configuration Setup Script
 * Creates .env file with default configuration
 */

$envContent = '# Database Configuration
DB_HOST=localhost
DB_NAME=financial_db
DB_USER=root
DB_PASS=

# JWT Configuration
JWT_SECRET=your-super-secret-jwt-key-change-this-in-production-' . uniqid() . '
API_KEY_SECRET=your-api-key-secret-change-this-in-production-' . uniqid() . '

# Application Configuration
APP_NAME=Financial Management System
APP_ENV=development
APP_DEBUG=true

# Email Configuration
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS=noreply@yourcompany.com
MAIL_FROM_NAME="Financial System"

# General Ledger Account IDs
GL_CASH_ACCOUNT_ID=1
GL_AR_ACCOUNT_ID=2
GL_AP_ACCOUNT_ID=3
GL_REVENUE_ACCOUNT_ID=4
GL_EXPENSE_ACCOUNT_ID=5
GL_TAX_ACCOUNT_ID=6

# Security
CSRF_TOKEN_EXPIRY=3600
SESSION_TIMEOUT=7200';

if (file_put_contents('.env', $envContent)) {
    echo "Configuration file (.env) created successfully!\n";
    echo "Please review and update the configuration values as needed.\n";
} else {
    echo "Failed to create configuration file. Please create .env manually.\n";
    echo "Content to add to .env:\n";
    echo $envContent;
}

// --- Bootstrap accountant role and default user (idempotent) ---
require_once __DIR__ . '/config/database.php';
try {
    $db = new Database();
    $role = $db->fetchOne("SELECT id FROM roles WHERE name = ?", ['accountant']);
    if (!$role) {
        $db->execute(
            "INSERT INTO roles (name, description, permissions, created_at) VALUES (?,?,?, NOW())",
            [
                'accountant',
                'Accountant with operational finance access (no system admin)',
                json_encode([
                    'read' => true,
                    'write' => true,
                    'delete' => false,
                    'approve' => true,
                    'admin' => false,
                    'modules' => [
                        'login','disbursement','budget_management','collection','general_ledger',
                        'accounts_receivable','accounts_payable','account_management','reports'
                    ]
                ])
            ]
        );
        $role = $db->fetchOne("SELECT id FROM roles WHERE name = ?", ['accountant']);
    }

    $acctUser = $db->fetchOne("SELECT id FROM users WHERE username = ?", ['accountant']);
    if (!$acctUser) {
        $hash = password_hash('accountant123', PASSWORD_DEFAULT);
        $db->execute(
            "INSERT INTO users (username, password_hash, email, role_id, created_at) VALUES (?,?,?,?, NOW())",
            ['accountant', $hash, 'accountant@example.com', (int)$role['id']]
        );
        echo "\nCreated default accountant user (username: accountant, password: accountant123). Please change the password after first login.\n";
    }
} catch (Exception $e) {
    // Non-fatal for setup
}
?>
