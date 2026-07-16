 <?php 
        require_once 'config/database.php';
        $erreurs = [];
        $id=$_GET['id']??null;
        // $titre = 'Ajouter un Étudiant';
        if(!$id){
            
            die("erreur");
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $matiere = trim($_POST['matiere'] ?? '');
            $note      = trim($_POST['note']       ?? '');

        
            // Validation
            if (empty($matiere)) $erreurs[] = 'Le matiere est obligatoire.';
            if (empty($note))       $erreurs[] = 'Le note est obligatoire.';
                 
            if (empty($erreurs)) {
                try {
                    $pdo  = getConnection();
                    $sql  = 'INSERT INTO notes (matiere, note,etudiants_id)
                            VALUES (:matiere, :note,:etudiants_id)';
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        'matiere' => $matiere,
                        'note' => $note,
                        'etudiants_id' => $id
                        
                        ]);
                    // $note=$stmt->fetch
                    header('Location: bulletin.php?id='.$id);
                }catch (PDOException $e) {
                    if ($e->getCode() == 23000) {  // Violation de contrainte UNIQUE
                        $erreurs[] = 'Ce matiere ou cet note existe déjà.';
                    } else {
                        $erreurs[] = 'Erreur serveur. Réessayez.';
                    }
                }
            }
        }
    ?>  
        <link rel="stylesheet" href="css/style.css">
        <form action="ajouter2.php?id=<?=$id?>" method="post">
            <div class="form-group">
                <label>Matiere</label>
                <input type="text" name="matiere" value="<?= htmlspecialchars($_POST['matiere'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Note</label>
                <input type="number"step="0.01"  name="note" value="<?= htmlspecialchars($_POST['note'] ?? '') ?>">
            </div> 
            <button name="ajouter" type="submit">ajouter</button>
            
        </form>
    