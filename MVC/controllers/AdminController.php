<?php
require_once __DIR__ . '/../core/auth.php';
class AdminController
{
    public function users()
    {
        Auth::role('admin');
        require __DIR__ . '/../models/Admin.php';
        
        $adminModel = new Admin();
        
        // Si recherche
        if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
            $users = $adminModel->searchUser(trim($_GET['search']));
        } else {
            $users = $adminModel->getAllUsers();
        }
        
        require __DIR__ . '/../views/admin.php';
    }

    public function bd()
    {
        Auth::role(['admin', 'bibliothecaire']);
        $type = $_GET['type'] ?? 'livres'; // 'livres' ou 'films'
        require __DIR__ . '/../views/bd.php';
    }

    public function searchAllUsers()
    {
        Auth::role('admin');
        require __DIR__ . '/../models/Admin.php';
        
        $adminModel = new Admin();
        $users = $adminModel->getAllUsers();
        
        header('Content-Type: application/json');
        echo json_encode($users);
        exit;
    }

    public function searchUser()
    {
        Auth::role('admin');
        
        if (!isset($_GET['q']) || empty(trim($_GET['q']))) {
            exit;
        }
        
        require __DIR__ . '/../models/Admin.php';
        $adminModel = new Admin();
        $users = $adminModel->searchUser(trim($_GET['q']));
        
    }

    public function banUser()
    {
        Auth::role('admin');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=admin&action=users');
            exit;
        }
        
        $userId = intval($_POST['user_id'] ?? 0);
        
        if ($userId === 0) {
            $_SESSION['error'] = 'Utilisateur invalide';
            header('Location: index.php?controller=admin&action=users');
            exit;
        }

        // Empêcher de se bannir soi-même
        if ($userId === $_SESSION['user']['id']) {
            $_SESSION['error'] = 'Vous ne pouvez pas vous bannir vous-même';
            header('Location: index.php?controller=admin&action=users');
            exit;
        }
        
        require __DIR__ . '/../models/Admin.php';
        $adminModel = new Admin();
        $adminModel->banUser($userId);
        
        $_SESSION['success'] = 'Utilisateur banni avec succès';
        header('Location: index.php?controller=admin&action=users');
        exit;
    }

    public function unBanUser()
    {
        Auth::role('admin');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=admin&action=users');
            exit;
        }
        
        $userId = intval($_POST['user_id'] ?? 0);
        
        if ($userId === 0) {
            $_SESSION['error'] = 'Utilisateur invalide';
            header('Location: index.php?controller=admin&action=users');
            exit;
        }
        
        require __DIR__ . '/../models/Admin.php';
        $adminModel = new Admin();
        $adminModel->unbanUser($userId);
        
        $_SESSION['success'] = 'Utilisateur débanni avec succès';
        header('Location: index.php?controller=admin&action=users');
        exit;
    }

    public function upgradeUserAdmin()
    {
        Auth::role('admin');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=admin&action=users');
            exit;
        }
        
        $userId = intval($_POST['user_id'] ?? 0);
        
        if ($userId === 0) {
            $_SESSION['error'] = 'Utilisateur invalide';
            header('Location: index.php?controller=admin&action=users');
            exit;
        }
        
        require __DIR__ . '/../models/Admin.php';
        $adminModel = new Admin();
        $adminModel->updateRole($userId, 'admin');
        
        $_SESSION['success'] = 'Utilisateur promu admin';
        header('Location: index.php?controller=admin&action=users');
        exit;
    }

    public function upgradeUserbibliothecaire()
    {
        Auth::role('admin');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=admin&action=users');
            exit;
        }
        
        $userId = intval($_POST['user_id'] ?? 0);
        
        if ($userId === 0) {
            $_SESSION['error'] = 'Utilisateur invalide';
            header('Location: index.php?controller=admin&action=users');
            exit;
        }
        
        require __DIR__ . '/../models/Admin.php';
        $adminModel = new Admin();
        $adminModel->updateRole($userId, 'bibliothecaire');
        
        $_SESSION['success'] = 'Utilisateur promu bibliothécaire';
        header('Location: index.php?controller=admin&action=users');
        exit;
    }

    public function unUpgradeUser()
    {
        Auth::role('admin');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=admin&action=users');
            exit;
        }
        
        $userId = intval($_POST['user_id'] ?? 0);
        
        if ($userId === 0) {
            $_SESSION['error'] = 'Utilisateur invalide';
            header('Location: index.php?controller=admin&action=users');
            exit;
        }

        // Empêcher de se rétrograder soi-même
        if ($userId === $_SESSION['user']['id']) {
            $_SESSION['error'] = 'Vous ne pouvez pas modifier votre propre rôle';
            header('Location: index.php?controller=admin&action=users');
            exit;
        }
        
        require __DIR__ . '/../models/Admin.php';
        $adminModel = new Admin();
        $adminModel->updateRole($userId, 'utilisateur');
        
        $_SESSION['success'] = 'Rôle réinitialisé à utilisateur';
        header('Location: index.php?controller=admin&action=users');
        exit;
    }
}
?>