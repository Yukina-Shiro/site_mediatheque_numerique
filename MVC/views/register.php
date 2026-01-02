<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/auth.css">
</head>
<body>

<div class="auth-container">
    <h1>Inscription</h1>

    <form method="POST" action="<?= BASE_PATH ?>/index.php?controller=auth&action=store">
        <div class="field">
            <label>Nom</label>
            <input type="text" name="nom" required>
        </div>

        <div class="field">
            <label>Prénom</label>
            <input type="text" name="prenom" required>
        </div>

        <div class="field">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="field">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Créer le compte</button>
    </form>

    <p class="switch">
        Déjà un compte ?
        <a href="<?= BASE_PATH ?>/index.php?controller=auth&action=login">Se connecter</a>
    </p>
</div>

</body>
</html>
