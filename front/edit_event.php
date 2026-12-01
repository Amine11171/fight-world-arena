<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  die("⛔ Accès refusé.");
}

$id = $_GET['id'] ?? null;
if (!$id) die("Événement introuvable.");

$stmt = $pdo->prepare("SELECT * FROM evenement WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE evenement SET nom=?, date=?, lieu=?, ville=?, pays=? WHERE id=?");
    $stmt->execute([
      $_POST['nom'], $_POST['date'], $_POST['lieu'], $_POST['ville'], $_POST['pays'], $id
    ]);
    echo "<p style='color:lime'>✅ Événement mis à jour !</p>";
  }

  if (isset($_POST['delete'])) {
    $pdo->prepare("DELETE FROM evenement WHERE id=?")->execute([$id]);
    echo "<p style='color:red'>🗑️ Événement supprimé.</p>";
    echo "<a href='admin.php'>Retour à l’admin</a>";
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier événement</title>
  <link rel="stylesheet" href="../assets/css/front.css">
</head>
<body class="container">
  <h1>✏️ Modifier l’événement</h1>
  <form method="post">
    <input name="nom" value="<?= htmlspecialchars($event['nom']) ?>" required>
    <input name="date" type="date" value="<?= $event['date'] ?>" required>
    <input name="lieu" value="<?= htmlspecialchars($event['lieu']) ?>" required>
    <input name="ville" value="<?= htmlspecialchars($event['ville']) ?>" required>
    <input name="pays" value="<?= htmlspecialchars($event['pays']) ?>" required>
    <button name="update" type="submit" class="btn btn-accent">Mettre à jour</button>
    <button name="delete" type="submit" class="btn btn-danger" onclick="return confirm('Supprimer cet événement ?')">Supprimer</button>
  </form>
  <br>
  <a href="admin.php" class="btn btn-dark">Retour</a>
</body>
</html>
