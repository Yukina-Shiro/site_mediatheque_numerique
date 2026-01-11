<?php

class Home
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/sqlConnect.php';
        $this->pdo = $pdo;
    }

    /**
     * Récupérer les derniers films ajoutés
     */
    public function getLatestFilms(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT f.*, 
                    GROUP_CONCAT(DISTINCT CONCAT(r.prenom, ' ', r.nom) SEPARATOR ', ') as realisateurs,
                    GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') as genres
             FROM Film f
             LEFT JOIN FilmRealisateur fr ON f.id_film = fr.id_film
             LEFT JOIN Realisateur r ON fr.id_realisateur = r.id_realisateur
             LEFT JOIN FilmGenre fg ON f.id_film = fg.id_film
             LEFT JOIN Genre g ON fg.id_genre = g.id_genre
             WHERE f.disponible = 1
             GROUP BY f.id_film
             ORDER BY f.id_film DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les derniers livres ajoutés
     */
    public function getLatestBooks(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT l.*, 
                    GROUP_CONCAT(DISTINCT CONCAT(a.prenom, ' ', a.nom) SEPARATOR ', ') as auteurs,
                    GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') as genres
             FROM Livre l
             LEFT JOIN LivreAuteur la ON l.id_livre = la.id_livre
             LEFT JOIN Auteur a ON la.id_auteur = a.id_auteur
             LEFT JOIN LivreGenre lg ON l.id_livre = lg.id_livre
             LEFT JOIN Genre g ON lg.id_genre = g.id_genre
             WHERE l.disponible = 1
             GROUP BY l.id_livre
             ORDER BY l.id_livre DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les films les mieux notés
     */
    public function getTopRatedFilms(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT f.*, 
                    AVG(e.note) as moyenne_note,
                    COUNT(e.id_evaluation) as nb_evaluations,
                    GROUP_CONCAT(DISTINCT CONCAT(r.prenom, ' ', r.nom) SEPARATOR ', ') as realisateurs,
                    GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') as genres
             FROM Film f
             LEFT JOIN Evaluation e ON e.type_ressource = 'film' AND e.id_ressource = f.id_film
             LEFT JOIN FilmRealisateur fr ON f.id_film = fr.id_film
             LEFT JOIN Realisateur r ON fr.id_realisateur = r.id_realisateur
             LEFT JOIN FilmGenre fg ON f.id_film = fg.id_film
             LEFT JOIN Genre g ON fg.id_genre = g.id_genre
             WHERE f.disponible = 1
             GROUP BY f.id_film
             HAVING nb_evaluations > 0
             ORDER BY moyenne_note DESC, nb_evaluations DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les livres les mieux notés
     */
    public function getTopRatedBooks(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT l.*, 
                    AVG(e.note) as moyenne_note,
                    COUNT(e.id_evaluation) as nb_evaluations,
                    GROUP_CONCAT(DISTINCT CONCAT(a.prenom, ' ', a.nom) SEPARATOR ', ') as auteurs,
                    GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') as genres
             FROM Livre l
             LEFT JOIN Evaluation e ON e.type_ressource = 'livre' AND e.id_ressource = l.id_livre
             LEFT JOIN LivreAuteur la ON l.id_livre = la.id_livre
             LEFT JOIN Auteur a ON la.id_auteur = a.id_auteur
             LEFT JOIN LivreGenre lg ON l.id_livre = lg.id_livre
             LEFT JOIN Genre g ON lg.id_genre = g.id_genre
             WHERE l.disponible = 1
             GROUP BY l.id_livre
             HAVING nb_evaluations > 0
             ORDER BY moyenne_note DESC, nb_evaluations DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer un film aléatoire pour le hero/banner
     */
    public function getRandomFeaturedFilm(): ?array
    {
        $stmt = $this->pdo->query(
            "SELECT f.*, 
                    GROUP_CONCAT(DISTINCT CONCAT(r.prenom, ' ', r.nom) SEPARATOR ', ') as realisateurs,
                    GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') as genres
             FROM Film f
             LEFT JOIN FilmRealisateur fr ON f.id_film = fr.id_film
             LEFT JOIN Realisateur r ON fr.id_realisateur = r.id_realisateur
             LEFT JOIN FilmGenre fg ON f.id_film = fg.id_film
             LEFT JOIN Genre g ON fg.id_genre = g.id_genre
             WHERE f.disponible = 1
             GROUP BY f.id_film
             ORDER BY RAND()
             LIMIT 1"
        );
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Statistiques générales
     */
    public function getStats(): array
    {
        $stats = [];
        
        // Nombre total de films
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM Film WHERE disponible = 1");
        $stats['total_films'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Nombre total de livres
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM Livre WHERE disponible = 1");
        $stats['total_books'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Nombre total d'utilisateurs
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM Utilisateur");
        $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        return $stats;
    }
}