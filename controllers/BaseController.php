<?php

namespace App\Controllers;

class BaseController {
    protected function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function getRequestData() {
        $data = file_get_contents('php://input');
        return json_decode($data, true) ?? [];
    }

    protected function validateRequiredFields($data, $requiredFields) {
        $missing = [];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $missing[] = $field;
            }
        }
        
        if (!empty($missing)) {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Missing required fields',
                'missing_fields' => $missing
            ], 400);
        }
        
        return true;
    }
}
