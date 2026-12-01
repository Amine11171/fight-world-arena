<?php
session_start();
require_once 'include/db.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
  die("⛔ Accès réservé à l’admin.");
}

// Supprimer un achat
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);

  // Récupérer le billet lié pour remettre la quantité
  $stmt = $pdo->prepare("SELECT id_billet FROM achat WHERE id = ?");
  $stmt->execute([$id]);
  $achat = $stmt->fetch();

  if ($achat) {
    $pdo->prepare("DELETE FROM achat WHERE id = ?")->execute([$id]);
    $pdo->prepare("UPDATE billet SET quantite = quantite + 1 WHERE id = ?")->execute([$achat['id_billet']]);
    $message = "🗑️ Achat supprimé et billet remis en stock.";
  }
}

// Recherche
$search = trim($_GET['search'] ?? '');
$search_sql = $search ? "WHERE u.nom LIKE ? OR u.email LIKE ?" : "";

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="achats_fwa.csv"');

  $stmt = $pdo->prepare("
    SELECT u.nom, u.email, b.type, b.prix, e.nom AS evenement, e.date AS date_event, a.date_achat
    FROM achat a
    JOIN utilisateur u ON a.id_utilisateur = u.id
    JOIN billet b ON a.id_billet = b.id
    JOIN evenement e ON b.id_evenement = e.id
    $search_sql
    ORDER BY a.date_achat DESC
  ");
  $search ? $stmt->execute(["%$search%", "%$search%"]) : $stmt->execute();
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  $output = fopen('php://output', 'w');
  fputcsv($output, ['Nom', 'Email', 'Billet', 'Prix', 'Événement', 'Date événement', 'Date achat']);
  foreach ($rows as $row) {
    fputcsv($output, $row);
  }
  fclose($output);
  exit;
}

// Récupérer les achats
$stmt = $pdo->prepare("
  SELECT a.id AS achat_id, a.date_achat, u.nom, u.email, b.type, b.prix, e.nom AS evenement, e.date AS date_event
  FROM achat a
  JOIN utilisateur u ON a.id_utilisateur = u.id
  JOIN billet b ON a.id_billet = b.id
  JOIN evenement e ON b.id_evenement = e.id
  $search_sql
  ORDER BY a.date_achat DESC
");
$search ? $stmt->execute(["%$search%", "%$search%"]) : $stmt->execute();
$achats = $stmt->fetchAll();
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"/>
  <title>Admin — Billets FWA</title>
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
        <a href="index.php">Retour au site</a>
      </div>
    </div>
    <div class="content">
      <h2>🎟️ Achats de billets</h2>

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
          <div><strong>Nom</strong> — <strong>Email</strong> — <strong>Billet</strong> — <strong>Événement</strong> — <strong>Date</strong> — <strong>Action</strong></div>
          <?php foreach ($achats as $a): ?>
            <div>
              <?= htmlspecialchars($a['nom']) ?> — <?= htmlspecialchars($a['email']) ?> —
              <?= htmlspecialchars($a['type']) ?> (<?= $a['prix'] ?>€) —
              <?= htmlspecialchars($a['evenement']) ?> (<?= $a['date_event'] ?>) —
              <?= date('d/m/Y à H:i', strtotime($a['date_achat'])) ?> —
              <a href="?delete=<?= $a['achat_id'] ?>" style="color:red" onclick="return confirm('Supprimer cet achat ?')">Supprimer</a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
