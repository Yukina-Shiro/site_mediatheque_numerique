<?php

$controller = $_GET['controller'] ?? 'home';
$action     = $_GET['action'] ?? 'index';

$controllerName = ucfirst($controller) . 'Controller';
$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die("Controller introuvable : $controllerName");
}

require_once $controllerFile;

if (!class_exists($controllerName)) {
    die("Classe inexistante : $controllerName");
}

$controllerObj = new $controllerName();

if (!method_exists($controllerObj, $action)) {
    die("Action introuvable : $action");
}

$controllerObj->$action();
