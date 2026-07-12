<?php
// modifier.php
require_once 'config/database.php';
 
$pdo    = getConnection();
$id     = (int) ($_GET['id'] ?? 0);
$erreurs = [];
$titre  = 'Modifier un Étudiant';
 
// Charger les données existantes
$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id = :id');
$stmt->execute([':id' => $id]);
$etudiant = $stmt->fetch();
 
if (!$etudiant) {
    header('Location: index.php');
    exit;
}
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom    = trim($_POST['nom']    ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email  = trim($_POST['email']  ?? '');
    $niveau = $_POST['niveau']       ?? 'GIN I';
 
    if (empty($nom))    $erreurs[] = 'Nom obligatoire.';
    if (empty($prenom)) $erreurs[] = 'Prénom obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Email invalide.';
 
    if (empty($erreurs)) {
        $stmt = $pdo->prepare(
            'UPDATE etudiants SET nom=:nom, prenom=:prenom, email=:email, niveau=:niveau WHERE id=:id'
        );
        $stmt->execute(compact('nom', 'prenom', 'email', 'niveau', 'id'));
        header('Location: index.php?msg=modifie');
        exit;
    }
} ?>
<?= $titre_page ="modifier les informations d'un etudiant";
require 'includes/header.php';?>

<div class="container">
    <div class="page-header">
        <h1>Étudiants (<?= count($etudiant) ?>)</h1>
        <a href="ajouter.php" class="btn btn-primary">+ Nouvel Étudiant</a>
    </div>
 
    <!-- <?php if ($msg === 'ajoute'): ?>
        <div class="alert alert-success">Étudiant ajouté avec succès !</div>
    <?php elseif ($msg === 'modifie'): ?>
        <div class="alert alert-success">Informations mises à jour !</div>
    <?php elseif ($msg === 'supprime'): ?>
        <div class="alert alert-success">Étudiant supprimé.</div>
    <?php endif; ?> -->
 
    <!-- <form class="search-bar" method="get">
        <input type="text" name="search" placeholder="Rechercher par nom, prénom..."
               value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">Rechercher</button>
        <?php if ($search): ?><a href="index.php" class="btn btn-secondary">Tout afficher</a><?php endif; ?>
    </form>
  -->
    <table>
        <thead>
            <tr>
                <th>Matricule</th><th>Nom</th><th>Prénom</th>
                <th>Email</th><th>Niveau</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <!-- <?php foreach ($etudiants as $e): ?>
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
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody> -->
    </table>
</div>

<div class="container">
    <div class="page-header">
        <h1>Modifier : <?= htmlspecialchars($etudiant['nom']) ?></h1>
        <a href="index.php" class="btn btn-secondary">← Retour</a>
    </div>
    <div class="card">
        <?php foreach ($erreurs as $err): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
        <?php endforeach; ?>
        <form method="post">
            <div class="form-group">
                <label>Matricule (non modifiable)</label>
                <input type="text" value="<?= htmlspecialchars($etudiant['matricule']) ?>" disabled>
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? $etudiant['nom']) ?>">
            </div>
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? $etudiant['prenom']) ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? $etudiant['email']) ?>">
            </div>
            <div class="form-group">
                <label>Niveau</label>
                <select name="niveau">
                    <?php foreach (['GIN I', 'GIN II', 'GIN III'] as $niv): ?>
                        <?php $sel = ($_POST['niveau'] ?? $etudiant['niveau']) === $niv ? 'selected' : ''; ?>
                        <option value="<?= $niv ?>" <?= $sel ?>><?= $niv ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Enregistrer les modifications</button>
        </form>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
