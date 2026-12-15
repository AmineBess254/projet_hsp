<?php
require_once '../../auth.php';                          // AJOUT : pour exigerRole
require_once '../../bdd/Bdd.php';
require_once '../../modele/Hopital.php';
require_once '../../repository/HopitalRepository.php';

// AJOUT : seul le gestionnaire peut ajouter un hôpital
exigerRole(['gestionnaire']);

if (isset($_POST['nom'], $_POST['adresse'])) {

    $hopital = new Hopital(null, $_POST['nom'], $_POST['adresse']);

    $hopitalRepository = new HopitalRepository();
    $hopitalRepository->ajouterHopital($hopital);
}

// AJOUT : on revient sur la page des hôpitaux
header('Location: /projet_hsp/public/gestion/gestionHopitaux.php');
exit();