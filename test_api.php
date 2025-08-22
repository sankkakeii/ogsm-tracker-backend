<?php

// Test API endpoints
class ApiTester {
    private $baseUrl = 'http://localhost:8000';
    private $token = '';
    
    public function runTests() {
        try {
            echo "=== Starting API Tests ===\n";
            
            // Test user registration
            $this->testRegister();
            
            // Test login
            $this->testLogin();
            
            // Test objectives
            $objectiveId = $this->testObjectives();
            
            // Test goals
            $goalId = $this->testGoals($objectiveId);
            
            // Test strategies
            $strategyId = $this->testStrategies($goalId);
            
            // Test measures
            $this->testMeasures($strategyId);
            
            echo "=== All tests completed successfully ===\n";
            
        } catch (Exception $e) {
            echo "Test failed: " . $e->getMessage() . "\n";
        }
    }
    
    private function makeRequest($method, $endpoint, $data = null) {
        $url = $this->baseUrl . $endpoint;
        echo "\n  Making $method request to: $url\n";
        
        $ch = curl_init($url);
        
        $headers = [
            'Content-Type: application/json',
            'Accept: application/json'
        ];
        
        if ($this->token) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_HEADER => false,
            CURLOPT_VERBOSE => false,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0
        ]);
        
        if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
            $jsonData = json_encode($data);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
            echo "  Request data: $jsonData\n";
        }
        
        if ($method !== 'GET') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new Exception("cURL Error: $error");
        }
        
        curl_close($ch);
        
        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $decoded = $response;
        }
        
        echo "  Response status: $httpCode\n";
        echo "  Response: " . (is_string($decoded) ? $decoded : json_encode($decoded, JSON_PRETTY_PRINT)) . "\n";
        
        if ($httpCode >= 400) {
            $errorMsg = is_array($decoded) ? ($decoded['message'] ?? 'Unknown error') : 'Invalid JSON response';
            throw new Exception("API request failed with status $httpCode: $errorMsg");
        }
        
        return $decoded;
    }
    
    private function testRegister() {
        echo "Testing user registration... ";
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123'
        ];
        
        $response = $this->makeRequest('POST', '/api/register', $data);
        echo "OK\n";
        return $response;
    }
    
    private function testLogin() {
        echo "Testing user login... ";
        $data = [
            'email' => 'test@example.com',
            'password' => 'password123'
        ];
        
        $response = $this->makeRequest('POST', '/api/login', $data);
        $this->token = $response['token'];
        echo "OK\n";
        return $response;
    }
    
    private function testObjectives() {
        echo "Testing objectives...\n";
        
        // Create objective
        echo "  Creating objective... ";
        $data = [
            'title' => 'Test Objective',
            'description' => 'This is a test objective',
            'start_date' => date('Y-m-d'),
            'end_date' => date('Y-m-d', strtotime('+1 year'))
        ];
        
        $response = $this->makeRequest('POST', '/api/objectives', $data);
        $objectiveId = $response['objective_id'];
        echo "Created with ID: $objectiveId\n";
        
        // Get objective
        echo "  Getting objective... ";
        $response = $this->makeRequest('GET', "/api/objectives/$objectiveId");
        echo "OK\n";
        
        return $objectiveId;
    }
    
    private function testGoals($objectiveId) {
        echo "Testing goals...\n";
        
        // Create goal
        echo "  Creating goal... ";
        $data = [
            'title' => 'Test Goal',
            'description' => 'This is a test goal',
            'target_date' => date('Y-m-d', strtotime('+6 months'))
        ];
        
        $response = $this->makeRequest('POST', "/api/objectives/$objectiveId/goals", $data);
        $goalId = $response['goal_id'];
        echo "Created with ID: $goalId\n";
        
        return $goalId;
    }
    
    private function testStrategies($goalId) {
        echo "Testing strategies...\n";
        
        // Create strategy
        echo "  Creating strategy... ";
        $data = [
            'title' => 'Test Strategy',
            'description' => 'This is a test strategy'
        ];
        
        $response = $this->makeRequest('POST', "/api/goals/$goalId/strategies", $data);
        $strategyId = $response['strategy_id'];
        echo "Created with ID: $strategyId\n";
        
        return $strategyId;
    }
    
    private function testMeasures($strategyId) {
        echo "Testing measures...\n";
        
        // Create measure
        echo "  Creating measure... ";
        $data = [
            'title' => 'Test Measure',
            'target_value' => 100,
            'unit' => 'units',
            'frequency' => 'monthly'
        ];
        
        $response = $this->makeRequest('POST', "/api/strategies/$strategyId/measures", $data);
        $measureId = $response['measure_id'];
        echo "Created with ID: $measureId\n";
        
        // Update measure progress
        echo "  Updating measure progress... ";
        $data = ['current_value' => 50];
        $response = $this->makeRequest('PUT', "/api/measures/$measureId/progress", $data);
        echo "OK\n";
        
        // Get measure
        echo "  Getting measure... ";
        $response = $this->makeRequest('GET', "/api/measures/$measureId");
        echo "OK\n";
    }
}

// Run the tests
$tester = new ApiTester();
$tester->runTests();
