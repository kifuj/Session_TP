<?php
    session_start();
    if (!isset($_SESSION['connecte'])) {
        header('Location: ../connexion.php');
        exit;
    }
?>  