<?php
require_once '../../auth.php';
require_once '../../bdd/Bdd.php';
require_once '../../modele/Evenement.php';
require_once '../../repository/EvenementRepository.php';
require_once '../../modele/Utilisateurs.php';                 // pour retrouver l'email de l'inscrit
require_once '../../repository/UtilisateursRepository.php';
require_once '../../lib/envoyerMail.php';                     // outil commun d'envoi de mail

$idEvenement = (int) ($_POST['id_evenement'] ?? 0);
$action = $_POST['action'] ?? '';
$fiche = '/projet_hsp/public/evenement/evenement.php?id=' . $idEvenement;

// Pas connecté -> connexion
if (!estConnecte()) {
    header('Location: /projet_hsp/public/compte/connexion.php');
    exit;
}

$evenementRepository = new EvenementRepository();
$evenement = $evenementRepository->getEvenement($idEvenement);
if ($evenement == null) {
    header('Location: /projet_hsp/public/evenement/listeEvenements.php');
    exit;
}

// Les gestionnaires ne s'inscrivent pas, les organisateurs non plus (à leur propre événement)
if ($_SESSION['role'] == 'gestionnaire' || $evenementRepository->estOrganisateur($idEvenement, $_SESSION['id_utilisateur'])) {
    header('Location: ' . $fiche);
    exit;
}

// Pas d'inscription ni de désinscription une fois l'événement passé
if ($evenement->estPasse()) {
    header('Location: ' . $fiche . '&erreur=passe');
    exit;
}

if ($action == 'inscrire') {
    $resultat = $evenementRepository->inscrire($idEvenement, $_SESSION['id_utilisateur']);
    if ($resultat == 'ok') {
        // ===== Email de confirmation d'inscription =====
        $utilisateursRepository = new UtilisateursRepository();
        $utilisateur = $utilisateursRepository->getUtilisateurParId($_SESSION['id_utilisateur']);

        if ($utilisateur != null) {
            $sujet = "Confirmation de votre inscription : " . $evenement->getTitreEvenement();

            $message = "Bonjour " . $utilisateur->getPrenom() . ",\n\n"
                . "Votre inscription à l'événement \"" . $evenement->getTitreEvenement() . "\" est bien confirmée.\n\n"
                . "Date : " . date('d/m/Y', strtotime($evenement->getDateEvenement())) . "\n"
                . "Adresse : " . $evenement->getAdresseEvenement() . "\n";

            if ($evenement->getElementRequisEvenement() != '') {
                $message .= "À prévoir : " . $evenement->getElementRequisEvenement() . "\n";
            }

            $message .= "\nSi vous ne pouvez plus venir, pensez à vous désinscrire depuis la page de l'événement sur HSP.\n\n"
                . "À bientôt,\nL'équipe HSP";

            // Si le mail échoue, l'inscription reste valide : on ne bloque pas l'utilisateur
            envoyerMail($utilisateur->getEmail(), $sujet, $message);
        }

        header('Location: ' . $fiche . '&ok=inscrit');
    } else {
        header('Location: ' . $fiche . '&erreur=' . $resultat);
    }
    exit;
}

if ($action == 'desinscrire') {
    $evenementRepository->desinscrire($idEvenement, $_SESSION['id_utilisateur']);
    header('Location: ' . $fiche . '&ok=desinscrit');
    exit;
}

header('Location: ' . $fiche);
exit;
