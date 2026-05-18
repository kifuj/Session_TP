<?php
    session_start();
    $erreur = $_SESSION['erreur'] ?? '';
    unset($_SESSION['erreur']);
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Connexion</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/auth.css">
    </head>
    <body>

        <div class="auth-wrapper">
            <div class="auth-card">

                <p class="auth-label">Authentification</p>
                <h1>Connexion</h1>

                <?php if (!empty($erreur)) : ?>
                    <div class="auth-error">
                        <span>⚠</span>
                        <?= htmlspecialchars($erreur) ?>
                    </div>
                <?php endif; ?>

                <form action="controllers/cnx.php" method="post">
                    <div class="field">
                        <label for="Identifiant">Identifiant</label>
                        <input type="text" name="Identifiant" id="Identifiant" placeholder="votre identifiant" autocomplete="username">
                    </div>
                    <div class="field">
                        <label for="MDP">Mot de passe</label>
                        <input type="password" name="MDP" id="MDP" placeholder="••••••••" autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-primary auth-submit">Se connecter</button>
                </form>

                <div class="auth-footer">
                    <span>Pas encore de compte ?</span>
                    <a href="inscription_form.php">S'inscrire</a>
                    <a href="index.php">← Retour</a>
                </div>

            </div>
        </div>

    </body>
</html>