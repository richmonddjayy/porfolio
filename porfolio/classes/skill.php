<?php
// classes/Skill.php
class Skill {
    private $conn;
    private $table = 'skills';

    public function __construct($db) { $this->conn = $db; }

    public function getSkills($profile_id = 1) {
        $sql = "SELECT * FROM {$this->table} WHERE profile_id = :pid ORDER BY proficiency DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':pid'=>$profile_id]);
        return $stmt->fetchAll();
    }

    public function addSkill($data) {
        $sql = "INSERT INTO {$this->table} (profile_id, name, proficiency, type) VALUES (:pid, :name, :prof, :type)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':pid'=>$data['profile_id'] ?? 1,
            ':name'=>$data['name'],
            ':prof'=>$data['proficiency'] ?? 50,
            ':type'=>$data['type'] ?? 'technical'
        ]);
        return $this->conn->lastInsertId();
    }

    public function updateSkill($data) {
        $sql = "UPDATE {$this->table} SET name=:name, proficiency=:prof, type=:type WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':name'=>$data['name'], ':prof'=>$data['proficiency'], ':type'=>$data['type'], ':id'=>$data['id']]);
        return $stmt->rowCount() > 0;
    }

    public function deleteSkill($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id'=>$id]);
        return $stmt->rowCount() > 0;
    }
}
