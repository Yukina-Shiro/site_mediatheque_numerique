<?php
try {
    $pdo= new PDO("mysql:host=localhost; dbname=test2Sae", "root", "root");
} catch (PDOException $e) {
    echo("Erreur connexion" + $e->getMessage() ); exit();
}
?>
