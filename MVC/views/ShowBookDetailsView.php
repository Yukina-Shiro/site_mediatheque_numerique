<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($livre['titre'] ?? 'Livre') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/showBookDetails.css">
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


    <?php if (!isset($livre) || empty($livre)): ?>
    <!-- Livre introuvable -->
    <section style="text-align: center; padding: 4rem 2rem;">
        <h1 style="font-size: 3rem; color: var(--accent-color);">📚</h1>
        <h2>Livre introuvable</h2>
        <p>Le livre que vous recherchez n'existe pas ou a été supprimé.</p>
        <a href="<?= BASE_PATH ?>/index.php" class="btn-primary" style="display: inline-block; margin-top: 2rem; padding: 1rem 2rem; text-decoration: none;">
            Retour à l'accueil
        </a>
    </section>
    <?php else: ?>

    <!-- ================== BANNIÈRE AVEC COUVERTURE ================== -->
    <section class="book-banner">
        <?php 
        $coverPath = !empty($livre['image_couverture']) 
            ? BASE_PATH . '/assets/' . htmlspecialchars($livre['image_couverture'])
            : BASE_PATH . '/assets/img/no-cover.jpg';
        ?>
        <div class="banner-overlay" style="background-image: url('<?= $coverPath ?>');"></div>
    </section>

    <!-- ================== INFOS PRINCIPALES ================== -->
    <section class="book-info-section">
        <div class="book-container">
            
            <!-- GAUCHE : Couverture du livre -->
            <div class="book-cover">
                <img src="<?= $coverPath ?>" alt="<?= htmlspecialchars($livre['titre']) ?>">
                
                <!-- Statistiques rapides -->
                <?php if (!empty($stats['moyenne'])): ?>
                    <div class="rating-box">
                        <div class="rating-score"><?= $stats['moyenne'] ?></div>
                        <div class="rating-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?= $i <= round($stats['moyenne']) ? 'filled' : '' ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        <div class="rating-count"><?= $stats['total'] ?> avis</div>
                    </div>
                <?php endif; ?>

                <!-- Boutons d'action -->
                <div class="action-buttons">
                    <form method="POST"
                        action="<?= BASE_PATH ?>/index.php?controller=emprunt&action=add"
                        style="display:inline;">
                        
                        <input type="hidden" name="id_livre" value="<?= $livre['id_livre'] ?>">
                        
                        <button type="submit" class="btn-primary">
                            <span>📖</span> Emprunter
                        </button>
                    </form>
                    <form method="POST"
                        action="<?= BASE_PATH ?>/index.php?controller=favori&action=add"
                        style="display:inline;">
                        
                        <input type="hidden" name="type" value="livre">
                        <input type="hidden" name="id" value="<?= $livre['id_livre'] ?>">

                        <button type="submit" class="btn-secondary">
                            <span>❤</span> Favoris
                        </button>
                    </form>
                </div>
            </div>

            <!-- DROITE : Informations -->
            <div class="book-details">
                <h1 class="book-title"><?= htmlspecialchars($livre['titre']) ?></h1>
                
                <?php if (!empty($livre['sous_titre'])): ?>
                    <p class="book-subtitle"><?= htmlspecialchars($livre['sous_titre']) ?></p>
                <?php endif; ?>

                <!-- Auteurs -->
                <?php if (!empty($auteurs)): ?>
                    <div class="authors">
                        <strong>Par </strong>
                        <?php 
                        $authorNames = array_map(function($a) {
                            return htmlspecialchars($a['prenom'] . ' ' . $a['nom']);
                        }, $auteurs);
                        echo implode(', ', $authorNames);
                        ?>
                    </div>
                <?php endif; ?>

                <!-- Infos rapides -->
                <div class="quick-info">
                    <?php if (!empty($livre['annee_publication'])): ?>
                        <span class="info-badge">📅 <?= htmlspecialchars($livre['annee_publication']) ?></span>
                    <?php endif; ?>
                    
                    <?php if (!empty($livre['nb_pages'])): ?>
                        <span class="info-badge">📄 <?= (int)$livre['nb_pages'] ?> pages</span>
                    <?php endif; ?>
                    
                    <?php if (!empty($livre['editeur'])): ?>
                        <span class="info-badge">🏢 <?= htmlspecialchars($livre['editeur']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Genres -->
                <?php if (!empty($genres)): ?>
                    <div class="genres">
                        <strong>Genres : </strong>
                        <?php foreach ($genres as $genre): ?>
                            <span class="genre-tag"><?= htmlspecialchars($genre['nom_genre']) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Détails supplémentaires -->
                <div class="book-metadata">
                    <?php if (!empty($livre['theme'])): ?>
                        <div class="meta-item">
                            <span class="meta-label">Thème :</span>
                            <span class="meta-value"><?= htmlspecialchars($livre['theme']) ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($livre['langue'])): ?>
                        <div class="meta-item">
                            <span class="meta-label">Langue :</span>
                            <span class="meta-value"><?= htmlspecialchars($livre['langue']) ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($livre['pays'])): ?>
                        <div class="meta-item">
                            <span class="meta-label">Pays :</span>
                            <span class="meta-value"><?= htmlspecialchars($livre['pays']) ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($livre['prix'])): ?>
                        <div class="meta-item">
                            <span class="meta-label">Prix :</span>
                            <span class="meta-value price"><?= number_format($livre['prix'], 2, ',', ' ') ?> €</span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Disponibilité -->
                <?php if (isset($livre['disponible'])): ?>
                    <div class="availability">
                        <?php if ($livre['disponible']): ?>
                            <span class="status available">✓ Disponible à l'emprunt</span>
                        <?php else: ?>
                            <span class="status unavailable">✗ Actuellement indisponible</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <!-- ================== DESCRIPTION / RÉSUMÉ ================== -->
    <?php if (!empty($livre['theme'])): ?>
        <section class="description-section">
            <h2>À propos de ce livre</h2>
            <div class="description-content">
                <p><?= nl2br(htmlspecialchars($livre['theme'])) ?></p>
            </div>
        </section>
    <?php endif; ?>

    <!-- ================== AVIS ET CRITIQUES ================== -->
    <section class="reviews-section">
        <h2>Avis des lecteurs</h2>

        <?php
        // Vérifier si l'utilisateur est connecté et a déjà donné un avis
        $userReview = null;
        if (isset($_SESSION['user'])) {
            require_once __DIR__ . '/../models/Review.php';
            $reviewModel = new Review();
            $userReview = $reviewModel->getUserReview($_SESSION['user']['id'], 'livre', $livre['id_livre']);
        }
        ?>

        <?php if (!empty($avis)): ?>
            <div class="reviews-container">
                <?php foreach ($avis as $review): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <span class="reviewer-name">
                                    <?= htmlspecialchars($review['prenom'] . ' ' . substr($review['nom'], 0, 1) . '.') ?>
                                </span>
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
            <p class="no-reviews">Aucun avis pour le moment. Soyez le premier à partager votre lecture !</p>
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
                    <input type="hidden" name="type" value="livre">
                    <input type="hidden" name="id_livre" value="<?= (int)$livre['id_livre'] ?>">
                    <input type="hidden" name="id_ressource" value="<?= (int)$livre['id_livre'] ?>">
                    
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
                        placeholder="Partagez votre lecture (optionnel)" 
                        rows="5"
                    ><?= $userReview ? htmlspecialchars($userReview['critique']) : '' ?></textarea>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <?= $userReview ? 'Modifier mon avis' : 'Publier mon avis' ?>
                        </button>
                        
                        <?php if ($userReview): ?>
                            <a 
                                href="<?= BASE_PATH ?>/index.php?controller=review&action=delete&type=livre&id=<?= $livre['id_livre'] ?>"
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

    <?php endif; ?>

</main>

<footer>
    Saunier Enora, Halim Reda, Fakir Adame, 2025
</footer>

<!-- Scripts -->
<script src="<?= BASE_PATH ?>/assets/js/toggleScript.js"></script>
<script src="<?= BASE_PATH ?>/assets/js/global.js"></script>

</body>
</html>