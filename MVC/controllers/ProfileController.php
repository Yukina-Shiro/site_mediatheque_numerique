<?php

require_once __DIR__ . '/../models/Profile.php';

class ProfileController {
    
    private Profile $profileModel;

    public function __construct() {
        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $this->profileModel = new Profile();
    }

    /**
     * Page principale du profil
     */
    public function index() {
        $userId = (int)$_SESSION['user']['id'];
        
        // Récupérer les informations de l'utilisateur
        $user = $this->profileModel->getUserById($userId);
        
        if (!$user) {
            $_SESSION['error'] = "Impossible de récupérer vos informations.";
            header('Location: index.php?controller=home');
            exit;
        }

        // Récupérer les statistiques
        $stats = $this->profileModel->getUserStats($userId);

        // Messages de succès ou d'erreur
        $success = $_SESSION['success'] ?? null;
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['success'], $_SESSION['error']);

        require __DIR__ . '/../views/profile.php';
    }

    /**
     * Mettre à jour les informations personnelles
     */
    public function updateInfo() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=profile');
            exit;
        }

        $userId = (int)$_SESSION['user']['id'];
        
        // Récupérer et valider les données
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');

        // Validation
        $errors = [];

        if (empty($nom)) {
            $errors[] = "Le nom est obligatoire.";
        }

        if (empty($prenom)) {
            $errors[] = "Le prénom est obligatoire.";
        }

        if (empty($email)) {
            $errors[] = "L'email est obligatoire.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'email n'est pas valide.";
        }

        if (!empty($errors)) {
            $_SESSION['error'] = implode('<br>', $errors);
            header('Location: index.php?controller=profile');
            exit;
        }

        // Mettre à jour les informations
        $success = $this->profileModel->updateUserInfo($userId, $nom, $prenom, $email);

        if ($success) {
            // Mettre à jour la session
            $_SESSION['user']['nom'] = $nom;
            $_SESSION['user']['prenom'] = $prenom;
            $_SESSION['user']['email'] = $email;
            
            $_SESSION['success'] = "Vos informations ont été mises à jour avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la mise à jour. L'email est peut-être déjà utilisé.";
        }

        header('Location: index.php?controller=profile');
        exit;
    }

    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=profile');
            exit;
        }

        $userId = (int)$_SESSION['user']['id'];
        
        // Récupérer les données
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validation
        $errors = [];

        if (empty($currentPassword)) {
            $errors[] = "Le mot de passe actuel est obligatoire.";
        }

        if (empty($newPassword)) {
            $errors[] = "Le nouveau mot de passe est obligatoire.";
        } elseif (strlen($newPassword) < 6) {
            $errors[] = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = "Les mots de passe ne correspondent pas.";
        }

        if (!empty($errors)) {
            $_SESSION['error'] = implode('<br>', $errors);
            header('Location: index.php?controller=profile');
            exit;
        }

        // Vérifier le mot de passe actuel
        if (!$this->profileModel->verifyPassword($userId, $currentPassword)) {
            $_SESSION['error'] = "Le mot de passe actuel est incorrect.";
            header('Location: index.php?controller=profile');
            exit;
        }

        // Mettre à jour le mot de passe
        $success = $this->profileModel->updatePassword($userId, $newPassword);

        if ($success) {
            $_SESSION['success'] = "Votre mot de passe a été modifié avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la modification du mot de passe.";
        }

        header('Location: index.php?controller=profile');
        exit;
    }
}