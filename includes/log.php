<?php
    function logAuth($identifiant, $succes) {
        $date = date('d/m/Y H:i:s');
        $statut = $succes ? 'SUCCES' : 'ECHEC';
        file_put_contents('../data/log.txt', "[$date] $identifiant : $statut\n", FILE_APPEND);
    }
?>