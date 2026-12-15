<?php
require_once '../../auth.php';
require_once '../../bdd/Bdd.php';
require_once '../../modele/Evenement.php';
require_once '../../repository/EvenementRepository.php';

// Sécurité : seuls les gestionnaires suppriment un événement depuis le tableau de bord
if (!estConnecte() || $_SESSION['role'] != 'gestionnaire') {
    header('Location: /projet_hsp/public/index.php');
    exit;
}

$idEvenement = (int) ($_POST['id_evenement'] ?? 0);

// Les inscriptions et les organisateurs partent avec l'événement (ON DELETE CASCADE dans la base)
(new EvenementRepository())->supprimerEvenement($idEvenement);

header('Location: /projet_hsp/public/gestion/gestionEvenements.php?ok=supprime');
exit;
