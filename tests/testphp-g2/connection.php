<?php
$host='localhost';
$db='bibliotheque';   
$user='root';
$pass='';
try {
    $pdo=new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo"Connection reussie";
} catch(PDOException $e) {
    echo"Error deconnection:".$e->getMessage();
}
?>      
