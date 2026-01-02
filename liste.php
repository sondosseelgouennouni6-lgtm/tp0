<?php
require "../../config/database.php";
$db = (new Database())->getConnection();

$techs = $db->query("SELECT * FROM technologies");
?>

<h2>Liste des technologies</h2>

<a href="ajouter.php">Ajouter technologie</a>

<table border="1">
<tr>
<th>Nom</th>
<th>Nombre projets</th>
<th>Actions</th>
</tr>

<?php while($t = $techs->fetch()) :

$c = $db->prepare("SELECT COUNT(*) FROM projet_technologie WHERE technologie_id=?");
$c->execute([$t['id']]);
$nbr = $c->fetchColumn();
?>

<tr>
<td><?= $t["nom"] ?></td>
<td><?= $nbr ?></td>

<td>
<a href="details.php?id=<?= $t['id'] ?>">Détails</a>
<a href="modifier.php?id=<?= $t['id'] ?>">Modifier</a>
<a href="supprimer.php?id=<?= $t['id'] ?>">Supprimer</a>
</td>
</tr>

<?php endwhile; ?>
</table>
