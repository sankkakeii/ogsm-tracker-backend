<?php

namespace App\Controllers;

use App\Models\Measure;
use App\Models\Strategy;
use App\Models\Goal;
use App\Models\Objective;

class MeasureController extends BaseController {
    private $measureModel;
    private $strategyModel;
    private $goalModel;
    private $objectiveModel;
    private $authController;

    public function __construct() {
        $this->measureModel = new Measure();
        $this->strategyModel = new Strategy();
        $this->goalModel = new Goal();
        $this->objectiveModel = new Objective();
        $this->authController = new AuthController();
    }

    public function index($strategyId) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        // Verify strategy, goal, and objective belong to user
        $strategy = $this->strategyModel->find($strategyId);
        if (!$strategy) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Strategy not found'], 404);
        }
        
        $goal = $this->goalModel->find($strategy['goal_id']);
        $objective = $this->objectiveModel->find($goal['objective_id']);
        
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $measures = $this->measureModel->getByStrategy($strategyId);
        $this->jsonResponse(['status' => 'success', 'data' => $measures]);
    }

    public function show($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $measure = $this->measureModel->find($id);
        if (!$measure) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Measure not found'], 404);
        }

        // Verify the measure's strategy, goal, and objective belong to the user
        $strategy = $this->strategyModel->find($measure['strategy_id']);
        $goal = $this->goalModel->find($strategy['goal_id']);
        $objective = $this->objectiveModel->find($goal['objective_id']);
        
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $this->jsonResponse(['status' => 'success', 'data' => $measure]);
    }

    public function store($strategyId) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        // Verify strategy exists and belongs to user
        $strategy = $this->strategyModel->find($strategyId);
        if (!$strategy) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Strategy not found'], 404);
        }
        
        $goal = $this->goalModel->find($strategy['goal_id']);
        $objective = $this->objectiveModel->find($goal['objective_id']);
        
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $data = $this->getRequestData();
        $this->validateRequiredFields($data, ['title', 'target_value', 'unit']);
        
        $data['strategy_id'] = $strategyId;
        $data['status'] = $data['status'] ?? 'pending';
        $data['current_value'] = $data['current_value'] ?? 0;
        
        $measureId = $this->measureModel->create($data);
        
        if ($measureId) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Measure created successfully',
                'measure_id' => $measureId
            ], 201);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to create measure'
            ], 500);
        }
    }

    public function update($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $measure = $this->measureModel->find($id);
        if (!$measure) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Measure not found'], 404);
        }

        // Verify the measure's strategy, goal, and objective belong to the user
        $strategy = $this->strategyModel->find($measure['strategy_id']);
        $goal = $this->goalModel->find($strategy['goal_id']);
        $objective = $this->objectiveModel->find($goal['objective_id']);
        
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $data = $this->getRequestData();
        
        // If updating current_value, check if target is reached
        if (isset($data['current_value'])) {
            $targetValue = $data['target_value'] ?? $measure['target_value'];
            if ($data['current_value'] >= $targetValue) {
                $data['status'] = 'completed';
            } else {
                $data['status'] = 'in_progress';
            }
        }
        
        $success = $this->measureModel->update($id, $data);
        
        if ($success) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Measure updated successfully'
            ]);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to update measure'
            ], 500);
        }
    }

    public function updateProgress($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $measure = $this->measureModel->find($id);
        if (!$measure) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Measure not found'], 404);
        }

        // Verify the measure's strategy, goal, and objective belong to the user
        $strategy = $this->strategyModel->find($measure['strategy_id']);
        $goal = $this->goalModel->find($strategy['goal_id']);
        $objective = $this->objectiveModel->find($goal['objective_id']);
        
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $data = $this->getRequestData();
        $this->validateRequiredFields($data, ['current_value']);
        
        $success = $this->measureModel->updateProgress($id, $data['current_value']);
        
        if ($success) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Measure progress updated successfully'
            ]);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to update measure progress'
            ], 500);
        }
    }

    public function destroy($id) {
        $user = $this->authController->validateToken();
        if (!$user) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $measure = $this->measureModel->find($id);
        if (!$measure) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Measure not found'], 404);
        }

        // Verify the measure's strategy, goal, and objective belong to the user
        $strategy = $this->strategyModel->find($measure['strategy_id']);
        $goal = $this->goalModel->find($strategy['goal_id']);
        $objective = $this->objectiveModel->find($goal['objective_id']);
        
        if ($objective['user_id'] != $user['user_id']) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $success = $this->measureModel->delete($id);
        
        if ($success) {
            $this->jsonResponse([
                'status' => 'success',
                'message' => 'Measure deleted successfully'
            ]);
        } else {
            $this->jsonResponse([
                'status' => 'error',
                'message' => 'Failed to delete measure'
            ], 500);
        }
    }
}
