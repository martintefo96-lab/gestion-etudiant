<?php
require_once 'config/database.php';
$pdo    = getConnection();
$id=$_GET['id']??null;
if(!$id){
    header('location:index.php');
    exit;
}
$stmtetudiant=$pdo->prepare("SELECT *FROM etudiants WHERE id = ?");
$stmtetudiant->execute([$id]);
$etudiant=$stmtetudiant->fetch();
if(!$etudiant){
    die ("etudiants introuvable");
}

$stmtnotes=$pdo->prepare("SELECT matiere , note FROM notes WHERE etudiants_id = ?");
$stmtnotes->execute([$id]);
$notes=$stmtnotes->fetchall();

$stmtMoyenne=$pdo->prepare("SELECT AVG(note) as moyenne  FROM notes WHERE etudiants_id = ?");
$stmtMoyenne->execute([$id]);
$moyenneResult=$stmtMoyenne->fetch();
$moyenne=$moyenneResult['moyenne']?? null;
$titre_page="bulletin de ".htmlspecialchars($etudiant['nom']);
require_once 'includes/header.php';

?>
<div class="container">
    <div class="page-header">
        <h1>bulletin de notes .<?= htmlspecialchars($etudiant['nom'])?> .<?= htmlspecialchars($etudiant['prenom']) ?></h1>
        <p>niveau : <?=htmlspecialchars($etudiant['niveau'])?></p>
    </div> 
   <a href="ajouter2.php?id=<?=$etudiant['id']?>"class="btn btn-primary">alimenter en note </a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>MATiere</th>
                <th>NOTE /20</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($notes)) :?>
                <tr>
                    <td colspan="2" class="text-center">Aucune note enregistrée pour cet etudiant .</td>
                </tr>
            <?php else : ?>
                <?php foreach ($notes as $note): ?>
                    <tr>
                        <td><?= htmlspecialchars($note['matiere']) ?></td>
                        <td><strong><?= number_format($note['note'],2) ?></strong></td>
                    </tr>
                <?php endforeach ; ?>
            <?php endif ; ?>
        </tbody>
        <tfoot>
            <tr class="info">
                <th>Moyenne Generale</th>
                <th> <?= $moyenne !== null ? number_format($moyenne, 2).'/20' :'N/A' ?></th>
            </tr>
        </tfoot>
    </table>
    <hr>
    <a href="index.php" class="btn btn-default">retour</a>
</div>
<?php include_once 'includes/footer.php'; ?>