<?php

class Projet {

    private $conn;
    private $table = "projets";

    public function __construct($db){
        $this->conn = $db;
    }

    public function create($data){

        $sql = "INSERT INTO $this->table
        (titre, description, type_projet, date_debut, date_fin, statut)
        VALUES (?,?,?,?,?,?)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $data["titre"],
            $data["description"],
            $data["type_projet"],
            $data["date_debut"],
            $data["date_fin"],
            $data["statut"]
        ]);
    }

    public function getAll(){
        return $this->conn->query("SELECT * FROM $this->table ORDER BY date_creation DESC");
    }

    public function getById($id){
        $stmt = $this->conn->prepare("SELECT * FROM $this->table WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id,$data){

        $sql = "UPDATE $this->table SET
                titre=?, description=?, type_projet=?, date_debut=?, date_fin=?, statut=?
                WHERE id=?";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $data["titre"],
            $data["description"],
            $data["type_projet"],
            $data["date_debut"],
            $data["date_fin"],
            $data["statut"],
            $id
        ]);
    }

    public function delete($id){
        $stmt = $this->conn->prepare("DELETE FROM $this->table WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function countDevelopers($id){
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM affections WHERE projet_id=?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn();
    }
}
?>
