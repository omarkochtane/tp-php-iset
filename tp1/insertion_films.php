<?php
//chna3mel l insertion mte3 table tabfilm en  utulise PDO w Requêtes Préparées     men(anneesortie =2), Forge(anneesortie =3), Star(anneesortie =4),Histoire(anneesortie =5), Soleil(anneesortie =1)
require_once 'connection.php';
try {
    $sql = "INSERT INTO TabFilm (titre, idAnnee) VALUES (:titre, :idAnnee)";
    $stmt = $pdo->prepare($sql);

    // Données à insérer
    $films = [
        ['titre' => 'Soleil', 'idAnnee' => 1],
        ['titre' => 'Anneesortie', 'idAnnee' => 2],
        ['titre' => 'Forge', 'idAnnee' => 3],
        ['titre' => 'Star', 'idAnnee' => 4],
        ['titre' => 'Histoire', 'idAnnee' => 5]
    ];

    // Exécution de la requête pour chaque film
    foreach ($films as $film) {
        $stmt->execute([':titre' => $film['titre'], ':idAnnee' => $film['idAnnee']]);
    }

    echo "Insertion des films réussie.";
} catch (PDOException $e) {
    die("Erreur d'insertion : " . $e->getMessage());
}
?>  