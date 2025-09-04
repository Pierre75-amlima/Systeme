<?php
include 'connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $connDB->prepare("SELECT * FROM perso WHERE id = ?");
    $stmt->execute([$id]);
    $personne = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars($personne['id']) ?>">
    <input type="text" name="nom" value="<?= htmlspecialchars($personne['nom']) ?>" required>
    <input type="text" name="prenom" value="<?= htmlspecialchars($personne['prenom']) ?>" required>
    <input type="text" name="sexe" value="<?= htmlspecialchars($personne['sexe']) ?>" required>
    <button type="submit">Mettre à jour</button>
</form>
