<?php

namespace App\Controllers;

use App\Models\Goal;
use App\Models\Objective;

class GoalController extends BaseController {
    private $goalModel;
    private $objectiveModel;
    private $authController;

    public function __construct() {
        $this->goalModel = new Goal();
        $this->objectiveModel = new Objective();
        $this->authController = new AuthController();
    }

    public function index($objectiveId) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        // Verify objective belongs to user
        $objective = $this->objectiveModel->find($objectiveId);
        if (!$objective || $objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Objective not found'], 404);
        }

        $goals = $this->goalModel->getByObjective($objectiveId);
        $this->jsonResponse(['status' => 'success', 'data' => $goals]);
    }

    public function show($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $goal = $this->goalModel->find($id);
        if (!$goal) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Goal not found'], 404);
        }

        // Verify the goal's objective belongs to the user
        $objective = $this->objectiveModel->find($goal['objective_id']);
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $this->jsonResponse(['status' => 'success', 'data' => $goal]);
    }

    public function store($objectiveId) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        // Verify objective exists and belongs to user
        $objective = $this->objectiveModel->find($objectiveId);
        if (!$objective || $objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Objective not found'], 404);
        }

        $data = $this->getRequestData();
        $this->validateRequiredFields($data, ['title']);
        
        $data['objective_id'] = $objectiveId;
        $data['status'] = $data['status'] ?? 'pending';
        
        $goalId = $this->goalModel->create($data);
        
        if ($goalId) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Goal created successfully',
                'goal_id' => $goalId
            ], 201);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to create goal'
            ], 500);
        }
    }

    public function update($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $goal = $this->goalModel->find($id);
        if (!$goal) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Goal not found'], 404);
        }

        // Verify the goal's objective belongs to the user
        $objective = $this->objectiveModel->find($goal['objective_id']);
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $data = $this->getRequestData();
        $success = $this->goalModel->update($id, $data);
        
        if ($success) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Goal updated successfully'
            ]);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to update goal'
            ], 500);
        }
    }

    public function destroy($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $goal = $this->goalModel->find($id);
        if (!$goal) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Goal not found'], 404);
        }

        // Verify the goal's objective belongs to the user
        $objective = $this->objectiveModel->find($goal['objective_id']);
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $success = $this->goalModel->delete($id);
        
        if ($success) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Goal deleted successfully'
            ]);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to delete goal'
            ], 500);
        }
    }
}
