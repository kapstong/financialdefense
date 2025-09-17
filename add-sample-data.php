<?php
/**
 * Add Sample Data for Dashboard Testing
 */

require_once 'includes/env.php';
require_once 'config/database.php';

echo "=== Adding Sample Data for Dashboard ===\n\n";

try {
    $db = new Database();
    $connection = $db->connect();
    
    // Add some sample journal entries
    $sampleEntries = [
        [
            'entry_number' => 'JE-' . date('Ymd') . '-001',
            'entry_date' => date('Y-m-d'),
            'description' => 'Sample revenue transaction',
            'reference_type' => 'sample',
            'reference_id' => 'SAMPLE-001',
            'total_debit' => 1000,
            'total_credit' => 1000,
            'status' => 'posted',
            'created_by' => 1
        ],
        [
            'entry_number' => 'JE-' . date('Ymd') . '-002',
            'entry_date' => date('Y-m-d'),
            'description' => 'Sample expense transaction',
            'reference_type' => 'sample',
            'reference_id' => 'SAMPLE-002',
            'total_debit' => 500,
            'total_credit' => 500,
            'status' => 'posted',
            'created_by' => 1
        ],
        [
            'entry_number' => 'JE-' . date('Ymd') . '-003',
            'entry_date' => date('Y-m-d', strtotime('-1 day')),
            'description' => 'Yesterday revenue',
            'reference_type' => 'sample',
            'reference_id' => 'SAMPLE-003',
            'total_debit' => 1500,
            'total_credit' => 1500,
            'status' => 'posted',
            'created_by' => 1
        ]
    ];
    
    $addedEntries = 0;
    
    foreach ($sampleEntries as $entry) {
        // Check if entry already exists
        $existing = $db->fetchOne("SELECT id FROM journal_entries WHERE entry_number = ?", [$entry['entry_number']]);
        
        if (!$existing) {
            $entryId = $db->insert(
                "INSERT INTO journal_entries (entry_number, entry_date, description, reference_type, reference_id, total_debit, total_credit, status, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
                array_values($entry)
            );
            
            // Add journal lines based on entry type
            if ($entry['reference_id'] === 'SAMPLE-001') {
                // Revenue entry: Debit Cash, Credit Revenue
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '1000'), 1000, 0, 'Cash received', 1, NOW())", [$entryId]);
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '4000'), 0, 1000, 'Sales revenue', 2, NOW())", [$entryId]);
            } elseif ($entry['reference_id'] === 'SAMPLE-002') {
                // Expense entry: Debit Expense, Credit Cash
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '6010'), 500, 0, 'Office supplies expense', 1, NOW())", [$entryId]);
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '1000'), 0, 500, 'Cash paid', 2, NOW())", [$entryId]);
            } elseif ($entry['reference_id'] === 'SAMPLE-003') {
                // Revenue entry: Debit Cash, Credit Revenue
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '1000'), 1500, 0, 'Cash received', 1, NOW())", [$entryId]);
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '4000'), 0, 1500, 'Sales revenue', 2, NOW())", [$entryId]);
            }
            
            echo "   ✅ Added: {$entry['entry_number']} - {$entry['description']}\n";
            $addedEntries++;
        } else {
            echo "   ⚠️  Exists: {$entry['entry_number']} - {$entry['description']}\n";
        }
    }
    
    // Add some sample bills
    $sampleBills = [
        [
            'bill_number' => 'BILL-' . date('Ymd') . '-001',
            'vendor_id' => 1,
            'bill_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+30 days')),
            'subtotal' => 2500,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 2500,
            'paid_amount' => 0,
            'status' => 'sent',
            'reference_number' => 'REF-001',
            'notes' => 'Office supplies',
            'created_by' => 1
        ],
        [
            'bill_number' => 'BILL-' . date('Ymd') . '-002',
            'vendor_id' => 1,
            'bill_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+15 days')),
            'subtotal' => 5000,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 5000,
            'paid_amount' => 2000,
            'status' => 'partially_paid',
            'reference_number' => 'REF-002',
            'notes' => 'Professional services',
            'created_by' => 1
        ]
    ];
    
    $addedBills = 0;
    
    foreach ($sampleBills as $bill) {
        // Check if bill already exists
        $existing = $db->fetchOne("SELECT id FROM bills WHERE bill_number = ?", [$bill['bill_number']]);
        
        if (!$existing) {
            $db->insert(
                "INSERT INTO bills (bill_number, vendor_id, bill_date, due_date, subtotal, tax_amount, discount_amount, total_amount, paid_amount, status, reference_number, notes, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
                array_values($bill)
            );
            echo "   ✅ Added: {$bill['bill_number']} - {$bill['notes']}\n";
            $addedBills++;
        } else {
            echo "   ⚠️  Exists: {$bill['bill_number']} - {$bill['notes']}\n";
        }
    }
    
    // Add a sample vendor first
    $vendorData = [
        'vendor_code' => 'VENDOR-001',
        'company_name' => 'Sample Vendor',
        'contact_person' => 'John Doe',
        'email' => 'john@samplevendor.com',
        'phone' => '+63-123-456-7890',
        'address' => '123 Sample Street, Sample City',
        'city' => 'Sample City',
        'state' => 'Sample State',
        'postal_code' => '12345',
        'country' => 'Philippines',
        'payment_terms' => 30,
        'credit_limit' => 100000,
        'tax_id' => 'TAX-001',
        'status' => 'active',
        'notes' => 'Sample vendor for testing'
    ];
    
    $existingVendor = $db->fetchOne("SELECT id FROM vendors WHERE company_name = ?", [$vendorData['company_name']]);
    if (!$existingVendor) {
        $vendorId = $db->insert(
            "INSERT INTO vendors (vendor_code, company_name, contact_person, email, phone, address, city, state, postal_code, country, payment_terms, credit_limit, tax_id, status, notes, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
            array_values($vendorData)
        );
        echo "   ✅ Added vendor: {$vendorData['company_name']}\n";
    } else {
        $vendorId = $existingVendor['id'];
        echo "   ⚠️  Vendor exists: {$vendorData['company_name']}\n";
    }
    
    // Add some sample disbursements
    $sampleDisbursements = [
        [
            'disbursement_number' => 'DISB-' . date('Ymd') . '-001',
            'vendor_id' => $vendorId,
            'reference_id' => null,
            'payment_date' => date('Y-m-d'),
            'payment_method' => 'bank_transfer',
            'reference_number' => 'PAY-001',
            'amount' => 15000,
            'description' => 'Salary payment',
            'status' => 'paid',
            'approved_by' => 1,
            'approved_at' => date('Y-m-d H:i:s'),
            'processed_by' => 1,
            'processed_at' => date('Y-m-d H:i:s'),
            'notes' => 'Monthly salary payment',
            'created_by' => 1
        ],
        [
            'disbursement_number' => 'DISB-' . date('Ymd') . '-002',
            'vendor_id' => $vendorId,
            'reference_id' => null,
            'payment_date' => date('Y-m-d'),
            'payment_method' => 'check',
            'reference_number' => 'PAY-002',
            'amount' => 3500,
            'description' => 'Utility payment',
            'status' => 'paid',
            'approved_by' => 1,
            'approved_at' => date('Y-m-d H:i:s'),
            'processed_by' => 1,
            'processed_at' => date('Y-m-d H:i:s'),
            'notes' => 'Monthly utility payment',
            'created_by' => 1
        ]
    ];
    
    $addedDisbursements = 0;
    
    foreach ($sampleDisbursements as $disbursement) {
        // Check if disbursement already exists
        $existing = $db->fetchOne("SELECT id FROM disbursements WHERE disbursement_number = ?", [$disbursement['disbursement_number']]);
        
        if (!$existing) {
            $db->insert(
                "INSERT INTO disbursements (disbursement_number, vendor_id, reference_id, payment_date, payment_method, reference_number, amount, description, status, approved_by, approved_at, processed_by, processed_at, notes, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
                array_values($disbursement)
            );
            echo "   ✅ Added: {$disbursement['disbursement_number']} - {$disbursement['description']}\n";
            $addedDisbursements++;
        } else {
            echo "   ⚠️  Exists: {$disbursement['disbursement_number']} - {$disbursement['description']}\n";
        }
    }
    
    echo "\n✅ Sample data setup complete!\n";
    echo "   Added: $addedEntries journal entries\n";
    echo "   Added: $addedBills bills\n";
    echo "   Added: $addedDisbursements disbursements\n";
    echo "\nDashboard should now show real data!\n";
    
} catch (Exception $e) {
    echo "❌ Error adding sample data: " . $e->getMessage() . "\n";
    exit(1);
}
?>

 * Add Sample Data for Dashboard Testing
 */

require_once 'includes/env.php';
require_once 'config/database.php';

echo "=== Adding Sample Data for Dashboard ===\n\n";

try {
    $db = new Database();
    $connection = $db->connect();
    
    // Add some sample journal entries
    $sampleEntries = [
        [
            'entry_number' => 'JE-' . date('Ymd') . '-001',
            'entry_date' => date('Y-m-d'),
            'description' => 'Sample revenue transaction',
            'reference_type' => 'sample',
            'reference_id' => 'SAMPLE-001',
            'total_debit' => 1000,
            'total_credit' => 1000,
            'status' => 'posted',
            'created_by' => 1
        ],
        [
            'entry_number' => 'JE-' . date('Ymd') . '-002',
            'entry_date' => date('Y-m-d'),
            'description' => 'Sample expense transaction',
            'reference_type' => 'sample',
            'reference_id' => 'SAMPLE-002',
            'total_debit' => 500,
            'total_credit' => 500,
            'status' => 'posted',
            'created_by' => 1
        ],
        [
            'entry_number' => 'JE-' . date('Ymd') . '-003',
            'entry_date' => date('Y-m-d', strtotime('-1 day')),
            'description' => 'Yesterday revenue',
            'reference_type' => 'sample',
            'reference_id' => 'SAMPLE-003',
            'total_debit' => 1500,
            'total_credit' => 1500,
            'status' => 'posted',
            'created_by' => 1
        ]
    ];
    
    $addedEntries = 0;
    
    foreach ($sampleEntries as $entry) {
        // Check if entry already exists
        $existing = $db->fetchOne("SELECT id FROM journal_entries WHERE entry_number = ?", [$entry['entry_number']]);
        
        if (!$existing) {
            $entryId = $db->insert(
                "INSERT INTO journal_entries (entry_number, entry_date, description, reference_type, reference_id, total_debit, total_credit, status, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
                array_values($entry)
            );
            
            // Add journal lines based on entry type
            if ($entry['reference_id'] === 'SAMPLE-001') {
                // Revenue entry: Debit Cash, Credit Revenue
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '1000'), 1000, 0, 'Cash received', 1, NOW())", [$entryId]);
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '4000'), 0, 1000, 'Sales revenue', 2, NOW())", [$entryId]);
            } elseif ($entry['reference_id'] === 'SAMPLE-002') {
                // Expense entry: Debit Expense, Credit Cash
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '6010'), 500, 0, 'Office supplies expense', 1, NOW())", [$entryId]);
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '1000'), 0, 500, 'Cash paid', 2, NOW())", [$entryId]);
            } elseif ($entry['reference_id'] === 'SAMPLE-003') {
                // Revenue entry: Debit Cash, Credit Revenue
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '1000'), 1500, 0, 'Cash received', 1, NOW())", [$entryId]);
                $db->insert("INSERT INTO journal_lines (journal_entry_id, account_id, debit_amount, credit_amount, description, sort_order, created_at) VALUES (?, (SELECT id FROM accounts WHERE account_code = '4000'), 0, 1500, 'Sales revenue', 2, NOW())", [$entryId]);
            }
            
            echo "   ✅ Added: {$entry['entry_number']} - {$entry['description']}\n";
            $addedEntries++;
        } else {
            echo "   ⚠️  Exists: {$entry['entry_number']} - {$entry['description']}\n";
        }
    }
    
    // Add some sample bills
    $sampleBills = [
        [
            'bill_number' => 'BILL-' . date('Ymd') . '-001',
            'vendor_id' => 1,
            'bill_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+30 days')),
            'subtotal' => 2500,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 2500,
            'paid_amount' => 0,
            'status' => 'sent',
            'reference_number' => 'REF-001',
            'notes' => 'Office supplies',
            'created_by' => 1
        ],
        [
            'bill_number' => 'BILL-' . date('Ymd') . '-002',
            'vendor_id' => 1,
            'bill_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+15 days')),
            'subtotal' => 5000,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 5000,
            'paid_amount' => 2000,
            'status' => 'partially_paid',
            'reference_number' => 'REF-002',
            'notes' => 'Professional services',
            'created_by' => 1
        ]
    ];
    
    $addedBills = 0;
    
    foreach ($sampleBills as $bill) {
        // Check if bill already exists
        $existing = $db->fetchOne("SELECT id FROM bills WHERE bill_number = ?", [$bill['bill_number']]);
        
        if (!$existing) {
            $db->insert(
                "INSERT INTO bills (bill_number, vendor_id, bill_date, due_date, subtotal, tax_amount, discount_amount, total_amount, paid_amount, status, reference_number, notes, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
                array_values($bill)
            );
            echo "   ✅ Added: {$bill['bill_number']} - {$bill['notes']}\n";
            $addedBills++;
        } else {
            echo "   ⚠️  Exists: {$bill['bill_number']} - {$bill['notes']}\n";
        }
    }
    
    // Add a sample vendor first
    $vendorData = [
        'vendor_code' => 'VENDOR-001',
        'company_name' => 'Sample Vendor',
        'contact_person' => 'John Doe',
        'email' => 'john@samplevendor.com',
        'phone' => '+63-123-456-7890',
        'address' => '123 Sample Street, Sample City',
        'city' => 'Sample City',
        'state' => 'Sample State',
        'postal_code' => '12345',
        'country' => 'Philippines',
        'payment_terms' => 30,
        'credit_limit' => 100000,
        'tax_id' => 'TAX-001',
        'status' => 'active',
        'notes' => 'Sample vendor for testing'
    ];
    
    $existingVendor = $db->fetchOne("SELECT id FROM vendors WHERE company_name = ?", [$vendorData['company_name']]);
    if (!$existingVendor) {
        $vendorId = $db->insert(
            "INSERT INTO vendors (vendor_code, company_name, contact_person, email, phone, address, city, state, postal_code, country, payment_terms, credit_limit, tax_id, status, notes, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
            array_values($vendorData)
        );
        echo "   ✅ Added vendor: {$vendorData['company_name']}\n";
    } else {
        $vendorId = $existingVendor['id'];
        echo "   ⚠️  Vendor exists: {$vendorData['company_name']}\n";
    }
    
    // Add some sample disbursements
    $sampleDisbursements = [
        [
            'disbursement_number' => 'DISB-' . date('Ymd') . '-001',
            'vendor_id' => $vendorId,
            'reference_id' => null,
            'payment_date' => date('Y-m-d'),
            'payment_method' => 'bank_transfer',
            'reference_number' => 'PAY-001',
            'amount' => 15000,
            'description' => 'Salary payment',
            'status' => 'paid',
            'approved_by' => 1,
            'approved_at' => date('Y-m-d H:i:s'),
            'processed_by' => 1,
            'processed_at' => date('Y-m-d H:i:s'),
            'notes' => 'Monthly salary payment',
            'created_by' => 1
        ],
        [
            'disbursement_number' => 'DISB-' . date('Ymd') . '-002',
            'vendor_id' => $vendorId,
            'reference_id' => null,
            'payment_date' => date('Y-m-d'),
            'payment_method' => 'check',
            'reference_number' => 'PAY-002',
            'amount' => 3500,
            'description' => 'Utility payment',
            'status' => 'paid',
            'approved_by' => 1,
            'approved_at' => date('Y-m-d H:i:s'),
            'processed_by' => 1,
            'processed_at' => date('Y-m-d H:i:s'),
            'notes' => 'Monthly utility payment',
            'created_by' => 1
        ]
    ];
    
    $addedDisbursements = 0;
    
    foreach ($sampleDisbursements as $disbursement) {
        // Check if disbursement already exists
        $existing = $db->fetchOne("SELECT id FROM disbursements WHERE disbursement_number = ?", [$disbursement['disbursement_number']]);
        
        if (!$existing) {
            $db->insert(
                "INSERT INTO disbursements (disbursement_number, vendor_id, reference_id, payment_date, payment_method, reference_number, amount, description, status, approved_by, approved_at, processed_by, processed_at, notes, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
                array_values($disbursement)
            );
            echo "   ✅ Added: {$disbursement['disbursement_number']} - {$disbursement['description']}\n";
            $addedDisbursements++;
        } else {
            echo "   ⚠️  Exists: {$disbursement['disbursement_number']} - {$disbursement['description']}\n";
        }
    }
    
    echo "\n✅ Sample data setup complete!\n";
    echo "   Added: $addedEntries journal entries\n";
    echo "   Added: $addedBills bills\n";
    echo "   Added: $addedDisbursements disbursements\n";
    echo "\nDashboard should now show real data!\n";
    
} catch (Exception $e) {
    echo "❌ Error adding sample data: " . $e->getMessage() . "\n";
    exit(1);
}
?>

