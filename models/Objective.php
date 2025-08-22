<?php

namespace App\Models;

class Objective extends BaseModel {
    protected $table = 'objectives';
    protected $fillable = ['user_id', 'title', 'description', 'start_date', 'end_date', 'status'];

    public function getByUser($userId) {
        return $this->where('user_id', '=', $userId);
    }
}
