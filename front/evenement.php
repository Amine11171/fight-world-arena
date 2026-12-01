<?php
session_start();
require_once 'include/db.php';


$stmt = $pdo->query("SELECT * FROM evenement ORDER BY date ASC");
$evenements = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Événements MMA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
  <div class="container mt-5">
    <h1 class="text-center mb-4">📅 Événements MMA</h1>
    <div class="row">
      <?php foreach ($evenements as $event): ?>
        <div class="col-md-6 mb-4">
          <div class="card text-dark">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($event['nom']) ?></h5>
              <p class="card-text">
                <strong>Date :</strong> <?= htmlspecialchars($event['date']) ?><br>
                <strong>Lieu :</strong> <?= htmlspecialchars($event['lieu']) ?><br>
                <strong>Ville :</strong> <?= htmlspecialchars($event['ville']) ?><br>
                <strong>Pays :</strong> <?= htmlspecialchars($event['pays']) ?>
              </p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
