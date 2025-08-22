<?php

namespace App\Models;

class Goal extends BaseModel {
    protected $table = 'goals';
    protected $fillable = ['objective_id', 'title', 'description', 'target_date', 'status'];

    public function getByObjective($objectiveId) {
        return $this->where('objective_id', '=', $objectiveId);
    }
}
