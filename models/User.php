<?php

namespace App\Models;

class User extends BaseModel {
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password'];

    public function findByEmail($email) {
        $result = $this->where('email', '=', $email);
        return !empty($result) ? $result[0] : null;
    }

    public function createUser($data) {
        // Hash the password before saving
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->create($data);
    }

    public function verifyPassword($password, $hashedPassword) {
        return password_verify($password, $hashedPassword);
    }
}
