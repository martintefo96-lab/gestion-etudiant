<?php
// ajouter.php
require_once 'config/database.php';
 
$erreurs = [];
$titre = 'Ajouter un Étudiant';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = trim($_POST['matricule'] ?? '');
    $nom       = trim($_POST['nom']       ?? '');
    $prenom    = trim($_POST['prenom']    ?? '');
    $email     = trim($_POST['email']     ?? '');
    $niveau    = $_POST['niveau']          ?? 'GIN I';
 
    // Validation
    if (empty($matricule)) $erreurs[] = 'Le matricule est obligatoire.';
    if (empty($nom))       $erreurs[] = 'Le nom est obligatoire.';
    if (empty($prenom))    $erreurs[] = 'Le prénom est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Email invalide.';
 
    if (empty($erreurs)) {
        try {
            $pdo  = getConnection();
            $sql  = 'INSERT INTO etudiants (matricule, nom, prenom, email, niveau)
                     VALUES (:matricule, :nom, :prenom, :email, :niveau)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                 'matricule' => $matricule,
                 'nom' => $nom,
                 'prenom' => $prenom,
                  'email' => $email,
                   'niveau' => $niveau]);
            header('Location: index.php?msg=ajoute');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {  // Violation de contrainte UNIQUE
                $erreurs[] = 'Ce matricule ou cet email existe déjà.';
            } else {
                $erreurs[] = 'Erreur serveur. Réessayez.';
            }
        }
    }
}
$titre_page ="ajouter un nouvel etudiant";
 
require 'includes/header.php';
?>
<div class="container">
    <div class="page-header">
        <h1>Ajouter un Étudiant</h1>
        <a href="index.php" class="btn btn-secondary">← Retour</a>
    </div>
    <div class="card">
        <?php foreach ($erreurs as $err): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
        <?php endforeach; ?>
        <form method="post">
            <div class="form-group">
                <label>Matricule</label>
                <input type="text" name="matricule" value="<?= htmlspecialchars($_POST['matricule'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Niveau</label>
                <select name="niveau">
                    <?php foreach (['GIN I', 'GIN II', 'GIN III'] as $niv): ?>
                        <option value="<?= $niv ?>" <?= ($_POST['niveau'] ?? 'GIN I') === $niv ? 'selected' : '' ?>>
                            <?= $niv ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
