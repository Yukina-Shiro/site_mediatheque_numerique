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
            
            try {
                // Récupérer le titre
                $titre = trim($_POST['titre'] ?? '');
                
                if (empty($titre)) {
                    $_SESSION['error'] = 'Le titre est obligatoire';
                    header('Location: index.php?controller=bd&action=createLivre');
                    exit;
                }
                
                // Gérer l'upload de l'image
                $imagePath = null;
                if (isset($_FILES['image_couverture']) && $_FILES['image_couverture']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $imagePath = $this->handleImageUploadBooks($_FILES['image_couverture'], $titre);
                }
                
                // Préparer les données du livre
                $data = [
                    'titre' => $titre,
                    'editeur' => trim($_POST['editeur'] ?? ''),
                    'annee_publication' => !empty($_POST['annee_publication']) ? intval($_POST['annee_publication']) : null,
                    'prix' => !empty($_POST['prix']) ? floatval($_POST['prix']) : null,
                    'nb_pages' => !empty($_POST['nb_pages']) ? intval($_POST['nb_pages']) : null,
                    'image_couverture' => $imagePath, // Utiliser le chemin de l'image uploadée
                    'theme' => trim($_POST['theme'] ?? ''),
                    'pays' => trim($_POST['pays'] ?? ''),
                    'langue' => trim($_POST['langue'] ?? ''),
                    'sous_titre' => trim($_POST['sous_titre'] ?? ''),
                    'disponible' => isset($_POST['disponible']) ? 1 : 0
                ];
                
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
                
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                header('Location: index.php?controller=bd&action=createLivre');
                exit;
            }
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
            
            try {
                // Récupérer le livre existant pour garder l'ancienne image si nécessaire
                $livreActuel = $bdModel->getLivreById($id);
                if (!$livreActuel) {
                    $_SESSION['error'] = 'Livre introuvable';
                    header('Location: index.php?controller=bd&action=index&type=livres');
                    exit;
                }
                
                // Récupérer le titre
                $titre = trim($_POST['titre'] ?? '');
                
                // Gérer l'upload de la nouvelle image
                $imagePath = $livreActuel['image_couverture']; // Garder l'ancienne par défaut
                
                if (isset($_FILES['image_couverture']) && $_FILES['image_couverture']['error'] !== UPLOAD_ERR_NO_FILE) {
                    // Supprimer l'ancienne image si elle existe
                    if (!empty($livreActuel['image_couverture'])) {
                        $oldImageFullPath = __DIR__ . '/../public' . $livreActuel['image_couverture'];
                        if (file_exists($oldImageFullPath)) {
                            unlink($oldImageFullPath);
                        }
                    }
                    
                    // Uploader la nouvelle image
                    $imagePath = $this->handleImageUploadBooks($_FILES['image_couverture'], $titre);
                }
                
                // Préparer les données du livre
                $data = [
                    'titre' => $titre,
                    'editeur' => trim($_POST['editeur'] ?? ''),
                    'annee_publication' => !empty($_POST['annee_publication']) ? intval($_POST['annee_publication']) : null,
                    'prix' => !empty($_POST['prix']) ? floatval($_POST['prix']) : null,
                    'nb_pages' => !empty($_POST['nb_pages']) ? intval($_POST['nb_pages']) : null,
                    'image_couverture' => $imagePath,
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
                
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                header('Location: index.php?controller=bd&action=editLivre&id=' . $id);
                exit;
            }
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
        
        try {
            // Récupérer le titre
            $titre = trim($_POST['titre'] ?? '');
            
            if (empty($titre)) {
                $_SESSION['error'] = 'Le titre est obligatoire';
                header('Location: index.php?controller=bd&action=createFilm');
                exit;
            }
            
            // Gérer l'upload de l'image
            $imagePath = null;
            if (isset($_FILES['image_affiche']) && $_FILES['image_affiche']['error'] !== UPLOAD_ERR_NO_FILE) {
                $imagePath = $this->handleImageUploadMovies($_FILES['image_affiche'], $titre);
            }
            
            // Préparer les données du film
            $data = [
                'titre' => $titre,
                'synopsis' => trim($_POST['synopsis'] ?? ''),
                'infos_techniques' => trim($_POST['infos_techniques'] ?? ''),
                'annee_production' => !empty($_POST['annee_production']) ? intval($_POST['annee_production']) : null,
                'theme' => trim($_POST['theme'] ?? ''),
                'pays' => trim($_POST['pays'] ?? ''),
                'langue' => trim($_POST['langue'] ?? ''),
                'sous_titre' => trim($_POST['sous_titre'] ?? ''),
                'couleur' => isset($_POST['couleur']) ? 1 : 0,
                'image_affiche' => $imagePath, // Utiliser le chemin de l'image uploadée
                'bande_annonce' => trim($_POST['bande_annonce'] ?? ''),
                'duree' => !empty($_POST['duree']) ? intval($_POST['duree']) : null,
                'age_requis' => !empty($_POST['age_requis']) ? intval($_POST['age_requis']) : null,
                'disponible' => isset($_POST['disponible']) ? 1 : 0
            ];
            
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
            
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: index.php?controller=bd&action=createFilm');
            exit;
        }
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
        
        try {
            // Récupérer le film existant pour garder l'ancienne image si nécessaire
            $filmActuel = $bdModel->getFilmById($id);
            if (!$filmActuel) {
                $_SESSION['error'] = 'Film introuvable';
                header('Location: index.php?controller=bd&action=index&type=films');
                exit;
            }
            
            // Récupérer le titre
            $titre = trim($_POST['titre'] ?? '');
            
            // Gérer l'upload de la nouvelle image
            $imagePath = $filmActuel['image_affiche']; // Garder l'ancienne par défaut
            
            if (isset($_FILES['image_affiche']) && $_FILES['image_affiche']['error'] !== UPLOAD_ERR_NO_FILE) {
                // Supprimer l'ancienne image si elle existe
                if (!empty($filmActuel['image_affiche'])) {
                    $oldImageFullPath = __DIR__ . '/../public' . $filmActuel['image_affiche'];
                    if (file_exists($oldImageFullPath)) {
                        unlink($oldImageFullPath);
                    }
                }
                
                // Uploader la nouvelle image
                $imagePath = $this->handleImageUploadMovies($_FILES['image_affiche'], $titre);
            }
            
            // Préparer les données du film
            $data = [
                'titre' => $titre,
                'synopsis' => trim($_POST['synopsis'] ?? ''),
                'infos_techniques' => trim($_POST['infos_techniques'] ?? ''),
                'annee_production' => !empty($_POST['annee_production']) ? intval($_POST['annee_production']) : null,
                'theme' => trim($_POST['theme'] ?? ''),
                'pays' => trim($_POST['pays'] ?? ''),
                'langue' => trim($_POST['langue'] ?? ''),
                'sous_titre' => trim($_POST['sous_titre'] ?? ''),
                'couleur' => isset($_POST['couleur']) ? 1 : 0,
                'image_affiche' => $imagePath,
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
            
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: index.php?controller=bd&action=editFilm&id=' . $id);
            exit;
        }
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


    private function handleImageUploadMovies($file, $filmTitle) {
        // Vérifier si un fichier a été uploadé
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null; // Pas de fichier uploadé
        }
        
        // Vérifier les erreurs d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Erreur lors de l'upload du fichier");
        }
        
        // Vérifier que c'est bien une image jpg
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if ($mimeType !== 'image/jpeg') {
            throw new Exception("Le fichier doit être au format jpg");
        }
        
        // Créer un nom de fichier sécurisé basé sur le titre du film
        $filename = $this->sanitizeFilename($filmTitle) . '.jpg';
        

        // Définir le chemin de destination
        $uploadDir = __DIR__ . '/../public/assets/covers/movies/';
        $uploadPath = $uploadDir . $filename;
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Déplacer le fichier uploadé
        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new Exception("Erreur lors de l'enregistrement du fichier");
        }
        
        // Retourner le chemin relatif pour la base de données
        return '/covers/movies/' . $filename;
    }
    private function handleImageUploadBooks($file, $bookTitle) {
        // Vérifier si un fichier a été uploadé
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null; // Pas de fichier uploadé
        }
        
        // Vérifier les erreurs d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Erreur lors de l'upload du fichier");
        }
        
        // Vérifier que c'est bien une image jpg
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if ($mimeType !== 'image/jpeg') {
            throw new Exception("Le fichier doit être au format jpg");
        }
        
        // Créer un nom de fichier sécurisé basé sur le titre du film
        $filename = $this->sanitizeFilename($bookTitle) . '.jpg';
        

        // Définir le chemin de destination
        $uploadDir = __DIR__ . '/../public/assets/covers/books/';
        $uploadPath = $uploadDir . $filename;
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Déplacer le fichier uploadé
        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new Exception("Erreur lors de l'enregistrement du fichier");
        }
        
        // Retourner le chemin relatif pour la base de données
        return '/covers/books/' . $filename;
    }

    private function sanitizeFilename($string) {
        // Remplacer les espaces par des underscores
        $string = str_replace(' ', '_', $string);
        
        // Supprimer les caractères spéciaux
        $string = preg_replace('/[^A-Za-z0-9_\-]/', '', $string);
        
        // Limiter la longueur
        $string = substr($string, 0, 100);
        
        return $string;
    }



/* =======================
   AJAX - AJOUT RAPIDE
======================= */

public function addAuteurAjax()
{
    Auth::role(['admin', 'bibliothecaire']);
    
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
        exit;
    }
    
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    
    if (empty($nom) || empty($prenom)) {
        echo json_encode(['success' => false, 'message' => 'Nom et prénom requis']);
        exit;
    }
    
    require __DIR__ . '/../models/Bd.php';
    $bdModel = new Bd();
    
    try {
        $id = $bdModel->createAuteur($nom, $prenom);
        echo json_encode([
            'success' => true,
            'id' => $id,
            'nom' => $nom,
            'prenom' => $prenom,
            'fullName' => $prenom . ' ' . $nom
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

public function addGenreAjax()
{
    Auth::role(['admin', 'bibliothecaire']);
    
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
        exit;
    }
    
    $nomGenre = trim($_POST['nom_genre'] ?? '');
    
    if (empty($nomGenre)) {
        echo json_encode(['success' => false, 'message' => 'Nom du genre requis']);
        exit;
    }
    
    require __DIR__ . '/../models/Bd.php';
    $bdModel = new Bd();
    
    try {
        $id = $bdModel->createGenre($nomGenre);
        echo json_encode([
            'success' => true,
            'id' => $id,
            'nom_genre' => $nomGenre
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}



public function addRealisateurAjax()
{
    Auth::role(['admin', 'bibliothecaire']);
    
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
        exit;
    }
    
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    
    if (empty($nom) || empty($prenom)) {
        echo json_encode(['success' => false, 'message' => 'Nom et prénom requis']);
        exit;
    }
    
    require __DIR__ . '/../models/Bd.php';
    $bdModel = new Bd();
    
    try {
        $id = $bdModel->createRealisateur($nom, $prenom);
        echo json_encode([
            'success' => true,
            'id' => $id,
            'nom' => $nom,
            'prenom' => $prenom,
            'fullName' => $prenom . ' ' . $nom
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

public function addActeurAjax()
{
    Auth::role(['admin', 'bibliothecaire']);
    
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
        exit;
    }
    
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    
    if (empty($nom) || empty($prenom)) {
        echo json_encode(['success' => false, 'message' => 'Nom et prénom requis']);
        exit;
    }
    
    require __DIR__ . '/../models/Bd.php';
    $bdModel = new Bd();
    
    try {
        $id = $bdModel->createActeur($nom, $prenom);
        echo json_encode([
            'success' => true,
            'id' => $id,
            'nom' => $nom,
            'prenom' => $prenom,
            'fullName' => $prenom . ' ' . $nom
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}



}
?>