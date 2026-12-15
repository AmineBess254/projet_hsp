<?php
require_once '../../auth.php';
require_once '../../bdd/Bdd.php';
require_once '../../modele/Hopital.php';
require_once '../../repository/HopitalRepository.php';

// Seul le gestionnaire peut modifier un hôpital
exigerRole(['gestionnaire']);

if (isset($_POST['id'], $_POST['nom'], $_POST['adresse'])) {

    $hopitalRepository = new HopitalRepository();

    // 1) On récupère l'hôpital actuel
    $hopital = $hopitalRepository->getHopital($_POST['id']);

    if ($hopital != null) {

        // 2) On change son nom et son adresse avec les setters
        $hopital->setNomHopital($_POST['nom']);
        $hopital->setAdresseHopital($_POST['adresse']);

        // 3) On enregistre dans la BDD
        $hopitalRepository->modifierHopital($hopital);

        header('Location: /projet_hsp/public/gestion/gestionHopitaux.php?ok=modifie');
        exit();
    }
}

header('Location: /projet_hsp/public/gestion/gestionHopitaux.php');
exit();
