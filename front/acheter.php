<?php
session_start();
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id'])) {
  die("⛔ Tu dois être connecté pour acheter un billet.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_id = $_SESSION['user_id'];
  $event_id = $_POST['event_id'] ?? null;
  $billet_id = $_POST['billet_id'] ?? null;

  if (!$event_id || !$billet_id) {
    die("⛔ Données manquantes.");
  }

  // Vérifier que le billet existe et est dispo
  $stmt = $pdo->prepare("SELECT * FROM billet WHERE id = ? AND id_evenement = ?");
  $stmt->execute([$billet_id, $event_id]);
  $billet = $stmt->fetch();

  if (!$billet) {
    die("⛔ Billet introuvable.");
  }

  if ($billet['quantite'] <= 0) {
    die("⛔ Ce billet est épuisé.");
  }

  // Vérifier si l'utilisateur a déjà acheté ce billet
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM achat WHERE id_utilisateur = ? AND id_billet = ?");
  $stmt->execute([$user_id, $billet_id]);
  if ($stmt->fetchColumn() > 0) {
    die("⛔ Tu as déjà acheté ce billet.");
  }

  // Insérer l’achat
  $stmt = $pdo->prepare("INSERT INTO achat (id_utilisateur, id_billet, date_achat) VALUES (?, ?, NOW())");
  $stmt->execute([$user_id, $billet_id]);

  // Mettre à jour la quantité
  $stmt = $pdo->prepare("UPDATE billet SET quantite = quantite - 1 WHERE id = ?");
  $stmt->execute([$billet_id]);

  header("Location: index.php?achat=ok");
  exit; 

  // Afficher la confirmation
  echo "<!DOCTYPE html>
  <html lang='fr'>
  <head>
    <meta charset='UTF-8'>
    <title>Achat confirmé</title>
    <link rel='stylesheet' href='../assets/front.css'>
  </head>
  <body class='container'>
    <h2>✅ Achat confirmé !</h2>
    <p>Tu as acheté un billet <strong>" . htmlspecialchars($billet['type']) . "</strong> pour <strong>" . htmlspecialchars($billet['prix']) . "€</strong>.</p>
    <p>Redirection dans 3 secondes...</p>
    <script>setTimeout(() => window.location.href = 'account.php?achat=ok', 3000);</script>
  </body>
  </html>";
}
?>

