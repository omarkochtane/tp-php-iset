/<<?php
 //chna3mel l insertion mte3  deux tableau en  utulise PDO w Requêtes Préparées
 // 1. Table TabFilm
    include 'connexion.php';
     //Men (annéeSortie = 2)
// Forge (annéeSortie = 3)
 //Star (annéeSortie = 4)
 //Histoire (annéeSortie = 5)
 //Soleil (annéeSortie = 1)


//Tab_Film_Genre
//(film=4, genre=2)
//(film=1, genre=1)
//(film=3, genre=4)
//(film=2, genre=3)
try {
    // 1. Insertion dans TabFilm
    $sql1 = "INSERT INTO TabFilm (titre, anneeSortie) VALUES (:titre, :anneeSortie)";
    $stmt1 = $conn->prepare($sql1);

    $films = [
        ['titre' => 'Soleil', 'anneeSortie' => 1],
        ['titre' => 'Star', 'anneeSortie' => 4],
        ['titre' => 'Forge', 'anneeSortie' => 3],
        ['titre' => 'Histoire', 'anneeSortie' => 5],
        ['titre' => 'Men', 'anneeSortie' => 2]
    ];      
    foreach ($films as $film) {
        $stmt1->execute([':titre' => $film['titre'], ':anneeSortie' => $film['anneeSortie']]);
    }
    echo "Data inserted into TabFilm successfully<br>";     
    // 2. Insertion dans Tab_Film_Genre
    $sql2 = "INSERT INTO Tab_Film_Genre (film, genre) VALUES (:film, :genre)";
    $stmt2 = $conn->prepare($sql2); 
    $film_genres = [
        ['film' => 4, 'genre' => 2],
        ['film' => 1, 'genre' => 1],
        ['film' => 3, 'genre' => 4],
        ['film' => 2, 'genre' => 3]
    ];
    foreach ($film_genres as $fg) {
        $stmt2->execute([':film' => $fg['film'], ':genre' => $fg['genre']]);
    }
    echo "Data inserted into Tab_Film_Genre successfully<br>";
} catch(PDOException $e) {
    echo "Error inserting data: " . $e->getMessage();
}
$conn = null;
?>