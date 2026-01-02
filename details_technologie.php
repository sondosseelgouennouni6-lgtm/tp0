<?php
require "../../config/database.php";
$db = (new Database())->getConnection();

$id = $_GET["id"];

$t = $db->prepare("SELECT * FROM technologies WHERE id=?");
$t->execute([$id]);
$tech = $t->fetch();
?>

<h2><?= $tech["nom"] ?></h2>
<p><?= $tech["description"] ?></p>

<h3>Projets utilisant cette technologie</h3>

<table border="1">
<tr>
<th>Titre</th>
<th>Statut</th>
</tr>

<?php
$stmt = $db->prepare("
SELECT p.titre, p.statut
FROM projets p
JOIN projet_technologie pt ON p.id = pt.projet_id
WHERE pt.technologie_id = ?
");
$stmt->execute([$id]);

while($p = $stmt->fetch()){
?>
<tr>
<td><?= $p["titre"] ?></td>
<td><?= $p["statut"] ?></td>
</tr>
<?php } ?>
</table>

<a href="liste.php">Retour</a>
