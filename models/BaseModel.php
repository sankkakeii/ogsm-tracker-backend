<?php

namespace App\Models;

use PDO;
use PDOException;

class BaseModel {
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];
    protected $db;

    public function __construct() {
        $config = require __DIR__ . '/../config/database.php';
        $dbFile = __DIR__ . '/../database/ogsm.sqlite';
        
        try {
            $this->db = new PDO("sqlite:$dbFile");
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public function all() {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data) {
        $filteredData = array_intersect_key($data, array_flip($this->fillable));
        $columns = implode(', ', array_keys($filteredData));
        $placeholders = ':' . implode(', :', array_keys($filteredData));
        
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($filteredData) ? $this->db->lastInsertId() : false;
    }

    public function update($id, array $data) {
        $filteredData = array_intersect_key($data, array_flip($this->fillable));
        $setClause = [];
        
        foreach ($filteredData as $key => $value) {
            $setClause[] = "$key = :$key";
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $setClause) . " WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        $filteredData['id'] = $id;
        
        return $stmt->execute($filteredData);
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function where($column, $operator, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE $column $operator :value";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':value' => $value]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
