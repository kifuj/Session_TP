<?php
    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['Identifiant'];
        $hash = password_hash($_POST['MDP'], PASSWORD_DEFAULT);
        file_put_contents(__DIR__ . '/../data/users.csv', "$id,$hash,user\n", FILE_APPEND);
        header('Location: ../connexion.php');
        exit;
    }
    header('Location: ../inscription_form.php');
    exit;
?>