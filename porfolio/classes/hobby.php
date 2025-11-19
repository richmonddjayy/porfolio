<?php
// classes/Hobby.php
class Hobby {
    private $conn;
    private $table = 'hobbies';

    public function __construct($db) { $this->conn = $db; }

    public function getHobbies($profile_id = 1) {
        $sql = "SELECT * FROM {$this->table} WHERE profile_id = :pid ORDER BY id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':pid'=>$profile_id]);
        return $stmt->fetchAll();
    }

    public function addHobby($data) {
        $sql = "INSERT INTO {$this->table} (profile_id, name, description) VALUES (:pid, :name, :desc)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':pid'=>$data['profile_id'] ?? 1, ':name'=>$data['name'], ':desc'=>$data['description'] ?? null]);
        return $this->conn->lastInsertId();
    }

    public function updateHobby($data) {
        $sql = "UPDATE {$this->table} SET name=:name, description=:desc WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':name'=>$data['name'], ':desc'=>$data['description'], ':id'=>$data['id']]);
        return $stmt->rowCount() > 0;
    }

    public function deleteHobby($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id'=>$id]);
        return $stmt->rowCount() > 0;
    }
}
