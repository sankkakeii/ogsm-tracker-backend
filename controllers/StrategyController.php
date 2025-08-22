<?php

namespace App\Controllers;

use App\Models\Strategy;
use App\Models\Goal;
use App\Models\Objective;

class StrategyController extends BaseController {
    private $strategyModel;
    private $goalModel;
    private $objectiveModel;
    private $authController;

    public function __construct() {
        $this->strategyModel = new Strategy();
        $this->goalModel = new Goal();
        $this->objectiveModel = new Objective();
        $this->authController = new AuthController();
    }

    public function index($goalId) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        // Verify goal and objective belong to user
        $goal = $this->goalModel->find($goalId);
        if (!$goal) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Goal not found'], 404);
        }
        
        $objective = $this->objectiveModel->find($goal['objective_id']);
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $strategies = $this->strategyModel->getByGoal($goalId);
        $this->jsonResponse(['status' => 'success', 'data' => $strategies]);
    }

    public function show($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $strategy = $this->strategyModel->find($id);
        if (!$strategy) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Strategy not found'], 404);
        }

        // Verify the strategy's goal and objective belong to the user
        $goal = $this->goalModel->find($strategy['goal_id']);
        $objective = $this->objectiveModel->find($goal['objective_id']);
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $this->jsonResponse(['status' => 'success', 'data' => $strategy]);
    }

    public function store($goalId) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        // Verify goal exists and belongs to user
        $goal = $this->goalModel->find($goalId);
        if (!$goal) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Goal not found'], 404);
        }
        
        $objective = $this->objectiveModel->find($goal['objective_id']);
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $data = $this->getRequestData();
        $this->validateRequiredFields($data, ['title']);
        
        $data['goal_id'] = $goalId;
        $data['status'] = $data['status'] ?? 'pending';
        
        $strategyId = $this->strategyModel->create($data);
        
        if ($strategyId) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Strategy created successfully',
                'strategy_id' => $strategyId
            ], 201);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to create strategy'
            ], 500);
        }
    }

    public function update($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $strategy = $this->strategyModel->find($id);
        if (!$strategy) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Strategy not found'], 404);
        }

        // Verify the strategy's goal and objective belong to the user
        $goal = $this->goalModel->find($strategy['goal_id']);
        $objective = $this->objectiveModel->find($goal['objective_id']);
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $data = $this->getRequestData();
        $success = $this->strategyModel->update($id, $data);
        
        if ($success) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Strategy updated successfully'
            ]);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to update strategy'
            ], 500);
        }
    }

    public function destroy($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $strategy = $this->strategyModel->find($id);
        if (!$strategy) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Strategy not found'], 404);
        }

        // Verify the strategy's goal and objective belong to the user
        $goal = $this->goalModel->find($strategy['goal_id']);
        $objective = $this->objectiveModel->find($goal['objective_id']);
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $success = $this->strategyModel->delete($id);
        
        if ($success) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Strategy deleted successfully'
            ]);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to delete strategy'
            ], 500);
        }
    }
}
