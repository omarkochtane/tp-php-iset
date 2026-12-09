<?php
require_once 'connexion.php';

try {
  
    $relations = [
        [2, 1],
        [3, 3],
        [5, 4], 
        [6, 5] 
    ];

    $stmt = $pdo->prepare("INSERT INTO tab_film_genre (film, genre) VALUES (?, ?)");

    foreach ($relations as $r) {
    
        try {
            $stmt->execute($r);
        } catch (PDOException $e) { continue; }
    }
    echo "<h1>El relations lkol t3abbew mriglin!</h1>";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>