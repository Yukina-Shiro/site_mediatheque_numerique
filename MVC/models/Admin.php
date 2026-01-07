<?php

class Admin
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/sqlConnect.php';
        $this->pdo = $pdo;
    }

    // Récupère tous les utilisateurs
    public function getAllUsers(): array
    {
        $stmt = $this->pdo->query(
            "SELECT id_utilisateur, nom, prenom, email, role, banni, date_inscription
             FROM Utilisateur 
             ORDER BY id_utilisateur DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Recherche un utilisateur par nom, prénom ou email
    public function searchUser(string $search): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id_utilisateur, nom, prenom, email, role, banni, date_inscription
             FROM Utilisateur 
             WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ?
             ORDER BY id_utilisateur DESC"
        );
        $searchTerm = "%$search%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Bannir un utilisateur
    public function banUser(int $userId): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE Utilisateur SET banni = 1 WHERE id_utilisateur = ?"
        );
        $stmt->execute([$userId]);
    }

    // Débannir un utilisateur
    public function unbanUser(int $userId): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE Utilisateur SET banni = 0 WHERE id_utilisateur = ?"
        );
        $stmt->execute([$userId]);
    }

    // Changer le rôle d'un utilisateur
    public function updateRole(int $userId, string $role): void
    {
        $allowedRoles = ['utilisateur', 'bibliothecaire', 'admin'];
        
        if (!in_array($role, $allowedRoles)) {
            throw new InvalidArgumentException("Rôle invalide");
        }
        
        $stmt = $this->pdo->prepare(
            "UPDATE Utilisateur SET role = ? WHERE id_utilisateur = ?"
        );
        $stmt->execute([$role, $userId]);
    }

    // Récupérer un utilisateur par ID
    public function getUserById(int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id_utilisateur, nom, prenom, email, role, banni, date_inscription
             FROM Utilisateur 
             WHERE id_utilisateur = ?"
        );
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}
?>