<?php
session_start();

if(!isset($_SESSION['nom'])){
    header("Location: login.php");
    exit();
}

$user_cookie_name = "voted_" . $_SESSION['nom'];

if(isset($_COOKIE[$user_cookie_name])){
    echo " " . htmlspecialchars($_SESSION['nom']) . ", 3amel vote deja<br>";
    echo "Votre choix: " . htmlspecialchars($_COOKIE['choix_vote_' . $_SESSION['nom']]);
    echo "<br><a href='result.php'>Voir resultat</a>";
    exit();
}

if(isset($_POST['vote'])){
    $choix = $_POST['vote'];
    
    setcookie($user_cookie_name, "oui", time()+3600);
    setcookie("choix_vote_" . $_SESSION['nom'], $choix, time()+3600);
    
    header("Location: result.php");
    exit();
}
?>

<h2>Bonjour <?php echo htmlspecialchars($_SESSION['nom']); ?></h2>
<h3>Votez :</h3>

<form method="POST">
    <input type="radio" name="vote" value="Option A" required> Option A <br>
    <input type="radio" name="vote" value="Option B"> Option B <br>
    <input type="radio" name="vote" value="Option C"> Option C <br><br>

    <button type="submit">Voter</button>
</form>