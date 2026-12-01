<?php
session_start();
require_once 'include/db.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
  die("⛔ Accès réservé à l’admin.");
}

// KPIs
$total_users = $pdo->query("SELECT COUNT(*) FROM utilisateur")->fetchColumn();
$total_achats = $pdo->query("SELECT COUNT(*) FROM achat")->fetchColumn();
$total_newsletter = $pdo->query("SELECT COUNT(*) FROM newsletter")->fetchColumn();
$billets_restants = $pdo->query("SELECT SUM(quantite) FROM billet")->fetchColumn();
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"/>
  <title>Dashboard Admin — FWA</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <div class="layout">
    <div class="sidebar">
      <div class="brand"><h1>FWA Admin</h1></div>
      <div class="menu">
        <a href="admin-dashboard.php">Dashboard</a>
        <a href="admin-newsletter.php">Newsletter</a>
        <a href="admin-captcha.php">Captcha</a>
        <a href="admin-billets.php">Billets</a>
        <a href="admin-utilisateurs.php">Utilisateurs</a>
        <a href="index.php">Retour au site</a>
      </div>
    </div>
    <div class="content">
      <h2>📊 Tableau de bord FWA</h2>

      <div class="grid3">
        <div class="kpi">
          <div class="label">Utilisateurs inscrits</div>
          <div class="value"><?= $total_users ?></div>
        </div>
        <div class="kpi">
          <div class="label">Billets vendus</div>
          <div class="value"><?= $total_achats ?></div>
        </div>
        <div class="kpi">
          <div class="label">Billets restants</div>
          <div class="value"><?= $billets_restants ?></div>
        </div>
        <div class="kpi">
          <div class="label">Newsletter inscrits</div>
          <div class="value"><?= $total_newsletter ?></div>
        </div>
      </div>

      <div class="right mt22">
        <div class="panel">
          <h3>📬 Derniers inscrits newsletter</h3>
          <?php
          $stmt = $pdo->query("SELECT email, date_inscription FROM newsletter ORDER BY date_inscription DESC LIMIT 5");
          foreach ($stmt as $n) {
            echo "<div>{$n['email']} — {$n['date_inscription']}</div>";
          }
          ?>
        </div>

        <div class="panel">
          <h3>🎟️ Derniers achats de billets</h3>
          <?php
          $stmt = $pdo->query("
            SELECT u.nom, b.type, e.nom AS evenement, a.date_achat
            FROM achat a
            JOIN utilisateur u ON a.id_utilisateur = u.id
            JOIN billet b ON a.id_billet = b.id
            JOIN evenement e ON b.id_evenement = e.id
            ORDER BY a.date_achat DESC LIMIT 5
          ");
          foreach ($stmt as $a) {
            echo "<div>{$a['nom']} — {$a['type']} ({$a['evenement']}) — {$a['date_achat']}</div>";
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
