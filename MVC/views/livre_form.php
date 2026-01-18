<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($livre) ? 'Modifier' : 'Ajouter' ?> un livre</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/form.css">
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
<div class="form-container">
    <h1><?= isset($livre) ? '✏️ Modifier' : '➕ Ajouter' ?> un livre</h1>

    <form method="POST" 
          action="<?= BASE_PATH ?>/index.php?controller=bd&action=<?= isset($livre) ? 'updateLivre' : 'storeLivre' ?>" 
          enctype="multipart/form-data"
          id="livre-form">
        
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
            <label for="image_couverture">Couverture du livre (jpg uniquement)</label>
            <?php if (isset($livre) && !empty($livre['image_couverture'])): ?>
                <label>Couverture actuelle du livre : </label>
                <div class="current-image" style="margin-bottom: 10px;">
                    <img src="<?= BASE_PATH . '/assets/' . $livre['image_couverture'] ?>" alt="Couverture actuelle" style="max-width: 200px; display: block; margin-bottom: 5px;">
                    <small>Couverture actuelle : <?= htmlspecialchars(basename($livre['image_couverture'])) ?></small>
                </div>
            <?php endif; ?>
            <input type="file" id="image_couverture" name="image_couverture" accept="image/jpeg">
            <small id="file-name" style="display:block; margin-top:5px; color:#333;">
                Aucun fichier sélectionné
            </small>
            <small style="display: block; margin-top: 5px; color: #666;">Formats acceptés : jpg uniquement. Laissez vide pour conserver la couverture actuelle.</small>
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
        </div>

        <!-- AUTEURS -->
        <div class="form-group">
            <label>Auteurs</label>
            
            <div class="search-add-container">
                <input type="text" 
                       id="search-auteurs" 
                       class="search-input" 
                       placeholder="🔍 Rechercher un auteur..."
                       onkeyup="filterAuteurs()">
                <button type="button" class="btn-add-item" onclick="toggleAuteurForm()">
                    ➕ Ajouter
                </button>
            </div>
            
            <div class="checkbox-group" id="auteurs-list">
                <?php 
                $selectedAuteurs = isset($livre['auteur_ids']) ? explode(',', $livre['auteur_ids']) : [];
                foreach ($auteurs as $auteur): 
                ?>
                    <label class="checkbox-label" data-name="<?= strtolower($auteur['prenom'] . ' ' . $auteur['nom']) ?>">
                        <input type="checkbox" name="auteurs[]" value="<?= $auteur['id_auteur'] ?>"
                               <?= in_array($auteur['id_auteur'], $selectedAuteurs) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
            
            <div id="add-auteur-form" class="add-item-form" style="display: none;">
                <div class="form-row">
                    <input type="text" id="new-auteur-prenom" placeholder="Prénom">
                    <input type="text" id="new-auteur-nom" placeholder="Nom">
                </div>
                <div class="form-actions-inline">
                    <button type="button" class="btn btn-small btn-primary" onclick="addAuteur()">
                        ✓ Ajouter
                    </button>
                    <button type="button" class="btn btn-small btn-secondary" onclick="toggleAuteurForm()">
                        ✗ Annuler
                    </button>
                </div>
                <div id="auteur-message" class="message"></div>
            </div>
        </div>

        <!-- GENRES -->
        <div class="form-group">
            <label>Genres</label>
            
            <div class="search-add-container">
                <input type="text" 
                       id="search-genres" 
                       class="search-input" 
                       placeholder="🔍 Rechercher un genre..."
                       onkeyup="filterGenres()">
                <button type="button" class="btn-add-item" onclick="toggleGenreForm()">
                    ➕ Ajouter
                </button>
            </div>
            
            <div class="checkbox-group" id="genres-list">
                <?php 
                $selectedGenres = isset($livre['genre_ids']) ? explode(',', $livre['genre_ids']) : [];
                foreach ($genres as $genre): 
                ?>
                    <label class="checkbox-label" data-name="<?= strtolower($genre['nom_genre']) ?>">
                        <input type="checkbox" name="genres[]" value="<?= $genre['id_genre'] ?>"
                               <?= in_array($genre['id_genre'], $selectedGenres) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($genre['nom_genre']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
            
            <div id="add-genre-form" class="add-item-form" style="display: none;">
                <input type="text" id="new-genre-nom" placeholder="Nom du genre">
                <div class="form-actions-inline">
                    <button type="button" class="btn btn-small btn-primary" onclick="addGenre()">
                        ✓ Ajouter
                    </button>
                    <button type="button" class="btn btn-small btn-secondary" onclick="toggleGenreForm()">
                        ✗ Annuler
                    </button>
                </div>
                <div id="genre-message" class="message"></div>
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
            <button type="submit" class="btn btn-primary" id="submit-btn">
                <?= isset($livre) ? '💾 Enregistrer' : '➕ Ajouter' ?>
            </button>
            <a href="<?= BASE_PATH ?>/index.php?controller=bd&action=index&type=livres" 
               class="btn btn-secondary">❌ Annuler</a>
        </div>
    </form>
</div>
</main>

<script>
// Upload image
document.getElementById('image_couverture').addEventListener('change', function () {
    const fileNameSpan = document.getElementById('file-name');
    if (this.files && this.files.length > 0) {
        fileNameSpan.textContent = 'Fichier choisi : ' + this.files[0].name;
    } else {
        fileNameSpan.textContent = 'Aucun fichier sélectionné';
    }
});

// Recherche
function filterAuteurs() {
    const searchValue = document.getElementById('search-auteurs').value.toLowerCase();
    const checkboxes = document.querySelectorAll('#auteurs-list .checkbox-label');
    checkboxes.forEach(checkbox => {
        const name = checkbox.getAttribute('data-name');
        checkbox.classList.toggle('hidden', !name.includes(searchValue));
    });
}

function filterGenres() {
    const searchValue = document.getElementById('search-genres').value.toLowerCase();
    const checkboxes = document.querySelectorAll('#genres-list .checkbox-label');
    checkboxes.forEach(checkbox => {
        const name = checkbox.getAttribute('data-name');
        checkbox.classList.toggle('hidden', !name.includes(searchValue));
    });
}

// Toggle forms
function toggleAuteurForm() {
    const form = document.getElementById('add-auteur-form');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

function toggleGenreForm() {
    const form = document.getElementById('add-genre-form');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

// Ajout AJAX
function addAuteur() {
    const prenom = document.getElementById('new-auteur-prenom').value.trim();
    const nom = document.getElementById('new-auteur-nom').value.trim();
    const messageDiv = document.getElementById('auteur-message');
    
    if (!prenom || !nom) {
        messageDiv.textContent = 'Veuillez remplir tous les champs';
        messageDiv.className = 'message error';
        return;
    }
    
    const formData = new FormData();
    formData.append('prenom', prenom);
    formData.append('nom', nom);
    
    fetch('<?= BASE_PATH ?>/index.php?controller=bd&action=addAuteurAjax', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const auteursList = document.getElementById('auteurs-list');
            const newCheckbox = document.createElement('label');
            newCheckbox.className = 'checkbox-label';
            newCheckbox.setAttribute('data-name', (data.prenom + ' ' + data.nom).toLowerCase());
            newCheckbox.innerHTML = `<input type="checkbox" name="auteurs[]" value="${data.id}" checked>${data.fullName}`;
            auteursList.appendChild(newCheckbox);
            
            messageDiv.textContent = 'Auteur ajouté !';
            messageDiv.className = 'message success';
            setTimeout(() => toggleAuteurForm(), 1500);
        } else {
            messageDiv.textContent = data.message;
            messageDiv.className = 'message error';
        }
    })
    .catch(() => {
        messageDiv.textContent = 'Erreur de connexion';
        messageDiv.className = 'message error';
    });
}

function addGenre() {
    const nomGenre = document.getElementById('new-genre-nom').value.trim();
    const messageDiv = document.getElementById('genre-message');
    
    if (!nomGenre) {
        messageDiv.textContent = 'Veuillez entrer un nom';
        messageDiv.className = 'message error';
        return;
    }
    
    const formData = new FormData();
    formData.append('nom_genre', nomGenre);
    
    fetch('<?= BASE_PATH ?>/index.php?controller=bd&action=addGenreAjax', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const genresList = document.getElementById('genres-list');
            const newCheckbox = document.createElement('label');
            newCheckbox.className = 'checkbox-label';
            newCheckbox.setAttribute('data-name', data.nom_genre.toLowerCase());
            newCheckbox.innerHTML = `<input type="checkbox" name="genres[]" value="${data.id}" checked>${data.nom_genre}`;
            genresList.appendChild(newCheckbox);
            
            messageDiv.textContent = 'Genre ajouté !';
            messageDiv.className = 'message success';
            setTimeout(() => toggleGenreForm(), 1500);
        } else {
            messageDiv.textContent = data.message;
            messageDiv.className = 'message error';
        }
    })
    .catch(() => {
        messageDiv.textContent = 'Erreur de connexion';
        messageDiv.className = 'message error';
    });
}

// TEST DU BOUTON PRINCIPAL
document.getElementById('submit-btn').addEventListener('click', function(e) {
    console.log('Bouton cliqué !');
});
</script>

</body>
</html>