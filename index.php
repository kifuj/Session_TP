<?php session_start(); ?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Accueil</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>

        <div class="home-wrapper">

            
            <header class="home-header">
                <h1>Main</h1>
                <span class="tag">v1.0</span>
                <?php if (isset($_SESSION['connecte'])) : ?>
                    <span class="user-pill">
                        <span class="dot"></span>
                        <?= htmlspecialchars($_SESSION['utilisateur']) ?>
                    </span>
                <?php endif; ?>
            </header>

            
            <nav class="nav-links">
                <a href="pages/page1.php" class="nav-item">
                    Page 1
                    <span class="badge">Protégée</span>
                    <span class="nav-arrow">→</span>
                </a>
                <a href="pages/page2.php" class="nav-item">
                    Page 2
                    <span class="badge">Protégée</span>
                    <span class="nav-arrow">→</span>
                </a>
                <a href="pages/page3.php" class="nav-item admin">
                    Page 3
                    <span class="badge">Admin</span>
                    <span class="nav-arrow">→</span>
                </a>
            </nav>

            
            <footer class="home-footer">
                <?php if (isset($_SESSION['connecte'])) : ?>
                    <a href="controllers/deconnexion.php" class="btn btn-danger">Déconnexion</a>
                <?php else : ?>
                    <a href="connexion.php" class="btn btn-primary">Connexion</a>
                    <a href="inscription_form.php" class="btn btn-outline">Inscription</a>
                <?php endif; ?>
            </footer>

        </div>

    </body>
</html>