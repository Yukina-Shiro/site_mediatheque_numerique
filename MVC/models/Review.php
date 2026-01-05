<?php

class Review
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/sqlConnect.php';
        $this->pdo = $pdo;
    }

    /**
     * Ajouter ou mettre à jour un avis
     */
    public function addOrUpdate(int $userId, string $type, int $ressourceId, int $note, ?string $critique = null): bool
    {
        // Vérification du type
        if (!in_array($type, ['film', 'livre'])) {
            throw new InvalidArgumentException("Type invalide. Doit être 'film' ou 'livre'.");
        }

        // Vérification de la note
        if ($note < 1 || $note > 5) {
            throw new InvalidArgumentException("La note doit être entre 1 et 5.");
        }

        try {
            // INSERT ... ON DUPLICATE KEY UPDATE pour gérer l'unicité
            $sql = "
                INSERT INTO Evaluation (id_utilisateur, type_ressource, id_ressource, note, critique, date_evaluation)
                VALUES (:userId, :type, :ressourceId, :note, :critique, NOW())
                ON DUPLICATE KEY UPDATE
                    note = :note,
                    critique = :critique,
                    date_evaluation = NOW()
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':userId' => $userId,
                ':type' => $type,
                ':ressourceId' => $ressourceId,
                ':note' => $note,
                ':critique' => $critique
            ]);

            return true;
        } catch (PDOException $e) {
            error_log("Erreur addOrUpdate Review: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Supprimer un avis
     */
    public function delete(int $userId, string $type, int $ressourceId): bool
    {
        try {
            $sql = "
                DELETE FROM Evaluation
                WHERE id_utilisateur = :userId
                AND type_ressource = :type
                AND id_ressource = :ressourceId
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':userId' => $userId,
                ':type' => $type,
                ':ressourceId' => $ressourceId
            ]);

            return true;
        } catch (PDOException $e) {
            error_log("Erreur delete Review: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupérer l'avis d'un utilisateur pour une ressource
     */
    public function getUserReview(int $userId, string $type, int $ressourceId): ?array
    {
        try {
            $sql = "
                SELECT *
                FROM Evaluation
                WHERE id_utilisateur = :userId
                AND type_ressource = :type
                AND id_ressource = :ressourceId
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':userId' => $userId,
                ':type' => $type,
                ':ressourceId' => $ressourceId
            ]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ?: null;
        } catch (PDOException $e) {
            error_log("Erreur getUserReview: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Récupérer tous les avis pour une ressource
     */
    public function getReviewsByRessource(string $type, int $ressourceId): array
    {
        try {
            $sql = "
                SELECT 
                    e.*,
                    u.prenom,
                    u.nom,
                    u.email
                FROM Evaluation e
                JOIN Utilisateur u ON u.id_utilisateur = e.id_utilisateur
                WHERE e.type_ressource = :type
                AND e.id_ressource = :ressourceId
                ORDER BY e.date_evaluation DESC
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':type' => $type,
                ':ressourceId' => $ressourceId
            ]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getReviewsByRessource: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Calculer la moyenne des notes pour une ressource
     */
    public function getAverageRating(string $type, int $ressourceId): ?float
    {
        try {
            $sql = "
                SELECT ROUND(AVG(note), 1) as moyenne
                FROM Evaluation
                WHERE type_ressource = :type
                AND id_ressource = :ressourceId
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':type' => $type,
                ':ressourceId' => $ressourceId
            ]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['moyenne'] ?? null;
        } catch (PDOException $e) {
            error_log("Erreur getAverageRating: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Compter le nombre d'avis pour une ressource
     */
    public function countReviews(string $type, int $ressourceId): int
    {
        try {
            $sql = "
                SELECT COUNT(*) as total
                FROM Evaluation
                WHERE type_ressource = :type
                AND id_ressource = :ressourceId
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':type' => $type,
                ':ressourceId' => $ressourceId
            ]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)($result['total'] ?? 0);
        } catch (PDOException $e) {
            error_log("Erreur countReviews: " . $e->getMessage());
            return 0;
        }
    }
}