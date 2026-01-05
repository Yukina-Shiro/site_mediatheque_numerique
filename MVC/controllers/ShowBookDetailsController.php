<?php
require_once __DIR__ . '/../models/GetBooksInfos.php';

class ShowBookDetailsController {
    public function index() {
        // Vérification ID
        if (!isset($_GET['id'])) {
            die("❌ ERREUR : ID manquant dans l'URL");
        }

        $idLivre = (int) $_GET['id'];
        
        // Debug
        echo "<!-- DEBUG: ID livre reçu = $idLivre -->";

        $model = new GetBooksInfos();

        // Récupération des données
        $livre = $model->getLivreById($idLivre);
        
        // Debug : Afficher ce qui a été récupéré
        if ($livre === false || $livre === null) {
            echo "<h1>ERREUR DEBUG</h1>";
            echo "<p>Le livre avec l'ID <strong>$idLivre</strong> n'existe pas dans la base de données.</p>";
            echo "<p>Vérifiez que :</p>";
            echo "<ul>";
            echo "<li>L'ID existe bien dans la table Livre</li>";
            echo "<li>La connexion à la base de données fonctionne</li>";
            echo "<li>Le fichier sqlConnect.php est correct</li>";
            echo "</ul>";
            
            // Test de connexion
            try {
                require_once __DIR__ . '/../models/sqlConnect.php';
                echo "<p style='color:green;'>✅ Connexion BDD OK</p>";
                
                // Liste des livres disponibles
                $stmt = $pdo->query("SELECT id_livre, titre FROM Livre LIMIT 5");
                $livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (!empty($livres)) {
                    echo "<h3>Livres disponibles dans la BDD :</h3><ul>";
                    foreach ($livres as $l) {
                        $url = BASE_PATH . "/index.php?controller=ShowBookDetails&action=index&id=" . $l['id_livre'];
                        echo "<li><a href='$url'>{$l['titre']} (ID: {$l['id_livre']})</a></li>";
                    }
                    echo "</ul>";
                }
            } catch (Exception $e) {
                echo "<p style='color:red;'>❌ Erreur connexion BDD : " . $e->getMessage() . "</p>";
            }
            
            die();
        }

        $auteurs = $model->getAuteursByLivre($idLivre);
        $genres = $model->getGenresByLivre($idLivre);
        $avis = $model->getAvisByLivre($idLivre);
        $stats = $model->getMoyenneNote($idLivre);

        // Debug dans les commentaires HTML
        echo "<!-- DEBUG LIVRE: " . print_r($livre, true) . " -->";
        echo "<!-- Nombre d'auteurs: " . count($auteurs) . " -->";
        echo "<!-- Nombre de genres: " . count($genres) . " -->";
        echo "<!-- Nombre d'avis: " . count($avis) . " -->";

        require __DIR__ . '/../views/ShowBookDetailsView.php';
    }
}