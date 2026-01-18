<?php
// ✅ SÉCURITÉ : Initialiser les variables si elles n'existent pas
$type = $type ?? 'livres';
$search = $search ?? '';
$items = $items ?? [];
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de la Base de Données</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/bd.css">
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

<div class="bd-container">
    <h1>📚 Gestion de la Base de Données</h1>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="success-message">
            ✅ <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="error-message">
            ❌ <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Onglets de navigation -->
    <div class="tabs">
        <a href="<?= BASE_PATH ?>/index.php?controller=bd&action=index&type=livres" 
           class="tab <?= $type === 'livres' ? 'active' : '' ?>">
            📖 Livres
        </a>
        <a href="<?= BASE_PATH ?>/index.php?controller=bd&action=index&type=films" 
           class="tab <?= $type === 'films' ? 'active' : '' ?>">
            🎬 Films
        </a>
    </div>

    <!-- Barre d'actions -->
    <div class="action-bar">
        <form method="GET" action="<?= BASE_PATH ?>/index.php" class="search-form">
            <input type="hidden" name="controller" value="bd">
            <input type="hidden" name="action" value="index">
            <input type="hidden" name="type" value="<?= $type ?>">
            <input type="text" name="search" placeholder="🔍 Rechercher..." 
                   value="<?= htmlspecialchars($search ?? '') ?>">
            <button type="submit">Rechercher</button>
            <?php if (!empty($search)): ?>
                <a href="<?= BASE_PATH ?>/index.php?controller=bd&action=index&type=<?= $type ?>" 
                   class="btn-reset">✖ Réinitialiser</a>
            <?php endif; ?>
        </form>

        <?php if ($type === 'livres'): ?>
            <a href="<?= BASE_PATH ?>/index.php?controller=bd&action=createLivre" class="btn btn-add">
                ➕ Ajouter un livre
            </a>
        <?php else: ?>
            <a href="<?= BASE_PATH ?>/index.php?controller=bd&action=createFilm" class="btn btn-add">
                ➕ Ajouter un film
            </a>
        <?php endif; ?>
    </div>

    <!-- Liste des items -->
    <?php if ($type === 'livres'): ?>
        <!-- LIVRES -->
        <div class="items-grid">
            <?php if (empty($items)): ?>
                <p class="no-results">Aucun livre trouvé</p>
            <?php else: ?>
                <?php foreach ($items as $livre): ?>
                    <div class="item-card">
                        <?php if (!empty($livre['image_couverture'])): ?>
                            <img src="<?= BASE_PATH . '/assets/' . htmlspecialchars($livre['image_couverture']) ?>" 
                                 alt="Couverture" class="item-image">
                        <?php else: ?>
                            <div class="item-image-placeholder">📖</div>
                        <?php endif; ?>
                        
                        <div class="item-content">
                            <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                            
                            <?php if (!empty($livre['auteurs'])): ?>
                                <p class="item-meta">
                                    <strong>Auteur(s):</strong> <?= htmlspecialchars($livre['auteurs']) ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($livre['genres'])): ?>
                                <p class="item-meta">
                                    <strong>Genre(s):</strong> <?= htmlspecialchars($livre['genres']) ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($livre['editeur'])): ?>
                                <p class="item-meta">
                                    <strong>Éditeur:</strong> <?= htmlspecialchars($livre['editeur']) ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($livre['annee_publication'])): ?>
                                <p class="item-meta">
                                    <strong>Année:</strong> <?= htmlspecialchars($livre['annee_publication']) ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($livre['nb_pages'])): ?>
                                <p class="item-meta">
                                    <strong>Pages:</strong> <?= htmlspecialchars($livre['nb_pages']) ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($livre['prix'])): ?>
                                <p class="item-meta">
                                    <strong>Prix:</strong> <?= number_format($livre['prix'], 2) ?> €
                                </p>
                            <?php endif; ?>
                            
                            <p class="item-meta">
                                <strong>Disponibilité:</strong> 
                                <span class="badge <?= $livre['disponible'] ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $livre['disponible'] ? '✅ Disponible' : '❌ Indisponible' ?>
                                </span>
                            </p>
                        </div>
                        
                        <div class="item-actions">
                            <a href="<?= BASE_PATH ?>/index.php?controller=bd&action=editLivre&id=<?= $livre['id_livre'] ?>" 
                               class="btn btn-edit">✏️ Modifier</a>
                            
                            <form method="POST" 
                                  action="<?= BASE_PATH ?>/index.php?controller=bd&action=deleteLivre" 
                                  style="display:inline;">
                                <input type="hidden" name="id" value="<?= $livre['id_livre'] ?>">
                                <button type="submit" class="btn btn-delete" 
                                        onclick="return confirm('⚠️ Supprimer ce livre ?')">
                                    🗑️ Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <!-- FILMS -->
        <div class="items-grid">
            <?php if (empty($items)): ?>
                <p class="no-results">Aucun film trouvé</p>
            <?php else: ?>
                <?php foreach ($items as $film): ?>
                    <div class="item-card">
                        <?php if (!empty($film['image_affiche'])): ?>
                            <img src="<?= BASE_PATH . '/assets/' . htmlspecialchars($film['image_affiche']) ?>" 
                                 alt="Affiche" class="item-image">
                        <?php else: ?>
                            <div class="item-image-placeholder">🎬</div>
                        <?php endif; ?>
                        
                        <div class="item-content">
                            <h3><?= htmlspecialchars($film['titre']) ?></h3>
                            
                            <?php if (!empty($film['realisateurs'])): ?>
                                <p class="item-meta">
                                    <strong>Réalisateur(s):</strong> <?= htmlspecialchars($film['realisateurs']) ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($film['acteurs'])): ?>
                                <p class="item-meta">
                                    <strong>Acteur(s):</strong> <?= htmlspecialchars($film['acteurs']) ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($film['genres'])): ?>
                                <p class="item-meta">
                                    <strong>Genre(s):</strong> <?= htmlspecialchars($film['genres']) ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($film['annee_production'])): ?>
                                <p class="item-meta">
                                    <strong>Année:</strong> <?= htmlspecialchars($film['annee_production']) ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($film['duree'])): ?>
                                <p class="item-meta">
                                    <strong>Durée:</strong> <?= htmlspecialchars($film['duree']) ?> min
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($film['age_requis'])): ?>
                                <p class="item-meta">
                                    <strong>Âge requis:</strong> <?= htmlspecialchars($film['age_requis']) ?>+
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($film['synopsis'])): ?>
                                <p class="item-synopsis">
                                    <?= htmlspecialchars(substr($film['synopsis'], 0, 150)) ?>
                                    <?= strlen($film['synopsis']) > 150 ? '...' : '' ?>
                                </p>
                            <?php endif; ?>
                            
                            <p class="item-meta">
                                <strong>Disponibilité:</strong> 
                                <span class="badge <?= $film['disponible'] ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $film['disponible'] ? '✅ Disponible' : '❌ Indisponible' ?>
                                </span>
                            </p>
                        </div>
                        
                        <div class="item-actions">
                            <a href="<?= BASE_PATH ?>/index.php?controller=bd&action=editFilm&id=<?= $film['id_film'] ?>" 
                               class="btn btn-edit">✏️ Modifier</a>
                            
                            <form method="POST" 
                                  action="<?= BASE_PATH ?>/index.php?controller=bd&action=deleteFilm" 
                                  style="display:inline;">
                                <input type="hidden" name="id" value="<?= $film['id_film'] ?>">
                                <button type="submit" class="btn btn-delete" 
                                        onclick="return confirm('⚠️ Supprimer ce film ?')">
                                    🗑️ Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="back-link">
        <a href="<?= BASE_PATH ?>/index.php">← Retour à l'accueil</a>
    </div>
</div>
</main>

</body>
</html>