<?php
require_once __DIR__ . '/../models/GetMoviesInfos.php';

    class ShowMovieDetailsController{
        public function index() {
            if (!isset($_GET['id'])) {
                die("ID manquant");
            }

            $idFilm = (int) $_GET['id'];

            $model = new GetMoviesInfos();

            $film = $model -> getFilmById($idFilm);
            $acteurs = $model -> getActeursByFilm($idFilm);
            $realisateurs = $model -> getRealisateursByFilm($idFilm);
            $genres = $model -> getGenresByFilm($idFilm);
            $avis = $model -> getAvisByFilm($idFilm);


            
            require __DIR__ . '/../views/ShowMovieDetailsView.php';

            
        }
    }


?>