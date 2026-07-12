<?php
// supprimer.php
require_once 'config/database.php';
 
$id = (int) ($_GET['id'] ?? 0);
 
if ($id > 0) {
    $pdo  = getConnection();
    $stmt = $pdo->prepare('DELETE FROM etudiants WHERE id = :id');
    $stmt->execute([':id' => $id]);
}
 
header('Location: index.php?msg=supprime');
exit;
