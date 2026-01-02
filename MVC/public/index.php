<?php
session_start();

$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
define('BASE_PATH', $base);

// Point d’entrée UNIQUE de l’application
require_once __DIR__ . '/../route.php';
?>