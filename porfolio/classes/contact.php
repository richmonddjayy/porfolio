<?php
// classes/Contact.php
class Contact {
    private $conn;
    private $table = 'contacts';

    public function __construct($db) { $this->conn = $db; }

    public function getContacts() {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    public function addContact($data) {
        $sql = "INSERT INTO {$this->table} (name, email, message) VALUES (:name, :email, :message)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':name'=>$data['name'], ':email'=>$data['email'], ':message'=>$data['message']]);
        return $this->conn->lastInsertId();
    }

    public function deleteContact($id) {
        $sql = "DELETE FROM {$this->table} WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id'=>$id]);
        return $stmt->rowCount() > 0;
    }
}
