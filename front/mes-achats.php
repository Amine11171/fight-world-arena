<?php
session_start();
require_once 'include/db.php';

if (!isset($_SESSION['user_id'])) {
  die("⛔ Tu dois être connecté pour voir tes achats.");
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['achat_id'])) {
  $achat_id = $_POST['achat_id'];

  $stmt = $pdo->prepare("
    SELECT a.id_billet, e.date AS date_event
    FROM achat a
    JOIN billet b ON a.id_billet = b.id
    JOIN evenement e ON b.id_evenement = e.id
    WHERE a.id = ? AND a.id_utilisateur = ?
  ");
  $stmt->execute([$achat_id, $user_id]);
  $achat = $stmt->fetch();

  if ($achat && strtotime($achat['date_event']) > time()) {
    $pdo->prepare("DELETE FROM achat WHERE id = ?")->execute([$achat_id]);
    $pdo->prepare("UPDATE billet SET quantite = quantite + 1 WHERE id = ?")->execute([$achat['id_billet']]);
    $message = "✅ Billet annulé avec succès.";
  } else {
    $message = "⛔ Impossible d’annuler un billet pour un événement passé.";
  }
}

// Récupérer les achats
$stmt = $pdo->prepare("
  SELECT a.id AS achat_id, a.date_achat, b.type, b.prix, e.nom AS evenement, e.date AS date_event
  FROM achat a
  JOIN billet b ON a.id_billet = b.id
  JOIN evenement e ON b.id_evenement = e.id
  WHERE a.id_utilisateur = ?
  ORDER BY a.date_achat DESC
");
$stmt->execute([$user_id]);
$achats = $stmt->fetchAll();
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Mes achats — FWA</title>
  <link rel="stylesheet" href="../assets/front.css">
  <script>
    function confirmerAnnulation() {
      return confirm("❗ Es-tu sûr de vouloir annuler ce billet ?");
    }
  </script>
</head>
<body>
  <div class="container">
    <h1>🎟️ Mes billets achetés</h1>

    <?php if (isset($message)): ?>
      <p style="color:<?= strpos($message, '✅') === 0 ? 'green' : 'red' ?>"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if (count($achats) === 0): ?>
      <p>Tu n’as pas encore acheté de billet.</p>
    <?php else: ?>
      <ul class="list-plain">
        <?php foreach ($achats as $achat): ?>
          <li style="margin-bottom:12px;padding:12px;border:1px solid #ccc;border-radius:8px;background:#fff">
            <strong><?= htmlspecialchars($achat['type']) ?></strong> — <?= htmlspecialchars($achat['prix']) ?>€
            <br>
            Événement : <?= htmlspecialchars($achat['evenement']) ?> (<?= htmlspecialchars($achat['date_event']) ?>)
            <br>
            Acheté le : <?= date('d/m/Y à H:i', strtotime($achat['date_achat'])) ?>

            <form method="POST" style="margin-top:8px" onsubmit="return confirmerAnnulation();">
              <input type="hidden" name="achat_id" value="<?= $achat['achat_id'] ?>">
              <button type="submit" class="btn btn-danger">Annuler</button>
            </form>

            <form method="GET" action="telecharger.php" style="margin-top:8px">
              <input type="hidden" name="achat_id" value="<?= $achat['achat_id'] ?>">
              <button type="submit" class="btn btn-accent">📄 Télécharger mon billet</button>
            </form>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <a href="index.php" class="btn btn-dark">Retour à l’accueil</a>
    <a href="account.php" class="btn btn-dark" style="margin-left:10px;">👤 Mon compte</a>
  </div>
</body>
</html>
