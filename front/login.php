<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once(__DIR__ . '/includes/db.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = strtolower(trim($_POST['mail'] ?? ''));
    $mot_de_passe = trim($_POST['mot_de_passe'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE mail = :mail");
    $stmt->execute(['mail' => $mail]);
    $user = $stmt->fetch();

  if (!$user) {
    echo "<p style='color:red'>❌ Aucun compte trouvé avec cet email.</p>";
  } elseif (!password_verify($mot_de_passe, $user['mot_de_passe'])) {
    echo "<p style='color:red'>❌ Mot de passe incorrect.</p>";
  } else {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_mail'] = $user['mail'];
    $_SESSION['user_role'] = $user['role'];
    header('Location: account.php');
    exit;
  }

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
</head>
<body>
  <h2>🔐 Connexion</h2>
  <form method="POST">
    <label>Email :</label><br>
    <input type="email" name="mail" required><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="mot_de_passe" required><br><br>

    <button type="submit">Se connecter</button>
  </form>
</body>
</html>
