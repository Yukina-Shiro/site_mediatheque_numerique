<?php

class AuthController
{
    /* =======================
       FORMULAIRES
    ======================= */

    public function login()
    {
        require __DIR__ . '/../views/login.php';
    }

    public function register()
    {
        require __DIR__ . '/../views/register.php';
    }

    /* =======================
       AUTHENTIFICATION
    ======================= */

    public function authenticate()
    {
        require __DIR__ . '/../models/User.php';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $_SESSION['error'] = 'Champs manquants';
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['error'] = 'Email ou mot de passe incorrect';
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        if ($user['banni'] == 1) {
            $_SESSION['error'] = 'Votre compte a été banni. a jamais ';
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        // ✅ CONNEXION OK
        $_SESSION['user'] = [
            'id' => $user['id_utilisateur'],
            'prenom' => $user['prenom'],
            'role' => $user['role']
        ];

        header('Location: ' . BASE_PATH . '/index.php');
        exit;
    }

    /* =======================
       INSCRIPTION
    ======================= */

    public function store()
    {
        require __DIR__ . '/../models/User.php';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=auth&action=register');
            exit;
        }

        $nom     = trim($_POST['nom'] ?? '');
        $prenom  = trim($_POST['prenom'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nom === '' || $prenom === '' || $email === '' || $password === '') {
            $_SESSION['error'] = 'Tous les champs sont obligatoires';
            header('Location: index.php?controller=auth&action=register');
            exit;
        }

        $userModel = new User();

        if ($userModel->findByEmail($email)) {
            $_SESSION['error'] = 'Email déjà utilisé';
            header('Location: index.php?controller=auth&action=register');
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $userModel->create($nom, $prenom, $email, $hash);

        $_SESSION['success'] = 'Compte créé avec succès';
        header('Location: index.php?controller=auth&action=login');
        exit;
    }


    /* =======================
       LOGOUT
    ======================= */

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit;
    }

}
