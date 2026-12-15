<?php
require_once '../../src/auth.php';
require_once '../../src/bdd/Bdd.php';
require_once '../../src/modele/Offre.php';
require_once '../../src/repository/OffreRepository.php';
require_once '../../src/modele/Candidature.php';
require_once '../../src/repository/CandidatureRepository.php';

// Seuls les étudiants et les médecins postulent, donc seuls eux voient cette page
exigerRole(['etudiant', 'medecin']);

// MES candidatures (celles de la personne connectée)
$candidatureRepository = new CandidatureRepository();
$candidatures = $candidatureRepository->getCandidaturesParUtilisateur($_SESSION['id_utilisateur']);

// Pour retrouver le titre de l'offre de chaque candidature
$offreRepository = new OffreRepository();

include '../header.php';
?>

<a href="/projet_hsp/public/offre/listeOffre.php" class="btn btn-outline-secondary mb-4">← Retour aux offres</a>

<h1 class="mb-4">Mes candidatures</h1>

<?php if (count($candidatures) == 0) { ?>
    <p class="text-muted">Vous n'avez encore postulé à aucune offre.</p>
<?php } ?>

<table class="table table-striped">
    <thead>
    <tr>
        <th>Offre</th>
        <th>Date</th>
        <th>Statut</th>
        <th></th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($candidatures as $candidature) {

        // On cherche l'offre de cette candidature
        $offre = $offreRepository->getOffre($candidature->getRefOffre());

        // Si l'offre a été supprimée, on passe à la candidature suivante
        if ($offre == null) {
            continue;
        }
        ?>
        <tr>
            <td><?= htmlspecialchars($offre->getTitreOffre()) ?></td>

            <!-- date() met la date au format français : 15/12/2026 -->
            <td><?= date('d/m/Y', strtotime($candidature->getDateCandidature())) ?></td>

            <td>
                <?php if ($candidature->getStatutCandidature() == 'masquee') { ?>
                    <span class="badge bg-danger">Non retenue</span>
                <?php } else { ?>
                    <span class="badge bg-warning text-dark">En attente</span>
                <?php } ?>
            </td>

            <td>
                <a href="/projet_hsp/public/offre/ficheOffre.php?id=<?= $offre->getIdOffre() ?>" class="btn btn-sm btn-primary">Voir l'offre</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<?php include '../footer.php'; ?>
