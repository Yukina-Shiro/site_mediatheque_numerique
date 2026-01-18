<?php

class EmpruntController
{
    private Emprunt $empruntModel;

    public function __construct()
    {
        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        require_once __DIR__ . '/../models/Emprunt.php';
        $this->empruntModel = new Emprunt();
    }

    /**
     * Page principale - Afficher tous les emprunts de l'utilisateur
     */
    public function index()
    {
        $userId = (int)$_SESSION['user']['id'];
        
        // Récupérer tous les emprunts
        $emprunts = $this->empruntModel->getUserEmprunts($userId);
        
        // Récupérer les statistiques
        $nbEnCours = $this->empruntModel->countEmpruntsEnCours($userId);
        $nbEnRetard = $this->empruntModel->countEmpruntsEnRetard($userId);

        // Messages de succès ou d'erreur
        $success = $_SESSION['success'] ?? null;
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['success'], $_SESSION['error']);

        require_once __DIR__ . '/../views/emprunt.php';
    }

    /**
     * Rendre un livre emprunté
     */
    public function rendre()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=emprunt');
            exit;
        }

        $userId = (int)$_SESSION['user']['id'];
        $empruntId = (int)($_POST['id_emprunt'] ?? 0);

        if ($empruntId === 0) {
            $_SESSION['error'] = "Emprunt invalide.";
            header('Location: index.php?controller=emprunt');
            exit;
        }

        // Vérifier que l'emprunt appartient bien à l'utilisateur
        $emprunt = $this->empruntModel->getEmpruntById($empruntId, $userId);
        
        if (!$emprunt) {
            $_SESSION['error'] = "Emprunt introuvable.";
            header('Location: index.php?controller=emprunt');
            exit;
        }

        if ($emprunt['statut'] === 'rendu') {
            $_SESSION['error'] = "Ce livre a déjà été rendu.";
            header('Location: index.php?controller=emprunt');
            exit;
        }

        // Marquer comme rendu
        $success = $this->empruntModel->rendreEmprunt($empruntId, $userId);

        if ($success) {
            $_SESSION['success'] = "Le livre a été rendu avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors du retour du livre.";
        }

        header('Location: index.php?controller=emprunt');
        exit;
    }

    /**
     * Afficher uniquement les emprunts en cours
     */
    public function enCours()
    {
        $userId = (int)$_SESSION['user']['id'];
        
        // Récupérer les emprunts en cours
        $emprunts = $this->empruntModel->getUserEmpruntsEnCours($userId);
        
        // Récupérer les statistiques
        $nbEnCours = $this->empruntModel->countEmpruntsEnCours($userId);
        $nbEnRetard = $this->empruntModel->countEmpruntsEnRetard($userId);

        // Messages de succès ou d'erreur
        $success = $_SESSION['success'] ?? null;
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['success'], $_SESSION['error']);

        require_once __DIR__ . '/../views/emprunt.php';
    }

    /**
     * Ajouter un nouvel emprunt (emprunter un livre)
     */
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        $userId = (int)$_SESSION['user']['id'];
        $livreId = (int)($_POST['id_livre'] ?? 0);

        if ($livreId === 0) {
            $_SESSION['error'] = "Livre invalide.";
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        // Définir la date de retour prévue (par exemple 14 jours)
        $dateRetourPrevue = date('Y-m-d', strtotime('+14 days'));

        // Ajouter l'emprunt
        $success = $this->empruntModel->addEmprunt($userId, $livreId, $dateRetourPrevue);

        if ($success) {
            $_SESSION['success'] = "Le livre a été emprunté avec succès ! À rendre avant le " . date('d/m/Y', strtotime($dateRetourPrevue)) . ".";
        } else {
            $_SESSION['error'] = "Vous avez déjà emprunté ce livre ou une erreur est survenue.";
        }

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
}