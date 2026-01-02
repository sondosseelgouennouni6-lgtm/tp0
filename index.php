<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}
?>

<h2>Gestion des projets</h2>

<ul>
    <li><a href="pages/developpeurs/liste.php">Developpeurs</a></li>
    <li><a href="pages/technologies/liste.php">Technologies</a></li>
    <li><a href="auth/logout.php">Déconnexion</a></li>
</ul>
