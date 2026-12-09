<?php
//chna3mel l insertion mte3 table tabfilmgenre en  utulise PDO w Requêtes Préparées Insérer dans Tab_Film_Genre (via un script PHP utilisant PDO) les relationssuivantes (film=4, genre=2) (film=1, genre=1)(film=3, genre=4)(film=2, genre=3)
require_once 'connection.php';
try {
    $sql = "INSERT INTO Tab_Film_Genre (idFilm, idGenre) VALUES (:idFilm, :idGenre)";
    $stmt = $pdo->prepare($sql);

    // Données à insérer
    $relations = [
        ['idFilm' => 4, 'idGenre' => 2],
        ['idFilm' => 1, 'idGenre' => 1],
        ['idFilm' => 3, 'idGenre' => 4],
        ['idFilm' => 2, 'idGenre' => 3]
    ];  

    // Exécution de la requête pour chaque relation 
    foreach ($relations as $relation) {
        $stmt->execute([':idFilm' => $relation['idFilm'], ':idGenre' => $relation['idGenre']]);
    }               
    echo "Insertion des relations film-genre réussie.";
} catch (PDOException $e) {
    die("Erreur d'insertion : " . $e->getMessage());
}   
?>
    