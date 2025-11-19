<?php
// classes/Profile.php
class Profile {
    private $conn;
    private $table = 'profile';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getProfile($id = 1) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function updateProfile($data) {
        $sql = "UPDATE {$this->table} SET fullname = :fullname, headline=:headline, bio=:bio, email=:email, phone=:phone, location=:location, avatar=:avatar WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':fullname'=>$data['fullname'] ?? null,
            ':headline'=>$data['headline'] ?? null,
            ':bio'=>$data['bio'] ?? null,
            ':email'=>$data['email'] ?? null,
            ':phone'=>$data['phone'] ?? null,
            ':location'=>$data['location'] ?? null,
            ':avatar'=>$data['avatar'] ?? null,
            ':id'=>$data['id'] ?? 1
        ]);
        return $stmt->rowCount() > 0;
    }

    public function addProfile($data) {
        $sql = "INSERT INTO {$this->table} (fullname, headline, bio, email, phone, location, avatar) VALUES (:fullname,:headline,:bio,:email,:phone,:location,:avatar)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':fullname'=>$data['fullname'],
            ':headline'=>$data['headline'] ?? null,
            ':bio'=>$data['bio'] ?? null,
            ':email'=>$data['email'] ?? null,
            ':phone'=>$data['phone'] ?? null,
            ':location'=>$data['location'] ?? null,
            ':avatar'=>$data['avatar'] ?? null
        ]);
        return $this->conn->lastInsertId();
    }
}
