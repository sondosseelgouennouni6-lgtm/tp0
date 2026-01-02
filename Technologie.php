<?php

class Technologie {

    private $conn;
    private $table = "technologies";

    public function __construct($db){
        $this->conn = $db;
    }

    public function create($nom, $description){
        $sql = "INSERT INTO $this->table (nom, description) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nom, $description]);
    }

    public function getAll(){
        $sql = "SELECT * FROM $this->table ORDER BY nom";
        return $this->conn->query($sql);
    }

    public function getById($id){
        $sql = "SELECT * FROM $this->table WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id,$nom,$description){
        $sql = "UPDATE $this->table SET nom=?, description=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nom,$description,$id]);
    }

    public function delete($id){
        $sql = "DELETE FROM $this->table WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function countProjects($tech_id){
        $sql = "SELECT COUNT(*) FROM projet_technologie WHERE technologie_id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$tech_id]);
        return $stmt->fetchColumn();
    }
}
?>
