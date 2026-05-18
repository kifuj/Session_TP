<?php
    session_start();
    require __DIR__ . '/../includes/log.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $lignes = file(__DIR__ . '/../data/users.csv', FILE_IGNORE_NEW_LINES);
        foreach ($lignes as $ligne) {
            [$id, $hash, $role] = explode(',', $ligne);
            if ($_POST['Identifiant'] === $id && password_verify($_POST['MDP'], $hash)) {
                $_SESSION['connecte'] = true;
                $_SESSION['role'] = $role;
                $_SESSION['utilisateur'] = $id;
                logAuth($id, true);
                header('Location: ../index.php');
                exit;
            }
        }
        logAuth($_POST['Identifiant'], false);
        $_SESSION['erreur'] = "Identifiants incorrects";
        header('Location: ../connexion.php');
        exit;
    }
    header('Location: ../connexion.php');
    exit;
?>