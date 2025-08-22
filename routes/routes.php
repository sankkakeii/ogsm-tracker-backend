<?php

use App\Controllers\AuthController;
use App\Controllers\ObjectiveController;
use App\Controllers\GoalController;
use App\Controllers\StrategyController;
use App\Controllers\MeasureController;

// Set CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Get request method and path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($path, '/');

// Route the request
switch (true) {
    // Auth routes
    case $path === '/api/register' && $method === 'POST':
        $authController = new AuthController();
        $authController->register();
        break;
        
    case $path === '/api/login' && $method === 'POST':
        $authController = new AuthController();
        $authController->login();
        break;
    
    // Objectives routes
    case $path === '/api/objectives' && $method === 'GET':
        $controller = new ObjectiveController();
        $controller->index();
        break;
        
    case $path === '/api/objectives' && $method === 'POST':
        $controller = new ObjectiveController();
        $controller->store();
        break;
        
    case preg_match('#^/api/objectives/(\d+)$#', $path, $matches) && $method === 'GET':
        $controller = new ObjectiveController();
        $controller->show($matches[1]);
        break;
        
    case preg_match('#^/api/objectives/(\d+)$#', $path, $matches) && $method === 'PUT':
        $controller = new ObjectiveController();
        $controller->update($matches[1]);
        break;
        
    case preg_match('#^/api/objectives/(\d+)$#', $path, $matches) && $method === 'DELETE':
        $controller = new ObjectiveController();
        $controller->destroy($matches[1]);
        break;
    
    // Goals routes
    case preg_match('#^/api/objectives/(\d+)/goals$#', $path, $matches) && $method === 'GET':
        $controller = new GoalController();
        $controller->index($matches[1]);
        break;
        
    case preg_match('#^/api/objectives/(\d+)/goals$#', $path, $matches) && $method === 'POST':
        $controller = new GoalController();
        $controller->store($matches[1]);
        break;
        
    case preg_match('#^/api/goals/(\d+)$#', $path, $matches) && $method === 'GET':
        $controller = new GoalController();
        $controller->show($matches[1]);
        break;
        
    case preg_match('#^/api/goals/(\d+)$#', $path, $matches) && $method === 'PUT':
        $controller = new GoalController();
        $controller->update($matches[1]);
        break;
        
    case preg_match('#^/api/goals/(\d+)$#', $path, $matches) && $method === 'DELETE':
        $controller = new GoalController();
        $controller->destroy($matches[1]);
        break;
    
    // Strategies routes
    case preg_match('#^/api/goals/(\d+)/strategies$#', $path, $matches) && $method === 'GET':
        $controller = new StrategyController();
        $controller->index($matches[1]);
        break;
        
    case preg_match('#^/api/goals/(\d+)/strategies$#', $path, $matches) && $method === 'POST':
        $controller = new StrategyController();
        $controller->store($matches[1]);
        break;
        
    case preg_match('#^/api/strategies/(\d+)$#', $path, $matches) && $method === 'GET':
        $controller = new StrategyController();
        $controller->show($matches[1]);
        break;
        
    case preg_match('#^/api/strategies/(\d+)$#', $path, $matches) && $method === 'PUT':
        $controller = new StrategyController();
        $controller->update($matches[1]);
        break;
        
    case preg_match('#^/api/strategies/(\d+)$#', $path, $matches) && $method === 'DELETE':
        $controller = new StrategyController();
        $controller->destroy($matches[1]);
        break;
    
    // Measures routes
    case preg_match('#^/api/strategies/(\d+)/measures$#', $path, $matches) && $method === 'GET':
        $controller = new MeasureController();
        $controller->index($matches[1]);
        break;
        
    case preg_match('#^/api/strategies/(\d+)/measures$#', $path, $matches) && $method === 'POST':
        $controller = new MeasureController();
        $controller->store($matches[1]);
        break;
        
    case preg_match('#^/api/measures/(\d+)$#', $path, $matches) && $method === 'GET':
        $controller = new MeasureController();
        $controller->show($matches[1]);
        break;
        
    case preg_match('#^/api/measures/(\d+)$#', $path, $matches) && $method === 'PUT':
        $controller = new MeasureController();
        $controller->update($matches[1]);
        break;
        
    case preg_match('#^/api/measures/(\d+)/progress$#', $path, $matches) && $method === 'PUT':
        $controller = new MeasureController();
        $controller->updateProgress($matches[1]);
        break;
        
    case preg_match('#^/api/measures/(\d+)$#', $path, $matches) && $method === 'DELETE':
        $controller = new MeasureController();
        $controller->destroy($matches[1]);
        break;
    
    // Default 404
    default:
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Not Found']);
        break;
}
