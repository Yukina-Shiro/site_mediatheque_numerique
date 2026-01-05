<?php

require_once __DIR__ . '/../models/Top.php';

class TopController {
    
    private Top $topModel;

    public function __construct() {
        $this->topModel = new Top();
    }

    /**
     * Page principale du TOP
     */
    public function index() {
        // Récupérer les tops
        $topFilms = $this->topModel->getTopFilms(5);
        $topLivres = $this->topModel->getTopLivres(5);
        $stats = $this->topModel->getStats();

        // Debug
        echo "<!-- Top Films trouvés: " . count($topFilms) . " -->";
        echo "<!-- Top Livres trouvés: " . count($topLivres) . " -->";
        echo "<!-- Stats: " . print_r($stats, true) . " -->";

        require __DIR__ . '/../views/top.php';
    }
}