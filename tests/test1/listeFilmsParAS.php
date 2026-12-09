<?php
include 'connexion.php';
try {
    $sql = "SELECT f.titre, a.annee FROM TabFilm f JOIN tabannee a ON f.anneeSortie = a.idAnnee";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $films = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($films as $film) {
        echo "Titre: " . $film['titre'] . " - Année de Sortie: " . $film['annee'] . "<br>";
    }
} catch(PDOException $e) {
    echo "Error fetching data: " . $e->getMessage();
}
$conn = null;
?>