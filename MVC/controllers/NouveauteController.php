<?php

require_once __DIR__ . '/../models/Nouveaute.php';

class NouveauteController {
    
    private Nouveaute $nouveauteModel;

    public function __construct() {
        $this->nouveauteModel = new Nouveaute();
    }

    /**
     * Page principale des nouveautés
     */
    public function index() {
        // Récupérer les films et livres récents
        $films = $this->nouveauteModel->getDerniersFilms(7);
        $livres = $this->nouveauteModel->getDerniersLivres(7);

        // Debug
        echo "<!-- Films trouvés: " . count($films) . " -->";
        echo "<!-- Livres trouvés: " . count($livres) . " -->";

        require __DIR__ . '/../views/nouveaute.php';
    }
}