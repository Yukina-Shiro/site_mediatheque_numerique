<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($film) ? 'Modifier' : 'Ajouter' ?> un film</title>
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
    <h1><?= isset($film) ? '✏️ Modifier' : '➕ Ajouter' ?> un film</h1>
    
    <form method="POST" 
          action="<?= BASE_PATH ?>/index.php?controller=bd&action=<?= isset($film) ? 'updateFilm' : 'storeFilm' ?>" 
          enctype="multipart/form-data"
          id="film-form">
        
        <?php if (isset($film)): ?>
            <input type="hidden" name="id_film" value="<?= $film['id_film'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" id="titre" name="titre" 
                   value="<?= htmlspecialchars($film['titre'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="synopsis">Synopsis</label>
            <textarea id="synopsis" name="synopsis" rows="4"><?= htmlspecialchars($film['synopsis'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label for="infos_techniques">Informations techniques</label>
            <textarea id="infos_techniques" name="infos_techniques" rows="3"><?= htmlspecialchars($film['infos_techniques'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="annee_production">Année de production</label>
                <input type="number" id="annee_production" name="annee_production" 
                       min="1888" max="2100"
                       value="<?= htmlspecialchars($film['annee_production'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="duree">Durée (minutes)</label>
                <input type="number" id="duree" name="duree" min="1"
                       value="<?= htmlspecialchars($film['duree'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="age_requis">Âge requis</label>
                <input type="number" id="age_requis" name="age_requis" min="0" max="18"
                       value="<?= htmlspecialchars($film['age_requis'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="image_affiche">Affiche du film (jpg uniquement)</label>
            <?php if (isset($film) && !empty($film['image_affiche'])): ?>
                <label>Affiche actuelle du film : </label>
                <div class="current-image" style="margin-bottom: 10px;">
                    <img src="<?= BASE_PATH . '/assets/' . $film['image_affiche'] ?>" alt="Affiche actuelle" style="max-width: 200px; display: block; margin-bottom: 5px;">
                    <small>Affiche actuelle : <?= htmlspecialchars(basename($film['image_affiche'])) ?></small>
                </div>
            <?php endif; ?>
            <input type="file" id="image_affiche" name="image_affiche" accept="image/jpeg">
            <small id="file-name" style="display:block; margin-top:5px; color:#333;">
                Aucun fichier sélectionné
            </small>
            <small style="display: block; margin-top: 5px; color: #666;">Formats acceptés : jpg uniquement. Laissez vide pour conserver l'affiche actuelle.</small>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="theme">Thème</label>
                <input type="text" id="theme" name="theme" 
                       value="<?= htmlspecialchars($film['theme'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="pays">Pays</label>
                <input type="text" id="pays" name="pays" 
                       value="<?= htmlspecialchars($film['pays'] ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="langue">Langue</label>
                <input type="text" id="langue" name="langue" 
                       value="<?= htmlspecialchars($film['langue'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="sous_titre">Sous-titre</label>
                <input type="text" id="sous_titre" name="sous_titre" 
                       value="<?= htmlspecialchars($film['sous_titre'] ?? '') ?>">
            </div>
        </div>

        <!-- RÉALISATEURS -->
        <div class="form-group">
            <label>Réalisateurs</label>
            
            <div class="search-add-container">
                <input type="text" 
                       id="search-realisateurs" 
                       class="search-input" 
                       placeholder="🔍 Rechercher un réalisateur..."
                       onkeyup="filterRealisateurs()">
                <button type="button" class="btn-add-item" onclick="toggleRealisateurForm()">
                    ➕ Ajouter
                </button>
            </div>
            
            <div class="checkbox-group" id="realisateurs-list">
                <?php 
                $selectedRealisateurs = isset($film['realisateur_ids']) ? explode(',', $film['realisateur_ids']) : [];
                foreach ($realisateurs as $realisateur): 
                ?>
                    <label class="checkbox-label" data-name="<?= strtolower($realisateur['prenom'] . ' ' . $realisateur['nom']) ?>">
                        <input type="checkbox" name="realisateurs[]" value="<?= $realisateur['id_realisateur'] ?>"
                               <?= in_array($realisateur['id_realisateur'], $selectedRealisateurs) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($realisateur['prenom'] . ' ' . $realisateur['nom']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
            
            <div id="add-realisateur-form" class="add-item-form" style="display: none;">
                <div class="form-row">
                    <input type="text" id="new-realisateur-prenom" placeholder="Prénom">
                    <input type="text" id="new-realisateur-nom" placeholder="Nom">
                </div>
                <div class="form-actions-inline">
                    <button type="button" class="btn btn-small btn-primary" onclick="addRealisateur()">
                        ✓ Ajouter
                    </button>
                    <button type="button" class="btn btn-small btn-secondary" onclick="toggleRealisateurForm()">
                        ✗ Annuler
                    </button>
                </div>
                <div id="realisateur-message" class="message"></div>
            </div>
        </div>

        <!-- ACTEURS -->
        <div class="form-group">
            <label>Acteurs</label>
            
            <div class="search-add-container">
                <input type="text" 
                       id="search-acteurs" 
                       class="search-input" 
                       placeholder="🔍 Rechercher un acteur..."
                       onkeyup="filterActeurs()">
                <button type="button" class="btn-add-item" onclick="toggleActeurForm()">
                    ➕ Ajouter
                </button>
            </div>
            
            <div class="checkbox-group scrollable" id="acteurs-list">
                <?php 
                $selectedActeurs = isset($film['acteur_ids']) ? explode(',', $film['acteur_ids']) : [];
                foreach ($acteurs as $acteur): 
                ?>
                    <label class="checkbox-label" data-name="<?= strtolower($acteur['prenom'] . ' ' . $acteur['nom']) ?>">
                        <input type="checkbox" name="acteurs[]" value="<?= $acteur['id_acteur'] ?>"
                               <?= in_array($acteur['id_acteur'], $selectedActeurs) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($acteur['prenom'] . ' ' . $acteur['nom']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
            
            <div id="add-acteur-form" class="add-item-form" style="display: none;">
                <div class="form-row">
                    <input type="text" id="new-acteur-prenom" placeholder="Prénom">
                    <input type="text" id="new-acteur-nom" placeholder="Nom">
                </div>
                <div class="form-actions-inline">
                    <button type="button" class="btn btn-small btn-primary" onclick="addActeur()">
                        ✓ Ajouter
                    </button>
                    <button type="button" class="btn btn-small btn-secondary" onclick="toggleActeurForm()">
                        ✗ Annuler
                    </button>
                </div>
                <div id="acteur-message" class="message"></div>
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
                $selectedGenres = isset($film['genre_ids']) ? explode(',', $film['genre_ids']) : [];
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
                <input type="checkbox" name="couleur" value="1"
                       <?= isset($film) ? ($film['couleur'] ? 'checked' : '') : 'checked' ?>>
                Film en couleur
            </label>
        </div>

        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="disponible" value="1"
                       <?= isset($film) ? ($film['disponible'] ? 'checked' : '') : 'checked' ?>>
                Disponible
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary" id="submit-btn">
                <?= isset($film) ? '💾 Enregistrer' : '➕ Ajouter' ?>
            </button>
            <a href="<?= BASE_PATH ?>/index.php?controller=bd&action=index&type=films" 
               class="btn btn-secondary">❌ Annuler</a>
        </div>
    </form>
</div>
</main>

<script>
// Upload image
document.getElementById('image_affiche').addEventListener('change', function () {
    const fileNameSpan = document.getElementById('file-name');
    if (this.files && this.files.length > 0) {
        fileNameSpan.textContent = 'Fichier choisi : ' + this.files[0].name;
    } else {
        fileNameSpan.textContent = 'Aucun fichier sélectionné';
    }
});

// Recherche
function filterRealisateurs() {
    const searchValue = document.getElementById('search-realisateurs').value.toLowerCase();
    const checkboxes = document.querySelectorAll('#realisateurs-list .checkbox-label');
    checkboxes.forEach(checkbox => {
        const name = checkbox.getAttribute('data-name');
        checkbox.classList.toggle('hidden', !name.includes(searchValue));
    });
}

function filterActeurs() {
    const searchValue = document.getElementById('search-acteurs').value.toLowerCase();
    const checkboxes = document.querySelectorAll('#acteurs-list .checkbox-label');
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
function toggleRealisateurForm() {
    const form = document.getElementById('add-realisateur-form');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

function toggleActeurForm() {
    const form = document.getElementById('add-acteur-form');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

function toggleGenreForm() {
    const form = document.getElementById('add-genre-form');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

// Ajout AJAX
function addRealisateur() {
    const prenom = document.getElementById('new-realisateur-prenom').value.trim();
    const nom = document.getElementById('new-realisateur-nom').value.trim();
    const messageDiv = document.getElementById('realisateur-message');
    
    if (!prenom || !nom) {
        messageDiv.textContent = 'Veuillez remplir tous les champs';
        messageDiv.className = 'message error';
        return;
    }
    
    const formData = new FormData();
    formData.append('prenom', prenom);
    formData.append('nom', nom);
    
    fetch('<?= BASE_PATH ?>/index.php?controller=bd&action=addRealisateurAjax', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const realisateursList = document.getElementById('realisateurs-list');
            const newCheckbox = document.createElement('label');
            newCheckbox.className = 'checkbox-label';
            newCheckbox.setAttribute('data-name', (data.prenom + ' ' + data.nom).toLowerCase());
            newCheckbox.innerHTML = `<input type="checkbox" name="realisateurs[]" value="${data.id}" checked>${data.fullName}`;
            realisateursList.appendChild(newCheckbox);
            
            messageDiv.textContent = 'Réalisateur ajouté !';
            messageDiv.className = 'message success';
            setTimeout(() => toggleRealisateurForm(), 1500);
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

function addActeur() {
    const prenom = document.getElementById('new-acteur-prenom').value.trim();
    const nom = document.getElementById('new-acteur-nom').value.trim();
    const messageDiv = document.getElementById('acteur-message');
    
    if (!prenom || !nom) {
        messageDiv.textContent = 'Veuillez remplir tous les champs';
        messageDiv.className = 'message error';
        return;
    }
    
    const formData = new FormData();
    formData.append('prenom', prenom);
    formData.append('nom', nom);
    
    fetch('<?= BASE_PATH ?>/index.php?controller=bd&action=addActeurAjax', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const acteursList = document.getElementById('acteurs-list');
            const newCheckbox = document.createElement('label');
            newCheckbox.className = 'checkbox-label';
            newCheckbox.setAttribute('data-name', (data.prenom + ' ' + data.nom).toLowerCase());
            newCheckbox.innerHTML = `<input type="checkbox" name="acteurs[]" value="${data.id}" checked>${data.fullName}`;
            acteursList.appendChild(newCheckbox);
            
            messageDiv.textContent = 'Acteur ajouté !';
            messageDiv.className = 'message success';
            setTimeout(() => toggleActeurForm(), 1500);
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