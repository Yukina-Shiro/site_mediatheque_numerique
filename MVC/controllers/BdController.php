<?php
require_once __DIR__ . '/../core/auth.php';

class BdController
{
    public function index()
    {
        Auth::role(['admin', 'bibliothecaire']);
        require __DIR__ . '/../models/Bd.php';
        
        $bdModel = new Bd();
        
        // ✅ Définir $type AVANT de charger la vue
        $type = $_GET['type'] ?? 'livres'; // 'livres' ou 'films'
        $search = $_GET['search'] ?? '';
        
        // Charger les données selon le type
        if ($type === 'films') {
            $items = !empty($search) ? $bdModel->searchFilms($search) : $bdModel->getAllFilms();
        } else {
            $items = !empty($search) ? $bdModel->searchLivres($search) : $bdModel->getAllLivres();
        }
        
        // ✅ La vue aura accès à $type, $search et $items
        require __DIR__ . '/../views/bd.php';
    }

    /* =======================
       LIVRES - CRUD
    ======================= */

    public function createLivre()
    {
        Auth::role(['admin', 'bibliothecaire']);
        require __DIR__ . '/../models/Bd.php';
        
        $bdModel = new Bd();
        $auteurs = $bdModel->getAllAuteurs();
        $genres = $bdModel->getAllGenres();
        
        require __DIR__ . '/../views/livre_form.php';
    }

    public function storeLivre()
    {
        Auth::role(['admin', 'bibliothecaire']);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=bd&action=index&type=livres');
            exit;
        }
        
        require __DIR__ . '/../models/Bd.php';
        $bdModel = new Bd();
        
        $data = [
            'titre' => trim($_POST['titre'] ?? ''),
            'editeur' => trim($_POST['editeur'] ?? ''),
            'annee_publication' => !empty($_POST['annee_publication']) ? intval($_POST['annee_publication']) : null,
            'prix' => !empty($_POST['prix']) ? floatval($_POST['prix']) : null,
            'nb_pages' => !empty($_POST['nb_pages']) ? intval($_POST['nb_pages']) : null,
            'image_couverture' => trim($_POST['image_couverture'] ?? ''),
            'theme' => trim($_POST['theme'] ?? ''),
            'pays' => trim($_POST['pays'] ?? ''),
            'langue' => trim($_POST['langue'] ?? ''),
            'sous_titre' => trim($_POST['sous_titre'] ?? ''),
            'disponible' => isset($_POST['disponible']) ? 1 : 0
        ];
        
        if (empty($data['titre'])) {
            $_SESSION['error'] = 'Le titre est obligatoire';
            header('Location: index.php?controller=bd&action=createLivre');
            exit;
        }
        
        $livreId = $bdModel->createLivre($data);
        
        // Lier les auteurs
        if (!empty($_POST['auteurs'])) {
            foreach ($_POST['auteurs'] as $auteurId) {
                $bdModel->linkLivreAuteur($livreId, intval($auteurId));
            }
        }
        
        // Lier les genres
        if (!empty($_POST['genres'])) {
            foreach ($_POST['genres'] as $genreId) {
                $bdModel->linkLivreGenre($livreId, intval($genreId));
            }
        }
        
        $_SESSION['success'] = 'Livre ajouté avec succès';
        header('Location: index.php?controller=bd&action=index&type=livres');
        exit;
    }

    public function editLivre()
    {
        Auth::role(['admin', 'bibliothecaire']);
        
        $id = intval($_GET['id'] ?? 0);
        if ($id === 0) {
            header('Location: index.php?controller=bd&action=index&type=livres');
            exit;
        }
        
        require __DIR__ . '/../models/Bd.php';
        $bdModel = new Bd();
        
        $livre = $bdModel->getLivreById($id);
        if (!$livre) {
            $_SESSION['error'] = 'Livre introuvable';
            header('Location: index.php?controller=bd&action=index&type=livres');
            exit;
        }
        
        $auteurs = $bdModel->getAllAuteurs();
        $genres = $bdModel->getAllGenres();
        
        require __DIR__ . '/../views/livre_form.php';
    }

    public function updateLivre()
    {
        Auth::role(['admin', 'bibliothecaire']);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=bd&action=index&type=livres');
            exit;
        }
        
        $id = intval($_POST['id_livre'] ?? 0);
        if ($id === 0) {
            header('Location: index.php?controller=bd&action=index&type=livres');
            exit;
        }
        
        require __DIR__ . '/../models/Bd.php';
        $bdModel = new Bd();
        
        $data = [
            'titre' => trim($_POST['titre'] ?? ''),
            'editeur' => trim($_POST['editeur'] ?? ''),
            'annee_publication' => !empty($_POST['annee_publication']) ? intval($_POST['annee_publication']) : null,
            'prix' => !empty($_POST['prix']) ? floatval($_POST['prix']) : null,
            'nb_pages' => !empty($_POST['nb_pages']) ? intval($_POST['nb_pages']) : null,
            'image_couverture' => trim($_POST['image_couverture'] ?? ''),
            'theme' => trim($_POST['theme'] ?? ''),
            'pays' => trim($_POST['pays'] ?? ''),
            'langue' => trim($_POST['langue'] ?? ''),
            'sous_titre' => trim($_POST['sous_titre'] ?? ''),
            'disponible' => isset($_POST['disponible']) ? 1 : 0
        ];
        
        $bdModel->updateLivre($id, $data);
        
        // Mettre à jour les auteurs
        $bdModel->unlinkLivreAuteurs($id);
        if (!empty($_POST['auteurs'])) {
            foreach ($_POST['auteurs'] as $auteurId) {
                $bdModel->linkLivreAuteur($id, intval($auteurId));
            }
        }
        
        // Mettre à jour les genres
        $bdModel->unlinkLivreGenres($id);
        if (!empty($_POST['genres'])) {
            foreach ($_POST['genres'] as $genreId) {
                $bdModel->linkLivreGenre($id, intval($genreId));
            }
        }
        
        $_SESSION['success'] = 'Livre modifié avec succès';
        header('Location: index.php?controller=bd&action=index&type=livres');
        exit;
    }

    public function deleteLivre()
    {
        Auth::role(['admin', 'bibliothecaire']);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=bd&action=index&type=livres');
            exit;
        }
        
        $id = intval($_POST['id'] ?? 0);
        if ($id === 0) {
            header('Location: index.php?controller=bd&action=index&type=livres');
            exit;
        }
        
        require __DIR__ . '/../models/Bd.php';
        $bdModel = new Bd();
        $bdModel->deleteLivre($id);
        
        $_SESSION['success'] = 'Livre supprimé avec succès';
        header('Location: index.php?controller=bd&action=index&type=livres');
        exit;
    }

    /* =======================
       FILMS - CRUD
    ======================= */

    public function createFilm()
    {
        Auth::role(['admin', 'bibliothecaire']);
        require __DIR__ . '/../models/Bd.php';
        
        $bdModel = new Bd();
        $realisateurs = $bdModel->getAllRealisateurs();
        $acteurs = $bdModel->getAllActeurs();
        $genres = $bdModel->getAllGenres();
        
        require __DIR__ . '/../views/film_form.php';
    }

    public function storeFilm()
    {
        Auth::role(['admin', 'bibliothecaire']);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=bd&action=index&type=films');
            exit;
        }
        
        require __DIR__ . '/../models/Bd.php';
        $bdModel = new Bd();
        
        $data = [
            'titre' => trim($_POST['titre'] ?? ''),
            'synopsis' => trim($_POST['synopsis'] ?? ''),
            'infos_techniques' => trim($_POST['infos_techniques'] ?? ''),
            'annee_production' => !empty($_POST['annee_production']) ? intval($_POST['annee_production']) : null,
            'theme' => trim($_POST['theme'] ?? ''),
            'pays' => trim($_POST['pays'] ?? ''),
            'langue' => trim($_POST['langue'] ?? ''),
            'sous_titre' => trim($_POST['sous_titre'] ?? ''),
            'couleur' => isset($_POST['couleur']) ? 1 : 0,
            'image_affiche' => trim($_POST['image_affiche'] ?? ''),
            'bande_annonce' => trim($_POST['bande_annonce'] ?? ''),
            'duree' => !empty($_POST['duree']) ? intval($_POST['duree']) : null,
            'age_requis' => !empty($_POST['age_requis']) ? intval($_POST['age_requis']) : null,
            'disponible' => isset($_POST['disponible']) ? 1 : 0
        ];
        
        if (empty($data['titre'])) {
            $_SESSION['error'] = 'Le titre est obligatoire';
            header('Location: index.php?controller=bd&action=createFilm');
            exit;
        }
        
        $filmId = $bdModel->createFilm($data);
        
        // Lier les réalisateurs
        if (!empty($_POST['realisateurs'])) {
            foreach ($_POST['realisateurs'] as $realisateurId) {
                $bdModel->linkFilmRealisateur($filmId, intval($realisateurId));
            }
        }
        
        // Lier les acteurs
        if (!empty($_POST['acteurs'])) {
            foreach ($_POST['acteurs'] as $acteurId) {
                $bdModel->linkFilmActeur($filmId, intval($acteurId));
            }
        }
        
        // Lier les genres
        if (!empty($_POST['genres'])) {
            foreach ($_POST['genres'] as $genreId) {
                $bdModel->linkFilmGenre($filmId, intval($genreId));
            }
        }
        
        $_SESSION['success'] = 'Film ajouté avec succès';
        header('Location: index.php?controller=bd&action=index&type=films');
        exit;
    }

    public function editFilm()
    {
        Auth::role(['admin', 'bibliothecaire']);
        
        $id = intval($_GET['id'] ?? 0);
        if ($id === 0) {
            header('Location: index.php?controller=bd&action=index&type=films');
            exit;
        }
        
        require __DIR__ . '/../models/Bd.php';
        $bdModel = new Bd();
        
        $film = $bdModel->getFilmById($id);
        if (!$film) {
            $_SESSION['error'] = 'Film introuvable';
            header('Location: index.php?controller=bd&action=index&type=films');
            exit;
        }
        
        $realisateurs = $bdModel->getAllRealisateurs();
        $acteurs = $bdModel->getAllActeurs();
        $genres = $bdModel->getAllGenres();
        
        require __DIR__ . '/../views/film_form.php';
    }

    public function updateFilm()
    {
        Auth::role(['admin', 'bibliothecaire']);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=bd&action=index&type=films');
            exit;
        }
        
        $id = intval($_POST['id_film'] ?? 0);
        if ($id === 0) {
            header('Location: index.php?controller=bd&action=index&type=films');
            exit;
        }
        
        require __DIR__ . '/../models/Bd.php';
        $bdModel = new Bd();
        
        $data = [
            'titre' => trim($_POST['titre'] ?? ''),
            'synopsis' => trim($_POST['synopsis'] ?? ''),
            'infos_techniques' => trim($_POST['infos_techniques'] ?? ''),
            'annee_production' => !empty($_POST['annee_production']) ? intval($_POST['annee_production']) : null,
            'theme' => trim($_POST['theme'] ?? ''),
            'pays' => trim($_POST['pays'] ?? ''),
            'langue' => trim($_POST['langue'] ?? ''),
            'sous_titre' => trim($_POST['sous_titre'] ?? ''),
            'couleur' => isset($_POST['couleur']) ? 1 : 0,
            'image_affiche' => trim($_POST['image_affiche'] ?? ''),
            'bande_annonce' => trim($_POST['bande_annonce'] ?? ''),
            'duree' => !empty($_POST['duree']) ? intval($_POST['duree']) : null,
            'age_requis' => !empty($_POST['age_requis']) ? intval($_POST['age_requis']) : null,
            'disponible' => isset($_POST['disponible']) ? 1 : 0
        ];
        
        $bdModel->updateFilm($id, $data);
        
        // Mettre à jour les réalisateurs
        $bdModel->unlinkFilmRealisateurs($id);
        if (!empty($_POST['realisateurs'])) {
            foreach ($_POST['realisateurs'] as $realisateurId) {
                $bdModel->linkFilmRealisateur($id, intval($realisateurId));
            }
        }
        
        // Mettre à jour les acteurs
        $bdModel->unlinkFilmActeurs($id);
        if (!empty($_POST['acteurs'])) {
            foreach ($_POST['acteurs'] as $acteurId) {
                $bdModel->linkFilmActeur($id, intval($acteurId));
            }
        }
        
        // Mettre à jour les genres
        $bdModel->unlinkFilmGenres($id);
        if (!empty($_POST['genres'])) {
            foreach ($_POST['genres'] as $genreId) {
                $bdModel->linkFilmGenre($id, intval($genreId));
            }
        }
        
        $_SESSION['success'] = 'Film modifié avec succès';
        header('Location: index.php?controller=bd&action=index&type=films');
        exit;
    }

    public function deleteFilm()
    {
        Auth::role(['admin', 'bibliothecaire']);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=bd&action=index&type=films');
            exit;
        }
        
        $id = intval($_POST['id'] ?? 0);
        if ($id === 0) {
            header('Location: index.php?controller=bd&action=index&type=films');
            exit;
        }
        
        require __DIR__ . '/../models/Bd.php';
        $bdModel = new Bd();
        $bdModel->deleteFilm($id);
        
        $_SESSION['success'] = 'Film supprimé avec succès';
        header('Location: index.php?controller=bd&action=index&type=films');
        exit;
    }
}
?>