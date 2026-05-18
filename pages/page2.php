<?php
    require __DIR__ . '/../includes/auth.php';
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Page 2</title>
        <link rel="stylesheet" href="../css/style.css">
        <link rel="stylesheet" href="../css/pages.css">
    </head>
    <body>

        <div class="page-wrapper">

            <header class="topbar">
                <span class="topbar-brand">Main<span>.</span></span>
                <span class="topbar-sep"></span>
                <span class="topbar-page">Page 2</span>
                <nav class="topbar-actions">
                    <a href="../index.php" class="btn btn-ghost">← Retour</a>
                    <a href="../controllers/deconnexion.php" class="btn btn-danger">Déconnexion</a>
                </nav>
            </header>

            <main class="page-content">
                <p class="page-eyebrow">Page protégée</p>
                <h1>Page 2</h1>
                <p class="page-description">Contenu accessible aux utilisateurs connectés.</p>

                <div class="content-block">
                    <p>Contenu de la page 2.</p>
                </div>
            </main>

        </div>

    </body>
</html>