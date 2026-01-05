<?php

class Nouveaute {
    private PDO $pdo;

    public function __construct() {
        require_once __DIR__ . '/sqlConnect.php';
        if (!isset($pdo)) {
            throw new Exception("Connexion à la base de données échouée");
        }
        $this->pdo = $pdo;
    }

    /**
     * Récupérer les 7 derniers films
     */
    public function getDerniersFilms(int $limit = 7): array {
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
                    ROUND(AVG(e.note), 1) AS note_moyenne
                FROM Film f
                LEFT JOIN FilmRealisateur fr ON fr.id_film = f.id_film
                LEFT JOIN Realisateur r ON r.id_realisateur = fr.id_realisateur
                LEFT JOIN Evaluation e ON e.id_ressource = f.id_film AND e.type_ressource = 'film'
                GROUP BY f.id_film
                ORDER BY f.annee_production DESC, f.id_film DESC
                LIMIT :limit
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getDerniersFilms: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupérer les 7 derniers livres
     */
    public function getDerniersLivres(int $limit = 7): array {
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
                    ROUND(AVG(e.note), 1) AS note_moyenne
                FROM Livre l
                LEFT JOIN LivreAuteur la ON la.id_livre = l.id_livre
                LEFT JOIN Auteur a ON a.id_auteur = la.id_auteur
                LEFT JOIN Evaluation e ON e.id_ressource = l.id_livre AND e.type_ressource = 'livre'
                GROUP BY l.id_livre
                ORDER BY l.annee_publication DESC, l.id_livre DESC
                LIMIT :limit
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getDerniersLivres: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupérer tous les contenus récents (films + livres mélangés)
     */
    public function getAllNouveautes(int $limit = 14): array {
        try {
            $sql = "
                (
                    SELECT 
                        'film' AS type,
                        f.id_film AS id,
                        f.titre,
                        f.image_affiche AS image,
                        f.annee_production AS annee,
                        f.duree,
                        f.age_requis,
                        NULL AS nb_pages,
                        MIN(CONCAT(r.prenom, ' ', r.nom)) AS createur,
                        ROUND(AVG(e.note), 1) AS note_moyenne
                    FROM Film f
                    LEFT JOIN FilmRealisateur fr ON fr.id_film = f.id_film
                    LEFT JOIN Realisateur r ON r.id_realisateur = fr.id_realisateur
                    LEFT JOIN Evaluation e ON e.id_ressource = f.id_film AND e.type_ressource = 'film'
                    GROUP BY f.id_film
                    ORDER BY f.annee_production DESC, f.id_film DESC
                    LIMIT 7
                )
                UNION ALL
                (
                    SELECT 
                        'livre' AS type,
                        l.id_livre AS id,
                        l.titre,
                        l.image_couverture AS image,
                        l.annee_publication AS annee,
                        NULL AS duree,
                        NULL AS age_requis,
                        l.nb_pages,
                        MIN(CONCAT(a.prenom, ' ', a.nom)) AS createur,
                        ROUND(AVG(e.note), 1) AS note_moyenne
                    FROM Livre l
                    LEFT JOIN LivreAuteur la ON la.id_livre = l.id_livre
                    LEFT JOIN Auteur a ON a.id_auteur = la.id_auteur
                    LEFT JOIN Evaluation e ON e.id_ressource = l.id_livre AND e.type_ressource = 'livre'
                    GROUP BY l.id_livre
                    ORDER BY l.annee_publication DESC, l.id_livre DESC
                    LIMIT 7
                )
            ";

            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getAllNouveautes: " . $e->getMessage());
            return [];
        }
    }
}