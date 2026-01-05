<?php
require_once __DIR__ . '/../models/Selection.php';

class SelectionController {
    public function index()
    {
        $selection = new Selection();
        
        // Récupération des textes d'introduction
        $introTexts = $selection->getIntroTexts();
        
        // Récupération des films et livres sélectionnés
        $films = $selection->getFilmsSelection(4);
        $livres = $selection->getLivresSelection(4);

        require __DIR__ . '/../views/selectionView.php';
    }
}