<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes favoris</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/favori.css">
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

    <h1 class="page-title">⭐ Mes favoris</h1>

    <?php if (empty($favoris)): ?>
        <p class="empty">Vous n'avez encore aucun favori.</p>
    <?php else: ?>

    <div class="favoris-list">

        <?php foreach ($favoris as $fav): ?>

            <?php
                // Détermination du type
                $type = $fav['type_ressource'];

                if ($type === 'film') {
                    $titre = $fav['film_titre'];
                    $image = $fav['film_image'];
                    $annee = $fav['film_annee'] ?? null;
                    $detailController = 'ShowMovieDetails';
                } elseif ($type === 'livre') {
                    $titre = $fav['livre_titre'];
                    $image = $fav['livre_image'];
                    $annee = $fav['livre_annee'] ?? null;
                    $detailController = 'ShowBookDetails';
                } else {
                    continue; // sécurité
                }

                // Vérification que l'ID existe bien
                if (!isset($fav['id']) || empty($fav['id'])) {
                    error_log("ERREUR: ID manquant pour favori type=$type");
                    continue;
                }

                $itemId = (int)$fav['id'];
            ?>

            <div class="favori-card">

                <div class="favori-image">
                    <?php 
                    $imagePath = !empty($image) 
                        ? BASE_PATH . '/assets/' . htmlspecialchars($image)
                        : BASE_PATH . '/assets/img/no-cover.jpg';
                    ?>
                    <img
                        src="<?= $imagePath ?>"
                        alt="<?= htmlspecialchars($titre ?? 'Sans titre') ?>"
                    >
                </div>

                <div class="favori-info">
                    <h2><?= htmlspecialchars($titre ?? 'Sans titre') ?></h2>
                    
                    <div class="favori-meta">
                        <span class="type-badge <?= $type ?>"><?= strtoupper($type) ?></span>
                        <?php if ($annee): ?>
                            <span class="year"><?= htmlspecialchars($annee) ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if ($type === 'film' && !empty($fav['film_duree'])): ?>
                        <span class="duration"><?= (int)$fav['film_duree'] ?> min</span>
                    <?php endif; ?>
                </div>

                <div class="favori-actions">
                    
                    <!-- Bouton Voir les détails -->
                    <a 
                        href="<?= BASE_PATH ?>/index.php?controller=<?= $detailController ?>&action=index&id=<?= $itemId ?>" 
                        class="btn-detail"
                    >
                        <span>👁</span> Voir
                    </a>

                    <!-- Bouton Supprimer -->
                    <a 
                        class="btn-remove"
                        href="<?= BASE_PATH ?>/index.php?controller=favori&action=remove&type=<?= $type ?>&id=<?= $itemId ?>"
                        onclick="return confirm('Supprimer ce favori ?')"
                    >
                        <span>🗑</span> Supprimer
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <?php endif; ?>

</main>
</body>
</html>
