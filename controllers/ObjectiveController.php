<?php

namespace App\Controllers;

use App\Models\Objective;

class ObjectiveController extends BaseController {
    private $objectiveModel;
    private $authController;

    public function __construct() {
        $this->objectiveModel = new Objective();
        $this->authController = new AuthController();
    }

    public function index() {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $objectives = $this->objectiveModel->getByUser($user['user_id']);
        $this->jsonResponse(['status' => 'success', 'data' => $objectives]);
    }

    public function show($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $objective = $this->objectiveModel->find($id);
        
        if (!$objective || $objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Objective not found'], 404);
        }

        $this->jsonResponse(['status' => 'success', 'data' => $objective]);
    }

    public function store() {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $data = $this->getRequestData();
        $this->validateRequiredFields($data, ['title']);
        
        $data['user_id'] = $user['user_id'];
        $data['status'] = $data['status'] ?? 'active';
        
        $objectiveId = $this->objectiveModel->create($data);
        
        if ($objectiveId) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Objective created successfully',
                'objective_id' => $objectiveId
            ], 201);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to create objective'
            ], 500);
        }
    }

    public function update($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $objective = $this->objectiveModel->find($id);
        if (!$objective || $objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Objective not found'], 404);
        }

        $data = $this->getRequestData();
        $success = $this->objectiveModel->update($id, $data);
        
        if ($success) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Objective updated successfully'
            ]);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to update objective'
            ], 500);
        }
    }

    public function destroy($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $objective = $this->objectiveModel->find($id);
        if (!$objective || $objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Objective not found'], 404);
        }

        $success = $this->objectiveModel->delete($id);
        
        if ($success) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Objective deleted successfully'
            ]);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to delete objective'
            ], 500);
        }
    }
}
