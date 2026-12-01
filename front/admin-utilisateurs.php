<?php
session_start();
require_once 'include/db.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
  die("⛔ Accès réservé à l’admin.");
}

// Supprimer un utilisateur
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $pdo->prepare("DELETE FROM utilisateur WHERE id = ?")->execute([$id]);
  $message = "🗑️ Utilisateur supprimé.";
}

// Recherche
$search = trim($_GET['search'] ?? '');
$search_sql = $search ? "WHERE nom LIKE ? OR email LIKE ?" : "";

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename=\"utilisateurs_fwa.csv\"");

  $stmt = $pdo->prepare("SELECT nom, email, date_inscription FROM utilisateur $search_sql ORDER BY date_inscription DESC");
  $search ? $stmt->execute(["%$search%", "%$search%"]) : $stmt->execute();
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  $output = fopen('php://output', 'w');
  fputcsv($output, ['Nom', 'Email', 'Date d\'inscription']);
  foreach ($rows as $row) {
    fputcsv($output, $row);
  }
  fclose($output);
  exit;
}

// Récupérer les utilisateurs
$stmt = $pdo->prepare("SELECT * FROM utilisateur $search_sql ORDER BY date_inscription DESC");
$search ? $stmt->execute(["%$search%", "%$search%"]) : $stmt->execute();
$users = $stmt->fetchAll();
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"/>
  <title>Admin — Utilisateurs FWA</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <div class="layout">
    <div class="sidebar">
      <div class="brand"><h1>FWA Admin</h1></div>
      <div class="menu">
        <a href="admin-newsletter.php">Newsletter</a>
        <a href="admin-captcha.php">Captcha</a>
        <a href="admin-billets.php">Billets</a>
        <a href="admin-utilisateurs.php">Utilisateurs</a>
        <a href="index.php">Retour au site</a>
      </div>
    </div>
    <div class="content">
      <h2>👤 Comptes utilisateurs</h2>

      <?php if (isset($message)): ?>
        <p style="color:lime"><?= htmlspecialchars($message) ?></p>
      <?php endif; ?>

      <form method="GET" class="row mt16" style="max-width:500px">
        <input type="text" name="search" class="input" placeholder="Rechercher par nom ou email" value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn">Rechercher</button>
        <a href="?export=csv<?= $search ? '&search=' . urlencode($search) : '' ?>" class="btn">📤 Export CSV</a>
      </form>

      <div class="panel mt22">
        <div class="table-like">
          <div><strong>Nom</strong> — <strong>Email</strong> — <strong>Date</strong> — <strong>Action</strong></div>
          <?php foreach ($users as $u): ?>
            <div>
              <?= htmlspecialchars($u['nom']) ?> — <?= htmlspecialchars($u['email']) ?> —
              <?= $u['date_inscription'] ?> —
              <a href="?delete=<?= $u['id'] ?>" style="color:red" onclick="return confirm('Supprimer ce compte ?')">Supprimer</a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
