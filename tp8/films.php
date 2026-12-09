<?php
require_once 'connexion.php';

try {

    $films = [
        ['Men', 2],     
        ['Forge', 3],    
        ['Star', 4],     
        ['Histoire', 5], 
        ['Soleil', 1]   
    ];

    
    $stmt = $pdo->prepare("INSERT INTO tabfilm (titre, anneeSortie) VALUES (?, ?)");

    foreach ($films as $f) {
        $stmt->execute($f);
    }
    echo "<h2>l eflem tsabou mriglin</h2>";
} catch (PDOException $e) {
    echo "Erreur fel insertion  " . $e->getMessage();
}
?>