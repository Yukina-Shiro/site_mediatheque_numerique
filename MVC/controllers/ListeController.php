<?php

class ListeController
{
    private Liste $listeModel;

    public function __construct()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        require_once __DIR__ . '/../models/Liste.php';
        $this->listeModel = new Liste();
    }

    public function add()
    {
        $userId = $_SESSION['user']['id'];
        $filmId = $_POST['id'] ?? null;

        if (!$filmId) {
            die('ID film manquant');
        }

        $this->listeModel->add($userId, (int)$filmId);

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    public function remove()
    {
        $userId = $_SESSION['user']['id'];
        $filmId = (int)($_GET['id'] ?? 0);

        $this->listeModel->remove($userId, $filmId);

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    public function index()
    {
        $userId = $_SESSION['user']['id'];
        $liste = $this->listeModel->getUserListe($userId);

        require_once __DIR__ . '/../views/liste.php';
    }
}
