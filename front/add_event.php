<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  die("Accès refusé.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom = $_POST['nom'];
  $date = $_POST['date'];
  $lieu = $_POST['lieu'];
  $ville = $_POST['ville'];
  $pays = $_POST['pays'];

  $stmt = $pdo->prepare("INSERT INTO evenement (nom, date, lieu, ville, pays) VALUES (?, ?, ?, ?, ?)");
  $stmt->execute([$nom, $date, $lieu, $ville, $pays]);

  echo "<p style='color:lime'>✅ Événement ajouté avec succès !</p>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un événement</title>
  <link rel="stylesheet" href="../assets/css/front.css">
</head>
<body class="container">
  <h1>➕ Ajouter un événement</h1>
  <form method="post">
    <input name="nom" placeholder="Nom de l'événement" required>
    <input name="date" type="date" required>
    <input name="lieu" placeholder="Lieu" required>
    <input name="ville" placeholder="Ville" required>
    <input name="pays" placeholder="Pays" required>
    <button type="submit" class="btn btn-accent">Ajouter</button>
  </form>
  <a href="admin.php" class="btn btn-dark">Retour admin</a>
</body>
</html>
