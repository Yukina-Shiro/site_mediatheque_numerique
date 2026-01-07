<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($livre) ? 'Modifier' : 'Ajouter' ?> un livre</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/form.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/global.css">
</head>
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
            <a href="<?= BASE_PATH ?>/index.php?controller=admin&action=bd" class="btn btnBD">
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

<body>
<main>

<div class="form-container">
    <h1><?= isset($livre) ? '✏️ Modifier' : '➕ Ajouter' ?> un livre</h1>

    <form method="POST" action="<?= BASE_PATH ?>/index.php?controller=bd&action=<?= isset($livre) ? 'updateLivre' : 'storeLivre' ?>">
        
        <?php if (isset($livre)): ?>
            <input type="hidden" name="id_livre" value="<?= $livre['id_livre'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" id="titre" name="titre" 
                   value="<?= htmlspecialchars($livre['titre'] ?? '') ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="editeur">Éditeur</label>
                <input type="text" id="editeur" name="editeur" 
                       value="<?= htmlspecialchars($livre['editeur'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="annee_publication">Année de publication</label>
                <input type="number" id="annee_publication" name="annee_publication" 
                       min="1000" max="2100"
                       value="<?= htmlspecialchars($livre['annee_publication'] ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="prix">Prix (€)</label>
                <input type="number" id="prix" name="prix" step="0.01" min="0"
                       value="<?= htmlspecialchars($livre['prix'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="nb_pages">Nombre de pages</label>
                <input type="number" id="nb_pages" name="nb_pages" min="1"
                       value="<?= htmlspecialchars($livre['nb_pages'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="image_couverture">URL de l'image de couverture</label>
            <input type="url" id="image_couverture" name="image_couverture" 
                   value="<?= htmlspecialchars($livre['image_couverture'] ?? '') ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="theme">Thème</label>
                <input type="text" id="theme" name="theme" 
                       value="<?= htmlspecialchars($livre['theme'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="pays">Pays</label>
                <input type="text" id="pays" name="pays" 
                       value="<?= htmlspecialchars($livre['pays'] ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="langue">Langue</label>
                <input type="text" id="langue" name="langue" 
                       value="<?= htmlspecialchars($livre['langue'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="sous_titre">Sous-titre</label>
                <input type="text" id="sous_titre" name="sous_titre" 
                       value="<?= htmlspecialchars($livre['sous_titre'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Auteurs</label>
            <div class="checkbox-group">
                <?php 
                $selectedAuteurs = isset($livre['auteur_ids']) ? explode(',', $livre['auteur_ids']) : [];
                foreach ($auteurs as $auteur): 
                ?>
                    <label class="checkbox-label">
                        <input type="checkbox" name="auteurs[]" value="<?= $auteur['id_auteur'] ?>"
                               <?= in_array($auteur['id_auteur'], $selectedAuteurs) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-group">
            <label>Genres</label>
            <div class="checkbox-group">
                <?php 
                $selectedGenres = isset($livre['genre_ids']) ? explode(',', $livre['genre_ids']) : [];
                foreach ($genres as $genre): 
                ?>
                    <label class="checkbox-label">
                        <input type="checkbox" name="genres[]" value="<?= $genre['id_genre'] ?>"
                               <?= in_array($genre['id_genre'], $selectedGenres) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($genre['nom_genre']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="disponible" value="1"
                       <?= isset($livre) ? ($livre['disponible'] ? 'checked' : '') : 'checked' ?>>
                Disponible
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <?= isset($livre) ? '💾 Enregistrer' : '➕ Ajouter' ?>
            </button>
            <a href="<?= BASE_PATH ?>/index.php?controller=bd&action=index&type=livres" 
               class="btn btn-secondary">❌ Annuler</a>
        </div>
    </form>
</div>
</main>

</body>
</html>