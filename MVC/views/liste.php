<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ma liste</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/liste.css">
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

    <h1 class="page-title">📌 Ma liste à voir</h1>

    <?php if (empty($liste)): ?>
        <p class="empty">Votre liste est vide.</p>
    <?php else: ?>

    <div class="liste-grid">

        <?php foreach ($liste as $film): ?>

            <div class="liste-card">

                <div class="liste-image">
                    <?php 
                        $imagePath = !empty($film['image_affiche']) 
                            ? BASE_PATH . '/assets/' . htmlspecialchars($film['image_affiche'])
                            : BASE_PATH . '/assets/img/no-cover.jpg';
                    ?>
                    <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($film['titre']) ?>">
                </div>

                <div class="liste-info">
                    <h2><?= htmlspecialchars($film['titre']) ?></h2>

                    <div class="meta">
                        <?php if ($film['annee_production']): ?>
                            <span><?= $film['annee_production'] ?></span>
                        <?php endif; ?>

                        <?php if ($film['duree']): ?>
                            <span><?= (int)$film['duree'] ?> min</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="liste-actions">

                    <a 
                        href="<?= BASE_PATH ?>/index.php?controller=ShowMovieDetails&action=index&id=<?= $film['id_film'] ?>" 
                        class="btn-view"
                    >
                        👁 Voir
                    </a>

                    <a 
                        href="<?= BASE_PATH ?>/index.php?controller=liste&action=remove&id=<?= $film['id_film'] ?>"
                        class="btn-remove"
                        onclick="return confirm('Retirer de la liste ?')"
                    >
                        🗑 Retirer
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <?php endif; ?>

</main>
</body>
</html>
