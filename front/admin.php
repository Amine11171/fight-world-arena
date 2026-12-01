<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  die("Accès refusé.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Admin FWA</title>
  <link rel="stylesheet" href="../assets/css/front.css">
</head>
<body class="container">
  <h1>🔧 Espace Admin</h1>

  <h2>📅 Événements</h2>
  <ul>
    <?php
    $events = $pdo->query("SELECT * FROM evenement ORDER BY date DESC")->fetchAll();
    foreach ($events as $e) {
      echo "<li>{$e['nom']} — {$e['date']} — {$e['lieu']} <a href='edit_event.php?id={$e['id']}'>Modifier</a></li>";
    }
    ?>
  </ul>

  <h2>👥 Utilisateurs</h2>
  <ul>
    <?php
    $users = $pdo->query("SELECT * FROM utilisateur")->fetchAll();
    foreach ($users as $u) {
      echo "<li>{$u['mail']} — rôle : {$u['role']}</li>";
    }
    ?>
  </ul>

  <a href="index.php" class="btn btn-dark">Retour</a>
  <a href="add_event.php" class="btn btn-accent">➕ Ajouter un événement</a>
  <a href='edit_event.php?id={$e['id']}'>Modifier</a>
  <a href="add_event.php" class="btn btn-accent">➕ Ajouter un événement</a>



</body>
</html>
