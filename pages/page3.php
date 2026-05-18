<?php
    session_start();
    if (!isset($_SESSION['connecte']) || $_SESSION['role'] !== 'admin') {
        header('Location: ../index.php');
        exit;
    }
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Page 3 — Admin</title>
        <link rel="stylesheet" href="../css/style.css">
        <link rel="stylesheet" href="../css/pages.css">
    </head>
    <body>

        <div class="page-wrapper">

            <header class="topbar">
                <span class="topbar-brand">Main<span>.</span></span>
                <span class="topbar-sep"></span>
                <span class="topbar-page">Page 3</span>
                <span class="badge-admin">Admin</span>
                <nav class="topbar-actions">
                    <a href="../index.php" class="btn btn-ghost">← Retour</a>
                    <a href="../controllers/deconnexion.php" class="btn btn-danger">Déconnexion</a>
                </nav>
            </header>

            <main class="page-content">
                <p class="page-eyebrow">Accès restreint</p>
                <h1>Page 3</h1>
                <p class="page-description">Zone réservée aux administrateurs.</p>

                <div class="admin-notice">
                    <span class="icon">⚠</span>
                    <div>
                        <strong>Accès administrateur</strong>
                        <p>Cette page est accessible uniquement aux comptes avec le rôle <code>admin</code>.</p>
                    </div>
                </div>

                <div class="content-block">
                    <p>Contenu de la page 3 — administration.</p>
                </div>
            </main>

        </div>

    </body>
</html>