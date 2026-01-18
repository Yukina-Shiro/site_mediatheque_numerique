<?php

class Emprunt {
    private PDO $pdo;

    public function __construct() {
        require_once __DIR__ . '/sqlConnect.php';
        if (!isset($pdo)) {
            throw new Exception("Connexion à la base de données échouée");
        }
        $this->pdo = $pdo;
    }

    /**
     * Récupérer tous les emprunts d'un utilisateur - VERSION SIMPLIFIÉE
     */
    public function getUserEmprunts(int $userId): array {
        try {
            $sql = "
                SELECT 
                    e.id_emprunt,
                    e.date_emprunt,
                    e.date_retour_prevue,
                    e.date_retour_effective,
                    e.statut,
                    e.id_livre,
                    l.titre,
                    l.image_couverture,
                    l.editeur,
                    l.annee_publication,
                    DATEDIFF(e.date_retour_prevue, CURDATE()) AS jours_restants
                FROM Emprunt e
                INNER JOIN Livre l ON l.id_livre = e.id_livre
                WHERE e.id_utilisateur = :userId
                ORDER BY 
                    CASE 
                        WHEN e.statut = 'en_retard' THEN 1
                        WHEN e.statut = 'en_cours' THEN 2
                        WHEN e.statut = 'rendu' THEN 3
                    END,
                    e.date_emprunt DESC
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':userId' => $userId]);
            $emprunts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Ajouter l'auteur après
            foreach ($emprunts as &$emprunt) {
                $sqlAuteur = "
                    SELECT CONCAT(a.prenom, ' ', a.nom) AS auteur
                    FROM LivreAuteur la
                    INNER JOIN Auteur a ON a.id_auteur = la.id_auteur
                    WHERE la.id_livre = :idLivre
                    LIMIT 1
                ";
                $stmtAuteur = $this->pdo->prepare($sqlAuteur);
                $stmtAuteur->execute([':idLivre' => $emprunt['id_livre']]);
                $auteur = $stmtAuteur->fetch(PDO::FETCH_ASSOC);
                $emprunt['auteur'] = $auteur['auteur'] ?? '';
            }
            
            return $emprunts;
        } catch (PDOException $e) {
            error_log("Erreur getUserEmprunts: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupérer les emprunts en cours d'un utilisateur
     */
    public function getUserEmpruntsEnCours(int $userId): array {
        try {
            $sql = "
                SELECT 
                    e.id_emprunt,
                    e.date_emprunt,
                    e.date_retour_prevue,
                    e.statut,
                    e.id_livre,
                    l.titre,
                    l.image_couverture
                FROM Emprunt e
                INNER JOIN Livre l ON l.id_livre = e.id_livre
                WHERE e.id_utilisateur = :userId 
                AND e.statut IN ('en_cours', 'en_retard')
                ORDER BY e.date_retour_prevue ASC
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':userId' => $userId]);
            $emprunts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Ajouter l'auteur
            foreach ($emprunts as &$emprunt) {
                $sqlAuteur = "
                    SELECT CONCAT(a.prenom, ' ', a.nom) AS auteur
                    FROM LivreAuteur la
                    INNER JOIN Auteur a ON a.id_auteur = la.id_auteur
                    WHERE la.id_livre = :idLivre
                    LIMIT 1
                ";
                $stmtAuteur = $this->pdo->prepare($sqlAuteur);
                $stmtAuteur->execute([':idLivre' => $emprunt['id_livre']]);
                $auteur = $stmtAuteur->fetch(PDO::FETCH_ASSOC);
                $emprunt['auteur'] = $auteur['auteur'] ?? '';
            }
            
            return $emprunts;
        } catch (PDOException $e) {
            error_log("Erreur getUserEmpruntsEnCours: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Ajouter un nouvel emprunt
     */
    public function addEmprunt(int $userId, int $livreId, string $dateRetourPrevue): bool {
        try {
            // Vérifier si le livre n'est pas déjà emprunté par cet utilisateur
            $sqlCheck = "SELECT id_emprunt FROM Emprunt 
                        WHERE id_utilisateur = :userId 
                        AND id_livre = :livreId 
                        AND statut IN ('en_cours', 'en_retard')";
            $stmtCheck = $this->pdo->prepare($sqlCheck);
            $stmtCheck->execute([
                ':userId' => $userId,
                ':livreId' => $livreId
            ]);

            if ($stmtCheck->fetch()) {
                return false;
            }

            // Ajouter l'emprunt
            $sql = "INSERT INTO Emprunt (id_utilisateur, id_livre, date_retour_prevue) 
                    VALUES (:userId, :livreId, :dateRetourPrevue)";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':userId' => $userId,
                ':livreId' => $livreId,
                ':dateRetourPrevue' => $dateRetourPrevue
            ]);
        } catch (PDOException $e) {
            error_log("Erreur addEmprunt: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Marquer un emprunt comme rendu
     */
    public function rendreEmprunt(int $empruntId, int $userId): bool {
        try {
            $sql = "UPDATE Emprunt 
                    SET date_retour_effective = CURDATE(), 
                        statut = 'rendu'
                    WHERE id_emprunt = :empruntId 
                    AND id_utilisateur = :userId";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':empruntId' => $empruntId,
                ':userId' => $userId
            ]);
        } catch (PDOException $e) {
            error_log("Erreur rendreEmprunt: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Compter le nombre d'emprunts en cours d'un utilisateur
     */
    public function countEmpruntsEnCours(int $userId): int {
        try {
            $sql = "SELECT COUNT(*) as total 
                    FROM Emprunt 
                    WHERE id_utilisateur = :userId 
                    AND statut IN ('en_cours', 'en_retard')";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':userId' => $userId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$result['total'];
        } catch (PDOException $e) {
            error_log("Erreur countEmpruntsEnCours: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Compter le nombre d'emprunts en retard d'un utilisateur
     */
    public function countEmpruntsEnRetard(int $userId): int {
        try {
            $sql = "SELECT COUNT(*) as total 
                    FROM Emprunt 
                    WHERE id_utilisateur = :userId 
                    AND statut = 'en_retard'";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':userId' => $userId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$result['total'];
        } catch (PDOException $e) {
            error_log("Erreur countEmpruntsEnRetard: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Récupérer un emprunt par son ID
     */
    public function getEmpruntById(int $empruntId, int $userId): ?array {
        try {
            $sql = "SELECT e.*, l.titre, l.image_couverture
                    FROM Emprunt e
                    INNER JOIN Livre l ON l.id_livre = e.id_livre
                    WHERE e.id_emprunt = :empruntId 
                    AND e.id_utilisateur = :userId";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':empruntId' => $empruntId,
                ':userId' => $userId
            ]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result) {
                // Ajouter l'auteur
                $sqlAuteur = "
                    SELECT CONCAT(a.prenom, ' ', a.nom) AS auteur
                    FROM LivreAuteur la
                    INNER JOIN Auteur a ON a.id_auteur = la.id_auteur
                    WHERE la.id_livre = :idLivre
                    LIMIT 1
                ";
                $stmtAuteur = $this->pdo->prepare($sqlAuteur);
                $stmtAuteur->execute([':idLivre' => $result['id_livre']]);
                $auteur = $stmtAuteur->fetch(PDO::FETCH_ASSOC);
                $result['auteur'] = $auteur['auteur'] ?? '';
            }
            
            return $result ?: null;
        } catch (PDOException $e) {
            error_log("Erreur getEmpruntById: " . $e->getMessage());
            return null;
        }
    }
}