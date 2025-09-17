<?php
/**
 * Add Sample Accounts for Testing
 */

require_once 'includes/env.php';
require_once 'config/database.php';

echo "=== Adding Sample Accounts ===\n\n";

try {
    $db = new Database();
    $connection = $db->connect();
    
    // Sample chart of accounts
    $accounts = [
        // Assets
        ['account_code' => '1000', 'account_name' => 'Cash and Cash Equivalents', 'account_type' => 'asset'],
        ['account_code' => '1100', 'account_name' => 'Accounts Receivable', 'account_type' => 'asset'],
        ['account_code' => '1200', 'account_name' => 'Inventory', 'account_type' => 'asset'],
        ['account_code' => '1300', 'account_name' => 'Prepaid Expenses', 'account_type' => 'asset'],
        ['account_code' => '1400', 'account_name' => 'Fixed Assets', 'account_type' => 'asset'],
        
        // Liabilities
        ['account_code' => '2000', 'account_name' => 'Accounts Payable', 'account_type' => 'liability'],
        ['account_code' => '2100', 'account_name' => 'Accrued Expenses', 'account_type' => 'liability'],
        ['account_code' => '2200', 'account_name' => 'Short-term Debt', 'account_type' => 'liability'],
        ['account_code' => '2300', 'account_name' => 'Long-term Debt', 'account_type' => 'liability'],
        
        // Equity
        ['account_code' => '3000', 'account_name' => 'Owner\'s Equity', 'account_type' => 'equity'],
        ['account_code' => '3100', 'account_name' => 'Retained Earnings', 'account_type' => 'equity'],
        
        // Revenue
        ['account_code' => '4000', 'account_name' => 'Sales Revenue', 'account_type' => 'revenue'],
        ['account_code' => '4100', 'account_name' => 'Service Revenue', 'account_type' => 'revenue'],
        ['account_code' => '4200', 'account_name' => 'Other Income', 'account_type' => 'revenue'],
        
        // Expenses
        ['account_code' => '5000', 'account_name' => 'Cost of Goods Sold', 'account_type' => 'expense'],
        ['account_code' => '5100', 'account_name' => 'Operating Expenses', 'account_type' => 'expense'],
        ['account_code' => '5200', 'account_name' => 'Administrative Expenses', 'account_type' => 'expense'],
        ['account_code' => '5300', 'account_name' => 'Marketing Expenses', 'account_type' => 'expense'],
        ['account_code' => '5400', 'account_name' => 'Utilities', 'account_type' => 'expense'],
        ['account_code' => '5500', 'account_name' => 'Rent', 'account_type' => 'expense'],
        ['account_code' => '5600', 'account_name' => 'Salaries and Wages', 'account_type' => 'expense'],
        ['account_code' => '5700', 'account_name' => 'Insurance', 'account_type' => 'expense'],
        ['account_code' => '5800', 'account_name' => 'Depreciation', 'account_type' => 'expense'],
        ['account_code' => '5900', 'account_name' => 'Interest Expense', 'account_type' => 'expense'],
        ['account_code' => '6000', 'account_name' => 'Other Expenses', 'account_type' => 'expense'],
        ['account_code' => '6010', 'account_name' => 'Office Supplies', 'account_type' => 'expense'],
        ['account_code' => '6020', 'account_name' => 'Travel Expenses', 'account_type' => 'expense'],
        ['account_code' => '6030', 'account_name' => 'Professional Services', 'account_type' => 'expense'],
    ];
    
    $addedCount = 0;
    
    foreach ($accounts as $account) {
        // Check if account already exists
        $existing = $db->fetchOne("SELECT id FROM accounts WHERE account_code = ?", [$account['account_code']]);
        
        if (!$existing) {
        $db->insert(
            "INSERT INTO accounts (account_code, account_name, account_type, is_active, created_at) VALUES (?, ?, ?, 1, NOW())",
            [$account['account_code'], $account['account_name'], $account['account_type']]
        );
            echo "   ✅ Added: {$account['account_code']} - {$account['account_name']}\n";
            $addedCount++;
        } else {
            echo "   ⚠️  Exists: {$account['account_code']} - {$account['account_name']}\n";
        }
    }
    
    echo "\n✅ Sample accounts setup complete!\n";
    echo "   Added: $addedCount new accounts\n";
    echo "   Total accounts in database: " . $db->fetchOne("SELECT COUNT(*) as count FROM accounts")['count'] . "\n";
    
} catch (Exception $e) {
    echo "❌ Error adding sample accounts: " . $e->getMessage() . "\n";
    exit(1);
}
?>

 * Add Sample Accounts for Testing
 */

require_once 'includes/env.php';
require_once 'config/database.php';

echo "=== Adding Sample Accounts ===\n\n";

try {
    $db = new Database();
    $connection = $db->connect();
    
    // Sample chart of accounts
    $accounts = [
        // Assets
        ['account_code' => '1000', 'account_name' => 'Cash and Cash Equivalents', 'account_type' => 'asset'],
        ['account_code' => '1100', 'account_name' => 'Accounts Receivable', 'account_type' => 'asset'],
        ['account_code' => '1200', 'account_name' => 'Inventory', 'account_type' => 'asset'],
        ['account_code' => '1300', 'account_name' => 'Prepaid Expenses', 'account_type' => 'asset'],
        ['account_code' => '1400', 'account_name' => 'Fixed Assets', 'account_type' => 'asset'],
        
        // Liabilities
        ['account_code' => '2000', 'account_name' => 'Accounts Payable', 'account_type' => 'liability'],
        ['account_code' => '2100', 'account_name' => 'Accrued Expenses', 'account_type' => 'liability'],
        ['account_code' => '2200', 'account_name' => 'Short-term Debt', 'account_type' => 'liability'],
        ['account_code' => '2300', 'account_name' => 'Long-term Debt', 'account_type' => 'liability'],
        
        // Equity
        ['account_code' => '3000', 'account_name' => 'Owner\'s Equity', 'account_type' => 'equity'],
        ['account_code' => '3100', 'account_name' => 'Retained Earnings', 'account_type' => 'equity'],
        
        // Revenue
        ['account_code' => '4000', 'account_name' => 'Sales Revenue', 'account_type' => 'revenue'],
        ['account_code' => '4100', 'account_name' => 'Service Revenue', 'account_type' => 'revenue'],
        ['account_code' => '4200', 'account_name' => 'Other Income', 'account_type' => 'revenue'],
        
        // Expenses
        ['account_code' => '5000', 'account_name' => 'Cost of Goods Sold', 'account_type' => 'expense'],
        ['account_code' => '5100', 'account_name' => 'Operating Expenses', 'account_type' => 'expense'],
        ['account_code' => '5200', 'account_name' => 'Administrative Expenses', 'account_type' => 'expense'],
        ['account_code' => '5300', 'account_name' => 'Marketing Expenses', 'account_type' => 'expense'],
        ['account_code' => '5400', 'account_name' => 'Utilities', 'account_type' => 'expense'],
        ['account_code' => '5500', 'account_name' => 'Rent', 'account_type' => 'expense'],
        ['account_code' => '5600', 'account_name' => 'Salaries and Wages', 'account_type' => 'expense'],
        ['account_code' => '5700', 'account_name' => 'Insurance', 'account_type' => 'expense'],
        ['account_code' => '5800', 'account_name' => 'Depreciation', 'account_type' => 'expense'],
        ['account_code' => '5900', 'account_name' => 'Interest Expense', 'account_type' => 'expense'],
        ['account_code' => '6000', 'account_name' => 'Other Expenses', 'account_type' => 'expense'],
        ['account_code' => '6010', 'account_name' => 'Office Supplies', 'account_type' => 'expense'],
        ['account_code' => '6020', 'account_name' => 'Travel Expenses', 'account_type' => 'expense'],
        ['account_code' => '6030', 'account_name' => 'Professional Services', 'account_type' => 'expense'],
    ];
    
    $addedCount = 0;
    
    foreach ($accounts as $account) {
        // Check if account already exists
        $existing = $db->fetchOne("SELECT id FROM accounts WHERE account_code = ?", [$account['account_code']]);
        
        if (!$existing) {
        $db->insert(
            "INSERT INTO accounts (account_code, account_name, account_type, is_active, created_at) VALUES (?, ?, ?, 1, NOW())",
            [$account['account_code'], $account['account_name'], $account['account_type']]
        );
            echo "   ✅ Added: {$account['account_code']} - {$account['account_name']}\n";
            $addedCount++;
        } else {
            echo "   ⚠️  Exists: {$account['account_code']} - {$account['account_name']}\n";
        }
    }
    
    echo "\n✅ Sample accounts setup complete!\n";
    echo "   Added: $addedCount new accounts\n";
    echo "   Total accounts in database: " . $db->fetchOne("SELECT COUNT(*) as count FROM accounts")['count'] . "\n";
    
} catch (Exception $e) {
    echo "❌ Error adding sample accounts: " . $e->getMessage() . "\n";
    exit(1);
}
?>

