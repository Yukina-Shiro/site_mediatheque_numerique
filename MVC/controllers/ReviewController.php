<?php

class ReviewController
{
    private Review $reviewModel;

    public function __construct()
    {
        // Vérifier que l'utilisateur est connecté

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
        
        require_once __DIR__ . '/../models/Review.php';
        $this->reviewModel = new Review();
    }

    /**
     * Ajouter un avis
     */
    public function add()
    {


        // Vérifier la méthode POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error'] = "Méthode non autorisée.";
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE_PATH . '/index.php'));
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $type = $_POST['type'] ?? null;
        $ressourceId = (int)($_POST['id_ressource'] ?? $_POST['id_film'] ?? $_POST['id_livre'] ?? 0);
        $note = (int)($_POST['note'] ?? 0);
        $critique = trim($_POST['critique'] ?? '');

        // Validation
        if (!$type || !$ressourceId || !$note) {
            $_SESSION['error'] = "Données manquantes ou invalides.";
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE_PATH . '/index.php'));
            exit;
        }

        if ($note < 1 || $note > 5) {
            $_SESSION['error'] = "La note doit être entre 1 et 5.";
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE_PATH . '/index.php'));
            exit;
        }

        // Ajout/Mise à jour de l'avis
        try {
            $success = $this->reviewModel->addOrUpdate(
                $userId,
                $type,
                $ressourceId,
                $note,
                !empty($critique) ? $critique : null
            );

            if ($success) {
                $_SESSION['success'] = "Votre avis a été publié avec succès !";
            } else {
                $_SESSION['error'] = "Une erreur est survenue lors de la publication de votre avis.";
            }
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        // Redirection vers la page précédente
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE_PATH . '/index.php'));
        exit;
    }

    /**
     * Supprimer un avis
     */
    public function delete()
    {


        $userId = $_SESSION['user']['id'];
        $type = $_GET['type'] ?? null;
        $ressourceId = (int)($_GET['id'] ?? 0);

        if (!$type || !$ressourceId) {
            $_SESSION['error'] = "Données manquantes.";
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE_PATH . '/index.php'));
            exit;
        }

        // Suppression
        $success = $this->reviewModel->delete($userId, $type, $ressourceId);

        if ($success) {
            $_SESSION['success'] = "Votre avis a été supprimé.";
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression.";
        }

        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE_PATH . '/index.php'));
        exit;
    }

    /**
     * Afficher tous les avis d'une ressource (optionnel)
     */
    public function show()
    {
        $type = $_GET['type'] ?? null;
        $ressourceId = (int)($_GET['id'] ?? 0);

        if (!$type || !$ressourceId) {
            die("Paramètres manquants");
        }

        $reviews = $this->reviewModel->getReviewsByRessource($type, $ressourceId);
        $average = $this->reviewModel->getAverageRating($type, $ressourceId);
        $count = $this->reviewModel->countReviews($type, $ressourceId);

        require_once __DIR__ . '/../views/reviews/show.php';
    }

    /**
     * Page index (optionnel - tous les avis de l'utilisateur)
     */
    public function index()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_PATH . '/index.php?controller=auth&action=login');
            exit;
        }

        // Ici tu peux ajouter une méthode pour récupérer tous les avis de l'utilisateur
        require_once __DIR__ . '/../views/reviews/index.php';
    }
}