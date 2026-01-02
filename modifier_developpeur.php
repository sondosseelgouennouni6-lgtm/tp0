<?php
require "../../config/database.php";
$db = (new Database())->getConnection();

$id = $_GET["id"];

$stmt = $db->prepare("SELECT * FROM developpeurs WHERE id=?");
$stmt->execute([$id]);
$d = $stmt->fetch();

if($_POST){
    $up = $db->prepare("
        UPDATE developpeurs SET nom=?, email=?, specialite=? WHERE id=?
    ");
    $up->execute([
        $_POST["nom"],
        $_POST["email"],
        $_POST["specialite"],
        $id
    ]);

    header("Location: liste.php");
}
?>

<form method="post">
Nom : <input name="nom" value="<?= $d['nom'] ?>"><br>
Email : <input name="email" value="<?= $d['email'] ?>"><br>
Spécialité : <input name="specialite" value="<?= $d['specialite'] ?>"><br>

<button type="submit">Modifier</button>
</form>
