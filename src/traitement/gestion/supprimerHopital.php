<?php
require_once '../../auth.php';
require_once '../../bdd/Bdd.php';
require_once '../../modele/Hopital.php';
require_once '../../repository/HopitalRepository.php';

// Seul le gestionnaire peut supprimer un hôpital
exigerRole(['gestionnaire']);

if (isset($_GET['id'])) {

    $hopitalRepository = new HopitalRepository();

    try {
        // On ESSAIE de supprimer l'hôpital
        $hopitalRepository->supprimerHopital($_GET['id']);

        header('Location: /projet_hsp/public/gestion/gestionHopitaux.php?ok=supprime');
        exit();

    } catch (PDOException $e) {
        // MySQL a REFUSÉ : un médecin travaille encore dans cet hôpital
        header('Location: /projet_hsp/public/gestion/gestionHopitaux.php?erreur=utilise');
        exit();
    }
}

header('Location: /projet_hsp/public/gestion/gestionHopitaux.php');
exit();
