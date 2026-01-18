<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Top 5 - GoonFlix</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/top.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/cards.css">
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

<div class="search-overlay" id="searchOverlay"></div>

<main>

    <!-- Header de la page -->
    <div class="page-header">
        <h1 class="page-title">🏆 Top 5</h1>
        <p class="page-subtitle">Les contenus les mieux notés par notre communauté</p>
    </div>

    <!-- Statistiques -->
    <section class="stats-section">
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">🎬</div>
                <div class="stat-value"><?= number_format($stats['total_films'] ?? 0) ?></div>
                <div class="stat-label">Films</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-value"><?= number_format($stats['total_livres'] ?? 0) ?></div>
                <div class="stat-label">Livres</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-value"><?= number_format(($stats['total_avis_films'] ?? 0) + ($stats['total_avis_livres'] ?? 0)) ?></div>
                <div class="stat-label">Avis</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-value">
                    <?= number_format((($stats['moyenne_films'] ?? 0) + ($stats['moyenne_livres'] ?? 0)) / 2, 1) ?>
                </div>
                <div class="stat-label">Moyenne</div>
            </div>
        </div>
    </section>

    <!-- TOP 5 FILMS -->
    <?php if (!empty($topFilms)): ?>
    <section class="top-section">
        <h2 class="section-title">
            <span class="icon">🎬</span>
            Top 5 Films
        </h2>

        <div class="scroll-wrapper">
            <button class="scroll-btn left" data-target="top-films-container">
                <span>‹</span>
            </button>

            <div class="cards-container" id="top-films-container">
                <?php foreach ($topFilms as $index => $film): ?>
                    <div class="contSolo">
                        <div class="card">
                            <!-- Badge classement -->
                            <div class="rank-badge rank-<?= $index + 1 ?>">
                                #<?= $index + 1 ?>
                            </div>

                            <?php 
                            $imagePath = !empty($film['image_affiche']) 
                                ? BASE_PATH . '/assets/' . htmlspecialchars($film['image_affiche'])
                                : BASE_PATH . '/assets/img/no-poster.jpg';
                            ?>

                            <!-- Face avant -->
                            <div class="front" style="background-image: url('<?= $imagePath ?>'); background-size: cover; background-position: center;">
                                <div class="card-overlay">
                                    <h3 class="card-title"><?= htmlspecialchars($film['titre']) ?></h3>
                                    <div class="card-rating">
                                        <span class="rating-score"><?= number_format($film['note_moyenne'], 1) ?></span>
                                        <div class="stars">
                                            <?= str_repeat('⭐', (int)round($film['note_moyenne'])) ?>
                                        </div>
                                        <span class="rating-count"><?= $film['nb_avis'] ?> avis</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Face arrière -->
                            <div class="back">
                                <div class="back-rank">#<?= $index + 1 ?></div>
                                <h3><?= htmlspecialchars($film['titre']) ?></h3>
                                
                                <?php if (!empty($film['realisateur'])): ?>
                                    <p class="creator">
                                        <span class="label">Réalisé par</span>
                                        <?= htmlspecialchars($film['realisateur']) ?>
                                    </p>
                                <?php endif; ?>

                                <div class="rating-box">
                                    <div class="rating-main"><?= number_format($film['note_moyenne'], 2) ?>/5</div>
                                    <div class="rating-stars"><?= str_repeat('⭐', (int)round($film['note_moyenne'])) ?></div>
                                    <div class="rating-info"><?= $film['nb_avis'] ?> avis</div>
                                </div>

                                <div class="card-info">
                                    <?php if (!empty($film['duree'])): ?>
                                        <span>⏱ <?= (int)$film['duree'] ?> min</span>
                                    <?php endif; ?>
                                    <?php if (!empty($film['age_requis'])): ?>
                                        <span>🔞 PEGI <?= (int)$film['age_requis'] ?>+</span>
                                    <?php endif; ?>
                                    <?php if (!empty($film['annee_production'])): ?>
                                        <span>📅 <?= htmlspecialchars($film['annee_production']) ?></span>
                                    <?php endif; ?>
                                </div>

                                <form method="GET" action="<?= BASE_PATH ?>/index.php">
                                    <input type="hidden" name="controller" value="ShowMovieDetails">
                                    <input type="hidden" name="action" value="index">
                                    <input type="hidden" name="id" value="<?= (int)$film['id_film'] ?>">
                                    <button type="submit" class="btn-voir-plus">
                                        <span>👁</span> Voir plus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="scroll-btn right" data-target="top-films-container">
                <span>›</span>
            </button>
        </div>
    </section>
    <?php else: ?>
        <p class="no-content">Aucun film noté pour le moment.</p>
    <?php endif; ?>

    <!-- TOP 5 LIVRES -->
    <?php if (!empty($topLivres)): ?>
    <section class="top-section">
        <h2 class="section-title">
            <span class="icon">📚</span>
            Top 5 Livres
        </h2>

        <div class="scroll-wrapper">
            <button class="scroll-btn left" data-target="top-livres-container">
                <span>‹</span>
            </button>

            <div class="cards-container" id="top-livres-container">
                <?php foreach ($topLivres as $index => $livre): ?>
                    <div class="contSolo">
                        <div class="card">
                            <!-- Badge classement -->
                            <div class="rank-badge rank-<?= $index + 1 ?>">
                                #<?= $index + 1 ?>
                            </div>

                            <?php 
                            $imagePath = !empty($livre['image_couverture']) 
                                ? BASE_PATH . '/assets/' . htmlspecialchars($livre['image_couverture'])
                                : BASE_PATH . '/assets/img/no-cover.jpg';
                            ?>

                            <!-- Face avant -->
                            <div class="front" style="background-image: url('<?= $imagePath ?>'); background-size: cover; background-position: center;">
                                <div class="card-overlay">
                                    <h3 class="card-title"><?= htmlspecialchars($livre['titre']) ?></h3>
                                    <div class="card-rating">
                                        <span class="rating-score"><?= number_format($livre['note_moyenne'], 1) ?></span>
                                        <div class="stars">
                                            <?= str_repeat('⭐', (int)round($livre['note_moyenne'])) ?>
                                        </div>
                                        <span class="rating-count"><?= $livre['nb_avis'] ?> avis</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Face arrière -->
                            <div class="back book-back">
                                <div class="back-rank">#<?= $index + 1 ?></div>
                                <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                                
                                <?php if (!empty($livre['auteur'])): ?>
                                    <p class="creator">
                                        <span class="label">Par</span>
                                        <?= htmlspecialchars($livre['auteur']) ?>
                                    </p>
                                <?php endif; ?>

                                <div class="rating-box">
                                    <div class="rating-main"><?= number_format($livre['note_moyenne'], 2) ?>/5</div>
                                    <div class="rating-stars"><?= str_repeat('⭐', (int)round($livre['note_moyenne'])) ?></div>
                                    <div class="rating-info"><?= $livre['nb_avis'] ?> avis</div>
                                </div>

                                <div class="card-info">
                                    <?php if (!empty($livre['nb_pages'])): ?>
                                        <span>📄 <?= (int)$livre['nb_pages'] ?> pages</span>
                                    <?php endif; ?>
                                    <?php if (!empty($livre['editeur'])): ?>
                                        <span>🏢 <?= htmlspecialchars($livre['editeur']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($livre['annee_publication'])): ?>
                                        <span>📅 <?= htmlspecialchars($livre['annee_publication']) ?></span>
                                    <?php endif; ?>
                                </div>

                                <form method="GET" action="<?= BASE_PATH ?>/index.php">
                                    <input type="hidden" name="controller" value="ShowBookDetails">
                                    <input type="hidden" name="action" value="index">
                                    <input type="hidden" name="id" value="<?= (int)$livre['id_livre'] ?>">
                                    <button type="submit" class="btn-voir-plus">
                                        <span>👁</span> Voir plus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="scroll-btn right" data-target="top-livres-container">
                <span>›</span>
            </button>
        </div>
    </section>
    <?php else: ?>
        <p class="no-content">Aucun livre noté pour le moment.</p>
    <?php endif; ?>

</main>

<footer>
    Saunier Enora, Halim Reda, Fakir Adame, 2025
</footer>

<!-- Scripts -->


</body>
</html>