<?php

namespace App\Models;

class Measure extends BaseModel {
    protected $table = 'measures';
    protected $fillable = [
        'strategy_id', 
        'title', 
        'target_value', 
        'current_value', 
        'unit', 
        'frequency', 
        'status'
    ];

    public function getByStrategy($strategyId) {
        return $this->where('strategy_id', '=', $strategyId);
    }

    public function updateProgress($id, $currentValue) {
        $data = [
            'current_value' => $currentValue,
            'status' => $currentValue >= $this->find($id)['target_value'] ? 'completed' : 'in_progress'
        ];
        return $this->update($id, $data);
    }
}
