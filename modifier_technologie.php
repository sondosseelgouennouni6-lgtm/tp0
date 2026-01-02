<?php
require "../../config/database.php";
$db = (new Database())->getConnection();

$id = $_GET["id"];

$stmt = $db->prepare("SELECT * FROM technologies WHERE id=?");
$stmt->execute([$id]);
$t = $stmt->fetch();

if($_POST){
    $up = $db->prepare("UPDATE technologies SET nom=?,description=? WHERE id=?");
    $up->execute([$_POST["nom"], $_POST["description"], $id]);
    header("Location: liste.php");
}
?>

<form method="post">
Nom : <input name="nom" value="<?= $t['nom'] ?>"><br>
Description :
<textarea name="description"><?= $t['description'] ?></textarea><br>

<button>Modifier</button>
</form>
