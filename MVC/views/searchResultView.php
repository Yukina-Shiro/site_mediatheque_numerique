<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats de recherche</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php 
    echo "<!-- BASE_PATH = " . (defined('BASE_PATH') ? BASE_PATH : 'NON DEFINI') . " -->\n";
    ?>

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/global.css?v=999999">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/cards.css?v=999999">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/searchResult.css?v=999999">

</head>





<div class="search-overlay" id="searchOverlay"></div>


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

        <h1 style="text-align:center; margin:20px 0;">
            Résultats de la recherche :
        <span style="color: var(--accent-color);"><?= htmlspecialchars($_GET['searchTerm'] ?? '') ?></span>
        </h1>

        <?php if (empty($results)): ?>

            <p style="text-align:center;">Aucun résultat trouvé.</p>

        <?php else: ?>

        <?php
        // Séparation par type
        $films  = [];
        $livres = [];

        foreach ($results as $media) {
            if ($media['type'] === 'film') {
                $films[] = $media;
            } elseif ($media['type'] === 'livre') {
                $livres[] = $media;
            }
        }
        ?>

        <div class="cards-grid">

            <?php if (!empty($livres)): ?>
                <h2 class="section-title">Nos livres</h2>

                <?php foreach ($livres as $media): ?>
                    <div class="contSolo">
                        <div class="card">

                            <?php
                            $imagePath = BASE_PATH . '/assets/' . htmlspecialchars($media['image']);
                            ?>

                            <div
                                class="front"
                                style="background-image:url('<?= $imagePath ?>'); background-size:cover; background-position:center;"
                            >
                                <h1><?= htmlspecialchars($media['titre']) ?></h1>

                                <?php if (!empty($media['etoiles'])): ?>
                                    <p><?= str_repeat('⭐️', (int)$media['etoiles']) ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="back">
                                <h2><?= htmlspecialchars($media['titre']) ?></h2>
                                <p><?= htmlspecialchars($media['createur'] ?? 'Inconnu') ?></p>
                                <p><?= htmlspecialchars($media['annee']) ?></p>
                                
                                <form method="GET" action="<?= BASE_PATH ?>/index.php">
                                    <input type="hidden" name="controller" value="ShowBookDetails">
                                    <input type="hidden" name="id" value="<?= (int)$media['id'] ?>">
                                    <button type="submit">Voir plus</button>
                                </form>


                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>


            <?php if (!empty($films)): ?>
                <h2 class="section-title">Nos films</h2>

                <?php foreach ($films as $media): ?>
                    <div class="contSolo">
                        <div class="card">

                            <?php
                            $imagePath = BASE_PATH . '/assets/' . htmlspecialchars($media['image']);
                            ?>

                            <div
                                class="front"
                                style="background-image:url('<?= $imagePath ?>'); background-size:cover; background-position:center;"
                            >
                                <h1><?= htmlspecialchars($media['titre']) ?></h1>

                                <?php if (!empty($media['etoiles'])): ?>
                                    <p><?= str_repeat('⭐️', (int)$media['etoiles']) ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="back">
                                <h2><?= htmlspecialchars($media['titre']) ?></h2>
                                <p><?= htmlspecialchars($media['createur'] ?? 'Inconnu') ?></p>

                                <?php if (!empty($media['duree'])): ?>
                                    <p><?= (int)$media['duree'] ?> min</p>
                                <?php endif; ?>

                                <?php if (!empty($media['age_requis'])): ?>
                                    <p>PEGI <?= (int)$media['age_requis'] ?></p>
                                <?php endif; ?>

                                <p><?= htmlspecialchars($media['annee']) ?></p>
                                <form method="GET" action="<?= BASE_PATH ?>/index.php">
                                    <input type="hidden" name="controller" value="ShowMovieDetails">
                                    <input type="hidden" name="id" value="<?= (int)$media['id'] ?>">
                                    <button type="submit">Voir plus</button>
                                </form>

                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

        <?php endif; ?>

    </main>
</body>
</html>
