<?php

class Bd
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/sqlConnect.php';
        $this->pdo = $pdo;
    }

    /* =======================
       LIVRES
    ======================= */

    // Récupérer tous les livres avec leurs auteurs
    public function getAllLivres(): array
    {
        $stmt = $this->pdo->query(
            "SELECT l.*, 
                    GROUP_CONCAT(DISTINCT CONCAT(a.prenom, ' ', a.nom) SEPARATOR ', ') as auteurs,
                    GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') as genres
             FROM Livre l
             LEFT JOIN LivreAuteur la ON l.id_livre = la.id_livre
             LEFT JOIN Auteur a ON la.id_auteur = a.id_auteur
             LEFT JOIN LivreGenre lg ON l.id_livre = lg.id_livre
             LEFT JOIN Genre g ON lg.id_genre = g.id_genre
             GROUP BY l.id_livre
             ORDER BY l.id_livre DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer un livre par ID
    public function getLivreById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT l.*,
                    GROUP_CONCAT(DISTINCT a.id_auteur SEPARATOR ',') as auteur_ids,
                    GROUP_CONCAT(DISTINCT CONCAT(a.prenom, ' ', a.nom) SEPARATOR ', ') as auteurs,
                    GROUP_CONCAT(DISTINCT g.id_genre SEPARATOR ',') as genre_ids,
                    GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') as genres
             FROM Livre l
             LEFT JOIN LivreAuteur la ON l.id_livre = la.id_livre
             LEFT JOIN Auteur a ON la.id_auteur = a.id_auteur
             LEFT JOIN LivreGenre lg ON l.id_livre = lg.id_livre
             LEFT JOIN Genre g ON lg.id_genre = g.id_genre
             WHERE l.id_livre = ?
             GROUP BY l.id_livre"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Créer un livre
    public function createLivre(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Livre (titre, editeur, annee_publication, prix, nb_pages, 
                               image_couverture, theme, pays, langue, sous_titre, disponible)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $stmt->execute([
            $data['titre'],
            $data['editeur'] ?? null,
            $data['annee_publication'] ?? null,
            $data['prix'] ?? null,
            $data['nb_pages'] ?? null,
            $data['image_couverture'] ?? null,
            $data['theme'] ?? null,
            $data['pays'] ?? null,
            $data['langue'] ?? null,
            $data['sous_titre'] ?? null,
            $data['disponible'] ?? 1
        ]);
        
        return (int) $this->pdo->lastInsertId();
    }

    // Mettre à jour un livre
    public function updateLivre(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE Livre 
             SET titre = ?, editeur = ?, annee_publication = ?, prix = ?, 
                 nb_pages = ?, image_couverture = ?, theme = ?, pays = ?, 
                 langue = ?, sous_titre = ?, disponible = ?
             WHERE id_livre = ?"
        );
        
        $stmt->execute([
            $data['titre'],
            $data['editeur'] ?? null,
            $data['annee_publication'] ?? null,
            $data['prix'] ?? null,
            $data['nb_pages'] ?? null,
            $data['image_couverture'] ?? null,
            $data['theme'] ?? null,
            $data['pays'] ?? null,
            $data['langue'] ?? null,
            $data['sous_titre'] ?? null,
            $data['disponible'] ?? 1,
            $id
        ]);
    }

    // Supprimer un livre
    public function deleteLivre(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM Livre WHERE id_livre = ?");
        $stmt->execute([$id]);
    }

    /* =======================
       FILMS
    ======================= */

    // Récupérer tous les films avec réalisateurs et acteurs
    public function getAllFilms(): array
    {
        $stmt = $this->pdo->query(
            "SELECT f.*, 
                    GROUP_CONCAT(DISTINCT CONCAT(r.prenom, ' ', r.nom) SEPARATOR ', ') as realisateurs,
                    GROUP_CONCAT(DISTINCT CONCAT(a.prenom, ' ', a.nom) SEPARATOR ', ') as acteurs,
                    GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') as genres
             FROM Film f
             LEFT JOIN FilmRealisateur fr ON f.id_film = fr.id_film
             LEFT JOIN Realisateur r ON fr.id_realisateur = r.id_realisateur
             LEFT JOIN FilmActeur fa ON f.id_film = fa.id_film
             LEFT JOIN Acteur a ON fa.id_acteur = a.id_acteur
             LEFT JOIN FilmGenre fg ON f.id_film = fg.id_film
             LEFT JOIN Genre g ON fg.id_genre = g.id_genre
             GROUP BY f.id_film
             ORDER BY f.id_film DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer un film par ID
    public function getFilmById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT f.*,
                    GROUP_CONCAT(DISTINCT r.id_realisateur SEPARATOR ',') as realisateur_ids,
                    GROUP_CONCAT(DISTINCT CONCAT(r.prenom, ' ', r.nom) SEPARATOR ', ') as realisateurs,
                    GROUP_CONCAT(DISTINCT a.id_acteur SEPARATOR ',') as acteur_ids,
                    GROUP_CONCAT(DISTINCT CONCAT(a.prenom, ' ', a.nom) SEPARATOR ', ') as acteurs,
                    GROUP_CONCAT(DISTINCT g.id_genre SEPARATOR ',') as genre_ids,
                    GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') as genres
             FROM Film f
             LEFT JOIN FilmRealisateur fr ON f.id_film = fr.id_film
             LEFT JOIN Realisateur r ON fr.id_realisateur = r.id_realisateur
             LEFT JOIN FilmActeur fa ON f.id_film = fa.id_film
             LEFT JOIN Acteur a ON fa.id_acteur = a.id_acteur
             LEFT JOIN FilmGenre fg ON f.id_film = fg.id_film
             LEFT JOIN Genre g ON fg.id_genre = g.id_genre
             WHERE f.id_film = ?
             GROUP BY f.id_film"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Créer un film
    public function createFilm(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Film (titre, synopsis, infos_techniques, annee_production, 
                              theme, pays, langue, sous_titre, couleur, image_affiche, 
                              bande_annonce, duree, age_requis, disponible)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $stmt->execute([
            $data['titre'],
            $data['synopsis'] ?? null,
            $data['infos_techniques'] ?? null,
            $data['annee_production'] ?? null,
            $data['theme'] ?? null,
            $data['pays'] ?? null,
            $data['langue'] ?? null,
            $data['sous_titre'] ?? null,
            $data['couleur'] ?? 1,
            $data['image_affiche'] ?? null,
            $data['bande_annonce'] ?? null,
            $data['duree'] ?? null,
            $data['age_requis'] ?? null,
            $data['disponible'] ?? 1
        ]);
        
        return (int) $this->pdo->lastInsertId();
    }

    // Mettre à jour un film
    public function updateFilm(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE Film 
             SET titre = ?, synopsis = ?, infos_techniques = ?, annee_production = ?, 
                 theme = ?, pays = ?, langue = ?, sous_titre = ?, couleur = ?, 
                 image_affiche = ?, bande_annonce = ?, duree = ?, age_requis = ?, disponible = ?
             WHERE id_film = ?"
        );
        
        $stmt->execute([
            $data['titre'],
            $data['synopsis'] ?? null,
            $data['infos_techniques'] ?? null,
            $data['annee_production'] ?? null,
            $data['theme'] ?? null,
            $data['pays'] ?? null,
            $data['langue'] ?? null,
            $data['sous_titre'] ?? null,
            $data['couleur'] ?? 1,
            $data['image_affiche'] ?? null,
            $data['bande_annonce'] ?? null,
            $data['duree'] ?? null,
            $data['age_requis'] ?? null,
            $data['disponible'] ?? 1,
            $id
        ]);
    }

    // Supprimer un film
    public function deleteFilm(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM Film WHERE id_film = ?");
        $stmt->execute([$id]);
    }

    /* =======================
       AUTEURS
    ======================= */

    public function getAllAuteurs(): array
    {
        $stmt = $this->pdo->query(
            "SELECT * FROM Auteur ORDER BY nom, prenom"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createAuteur(string $nom, string $prenom): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Auteur (nom, prenom) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE id_auteur = LAST_INSERT_ID(id_auteur)"
        );
        $stmt->execute([$nom, $prenom]);
        return (int) $this->pdo->lastInsertId();
    }

    public function linkLivreAuteur(int $livreId, int $auteurId): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT IGNORE INTO LivreAuteur (id_livre, id_auteur) VALUES (?, ?)"
        );
        $stmt->execute([$livreId, $auteurId]);
    }

    public function unlinkLivreAuteurs(int $livreId): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM LivreAuteur WHERE id_livre = ?");
        $stmt->execute([$livreId]);
    }

    /* =======================
       RÉALISATEURS
    ======================= */

    public function getAllRealisateurs(): array
    {
        $stmt = $this->pdo->query(
            "SELECT * FROM Realisateur ORDER BY nom, prenom"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createRealisateur(string $nom, string $prenom): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Realisateur (nom, prenom) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE id_realisateur = LAST_INSERT_ID(id_realisateur)"
        );
        $stmt->execute([$nom, $prenom]);
        return (int) $this->pdo->lastInsertId();
    }

    public function linkFilmRealisateur(int $filmId, int $realisateurId): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT IGNORE INTO FilmRealisateur (id_film, id_realisateur) VALUES (?, ?)"
        );
        $stmt->execute([$filmId, $realisateurId]);
    }

    public function unlinkFilmRealisateurs(int $filmId): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM FilmRealisateur WHERE id_film = ?");
        $stmt->execute([$filmId]);
    }

    /* =======================
       ACTEURS
    ======================= */

    public function getAllActeurs(): array
    {
        $stmt = $this->pdo->query(
            "SELECT * FROM Acteur ORDER BY nom, prenom"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createActeur(string $nom, string $prenom): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Acteur (nom, prenom) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE id_acteur = LAST_INSERT_ID(id_acteur)"
        );
        $stmt->execute([$nom, $prenom]);
        return (int) $this->pdo->lastInsertId();
    }

    public function linkFilmActeur(int $filmId, int $acteurId, ?string $roleNom = null): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT IGNORE INTO FilmActeur (id_film, id_acteur, role_nom) VALUES (?, ?, ?)"
        );
        $stmt->execute([$filmId, $acteurId, $roleNom]);
    }

    public function unlinkFilmActeurs(int $filmId): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM FilmActeur WHERE id_film = ?");
        $stmt->execute([$filmId]);
    }

    /* =======================
       GENRES
    ======================= */

    public function getAllGenres(): array
    {
        $stmt = $this->pdo->query(
            "SELECT * FROM Genre ORDER BY nom_genre"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createGenre(string $nomGenre): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Genre (nom_genre) VALUES (?)
             ON DUPLICATE KEY UPDATE id_genre = LAST_INSERT_ID(id_genre)"
        );
        $stmt->execute([$nomGenre]);
        return (int) $this->pdo->lastInsertId();
    }

    public function linkLivreGenre(int $livreId, int $genreId): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT IGNORE INTO LivreGenre (id_livre, id_genre) VALUES (?, ?)"
        );
        $stmt->execute([$livreId, $genreId]);
    }

    public function unlinkLivreGenres(int $livreId): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM LivreGenre WHERE id_livre = ?");
        $stmt->execute([$livreId]);
    }

    public function linkFilmGenre(int $filmId, int $genreId): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT IGNORE INTO FilmGenre (id_film, id_genre) VALUES (?, ?)"
        );
        $stmt->execute([$filmId, $genreId]);
    }

    public function unlinkFilmGenres(int $filmId): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM FilmGenre WHERE id_film = ?");
        $stmt->execute([$filmId]);
    }

    /* =======================
       RECHERCHE
    ======================= */

    public function searchLivres(string $search): array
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
             WHERE l.titre LIKE ? OR a.nom LIKE ? OR a.prenom LIKE ?
             GROUP BY l.id_livre
             ORDER BY l.id_livre DESC"
        );
        $searchTerm = "%$search%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchFilms(string $search): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT f.*, 
                    GROUP_CONCAT(DISTINCT CONCAT(r.prenom, ' ', r.nom) SEPARATOR ', ') as realisateurs,
                    GROUP_CONCAT(DISTINCT CONCAT(a.prenom, ' ', a.nom) SEPARATOR ', ') as acteurs,
                    GROUP_CONCAT(DISTINCT g.nom_genre SEPARATOR ', ') as genres
             FROM Film f
             LEFT JOIN FilmRealisateur fr ON f.id_film = fr.id_film
             LEFT JOIN Realisateur r ON fr.id_realisateur = r.id_realisateur
             LEFT JOIN FilmActeur fa ON f.id_film = fa.id_film
             LEFT JOIN Acteur a ON fa.id_acteur = a.id_acteur
             LEFT JOIN FilmGenre fg ON f.id_film = fg.id_film
             LEFT JOIN Genre g ON fg.id_genre = g.id_genre
             WHERE f.titre LIKE ? OR r.nom LIKE ? OR a.nom LIKE ?
             GROUP BY f.id_film
             ORDER BY f.id_film DESC"
        );
        $searchTerm = "%$search%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>