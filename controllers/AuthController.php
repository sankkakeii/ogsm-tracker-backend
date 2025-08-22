<?php

namespace App\Controllers;

use App\Models\User;

class AuthController extends BaseController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register() {
        $data = $this->getRequestData();
        $this->validateRequiredFields($data, ['name', 'email', 'password']);

        // Check if user already exists
        if ($this->userModel->findByEmail($data['email'])) {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Email already registered'
            ], 400);
        }

        $userId = $this->userModel->createUser($data);
        
        if ($userId) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'User registered successfully',
                'user_id' => $userId
            ], 201);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to register user'
            ], 500);
        }
    }

    public function login() {
        $data = $this->getRequestData();
        $this->validateRequiredFields($data, ['email', 'password']);

        $user = $this->userModel->findByEmail($data['email']);
        
        if (!$user || !$this->userModel->verifyPassword($data['password'], $user['password'])) {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Invalid email or password'
            ], 401);
        }

        $token = $this->generateJwtToken($user['id'], $user['email']);
        
        $this->jsonResponse([
            'status' => 'success',
            'message' => 'Login successful',
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ]);
    }

    private function generateJwtToken($userId, $email) {
        $config = require __DIR__ . '/../config/database.php';
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode([
            'user_id' => $userId,
            'email' => $email,
            'iat' => time(),
            'exp' => time() + $config['jwt']['expiration']
        ]);
        
        $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, $config['jwt']['secret'], true);
        $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
        
        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }

    public function validateToken() {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';
        
        if (empty($authHeader) || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return false;
        }
        
        $token = $matches[1];
        $config = require __DIR__ . '/../config/database.php';
        
        list($header, $payload, $signature) = explode('.', $token);
        $validSignature = hash_hmac('sha256', "$header.$payload", $config['jwt']['secret'], true);
        $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($validSignature));
        
        if ($base64UrlSignature !== $signature) {
            return false;
        }
        
        $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $payload)), true);
        
        if (time() > $payload['exp']) {
            return false;
        }
        
        return $payload;
    }
}
