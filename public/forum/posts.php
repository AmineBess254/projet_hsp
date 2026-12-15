<?php
require_once '../../src/auth.php';
require_once '../../src/bdd/Bdd.php';
require_once '../../src/modele/Canal.php';
require_once '../../src/modele/Post.php';
require_once '../../src/modele/Reponse.php';
require_once '../../src/modele/DroitsForum.php';
require_once '../../src/repository/CanalRepository.php';
require_once '../../src/repository/PostRepository.php';
require_once '../../src/repository/ReponseRepository.php';
require_once '../../src/repository/UtilisateursRepository.php';
exigerConnexion();
$utilisateursRepository = new UtilisateursRepository();
$postRepository = new PostRepository();
$reponseRepository = new ReponseRepository();

$post = $postRepository->getPost((int) ($_GET['id'] ?? 0));
$canal = null;
if ($post != null) {
    $canal = (new CanalRepository())->getCanal($post->getRefCanal());
}
$droits = new DroitsForum($_SESSION['role']);


if ($post == null || $canal == null || !$droits->peutLire($canal)) {
    header("Location: forum.php");
    exit;
}

$idUtilisateur = $_SESSION['id_utilisateur'];
$estAuteurPost = ($post->getRefUtilisateur() == $idUtilisateur);
$retour = 'posts.php?id=' . $post->getIdPost();


if (isset($_POST['supprimer']) && ($estAuteurPost || $droits->peutModerer())) {
    $idCanal = $post->getRefCanal();
    $postRepository->supprimerPost($post);
    header('Location: forum.php?canal=' . $idCanal . '&ok=supprime');
    exit;
}


if (isset($_POST['modifier_post']) && $estAuteurPost) {
    $titre = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    if ($titre == '' || $contenu == '') {
        header('Location: ' . $retour . '&modifier=post&erreur=champs_post');
        exit;
    }
    $post->setTitre($titre);
    $post->setContenu($contenu);
    $postRepository->modifierPost($post);
    header('Location: ' . $retour . '&ok=modifie');
    exit;
}


if (isset($_POST['modifier_reponse']) || isset($_POST['supprimer_reponse'])) {
    $reponseCible = $reponseRepository->getReponse((int) ($_POST['id_reponse'] ?? 0));
    if ($reponseCible != null
        && $reponseCible->getRefPost() == $post->getIdPost()
        && $reponseCible->getRefUtilisateur() == $idUtilisateur) {

        if (isset($_POST['supprimer_reponse'])) {
            $reponseRepository->supprimerReponse($reponseCible);
            header('Location: ' . $retour . '&ok=reponse_supprimee');
            exit;
        }

        $contenu = trim($_POST['contenu'] ?? '');
        if ($contenu == '') {
            header('Location: ' . $retour . '&modifier_reponse=' . $reponseCible->getIdReponse() . '&erreur=champs_reponse');
            exit;
        }
        $reponseCible->setContenu($contenu);
        $reponseRepository->modifierReponse($reponseCible);
        header('Location: ' . $retour . '&ok=reponse_modifiee');
        exit;
    }
    header('Location: ' . $retour);
    exit;
}

$reponses = $reponseRepository->getReponseParPost($post->getIdPost());
$peutRepondre = $droits->peutRepondre($canal);

$modifierPost = $estAuteurPost && isset($_GET['modifier']) && $_GET['modifier'] == 'post';
$modifierReponseId = (int) ($_GET['modifier_reponse'] ?? 0);

include '../header.php';
?>
<a href="forum.php?canal=<?= $canal->getIdCanal() ?>" class="text-decoration-none">← Retour au canal <?= htmlspecialchars($canal->getNomCanal()) ?></a>

<?php if (isset($_GET['ok']) && $_GET['ok'] == 'cree') { ?>
    <div class="alert alert-success mt-3">Votre post a bien été publié.</div>
<?php } ?>
<?php if (isset($_GET['ok']) && $_GET['ok'] == 'reponse') { ?>
    <div class="alert alert-success mt-3">Votre réponse a bien été publiée.</div>
<?php } ?>
<?php if (isset($_GET['ok']) && $_GET['ok'] == 'modifie') { ?>
    <div class="alert alert-success mt-3">Votre post a bien été modifié.</div>
<?php } ?>
<?php if (isset($_GET['ok']) && $_GET['ok'] == 'reponse_modifiee') { ?>
    <div class="alert alert-success mt-3">Votre réponse a bien été modifiée.</div>
<?php } ?>
<?php if (isset($_GET['ok']) && $_GET['ok'] == 'reponse_supprimee') { ?>
    <div class="alert alert-success mt-3">Votre réponse a bien été supprimée.</div>
<?php } ?>
<?php if (isset($_GET['erreur']) && $_GET['erreur'] == 'champs') { ?>
    <div class="alert alert-danger mt-3">La réponse ne peut pas être vide.</div>
<?php } ?>
<?php if (isset($_GET['erreur']) && $_GET['erreur'] == 'champs_post') { ?>
    <div class="alert alert-danger mt-3">Le titre et le contenu du post sont obligatoires.</div>
<?php } ?>
<?php if (isset($_GET['erreur']) && $_GET['erreur'] == 'champs_reponse') { ?>
    <div class="alert alert-danger mt-3">La réponse ne peut pas être vide.</div>
<?php } ?>


<div class="card mt-3 mb-4">
    <div class="card-body">
        <span class="badge bg-info text-dark"><?= htmlspecialchars($canal->getNomCanal()) ?></span>

        <?php if ($modifierPost) { ?>

            <form action="<?= $retour ?>" method="post" class="mt-3">
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" name="titre" class="form-control" maxlength="150"
                           value="<?= htmlspecialchars($post->getTitre()) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="contenu" class="form-control" rows="4" required><?= htmlspecialchars($post->getContenu()) ?></textarea>
                </div>
                <button type="submit" name="modifier_post" value="1" class="btn btn-primary">Enregistrer</button>
                <a href="<?= $retour ?>" class="btn btn-outline-secondary">Annuler</a>
            </form>
        <?php } else { ?>
            <h1 class="h3 mt-2"><?= htmlspecialchars($post->getTitre()) ?></h1>
            <p class="text-muted small">
                Par <?= htmlspecialchars($utilisateursRepository->getNomComplet($post->getRefUtilisateur())) ?>
                le <?= date('d/m/Y à H:i', strtotime($post->getDateHeure())) ?>
            </p>
            <p class="mb-0"><?= nl2br(htmlspecialchars($post->getContenu())) ?></p>
        <?php } ?>
    </div>
</div>


<?php if (!$modifierPost && ($estAuteurPost || $droits->peutModerer())) { ?>
    <div class="d-flex gap-2 mb-4">
        <?php if ($estAuteurPost) { ?>
            <a href="<?= $retour ?>&modifier=post" class="btn btn-sm btn-outline-primary">Modifier mon post</a>
        <?php } ?>
        <form action="<?= $retour ?>" method="post"
              onsubmit="return confirm('Supprimer ce post et toutes ses réponses ?');">
            <button type="submit" name="supprimer" value="1" class="btn btn-sm btn-outline-danger">
                <?= $estAuteurPost ? 'Supprimer mon post' : 'Supprimer ce post (modération)' ?>
            </button>
        </form>
    </div>
<?php } ?>


<h2 class="h5"><?= count($reponses) ?> réponse(s)</h2>
<?php if (count($reponses) == 0) { ?>
    <p class="text-muted">Aucune réponse pour le moment.</p>
<?php } ?>
<?php foreach ($reponses as $reponse) { ?>
    <?php $estAuteurReponse = ($reponse->getRefUtilisateur() == $idUtilisateur); ?>
    <div class="card mb-2">
        <div class="card-body">
            <p class="text-muted small mb-1">
                <?= htmlspecialchars($utilisateursRepository->getNomComplet($reponse->getRefUtilisateur())) ?>
                le <?= date('d/m/Y à H:i', strtotime($reponse->getDateHeure())) ?>
            </p>

            <?php if ($estAuteurReponse && $modifierReponseId == $reponse->getIdReponse()) { ?>

                <form action="<?= $retour ?>" method="post">
                    <input type="hidden" name="id_reponse" value="<?= $reponse->getIdReponse() ?>">
                    <div class="mb-2">
                        <textarea name="contenu" class="form-control" rows="3" required><?= htmlspecialchars($reponse->getContenu()) ?></textarea>
                    </div>
                    <button type="submit" name="modifier_reponse" value="1" class="btn btn-sm btn-primary">Enregistrer</button>
                    <a href="<?= $retour ?>" class="btn btn-sm btn-outline-secondary">Annuler</a>
                </form>
            <?php } else { ?>
                <p class="mb-0"><?= nl2br(htmlspecialchars($reponse->getContenu())) ?></p>

                <?php if ($estAuteurReponse) { ?>
                    <div class="d-flex gap-2 mt-2">
                        <a href="<?= $retour ?>&modifier_reponse=<?= $reponse->getIdReponse() ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                        <form action="<?= $retour ?>" method="post"
                              onsubmit="return confirm('Supprimer votre réponse ?');">
                            <input type="hidden" name="id_reponse" value="<?= $reponse->getIdReponse() ?>">
                            <button type="submit" name="supprimer_reponse" value="1" class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </form>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
<?php } ?>


<?php if ($peutRepondre) { ?>
    <form action="/projet_hsp/src/traitement/forum/newReponse.php" method="post" class="mt-4">  <input type="hidden" name="ref_post" value="<?= $post->getIdPost() ?>">
        <div class="mb-3">
            <label class="form-label">Votre réponse</label>
            <textarea name="contenu" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Répondre</button>
    </form>
<?php } else { ?>
    <p class="text-muted mt-4">Vous ne pouvez pas répondre dans ce canal.</p>
<?php } ?>

<?php include '../footer.php'; ?>

