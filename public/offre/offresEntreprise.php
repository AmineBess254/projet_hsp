<?php
require_once '../../src/auth.php';
require_once '../../src/bdd/Bdd.php';
require_once '../../src/modele/Offre.php';
require_once '../../src/repository/OffreRepository.php';
require_once '../../src/modele/Utilisateurs.php';
require_once '../../src/repository/UtilisateursRepository.php';

// Seuls les partenaires (les entreprises) peuvent voir cette page
exigerRole(['partenaire']);

// Les offres de toutes les personnes de MON entreprise
$offreRepository = new OffreRepository();
$offres = $offreRepository->getOffresDeMonEntreprise($_SESSION['id_utilisateur']);

// Pour retrouver le nom de l'auteur de chaque offre
$utilisateursRepository = new UtilisateursRepository();

include '../header.php';
?>

<!-- AJOUT : bouton retour vers la liste des offres -->
<a href="/projet_hsp/public/offre/listeOffre.php" class="btn btn-outline-secondary mb-4">← Retour aux offres</a>

<h1 class="mb-4">Offres de mon entreprise</h1>

<?php if (count($offres) == 0) { ?>
    <p class="text-muted">Aucune offre pour votre entreprise pour le moment.</p>
<?php } ?>

<table class="table table-striped">
    <thead>
    <tr>
        <th>Titre</th>
        <th>Type</th>
        <th>Publiée par</th>
        <th>État</th>
        <th></th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($offres as $offre) {

        // On cherche l'auteur de l'offre
        $auteur = $utilisateursRepository->getUtilisateurParId($offre->getRefUtilisateur());
        ?>
        <tr>
            <td><?= htmlspecialchars($offre->getTitreOffre()) ?></td>
            <td><?= strtoupper($offre->getTypeOffre()) ?></td>
            <td><?= htmlspecialchars($auteur->getPrenom() . ' ' . $auteur->getNom()) ?></td>
            <td><?= $offre->getEtatOffre() ?></td>
            <td>
                <a href="/projet_hsp/public/offre/ficheOffre.php?id=<?= $offre->getIdOffre() ?>" class="btn btn-sm btn-primary">Voir</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<?php include '../footer.php'; ?>
