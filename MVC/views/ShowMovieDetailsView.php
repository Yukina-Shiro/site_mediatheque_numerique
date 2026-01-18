

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($film['titre'] ?? 'Film') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/showMovieDetails.css">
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
    <!-- ================== BANDE-ANNONCE ================== -->
    <?php if (!empty($film['bande_annonce'])): ?>



        <section class="trailer-section">
            <div class="yt-responsive">


            <iframe
                src="<?= htmlspecialchars($film['bande_annonce_embed']) ?>"
                frameborder="0"
                allowfullscreen
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            ></iframe>
            </div>
        </section>
    <?php endif; ?>

    <!-- ================== INFOS PRINCIPALES ================== -->
    <section class="film-info-section">
        <div class="film-container">
            
            <!-- GAUCHE : Affiche du film -->
            <div class="film-poster">
                <?php 
                $posterPath = !empty($film['image_affiche']) 
                    ? BASE_PATH . '/assets/' . htmlspecialchars($film['image_affiche'])
                    : BASE_PATH . '/assets/img/no-poster.jpg';
                ?>
                <img src="<?= $posterPath ?>" alt="<?= htmlspecialchars($film['titre']) ?>">
                
                <!-- Boutons d'action -->
                <div class="action-buttons">
                    <button  onclick="window.location.href = 'https://senpai-stream.bike';"   class="btn-primary">
                        <span>▶</span> Regarder
                    </button>
                    <form method="POST"
                        action="<?= BASE_PATH ?>/index.php?controller=favori&action=add"
                        style="display:inline;">
                        
                        <input type="hidden" name="type" value="film">
                        <input type="hidden" name="id" value="<?= $film['id_film'] ?>">

                        <button type="submit" class="btn-secondary">
                            <span>❤</span> Favoris
                        </button>
                    </form>
                    <form method="POST"
                        action="<?= BASE_PATH ?>/index.php?controller=liste&action=add"
                        style="display:inline;">
                        
                        <input type="hidden" name="id" value="<?= $film['id_film'] ?>">

                        <button type="submit" class="btn-secondary">
                            ➕ Ma liste
                        </button>
                    </form>
                </div>
            </div>

            <!-- DROITE : Informations -->
            <div class="film-details">
                <h1 class="film-title"><?= htmlspecialchars($film['titre']) ?></h1>
                
                <?php if (!empty($film['sous_titre'])): ?>
                    <p class="film-subtitle"><?= htmlspecialchars($film['sous_titre']) ?></p>
                <?php endif; ?>

                <!-- Infos rapides -->
                <div class="quick-info">
                    <?php if (!empty($film['annee_production'])): ?>
                        <span class="info-badge"><?= htmlspecialchars($film['annee_production']) ?></span>
                    <?php endif; ?>
                    
                    <?php if (!empty($film['duree'])): ?>
                        <span class="info-badge"><?= (int)$film['duree'] ?> min</span>
                    <?php endif; ?>
                    
                    <?php if (!empty($film['age_requis'])): ?>
                        <span class="info-badge age-rating">PEGI <?= (int)$film['age_requis'] ?>+</span>
                    <?php endif; ?>
                    
                    <?php if (isset($film['couleur'])): ?>
                        <span class="info-badge"><?= $film['couleur'] ? 'Couleur' : 'N&B' ?></span>
                    <?php endif; ?>
                </div>

                <!-- Genres -->
                <?php if (!empty($genres)): ?>
                    <div class="genres">
                        <?php foreach ($genres as $genre): ?>
                            <span class="genre-tag"><?= htmlspecialchars($genre['nom_genre']) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Réalisateurs -->
                <?php if (!empty($realisateurs)): ?>
                    <div class="info-line">
                        <strong>Réalisateur<?= count($realisateurs) > 1 ? 's' : '' ?> :</strong>
                        <?php 
                        $reals = array_map(function($r) {
                            return htmlspecialchars($r['prenom'] . ' ' . $r['nom']);
                        }, $realisateurs);
                        echo implode(', ', $reals);
                        ?>
                    </div>
                <?php endif; ?>

                <!-- Acteurs principaux -->
                <?php if (!empty($acteurs)): ?>
                    <div class="info-line">
                        <strong>Avec :</strong>
                        <?php 
                        $actors = array_slice($acteurs, 0, 5);
                        $actorNames = array_map(function($a) {
                            $name = htmlspecialchars($a['prenom'] . ' ' . $a['nom']);
                            $role = !empty($a['role_nom']) ? ' (' . htmlspecialchars($a['role_nom']) . ')' : '';
                            return $name . $role;
                        }, $actors);
                        echo implode(', ', $actorNames);
                        if (count($acteurs) > 5) echo '...';
                        ?>
                    </div>
                <?php endif; ?>

                <!-- Pays et langue -->
                <div class="info-line">
                    <?php if (!empty($film['pays'])): ?>
                        <span><strong>Pays :</strong> <?= htmlspecialchars($film['pays']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($film['langue'])): ?>
                        <span><strong>Langue :</strong> <?= htmlspecialchars($film['langue']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Disponibilité -->
                <?php if (isset($film['disponible'])): ?>
                    <div class="availability">
                        <?php if ($film['disponible']): ?>
                            <span class="status available">✓ Disponible</span>
                        <?php else: ?>
                            <span class="status unavailable">✗ Non disponible</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <!-- ================== SYNOPSIS ================== -->
    <?php if (!empty($film['synopsis'])): ?>
        <section class="synopsis-section">
            <h2>Synopsis</h2>
            <p><?= nl2br(htmlspecialchars($film['synopsis'])) ?></p>
        </section>
    <?php endif; ?>

    <!-- ================== INFOS TECHNIQUES ================== -->
    <?php if (!empty($film['infos_techniques'])): ?>
        <section class="technical-section">
            <h2>Informations techniques</h2>
            <p><?= nl2br(htmlspecialchars($film['infos_techniques'])) ?></p>
        </section>
    <?php endif; ?>

    <!-- ================== CASTING COMPLET ================== -->
    <?php if (!empty($acteurs)): ?>
        <section class="cast-section">
            <h2>Casting</h2>
            <div class="cast-grid">
                <?php foreach ($acteurs as $acteur): ?>
                    <div class="cast-card">
                        <div class="actor-name">
                            <?= htmlspecialchars($acteur['prenom'] . ' ' . $acteur['nom']) ?>
                        </div>
                        <?php if (!empty($acteur['role_nom'])): ?>
                            <div class="actor-role"><?= htmlspecialchars($acteur['role_nom']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- ================== AVIS ET CRITIQUES ================== -->
    <section class="reviews-section">
        <h2>Avis des spectateurs</h2>

        <?php
        // Vérifier si l'utilisateur est connecté et a déjà donné un avis
        $userReview = null;
        if (isset($_SESSION['user'])) {
            require_once __DIR__ . '/../models/Review.php';
            $reviewModel = new Review();
            $userReview = $reviewModel->getUserReview($_SESSION['user']['id'], 'film', $film['id_film']);
        }
        ?>

        <?php if (!empty($avis)): ?>
            <div class="reviews-container">
                <?php foreach ($avis as $review): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <span class="reviewer-name"><?= htmlspecialchars($review['prenom']) ?></span>
                                <span class="review-date">
                                    <?= date('d/m/Y', strtotime($review['date_evaluation'])) ?>
                                </span>
                            </div>
                            <div class="review-rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="star <?= $i <= $review['note'] ? 'filled' : '' ?>">★</span>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <?php if (!empty($review['critique'])): ?>
                            <p class="review-text"><?= nl2br(htmlspecialchars($review['critique'])) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="no-reviews">Aucun avis pour le moment. Soyez le premier à donner votre avis !</p>
        <?php endif; ?>

        <!-- Messages flash -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success']) ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Formulaire d'ajout d'avis -->
        <?php if (isset($_SESSION['user'])): ?>
            <div class="add-review">
                <h3><?= $userReview ? 'Modifier votre avis' : 'Donnez votre avis' ?></h3>
                
                <form method="POST" action="<?= BASE_PATH ?>/index.php?controller=review&action=add">
                    <input type="hidden" name="type" value="film">
                    <input type="hidden" name="id_film" value="<?= (int)$film['id_film'] ?>">
                    
                    <div class="rating-input">
                        <label>Votre note :</label>
                        <div class="stars-input">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input 
                                    type="radio" 
                                    name="note" 
                                    value="<?= $i ?>" 
                                    id="star<?= $i ?>" 
                                    <?= ($userReview && $userReview['note'] == $i) ? 'checked' : '' ?>
                                    required
                                >
                                <label for="star<?= $i ?>">★</label>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <textarea 
                        name="critique" 
                        placeholder="Votre critique (optionnel)" 
                        rows="5"
                    ><?= $userReview ? htmlspecialchars($userReview['critique']) : '' ?></textarea>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <?= $userReview ? 'Modifier mon avis' : 'Publier mon avis' ?>
                        </button>
                        
                        <?php if ($userReview): ?>
                            <a 
                                href="<?= BASE_PATH ?>/index.php?controller=review&action=delete&type=film&id=<?= $film['id_film'] ?>"
                                class="btn-delete"
                                onclick="return confirm('Supprimer votre avis ?')"
                            >
                                Supprimer mon avis
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="login-prompt">
                <p>Vous devez être connecté pour donner votre avis.</p>
                <a href="<?= BASE_PATH ?>/index.php?controller=auth&action=login" class="btn-primary">
                    Se connecter
                </a>
            </div>
        <?php endif; ?>
    </section>

</main>

<footer>
    Saunier Enora, Halim Reda, Fakir Adame, 2025
</footer>

<!-- Scripts -->
<script src="<?= BASE_PATH ?>/assets/js/toggleScript.js"></script>
<script src="<?= BASE_PATH ?>/assets/js/global.js"></script>

</body>
</html>