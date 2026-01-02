<?php

class Affectation {

    private $conn;
    private $table = "affections";

    public function __construct($db){
        $this->conn = $db;
    }

    public function create($dev,$projet,$role){

        $chk = $this->conn->prepare("
            SELECT COUNT(*) FROM $this->table
            WHERE developpeur_id=? AND projet_id=?
        ");
        $chk->execute([$dev,$projet]);

        if($chk->fetchColumn() > 0){
            return "exists";
        }

        $st = $this->conn->prepare("SELECT statut FROM projets WHERE id=?");
        $st->execute([$projet]);
        if($st->fetchColumn() != "en cours"){
            return "not_in_progress";
        }

        $stmt = $this->conn->prepare("
            INSERT INTO $this->table(developpeur_id,projet_id,role)
            VALUES (?,?,?)
        ");

        $stmt->execute([$dev,$projet,$role]);

        return "ok";
    }

    public function getAll(){
        return $this->conn->query("
            SELECT a.id,d.nom,p.titre,p.statut,a.role,a.date_affectation
            FROM affections a
            JOIN developpeurs d ON a.developpeur_id=d.id
            JOIN projets p ON a.projet_id=p.id
        ");
    }

    public function update($id,$dev,$projet,$role){
        $stmt = $this->conn->prepare("
            UPDATE affections SET developpeur_id=?, projet_id=?, role=? WHERE id=?
        ");
        return $stmt->execute([$dev,$projet,$role,$id]);
    }

    public function delete($id){
        $stmt = $this->conn->prepare("DELETE FROM affections WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>
