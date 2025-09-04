<?php include 'connect.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $sexe = $_POST['sexe'];

    $stmt = $connDB->prepare("UPDATE perso SET nom = ?, prenom = ?, sexe = ? WHERE id = ?");
    $result = $stmt->execute([$nom, $prenom, $sexe, $id]);

    if ($result) {
        echo "<div class='alert alert-success'>Modification réussie</div>";
    } else {
        echo "<div class='alert alert-danger'>Erreur de mise à jour</div>";
    }
} 

?>
