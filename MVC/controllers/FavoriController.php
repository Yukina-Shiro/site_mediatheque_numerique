<?php

class FavoriController
{
    private Favori $favoriModel;

    public function __construct()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }


        require_once __DIR__ . '/../models/Favori.php';
        $this->favoriModel = new Favori();
    }


public function add()
{
    require_once __DIR__ . '/../models/Favori.php';

    $userId = $_SESSION['user']['id'];
    $type   = $_POST['type'] ?? null;
    $id     = $_POST['id'] ?? null;

    if (!$type || !$id) {
        die('Paramètres manquants');
    }

    $favori = new Favori();
    $favori->add($userId, $type, (int)$id);

    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}


    public function remove()
    {
        $type = $_GET['type'] ?? null;
        $id   = (int)($_GET['id'] ?? 0);
        $userId = $_SESSION['user']['id'];

        $this->favoriModel->remove($userId, $type, $id);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    public function index()
    {
        $userId = $_SESSION['user']['id'];
        $favoris = $this->favoriModel->getUserFavoris($userId);

        require_once __DIR__ . '/../views/favori.php';
    }
}
?>
