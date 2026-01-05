<?php

require_once __DIR__ . '/../models/Catalogue.php';

class CatalogueController {
    
    private Catalogue $catalogueModel;

    public function __construct() {
        $this->catalogueModel = new Catalogue();
    }

    /**
     * Page principale du catalogue
     */
    public function index() {
        // Récupérer les filtres depuis l'URL
        $type = $_GET['type'] ?? 'films'; // 'films' ou 'livres'
        $genre = $_GET['genre'] ?? null;
        $annee = isset($_GET['annee']) && $_GET['annee'] !== '' ? (int)$_GET['annee'] : null;

        // Récupérer les données selon le type
        if ($type === 'livres') {
            $items = $this->catalogueModel->getLivres($genre, $annee);
            $count = $this->catalogueModel->countLivres($genre, $annee);
            $annees = $this->catalogueModel->getAnneesLivres();
        } else {
            $items = $this->catalogueModel->getFilms($genre, $annee);
            $count = $this->catalogueModel->countFilms($genre, $annee);
            $annees = $this->catalogueModel->getAnneesFilms();
        }

        // Récupérer tous les genres
        $genres = $this->catalogueModel->getAllGenres();

        // Debug
        echo "<!-- Type: $type -->";
        echo "<!-- Items trouvés: " . count($items) . " -->";
        echo "<!-- Genre filtre: " . ($genre ?? 'aucun') . " -->";
        echo "<!-- Année filtre: " . ($annee ?? 'aucune') . " -->";

        require __DIR__ . '/../views/catalogue.php';
    }
}