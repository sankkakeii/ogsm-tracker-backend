<?php

namespace App\Models;

class Strategy extends BaseModel {
    protected $table = 'strategies';
    protected $fillable = ['goal_id', 'title', 'description', 'status'];

    public function getByGoal($goalId) {
        return $this->where('goal_id', '=', $goalId);
    }
}
