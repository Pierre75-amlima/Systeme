<?php 
include 'connect.php'; 

if (!isset($_GET['id'])) {
    echo "ID introuvable";
    exit;
}

$id = $_GET['id'];

// Préparation sécurisée de la requête
$stmt = $connDB->prepare("SELECT * FROM perso WHERE id = ?");
$stmt->execute([$id]);
$personne = $stmt->fetch();

if (!$personne) {
    echo "Enregistrement introuvable";
    exit;
}
?>
