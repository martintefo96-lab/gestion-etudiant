<?php
session_start();
require_once 'config/database.php';
$pdo=getconnection();
$erreur = '';
$email='';

// Si déjà connecté → rediriger vers dashboard
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $erreur = "Tous les champs sont obligatoires.";
    } else {
        // Rechercher l'utilisateur par email
        $stmt=$pdo->prepare("select * from enseignant where email=:email");
        $stmt->execute([':email'=>$email]);
        $enseignant=$stmt->fetch();
        // if ($enseignant['password']='123456'){
        //     header('Location: index.php');
        // }

        if ($enseignant && password_verify($password, $enseignant['password'])) {
            // Connexion réussie
            $_SESSION['enseignant'] = [
                'id'    => $enseignant['id'],
                'nom'   => $enseignant['nom'],
                
            ];
            header('Location: index.php');
            exit;
        } else {
            $erreur = "Email ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background: #f0f0f0; }
        .box { background: white; padding: 2rem; border-radius: 8px; width: 320px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 1.5rem; }
        input { width: 100%; padding: 10px; margin-bottom: 1rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .erreur { color: red; margin-bottom: 1rem; text-align: center; }
    </style>
</head>
<body>
<div class="box">
    <h2>Connexion</h2>
    <?php if ($erreur): ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($email ?? '') ?>">
        <input type="password" name="password" placeholder="Mot de passe">
        
        <select name="role" placeholder="role" id="">
            <option value="admin">admin</option>
            <option value="eleve">eleve</option>
            
        </select>
        <button type="submit">Se connecter</button>
    </form>
</div>
</body>
</html>