<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoonFlix - Accueil</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/home.css">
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
    <!-- HERO SECTION -->
    <?php if ($featuredFilm): ?>
    <section class="hero" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('<?= BASE_PATH ?>/assets/<?= htmlspecialchars($featuredFilm['image_affiche'] ?? '') ?>');">
        <div class="hero-content">
            <h1 class="hero-title"><?= htmlspecialchars($featuredFilm['titre']) ?></h1>
            <div class="hero-meta">
                <?php if ($featuredFilm['annee_production']): ?>
                    <span><?= htmlspecialchars($featuredFilm['annee_production']) ?></span>
                <?php endif; ?>
                <?php if ($featuredFilm['duree']): ?>
                    <span><?= htmlspecialchars($featuredFilm['duree']) ?> min</span>
                <?php endif; ?>
                <?php if ($featuredFilm['genres']): ?>
                    <span><?= htmlspecialchars($featuredFilm['genres']) ?></span>
                <?php endif; ?>
            </div>
            <?php if ($featuredFilm['synopsis']): ?>
                <p class="hero-description"><?= htmlspecialchars(substr($featuredFilm['synopsis'], 0, 200)) ?>...</p>
            <?php endif; ?>
            <div class="hero-buttons">
                <a href="<?= BASE_PATH ?>/index.php?controller=showMovieDetails&id=<?= $featuredFilm['id_film'] ?>" class="btn btn-primary">
                    ▶ Voir plus
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- STATISTIQUES -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">🎬</div>
                    <div class="stat-number"><?= $stats['total_films'] ?></div>
                    <div class="stat-label">Films disponibles</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-number"><?= $stats['total_books'] ?></div>
                    <div class="stat-label">Livres disponibles</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-number"><?= $stats['total_users'] ?></div>
                    <div class="stat-label">Membres inscrits</div>
                </div>
            </div>
        </div>
    </section>

    <!-- DERNIERS FILMS -->
    <section class="content-section">
        <div class="container">
            <h2 class="section-title">🎬 Derniers films ajoutés</h2>
            <div class="items-grid">
                <?php foreach ($latestFilms as $film): ?>
                <div class="item-card">
                    <a href="<?= BASE_PATH ?>/index.php?controller=showMovieDetails&id=<?= $film['id_film'] ?>">
                        <div class="item-image">
                            <?php if ($film['image_affiche']): ?>
                                <img src="<?= BASE_PATH ?>/assets/<?= htmlspecialchars($film['image_affiche']) ?>" alt="<?= htmlspecialchars($film['titre']) ?>">
                            <?php else: ?>
                                <div class="no-image">🎬</div>
                            <?php endif; ?>
                        </div>
                        <div class="item-info">
                            <h3 class="item-title"><?= htmlspecialchars($film['titre']) ?></h3>
                            <?php if ($film['annee_production']): ?>
                                <p class="item-year"><?= htmlspecialchars($film['annee_production']) ?></p>
                            <?php endif; ?>
                            <?php if ($film['genres']): ?>
                                <p class="item-genres"><?= htmlspecialchars($film['genres']) ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FILMS LES MIEUX NOTÉS -->
    <?php if (!empty($topFilms)): ?>
    <section class="content-section">
        <div class="container">
            <h2 class="section-title">⭐ Films les mieux notés</h2>
            <div class="items-grid">
                <?php foreach ($topFilms as $film): ?>
                <div class="item-card">
                    <a href="<?= BASE_PATH ?>/index.php?controller=showMovieDetails&id=<?= $film['id_film'] ?>">
                        <div class="item-image">
                            <?php if ($film['image_affiche']): ?>
                                <img src="<?= BASE_PATH ?>/assets/<?= htmlspecialchars($film['image_affiche']) ?>" alt="<?= htmlspecialchars($film['titre']) ?>">
                            <?php else: ?>
                                <div class="no-image">🎬</div>
                            <?php endif; ?>
                            <div class="item-rating">
                                ⭐ <?= number_format($film['moyenne_note'], 1) ?>/5
                            </div>
                        </div>
                        <div class="item-info">
                            <h3 class="item-title"><?= htmlspecialchars($film['titre']) ?></h3>
                            <?php if ($film['annee_production']): ?>
                                <p class="item-year"><?= htmlspecialchars($film['annee_production']) ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- DERNIERS LIVRES -->
    <section class="content-section">
        <div class="container">
            <h2 class="section-title">📚 Derniers livres ajoutés</h2>
            <div class="items-grid">
                <?php foreach ($latestBooks as $livre): ?>
                <div class="item-card">
                    <a href="<?= BASE_PATH ?>/index.php?controller=showBookDetails&id=<?= $livre['id_livre'] ?>">
                        <div class="item-image">
                            <?php if ($livre['image_couverture']): ?>
                                <img src="<?= BASE_PATH ?>/assets/<?= htmlspecialchars($livre['image_couverture']) ?>" alt="<?= htmlspecialchars($livre['titre']) ?>">
                            <?php else: ?>
                                <div class="no-image">📚</div>
                            <?php endif; ?>
                        </div>
                        <div class="item-info">
                            <h3 class="item-title"><?= htmlspecialchars($livre['titre']) ?></h3>
                            <?php if ($livre['auteurs']): ?>
                                <p class="item-author"><?= htmlspecialchars($livre['auteurs']) ?></p>
                            <?php endif; ?>
                            <?php if ($livre['annee_publication']): ?>
                                <p class="item-year"><?= htmlspecialchars($livre['annee_publication']) ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- LIVRES LES MIEUX NOTÉS -->
    <?php if (!empty($topBooks)): ?>
    <section class="content-section">
        <div class="container">
            <h2 class="section-title">⭐ Livres les mieux notés</h2>
            <div class="items-grid">
                <?php foreach ($topBooks as $livre): ?>
                <div class="item-card">
                    <a href="<?= BASE_PATH ?>/index.php?controller=showBookDetails&id=<?= $livre['id_livre'] ?>">
                        <div class="item-image">
                            <?php if ($livre['image_couverture']): ?>
                                <img src="<?= BASE_PATH ?>/assets/<?= htmlspecialchars($livre['image_couverture']) ?>" alt="<?= htmlspecialchars($livre['titre']) ?>">
                            <?php else: ?>
                                <div class="no-image">📚</div>
                            <?php endif; ?>
                            <div class="item-rating">
                                ⭐ <?= number_format($livre['moyenne_note'], 1) ?>/5
                            </div>
                        </div>
                        <div class="item-info">
                            <h3 class="item-title"><?= htmlspecialchars($livre['titre']) ?></h3>
                            <?php if ($livre['auteurs']): ?>
                                <p class="item-author"><?= htmlspecialchars($livre['auteurs']) ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<footer>
    <div class="container">
        <p>&copy; 2025 GoonFlix - Tous droits réservés</p>
    </div>
</footer>

</body>
</html>