-- ======================
-- Table Utilisateur
-- ======================
CREATE TABLE Utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('utilisateur', 'bibliothecaire', 'admin') DEFAULT 'utilisateur',
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ======================
-- Table Genre
-- ======================
CREATE TABLE Genre (
    id_genre INT AUTO_INCREMENT PRIMARY KEY,
    nom_genre VARCHAR(100) UNIQUE NOT NULL
);

-- ======================
-- Table Livre
-- ======================
CREATE TABLE Livre (
    id_livre INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    editeur VARCHAR(255),
    annee_publication YEAR,
    prix DECIMAL(10,2),
    nb_pages INT,
    image_couverture VARCHAR(500),
    theme VARCHAR(100),
    pays VARCHAR(100),
    langue VARCHAR(50),
    sous_titre VARCHAR(50),
    disponible BOOLEAN DEFAULT TRUE
);

-- ======================
-- Table Auteur
-- ======================
CREATE TABLE Auteur (
    id_auteur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100),
    UNIQUE(nom, prenom)
);

-- ======================
-- Table LivreAuteur (N–N)
-- ======================
CREATE TABLE LivreAuteur (
    id_livre INT NOT NULL,
    id_auteur INT NOT NULL,
    PRIMARY KEY (id_livre, id_auteur),
    FOREIGN KEY (id_livre) REFERENCES Livre(id_livre) ON DELETE CASCADE,
    FOREIGN KEY (id_auteur) REFERENCES Auteur(id_auteur) ON DELETE CASCADE
);

-- ======================
-- Table LivreGenre (N–N)
-- ======================
CREATE TABLE LivreGenre (
    id_livre INT NOT NULL,
    id_genre INT NOT NULL,
    PRIMARY KEY (id_livre, id_genre),
    FOREIGN KEY (id_livre) REFERENCES Livre(id_livre) ON DELETE CASCADE,
    FOREIGN KEY (id_genre) REFERENCES Genre(id_genre) ON DELETE CASCADE
);

-- ======================
-- Table Film
-- ======================
CREATE TABLE Film (
    id_film INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    synopsis TEXT,
    infos_techniques TEXT,
    annee_production YEAR,
    theme VARCHAR(100),
    pays VARCHAR(100),
    langue VARCHAR(50),
    sous_titre VARCHAR(50),
    couleur BOOLEAN,
    image_affiche VARCHAR(500),     -- image d’affiche
    bande_annonce VARCHAR(500),     -- lien vers la bande-annonce (YouTube, fichier, etc.)
    duree float,                      -- durée en minutes
    age_requis INT NULL,     
    disponible BOOLEAN DEFAULT TRUE
);

-- ======================
-- Table Acteur
-- ======================
CREATE TABLE Acteur (
    id_acteur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100),
    UNIQUE(nom, prenom)
);

-- ======================
-- Table FilmActeur (N–N)
-- ======================
CREATE TABLE FilmActeur (
    id_film INT NOT NULL,
    id_acteur INT NOT NULL,
    role_nom VARCHAR(100),
    PRIMARY KEY (id_film, id_acteur),
    FOREIGN KEY (id_film) REFERENCES Film(id_film) ON DELETE CASCADE,
    FOREIGN KEY (id_acteur) REFERENCES Acteur(id_acteur) ON DELETE CASCADE
);

-- ======================
-- Table FilmGenre (N–N)
-- ======================
CREATE TABLE FilmGenre (
    id_film INT NOT NULL,
    id_genre INT NOT NULL,
    PRIMARY KEY (id_film, id_genre),
    FOREIGN KEY (id_film) REFERENCES Film(id_film) ON DELETE CASCADE,
    FOREIGN KEY (id_genre) REFERENCES Genre(id_genre) ON DELETE CASCADE
);

-- ======================
-- Table Realisateur
-- ======================
CREATE TABLE Realisateur (
    id_realisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100),
    UNIQUE(nom, prenom)
);

-- ======================
-- Table FilmRealisateur (N–N)
-- ======================
CREATE TABLE FilmRealisateur (
    id_film INT NOT NULL,
    id_realisateur INT NOT NULL,
    PRIMARY KEY (id_film, id_realisateur),
    FOREIGN KEY (id_film) REFERENCES Film(id_film) ON DELETE CASCADE,
    FOREIGN KEY (id_realisateur) REFERENCES Realisateur(id_realisateur) ON DELETE CASCADE
);

-- ======================
-- Table Emprunt
-- ======================
CREATE TABLE Emprunt (
    id_emprunt INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    type_ressource ENUM('livre', 'film') NOT NULL,
    id_ressource INT NOT NULL,
    date_emprunt DATE NOT NULL,
    date_retour_prevu DATE,
    date_retour_effectif DATE,
    FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE
);

-- ======================
-- Table Evaluation
-- ======================
CREATE TABLE Evaluation (
    id_evaluation INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    type_ressource ENUM('livre', 'film') NOT NULL,
    id_ressource INT NOT NULL,
    note INT CHECK (note BETWEEN 1 AND 5),
    critique TEXT,
    date_evaluation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE,
    UNIQUE (id_utilisateur, type_ressource, id_ressource)
);

-- ======================
-- Table Favoris N-N
-- ======================
CREATE TABLE Favoris (
    id_utilisateur INT NOT NULL,
    type_ressource ENUM('livre', 'film') NOT NULL,
    id_ressource INT NOT NULL,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_utilisateur, type_ressource, id_ressource),
    FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE
);

-- ======================
-- Table Favoris N-N
-- ======================
CREATE TABLE ListeAVoir (
    id_utilisateur INT NOT NULL,
    id_film INT NOT NULL,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_utilisateur, id_film),
    FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (id_film) REFERENCES Film(id_film) ON DELETE CASCADE
);



-- ======================
-- INDEX pour optimisation
-- ======================

-- Livre
CREATE INDEX idx_livre_titre ON Livre(titre);
CREATE INDEX idx_livre_annee ON Livre(annee_publication);

-- Auteur / LivreAuteur
CREATE INDEX idx_auteur_nom ON Auteur(nom);
CREATE INDEX idx_livre_auteur ON LivreAuteur(id_livre);
CREATE INDEX idx_auteur_livre ON LivreAuteur(id_auteur);

-- LivreGenre
CREATE INDEX idx_livregenre_id_genre ON LivreGenre(id_genre);

-- Film
CREATE INDEX idx_film_titre ON Film(titre);
CREATE INDEX idx_film_annee ON Film(annee_production);

-- FilmGenre
CREATE INDEX idx_filmgenre_id_film ON FilmGenre(id_film);
CREATE INDEX idx_filmgenre_id_genre ON FilmGenre(id_genre);

-- FilmActeur
CREATE INDEX idx_filmacteur_film ON FilmActeur(id_film);
CREATE INDEX idx_filmacteur_acteur ON FilmActeur(id_acteur);

-- FilmRealisateur
CREATE INDEX idx_film_realisateur ON FilmRealisateur(id_film);
CREATE INDEX idx_realisateur_film ON FilmRealisateur(id_realisateur);


-- Emprunt
CREATE INDEX idx_emprunt_utilisateur ON Emprunt(id_utilisateur);
CREATE INDEX idx_emprunt_ressource ON Emprunt(id_ressource);

-- Evaluation
CREATE INDEX idx_eval_utilisateur ON Evaluation(id_utilisateur);
CREATE INDEX idx_eval_ressource ON Evaluation(id_ressource);
CREATE INDEX idx_eval_date ON Evaluation(date_evaluation);
