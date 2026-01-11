<?php

class HomeController
{
    public function index()
    {
        require __DIR__ . '/../models/Home.php';
        
        $homeModel = new Home();
        
        // Récupérer toutes les données pour la page d'accueil
        $featuredFilm = $homeModel->getRandomFeaturedFilm();
        $latestFilms = $homeModel->getLatestFilms(6);
        $latestBooks = $homeModel->getLatestBooks(6);
        $topFilms = $homeModel->getTopRatedFilms(6);
        $topBooks = $homeModel->getTopRatedBooks(6);
        $stats = $homeModel->getStats();
        
        // Charger la vue
        require __DIR__ . '/../views/home.php';
    }
}