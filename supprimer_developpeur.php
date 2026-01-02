<?php
require "../../config/database.php";
$db = (new Database())->getConnection();

$id = $_GET["id"];

if(isset($_POST["ok"])){

    $stmt = $db->prepare("DELETE FROM developpeurs WHERE id=?");
    $stmt->execute([$id]);

    header("Location: liste.php");
}
?>

<h3>Voulez-vous vraiment supprimer ?</h3>

<form method="post">
<button name="ok">Oui</button>
<a href="liste.php">Annuler</a>
</form>
