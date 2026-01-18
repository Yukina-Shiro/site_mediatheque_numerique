<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs - Admin</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/admin.css">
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

<div class="admin-container">
    <h1>📊 Gestion des utilisateurs</h1>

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

    <!-- Barre de recherche -->
    <div class="search-bar">
        <form method="GET" action="<?= BASE_PATH ?>/index.php">
            <input type="hidden" name="controller" value="admin">
            <input type="hidden" name="action" value="users">
            <input type="text" name="search" placeholder="🔍 Rechercher par nom, prénom ou email..." 
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <button type="submit">Rechercher</button>
            <?php if (isset($_GET['search'])): ?>
                <a href="<?= BASE_PATH ?>/index.php?controller=admin&action=users" class="btn-reset">✖ Réinitialiser</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Statistiques -->
    <div class="stats">
        <div class="stat-box">
            <h3><?= count($users) ?></h3>
            <p>Utilisateurs</p>
        </div>
        <div class="stat-box">
            <h3><?= count(array_filter($users, fn($u) => $u['role'] === 'admin')) ?></h3>
            <p>Admins</p>
        </div>
        <div class="stat-box">
            <h3><?= count(array_filter($users, fn($u) => $u['role'] === 'bibliothecaire')) ?></h3>
            <p>Bibliothécaires</p>
        </div>
        <div class="stat-box">
            <h3><?= count(array_filter($users, fn($u) => $u['banni'] == 1)) ?></h3>
            <p>Bannis</p>
        </div>
    </div>

    <!-- Tableau des utilisateurs -->
    <div class="table-container">
        <table class="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Inscription</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Aucun utilisateur trouvé</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr class="<?= $user['banni'] == 1 ? 'banned-row' : '' ?>">
                            <td><?= htmlspecialchars($user['id_utilisateur']) ?></td>
                            <td><?= htmlspecialchars($user['nom']) ?></td>
                            <td><?= htmlspecialchars($user['prenom']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="badge badge-<?= $user['role'] ?>">
                                    <?php 
                                    $roleLabels = [
                                        'admin' => '👑 Admin',
                                        'bibliothecaire' => '📚 Bibliothécaire',
                                        'utilisateur' => '👤 Utilisateur'
                                    ];
                                    echo $roleLabels[$user['role']];
                                    ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($user['date_inscription'])) ?></td>
                            <td>
                                <?php if ($user['banni'] == 1): ?>
                                    <span class="status banned">🚫 Banni</span>
                                <?php else: ?>
                                    <span class="status active">✅ Actif</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions">
                                <?php if ($user['id_utilisateur'] !== $_SESSION['user']['id']): ?>
                                    <!-- Ban/Unban -->
                                    <?php if ($user['banni'] == 0): ?>
                                        <form method="POST" action="<?= BASE_PATH ?>/index.php?controller=admin&action=banUser" style="display:inline;">
                                            <input type="hidden" name="user_id" value="<?= $user['id_utilisateur'] ?>">
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('⚠️ Bannir <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?> ?')">🚫 Bannir</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" action="<?= BASE_PATH ?>/index.php?controller=admin&action=unBanUser" style="display:inline;">
                                            <input type="hidden" name="user_id" value="<?= $user['id_utilisateur'] ?>">
                                            <button type="submit" class="btn btn-success">✅ Débannir</button>
                                        </form>
                                    <?php endif; ?>

                                    <!-- Changement de rôle -->
                                    <?php if ($user['role'] === 'utilisateur'): ?>
                                        <form method="POST" action="<?= BASE_PATH ?>/index.php?controller=admin&action=upgradeUserAdmin" style="display:inline;">
                                            <input type="hidden" name="user_id" value="<?= $user['id_utilisateur'] ?>">
                                            <button type="submit" class="btn btn-primary" onclick="return confirm('Promouvoir en Admin ?')">👑 Admin</button>
                                        </form>
                                        <form method="POST" action="<?= BASE_PATH ?>/index.php?controller=admin&action=upgradeUserbibliothecaire" style="display:inline;">
                                            <input type="hidden" name="user_id" value="<?= $user['id_utilisateur'] ?>">
                                            <button type="submit" class="btn btn-info" onclick="return confirm('Promouvoir en Bibliothécaire ?')">📚 Biblio</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" action="<?= BASE_PATH ?>/index.php?controller=admin&action=unUpgradeUser" style="display:inline;">
                                            <input type="hidden" name="user_id" value="<?= $user['id_utilisateur'] ?>">
                                            <button type="submit" class="btn btn-warning" onclick="return confirm('Rétrograder en Utilisateur ?')">⬇️ Utilisateur</button>
                                        </form>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge badge-self">C'est vous !</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="back-link">
        <a href="<?= BASE_PATH ?>/index.php">← Retour à l'accueil</a>
    </div>
</div>
</main>

</body>
</html>