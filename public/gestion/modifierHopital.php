<?php
require_once '../../src/auth.php';
require_once '../../src/bdd/Bdd.php';
require_once '../../src/modele/Hopital.php';
require_once '../../src/repository/HopitalRepository.php';

// Seul le gestionnaire peut voir cette page
exigerRole(['gestionnaire']);

// On récupère l'hôpital à modifier grâce à l'id dans l'URL (?id=3)
$hopital = null;

if (isset($_GET['id'])) {
    $hopitalRepository = new HopitalRepository();
    $hopital = $hopitalRepository->getHopital($_GET['id']);
}

// Si l'hôpital n'existe pas, on retourne à la liste
if ($hopital == null) {
    header('Location: /projet_hsp/public/gestion/gestionHopitaux.php');
    exit();
}

include '../header.php';
?>

<a href="/projet_hsp/public/gestion/gestionHopitaux.php" class="btn btn-outline-secondary mb-4">← Retour aux hôpitaux</a>

<h1 class="mb-4">Modifier un hôpital</h1>

<!-- Le formulaire est déjà rempli avec les infos actuelles (value="...") -->
<form action="/projet_hsp/src/traitement/gestion/modifierHopital.php" method="post">

    <!-- Champ caché : l'id de l'hôpital, pour que le traitement sache lequel modifier -->
    <input type="hidden" name="id" value="<?= $hopital->getIdHopital() ?>">

    <div class="mb-3">
        <label class="form-label">Nom de l'hôpital</label>
        <input type="text" name="nom" class="form-control"
               value="<?= htmlspecialchars($hopital->getNomHopital()) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Adresse</label>
        <input type="text" name="adresse" class="form-control"
               value="<?= htmlspecialchars($hopital->getAdresseHopital()) ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>

</form>

<?php include '../footer.php'; ?>
