<?php

class Top {
    private PDO $pdo;

    public function __construct() {
        require_once __DIR__ . '/sqlConnect.php';
        if (!isset($pdo)) {
            throw new Exception("Connexion à la base de données échouée");
        }
        $this->pdo = $pdo;
    }

    /**
     * Récupérer le TOP films (les mieux notés)
     */
    public function getTopFilms(int $limit = 5): array {
        try {
            $sql = "
                SELECT 
                    f.id_film,
                    f.titre,
                    f.image_affiche,
                    f.annee_production,
                    f.duree,
                    f.age_requis,
                    MIN(CONCAT(r.prenom, ' ', r.nom)) AS realisateur,
                    ROUND(AVG(e.note), 2) AS note_moyenne,
                    COUNT(e.id_evaluation) AS nb_avis
                FROM Film f
                LEFT JOIN FilmRealisateur fr ON fr.id_film = f.id_film
                LEFT JOIN Realisateur r ON r.id_realisateur = fr.id_realisateur
                LEFT JOIN Evaluation e ON e.id_ressource = f.id_film AND e.type_ressource = 'film'
                GROUP BY f.id_film
                HAVING note_moyenne IS NOT NULL
                ORDER BY note_moyenne DESC, nb_avis DESC
                LIMIT :limit
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getTopFilms: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupérer le TOP livres (les mieux notés)
     */
    public function getTopLivres(int $limit = 5): array {
        try {
            $sql = "
                SELECT 
                    l.id_livre,
                    l.titre,
                    l.image_couverture,
                    l.annee_publication,
                    l.nb_pages,
                    l.editeur,
                    MIN(CONCAT(a.prenom, ' ', a.nom)) AS auteur,
                    ROUND(AVG(e.note), 2) AS note_moyenne,
                    COUNT(e.id_evaluation) AS nb_avis
                FROM Livre l
                LEFT JOIN LivreAuteur la ON la.id_livre = l.id_livre
                LEFT JOIN Auteur a ON a.id_auteur = la.id_auteur
                LEFT JOIN Evaluation e ON e.id_ressource = l.id_livre AND e.type_ressource = 'livre'
                GROUP BY l.id_livre
                HAVING note_moyenne IS NOT NULL
                ORDER BY note_moyenne DESC, nb_avis DESC
                LIMIT :limit
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getTopLivres: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupérer les stats générales
     */
    public function getStats(): array {
        try {
            $sql = "
                SELECT 
                    (SELECT COUNT(*) FROM Film) AS total_films,
                    (SELECT COUNT(*) FROM Livre) AS total_livres,
                    (SELECT COUNT(*) FROM Evaluation WHERE type_ressource = 'film') AS total_avis_films,
                    (SELECT COUNT(*) FROM Evaluation WHERE type_ressource = 'livre') AS total_avis_livres,
                    (SELECT ROUND(AVG(note), 2) FROM Evaluation WHERE type_ressource = 'film') AS moyenne_films,
                    (SELECT ROUND(AVG(note), 2) FROM Evaluation WHERE type_ressource = 'livre') AS moyenne_livres
            ";

            $stmt = $this->pdo->query($sql);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getStats: " . $e->getMessage());
            return [
                'total_films' => 0,
                'total_livres' => 0,
                'total_avis_films' => 0,
                'total_avis_livres' => 0,
                'moyenne_films' => 0,
                'moyenne_livres' => 0
            ];
        }
    }
}