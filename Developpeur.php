<?php

class Developpeur {

    private $conn;
    private $table = "developpeurs";

    public function __construct($db){
        $this->conn = $db;
    }

    public function getAll($nom = ""){
        $sql = "SELECT * FROM developpeurs WHERE nom LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["%".$nom."%"]);
        return $stmt;
    }

    public function create($data){
        $sql = "INSERT INTO developpeurs(nom,email,mot_de_passe,specialite,image)
                VALUES (?,?,?,?,?)";

        $stmt = $this->conn->prepare($sql);
        $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT);

        return $stmt->execute([
            $data['nom'],
            $data['email'],
            $data['mot_de_passe'],
            $data['specialite'],
            $data['image']
        ]);
    }
}
?>
