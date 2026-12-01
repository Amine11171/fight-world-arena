<?php
require_once 'include/db.php';


$id = $_GET['id'] ?? null;
if (!$id) die("Combattant introuvable.");

$stmt = $pdo->prepare("SELECT * FROM fighter WHERE id = ?");
$stmt->execute([$id]);
$fighter = $stmt->fetch();

if (!$fighter) die("Ce combattant n'existe pas.");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($fighter['nom']) ?> — Fiche combattant</title>
  <link rel="stylesheet" href="../assets/css/front.css">
</head>
<body class="container">
  <h1><?= htmlspecialchars($fighter['nom']) ?> <small>(<?= htmlspecialchars($fighter['surnom']) ?>)</small></h1>
  <p><strong>Catégorie :</strong> <?= htmlspecialchars($fighter['categorie']) ?></p>
  <p><strong>Palmarès :</strong> <?= htmlspecialchars($fighter['palmares']) ?></p>
  <p><strong>Taille :</strong> <?= htmlspecialchars($fighter['taille']) ?> m</p>
  <p><strong>Poids :</strong> <?= htmlspecialchars($fighter['poids']) ?> kg</p>
  <p><strong>Nationalité :</strong> <?= htmlspecialchars($fighter['nationalite']) ?></p>
  <p><strong>Fiche :</strong> <?= htmlspecialchars($fighter['fiche']) ?></p>
  <a href="index.php" class="btn btn-dark">Retour</a>
</body>
</html>
