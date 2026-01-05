<?php

class Catalogue {
    private PDO $pdo;

    public function __construct() {
        require_once __DIR__ . '/sqlConnect.php';
        if (!isset($pdo)) {
            throw new Exception("Connexion à la base de données échouée");
        }
        $this->pdo = $pdo;
    }

    /**
     * Récupérer tous les films avec filtres optionnels
     */
    public function getFilms(?string $genre = null, ?int $annee = null): array {
        try {
            $sql = "
                SELECT DISTINCT
                    f.id_film,
                    f.titre,
                    f.image_affiche,
                    f.annee_production,
                    f.duree,
                    f.age_requis,
                    MIN(CONCAT(r.prenom, ' ', r.nom)) AS realisateur,
                    ROUND(AVG(e.note), 1) AS note_moyenne
                FROM Film f
                LEFT JOIN FilmRealisateur fr ON fr.id_film = f.id_film
                LEFT JOIN Realisateur r ON r.id_realisateur = fr.id_realisateur
                LEFT JOIN Evaluation e ON e.id_ressource = f.id_film AND e.type_ressource = 'film'
            ";

            // Ajout des filtres
            $conditions = [];
            $params = [];

            if ($genre) {
                $sql .= " LEFT JOIN FilmGenre fg ON fg.id_film = f.id_film
                          LEFT JOIN Genre g ON g.id_genre = fg.id_genre ";
                $conditions[] = "g.nom_genre = :genre";
                $params[':genre'] = $genre;
            }

            if ($annee) {
                $conditions[] = "f.annee_production = :annee";
                $params[':annee'] = $annee;
            }

            if (!empty($conditions)) {
                $sql .= " WHERE " . implode(" AND ", $conditions);
            }

            $sql .= " GROUP BY f.id_film ORDER BY f.titre ASC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getFilms: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupérer tous les livres avec filtres optionnels
     */
    public function getLivres(?string $genre = null, ?int $annee = null): array {
        try {
            $sql = "
                SELECT DISTINCT
                    l.id_livre,
                    l.titre,
                    l.image_couverture,
                    l.annee_publication,
                    l.nb_pages,
                    l.editeur,
                    MIN(CONCAT(a.prenom, ' ', a.nom)) AS auteur,
                    ROUND(AVG(e.note), 1) AS note_moyenne
                FROM Livre l
                LEFT JOIN LivreAuteur la ON la.id_livre = l.id_livre
                LEFT JOIN Auteur a ON a.id_auteur = la.id_auteur
                LEFT JOIN Evaluation e ON e.id_ressource = l.id_livre AND e.type_ressource = 'livre'
            ";

            // Ajout des filtres
            $conditions = [];
            $params = [];

            if ($genre) {
                $sql .= " LEFT JOIN LivreGenre lg ON lg.id_livre = l.id_livre
                          LEFT JOIN Genre g ON g.id_genre = lg.id_genre ";
                $conditions[] = "g.nom_genre = :genre";
                $params[':genre'] = $genre;
            }

            if ($annee) {
                $conditions[] = "l.annee_publication = :annee";
                $params[':annee'] = $annee;
            }

            if (!empty($conditions)) {
                $sql .= " WHERE " . implode(" AND ", $conditions);
            }

            $sql .= " GROUP BY l.id_livre ORDER BY l.titre ASC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getLivres: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupérer tous les genres disponibles
     */
    public function getAllGenres(): array {
        try {
            $sql = "SELECT DISTINCT nom_genre FROM Genre ORDER BY nom_genre ASC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            error_log("Erreur getAllGenres: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupérer toutes les années disponibles (films)
     */
    public function getAnneesFilms(): array {
        try {
            $sql = "SELECT DISTINCT annee_production FROM Film 
                    WHERE annee_production IS NOT NULL 
                    ORDER BY annee_production DESC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            error_log("Erreur getAnneesFilms: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupérer toutes les années disponibles (livres)
     */
    public function getAnneesLivres(): array {
        try {
            $sql = "SELECT DISTINCT annee_publication FROM Livre 
                    WHERE annee_publication IS NOT NULL 
                    ORDER BY annee_publication DESC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            error_log("Erreur getAnneesLivres: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Compter le nombre total de films
     */
    public function countFilms(?string $genre = null, ?int $annee = null): int {
        try {
            $sql = "SELECT COUNT(DISTINCT f.id_film) as total FROM Film f";
            
            $conditions = [];
            $params = [];

            if ($genre) {
                $sql .= " LEFT JOIN FilmGenre fg ON fg.id_film = f.id_film
                          LEFT JOIN Genre g ON g.id_genre = fg.id_genre ";
                $conditions[] = "g.nom_genre = :genre";
                $params[':genre'] = $genre;
            }

            if ($annee) {
                $conditions[] = "f.annee_production = :annee";
                $params[':annee'] = $annee;
            }

            if (!empty($conditions)) {
                $sql .= " WHERE " . implode(" AND ", $conditions);
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$result['total'];
        } catch (PDOException $e) {
            error_log("Erreur countFilms: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Compter le nombre total de livres
     */
    public function countLivres(?string $genre = null, ?int $annee = null): int {
        try {
            $sql = "SELECT COUNT(DISTINCT l.id_livre) as total FROM Livre l";
            
            $conditions = [];
            $params = [];

            if ($genre) {
                $sql .= " LEFT JOIN LivreGenre lg ON lg.id_livre = l.id_livre
                          LEFT JOIN Genre g ON g.id_genre = lg.id_genre ";
                $conditions[] = "g.nom_genre = :genre";
                $params[':genre'] = $genre;
            }

            if ($annee) {
                $conditions[] = "l.annee_publication = :annee";
                $params[':annee'] = $annee;
            }

            if (!empty($conditions)) {
                $sql .= " WHERE " . implode(" AND ", $conditions);
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$result['total'];
        } catch (PDOException $e) {
            error_log("Erreur countLivres: " . $e->getMessage());
            return 0;
        }
    }
}