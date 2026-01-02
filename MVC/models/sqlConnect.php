<?php
try {
    $pdo= new PDO("mysql:host=localhost; dbname=saeR307", "root", "root");
} catch (PDOException $e) {
    echo("Erreur connexion" + $e->getMessage() ); exit();
}
?>
