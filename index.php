<?php
// index.php
session_start();
require_once 'config/database.php';
$pdo    = getConnection();
$titre  = 'Liste des Étudiants';
$search = trim($_GET['search'] ?? '');
$msg    = $_GET['msg'] ?? '';
// $role    = $_POST['password'] ?? '';
if (!isset($_SESSION['enseignant'])){
    header('location: login.php');
    exit;
}
 
// Requête avec ou sans recherche
if ($search !== '') {
    $stmt = $pdo->prepare(
        'SELECT * FROM etudiants WHERE nom LIKE :nom OR prenom LIKE :prenom OR matricule LIKE :matricule ORDER BY nom'
    );
    $searchtern= "%".$search."%";
    $stmt->bindValue(':nom',$searchtern);
    $stmt->bindValue(':prenom',$searchtern);
    $stmt->bindValue(':matricule',$searchtern);
    $stmt->execute(
        // ":nom" => $searchtern,
        // ":prenom"=>$searchtern,
        // ":matricule"=>$searchtern
        // ]); 
    );
} else {
    $stmt = $pdo->query('SELECT * FROM etudiants ORDER BY nom');
}
$etudiants = $stmt->fetchAll();
$titre_page="liste des etudiants parcours GIN";
 

?>

<?php
// index.php
require_once 'config/database.php';
 
// $pdo    = getConnection();
// $titre  = 'Liste des Étudiants';
// $search = trim($_GET['search'] ?? '');
// $msg    = $_GET['msg'] ?? '';
  
// Requête avec ou sans recherche
// if ($search !== '') {
//     $stmt = $pdo->prepare(
//         'SELECT * FROM etudiants WHERE nom LIKE :s OR prenom LIKE :s OR matricule LIKE :s ORDER BY nom'
//     );
//     $stmt->execute([':s' => "%$search%"]);
// } else {
//     $stmt = $pdo->query('SELECT * FROM etudiants ORDER BY nom');
// }
// $etudiants = $stmt->fetchAll();
 
require 'includes/header.php';
?>
 <?php if ($role==='admin') ?>
    <div class="container">
        <div class="page-header">
            <h1>Étudiants (<?= count($etudiants) ?>)</h1>
            <a href="ajouter.php" class="btn btn-primary">+ Nouvel Étudiant</a>
        </div>
    
        <?php if ($msg === 'ajoute'): ?>
            <div class="alert alert-success">Étudiant ajouté avec succès !</div>
        <?php elseif ($msg === 'modifie'): ?>
            <div class="alert alert-success">Informations mises à jour !</div>
        <?php elseif ($msg === 'supprime'): ?>
            <div class="alert alert-success">Étudiant supprimé.</div>
        <?php endif; ?>
    
        <form class="search-bar" method="get">
            <input type="text" name="search" placeholder="Rechercher par nom, prénom..."
                value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Rechercher</button>
            <?php if ($search): ?><a href="index.php" class="btn btn-secondary">Tout afficher</a><?php endif; ?>
        </form>
    
        <table>
            <thead>
                <tr>
                    <th>Matricule</th><th>Nom</th><th>Prénom</th>
                    <th>Email</th><th>Niveau</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($etudiants as $e): ?>
                <tr>
                    <td><?= htmlspecialchars($e['matricule']) ?></td>
                    <td><?= htmlspecialchars($e['nom']) ?></td>
                    <td><?= htmlspecialchars($e['prenom']) ?></td>
                    <td><?= htmlspecialchars($e['email']) ?></td>
                    <td>
                        <?php
                        $niv = $e['niveau'];
                        $badge = match($niv) {
                            'GIN I' => 'badge-gin1', 'GIN II' => 'badge-gin2', default => 'badge-gin3'
                        };
                        ?>
                        <span class="badge <?= $badge ?>"><?= htmlspecialchars($niv) ?></span>
                    </td>
                    <td>
                        <a href="modifier.php?id=<?= $e['id'] ?>" class="btn btn-success">Modifier</a>
                        <a href="supprimer.php?id=<?= $e['id'] ?>"
                        class="btn btn-danger"
                        onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</a>
                        <a href="bulletin.php?id=<?=$e['id']?>" class="btn btn-bulletin btn-sm ">bulletin</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
<?php require 'includes/footer.php'; ?>
