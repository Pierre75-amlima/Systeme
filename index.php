<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des étudiants</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container-fluid">
    <h2 class="text-center mb-4">Système d'administration</h2>
    
    <div class="row">
      <!-- Colonne formulaire -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">
            <h5>Ajouter un étudiant</h5>
          </div>
          <div class="card-body">
            <form action="save.php" method="POST">
              <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" name="nom" id="nom" required>
              </div>
              <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" name="prenom" id="prenom" required>
              </div>
              <div class="mb-3">
                <label for="sexe" class="form-label">Sexe</label>
                <select name="sexe" class="form-select" required>
                  <option value="">Choisir le sexe</option>
                  <option value="M">M</option>
                  <option value="F">F</option>
                </select>
              </div>
              <button type="submit" class="btn btn-primary w-100">Envoyer</button>
            </form>
          </div>
        </div>
      </div>
      
      <!-- Colonne liste des étudiants -->
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">
            <h5>Liste des étudiants</h5>
          </div>
          <div class="card-body">
            <?php
            $sql = "SELECT * FROM perso ORDER BY id";
            $resultat = $connDB->query($sql);

            echo "<div class='table-responsive'>";
            echo "<table class='table table-striped table-hover'>
                    <thead class='table-dark'>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Sexe</th>
                            <th>Modif</th>
                            <th>Sup</th>
                        </tr>
                    </thead>
                    <tbody>";

            foreach ($resultat as $row) {
                echo "<tr>
                        <td>{$row['nom']}</td>
                        <td>{$row['prenom']}</td>
                        <td>{$row['sexe']}</td>
                        <td>
                            <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-warning'>M</a>
                        </td>
                        <td>
                            <a href='delete.php?id={$row['id']}' 
                               class='btn btn-sm btn-danger'
                               onclick=\"return confirm('Supprimer ?');\">S</a>
                        </td>
                      </tr>";
            }

            echo "</tbody></table></div>";
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="js/bootstrap.min.js"></script>
</body>
</html>