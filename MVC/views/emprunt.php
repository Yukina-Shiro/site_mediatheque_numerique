<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Emprunts - GoonFlix</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/emprunt.css">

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
                    👤 Profile 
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
    <div class="emprunt-container">

        <!-- Header -->
        <div class="page-header">
            <h1>📚 Mes Emprunts</h1>
            <p>Gérez vos livres empruntés</p>
        </div>

        <!-- Messages -->
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                ✓ <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                ✗ <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-icon">📖</div>
                <div class="stat-value"><?= count($emprunts) ?></div>
                <div class="stat-label">Total emprunts</div>
            </div>

            <div class="stat-card en-cours">
                <div class="stat-icon">✅</div>
                <div class="stat-value"><?= $nbEnCours ?></div>
                <div class="stat-label">En cours</div>
            </div>

            <div class="stat-card en-retard">
                <div class="stat-icon">⚠️</div>
                <div class="stat-value"><?= $nbEnRetard ?></div>
                <div class="stat-label">En retard</div>
            </div>
        </div>

        <!-- Liste des emprunts -->
        <?php if (!empty($emprunts)): ?>
            <div class="emprunts-list">
                <?php foreach ($emprunts as $emprunt): ?>
                    <div class="emprunt-card <?= htmlspecialchars($emprunt['statut']) ?>">
                        
                        <!-- Image -->
                        <img src="<?= BASE_PATH ?>/assets/<?= htmlspecialchars($emprunt['image_couverture'] ?? 'img/no-cover.jpg') ?>" 
                             alt="<?= htmlspecialchars($emprunt['titre']) ?>" 
                             class="emprunt-image">

                        <!-- Informations -->
                        <div class="emprunt-info">
                            <h3><?= htmlspecialchars($emprunt['titre']) ?></h3>
                            <?php if (!empty($emprunt['auteur'])): ?>
                                <p class="auteur">Par <?= htmlspecialchars($emprunt['auteur']) ?></p>
                            <?php endif; ?>

                            <span class="status-badge <?= htmlspecialchars($emprunt['statut']) ?>">
                                <?php
                                $statusLabels = [
                                    'en_cours' => '✅ En cours',
                                    'en_retard' => '⚠️ En retard',
                                    'rendu' => '✓ Rendu'
                                ];
                                echo $statusLabels[$emprunt['statut']] ?? $emprunt['statut'];
                                ?>
                            </span>

                            <div class="emprunt-details">
                                <div class="detail-item">
                                    <span class="icon">📅</span>
                                    <span>Emprunté le <?= date('d/m/Y', strtotime($emprunt['date_emprunt'])) ?></span>
                                </div>

                                <div class="detail-item">
                                    <span class="icon">🔙</span>
                                    <span>Retour prévu le <?= date('d/m/Y', strtotime($emprunt['date_retour_prevue'])) ?></span>
                                </div>

                                <?php if ($emprunt['date_retour_effective']): ?>
                                    <div class="detail-item">
                                        <span class="icon">✓</span>
                                        <span>Rendu le <?= date('d/m/Y', strtotime($emprunt['date_retour_effective'])) ?></span>
                                    </div>
                                <?php endif; ?>

                                <?php if ($emprunt['statut'] === 'en_cours' && isset($emprunt['jours_restants'])): ?>
                                    <div class="detail-item">
                                        <span class="icon">⏰</span>
                                        <span>
                                            <?php if ($emprunt['jours_restants'] > 0): ?>
                                                <?= $emprunt['jours_restants'] ?> jour(s) restant(s)
                                            <?php else: ?>
                                                Retour aujourd'hui
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if ($emprunt['statut'] === 'en_retard'): ?>
                                <div class="retard-warning">
                                    ⚠️ Ce livre est en retard de <?= abs($emprunt['jours_restants']) ?> jour(s) !
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Actions -->
                        <div class="emprunt-actions">
                            <?php if ($emprunt['statut'] !== 'rendu'): ?>
                                <form method="POST" action="<?= BASE_PATH ?>/index.php?controller=emprunt&action=rendre">
                                    <input type="hidden" name="id_emprunt" value="<?= (int)$emprunt['id_emprunt'] ?>">
                                    <button type="submit" class="btn-rendre" onclick="return confirm('Confirmer le retour de ce livre ?')">
                                        📥 Rendre le livre
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="btn-rendre" disabled>
                                    ✓ Rendu
                                </button>
                            <?php endif; ?>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-emprunts">
                <div class="icon">📚</div>
                <h2>Aucun emprunt</h2>
                <p>Vous n'avez pas encore emprunté de livres.</p>
            </div>
        <?php endif; ?>

    </div>
</main>

<footer>
    Saunier Enora, Halim Reda, Fakir Adame, 2025
</footer>

</body>
</html>