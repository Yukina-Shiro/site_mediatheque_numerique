<?php
class AdminController
{
    public function users()
    {
        Auth::role('admin'); // ✅ Vérifie que l’utilisateur est admin
        require __DIR__ . '/../views/admin/users.php'; // Affiche la page users
    }

    public function bd()
    {
        Auth::role(['admin', 'bibliothecaire']); // ✅ admin ou bibliothécaire
        require __DIR__ . '/../views/admin/bd.php'; // Affiche la page BD
    }
}

?>