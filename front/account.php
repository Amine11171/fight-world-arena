<?php
session_start();
if (isset($_GET['achat']) && $_GET['achat'] === 'ok') {
  echo "<p style='color:green;'>✅ Ton billet a bien été ajouté à ton compte.</p>";
}
require_once(__DIR__ . '/includes/db.php');

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Modifier email
  if (!empty($_POST['new_mail'])) {
    $new_mail = $_POST['new_mail'];

    // Vérifie si l'email est déjà utilisé
    $check = $pdo->prepare("SELECT id FROM utilisateur WHERE mail = ? AND id != ?");
    $check->execute([$new_mail, $user_id]);
    if ($check->fetch()) {
      echo "<p style='color:red'>❌ Cet email est déjà utilisé.</p>";
    } else {
      $stmt = $pdo->prepare("UPDATE utilisateur SET mail = ? WHERE id = ?");
      $stmt->execute([$new_mail, $user_id]);
      $_SESSION['user_mail'] = $new_mail;
      echo "<p style='color:green'>✅ Email mis à jour !</p>";
    }
  }

  // Modifier mot de passe
  if (!empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {
    if ($_POST['new_password'] === $_POST['confirm_password']) {
      $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("UPDATE utilisateur SET mot_de_passe = ? WHERE id = ?");
      $stmt->execute([$new_password, $user_id]);
      echo "<p style='color:green'>✅ Mot de passe mis à jour !</p>";
    } else {
      echo "<p style='color:red'>❌ Les mots de passe ne correspondent pas.</p>";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mon compte</title>
  <link rel="stylesheet" href="../assets/css/front.css">
  <style>
    .avatar {
      border-radius: 50%;
      width: 100px;
      height: 100px;
      object-fit: cover;
    }
  </style>
</head>
<body class="container">
  <h1>👤 Mon compte</h1>
  <p><strong>Email :</strong> <?= htmlspecialchars($user['mail']) ?></p>
  <p><strong>Rôle :</strong> <?= htmlspecialchars($user['role']) ?></p>

  <p><strong>Avatar :</strong><br>
    <?php
    $avatar = !empty($user['avatar']) ? "uploads/" . $user['avatar'] : "assets/default_avatar.png";
    ?>
    <img src="<?= htmlspecialchars($avatar) ?>" class="avatar" alt="Avatar">
  </p>

  <p><a href="upload_avatar.php?user_id=<?= $user['id'] ?>">🖼️ Modifier mon avatar</a></p>

  <h2>🎟️ Mes billets achetés</h2>
  <?php
  $stmt = $pdo->prepare("
   SELECT b.type, b.prix, e.nom, e.date
   FROM achat a
   JOIN billet b ON a.id_billet = b.id
   JOIN evenement e ON b.id_evenement = e.id
   WHERE a.id_utilisateur = ?
 ");
 $stmt->execute([$user_id]);
 $billets = $stmt->fetchAll();
 ?>

 <table style="width:100%; border-collapse:collapse; margin-top:20px;">
   <thead>
     <tr style="background:#333; color:#fff;">
       <th style="padding:10px;">Événement</th>
       <th style="padding:10px;">Date</th>
       <th style="padding:10px;">Type</th>
       <th style="padding:10px;">Prix</th>
     </tr>
   </thead>
   <tbody>
    <?php
    if ($billets) {
      foreach ($billets as $b) {
         echo "<tr style='border-bottom:1px solid #ccc;'>";
         echo "<td style='padding:10px;'>" . htmlspecialchars($b['nom']) . "</td>";
         echo "<td style='padding:10px;'>" . htmlspecialchars($b['date']) . "</td>";
         echo "<td style='padding:10px;'>" . htmlspecialchars($b['type']) . "</td>";
         echo "<td style='padding:10px;'>" . htmlspecialchars($b['prix']) . " €</td>";
         echo "</tr>";
       }
     } else {
      echo "<tr><td colspan='4' style='padding:10px;'>🎟️ Aucun billet acheté pour le moment.</td></tr>";
     }
     ?>
    </tbody>
  </table>

  <h2>🔧 Modifier mes infos</h2>
  <form method="POST">
    <label>Nouvel email :</label><br>
    <input type="email" name="new_mail" value="<?= htmlspecialchars($user['mail']) ?>"><br><br>

    <label>Nouveau mot de passe :</label><br>
    <input type="password" name="new_password"><br><br>

    <label>Confirmer le mot de passe :</label><br>
    <input type="password" name="confirm_password"><br><br>

    <button type="submit">Mettre à jour</button>
  </form>

  <br>
  <a href="logout.php" class="btn btn-dark">🚪 Déconnexion</a>
  <p style="margin-top:30px;">
   <a href="index.php" class="btn btn-dark">🏠 Retour à l’accueil</a>
  </p>

</body>
</html>
