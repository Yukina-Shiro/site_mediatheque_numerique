<?php

class Selection
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/sqlConnect.php';
        $this->pdo = $pdo;
    }

    /**
     * Récupère une sélection de films avec les meilleures notes
     * @param int $limit Nombre de films à récupérer
     * @return array
     */
public function getFilmsSelection(int $limit = 4): array
{
    $limit = (int) $limit; // sécurité absolue

    $sql = "
        SELECT 
            f.id_film,
            f.titre,
            f.synopsis,
            f.annee_production,
            f.image_affiche,
            f.duree,
            f.pays,
            COALESCE(AVG(e.note), 0) AS note_moyenne,
            COUNT(e.id_evaluation) AS nb_evaluations,
            GROUP_CONCAT(DISTINCT CONCAT(r.prenom, ' ', r.nom) SEPARATOR ', ') AS realisateurs,
            GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') AS genres
        FROM Film f
        LEFT JOIN Evaluation e 
            ON e.type_ressource = 'film' 
            AND e.id_ressource = f.id_film
        LEFT JOIN FilmRealisateur fr ON f.id_film = fr.id_film
        LEFT JOIN Realisateur r ON fr.id_realisateur = r.id_realisateur
        LEFT JOIN FilmGenre fg ON f.id_film = fg.id_film
        LEFT JOIN Genre g ON fg.id_genre = g.id_genre
        WHERE f.disponible = TRUE
        GROUP BY f.id_film
        ORDER BY note_moyenne DESC, nb_evaluations DESC, RAND()
        LIMIT $limit
    ";

    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    /**
     * Récupère une sélection de livres avec les meilleures notes
     * @param int $limit Nombre de livres à récupérer
     * @return array
     */
public function getLivresSelection(int $limit = 4): array
{
    $limit = (int) $limit; // sécurité totale

    $sql = "
        SELECT 
            l.id_livre,
            l.titre,
            l.sous_titre,
            l.editeur,
            l.annee_publication,
            l.image_couverture,
            l.nb_pages,
            l.pays,
            l.theme,
            COALESCE(AVG(e.note), 0) AS note_moyenne,
            COUNT(e.id_evaluation) AS nb_evaluations,
            GROUP_CONCAT(DISTINCT CONCAT(a.prenom, ' ', a.nom) SEPARATOR ', ') AS auteurs,
            GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') AS genres
        FROM Livre l
        LEFT JOIN Evaluation e 
            ON e.type_ressource = 'livre' 
            AND e.id_ressource = l.id_livre
        LEFT JOIN LivreAuteur la ON l.id_livre = la.id_livre
        LEFT JOIN Auteur a ON la.id_auteur = a.id_auteur
        LEFT JOIN LivreGenre lg ON l.id_livre = lg.id_livre
        LEFT JOIN Genre g ON lg.id_genre = g.id_genre
        WHERE l.disponible = TRUE
        GROUP BY l.id_livre
        ORDER BY note_moyenne DESC, nb_evaluations DESC, RAND()
        LIMIT $limit
    ";

    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    /**
     * Récupère le texte d'introduction pour la sélection
     * @return array
     */
    public function getIntroTexts(): array
    {
        return [
            'films' => "Nos coups de cœur 2025 : émotions, découvertes, inspirations. Cette année encore, l'équipe a eu envie de prendre le temps de se poser une question simple : quels films nous ont réellement accompagnés, surpris ou touchés en 2025 ? De ces discussions est née cette proposition collective :",
            'livres' => "Nos lectures marquantes de 2025 : pages tournées, horizons élargis. Entre récits bouleversants et essais stimulants, cette sélection reflète nos rencontres littéraires les plus mémorables. Des livres qui restent, qui questionnent, qui enchantent :"
        ];
    }
}