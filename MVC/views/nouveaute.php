<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveautés - GoonFlix</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/cards.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/nouveaute.css">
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

    <!-- Titre de la page -->
    <div class="page-header">
        <h1 class="page-title">✨ Nouveautés</h1>
        <p class="page-subtitle">Découvrez les dernières sorties</p>
    </div>

    <!-- Section Films -->
    <?php if (!empty($films)): ?>
    <section class="nouveautes-section">
        <h2 class="section-title">
            <span class="icon">🎬</span>
            Films récents
        </h2>

        <div class="scroll-wrapper">
            <button class="scroll-btn left" data-target="films-container">
                <span>‹</span>
            </button>

            <div class="cards-container" id="films-container">
                <?php foreach ($films as $film): ?>
                    <div class="contSolo">
                        <div class="card">
                            <?php 
                            $imagePath = !empty($film['image_affiche']) 
                                ? BASE_PATH . '/assets/' . htmlspecialchars($film['image_affiche'])
                                : BASE_PATH . '/assets/img/no-poster.jpg';
                            ?>

                            <!-- Face avant -->
                            <div class="front" style="background-image: url('<?= $imagePath ?>'); background-size: cover; background-position: center;">
                                <div class="card-overlay">
                                    <h3 class="card-title"><?= htmlspecialchars($film['titre']) ?></h3>
                                    <?php if (!empty($film['note_moyenne'])): ?>
                                        <div class="card-rating">
                                            <?= str_repeat('⭐', (int)round($film['note_moyenne'])) ?>
                                            <span class="rating-number"><?= $film['note_moyenne'] ?>/5</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Face arrière -->
                            <div class="back">
                                <h3><?= htmlspecialchars($film['titre']) ?></h3>
                                
                                <?php if (!empty($film['realisateur'])): ?>
                                    <p class="creator">
                                        <span class="label">Réalisé par</span>
                                        <?= htmlspecialchars($film['realisateur']) ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($film['note_moyenne'])): ?>
                                    <p class="rating"><?= str_repeat('⭐', (int)round($film['note_moyenne'])) ?></p>
                                <?php endif; ?>

                                <div class="card-info">
                                    <?php if (!empty($film['duree'])): ?>
                                        <span>⏱ <?= (int)$film['duree'] ?> min</span>
                                    <?php endif; ?>
                                    <?php if (!empty($film['age_requis'])): ?>
                                        <span>🔞 PEGI <?= (int)$film['age_requis'] ?>+</span>
                                    <?php endif; ?>
                                    <?php if (!empty($film['annee'])): ?>
                                        <span>📅 <?= htmlspecialchars($film['annee']) ?></span>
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

            <button class="scroll-btn right" data-target="films-container">
                <span>›</span>
            </button>
        </div>
    </section>
    <?php else: ?>
        <p class="no-content">Aucun film récent pour le moment.</p>
    <?php endif; ?>

    <!-- Section Livres -->
    <?php if (!empty($livres)): ?>
    <section class="nouveautes-section">
        <h2 class="section-title">
            <span class="icon">📚</span>
            Livres récents
        </h2>

        <div class="scroll-wrapper">
            <button class="scroll-btn left" data-target="livres-container">
                <span>‹</span>
            </button>

            <div class="cards-container" id="livres-container">
                <?php foreach ($livres as $livre): ?>
                    <div class="contSolo">
                        <div class="card">
                            <?php 
                            $imagePath = !empty($livre['image_couverture']) 
                                ? BASE_PATH . '/assets/' . htmlspecialchars($livre['image_couverture'])
                                : BASE_PATH . '/assets/img/no-cover.jpg';
                            ?>

                            <!-- Face avant -->
                            <div class="front" style="background-image: url('<?= $imagePath ?>'); background-size: cover; background-position: center;">
                                <div class="card-overlay">
                                    <h3 class="card-title"><?= htmlspecialchars($livre['titre']) ?></h3>
                                    <?php if (!empty($livre['note_moyenne'])): ?>
                                        <div class="card-rating">
                                            <?= str_repeat('⭐', (int)round($livre['note_moyenne'])) ?>
                                            <span class="rating-number"><?= $livre['note_moyenne'] ?>/5</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Face arrière -->
                            <div class="back book-back">
                                <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                                
                                <?php if (!empty($livre['auteur'])): ?>
                                    <p class="creator">
                                        <span class="label">Par</span>
                                        <?= htmlspecialchars($livre['auteur']) ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($livre['note_moyenne'])): ?>
                                    <p class="rating"><?= str_repeat('⭐', (int)round($livre['note_moyenne'])) ?></p>
                                <?php endif; ?>

                                <div class="card-info">
                                    <?php if (!empty($livre['nb_pages'])): ?>
                                        <span>📄 <?= (int)$livre['nb_pages'] ?> pages</span>
                                    <?php endif; ?>
                                    <?php if (!empty($livre['editeur'])): ?>
                                        <span>🏢 <?= htmlspecialchars($livre['editeur']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($livre['annee'])): ?>
                                        <span>📅 <?= htmlspecialchars($livre['annee']) ?></span>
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

            <button class="scroll-btn right" data-target="livres-container">
                <span>›</span>
            </button>
        </div>
    </section>
    <?php else: ?>
        <p class="no-content">Aucun livre récent pour le moment.</p>
    <?php endif; ?>

</main>

<footer>
    Saunier Enora, Halim Reda, Fakir Adame, 2025
</footer>

<!-- Scripts -->
<script src="<?= BASE_PATH ?>/assets/js/toggleScript.js"></script>
<script src="<?= BASE_PATH ?>/assets/js/global.js"></script>
<script src="<?= BASE_PATH ?>/assets/js/scrollCards.js"></script>

</body>
</html>