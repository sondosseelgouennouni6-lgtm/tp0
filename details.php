<?php
require "../../config/database.php";

$db = (new Database())->getConnection();

$id = $_GET["id"];

$dev = $db->prepare("SELECT * FROM developpeurs WHERE id=?");
$dev->execute([$id]);
$d = $dev->fetch();
?>

<h2>Détails développeur</h2>

Nom : <?= $d["nom"] ?><br>
Email : <?= $d["email"] ?><br>
Spécialité : <?= $d["specialite"] ?><br>

<img src="../../<?= $d["image"] ?>" width="120"><br>

<h3>Projets affectés</h3>

<table border="1">
<tr>
<td>Titre</td>
<td>Statut</td>
<td>Rôle</td>
<td>Date affectation</td>
</tr>

<?php
$stmt = $db->prepare("
SELECT p.titre,p.statut,a.role,a.date_affectation
FROM affections a
JOIN projets p ON a.projet_id=p.id
WHERE a.developpeur_id=?
");
$stmt->execute([$id]);

while($row=$stmt->fetch()){
?>
<tr>
<td><?= $row["titre"] ?></td>
<td><?= $row["statut"] ?></td>
<td><?= $row["role"] ?></td>
<td><?= $row["date_affectation"] ?></td>
</tr>
<?php } ?>

</table>

<a href="liste.php">Retour</a>
<a href="modifier.php?id=<?= $id ?>">Modifier</a>
<a href="supprimer.php?id=<?= $id ?>">Supprimer</a>
