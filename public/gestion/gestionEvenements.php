<?php
require_once '../../src/auth.php';
require_once '../../src/bdd/Bdd.php';
require_once '../../src/modele/Evenement.php';
require_once '../../src/repository/EvenementRepository.php';

// Page réservée aux gestionnaires
exigerRole(['gestionnaire']);

// On récupère tous les événements (passés et à venir), du plus ancien au plus récent
$evenementRepository = new EvenementRepository();
$evenements = $evenementRepository->getAllEvenements();

include '../header.php';
?>

<h1 class="mb-4">Gestion des événements</h1>

<!-- Message après une suppression -->
<?php if (isset($_GET['ok']) && $_GET['ok'] == 'supprime') { ?>
    <div class="alert alert-success">L'événement a bien été supprimé, avec ses inscriptions et ses organisateurs.</div>
<?php } ?>

<?php if (count($evenements) == 0) { ?>
    <p class="text-muted">Aucun événement pour le moment.</p>
<?php } else { ?>
    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th>Date</th>
            <th>Titre</th>
            <th>Type</th>
            <th>Organisateurs</th>
            <th>Inscrits</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($evenements as $evenement) { ?>
            <?php $organisateurs = $evenementRepository->getOrganisateurs($evenement->getIdEvenement()); ?>
            <tr>
                <td>
                    <?= date('d/m/Y', strtotime($evenement->getDateEvenement())) ?>
                    <?php if ($evenement->estPasse()) { ?>
                        <span class="badge bg-secondary">Passé</span>
                    <?php } ?>
                </td>
                <td><?= htmlspecialchars($evenement->getTitreEvenement()) ?></td>
                <td><?= htmlspecialchars($evenement->getTypeEvenement()) ?></td>
                <td>
                    <?php foreach ($organisateurs as $organisateur) { ?>
                        <?= htmlspecialchars($organisateur['prenom'] . ' ' . $organisateur['nom']) ?><br>
                    <?php } ?>
                </td>
                <td><?= $evenement->getNbInscritsEvenement() ?> / <?= $evenement->getNbPlaceEvenement() ?></td>
                <td>
                    <a class="btn btn-outline-primary btn-sm" href="/projet_hsp/public/evenement/evenement.php?id=<?= $evenement->getIdEvenement() ?>">Voir</a>

                    <!-- confirm() demande une confirmation avant de supprimer -->
                    <form action="/projet_hsp/src/traitement/gestion/supprimerEvenement.php" method="post" class="d-inline" onsubmit="return confirm('Supprimer définitivement cet événement et toutes ses inscriptions ?');">
                        <input type="hidden" name="id_evenement" value="<?= $evenement->getIdEvenement() ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
<?php } ?>

<?php include '../footer.php'; ?>
