<?php
session_start();
require "../config/database.php";

if(isset($_POST['email'], $_POST['password'])){
    $db = (new Database())->getConnection();
    $stmt = $db->prepare("SELECT * FROM developpeurs WHERE email=?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($_POST['password'], $user['mot_de_passe'])){
        $_SESSION['user_id'] = $user['id'];
        header("Location: ../index.php");
        exit;
    } else {
        $error = "Email ou mot de passe incorrect";
    }
}
?>

<form method="post">
<?= $error ?? "" ?><br>
Email : <input type="text" name="email"><br>
Mot de passe : <input type="password" name="password"><br>
<button>Connexion</button>
</form>
