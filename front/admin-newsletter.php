<?php
session_start();
require_once 'include/db.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
  die("⛔ Accès réservé à l’admin.");
}

// Supprimer un inscrit
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $pdo->prepare("DELETE FROM newsletter WHERE id = ?")->execute([$id]);
  $message = "🗑️ Inscription supprimée.";
}

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="newsletter_fwa.csv"');

  $stmt = $pdo->query("SELECT email, date_inscription FROM newsletter ORDER BY date_inscription DESC");
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  $output = fopen('php://output', 'w');
  fputcsv($output, ['Email', 'Date d\'inscription']);
  foreach ($rows as $row) {
    fputcsv($output, $row);
  }
  fclose($output);
  exit;
}

// Récupérer les inscrits
$stmt = $pdo->query("SELECT * FROM newsletter ORDER BY date_inscription DESC");
$inscrits = $stmt->fetchAll();
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"/>
  <title>Admin — Newsletter FWA</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <div class="layout">
    <div class="sidebar">
      <div class="brand"><h1>FWA Admin</h1></div>
      <div class="menu">
        <a href="admin-newsletter.php">Newsletter</a>
        <a href="admin-captcha.php">Captcha</a>
        <a href="index.php">Retour au site</a>
      </div>
    </div>
    <div class="content">
      <h2>📬 Inscriptions à la newsletter</h2>

      <?php if (isset($message)): ?>
        <p style="color:lime"><?= htmlspecialchars($message) ?></p>
      <?php endif; ?>

      <p><a href="?export=csv" class="btn">📤 Exporter en CSV</a></p>

      <div class="panel mt16">
        <div class="table-like">
          <div><strong>Email</strong> — <strong>Date</strong> — <strong>Action</strong></div>
          <?php foreach ($inscrits as $i): ?>
            <div>
              <?= htmlspecialchars($i['email']) ?> — <?= $i['date_inscription'] ?>
              — <a href="?delete=<?= $i['id'] ?>" style="color:red" onclick="return confirm('Supprimer cet inscrit ?')">Supprimer</a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
