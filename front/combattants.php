<?php
require 'db.php';
$fighters = $pdo->query("SELECT id, nom, surnom, categorie FROM fighter ORDER BY nom ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Liste des combattants</title>
  <link rel="stylesheet" href="../assets/css/front.css">
</head>
<body class="container">
  <h1>👊 Tous les combattants</h1>
  <ul>
    <?php foreach ($fighters as $f): ?>
      <li>
        <a href="fighter.php?id=<?= $f['id'] ?>">
          <?= htmlspecialchars($f['nom']) ?> (<?= htmlspecialchars($f['surnom']) ?>) — <?= htmlspecialchars($f['categorie']) ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
  <a href="index.php" class="btn btn-dark">Retour</a>
</body>
</html>
