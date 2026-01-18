<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil - GoonFlix</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/profile.css">
   
</head>

<body>

<header>
    <div class="header-top">
        <a href="<?= BASE_PATH ?>/index.php?controller=home" class="logo">
            <img src="<?= BASE_PATH ?>/assets/img/logo/GoonFlix.png" alt="Logo">
        </a>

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
    <div class="profile-container">

        <!-- Header du profil -->
        <div class="profile-header">
            <h1>👤 <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></h1>
            <div class="user-role">
                <?php
                $roleLabels = [
                    'utilisateur' => '👤 Utilisateur',
                    'bibliothecaire' => '📚 Bibliothécaire',
                    'admin' => '⚡ Administrateur'
                ];
                echo $roleLabels[$user['role']] ?? $user['role'];
                ?>
            </div>
            <div class="member-since">
                Membre depuis le <?= date('d/m/Y', strtotime($user['date_inscription'])) ?>
            </div>
        </div>

        <!-- Messages de succès/erreur -->
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                ✓ <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                ✗ <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-value"><?= $stats['total_evaluations'] ?></div>
                <div class="stat-label">Évaluations</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">❤️</div>
                <div class="stat-value"><?= $stats['total_favoris'] ?></div>
                <div class="stat-label">Favoris</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div class="stat-value"><?= $stats['films_a_voir'] ?></div>
                <div class="stat-label">À voir</div>
            </div>
        </div>


        <?php if ($role === 'utilisateur'){ ?>
            <!-- Bouton Mes Emprunts -->
            <div style="text-align: center; margin-bottom: 30px;">
                <a href="<?= BASE_PATH ?>/index.php?controller=emprunt" 
                style="display: inline-block; padding: 15px 40px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; text-decoration: none; border-radius: 10px; font-size: 1.2em; font-weight: bold; box-shadow: 0 4px 15px rgba(240, 147, 251, 0.4); transition: all 0.3s ease;"
                onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 6px 20px rgba(240, 147, 251, 0.6)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(240, 147, 251, 0.4)';">
                    📚 Voir mes livres empruntés
                </a>
            </div>
        <?php } ?>


        <!-- Formulaires -->
        <div class="forms-grid">

            <!-- Formulaire d'informations personnelles -->
            <div class="form-section">
                <h2>📝 Informations personnelles</h2>
                <form method="POST" action="<?= BASE_PATH ?>/index.php?controller=profile&action=updateInfo">
                    
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input type="text" 
                               id="nom" 
                               name="nom" 
                               value="<?= htmlspecialchars($user['nom']) ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" 
                               id="prenom" 
                               name="prenom" 
                               value="<?= htmlspecialchars($user['prenom']) ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="<?= htmlspecialchars($user['email']) ?>" 
                               required>
                    </div>

                    <button type="submit" class="btn-submit">
                        Mettre à jour mes informations
                    </button>
                </form>
            </div>

            <!-- Formulaire de changement de mot de passe -->
            <div class="form-section">
                <h2>🔒 Modifier le mot de passe</h2>
                <form method="POST" action="<?= BASE_PATH ?>/index.php?controller=profile&action=updatePassword">
                    
                    <div class="form-group">
                        <label for="current_password">Mot de passe actuel</label>
                        <input type="password" 
                               id="current_password" 
                               name="current_password" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">Nouveau mot de passe</label>
                        <input type="password" 
                               id="new_password" 
                               name="new_password" 
                               minlength="4"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirmer le mot de passe</label>
                        <input type="password" 
                               id="confirm_password" 
                               name="confirm_password" 
                               minlength="4"
                               required>
                    </div>

                    <button type="submit" class="btn-submit">
                        Changer le mot de passe
                    </button>
                </form>
            </div>

        </div>

    </div>
</main>

<footer>
    Saunier Enora, Halim Reda, Fakir Adame, 2025
</footer>

</body>
</html>