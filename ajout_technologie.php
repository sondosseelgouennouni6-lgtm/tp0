<?php
require "../../config/database.php";
$db = (new Database())->getConnection();

if($_POST){
    $stmt = $db->prepare("INSERT INTO technologies(nom,description) VALUES(?,?)");
    $stmt->execute([$_POST["nom"], $_POST["description"]]);
    header("Location: liste.php");
}
?>

<form method="post">
Nom : <input name="nom"><br>
Description : <textarea name="description"></textarea><br>

<button type="submit">Enregistrer</button>
</form>
