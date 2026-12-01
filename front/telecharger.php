<?php
session_start();
require_once 'include/db.php';

if (!isset($_SESSION['user_id'])) {
  die("⛔ Tu dois être connecté pour accéder à ton billet.");
}

$user_id = $_SESSION['user_id'];
$achat_id = $_GET['achat_id'] ?? null;

if (!$achat_id) {
  die("⛔ ID de billet manquant.");
}

// Vérifier que le billet appartient à l'utilisateur
$stmt = $pdo->prepare("
  SELECT a.date_achat, b.type, b.prix, e.nom AS evenement, e.date AS date_event, e.lieu, e.ville, e.pays
  FROM achat a
  JOIN billet b ON a.id_billet = b.id
  JOIN evenement e ON b.id_evenement = e.id
  WHERE a.id = ? AND a.id_utilisateur = ?
");
$stmt->execute([$achat_id, $user_id]);
$billet = $stmt->fetch();

if (!$billet) {
  die("⛔ Billet introuvable ou non autorisé.");
}

// Générer le contenu du QR code
$qrContent = "Billet FWA\nÉvénement: {$billet['evenement']}\nDate: {$billet['date_event']}\nType: {$billet['type']}\nPrix: {$billet['prix']}€\nUtilisateur: {$_SESSION['user_mail']}";
$qrEncoded = urlencode($qrContent);
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={$qrEncoded}";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mon billet — FWA</title>
  <link rel="stylesheet" href="../assets/front.css">
  <style>
    .billet {
      border: 2px dashed #333;
      padding: 20px;
      margin: 40px auto;
      max-width: 600px;
      background: #f9f9f9;
      border-radius: 10px;
    }
    .billet h2 {
      margin-top: 0;
    }
    .btn-print {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #222;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
    }
    .btn-print:hover {
      background: #444;
    }
    .qr {
      margin-top: 20px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="billet">
      <h2>🎟️ Billet FWA</h2>
      <p><strong>Événement :</strong> <?= htmlspecialchars($billet['evenement']) ?></p>
      <p><strong>Date :</strong> <?= htmlspecialchars($billet['date_event']) ?> — <?= htmlspecialchars($billet['lieu']) ?>, <?= htmlspecialchars($billet['ville']) ?> (<?= htmlspecialchars($billet['pays']) ?>)</p>
      <p><strong>Type :</strong> <?= htmlspecialchars($billet['type']) ?></p>
      <p><strong>Prix :</strong> <?= htmlspecialchars($billet['prix']) ?> €</p>
      <p><strong>Acheté le :</strong> <?= date('d/m/Y à H:i', strtotime($billet['date_achat'])) ?></p>
      <p><strong>Utilisateur :</strong> <?= htmlspecialchars($_SESSION['user_mail']) ?></p>

      <div class="qr">
        <img src="<?= $qrUrl ?>" alt="QR Code">
        <p style="font-size:0.9em;color:#666">Scan pour vérifier ton billet</p>
      </div>

      <a href="#" class="btn-print" onclick="window.print()">🖨️ Imprimer le billet</a>
    </div>
    <p><a href="mes-achats.php" class="btn btn-dark">🔙 Retour à mes achats</a></p>
  </div>
</body>
</html>
