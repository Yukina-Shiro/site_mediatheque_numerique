<?php

class HomeController
{
    public function index()
    {
        require __DIR__ . '/../models/Home.php';
        
        $homeModel = new Home();
        
        // Récupérer toutes les données pour la page d'accueil
        $featuredFilm = $homeModel->getRandomFeaturedFilm();
        $latestFilms = $homeModel->getLatestFilms(5);
        $latestBooks = $homeModel->getLatestBooks(5);
        $topFilms = $homeModel->getTopRatedFilms(5);
        $topBooks = $homeModel->getTopRatedBooks(5);
        $stats = $homeModel->getStats();
        
        // Charger la vue
        require __DIR__ . '/../views/home.php';
    }
}