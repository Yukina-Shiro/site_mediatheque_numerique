<?php

class GetMoviesInfos {
    private PDO $pdo;

    public function __construct() {
        require_once __DIR__ . '/sqlConnect.php';
        $this->pdo = $pdo; // $pdo vient de sqlConnect.php
    }

    public function getFilmById(int $id): ?array
    {
        require_once __DIR__ . '/../helper/youtube.php';

        $sql = "SELECT * FROM Film WHERE id_film = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        $film = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$film) {
            return null;
        }

        $film['bande_annonce_embed'] = youtubeEmbedUrl($film['bande_annonce'] ?? null);

        return $film;
    }


    public function getActeursByFilm($id) {
        $sql = "
            SELECT a.nom, a.prenom, fa.role_nom
            FROM Acteur a
            JOIN FilmActeur fa ON a.id_acteur = fa.id_acteur
            WHERE fa.id_film = ?
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRealisateursByFilm($id) {
        $sql = "
            SELECT r.nom, r.prenom
            FROM Realisateur r
            JOIN FilmRealisateur fr ON r.id_realisateur = fr.id_realisateur
            WHERE fr.id_film = ?
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getGenresByFilm($id) {
        $sql = "
            SELECT g.nom_genre
            FROM Genre g
            JOIN FilmGenre fg ON g.id_genre = fg.id_genre
            WHERE fg.id_film = ?
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAvisByFilm($id) {
        $sql = "
            SELECT u.prenom, e.note, e.critique, e.date_evaluation
            FROM Evaluation e
            JOIN Utilisateur u ON u.id_utilisateur = e.id_utilisateur
            WHERE e.type_ressource = 'film'
            AND e.id_ressource = ?
            ORDER BY e.date_evaluation DESC
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}


