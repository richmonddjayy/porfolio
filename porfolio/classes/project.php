<?php
// classes/Project.php
class Project {
    private $conn;
    private $table = 'projects';

    public function __construct($db) { $this->conn = $db; }

    public function getProjects($profile_id = 1) {
        $sql = "SELECT * FROM {$this->table} WHERE profile_id = :pid ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':pid'=>$profile_id]);
        return $stmt->fetchAll();
    }

    public function addProject($data) {
        $sql = "INSERT INTO {$this->table} (profile_id, title, description, link, tech_stack) VALUES (:pid, :title, :desc, :link, :tech)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':pid'=>$data['profile_id'] ?? 1,
            ':title'=>$data['title'],
            ':desc'=>$data['description'] ?? null,
            ':link'=>$data['link'] ?? null,
            ':tech'=>$data['tech_stack'] ?? null
        ]);
        return $this->conn->lastInsertId();
    }

    public function updateProject($data) {
        $sql = "UPDATE {$this->table} SET title=:title, description=:desc, link=:link, tech_stack=:tech WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':title'=>$data['title'], ':desc'=>$data['description'], ':link'=>$data['link'], ':tech'=>$data['tech_stack'], ':id'=>$data['id']]);
        return $stmt->rowCount() > 0;
    }

    public function deleteProject($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id'=>$id]);
        return $stmt->rowCount() > 0;
    }
}
