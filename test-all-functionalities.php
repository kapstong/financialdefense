<?php
/**
 * Comprehensive Test Script for Financial System
 * Tests all modules and functionalities
 */

require_once 'config/database.php';
require_once 'api/v1/includes/ApiResponse.php';
require_once 'api/v1/includes/ApiAuth.php';

class FunctionalityTester {
    private $db;
    private $apiResponse;
    private $apiAuth;
    private $testResults = [];
    
    public function __construct() {
        $this->db = new Database();
        $this->apiResponse = new ApiResponse();
        $this->apiAuth = new ApiAuth();
    }
    
    public function runAllTests() {
        echo "=== COMPREHENSIVE FUNCTIONALITY TEST ===\n\n";
        
        $this->testDatabaseConnection();
        $this->testCoreTables();
        $this->testApiEndpoints();
        $this->testAuthentication();
        $this->testFinancialModules();
        $this->testIntegrationModules();
        
        $this->displayResults();
    }
    
    private function testDatabaseConnection() {
        echo "1. Testing Database Connection...\n";
        try {
            $result = $this->db->query("SELECT 1 as test");
            if ($result) {
                $this->addResult("Database Connection", "PASS", "Successfully connected to database");
            } else {
                $this->addResult("Database Connection", "FAIL", "No data returned from test query");
            }
        } catch (Exception $e) {
            $this->addResult("Database Connection", "FAIL", "Error: " . $e->getMessage());
        }
    }
    
    private function testCoreTables() {
        echo "2. Testing Core Tables...\n";
        
        $coreTables = [
            'users', 'roles', 'accounts', 'journal_entries', 'journal_lines',
            'bills', 'bill_items', 'vendors', 'collections', 'customers',
            'invoices', 'payments', 'disbursements', 'rooms', 'folios'
        ];
        
        foreach ($coreTables as $table) {
            try {
                $result = $this->db->query("SELECT COUNT(*) as count FROM $table");
                if ($result) {
                    $this->addResult("Table: $table", "PASS", "Table exists and accessible");
                } else {
                    $this->addResult("Table: $table", "FAIL", "Table exists but no data returned");
                }
            } catch (Exception $e) {
                $this->addResult("Table: $table", "FAIL", "Error: " . $e->getMessage());
            }
        }
    }
    
    private function testApiEndpoints() {
        echo "3. Testing API Endpoints...\n";
        
        $endpoints = [
            'accounts', 'bills', 'vendors', 'collections', 'customers',
            'invoices', 'payments', 'disbursements', 'rooms', 'folios',
            'tax_codes', 'dashboard', 'reports', 'journal_enhanced'
        ];
        
        foreach ($endpoints as $endpoint) {
            $filePath = "api/v1/endpoints/$endpoint.php";
            if (file_exists($filePath)) {
                $this->addResult("API Endpoint: $endpoint", "PASS", "File exists");
            } else {
                $this->addResult("API Endpoint: $endpoint", "FAIL", "File missing");
            }
        }
    }
    
    private function testAuthentication() {
        echo "4. Testing Authentication...\n";
        
        try {
            // Test JWT token generation
            $token = $this->apiAuth->generateToken(1, 'Test System');
            
            if ($token) {
                $this->addResult("JWT Generation", "PASS", "Token generated successfully");
            } else {
                $this->addResult("JWT Generation", "FAIL", "Failed to generate token");
            }
            
            // Test token validation
            $decoded = $this->apiAuth->validateToken($token);
            if ($decoded) {
                $this->addResult("JWT Validation", "PASS", "Token validated successfully");
            } else {
                $this->addResult("JWT Validation", "FAIL", "Failed to validate token");
            }
            
        } catch (Exception $e) {
            $this->addResult("Authentication", "FAIL", "Error: " . $e->getMessage());
        }
    }
    
    private function testFinancialModules() {
        echo "5. Testing Financial Modules...\n";
        
        // Test General Ledger
        try {
            $result = $this->db->query("SELECT COUNT(*) as count FROM journal_entries");
            if ($result) {
                $this->addResult("General Ledger", "PASS", "Journal entries table accessible");
            } else {
                $this->addResult("General Ledger", "FAIL", "Journal entries table not accessible");
            }
        } catch (Exception $e) {
            $this->addResult("General Ledger", "FAIL", "Error: " . $e->getMessage());
        }
        
        // Test Accounts Payable
        try {
            $result = $this->db->query("SELECT COUNT(*) as count FROM bills");
            if ($result) {
                $this->addResult("Accounts Payable", "PASS", "Bills table accessible");
            } else {
                $this->addResult("Accounts Payable", "FAIL", "Bills table not accessible");
            }
        } catch (Exception $e) {
            $this->addResult("Accounts Payable", "FAIL", "Error: " . $e->getMessage());
        }
        
        // Test Accounts Receivable
        try {
            $result = $this->db->query("SELECT COUNT(*) as count FROM collections");
            if ($result) {
                $this->addResult("Accounts Receivable", "PASS", "Collections table accessible");
            } else {
                $this->addResult("Accounts Receivable", "FAIL", "Collections table not accessible");
            }
        } catch (Exception $e) {
            $this->addResult("Accounts Receivable", "FAIL", "Error: " . $e->getMessage());
        }
    }
    
    private function testIntegrationModules() {
        echo "6. Testing Integration Modules...\n";
        
        // Test Hotel Management
        try {
            $result = $this->db->query("SELECT COUNT(*) as count FROM rooms");
            if ($result) {
                $this->addResult("Hotel Management", "PASS", "Rooms table accessible");
            } else {
                $this->addResult("Hotel Management", "FAIL", "Rooms table not accessible");
            }
        } catch (Exception $e) {
            $this->addResult("Hotel Management", "FAIL", "Error: " . $e->getMessage());
        }
        
        // Test POS System
        try {
            $result = $this->db->query("SELECT COUNT(*) as count FROM pos_transactions");
            if ($result) {
                $this->addResult("POS System", "PASS", "POS transactions table accessible");
            } else {
                $this->addResult("POS System", "FAIL", "POS transactions table not accessible");
            }
        } catch (Exception $e) {
            $this->addResult("POS System", "FAIL", "Error: " . $e->getMessage());
        }
    }
    
    private function addResult($test, $status, $message) {
        $this->testResults[] = [
            'test' => $test,
            'status' => $status,
            'message' => $message
        ];
    }
    
    private function displayResults() {
        echo "\n=== TEST RESULTS ===\n";
        
        $passed = 0;
        $failed = 0;
        
        foreach ($this->testResults as $result) {
            $status = $result['status'] === 'PASS' ? '✓' : '✗';
            echo "$status {$result['test']}: {$result['message']}\n";
            
            if ($result['status'] === 'PASS') {
                $passed++;
            } else {
                $failed++;
            }
        }
        
        echo "\n=== SUMMARY ===\n";
        echo "Total Tests: " . count($this->testResults) . "\n";
        echo "Passed: $passed\n";
        echo "Failed: $failed\n";
        echo "Success Rate: " . round(($passed / count($this->testResults)) * 100, 2) . "%\n";
        
        if ($failed > 0) {
            echo "\n=== FAILED TESTS ===\n";
            foreach ($this->testResults as $result) {
                if ($result['status'] === 'FAIL') {
                    echo "✗ {$result['test']}: {$result['message']}\n";
                }
            }
        }
    }
}

// Run the tests
$tester = new FunctionalityTester();
$tester->runAllTests();
?>
