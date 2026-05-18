<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inscription</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/auth.css">
    </head>
    <body>

        <div class="auth-wrapper">
            <div class="auth-card">

                <p class="auth-label">Nouveau compte</p>
                <h1>Inscription</h1>

                <form action="controllers/inscription.php" method="post">
                    <div class="field">
                        <label for="Identifiant">Identifiant</label>
                        <input type="text" name="Identifiant" id="Identifiant" placeholder="choisissez un identifiant" autocomplete="username">
                    </div>
                    <div class="field">
                        <label for="MDP">Mot de passe</label>
                        <input type="password" name="MDP" id="MDP" placeholder="••••••••" autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-primary auth-submit">Créer le compte</button>
                </form>

                <div class="auth-footer">
                    <span>Déjà un compte ?</span>
                    <a href="connexion.php">Se connecter</a>
                    <a href="index.php">← Retour</a>
                </div>

            </div>
        </div>

    </body>
</html>