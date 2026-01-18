<?php

class Profile {
    private PDO $pdo;

    public function __construct() {
        require_once __DIR__ . '/sqlConnect.php';
        if (!isset($pdo)) {
            throw new Exception("Connexion à la base de données échouée");
        }
        $this->pdo = $pdo;
    }

    /**
     * Récupérer les informations d'un utilisateur par son ID
     */
    public function getUserById(int $userId): ?array {
        try {
            $sql = "SELECT id_utilisateur, nom, prenom, email, role, date_inscription 
                    FROM Utilisateur 
                    WHERE id_utilisateur = :userId";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':userId' => $userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $user ?: null;
        } catch (PDOException $e) {
            error_log("Erreur getUserById: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Mettre à jour les informations de l'utilisateur (nom, prénom, email)
     */
    public function updateUserInfo(int $userId, string $nom, string $prenom, string $email): bool {
        try {
            // Vérifier si l'email n'est pas déjà utilisé par un autre utilisateur
            $sqlCheck = "SELECT id_utilisateur FROM Utilisateur 
                         WHERE email = :email AND id_utilisateur != :userId";
            $stmtCheck = $this->pdo->prepare($sqlCheck);
            $stmtCheck->execute([
                ':email' => $email,
                ':userId' => $userId
            ]);
            
            if ($stmtCheck->fetch()) {
                // Email déjà utilisé
                return false;
            }

            // Mettre à jour les informations
            $sql = "UPDATE Utilisateur 
                    SET nom = :nom, prenom = :prenom, email = :email 
                    WHERE id_utilisateur = :userId";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':userId' => $userId
            ]);
        } catch (PDOException $e) {
            error_log("Erreur updateUserInfo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Vérifier le mot de passe actuel de l'utilisateur
     */
    public function verifyPassword(int $userId, string $password): bool {
        try {
            $sql = "SELECT mot_de_passe FROM Utilisateur WHERE id_utilisateur = :userId";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':userId' => $userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                return false;
            }
            
            return password_verify($password, $user['mot_de_passe']);
        } catch (PDOException $e) {
            error_log("Erreur verifyPassword: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mettre à jour le mot de passe de l'utilisateur
     */
    public function updatePassword(int $userId, string $newPassword): bool {
        try {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            $sql = "UPDATE Utilisateur 
                    SET mot_de_passe = :password 
                    WHERE id_utilisateur = :userId";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':password' => $hashedPassword,
                ':userId' => $userId
            ]);
        } catch (PDOException $e) {
            error_log("Erreur updatePassword: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupérer les statistiques de l'utilisateur
     */
    public function getUserStats(int $userId): array {
        try {
            $stats = [
                'total_evaluations' => 0,
                'total_favoris' => 0,
                'films_a_voir' => 0
            ];

            // Nombre d'évaluations
            $sqlEval = "SELECT COUNT(*) as total FROM Evaluation WHERE id_utilisateur = :userId";
            $stmtEval = $this->pdo->prepare($sqlEval);
            $stmtEval->execute([':userId' => $userId]);
            $resultEval = $stmtEval->fetch(PDO::FETCH_ASSOC);
            $stats['total_evaluations'] = (int)$resultEval['total'];

            // Nombre de favoris
            $sqlFav = "SELECT COUNT(*) as total FROM Favoris WHERE id_utilisateur = :userId";
            $stmtFav = $this->pdo->prepare($sqlFav);
            $stmtFav->execute([':userId' => $userId]);
            $resultFav = $stmtFav->fetch(PDO::FETCH_ASSOC);
            $stats['total_favoris'] = (int)$resultFav['total'];

            // Nombre de films à voir
            $sqlListe = "SELECT COUNT(*) as total FROM ListeAVoir WHERE id_utilisateur = :userId";
            $stmtListe = $this->pdo->prepare($sqlListe);
            $stmtListe->execute([':userId' => $userId]);
            $resultListe = $stmtListe->fetch(PDO::FETCH_ASSOC);
            $stats['films_a_voir'] = (int)$resultListe['total'];

            return $stats;
        } catch (PDOException $e) {
            error_log("Erreur getUserStats: " . $e->getMessage());
            return [
                'total_evaluations' => 0,
                'total_favoris' => 0,
                'films_a_voir' => 0
            ];
        }
    }
}