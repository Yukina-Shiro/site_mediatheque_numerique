<?php
require_once __DIR__ . '/../models/Media.php';

class SearchController {
    public function index()
    {
        $query = trim($_GET['searchTerm'] ?? '');
        $results = [];

        if (strlen($query) >= 1) {
            $media = new Media();
            $results = $media->generalSearch($query);
        }


        require __DIR__ . '/../views/searchResultView.php';
    }
}
