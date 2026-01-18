<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue - GoonFlix</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/catalogue.css">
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
        <h1 class="page-title">📖 Catalogue complet</h1>
        <p class="page-subtitle">Explorez toute notre collection</p>
    </div>

    <!-- Filtres -->
    <section class="filters-section">
        <div class="filters-container">
            
            <!-- Switch Films / Livres -->
            <div class="type-switch">
                <a href="<?= BASE_PATH ?>/index.php?controller=catalogue&type=films<?= $genre ? '&genre=' . urlencode($genre) : '' ?><?= $annee ? '&annee=' . $annee : '' ?>" 
                   class="switch-btn <?= $type === 'films' ? 'active' : '' ?>">
                    🎬 Films
                </a>
                <a href="<?= BASE_PATH ?>/index.php?controller=catalogue&type=livres<?= $genre ? '&genre=' . urlencode($genre) : '' ?><?= $annee ? '&annee=' . $annee : '' ?>" 
                   class="switch-btn <?= $type === 'livres' ? 'active' : '' ?>">
                    📚 Livres
                </a>
            </div>

            <!-- Formulaire de filtres -->
            <form method="GET" action="<?= BASE_PATH ?>/index.php" class="filters-form">
                <input type="hidden" name="controller" value="catalogue">
                <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">

                <!-- Filtre par genre -->
                <div class="filter-group">
                    <label for="genre">🎭 Genre</label>
                    <select name="genre" id="genre" onchange="this.form.submit()">
                        <option value="">Tous les genres</option>
                        <?php foreach ($genres as $g): ?>
                            <option value="<?= htmlspecialchars($g) ?>" <?= $genre === $g ? 'selected' : '' ?>>
                                <?= htmlspecialchars($g) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filtre par année -->
                <div class="filter-group">
                    <label for="annee">📅 Année</label>
                    <select name="annee" id="annee" onchange="this.form.submit()">
                        <option value="">Toutes les années</option>
                        <?php foreach ($annees as $a): ?>
                            <option value="<?= htmlspecialchars($a) ?>" <?= $annee == $a ? 'selected' : '' ?>>
                                <?= htmlspecialchars($a) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Bouton reset -->
                <?php if ($genre || $annee): ?>
                    <a href="<?= BASE_PATH ?>/index.php?controller=catalogue&type=<?= $type ?>" class="btn-reset">
                        ✖ Réinitialiser
                    </a>
                <?php endif; ?>
            </form>

            <!-- Compteur de résultats -->
            <div class="results-count">
                <?= $count ?> résultat<?= $count > 1 ? 's' : '' ?>
            </div>

        </div>
    </section>

    <!-- Résultats -->
    <?php if (!empty($items)): ?>
    <section class="catalogue-section">
        


            <div class="container" id="catalogue-container">
                <?php foreach ($items as $item): ?>
                    <div class="contSolo">
                        <div class="card">
                            <?php 
                            if ($type === 'films') {
                                $imagePath = !empty($item['image_affiche']) 
                                    ? BASE_PATH . '/assets/' . htmlspecialchars($item['image_affiche'])
                                    : BASE_PATH . '/assets/img/no-poster.jpg';
                                $detailController = 'ShowMovieDetails';
                                $itemId = $item['id_film'];
                            } else {
                                $imagePath = !empty($item['image_couverture']) 
                                    ? BASE_PATH . '/assets/' . htmlspecialchars($item['image_couverture'])
                                    : BASE_PATH . '/assets/img/no-cover.jpg';
                                $detailController = 'ShowBookDetails';
                                $itemId = $item['id_livre'];
                            }
                            ?>

                            <!-- Face avant -->
                            <div class="front" style="background-image: url('<?= $imagePath ?>'); background-size: cover; background-position: center;">
                                <div class="card-overlay">
                                    <h3><?= htmlspecialchars($item['titre']) ?></h3>
                                    <?php if (!empty($item['note_moyenne'])): ?>
                                        <p class="rating"><?= str_repeat('⭐', (int)round($item['note_moyenne'])) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Face arrière -->
                            <div class="back">
                                <h3><?= htmlspecialchars($item['titre']) ?></h3>
                                
                                <?php if ($type === 'films' && !empty($item['realisateur'])): ?>
                                    <p class="creator">Par <?= htmlspecialchars($item['realisateur']) ?></p>
                                <?php elseif ($type === 'livres' && !empty($item['auteur'])): ?>
                                    <p class="creator">Par <?= htmlspecialchars($item['auteur']) ?></p>
                                <?php endif; ?>

                                <?php if (!empty($item['note_moyenne'])): ?>
                                    <p class="rating"><?= str_repeat('⭐', (int)round($item['note_moyenne'])) ?></p>
                                <?php endif; ?>

                                <div class="card-info">
                                    <?php if ($type === 'films'): ?>
                                        <?php if (!empty($item['duree'])): ?>
                                            <span>⏱ <?= (int)$item['duree'] ?> min</span>
                                        <?php endif; ?>
                                        <?php if (!empty($item['age_requis'])): ?>
                                            <span>🔞 PEGI <?= (int)$item['age_requis'] ?>+</span>
                                        <?php endif; ?>
                                        <?php if (!empty($item['annee_production'])): ?>
                                            <span>📅 <?= htmlspecialchars($item['annee_production']) ?></span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <?php if (!empty($item['nb_pages'])): ?>
                                            <span>📄 <?= (int)$item['nb_pages'] ?> pages</span>
                                        <?php endif; ?>
                                        <?php if (!empty($item['editeur'])): ?>
                                            <span>🏢 <?= htmlspecialchars($item['editeur']) ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($item['annee_publication'])): ?>
                                            <span>📅 <?= htmlspecialchars($item['annee_publication']) ?></span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>

                                <form method="GET" action="<?= BASE_PATH ?>/index.php">
                                    <input type="hidden" name="controller" value="<?= $detailController ?>">
                                    <input type="hidden" name="action" value="index">
                                    <input type="hidden" name="id" value="<?= (int)$itemId ?>">
                                    <button type="submit">Voir plus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>




    </section>
    <?php else: ?>
        <p class="no-content">Aucun résultat trouvé avec ces filtres.</p>
    <?php endif; ?>

</main>

<footer>
    Saunier Enora, Halim Reda, Fakir Adame, 2025
</footer>

<!-- Scripts -->

</body>
</html>