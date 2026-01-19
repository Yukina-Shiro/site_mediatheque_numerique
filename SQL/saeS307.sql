-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:8889
-- Généré le : sam. 17 jan. 2026 à 17:02
-- Version du serveur : 8.0.40
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `saeS307`
--

-- --------------------------------------------------------

--
-- Structure de la table `Acteur`
--

CREATE TABLE `Acteur` (
  `id_acteur` int NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Acteur`
--

INSERT INTO `Acteur` (`id_acteur`, `nom`, `prenom`) VALUES
(28, 'Bale', 'Christian'),
(8, 'Brando', 'Marlon'),
(62, 'Cameron', 'James'),
(19, 'Carell', 'Steve'),
(63, 'carter', 'ryad'),
(13, 'Clooney', 'George'),
(61, 'crowe', 'russel'),
(24, 'Cruise', 'Tom'),
(58, 'Cumberbatch', 'Benedict'),
(32, 'Dafoe', 'Willem'),
(15, 'Damon', 'Matt'),
(6, 'De Niro', 'Robert'),
(48, 'Del Toro', 'Benicio'),
(56, 'Desplat', 'Composer'),
(1, 'DiCaprio', 'Leonardo'),
(20, 'DiCaprio', 'Leonardo2'),
(35, 'Dong', 'Actor'),
(50, 'Ellen', 'Actor'),
(26, 'Fassbender', 'Michael'),
(46, 'Fiennes', 'Joseph'),
(38, 'Fiennes', 'Ralph'),
(9, 'Ford', 'Harrison'),
(45, 'Gassot', 'Test3'),
(47, 'Gordon', 'Cillian'),
(49, 'Gosling', 'Ryan'),
(37, 'Guillermo', 'Actor'),
(60, 'GuillermoD', 'Actor'),
(64, 'halim', 'reda'),
(5, 'Hanks', 'Tom'),
(3, 'Hardy', 'Tom'),
(29, 'Hepburn', 'Audrey'),
(59, 'Hoffman', 'Dustin'),
(12, 'Hopkins', 'Anthony'),
(43, 'Isla', 'Fisher'),
(10, 'Jolie', 'Angelina'),
(52, 'Kim', 'Actor'),
(21, 'Kurosawa', 'Taro'),
(40, 'Lang', 'Fritz'),
(18, 'Ledger', 'Heath'),
(34, 'Lee', 'Bruce'),
(44, 'Madsen', 'Michael'),
(27, 'Magneto', 'Test2'),
(57, 'McGregor', 'Ewan'),
(31, 'Mifune', 'Toshiro'),
(42, 'Mirren', 'Helen'),
(16, 'Neeson', 'Liam'),
(7, 'Pacino', 'Al'),
(4, 'Phoenix', 'Joaquin'),
(11, 'Pitt', 'Brad'),
(53, 'Rami', 'Actor'),
(25, 'Remarque', 'Test'),
(41, 'Rene', 'Actor'),
(30, 'Russell', 'Kurt'),
(36, 'Seo', 'Actor'),
(54, 'Shannon', 'Aaron'),
(33, 'Shim', 'Song'),
(51, 'Song', 'Actor'),
(23, 'Stallone', 'Sylvester'),
(14, 'Streep', 'Meryl'),
(39, 'Sutherland', 'Kiefer'),
(55, 'Sutherland2', 'Donald'),
(22, 'Tarantino', 'Quentin'),
(17, 'Washington', 'Denzel'),
(2, 'Winslet', 'Kate');

-- --------------------------------------------------------

--
-- Structure de la table `Auteur`
--

CREATE TABLE `Auteur` (
  `id_auteur` int NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Auteur`
--

INSERT INTO `Auteur` (`id_auteur`, `nom`, `prenom`) VALUES
(11, 'Atwood', 'Margaret'),
(8, 'Austen', 'Jane'),
(58, 'Auyoung', 'Test'),
(41, 'Beckett', 'Samuel'),
(59, 'Borges', 'Jorge Luis'),
(21, 'Bradbury', 'Ray'),
(28, 'Camilleri', 'Andrea'),
(55, 'Camilleri2', 'Andrea2'),
(3, 'Camus', 'Albert'),
(34, 'Cervantes', 'Miguel de'),
(13, 'Christie', 'Agatha'),
(32, 'Conrad', 'Joseph'),
(36, 'Defoe', 'Daniel'),
(53, 'DeLillo', 'Don'),
(9, 'Dickens', 'Charles'),
(15, 'Dostoevsky', 'Fyodor'),
(29, 'Eco', 'Umberto'),
(38, 'Eliot', 'T.S.'),
(14, 'Fitzgerald', 'F. Scott'),
(44, 'Follett', 'Ken'),
(20, 'Gaiman', 'Neil'),
(23, 'Golding', 'William'),
(47, 'Goldman', 'William'),
(4, 'Hemingway', 'Ernest'),
(57, 'Homer', '--'),
(61, 'hugo', 'victor'),
(30, 'Huxley', 'Aldous'),
(27, 'Ishiguro', 'Kazuo'),
(17, 'Kafka', 'Franz'),
(12, 'King', 'Stephen'),
(50, 'Kubrick', 'Stanley'),
(19, 'Lewis', 'C.S.'),
(42, 'Lewis', 'C.S. (2)'),
(60, 'Mann', 'Thomas'),
(10, 'Marquez', 'Gabriel Garcia'),
(6, 'Morrison', 'Toni'),
(52, 'Murakami', 'Haruki'),
(26, 'Nabokov', 'Vladimir'),
(51, 'Naguib', 'Mahfouz'),
(7, 'Orwell', 'George'),
(54, 'Pelevin', 'Viktor'),
(35, 'Plath', 'Sylvia'),
(39, 'Plato', '--'),
(18, 'Proust', 'Marcel'),
(1, 'Rowling', 'J.K.'),
(46, 'Rowling', 'Robert (test)'),
(43, 'Rushdie', 'Salman'),
(22, 'Salinger', 'J.D.'),
(5, 'Sapkowski', 'Andrzej'),
(56, 'Saramago', 'Jose'),
(40, 'Sartre', 'Jean-Paul'),
(62, 'saunier', 'enora'),
(48, 'Scott', 'Ridley'),
(24, 'Shelley', 'Mary'),
(49, 'Spielberg', 'Steven'),
(37, 'Steinbeck', 'John'),
(2, 'Tolkien', 'J.R.R.'),
(16, 'Tolstoy', 'Leo'),
(31, 'Verne', 'Jules'),
(33, 'Welsh', 'Irvine'),
(25, 'Woolf', 'Virginia'),
(45, 'Zafon', 'Carlos Ruiz');

-- --------------------------------------------------------

--
-- Structure de la table `Emprunt`
--

CREATE TABLE `Emprunt` (
  `id_emprunt` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `id_livre` int NOT NULL,
  `date_emprunt` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_retour_prevue` datetime NOT NULL,
  `date_retour_effective` datetime DEFAULT NULL,
  `statut` enum('en_cours','rendu','en_retard') DEFAULT 'en_cours'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Emprunt`
--

INSERT INTO `Emprunt` (`id_emprunt`, `id_utilisateur`, `id_livre`, `date_emprunt`, `date_retour_prevue`, `date_retour_effective`, `statut`) VALUES
(1, 62, 5, '2026-01-16 13:11:54', '2026-01-30 00:00:00', '2026-01-16 00:00:00', 'rendu'),
(2, 62, 30, '2026-01-16 13:12:56', '2026-01-30 00:00:00', '2026-01-16 00:00:00', 'rendu'),
(3, 62, 3, '2026-01-16 13:19:10', '2025-02-15 00:00:00', '2026-01-16 00:00:00', 'rendu'),
(4, 62, 3, '2026-01-16 13:23:18', '2026-01-30 00:00:00', '2026-01-16 00:00:00', 'rendu'),
(5, 68, 3, '2026-01-16 14:04:22', '2026-01-30 00:00:00', NULL, 'en_cours');

--
-- Déclencheurs `Emprunt`
--
DELIMITER $$
CREATE TRIGGER `trg_check_retard` BEFORE UPDATE ON `Emprunt` FOR EACH ROW BEGIN
    IF NEW.statut = 'en_cours' AND NEW.date_retour_effective IS NULL 
       AND CURRENT_TIMESTAMP > NEW.date_retour_prevue THEN
        SET NEW.statut = 'en_retard';
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_set_date_retour` BEFORE INSERT ON `Emprunt` FOR EACH ROW BEGIN
    IF NEW.date_retour_prevue IS NULL THEN
        SET NEW.date_retour_prevue = DATE_ADD(NEW.date_emprunt, INTERVAL 15 DAY);
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `Evaluation`
--

CREATE TABLE `Evaluation` (
  `id_evaluation` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `type_ressource` enum('livre','film') NOT NULL,
  `id_ressource` int NOT NULL,
  `note` int DEFAULT NULL,
  `critique` text,
  `date_evaluation` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Evaluation`
--

INSERT INTO `Evaluation` (`id_evaluation`, `id_utilisateur`, `type_ressource`, `id_ressource`, `note`, `critique`, `date_evaluation`) VALUES
(18, 59, 'film', 38, 4, 'trop coolll', '2026-01-05 11:21:29'),
(19, 59, 'film', 16, 1, 'Ca pue sa mere', '2026-01-05 17:08:14'),
(20, 59, 'livre', 61, 5, 'trop biennnn', '2026-01-11 14:32:23'),
(182, 62, 'film', 60, 5, 'wow incroyable', '2026-01-11 15:28:40'),
(183, 62, 'film', 12, 2, 'ce fut un film tres emouvant', '2026-01-11 15:29:02'),
(184, 62, 'film', 59, 1, 'Un chef-d\'\'œuvre visuel qui repousse les limites du cinéma.', '2026-01-11 15:29:50'),
(185, 62, 'film', 32, 3, 'bof', '2026-01-11 15:30:07'),
(186, 63, 'film', 26, 3, 'pas ouf jai preferer l\'anime', '2026-01-11 15:30:51'),
(187, 63, 'film', 48, 4, 'cool wawwwwwww\r\nt pas menteuse toi', '2026-01-11 15:32:30'),
(188, 63, 'film', 13, 3, 'vraient le big boss', '2026-01-11 15:32:44'),
(189, 64, 'livre', 44, 4, 'j\'aime trop ce livre', '2026-01-11 15:33:27'),
(190, 64, 'livre', 24, 1, 'je lai acheter en croyant que sa parlerai de epstein', '2026-01-11 15:34:31'),
(191, 64, 'livre', 5, 1, 'mon last wish est de me faire rembourser', '2026-01-11 15:35:43'),
(192, 59, 'film', 66, 5, 'Digne sucesseur de pipi, du grand art', '2026-01-16 14:08:39');

--
-- Déclencheurs `Evaluation`
--
DELIMITER $$
CREATE TRIGGER `trg_check_note_insert` BEFORE INSERT ON `Evaluation` FOR EACH ROW BEGIN
    IF NEW.note < 1 OR NEW.note > 5 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La note doit être entre 1 et 5';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `Favoris`
--

CREATE TABLE `Favoris` (
  `id_utilisateur` int NOT NULL,
  `type_ressource` enum('livre','film') NOT NULL,
  `id_ressource` int NOT NULL,
  `date_ajout` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Favoris`
--

INSERT INTO `Favoris` (`id_utilisateur`, `type_ressource`, `id_ressource`, `date_ajout`) VALUES
(59, 'livre', 5, '2026-01-15 15:11:55'),
(59, 'film', 8, '2026-01-11 14:35:19'),
(62, 'film', 32, '2026-01-11 15:30:12'),
(68, 'film', 16, '2026-01-16 14:03:47');

-- --------------------------------------------------------

--
-- Structure de la table `Film`
--

CREATE TABLE `Film` (
  `id_film` int NOT NULL,
  `titre` varchar(255) NOT NULL,
  `synopsis` text,
  `infos_techniques` text,
  `annee_production` year DEFAULT NULL,
  `theme` varchar(100) DEFAULT NULL,
  `pays` varchar(100) DEFAULT NULL,
  `langue` varchar(50) DEFAULT NULL,
  `sous_titre` varchar(50) DEFAULT NULL,
  `couleur` tinyint(1) DEFAULT NULL,
  `image_affiche` varchar(500) DEFAULT NULL,
  `bande_annonce` varchar(500) DEFAULT NULL,
  `duree` int DEFAULT NULL,
  `age_requis` int DEFAULT NULL,
  `disponible` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Film`
--

INSERT INTO `Film` (`id_film`, `titre`, `synopsis`, `infos_techniques`, `annee_production`, `theme`, `pays`, `langue`, `sous_titre`, `couleur`, `image_affiche`, `bande_annonce`, `duree`, `age_requis`, `disponible`) VALUES
(1, 'Inception', 'Dom Cobb est un voleur spécialisé dans l’extraction de secrets enfouis dans le subconscient pendant les rêves. Une mission exceptionnelle lui est proposée : implanter une idée dans l’esprit d’un héritier industriel.', 'Scénario : Christopher Nolan | Photographie : Wally Pfister | Musique : Hans Zimmer | Production : Warner Bros., Legendary Pictures | Tournage : 35 mm / IMAX | Montage : Lee Smith', '2010', 'Rêves', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Inception.jpg', 'https://youtube.com/watch?v=YoHD9XEInc0', 148, 12, 1),
(2, 'Titanic', 'Lors du voyage inaugural du Titanic, une jeune aristocrate et un artiste sans fortune vivent une histoire d’amour tragique sur fond de catastrophe maritime.', 'Scénario : James Cameron | Photographie : Russell Carpenter | Musique : James Horner | Production : Paramount Pictures, 20th Century Fox | Tournage : 35 mm | Montage : Conrad Buff', '1997', 'Romance', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Titanic.jpg', 'https://www.youtube.com/watch?v=CHekzSiZjrY', 195, 10, 1),
(3, 'The Revenant', 'Au XIXe siècle, un trappeur est grièvement blessé lors d’une attaque d’ours et abandonné par son équipe. Il lutte pour survivre dans une nature hostile, animé par la vengeance.', 'Scénario : Mark L. Smith, A.G. Iñárritu | Photographie : Emmanuel Lubezki | Musique : Ryuichi Sakamoto, Alva Noto | Production : Regency Enterprises | Tournage : ARRI Alexa 65 | Montage : Stephen Mirrione', '2015', 'Survie', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Revenant.jpg', 'https://youtube.com/watch?v=LoebZZ8K5N0', 156, 16, 1),
(4, 'Get Out', 'Un jeune homme afro-américain rend visite à la famille de sa petite amie blanche. Ce qui commence comme un séjour banal se transforme peu à peu en cauchemar.', 'Scénario : Jordan Peele | Photographie : Toby Oliver | Musique : Michael Abels | Production : Blumhouse Productions | Tournage : Numérique | Montage : Geraldine Peroni', '2017', 'Horreur', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Get_Out.jpg', 'https://youtube.com/watch?v=DzfpyUB60YY', 104, 16, 1),
(5, 'The Hobbit', 'Bilbon Sacquet est entraîné malgré lui dans une quête visant à reprendre le royaume d’Erebor des griffes du dragon Smaug.', 'Scénario : Fran Walsh, Philippa Boyens | Photographie : Andrew Lesnie | Musique : Howard Shore | Production : New Line Cinema | Tournage : RED Epic | Montage : Jabez Olssen', '2012', 'Aventure', 'NZ', 'Anglais', 'Français', 1, 'covers/movies/The_Hobbit.jpg', 'https://youtube.com/watch?v=JTSoD4BBCJc', 169, 7, 1),
(6, 'Psycho', 'Le gérant d’un motel isolé cache une personnalité troublante. L’arrivée d’une jeune femme en fuite déclenche une spirale de violence.', 'Scénario : Joseph Stefano | Photographie : John L. Russell | Musique : Bernard Herrmann | Production : Shamley Productions | Tournage : 35 mm N&B | Montage : George Tomasini', '1960', 'Policier', 'USA', 'Anglais', 'Français', 0, 'covers/movies/Psycho.jpg', 'https://www.youtube.com/watch?v=Wz719b9QUqY', 109, 16, 1),
(7, 'Alien', 'L’équipage d’un vaisseau spatial capte un signal de détresse et découvre une forme de vie extraterrestre mortelle.', 'Scénario : Dan O’Bannon | Photographie : Derek Vanlint | Musique : Jerry Goldsmith | Production : Brandywine Productions | Tournage : 35 mm | Montage : Terry Rawlings', '1979', 'Horreur', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Alien.jpg', 'https://youtube.com/watch?v=LjLamj-b0I8', 117, 18, 1),
(8, 'Interstellar', 'Un groupe d’explorateurs voyage à travers un trou de ver afin de sauver l’humanité menacée par l’extinction.', 'Scénario : Jonathan Nolan, Christopher Nolan | Photographie : Hoyte van Hoytema | Musique : Hans Zimmer | Production : Paramount Pictures, Warner Bros. | Tournage : 35 mm / IMAX | Montage : Lee Smith', '2014', 'Science-Fiction', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Interstellar.jpg', 'https://youtube.com/watch?v=zSWdZVtXT7E', 169, 10, 1),
(9, 'The Godfather', 'Le patriarche d’une puissante famille mafieuse transmet son empire criminel à son fils, déclenchant une lutte sanglante pour le pouvoir.', 'Scénario : Mario Puzo, Francis F. Coppola | Photographie : Gordon Willis | Musique : Nino Rota | Production : Paramount Pictures | Tournage : 35 mm | Montage : William Reynolds', '1972', 'Crime', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Godfather.jpg', 'https://youtube.com/watch?v=sY1S34973zA', 175, 16, 1),
(10, 'The Dark Knight', 'Batman affronte un criminel anarchiste surnommé le Joker, qui menace de plonger Gotham City dans le chaos.', 'Scénario : Jonathan Nolan, Christopher Nolan | Photographie : Wally Pfister | Musique : Hans Zimmer, James Newton Howard | Production : Warner Bros. | Tournage : 35 mm / IMAX | Montage : Lee Smith', '2008', 'Action', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Dark_Knight.jpg', 'https://youtube.com/watch?v=EXeTwQWrcwY', 152, 12, 1),
(11, 'Schindler\'s List', 'Un industriel allemand sauve des centaines de Juifs pendant la Seconde Guerre mondiale en les employant dans ses usines, au risque de sa propre sécurité.', 'Scénario : Steven Zaillian | Photographie : Janusz Kamiński | Musique : John Williams | Production : Universal Pictures | Tournage : 35 mm N&B | Montage : Michael Kahn', '1993', 'Historique', 'USA', 'Anglais', 'Français', 0, 'covers/movies/Schindler.jpg', 'https://youtube.com/watch?v=gG22XNhtnoY', 195, 16, 1),
(12, 'Casablanca', 'Pendant la Seconde Guerre mondiale, à Casablanca, un homme doit choisir entre son amour passé et son engagement moral.', 'Scénario : Julius J. Epstein, Philip G. Epstein | Photographie : Arthur Edeson | Musique : Max Steiner | Production : Warner Bros. | Tournage : 35 mm N&B | Montage : Owen Marks', '1942', 'Romance', 'USA', 'Anglais', 'Français', 0, 'covers/movies/Casablanca.jpg', 'https://www.youtube.com/watch?v=BkL9l7qovsE', 102, 10, 1),
(13, 'The Matrix', 'Un hacker découvre que le monde dans lequel il vit est une simulation contrôlée par des machines, et rejoint une rébellion humaine.', 'Scénario : Wachowski | Photographie : Bill Pope | Musique : Don Davis | Production : Warner Bros. | Tournage : 35 mm | Montage : Zach Staenberg', '1999', 'Science-Fiction', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Matrix.jpg', 'https://youtube.com/watch?v=vKQi3bBA1y8', 136, 12, 1),
(14, 'Fight Club', 'Un homme désabusé fonde un club de combat clandestin qui dégénère en mouvement anarchiste incontrôlable.', 'Scénario : Jim Uhls | Photographie : Jeff Cronenweth | Musique : The Dust Brothers | Production : 20th Century Fox | Tournage : 35 mm | Montage : James Haygood', '1999', 'Drame', 'USA', 'Anglais', 'Français', 0, 'covers/movies/Fight_Club.jpg', 'https://youtube.com/watch?v=SUXWAEX2jlg', 139, 16, 1),
(15, 'The Shawshank Redemption', 'Condamné à tort pour meurtre, un banquier tisse une amitié durable en prison tout en préparant patiemment sa liberté.', 'Scénario : Frank Darabont | Photographie : Roger Deakins | Musique : Thomas Newman | Production : Castle Rock Entertainment | Tournage : 35 mm | Montage : Richard Francis-Bruce', '1994', 'Drame', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Shawshank_Redemption.jpg', 'https://youtube.com/watch?v=6hB3S9bIaco', 142, 12, 1),
(16, 'Back to the Future', 'Un adolescent voyage accidentellement dans le passé et doit réparer le cours du temps pour assurer son existence.', 'Scénario : Robert Zemeckis, Bob Gale | Photographie : Dean Cundey | Musique : Alan Silvestri | Production : Universal Pictures | Tournage : 35 mm | Montage : Arthur Schmidt', '1985', 'Aventure', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Back_to_the_Future.jpg', 'https://youtube.com/watch?v=qvsgGtivCgs', 116, 7, 1),
(17, 'Blade Runner', 'Dans un futur dystopique, un policier chargé de traquer des androïdes commence à remettre en question sa propre humanité.', 'Scénario : Hampton Fancher, David Peoples | Photographie : Jordan Cronenweth | Musique : Vangelis | Production : Warner Bros. | Tournage : 35 mm | Montage : Terry Rawlings', '1982', 'Science-Fiction', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Blade_Runner.jpg', 'https://youtube.com/watch?v=eogpIG53Cis', 117, 12, 1),
(18, 'The Silence of the Lambs', 'Un agent du FBI enquête sur une série de meurtres avec l’aide d’un psychiatre cannibale emprisonné.', 'Scénario : Ted Tally | Photographie : Tak Fujimoto | Musique : Howard Shore | Production : Orion Pictures | Tournage : 35 mm | Montage : Craig McKay', '1991', 'Thriller', 'USA', 'Anglais', 'Français', 0, 'covers/movies/The_Silence_of_the_Lambs.jpg', 'https://youtube.com/watch?v=W6Mm8Sbe__o', 118, 16, 1),
(19, 'Jaws', 'Une station balnéaire est terrorisée par un requin tueur, poussant le shérif à organiser une chasse dangereuse.', 'Scénario : Peter Benchley, Carl Gottlieb | Photographie : Bill Butler | Musique : John Williams | Production : Universal Pictures | Tournage : 35 mm | Montage : Verna Fields', '1975', 'Horreur', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Jaws.jpg', 'https://youtube.com/watch?v=U1fu_sA7XhE', 124, 12, 1),
(20, 'The Social Network', 'La création de Facebook et les conflits juridiques qui en découlent révèlent les tensions entre ambition, amitié et pouvoir.', 'Scénario : Aaron Sorkin | Photographie : Jeff Cronenweth | Musique : Trent Reznor, Atticus Ross | Production : Columbia Pictures | Tournage : RED | Montage : Kirk Baxter, Angus Wall', '2010', 'Drame', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Social_Network.jpg', 'https://youtube.com/watch?v=lB95KLmpLR4', 120, 12, 1),
(21, 'Gladiator', 'Un général romain trahi est réduit en esclavage avant de devenir gladiateur. Il cherche à venger sa famille et l’empereur qui l’a trahi.', 'Scénario : David Franzoni, John Logan | Photographie : John Mathieson | Musique : Hans Zimmer, Lisa Gerrard | Production : DreamWorks | Tournage : 35 mm | Montage : Pietro Scalia', '2000', 'Historique', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Gladiator.jpg', 'https://youtube.com/watch?v=owK1qxDselE', 155, 12, 1),
(22, 'Saving Private Ryan', 'Lors du débarquement en Normandie, un groupe de soldats reçoit pour mission de retrouver un parachutiste dont les frères sont morts au combat.', 'Scénario : Robert Rodat | Photographie : Janusz Kamiński | Musique : John Williams | Production : DreamWorks, Paramount | Tournage : 35 mm | Montage : Michael Kahn', '1998', 'Guerre', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Saving_Private_Ryan.jpg', 'https://www.youtube.com/watch?v=9CiW_DgxCnQ', 169, 16, 1),
(23, 'The Lion King', 'Un jeune lion destiné à devenir roi doit affronter la perte, la trahison et accepter son héritage.', 'Scénario : Irene Mecchi et al. | Photographie : Animation 2D | Musique : Hans Zimmer | Production : Walt Disney Pictures | Tournage : Animation | Montage : Ivan Bilancio', '1994', 'Animation', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Lion_King.jpg', 'https://youtube.com/watch?v=4sj1MT05lAA', 88, 0, 1),
(24, 'Toy Story', 'Des jouets prennent vie lorsqu’ils ne sont pas observés. L’arrivée d’un nouveau jouet menace l’équilibre du groupe.', 'Scénario : Joss Whedon et al. | Photographie : Animation 3D | Musique : Randy Newman | Production : Pixar | Tournage : Animation numérique | Montage : Robert Gordon', '1995', 'Animation', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Toy_Story.jpg', 'https://www.youtube.com/watch?v=v-PjgYDrg70', 81, 0, 1),
(25, 'Spirited Away', 'Une fillette s’égare dans un monde spirituel étrange et doit sauver ses parents transformés en porcs.', 'Scénario : Hayao Miyazaki | Photographie : Atsushi Okui | Musique : Joe Hisaishi | Production : Studio Ghibli | Tournage : Animation 2D | Montage : Takeshi Seyama', '2001', 'Animation', 'Japon', 'Japonais', 'Français', 1, 'covers/movies/Spirited_Away.jpg', 'https://youtube.com/watch?v=ByXuk9QqQkk', 125, 7, 1),
(26, 'Parasite', 'Une famille pauvre infiltre progressivement le foyer d’une famille riche, jusqu’à ce qu’un événement imprévu bouleverse l’équilibre.', 'Scénario : Bong Joon-ho, Han Jin-won | Photographie : Hong Kyung-pyo | Musique : Jung Jae-il | Production : Barunson E&A | Tournage : Numérique | Montage : Yang Jin-mo', '2019', 'Thriller', 'Corée', 'Coréen', 'Français', 1, 'covers/movies/Parasite.jpg', 'https://youtube.com/watch?v=5xH0HfJHsaY', 132, 16, 1),
(27, 'Oldboy', 'Un homme kidnappé et séquestré pendant des années est libéré sans explication et cherche à découvrir la vérité.', 'Scénario : Hwang Jo-yun, Lim Jun-hyung | Photographie : Chung Chung-hoon | Musique : Jo Yeong-wook | Production : Egg Films | Tournage : 35 mm | Montage : Kim Sang-bum', '2003', 'Thriller', 'Corée', 'Coréen', 'Français', 0, 'covers/movies/Oldboy.jpg', 'https://www.youtube.com/watch?v=tAaBkFChaRg', 120, 16, 1),
(28, 'Amélie', 'À Paris, une jeune serveuse décide d’améliorer la vie des autres tout en luttant contre sa propre solitude.', 'Scénario : Jeunet, Laurant | Photographie : Bruno Delbonnel | Musique : Yann Tiersen | Production : UGC | Tournage : Numérique | Montage : Hervé Schneid', '2001', 'Comédie', 'France', 'Français', 'Français', 1, 'covers/movies/Am_lie.jpg', 'https://www.youtube.com/watch?v=HUECWi5pX7o', 122, 7, 1),
(29, 'La Haine', 'Dans une banlieue parisienne, trois jeunes hommes font face à la violence sociale et policière après une bavure.', 'Scénario : Mathieu Kassovitz | Photographie : Pierre Aïm | Musique : Assassin | Production : StudioCanal | Tournage : 35 mm N&B | Montage : Mathieu Kassovitz', '1995', 'Drame', 'France', 'Français', 'Français', 0, 'covers/movies/La_Haine.jpg', 'https://www.youtube.com/watch?v=FKwcXt3JIaU', 98, 12, 1),
(30, 'Cinema Paradiso', 'Un réalisateur se remémore son enfance dans un village italien à travers son amour pour le cinéma.', 'Scénario : Giuseppe Tornatore | Photographie : Blasco Giurato | Musique : Ennio Morricone | Production : Cristaldi Film | Tournage : 35 mm | Montage : Mario Morra', '1988', 'Drame', 'Italie', 'Italien', 'Français', 0, 'covers/movies/Cinema_Paradiso.jpg', 'https://www.youtube.com/watch?v=JMyVSD6OvO8', 155, 7, 1),
(31, 'The Pianist', 'Un pianiste juif polonais tente de survivre à l’occupation nazie de Varsovie durant la Seconde Guerre mondiale.', 'Scénario : Ronald Harwood | Photographie : Paweł Edelman | Musique : Wojciech Kilar | Production : StudioCanal | Tournage : 35 mm | Montage : Hervé de Luze', '2002', 'Historique', 'Poland', 'Polonais', 'Français', 0, 'covers/movies/The_Pianist.jpg', 'https://www.youtube.com/watch?v=BFwGqLa_oAo', 150, 16, 1),
(32, 'Léon: The Professional', 'Un tueur à gages solitaire recueille une jeune fille après le meurtre de sa famille, développant une relation ambiguë.', 'Scénario : Luc Besson | Photographie : Thierry Arbogast | Musique : Éric Serra | Production : Gaumont | Tournage : 35 mm | Montage : Sylvie Landra', '1994', 'Action', 'France', 'Français', 'Français', 1, 'covers/movies/L_on__The_Professional.jpg', 'https://youtube.com/watch?v=DcsirofJrlM', 110, 16, 1),
(33, 'The Departed', 'Un policier infiltré et une taupe de la mafia s’affrontent dans une lutte psychologique à Boston.', 'Scénario : William Monahan | Photographie : Michael Ballhaus | Musique : Howard Shore | Production : Warner Bros. | Tournage : 35 mm | Montage : Thelma Schoonmaker', '2006', 'Policier', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Departed.jpg', 'https://youtube.com/watch?v=iojhqm0JTW4', 151, 16, 1),
(34, 'The Big Lebowski', 'Un homme nonchalant se retrouve mêlé à une affaire criminelle absurde à cause d’une confusion d’identité.', 'Scénario : Joel et Ethan Coen | Photographie : Roger Deakins | Musique : Carter Burwell | Production : Working Title | Tournage : 35 mm | Montage : Tricia Cooke', '1998', 'Comédie', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Big_Lebowski.jpg', 'https://youtube.com/watch?v=cd-go0oBF4Y', 117, 12, 1),
(35, 'No Country for Old Men', 'Un chasseur impitoyable traque des hommes liés à une transaction de drogue qui a mal tourné.', 'Scénario : Joel et Ethan Coen | Photographie : Roger Deakins | Musique : Carter Burwell | Production : Paramount Vantage | Tournage : 35 mm | Montage : Roderick Jaynes', '2007', 'Thriller', 'USA', 'Anglais', 'Français', 1, 'covers/movies/No_Country_for_Old_Men.jpg', 'https://youtube.com/watch?v=38A__WT3-o0', 122, 16, 1),
(36, 'Mad Max: Fury Road', 'Dans un désert post-apocalyptique, un homme et une rebelle tentent de fuir un tyran avec l’aide de guerrières.', 'Scénario : George Miller, Brendan McCarthy | Photographie : John Seale | Musique : Junkie XL | Production : Warner Bros. | Tournage : Numérique | Montage : Margaret Sixel', '2015', 'Action', 'Australia', 'Anglais', 'Français', 1, 'covers/movies/Mad_Max__Fury_Road.jpg', 'https://youtube.com/watch?v=hEJnMQG9ev8', 120, 12, 1),
(37, 'The Terminator', 'Un cyborg venu du futur est envoyé pour assassiner une jeune femme dont le fils jouera un rôle clé dans la résistance humaine.', 'Scénario : Cameron, Hurd | Photographie : Adam Greenberg | Musique : Brad Fiedel | Production : Orion Pictures | Tournage : 35 mm | Montage : Mark Goldblatt', '1984', 'Action', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Terminator.jpg', 'https://youtube.com/watch?v=k64P4l2Wmeg', 107, 12, 1),
(38, 'The Social Dilemma', 'Des experts du numérique dénoncent les mécanismes de manipulation et d’addiction des réseaux sociaux.', 'Scénario : Davis Coombe | Photographie : Jon Shenk | Musique : Mark Mothersbaugh | Production : Exposure Labs | Tournage : Numérique | Montage : Davis Coombe', '2020', 'Documentaire', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Social_Dilemma.jpg', 'https://youtube.com/watch?v=uaaC57tcci0', 94, 0, 1),
(39, 'Moonlight', 'Un jeune homme afro-américain grandit dans un quartier difficile tout en cherchant son identité.', 'Scénario : Barry Jenkins | Photographie : James Laxton | Musique : Nicholas Britell | Production : A24 | Tournage : Numérique | Montage : Joi McMillon', '2016', 'Drame', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Moonlight.jpg', 'https://www.youtube.com/watch?v=9NJj12tJzqc', 111, 12, 1),
(40, 'La La Land', 'Une actrice et un musicien tentent de concilier amour et ambitions artistiques à Los Angeles.', 'Scénario : Damien Chazelle | Photographie : Linus Sandgren | Musique : Justin Hurwitz | Production : Lionsgate | Tournage : 35 mm | Montage : Tom Cross', '2016', 'Comédie musicale', 'USA', 'Anglais', 'Français', 1, 'covers/movies/La_La_Land.jpg', 'https://youtube.com/watch?v=0pdqf4P9MB8', 128, 7, 1),
(41, 'Whiplash', 'Un jeune batteur de jazz est poussé à ses limites par un professeur aussi exigeant que tyrannique.', 'Scénario : Damien Chazelle | Photographie : Sharone Meir | Musique : Justin Hurwitz | Production : Blumhouse | Tournage : Numérique | Montage : Tom Cross', '2014', 'Drame', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Whiplash.jpg', 'https://youtube.com/watch?v=7d_jQycdQGo', 107, 12, 1),
(42, 'The Grand Budapest Hotel', 'Dans un hôtel luxueux d’Europe de l’Est, les aventures extravagantes d’un concierge et de son jeune protégé se transforment en fuite rocambolesque.', 'Scénario : Wes Anderson | Photographie : Robert Yeoman | Musique : Alexandre Desplat | Production : Fox Searchlight | Tournage : 35 mm | Montage : Barney Pilling', '2014', 'Comédie', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Grand_Budapest_Hotel.jpg', 'https://youtube.com/watch?v=1Fg5iWmQjwk', 100, 10, 1),
(43, 'Spartacus', 'Un esclave romain mène une révolte contre l’Empire, devenant un symbole de résistance.', 'Scénario : Dalton Trumbo | Photographie : Russell Metty | Musique : Alex North | Production : Universal | Tournage : 35 mm | Montage : Robert Lawrence', '1960', 'Historique', 'USA', 'Anglais', 'Français', 0, 'covers/movies/Spartacus.jpg', 'https://www.youtube.com/watch?v=HcIMY1Ah3aw', 197, 12, 1),
(44, 'Ben-Hur', 'Trahi et réduit en esclavage, un prince juif retrouve sa liberté et cherche justice dans la Rome antique.', 'Scénario : Karl Tunberg | Photographie : Robert L. Surtees | Musique : Miklós Rózsa | Production : MGM | Tournage : 65 mm | Montage : Ralph E. Winters', '1959', 'Historique', 'USA', 'Anglais', 'Français', 0, 'covers/movies/Ben-Hur.jpg', 'https://www.youtube.com/watch?v=NR1ZHKw09n8', 212, 12, 1),
(45, 'The Wizard of Oz', 'Une jeune fille est transportée dans un monde magique où elle doit affronter une sorcière pour rentrer chez elle.', 'Scénario : Noel Langley et al. | Photographie : Harold Rosson | Musique : Harold Arlen | Production : MGM | Tournage : Technicolor 35 mm | Montage : Blanche Sewell', '1939', 'Fantastique', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Wizard_of_Oz.jpg', 'https://youtube.com/watch?v=PSZxmZmBfnU', 102, 0, 1),
(46, 'Singin\' in the Rain', 'À Hollywood, une star du cinéma muet tente de s’adapter à l’arrivée du cinéma parlant.', 'Scénario : Comden & Green | Photographie : Harold Rosson | Musique : Nacio Herb Brown | Production : MGM | Tournage : Technicolor | Montage : Adrienne Fazan', '1952', 'Comédie musicale', 'USA', 'Anglais', 'Français', 1, 'covers/movies/Singin_in_the_Rain.jpg', 'https://youtube.com/watch?v=4KPTXpQehio', 103, NULL, 1),
(47, 'The Breakfast Club', 'Cinq lycéens aux personnalités opposées passent une journée de retenue et découvrent qu’ils partagent plus qu’ils ne le pensaient.', 'Scénario : John Hughes | Photographie : Thomas Del Ruth | Musique : Keith Forsey | Production : Universal | Tournage : 35 mm | Montage : Dede Allen', '1985', 'Adolescence', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Breakfast_Club.jpg', 'https://www.youtube.com/watch?v=BSXBvor47Zs', 97, 12, 1),
(48, 'Metropolis', 'Dans une cité futuriste dominée par les machines, la lutte des classes menace de provoquer une catastrophe.', 'Scénario : Thea von Harbou | Photographie : Karl Freund | Musique : Gottfried Huppertz | Production : UFA | Tournage : 35 mm N&B | Montage : Fritz Lang', '1927', 'Science-Fiction', 'Germany', 'Allemand', 'Français', 0, 'covers/movies/Metropolis.jpg', 'https://www.youtube.com/watch?v=gdtZv3XROnc', 153, 12, 1),
(49, 'A Separation', 'Un couple iranien se déchire après une séparation qui révèle tensions sociales et morales.', 'Scénario : Asghar Farhadi | Photographie : Mahmoud Kalari | Musique : — | Production : DreamLab Films | Tournage : Numérique | Montage : Hayedeh Safiyari', '2011', 'Drame', 'Iran', 'Persan', 'Français', 0, 'covers/movies/A_Separation.jpg', 'https://www.youtube.com/watch?v=58Onuy5USTc', 123, 12, 1),
(50, 'The Intouchables', 'La relation improbable entre un aristocrate tétraplégique et son aide-soignant venu des quartiers populaires transforme leurs vies.', 'Scénario : Nakache, Toledano | Photographie : Mathieu Vadepied | Musique : Ludovico Einaudi | Production : Gaumont | Tournage : Numérique | Montage : Dorian Rigal-Ansous', '2011', 'Comédie', 'France', 'Français', 'Français', 1, 'covers/movies/The_Intouchables.jpg', 'https://youtube.com/watch?v=34WIbmXkewU', 112, 10, 1),
(51, 'Rashomon', 'Lors d’un procès pour meurtre, le témoignage de plusieurs personnages révèle des versions contradictoires de la vérité.', 'Scénario : Kurosawa, Hashimoto | Photographie : Kazuo Miyagawa | Musique : Fumio Hayasaka | Production : Daiei Film | Tournage : 35 mm N&B | Montage : Akira Kurosawa', '1950', 'Drame', 'Japon', 'Japonais', 'Français', 0, 'covers/movies/Rashomon.jpg', 'https://www.youtube.com/watch?v=L2E_DfExUmU', 88, 12, 1),
(52, 'Seven Samurai', 'Des samouraïs sans maître sont engagés pour défendre un village paysan contre des bandits.', 'Scénario : Kurosawa, Hashimoto | Photographie : Asakazu Nakai | Musique : Fumio Hayasaka | Production : Toho | Tournage : 35 mm N&B | Montage : Akira Kurosawa', '1954', 'Aventure', 'Japon', 'Japonais', 'Français', 0, 'covers/movies/Seven_Samurai.jpg', 'https://www.youtube.com/watch?v=wJ1TOratCTo', 207, 12, 1),
(53, 'City of God', 'Dans une favela de Rio, deux garçons prennent des chemins opposés : l’un devient photographe, l’autre chef de gang.', 'Scénario : Bráulio Mantovani | Photographie : César Charlone | Musique : Antônio Pinto | Production : O2 Filmes | Tournage : 35 mm | Montage : Daniel Rezende', '2002', 'Drame', 'Brazil', 'Portugais', 'Français', 0, 'covers/movies/City_of_God.jpg', 'https://youtube.com/watch?v=ioUE_5wpg_E', 130, 16, 1),
(54, 'Pan\'s Labyrinth', 'Dans l’Espagne franquiste, une fillette découvre un monde fantastique parallèle aux horreurs de la guerre.', 'Scénario : Guillermo del Toro | Photographie : Guillermo Navarro | Musique : Javier Navarrete | Production : Estudios Picasso | Tournage : 35 mm | Montage : Bernat Vilaplana', '2006', 'Fantastique', 'Espagne', 'Espagnol', 'Français', 1, 'covers/movies/Pan.jpg', 'https://youtube.com/watch?v=Eof7k3LQ2kI', 118, 16, 1),
(55, 'The Lives of Others', 'Un agent de la Stasi surveille un couple d’artistes et se retrouve profondément transformé par cette mission.', 'Scénario : Florian Henckel von Donnersmarck | Photographie : Hagen Bogdanski | Musique : Gabriel Yared | Production : Wiedemann & Berg | Tournage : 35 mm | Montage : Patricia Rommel', '2006', 'Thriller', 'Germany', 'Allemand', 'Français', 0, 'covers/movies/The_Lives_of_Others.jpg', 'https://www.youtube.com/watch?v=n3_iLOp6IhM', 137, 12, 1),
(56, 'A Prophet', 'Un jeune homme d’origine modeste gravit les échelons du milieu carcéral et criminel français.', 'Scénario : Audiard, Bidegain | Photographie : Stéphane Fontaine | Musique : Alexandre Desplat | Production : Why Not | Tournage : 35 mm | Montage : Juliette Welfling', '2009', 'Drame', 'France', 'Français', 'Français', 0, 'covers/movies/A_Prophet.jpg', 'https://www.youtube.com/watch?v=l69ARbQt-Ko', 155, 16, 1),
(57, 'The Wizard', 'Documentaire explorant l’impact de la magie et de l’illusion sur la culture contemporaine.', 'Scénario : — | Photographie : Numérique | Musique : — | Production : Indépendante | Tournage : Numérique | Montage : —', '2019', 'Documentaire', 'USA', 'Anglais', 'Français', 1, 'covers/movies/The_Wizard.jpg', 'https://www.youtube.com/watch?v=b5W9t62t10I', 90, 0, 1),
(58, 'The Handmaiden', 'Une jeune femme devient la servante d’une riche héritière japonaise dans une machination aux multiples retournements.', 'Scénario : Park Chan-wook, Jeong Seo-kyeong | Photographie : Chung Chung-hoon | Musique : Jo Yeong-wook | Production : Moho Film | Tournage : Numérique | Montage : Kim Sang-bum', '2016', 'Thriller', 'Corée', 'Coréen', 'Français', 0, 'covers/movies/The_Handmaiden.jpg', 'https://www.youtube.com/watch?v=whldChqCsYk', 144, 16, 1),
(59, 'Hotel Rwanda', 'Pendant le génocide rwandais, un hôtelier sauve des centaines de réfugiés au péril de sa vie.', 'Scénario : Keir Pearson, Terry George | Photographie : Mirosław Baszak | Musique : Rupert Gregson-Williams | Production : Lions Gate Films | Tournage : 35 mm | Montage : Naomi Geraghty', '2004', 'Historique', 'UK', 'Anglais', 'Français', 0, 'covers/movies/Hotel_Rwanda.jpg', 'https://www.youtube.com/watch?v=2x8UzELvKlY', 121, 12, 1),
(60, 'Mulholland Drive', 'À Hollywood, une femme amnésique et une actrice en devenir plongent dans une enquête onirique et troublante.', 'Scénario : David Lynch | Photographie : Peter Deming | Musique : Angelo Badalamenti | Production : StudioCanal | Tournage : Numérique | Montage : Mary Sweeney', '2001', 'Mystère', 'USA', 'Anglais', 'Français', 0, 'covers/movies/Mulholland_Drive.jpg', 'https://www.youtube.com/watch?v=jbZJ487oJlY', 147, 16, 1),
(66, 'lamour fou', 'test', 'test', '2005', 'amour', 'Maroc', 'france', 'francais', 1, '/covers/movies/CACA.jpg', '', 50, 12, 1);

-- --------------------------------------------------------

--
-- Structure de la table `FilmActeur`
--

CREATE TABLE `FilmActeur` (
  `id_film` int NOT NULL,
  `id_acteur` int NOT NULL,
  `role_nom` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `FilmActeur`
--

INSERT INTO `FilmActeur` (`id_film`, `id_acteur`, `role_nom`) VALUES
(1, 1, 'Dom Cobb'),
(1, 3, 'Eames'),
(2, 1, 'Jack Dawson'),
(2, 2, 'Rose DeWitt'),
(3, 1, 'Hugh Glass'),
(4, 4, 'Chris Washington'),
(5, 9, 'Bilbo Baggins'),
(6, 19, 'Norman Bates'),
(7, 7, 'Ripley'),
(8, 11, 'Cooper'),
(9, 6, 'Vito Corleone'),
(10, 28, 'Bruce Wayne'),
(11, 5, 'Oskar Schindler'),
(12, 29, 'Ilsa Lund'),
(13, 18, 'Neo'),
(14, 59, 'Tyler Durden'),
(15, 15, 'Andy Dufresne'),
(16, 16, 'Marty McFly'),
(17, 28, 'Deckard'),
(18, 12, 'Hannibal Lecter'),
(19, 31, 'Brody'),
(20, 13, 'Mark Zuckerberg'),
(21, 38, 'Maximus'),
(22, 39, 'Captain Miller'),
(23, 49, 'Simba'),
(24, 50, 'Woody (voix)'),
(25, 57, 'Chihiro (voix)'),
(26, 52, 'Ki-taek'),
(27, 52, 'Oh Dae-su'),
(28, 42, 'Amélie'),
(29, 33, 'Saidou'),
(30, 46, 'Alfredo'),
(31, 32, 'Wladyslaw Szpilman'),
(32, 2, 'Mathilda (lead)'),
(33, 6, 'Billy Costigan'),
(34, 43, 'The Dude'),
(35, 11, 'Anton Chigurh'),
(36, 36, 'Furiosa'),
(37, 24, 'Kyle Reese'),
(38, 56, 'Expert'),
(39, 59, 'Chiron'),
(40, 49, 'Sebastian'),
(41, 54, 'Andrew Neiman'),
(42, 22, 'M. Gustave'),
(43, 21, 'Spartacus'),
(44, 44, 'Messala'),
(45, 45, 'Dorothy'),
(46, 46, NULL),
(47, 47, 'Bender'),
(48, 31, 'Rotwang'),
(49, 51, 'Nadia'),
(50, 48, 'Count Dracula (doc)'),
(51, 21, 'Tajomaru'),
(52, 31, 'Kikuchiyo'),
(53, 33, 'Rocket'),
(54, 60, 'Ofelia'),
(55, 40, 'Gerd Wiesler'),
(56, 43, 'Malarna'),
(57, 37, 'Docu Narrator'),
(58, 52, 'Sook-hee'),
(59, 38, 'Paul Rusesabagina'),
(60, 1, 'Betty Elms'),
(66, 64, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `FilmGenre`
--

CREATE TABLE `FilmGenre` (
  `id_film` int NOT NULL,
  `id_genre` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `FilmGenre`
--

INSERT INTO `FilmGenre` (`id_film`, `id_genre`) VALUES
(1, 1),
(1, 2),
(2, 3),
(2, 5),
(3, 1),
(3, 3),
(4, 7),
(5, 8),
(6, 6),
(7, 7),
(8, 1),
(9, 6),
(10, 2),
(11, 9),
(12, 5),
(13, 1),
(14, 3),
(15, 3),
(16, 8),
(17, 1),
(18, 12),
(19, 7),
(20, 3),
(21, 9),
(22, 9),
(23, 14),
(24, 14),
(25, 14),
(26, 12),
(27, 12),
(28, 11),
(29, 3),
(30, 3),
(31, 9),
(32, 2),
(33, 6),
(34, 11),
(35, 12),
(36, 2),
(37, 2),
(38, 15),
(39, 3),
(40, 11),
(41, 3),
(42, 11),
(43, 9),
(44, 9),
(45, 4),
(46, 11),
(47, 11),
(48, 1),
(49, 1),
(50, 15),
(51, 3),
(52, 8),
(53, 3),
(54, 4),
(55, 12),
(56, 3),
(57, 15),
(58, 12),
(59, 9),
(60, 13),
(66, 24);

-- --------------------------------------------------------

--
-- Structure de la table `FilmRealisateur`
--

CREATE TABLE `FilmRealisateur` (
  `id_film` int NOT NULL,
  `id_realisateur` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `FilmRealisateur`
--

INSERT INTO `FilmRealisateur` (`id_film`, `id_realisateur`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 9),
(8, 1),
(9, 8),
(10, 15),
(11, 8),
(12, 6),
(13, 9),
(14, 15),
(15, 16),
(16, 17),
(17, 7),
(18, 15),
(19, 6),
(20, 15),
(21, 5),
(22, 8),
(23, 5),
(24, 8),
(25, 12),
(26, 12),
(27, 13),
(28, 14),
(29, 14),
(30, 8),
(31, 3),
(32, 18),
(33, 15),
(34, 16),
(35, 15),
(36, 17),
(37, 19),
(38, 20),
(39, 15),
(40, 20),
(41, 15),
(42, 10),
(43, 5),
(44, 6),
(45, 6),
(46, 10),
(46, 13),
(47, 16),
(48, 9),
(49, 11),
(50, 1),
(51, 11),
(52, 11),
(53, 15),
(54, 13),
(55, 15),
(56, 14),
(57, 8),
(58, 13),
(59, 5),
(60, 1),
(66, 26);

-- --------------------------------------------------------

--
-- Structure de la table `Genre`
--

CREATE TABLE `Genre` (
  `id_genre` int NOT NULL,
  `nom_genre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Genre`
--

INSERT INTO `Genre` (`id_genre`, `nom_genre`) VALUES
(2, 'Action'),
(14, 'Animation'),
(8, 'Aventure'),
(10, 'Biographie'),
(11, 'Comédie'),
(19, 'Conte'),
(15, 'Documentaire'),
(3, 'Drame'),
(4, 'Fantastique'),
(9, 'Historique'),
(7, 'Horreur'),
(20, 'Jeunesse'),
(24, 'liquide'),
(13, 'Mystère'),
(17, 'Nouvelles'),
(18, 'Philosophie'),
(16, 'Poésie'),
(6, 'Policier'),
(23, 'reel'),
(5, 'Romance'),
(1, 'Science-Fiction'),
(21, 'suspens'),
(22, 'théâtral'),
(12, 'Thriller');

-- --------------------------------------------------------

--
-- Structure de la table `ListeAVoir`
--

CREATE TABLE `ListeAVoir` (
  `id_utilisateur` int NOT NULL,
  `id_film` int NOT NULL,
  `date_ajout` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `ListeAVoir`
--

INSERT INTO `ListeAVoir` (`id_utilisateur`, `id_film`, `date_ajout`) VALUES
(59, 8, '2026-01-11 14:35:15');

-- --------------------------------------------------------

--
-- Structure de la table `Livre`
--

CREATE TABLE `Livre` (
  `id_livre` int NOT NULL,
  `titre` varchar(255) NOT NULL,
  `editeur` varchar(255) DEFAULT NULL,
  `annee_publication` int DEFAULT NULL,
  `prix` decimal(10,2) DEFAULT NULL,
  `nb_pages` int DEFAULT NULL,
  `image_couverture` varchar(500) DEFAULT NULL,
  `theme` varchar(100) DEFAULT NULL,
  `pays` varchar(100) DEFAULT NULL,
  `langue` varchar(50) DEFAULT NULL,
  `sous_titre` varchar(50) DEFAULT NULL,
  `disponible` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Livre`
--

INSERT INTO `Livre` (`id_livre`, `titre`, `editeur`, `annee_publication`, `prix`, `nb_pages`, `image_couverture`, `theme`, `pays`, `langue`, `sous_titre`, `disponible`) VALUES
(1, 'Harry Potter and the Philosopher\'s Stone', 'Bloomsbury', 1997, 18.90, 223, 'covers/books/Harry_Potter_and_the_Philosopher.jpg', 'Magie', 'UK', 'Anglais', NULL, 1),
(2, 'The Lord of the Rings', 'Allen & Unwin', 1954, 29.90, 1178, 'covers/books/The_Lord_of_the_Rings.jpg', 'Quête', 'UK', 'Anglais', NULL, 1),
(3, 'L\'étranger', 'Gallimard', 1942, 9.50, 123, 'covers/books/L.jpg', 'Existentialisme', 'France', 'Français', NULL, 1),
(4, 'The Old Man and the Sea', 'Charles Scribner\'s Sons', 1952, 12.00, 127, 'covers/books/The_Old_Man_and_the_Sea.jpg', 'Mer', 'USA', 'Anglais', NULL, 1),
(5, 'The Last Wish', 'SuperNowa', 1993, 14.00, 288, 'covers/books/The_Last_Wish.jpg', 'Fantastique', 'Pologne', 'Polonais', NULL, 1),
(6, 'Beloved', 'Knopf', 1987, 16.00, 324, 'covers/books/Beloved.jpg', 'Histoire', 'USA', 'Anglais', NULL, 1),
(7, '1984', 'Secker & Warburg', 1949, 8.99, 328, 'covers/books/1984.jpg', 'Dystopie', 'UK', 'Anglais', NULL, 1),
(8, 'Pride and Prejudice', 'T. Egerton', 1813, 7.50, 279, 'covers/books/Pride_and_Prejudice.jpg', 'Romance', 'UK', 'Anglais', NULL, 1),
(9, 'Great Expectations', 'Chapman & Hall', 1861, 10.00, 505, 'covers/books/Great_Expectations.jpg', 'Drame', 'UK', 'Anglais', NULL, 1),
(10, 'One Hundred Years of Solitude', 'Harper & Row', 1967, 13.00, 417, 'covers/books/One_Hundred_Years_of_Solitude.jpg', 'Magie réaliste', 'Colombie', 'Espagnol', NULL, 1),
(11, 'The Handmaid\'s Tale', 'McClelland & Stewart', 1985, 11.50, 311, 'covers/books/The_Handmaid.jpg', 'Dystopie', 'Canada', 'Anglais', NULL, 1),
(12, 'The Shining', 'Doubleday', 1977, 9.99, 659, 'covers/books/The_Shining.jpg', 'Horreur', 'USA', 'Anglais', NULL, 1),
(13, 'Murder on the Orient Express', 'Collins', 1934, 8.00, 256, 'covers/books/Murder_on_the_Orient_Express.jpg', 'Policier', 'UK', 'Anglais', NULL, 1),
(14, 'The Great Gatsby', 'Scribner', 1925, 10.00, 180, 'covers/books/The_Great_Gatsby.jpg', 'Drame', 'USA', 'Anglais', NULL, 1),
(15, 'Crime and Punishment', 'The Russian Messenger', 1866, 12.50, 671, 'covers/books/Crime_and_Punishment.jpg', 'Philosophie', 'Russie', 'Russe', NULL, 1),
(16, 'War and Peace', 'The Russian Messenger', 1869, 19.90, 1225, 'covers/books/War_and_Peace.jpg', 'Historique', 'Russie', 'Russe', NULL, 1),
(17, 'The Metamorphosis', 'Kurt Wolff', 1915, 6.00, 201, 'covers/books/The_Metamorphosis.jpg', 'Fantastique', 'Autriche', 'Allemand', NULL, 1),
(18, 'In Search of Lost Time', 'Grasset', 1913, 20.00, 4215, 'covers/books/In_Search_of_Lost_Time.jpg', 'Mémoire', 'France', 'Français', NULL, 1),
(19, 'The Lion, the Witch and the Wardrobe', 'Geoffrey Bles', 1950, 8.50, 208, 'covers/books/The_Lion__the_Witch_and_the_Wardrobe.jpg', 'Conte', 'UK', 'Anglais', NULL, 1),
(20, 'American Gods', 'William Morrow', 2001, 14.00, 465, 'covers/books/American_Gods.jpg', 'Fantastique', 'USA', 'Anglais', NULL, 1),
(21, 'Fahrenheit 451', 'Ballantine Books', 1953, 9.00, 158, 'covers/books/Fahrenheit_451.jpg', 'Science-Fiction', 'USA', 'Anglais', NULL, 1),
(22, 'The Catcher in the Rye', 'Little, Brown and Company', 1951, 8.50, 214, 'covers/books/The_Catcher_in_the_Rye.jpg', 'Adolescence', 'USA', 'Anglais', NULL, 1),
(23, 'Lord of the Flies', 'Faber and Faber', 1954, 9.00, 224, 'covers/books/Lord_of_the_Flies.jpg', 'Allégorie', 'UK', 'Anglais', NULL, 1),
(24, 'Frankenstein', 'Lackington', 1818, 6.50, 280, 'covers/books/Frankenstein.jpg', 'Horreur', 'UK', 'Anglais', NULL, 1),
(25, 'Mrs Dalloway', 'Hogarth Press', 1925, 9.50, 194, 'covers/books/Mrs_Dalloway.jpg', 'Psychologie', 'UK', 'Anglais', NULL, 1),
(26, 'Lolita', 'Olympia Press', 1955, 10.00, 336, 'covers/books/Lolita.jpg', 'Controversé', 'France', 'Anglais', NULL, 1),
(27, 'Never Let Me Go', 'Faber and Faber', 2005, 11.50, 288, 'covers/books/Never_Let_Me_Go.jpg', 'Science-Fiction', 'UK', 'Anglais', NULL, 1),
(28, 'The Name of the Rose', 'Bompiani', 1980, 13.00, 512, 'covers/books/The_Name_of_the_Rose.jpg', 'Mystère', 'Italie', 'Italien', NULL, 1),
(29, 'Brave New World', 'Chatto & Windus', 1932, 9.00, 311, 'covers/books/Brave_New_World.jpg', 'Dystopie', 'UK', 'Anglais', NULL, 1),
(30, 'Journey to the Centre of the Earth', 'Pierre-Jules Hetzel', 1864, 7.00, 183, 'covers/books/Journey_to_the_Centre_of_the_Earth.jpg', 'Aventure', 'France', 'Français', NULL, 1),
(31, 'Heart of Darkness', 'Blackwood\'s Magazine', 1899, 8.50, 152, 'covers/books/Heart_of_Darkness.jpg', 'Aventure', 'UK', 'Anglais', NULL, 1),
(32, 'Trainspotting', 'Secker & Warburg', 1993, 9.50, 288, 'covers/books/Trainspotting.jpg', 'Drame', 'UK', 'Anglais', NULL, 1),
(33, 'Don Quixote', 'Francisco de Robles', 1605, 12.00, 863, 'covers/books/Don_Quixote.jpg', 'Conte', 'Espagne', 'Espagnol', NULL, 1),
(34, 'The Bell Jar', 'Reynal & Hitchcock', 1963, 9.00, 288, 'covers/books/The_Bell_Jar.jpg', 'Roman', 'USA', 'Anglais', NULL, 1),
(35, 'Robinson Crusoe', 'W. Taylor', 1719, 7.00, 320, 'covers/books/Robinson_Crusoe.jpg', 'Aventure', 'UK', 'Anglais', NULL, 1),
(36, 'Of Mice and Men', 'Covici Friede', 1937, 6.00, 107, 'covers/books/Of_Mice_and_Men.jpg', 'Drame', 'USA', 'Anglais', NULL, 1),
(39, 'The Grapes of Wrath', 'Viking Press', 1939, 10.00, 464, 'covers/books/The_Grapes_of_Wrath.jpg', 'Historique', 'USA', 'Anglais', NULL, 1),
(40, 'The Road', 'Alfred A. Knopf', 2006, 12.00, 287, 'covers/books/The_Road.jpg', 'Post-apocalyptique', 'USA', 'Anglais', NULL, 1),
(41, 'Siddhartha', 'Harper & Row', 1922, 7.50, 152, 'covers/books/Siddhartha.jpg', 'Philosophie', 'Allemagne', 'Allemand', NULL, 1),
(42, 'Midnight\'s Children', 'Jonathan Cape', 1981, 13.00, 536, 'covers/books/Midnight_.jpg', 'Historique', 'Inde', 'Anglais', NULL, 1),
(43, 'The Kite Runner', 'Riverhead Books', 2003, 11.00, 371, 'covers/books/The_Kite_Runner.jpg', 'Drame', 'Afghanistan', 'Anglais', NULL, 1),
(44, 'A Clockwork Orange', 'Secker & Warburg', 1962, 9.50, 192, 'covers/books/A_Clockwork_Orange.jpg', 'Dystopie', 'UK', 'Anglais', NULL, 1),
(46, 'Blindness', 'Alfaguara', 1995, 10.00, 352, 'covers/books/Blindness.jpg', 'Apocalyptique', 'Portugal', 'Portugais', NULL, 1),
(47, 'The Odyssey', 'Ancient', -800, 15.00, 541, 'covers/books/The_Odyssey.jpg', 'Épopée', 'Grèce', 'Grec', NULL, 1),
(48, 'The Iliad', 'Ancient', -760, 15.00, 704, 'covers/books/The_Iliad.jpg', 'Épopée', 'Grèce', 'Grec', NULL, 1),
(49, 'Norwegian Wood', 'Kodansha', 1987, 11.00, 296, 'covers/books/Norwegian_Wood.jpg', 'Romance', 'Japon', 'Japonais', NULL, 1),
(50, 'The Brief Wondrous Life of Oscar Wao', 'Riverhead Books', 2007, 12.50, 339, 'covers/books/The_Brief_Wondrous_Life_of_Oscar_Wao.jpg', 'Historique', 'USA', 'Anglais', NULL, 1),
(51, 'White Teeth', 'Vintage', 2000, 11.00, 448, 'covers/books/White_Teeth.jpg', 'Comédie sociale', 'UK', 'Anglais', NULL, 1),
(52, 'The Master and Margarita', 'YMCA Press', 1967, 13.50, 384, 'covers/books/The_Master_and_Margarita.jpg', 'Fantastique', 'Russie', 'Russe', NULL, 1),
(53, 'The Hand of Fatima', 'HarperCollins', 1997, 10.00, 320, '/covers/books/The_Hand_of_Fatima.jpg', 'Historique', 'UK', 'Anglais', '', 1),
(54, 'Bel Canto', 'HarperCollins', 2001, 11.00, 318, 'covers/books/Bel_Canto.jpg', 'Drame', 'USA', 'Anglais', NULL, 1),
(55, 'The Name of the Rose (EN)', 'Harcourt', 1983, 13.00, 512, 'covers/books/The_Name_of_the_Rose.jpg', 'Mystère', 'Italie', 'Anglais', NULL, 1),
(56, 'The Wind-Up Bird Chronicle', 'Shinchosha', 1994, 12.00, 607, 'covers/books/The_Wind-Up_Bird_Chronicle.jpg', 'Fantastique', 'Japon', 'Japonais', NULL, 1),
(57, 'The Trial', 'Die Schmiede', 1925, 9.00, 255, 'covers/books/The_Trial.jpg', 'Absurd', 'Autriche', 'Allemand', NULL, 1),
(59, 'The Poisonwood Bible', 'HarperCollins', 1998, 11.50, 546, 'covers/books/The_Poisonwood_Bible.jpg', 'Historique', 'USA', 'Anglais', NULL, 1),
(60, 'A Tale of Two Cities', 'Chapman & Hall', 1859, 9.00, 489, 'covers/books/A_Tale_of_Two_Cities.jpg', 'Historique', 'UK', 'Anglais', NULL, 1);

-- --------------------------------------------------------

--
-- Structure de la table `LivreAuteur`
--

CREATE TABLE `LivreAuteur` (
  `id_livre` int NOT NULL,
  `id_auteur` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `LivreAuteur`
--

INSERT INTO `LivreAuteur` (`id_livre`, `id_auteur`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 7),
(8, 8),
(9, 9),
(10, 10),
(11, 11),
(12, 12),
(13, 13),
(14, 14),
(15, 15),
(16, 16),
(17, 17),
(18, 18),
(19, 19),
(20, 20),
(21, 21),
(22, 22),
(23, 23),
(24, 24),
(25, 25),
(26, 26),
(27, 27),
(28, 29),
(29, 30),
(30, 31),
(31, 32),
(32, 33),
(33, 34),
(34, 35),
(35, 36),
(36, 37),
(39, 39),
(40, 40),
(41, 41),
(42, 43),
(43, 44),
(44, 30),
(46, 56),
(47, 57),
(48, 57),
(49, 52),
(50, 50),
(51, 43),
(52, 52),
(53, 44),
(54, 49),
(55, 29),
(56, 52),
(57, 17),
(59, 56),
(60, 14);

-- --------------------------------------------------------

--
-- Structure de la table `LivreGenre`
--

CREATE TABLE `LivreGenre` (
  `id_livre` int NOT NULL,
  `id_genre` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `LivreGenre`
--

INSERT INTO `LivreGenre` (`id_livre`, `id_genre`) VALUES
(7, 1),
(11, 1),
(21, 1),
(27, 1),
(29, 1),
(40, 1),
(44, 1),
(3, 3),
(6, 3),
(9, 3),
(14, 3),
(18, 3),
(22, 3),
(23, 3),
(25, 3),
(26, 3),
(32, 3),
(34, 3),
(36, 3),
(43, 3),
(54, 3),
(1, 4),
(2, 4),
(5, 4),
(10, 4),
(17, 4),
(20, 4),
(52, 4),
(56, 4),
(8, 5),
(49, 5),
(13, 6),
(12, 7),
(24, 7),
(1, 8),
(2, 8),
(4, 8),
(30, 8),
(31, 8),
(35, 8),
(16, 9),
(39, 9),
(42, 9),
(50, 9),
(53, 9),
(59, 9),
(60, 9),
(51, 11),
(28, 13),
(55, 13),
(57, 13),
(46, 15),
(15, 18),
(41, 18),
(19, 19),
(33, 19),
(47, 19),
(48, 19);

-- --------------------------------------------------------

--
-- Structure de la table `Realisateur`
--

CREATE TABLE `Realisateur` (
  `id_realisateur` int NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Realisateur`
--

INSERT INTO `Realisateur` (`id_realisateur`, `nom`, `prenom`) VALUES
(12, 'Bong', 'Joon-ho'),
(2, 'Cameron', 'James'),
(16, 'Coen', 'Joel'),
(15, 'Fincher', 'David'),
(18, 'Gillian', 'Test2'),
(19, 'Gonzalez', 'Test3'),
(17, 'Goria', 'Test'),
(26, 'halim', 'reda'),
(25, 'halim', 'ryad'),
(6, 'Hitchcock', 'Alfred'),
(3, 'Iñárritu', 'Alejandro'),
(5, 'Jackson', 'Peter'),
(14, 'Jean', 'Luc'),
(11, 'Ku', 'Toshiro'),
(9, 'Kubrick', 'Stanley'),
(22, 'Leone', 'Sergio'),
(23, 'Lynch', 'David'),
(1, 'Nolan', 'Christopher'),
(13, 'Park', 'Chan-wook'),
(4, 'Peele', 'Jordan'),
(7, 'Scott', 'Ridley'),
(8, 'Spielberg', 'Steven'),
(20, 'Tarantino', 'Quentin'),
(24, 'test', 'test'),
(10, 'Wes', 'Anderson');

-- --------------------------------------------------------

--
-- Structure de la table `Utilisateur`
--

CREATE TABLE `Utilisateur` (
  `id_utilisateur` int NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('utilisateur','bibliothecaire','admin') DEFAULT 'utilisateur',
  `date_inscription` datetime DEFAULT CURRENT_TIMESTAMP,
  `banni` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Utilisateur`
--

INSERT INTO `Utilisateur` (`id_utilisateur`, `nom`, `prenom`, `email`, `mot_de_passe`, `role`, `date_inscription`, `banni`) VALUES
(59, 'halim', 'reda', 'reda@gmail.com', '$2y$10$myVvsZPRCo20jxulq7TXU.xIwPDSB22JZ4NnJQvdhHDqIFOwIaGW6', 'admin', '2026-01-05 11:19:17', 0),
(60, 'payan', 'tom', 'tom@gmail.com', '$2y$10$dokqdvUNYbTGzeKEpVcP5OFZbdjrXFdFekzPNGDi5sLJmRUJ8mZVO', 'utilisateur', '2026-01-06 08:40:30', 1),
(62, 'user', 'user', 'user1@gmail.com', '$2y$10$v2D1SifEoaib5e1hoaA9eOHejaNu05RmuRbhrqavngtrTRH1OOjBi', 'utilisateur', '2026-01-11 15:28:17', 0),
(63, 'user2', 'user2', 'user2@gmail.com', '$2y$10$Xaju7xh57WIRCZTMd1J/t./ih/Fbjn4YdnjoKCe9J1nIfmNRpV81u', 'utilisateur', '2026-01-11 15:30:29', 0),
(64, 'user3', 'user3', 'user3@gmail.com', '$2y$10$QkfjHw25Y/klWzbrFg3V7uqoVjpsHYE7/IhsAWU/m3kli4J2Km3EK', 'utilisateur', '2026-01-11 15:32:59', 0),
(65, 'nguyen', 'Thanh-Phuong', 'nguyen@gmail.com', '$2y$10$nuTjuOqedr09167N1Y8VPey0mL4Y8aBXl2C8iMFyA8qrUETI.4PYq', 'admin', '2026-01-11 15:37:48', 0),
(66, 'userB', 'userB', 'userB@gmail.com', '$2y$10$wJAw0AQGQUlxTqAdvIWKvexh244IgVY43cB.sSTdNPqCq1maFHX12', 'bibliothecaire', '2026-01-11 15:39:08', 0),
(67, 'saunier', 'enora', 'enora@gmail.com', '$2y$10$XnPnbhmy64uZmrZ9iSa/q./XwrgkzP.ja9yoYwwxiiLu07di1VXzC', 'bibliothecaire', '2026-01-15 08:02:46', 0),
(68, 'test', 'test', 'test@gmail.com', '$2y$10$pytw.RQnQndsZdx48znOru3YEKURKV.VamkkhsKT3ZRy6pi22ShtK', 'utilisateur', '2026-01-16 13:24:09', 0);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Acteur`
--
ALTER TABLE `Acteur`
  ADD PRIMARY KEY (`id_acteur`),
  ADD UNIQUE KEY `nom` (`nom`,`prenom`);

--
-- Index pour la table `Auteur`
--
ALTER TABLE `Auteur`
  ADD PRIMARY KEY (`id_auteur`),
  ADD UNIQUE KEY `nom` (`nom`,`prenom`),
  ADD KEY `idx_auteur_nom` (`nom`);

--
-- Index pour la table `Emprunt`
--
ALTER TABLE `Emprunt`
  ADD PRIMARY KEY (`id_emprunt`),
  ADD KEY `idx_emprunt_utilisateur` (`id_utilisateur`),
  ADD KEY `idx_emprunt_livre` (`id_livre`),
  ADD KEY `idx_emprunt_statut` (`statut`);

--
-- Index pour la table `Evaluation`
--
ALTER TABLE `Evaluation`
  ADD PRIMARY KEY (`id_evaluation`),
  ADD UNIQUE KEY `id_utilisateur` (`id_utilisateur`,`type_ressource`,`id_ressource`),
  ADD KEY `idx_eval_utilisateur` (`id_utilisateur`),
  ADD KEY `idx_eval_ressource` (`id_ressource`),
  ADD KEY `idx_eval_date` (`date_evaluation`);

--
-- Index pour la table `Favoris`
--
ALTER TABLE `Favoris`
  ADD PRIMARY KEY (`id_utilisateur`,`type_ressource`,`id_ressource`);

--
-- Index pour la table `Film`
--
ALTER TABLE `Film`
  ADD PRIMARY KEY (`id_film`),
  ADD KEY `idx_film_titre` (`titre`),
  ADD KEY `idx_film_annee` (`annee_production`);

--
-- Index pour la table `FilmActeur`
--
ALTER TABLE `FilmActeur`
  ADD PRIMARY KEY (`id_film`,`id_acteur`),
  ADD KEY `idx_filmacteur_film` (`id_film`),
  ADD KEY `idx_filmacteur_acteur` (`id_acteur`);

--
-- Index pour la table `FilmGenre`
--
ALTER TABLE `FilmGenre`
  ADD PRIMARY KEY (`id_film`,`id_genre`),
  ADD KEY `idx_filmgenre_id_film` (`id_film`),
  ADD KEY `idx_filmgenre_id_genre` (`id_genre`);

--
-- Index pour la table `FilmRealisateur`
--
ALTER TABLE `FilmRealisateur`
  ADD PRIMARY KEY (`id_film`,`id_realisateur`),
  ADD KEY `idx_film_realisateur` (`id_film`),
  ADD KEY `idx_realisateur_film` (`id_realisateur`);

--
-- Index pour la table `Genre`
--
ALTER TABLE `Genre`
  ADD PRIMARY KEY (`id_genre`),
  ADD UNIQUE KEY `nom_genre` (`nom_genre`);

--
-- Index pour la table `ListeAVoir`
--
ALTER TABLE `ListeAVoir`
  ADD PRIMARY KEY (`id_utilisateur`,`id_film`),
  ADD KEY `id_film` (`id_film`);

--
-- Index pour la table `Livre`
--
ALTER TABLE `Livre`
  ADD PRIMARY KEY (`id_livre`),
  ADD KEY `idx_livre_titre` (`titre`),
  ADD KEY `idx_livre_annee` (`annee_publication`);

--
-- Index pour la table `LivreAuteur`
--
ALTER TABLE `LivreAuteur`
  ADD PRIMARY KEY (`id_livre`,`id_auteur`),
  ADD KEY `idx_livre_auteur` (`id_livre`),
  ADD KEY `idx_auteur_livre` (`id_auteur`);

--
-- Index pour la table `LivreGenre`
--
ALTER TABLE `LivreGenre`
  ADD PRIMARY KEY (`id_livre`,`id_genre`),
  ADD KEY `idx_livregenre_id_genre` (`id_genre`);

--
-- Index pour la table `Realisateur`
--
ALTER TABLE `Realisateur`
  ADD PRIMARY KEY (`id_realisateur`),
  ADD UNIQUE KEY `nom` (`nom`,`prenom`);

--
-- Index pour la table `Utilisateur`
--
ALTER TABLE `Utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Acteur`
--
ALTER TABLE `Acteur`
  MODIFY `id_acteur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT pour la table `Auteur`
--
ALTER TABLE `Auteur`
  MODIFY `id_auteur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT pour la table `Emprunt`
--
ALTER TABLE `Emprunt`
  MODIFY `id_emprunt` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `Evaluation`
--
ALTER TABLE `Evaluation`
  MODIFY `id_evaluation` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=193;

--
-- AUTO_INCREMENT pour la table `Film`
--
ALTER TABLE `Film`
  MODIFY `id_film` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT pour la table `Genre`
--
ALTER TABLE `Genre`
  MODIFY `id_genre` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT pour la table `Livre`
--
ALTER TABLE `Livre`
  MODIFY `id_livre` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT pour la table `Realisateur`
--
ALTER TABLE `Realisateur`
  MODIFY `id_realisateur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT pour la table `Utilisateur`
--
ALTER TABLE `Utilisateur`
  MODIFY `id_utilisateur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `Emprunt`
--
ALTER TABLE `Emprunt`
  ADD CONSTRAINT `emprunt_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE,
  ADD CONSTRAINT `emprunt_ibfk_2` FOREIGN KEY (`id_livre`) REFERENCES `Livre` (`id_livre`) ON DELETE CASCADE;

--
-- Contraintes pour la table `Evaluation`
--
ALTER TABLE `Evaluation`
  ADD CONSTRAINT `evaluation_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `Favoris`
--
ALTER TABLE `Favoris`
  ADD CONSTRAINT `favoris_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `FilmActeur`
--
ALTER TABLE `FilmActeur`
  ADD CONSTRAINT `filmacteur_ibfk_1` FOREIGN KEY (`id_film`) REFERENCES `Film` (`id_film`) ON DELETE CASCADE,
  ADD CONSTRAINT `filmacteur_ibfk_2` FOREIGN KEY (`id_acteur`) REFERENCES `Acteur` (`id_acteur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `FilmGenre`
--
ALTER TABLE `FilmGenre`
  ADD CONSTRAINT `filmgenre_ibfk_1` FOREIGN KEY (`id_film`) REFERENCES `Film` (`id_film`) ON DELETE CASCADE,
  ADD CONSTRAINT `filmgenre_ibfk_2` FOREIGN KEY (`id_genre`) REFERENCES `Genre` (`id_genre`) ON DELETE CASCADE;

--
-- Contraintes pour la table `FilmRealisateur`
--
ALTER TABLE `FilmRealisateur`
  ADD CONSTRAINT `filmrealisateur_ibfk_1` FOREIGN KEY (`id_film`) REFERENCES `Film` (`id_film`) ON DELETE CASCADE,
  ADD CONSTRAINT `filmrealisateur_ibfk_2` FOREIGN KEY (`id_realisateur`) REFERENCES `Realisateur` (`id_realisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `ListeAVoir`
--
ALTER TABLE `ListeAVoir`
  ADD CONSTRAINT `listeavoir_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE,
  ADD CONSTRAINT `listeavoir_ibfk_2` FOREIGN KEY (`id_film`) REFERENCES `Film` (`id_film`) ON DELETE CASCADE;

--
-- Contraintes pour la table `LivreAuteur`
--
ALTER TABLE `LivreAuteur`
  ADD CONSTRAINT `livreauteur_ibfk_1` FOREIGN KEY (`id_livre`) REFERENCES `Livre` (`id_livre`) ON DELETE CASCADE,
  ADD CONSTRAINT `livreauteur_ibfk_2` FOREIGN KEY (`id_auteur`) REFERENCES `Auteur` (`id_auteur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `LivreGenre`
--
ALTER TABLE `LivreGenre`
  ADD CONSTRAINT `livregenre_ibfk_1` FOREIGN KEY (`id_livre`) REFERENCES `Livre` (`id_livre`) ON DELETE CASCADE,
  ADD CONSTRAINT `livregenre_ibfk_2` FOREIGN KEY (`id_genre`) REFERENCES `Genre` (`id_genre`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
