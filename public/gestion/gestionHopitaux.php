<?php
require_once '../../src/auth.php';
require_once '../../src/bdd/Bdd.php';
require_once '../../src/modele/Hopital.php';
require_once '../../src/repository/HopitalRepository.php';

// Seul le gestionnaire peut voir cette page
exigerRole(['gestionnaire']);

// On récupère tous les hôpitaux
$hopitalRepository = new HopitalRepository();
$hopitaux = $hopitalRepository->getAllHopital();

include '../header.php';
?>
<h1 class="mb-4">Gestion des hôpitaux</h1>

<!-- Messages après une suppression ou une modification -->
<?php if (isset($_GET['ok']) && $_GET['ok'] == 'supprime') { ?>
    <div class="alert alert-success">L'hôpital a bien été supprimé.</div>
<?php } ?>

<!-- AJOUT : message après une modification -->
<?php if (isset($_GET['ok']) && $_GET['ok'] == 'modifie') { ?>
    <div class="alert alert-success">L'hôpital a bien été modifié.</div>
<?php } ?>

<?php if (isset($_GET['erreur']) && $_GET['erreur'] == 'utilise') { ?>
    <div class="alert alert-danger">Impossible de supprimer cet hôpital : des médecins y travaillent encore.</div>
<?php } ?>

<!-- Formulaire pour ajouter un hôpital -->
<form action="/projet_hsp/src/traitement/gestion/newHopital.php" method="post" class="d-flex gap-2 mb-4">

    <input type="text" name="nom" class="form-control" placeholder="Nom de l'hôpital" required>

    <input type="text" name="adresse" class="form-control" placeholder="Adresse" required>

    <button type="submit" class="btn btn-primary">Ajouter</button>

</form>

<table class="table table-striped">
    <thead>
    <tr>
        <th>Nom</th>
        <th>Adresse</th>
        <th>Actions</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($hopitaux as $hopital) { ?>
        <tr>
            <td><?= htmlspecialchars($hopital->getNomHopital()) ?></td>
            <td><?= htmlspecialchars($hopital->getAdresseHopital()) ?></td>
            <td>
                <!-- AJOUT : bouton Modifier -->
                <a href="/projet_hsp/public/gestion/modifierHopital.php?id=<?= $hopital->getIdHopital() ?>"
                   class="btn btn-sm btn-outline-primary">Modifier</a>

                <a href="/projet_hsp/src/traitement/gestion/supprimerHopital.php?id=<?= $hopital->getIdHopital() ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Voulez-vous vraiment supprimer cet hôpital ?');">Supprimer</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<?php include '../footer.php'; ?>
