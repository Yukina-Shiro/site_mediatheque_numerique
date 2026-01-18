<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notre Sélection 2025 - Coups de Cœur</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/selection.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/global.css">
</head>



<body>

<header>

  <div class="header-top">
    <a href="<?= BASE_PATH ?>/index.php?controller=home" class="logo">
        <img src="<?= BASE_PATH ?>/assets/img/logo/GoonFlix.png" alt="Logo">
    </a>



    <!-- ############ bouton a droites ################# -->

    <div class="user-actions">

    <?php if (!isset($_SESSION['user'])): ?>

        <a href="<?= BASE_PATH ?>/index.php?controller=auth&action=login" class="btn connexion">
            Connexion
        </a>
        <a href="<?= BASE_PATH ?>/index.php?controller=auth&action=register" class="btn inscription">
            Inscription
        </a>

    <?php else: ?>

        <?php $role = $_SESSION['user']['role']; ?>

        <?php if ($role === 'utilisateur'): ?>
            <a href="<?= BASE_PATH ?>/index.php?controller=favori" class="btn btnFavoris">
                ❤ Favoris
            </a>
            <a href="<?= BASE_PATH ?>/index.php?controller=liste" class="btn btnList">
                ➕ Ma liste
            </a>

        <?php elseif ($role === 'bibliothecaire'): ?>
            <a href="<?= BASE_PATH ?>/index.php?controller=bd" class="btn btnBD">
                📚 BD
            </a>

        <?php elseif ($role === 'admin'): ?>
            <a href="<?= BASE_PATH ?>/index.php?controller=admin&action=users" class="btn btnUsers">
                👥 Users
            </a>
            <a href="<?= BASE_PATH ?>/index.php?controller=bd" class="btn btnBD">
                📚 BD
            </a>
        <?php endif; ?>
            <a href="<?= BASE_PATH ?>/index.php?controller=profile" class="btn btnBD">
                👤 profile 
            </a>

        <a href="<?= BASE_PATH ?>/index.php?controller=auth&action=logout" class="btn btnLogout">
            Déconnexion
        </a>

    <?php endif; ?>

    </div>





    <div class="menu-toggle" id="menu-toggle">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>



  <form class="search-header" method="GET" action="../public/index.php">
    <input type="text" name="searchTerm" placeholder="Rechercher...">
    <input type="hidden" name="controller" value="search">

  </form>

  <nav id="nav">
    <a href="<?= BASE_PATH ?>/index.php?controller=nouveaute">Nouveautés</a>
    <a href="<?= BASE_PATH ?>/index.php?controller=top">Top</a>
    <a href="<?= BASE_PATH ?>/index.php?controller=selection">Sélection</a>
    <a href="<?= BASE_PATH ?>/index.php?controller=catalogue">Catalogue</a>
  </nav>

</header>

   <main>
     <div class="container">
        <div class="header">
            <h1>✨ Notre Sélection 2026 ✨</h1>
            <p>Découvrez nos coups de cœur de l'année</p>
        </div>

        <!-- Section Films -->
        <div class="section">
            <h2 class="section-title">🎬 Films</h2>
            
            <div class="intro-text">
                <?= htmlspecialchars($introTexts['films']) ?>
            </div>

            <?php if (!empty($films)):?>
                <div class="cards-grid">
                    <?php foreach ($films as $film): 
                    $imagePathFilm = BASE_PATH . '/assets/' . $film['image_affiche'];   
                    ?>
                        <div class="card" onclick="window.location.href='index.php?controller=ShowMovieDetails&id=<?= $film['id_film'] ?>'">
                            <div class="card-image">
                                <?php if (!empty($film['image_affiche'])): ?>
                                    <img src="<?= $imagePathFilm ?>" 
                                         alt="<?= htmlspecialchars($film['titre']) ?>">
                                <?php else: ?>
                                    🎬
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-content">
                                <h3 class="card-title"><?= htmlspecialchars($film['titre']) ?></h3>
                                
                                <?php if (!empty($film['realisateurs'])): ?>
                                    <div class="card-subtitle">
                                        Par <?= htmlspecialchars($film['realisateurs']) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card-meta">
                                    <?php if (!empty($film['annee_production'])): ?>
                                        <span><?= htmlspecialchars($film['annee_production']) ?></span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($film['duree'])): ?>
                                        <span><?= htmlspecialchars($film['duree']) ?> min</span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($film['pays'])): ?>
                                        <span><?= htmlspecialchars($film['pays']) ?></span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($film['genres'])): ?>
                                    <div class="card-genres">
                                        <?php 
                                        $genres = explode(', ', $film['genres']);
                                        foreach (array_slice($genres, 0, 3) as $genre): 
                                        ?>
                                            <span class="genre-badge"><?= htmlspecialchars($genre) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($film['synopsis'])): ?>
                                    <div class="synopsis">
                                        <?= htmlspecialchars($film['synopsis']) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($film['note_moyenne'] > 0): ?>
                                    <div class="card-rating">
                                        <span class="stars">
                                            <?php 
                                            $note = round($film['note_moyenne']);
                                            echo str_repeat('★', $note) . str_repeat('☆', 5 - $note);
                                            ?>
                                        </span>
                                        <span class="rating-value"><?= number_format($film['note_moyenne'], 1) ?></span>
                                        <span class="rating-count">(<?= $film['nb_evaluations'] ?> avis)</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    Aucun film disponible pour le moment.
                </div>
            <?php endif; ?>
        </div>

        <div class="divider"></div>

        <!-- Section Livres -->
        <div class="section">
            <h2 class="section-title">📚 Livres</h2>
            
            <div class="intro-text">
                <?= htmlspecialchars($introTexts['livres']) ?>
            </div>

            <?php if (!empty($livres)): ?>
                <div class="cards-grid">
                    <?php foreach ($livres as $livre): 
                    $imagePathLivre = BASE_PATH . '/assets/' . $livre['image_couverture'];   
    
                    ?>
                        <div class="card" onclick="window.location.href='index.php?controller=ShowBookDetails&id=<?= $livre['id_livre'] ?>'">
                            <div class="card-image">
                                <?php if (!empty($livre['image_couverture'])): ?>
                                    <img src="<?= htmlspecialchars($imagePathLivre) ?>" 
                                         alt="<?= htmlspecialchars($livre['titre']) ?>">
                                <?php else: ?>
                                    📚
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-content">
                                <h3 class="card-title"><?= htmlspecialchars($livre['titre']) ?></h3>
                                
                                <?php if (!empty($livre['auteurs'])): ?>
                                    <div class="card-subtitle">
                                        Par <?= htmlspecialchars($livre['auteurs']) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card-meta">
                                    <?php if (!empty($livre['editeur'])): ?>
                                        <span><?= htmlspecialchars($livre['editeur']) ?></span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($livre['annee_publication'])): ?>
                                        <span><?= htmlspecialchars($livre['annee_publication']) ?></span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($livre['nb_pages'])): ?>
                                        <span><?= htmlspecialchars($livre['nb_pages']) ?> pages</span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($livre['genres'])): ?>
                                    <div class="card-genres">
                                        <?php 
                                        $genres = explode(', ', $livre['genres']);
                                        foreach (array_slice($genres, 0, 3) as $genre): 
                                        ?>
                                            <span class="genre-badge"><?= htmlspecialchars($genre) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($livre['theme'])): ?>
                                    <div class="synopsis">
                                        Thème : <?= htmlspecialchars($livre['theme']) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($livre['note_moyenne'] > 0): ?>
                                    <div class="card-rating">
                                        <span class="stars">
                                            <?php 
                                            $note = round($livre['note_moyenne']);
                                            echo str_repeat('★', $note) . str_repeat('☆', 5 - $note);
                                            ?>
                                        </span>
                                        <span class="rating-value"><?= number_format($livre['note_moyenne'], 1) ?></span>
                                        <span class="rating-count">(<?= $livre['nb_evaluations'] ?> avis)</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    Aucun livre disponible pour le moment.
                </div>
            <?php endif; ?>
        </div>
    </div>
   </main>
</body>
</html>