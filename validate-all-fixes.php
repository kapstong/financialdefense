<?php
/**
 * Comprehensive Validation Script
 * Tests all fixes and validates system functionality
 */

require_once 'config/database.php';
require_once 'api/v1/includes/ApiResponse.php';
require_once 'api/v1/includes/ApiAuth.php';
require_once 'api/v1/includes/GlService.php';

class SystemValidator {
    private $db;
    private $apiResponse;
    private $apiAuth;
    private $validationResults = [];
    
    public function __construct() {
        $this->db = new Database();
        $this->apiResponse = new ApiResponse();
        $this->apiAuth = new ApiAuth();
    }
    
    public function runValidation() {
        echo "=== COMPREHENSIVE SYSTEM VALIDATION ===\n\n";
        
        $this->validateDatabaseSchema();
        $this->validateApiEndpoints();
        $this->validateAuthentication();
        $this->validateFinancialModules();
        $this->validateIntegrationModules();
        $this->validateDataIntegrity();
        
        $this->displayResults();
    }
    
    private function validateDatabaseSchema() {
        echo "1. Validating Database Schema...\n";
        
        $requiredTables = [
            'users', 'roles', 'accounts', 'journal_entries', 'journal_lines',
            'bills', 'bill_items', 'vendors', 'collections', 'customers',
            'invoices', 'invoice_items', 'payments', 'payment_allocations',
            'disbursements', 'disbursement_allocations', 'rooms', 'folios',
            'pos_transactions', 'events', 'tax_codes', 'pms_integrations',
            'system_settings', 'budget_categories'
        ];
        
        foreach ($requiredTables as $table) {
            try {
                $result = $this->db->fetchAll("SHOW TABLES LIKE '$table'");
                if (!empty($result)) {
                    $this->addResult("Table: $table", "PASS", "Table exists");
                } else {
                    $this->addResult("Table: $table", "FAIL", "Table missing");
                }
            } catch (Exception $e) {
                $this->addResult("Table: $table", "FAIL", "Error: " . $e->getMessage());
            }
        }
    }
    
    private function validateApiEndpoints() {
        echo "2. Validating API Endpoints...\n";
        
        $endpoints = [
            'accounts', 'bills', 'vendors', 'collections', 'customers',
            'invoices', 'payments', 'disbursements', 'rooms', 'folios',
            'tax_codes', 'dashboard', 'reports', 'journal_enhanced'
        ];
        
        foreach ($endpoints as $endpoint) {
            $filePath = "api/v1/endpoints/$endpoint.php";
            if (file_exists($filePath)) {
                // Check if file is valid PHP
                $syntaxCheck = shell_exec("C:\\wamp64\\bin\\php\\php8.2.26\\php.exe -l \"$filePath\" 2>&1");
                if (strpos($syntaxCheck, 'No syntax errors') !== false) {
                    $this->addResult("API Endpoint: $endpoint", "PASS", "Valid PHP file");
                } else {
                    $this->addResult("API Endpoint: $endpoint", "FAIL", "Syntax error: " . trim($syntaxCheck));
                }
            } else {
                $this->addResult("API Endpoint: $endpoint", "FAIL", "File missing");
            }
        }
    }
    
    private function validateAuthentication() {
        echo "3. Validating Authentication...\n";
        
        try {
            // Test JWT token generation
            $token = $this->apiAuth->generateToken(1, 'Test System');
            if ($token) {
                $this->addResult("JWT Generation", "PASS", "Token generated successfully");
                
                // Test token validation
                $decoded = $this->apiAuth->validateToken($token);
                if ($decoded) {
                    $this->addResult("JWT Validation", "PASS", "Token validated successfully");
                } else {
                    $this->addResult("JWT Validation", "FAIL", "Token validation failed");
                }
            } else {
                $this->addResult("JWT Generation", "FAIL", "Failed to generate token");
            }
            
            // Test API credentials creation
            try {
                $credentials = $this->apiAuth->createApiCredentials('Test System', 'test@example.com');
                if ($credentials) {
                    $this->addResult("API Credentials", "PASS", "Credentials created successfully");
                } else {
                    $this->addResult("API Credentials", "FAIL", "Failed to create credentials");
                }
            } catch (Exception $e) {
                $this->addResult("API Credentials", "FAIL", "Error: " . $e->getMessage());
            }
            
        } catch (Exception $e) {
            $this->addResult("Authentication", "FAIL", "Error: " . $e->getMessage());
        }
    }
    
    private function validateFinancialModules() {
        echo "4. Validating Financial Modules...\n";
        
        // Test General Ledger
        try {
            $result = $this->db->fetchAll("SELECT COUNT(*) as count FROM journal_entries");
            $this->addResult("General Ledger", "PASS", "Journal entries accessible");
            
            // Test GL Service
            $glService = new GlService();
            $this->addResult("GL Service", "PASS", "GL Service class loaded");
            
        } catch (Exception $e) {
            $this->addResult("General Ledger", "FAIL", "Error: " . $e->getMessage());
        }
        
        // Test Accounts Payable
        try {
            $result = $this->db->fetchAll("SELECT COUNT(*) as count FROM bills");
            $this->addResult("Accounts Payable", "PASS", "Bills table accessible");
            
            $result = $this->db->fetchAll("SELECT COUNT(*) as count FROM vendors");
            $this->addResult("Vendors", "PASS", "Vendors table accessible");
            
        } catch (Exception $e) {
            $this->addResult("Accounts Payable", "FAIL", "Error: " . $e->getMessage());
        }
        
        // Test Accounts Receivable
        try {
            $result = $this->db->fetchAll("SELECT COUNT(*) as count FROM collections");
            $this->addResult("Collections", "PASS", "Collections table accessible");
            
            $result = $this->db->fetchAll("SELECT COUNT(*) as count FROM customers");
            $this->addResult("Customers", "PASS", "Customers table accessible");
            
            $result = $this->db->fetchAll("SELECT COUNT(*) as count FROM invoices");
            $this->addResult("Invoices", "PASS", "Invoices table accessible");
            
            $result = $this->db->fetchAll("SELECT COUNT(*) as count FROM payments");
            $this->addResult("Payments", "PASS", "Payments table accessible");
            
        } catch (Exception $e) {
            $this->addResult("Accounts Receivable", "FAIL", "Error: " . $e->getMessage());
        }
    }
    
    private function validateIntegrationModules() {
        echo "5. Validating Integration Modules...\n";
        
        // Test Hotel Management
        try {
            $result = $this->db->fetchAll("SELECT COUNT(*) as count FROM rooms");
            $this->addResult("Hotel Management", "PASS", "Rooms table accessible");
            
            $result = $this->db->fetchAll("SELECT COUNT(*) as count FROM folios");
            $this->addResult("Folios", "PASS", "Folios table accessible");
            
        } catch (Exception $e) {
            $this->addResult("Hotel Management", "FAIL", "Error: " . $e->getMessage());
        }
        
        // Test POS System
        try {
            $result = $this->db->fetchAll("SELECT COUNT(*) as count FROM pos_transactions");
            $this->addResult("POS System", "PASS", "POS transactions table accessible");
            
        } catch (Exception $e) {
            $this->addResult("POS System", "FAIL", "Error: " . $e->getMessage());
        }
        
        // Test Events
        try {
            $result = $this->db->fetchAll("SELECT COUNT(*) as count FROM events");
            $this->addResult("Events", "PASS", "Events table accessible");
            
        } catch (Exception $e) {
            $this->addResult("Events", "FAIL", "Error: " . $e->getMessage());
        }
    }
    
    private function validateDataIntegrity() {
        echo "6. Validating Data Integrity...\n";
        
        // Check for orphaned records
        try {
            // Check for bills without vendors
            $result = $this->db->fetchAll("
                SELECT COUNT(*) as count 
                FROM bills b 
                LEFT JOIN vendors v ON b.vendor_id = v.id 
                WHERE v.id IS NULL
            ");
            $orphanedBills = $result[0]['count'] ?? 0;
            
            if ($orphanedBills == 0) {
                $this->addResult("Data Integrity: Bills", "PASS", "No orphaned bills");
            } else {
                $this->addResult("Data Integrity: Bills", "WARN", "$orphanedBills orphaned bills found");
            }
            
            // Check for invoices without customers
            $result = $this->db->fetchAll("
                SELECT COUNT(*) as count 
                FROM invoices i 
                LEFT JOIN customers c ON i.customer_id = c.id 
                WHERE c.id IS NULL
            ");
            $orphanedInvoices = $result[0]['count'] ?? 0;
            
            if ($orphanedInvoices == 0) {
                $this->addResult("Data Integrity: Invoices", "PASS", "No orphaned invoices");
            } else {
                $this->addResult("Data Integrity: Invoices", "WARN", "$orphanedInvoices orphaned invoices found");
            }
            
            // Check for payments without customers
            $result = $this->db->fetchAll("
                SELECT COUNT(*) as count 
                FROM payments p 
                LEFT JOIN customers c ON p.customer_id = c.id 
                WHERE c.id IS NULL
            ");
            $orphanedPayments = $result[0]['count'] ?? 0;
            
            if ($orphanedPayments == 0) {
                $this->addResult("Data Integrity: Payments", "PASS", "No orphaned payments");
            } else {
                $this->addResult("Data Integrity: Payments", "WARN", "$orphanedPayments orphaned payments found");
            }
            
        } catch (Exception $e) {
            $this->addResult("Data Integrity", "FAIL", "Error: " . $e->getMessage());
        }
    }
    
    private function addResult($test, $status, $message) {
        $this->validationResults[] = [
            'test' => $test,
            'status' => $status,
            'message' => $message
        ];
    }
    
    private function displayResults() {
        echo "\n=== VALIDATION RESULTS ===\n";
        
        $passed = 0;
        $failed = 0;
        $warnings = 0;
        
        foreach ($this->validationResults as $result) {
            $status = '';
            switch ($result['status']) {
                case 'PASS':
                    $status = '✓';
                    $passed++;
                    break;
                case 'FAIL':
                    $status = '✗';
                    $failed++;
                    break;
                case 'WARN':
                    $status = '⚠';
                    $warnings++;
                    break;
            }
            echo "$status {$result['test']}: {$result['message']}\n";
        }
        
        echo "\n=== SUMMARY ===\n";
        echo "Total Tests: " . count($this->validationResults) . "\n";
        echo "Passed: $passed\n";
        echo "Failed: $failed\n";
        echo "Warnings: $warnings\n";
        echo "Success Rate: " . round(($passed / count($this->validationResults)) * 100, 2) . "%\n";
        
        if ($failed > 0) {
            echo "\n=== FAILED TESTS ===\n";
            foreach ($this->validationResults as $result) {
                if ($result['status'] === 'FAIL') {
                    echo "✗ {$result['test']}: {$result['message']}\n";
                }
            }
        }
        
        if ($warnings > 0) {
            echo "\n=== WARNINGS ===\n";
            foreach ($this->validationResults as $result) {
                if ($result['status'] === 'WARN') {
                    echo "⚠ {$result['test']}: {$result['message']}\n";
                }
            }
        }
        
        if ($failed == 0) {
            echo "\n🎉 ALL VALIDATIONS PASSED! The system is ready for use.\n";
        } else {
            echo "\n❌ Some validations failed. Please review and fix the issues.\n";
        }
    }
}

// Run the validation
$validator = new SystemValidator();
$validator->runValidation();
?>
