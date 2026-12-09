<?php
session_start();
require_once 'connection.php';  
try {
    $stmt=$pdo->query("SELECT nom FROM etudiant LIMIT 1");
    $etudiant=$stmt->fetch(PDO::FETCH_ASSOC);
    if ($etudiant) {
        $_SESSION['nom']=$etudiant['nom'];
        echo"nom etudiant:".$_SESSION['nom'];
    } else {
        echo "mfemech 7ta chey fel tab etudiant";
    }
} catch (PDOException $e) {
    echo"l erreur 93ed ysir fel recuperation".$e->getMessage();
}
try {
    $stmt=$pdo->query("SELECT*FROM livre");
    $livres=$stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($livres) {
        echo "<table border><tr><th>titre</th><th>auteur</th><th>annee</th></tr>";
        foreach ($livres as $livre) {
            echo "<tr><td>".$livre['titre']."</td><td>".$livre['auteur']."</td><td>".$livre['annee']."</td></tr>";
        }
        echo "</table>";
    } else {
        echo "mfemech 7ta chey fel tab livre";
    }
} catch (PDOException $e) {
    echo "l erreur 93ed ysir fel recuperation".$e->getMessage();
}


?>

