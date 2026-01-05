<?php

class GetBooksInfos {
    private PDO $pdo;

    public function __construct() {
        require_once __DIR__ . '/sqlConnect.php';
        if (!isset($pdo)) {
            throw new Exception("Connexion à la base de données échouée");
        }
        $this->pdo = $pdo;
    }

    /**
     * Récupérer un livre par son ID
     */
    public function getLivreById($id) {
        try {
            $sql = "SELECT * FROM Livre WHERE id_livre = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            error_log("getLivreById($id) - Résultat: " . ($result ? "trouvé" : "non trouvé"));
            
            return $result;
        } catch (PDOException $e) {
            error_log("Erreur getLivreById: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupérer les auteurs d'un livre
     */
    public function getAuteursByLivre($id) {
        try {
            $sql = "
                SELECT a.nom, a.prenom
                FROM Auteur a
                JOIN LivreAuteur la ON a.id_auteur = la.id_auteur
                WHERE la.id_livre = :id
            ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getAuteursByLivre: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupérer les genres d'un livre
     */
    public function getGenresByLivre($id) {
        try {
            $sql = "
                SELECT g.nom_genre
                FROM Genre g
                JOIN LivreGenre lg ON g.id_genre = lg.id_genre
                WHERE lg.id_livre = :id
            ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getGenresByLivre: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupérer les avis d'un livre
     */
    public function getAvisByLivre($id) {
        try {
            $sql = "
                SELECT u.prenom, u.nom, e.note, e.critique, e.date_evaluation
                FROM Evaluation e
                JOIN Utilisateur u ON u.id_utilisateur = e.id_utilisateur
                WHERE e.type_ressource = 'livre'
                AND e.id_ressource = :id
                ORDER BY e.date_evaluation DESC
            ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getAvisByLivre: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Calculer la note moyenne d'un livre
     */
    public function getMoyenneNote($id) {
        try {
            $sql = "
                SELECT ROUND(AVG(note), 1) as moyenne, COUNT(*) as total
                FROM Evaluation
                WHERE type_ressource = 'livre'
                AND id_ressource = :id
            ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getMoyenneNote: " . $e->getMessage());
            return ['moyenne' => null, 'total' => 0];
        }
    }
}