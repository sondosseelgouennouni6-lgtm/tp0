<?php
require "../../config/database.php";
$db = (new Database())->getConnection();

$id = $_GET["id"];

if(isset($_POST["ok"])){
    $db->prepare("DELETE FROM technologies WHERE id=?")->execute([$id]);
    header("Location: liste.php");
}
?>

<h3>Confirmer suppression ?</h3>

<form method="post">
<button name="ok">Oui</button>
<a href="liste.php">Annuler</a>
</form>
